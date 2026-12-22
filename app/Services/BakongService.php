<?php

namespace App\Services;

use App\Models\SiteSetting;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use KHQR\BakongKHQR;
use KHQR\Config\Constants;
use KHQR\Helpers\KHQRData;
use KHQR\Helpers\Utils;
use KHQR\Models\IndividualInfo;
use KHQR\Models\MerchantInfo;

class BakongService
{
    /**
     * Load active Bakong configuration from Admin SiteSetting (DB) with .env fallback.
     */
    public function getConfig(): array
    {
        $enabled = SiteSetting::get('bakong_enabled', '0') == '1';
        $token = trim((string) SiteSetting::get('bakong_token', config('services.bakong.token', '')));
        // NBC Bakong Account IDs are case-sensitive lowercase (e.g. mesa_kvav1@bkrt)
        $accountId = strtolower(trim((string) SiteSetting::get('bakong_account_id', config('services.bakong.account_id', ''))));
        $accountType = strtolower(trim((string) SiteSetting::get('bakong_account_type', config('services.bakong.account_type', 'individual'))));
        if (!in_array($accountType, ['individual', 'merchant'], true)) {
            $accountType = 'individual';
        }

        $merchantName = trim((string) SiteSetting::get(
            'bakong_merchant_name',
            SiteSetting::get('qr_account_name', config('services.bakong.merchant_name', 'T-SHIRT ONLINE'))
        ));
        $merchantCity = trim((string) SiteSetting::get('bakong_merchant_city', config('services.bakong.merchant_city', 'PHNOM PENH')));
        $merchantId = trim((string) SiteSetting::get('bakong_merchant_id', config('services.bakong.merchant_id', '')));
        $acquiringBank = trim((string) SiteSetting::get('bakong_acquiring_bank', config('services.bakong.acquiring_bank', '')));
        $currency = strtoupper(trim((string) SiteSetting::get('bakong_currency', config('services.bakong.currency', 'USD'))));
        if (!in_array($currency, ['USD', 'KHR'], true)) {
            $currency = 'USD';
        }

        $exchangeRate = (float) SiteSetting::get('bakong_exchange_rate', config('services.bakong.exchange_rate', 4100));
        if ($exchangeRate <= 0) {
            $exchangeRate = 4100.0;
        }

        $environment = strtolower(trim((string) SiteSetting::get('bakong_environment', config('services.bakong.environment', 'production'))));
        if (!in_array($environment, ['production', 'sit'], true)) {
            $environment = 'production';
        }

        return [
            'enabled' => $enabled,
            'token' => $token,
            'account_id' => $accountId,
            'account_type' => $accountType,
            'merchant_name' => $merchantName ?: 'T-SHIRT ONLINE',
            'merchant_city' => $merchantCity ?: 'PHNOM PENH',
            'merchant_id' => $merchantId,
            'acquiring_bank' => $acquiringBank,
            'currency' => $currency,
            'exchange_rate' => $exchangeRate,
            'environment' => $environment,
            'api_url' => $environment === 'sit'
                ? Constants::BAKONG_API_SIT_BASE_URL
                : (config('services.bakong.api_url') ?: Constants::BAKONG_API_BASE_URL),
        ];
    }

    /**
     * Check whether real-time Bakong Dynamic KHQR is enabled and fully configured.
     */
    public function isConfigured(): bool
    {
        $cfg = $this->getConfig();
        if (!$cfg['enabled'] || $cfg['token'] === '' || $cfg['account_id'] === '') {
            return false;
        }

        if ($cfg['account_type'] === 'merchant' && ($cfg['merchant_id'] === '' || $cfg['acquiring_bank'] === '')) {
            return false;
        }

        return true;
    }

    /**
     * Generate a dynamic EMVCo KHQR string, MD5 hash, and SVG QR code for a specific USD order total.
     *
     * @throws \RuntimeException
     */
    public function generateDynamicKhqr(float $usdAmount, string $billNumber): array
    {
        $cfg = $this->getConfig();

        if ($cfg['account_id'] === '') {
            throw new \RuntimeException('Bakong Account ID is not configured.');
        }

        // Sanitize merchant metadata for strict EMVCo KHQR tag limits
        $merchantName = preg_replace('/[^A-Za-z0-9 \.\-&]/', '', $cfg['merchant_name']) ?: 'T-SHIRT ONLINE';
        $merchantName = substr(trim($merchantName), 0, 25);

        $merchantCity = preg_replace('/[^A-Za-z0-9 \-]/', '', $cfg['merchant_city']) ?: 'PHNOM PENH';
        $merchantCity = substr(trim($merchantCity), 0, 15);

        $cleanBill = substr(preg_replace('/[^A-Za-z0-9\-_]/', '', $billNumber) ?: ('ORD-' . time()), 0, 25);

        if ($cfg['currency'] === 'KHR') {
            $khqrCurrency = KHQRData::CURRENCY_KHR;
            $amount = (float) max(100, round($usdAmount * $cfg['exchange_rate'], -2));
        } else {
            $khqrCurrency = KHQRData::CURRENCY_USD;
            $amount = (float) max(0.01, round($usdAmount, 2));
        }

        if ($cfg['account_type'] === 'merchant') {
            if ($cfg['merchant_id'] === '' || $cfg['acquiring_bank'] === '') {
                throw new \RuntimeException('Merchant ID and Acquiring Bank are required for Merchant KHQR.');
            }

            $info = new MerchantInfo(
                bakongAccountID: $cfg['account_id'],
                merchantName: $merchantName,
                merchantCity: $merchantCity,
                merchantID: $cfg['merchant_id'],
                acquiringBank: $cfg['acquiring_bank'],
                currency: $khqrCurrency,
                amount: $amount,
                billNumber: $cleanBill,
                storeLabel: 'T-Shirt Online',
                purposeOfTransaction: 'Order ' . $cleanBill
            );
            $response = BakongKHQR::generateMerchant($info);
        } else {
            $info = new IndividualInfo(
                bakongAccountID: $cfg['account_id'],
                merchantName: $merchantName,
                merchantCity: $merchantCity,
                currency: $khqrCurrency,
                amount: $amount,
                billNumber: $cleanBill,
                storeLabel: 'T-Shirt Online',
                purposeOfTransaction: 'Order ' . $cleanBill
            );
            $response = BakongKHQR::generateIndividual($info);
        }

        $statusCode = $response->status['code'] ?? 1;
        if ($statusCode !== 0 || empty($response->data['qr']) || empty($response->data['md5'])) {
            $msg = $response->status['message'] ?? 'Failed to generate KHQR payload.';
            throw new \RuntimeException('KHQR generation failed: ' . $msg);
        }

        $qrString = $this->withDynamicExpiration((string) $response->data['qr'], 5);
        if (!BakongKHQR::verify($qrString)->isValid) {
            throw new \RuntimeException('Generated KHQR failed CRC/EMVCo validation.');
        }

        $md5 = md5($qrString);
        $qrSvg = $this->renderQrSvg($qrString, 260);

        return [
            'qr_string' => $qrString,
            'md5' => $md5,
            'qr_svg' => $qrSvg,
            'qr_data_uri' => 'data:image/svg+xml;base64,' . base64_encode($qrSvg),
            'currency' => $cfg['currency'],
            'amount' => $amount,
            'account_id' => $cfg['account_id'],
            'merchant_name' => $merchantName,
        ];
    }

    /**
     * Render crisp SVG QR image locally using BaconQrCode (no GD/Imagick required).
     */
    public function renderQrSvg(string $content, int $size = 260): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 2),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);

        return $writer->writeString($content);
    }

    /**
     * Ensure Tag 99 contains both creationTimestamp (00) and expirationTimestamp (01)
     * as required by NBC Bakong Dynamic KHQR & ABA Mobile scanner, then recompute CRC16.
     */
    public function withDynamicExpiration(string $qrString, int $ttlMinutes = 5): string
    {
        $nowMs = (int) floor(microtime(true) * 1000);
        $expMs = $nowMs + ($ttlMinutes * 60 * 1000);
        $sub99 = '0013' . $nowMs . '0113' . $expMs;
        $tag99 = '99' . str_pad((string) strlen($sub99), 2, '0', STR_PAD_LEFT) . $sub99;

        // Replace trailing Tag 99 + Tag 63 (CRC) produced by SDK v1.0.0
        if (preg_match('/^(.*?)99\d{2}(?:0013\d{13})(?:0113\d{13})?6304[0-9A-Fa-f]{4}$/', $qrString, $m)) {
            $noCrc = $m[1] . $tag99 . '6304';
            return $noCrc . Utils::crc16($noCrc);
        }

        return $qrString;
    }

    /**
     * Check whether a stored Dynamic KHQR string is missing expirationTimestamp or has expired.
     */
    public function isKhqrExpiredOrLegacy(?string $qrString): bool
    {
        if (empty($qrString)) {
            return true;
        }

        if (!preg_match('/99340013\d{13}0113(\d{13})6304[0-9A-Fa-f]{4}$/', $qrString, $m)) {
            return true;
        }

        $expMs = (float) $m[1];
        $nowMs = floor(microtime(true) * 1000);

        // Regenerate if expired or less than 60 seconds remaining
        return $expMs <= ($nowMs + 60000);
    }

    /**
     * Query NBC Bakong Open API to check if a transaction MD5 has been paid.
     */
    public function checkTransactionByMd5(string $md5): array
    {
        $cfg = $this->getConfig();

        if ($cfg['token'] === '') {
            return [
                'paid' => false,
                'status' => 'error',
                'auth_error' => true,
                'message' => 'Bakong Token is not configured.',
                'data' => null,
            ];
        }

        $endpoint = rtrim($cfg['api_url'], '/') . '/v1/check_transaction_by_md5';

        try {
            $response = Http::withToken($cfg['token'])
                ->acceptJson()
                ->asJson()
                ->timeout(15)
                ->post($endpoint, ['md5' => $md5]);

            if ($response->status() === 401 || $response->status() === 403) {
                $bodyJson = $response->json();
                $isJsonAuth = is_array($bodyJson) && isset($bodyJson['responseMessage']);

                return [
                    'paid' => false,
                    'status' => 'error',
                    'auth_error' => $isJsonAuth,
                    'rate_limited' => false,
                    'message' => $isJsonAuth
                        ? ('Unauthorized: ' . $bodyJson['responseMessage'] . ' (HTTP ' . $response->status() . ')')
                        : ('Bakong API blocked/rejected the server request (HTTP ' . $response->status() . '). If hosted outside Cambodia, NBC WAF may be blocking this server IP.'),
                    'data' => $bodyJson,
                ];
            }

            if ($response->status() === 429) {
                return [
                    'paid' => false,
                    'status' => 'error',
                    'auth_error' => false,
                    'rate_limited' => true,
                    'message' => 'Daily/rate request limit exceeded on Bakong API (HTTP 429). Please wait before checking again.',
                    'data' => $response->json(),
                ];
            }

            if (!$response->successful()) {
                return [
                    'paid' => false,
                    'status' => 'error',
                    'auth_error' => false,
                    'rate_limited' => false,
                    'message' => 'Bakong API returned HTTP ' . $response->status(),
                    'data' => $response->json(),
                ];
            }

            $json = $response->json() ?? [];
            $responseCode = $json['responseCode'] ?? null;
            $errorCode = $json['errorCode'] ?? null;
            $data = $json['data'] ?? null;

            // Success: transaction found in Bakong ledger
            if ($responseCode === 0 && is_array($data) && (!empty($data['hash']) || isset($data['amount']))) {
                return [
                    'paid' => true,
                    'status' => 'paid',
                    'auth_error' => false,
                    'rate_limited' => false,
                    'message' => $json['responseMessage'] ?? 'Transaction completed.',
                    'data' => $data,
                ];
            }

            // Token/Auth error returned inside JSON body
            if (in_array($errorCode, [6, 401, 403], true)) {
                return [
                    'paid' => false,
                    'status' => 'error',
                    'auth_error' => true,
                    'rate_limited' => false,
                    'message' => $json['responseMessage'] ?? 'Bakong Token unauthorized or expired.',
                    'data' => $json,
                ];
            }

            // Transaction explicitly failed
            if ($errorCode === 3) {
                return [
                    'paid' => false,
                    'status' => 'failed',
                    'auth_error' => false,
                    'rate_limited' => false,
                    'message' => $json['responseMessage'] ?? 'Transaction failed.',
                    'data' => $json,
                ];
            }

            // Rate limit / other non-pending Bakong API errors (e.g. errorCode 17: Daily request limit of 100 exceeded)
            if ($responseCode === 1 && $errorCode !== null && (int) $errorCode !== 1) {
                return [
                    'paid' => false,
                    'status' => 'error',
                    'auth_error' => false,
                    'rate_limited' => ((int) $errorCode === 17),
                    'error_code' => (int) $errorCode,
                    'message' => $json['responseMessage'] ?? ('Bakong API error (code ' . $errorCode . ').'),
                    'data' => $json,
                ];
            }

            // responseCode 1 / errorCode 1 = Not found yet (customer has not paid yet)
            return [
                'paid' => false,
                'status' => 'pending',
                'auth_error' => false,
                'rate_limited' => false,
                'message' => $json['responseMessage'] ?? 'Waiting for customer payment...',
                'data' => $json,
            ];
        } catch (\Throwable $e) {
            Log::error('Bakong checkTransactionByMd5 failed: ' . $e->getMessage());

            return [
                'paid' => false,
                'status' => 'error',
                'auth_error' => false,
                'message' => 'Connection error reaching Bakong API: ' . $e->getMessage(),
                'data' => null,
            ];
        }
    }

    /**
     * Test KHQR generation + Bakong Open API token connectivity from Admin Settings.
     */
    public function testConnection(): array
    {
        $cfg = $this->getConfig();

        if ($cfg['token'] === '' || $cfg['account_id'] === '') {
            return [
                'ok' => false,
                'message' => 'Please enter and save both your Bakong Account ID and Bakong API Token first.',
            ];
        }

        try {
            // 1. Verify Bakong Account ID actually exists & can receive payments on NBC
            $accountCheck = BakongKHQR::checkBakongAccount($cfg['account_id'], $cfg['environment'] === 'sit');
            if (empty($accountCheck->data['bakongAccountExists'])) {
                return [
                    'ok' => false,
                    'message' => "Bakong Account ID '{$cfg['account_id']}' was NOT found on NBC Bakong ({$cfg['environment']}). Please check spelling and lowercase format (e.g. mesa_kvav1@bkrt).",
                ];
            }

            $sample = $this->generateDynamicKhqr(0.01, 'TEST-' . time());
            $apiResult = $this->checkTransactionByMd5($sample['md5']);

            if ($apiResult['status'] === 'pending' || $apiResult['status'] === 'paid') {
                return [
                    'ok' => true,
                    'message' => "Connected to NBC Bakong API ({$cfg['environment']})! Token verified & Dynamic KHQR generated cleanly for {$cfg['account_id']} ({$cfg['currency']}).",
                    'qr_data_uri' => $sample['qr_data_uri'],
                    'md5' => $sample['md5'],
                ];
            }

            return [
                'ok' => false,
                'message' => $apiResult['message'] ?? 'Bakong API returned an unexpected error.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
