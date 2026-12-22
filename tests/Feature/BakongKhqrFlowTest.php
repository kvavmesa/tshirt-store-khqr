<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\BakongService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BakongKhqrFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_bakong_settings_in_payment_tab(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@bakongtest.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get('/admin/settings?group=payment')
            ->assertStatus(200)
            ->assertSee('Bakong Open API')
            ->assertSee('bakong_token');

        $this->actingAs($admin)
            ->post('/admin/settings', [
                'group' => 'payment',
                'bakong_enabled' => '1',
                'bakong_environment' => 'production',
                'bakong_account_id' => 'VIBE_SHOP@ACLB',
                'bakong_account_type' => 'individual',
                'bakong_merchant_name' => 'VIBE T-SHIRT',
                'bakong_merchant_city' => 'PHNOM PENH',
                'bakong_currency' => 'USD',
                'bakong_exchange_rate' => '4100',
                'bakong_token' => 'test_jwt_token_12345',
            ])
            ->assertRedirect(route('admin.settings.index', ['group' => 'payment']));

        $this->assertSame('1', SiteSetting::get('bakong_enabled'));
        $this->assertSame('vibe_shop@aclb', SiteSetting::get('bakong_account_id'));
        $this->assertSame('test_jwt_token_12345', SiteSetting::get('bakong_token'));
    }

    public function test_bakong_service_generates_dynamic_khqr_and_svg(): void
    {
        SiteSetting::set('bakong_enabled', '1', 'payment');
        SiteSetting::set('bakong_token', 'test_token_abc', 'payment');
        SiteSetting::set('bakong_account_id', 'daro_shop@aba', 'payment');
        SiteSetting::set('bakong_account_type', 'individual', 'payment');
        SiteSetting::set('bakong_merchant_name', 'T-SHIRT ONLINE', 'payment');
        SiteSetting::set('bakong_merchant_city', 'PHNOM PENH', 'payment');
        SiteSetting::set('bakong_currency', 'USD', 'payment');

        $service = app(BakongService::class);
        $this->assertTrue($service->isConfigured());

        $khqr = $service->generateDynamicKhqr(24.50, 'TC-TEST123');

        $this->assertNotEmpty($khqr['qr_string']);
        $this->assertSame(32, strlen($khqr['md5']));
        $this->assertSame(md5($khqr['qr_string']), $khqr['md5']);
        $this->assertTrue(\KHQR\BakongKHQR::verify($khqr['qr_string'])->isValid);
        $this->assertMatchesRegularExpression('/99340013\d{13}0113\d{13}6304[0-9A-Fa-f]{4}$/', $khqr['qr_string']);
        $this->assertFalse($service->isKhqrExpiredOrLegacy($khqr['qr_string']));
        $this->assertStringContainsString('<svg', $khqr['qr_svg']);
        $this->assertSame('USD', $khqr['currency']);
        $this->assertEquals(24.50, $khqr['amount']);
    }

    public function test_checkout_with_dynamic_bakong_khqr_and_polling_verification(): void
    {
        SiteSetting::set('bakong_enabled', '1', 'payment');
        SiteSetting::set('bakong_token', 'live_bearer_token', 'payment');
        SiteSetting::set('bakong_account_id', 'daro_shop@aclb', 'payment');
        SiteSetting::set('bakong_account_type', 'individual', 'payment');
        SiteSetting::set('bakong_currency', 'USD', 'payment');
        SiteSetting::set('enable_telegram_notifications', '0', 'notification');

        $customer = User::create([
            'name' => 'Sokha',
            'email' => 'sokha@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        $product = Product::create([
            'name' => 'Heavyweight Tee',
            'slug' => 'heavyweight-tee',
            'description' => '240 GSM',
            'price' => 25.00,
            'category' => 'Plain T-Shirts',
            'color' => 'Black',
            'sizes' => 'M,L',
            'image' => '/images/products/tee-white.jpg',
            'stock' => 10,
            'in_stock' => true,
        ]);

        $cart = [
            $product->id . '_L' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => 25.00,
                'quantity' => 2,
                'size' => 'L',
                'color' => 'Black',
                'image' => $product->image,
            ],
        ];

        $response = $this->actingAs($customer)
            ->withSession(['cart' => $cart])
            ->post('/checkout', [
                'customer_name' => 'Sokha',
                'customer_email' => 'sokha@example.com',
                'customer_phone' => '012345678',
                'shipping_address' => 'St 123, BKK1',
                'city' => 'Phnom Penh',
                'delivery_method' => 'Standard',
                'payment_method' => 'QR Code',
            ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame('Pending', $order->status);
        $this->assertNotEmpty($order->khqr_md5);
        $this->assertNotEmpty($order->khqr_string);
        $this->assertNull($order->paid_at);

        $response->assertRedirect(route('checkout.khqr.pay', $order->order_number));

        // KHQR Scan page renders
        $this->actingAs($customer)
            ->get(route('checkout.khqr.pay', $order->order_number))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('data:image/svg+xml;base64,');

        // Unpaid KHQR order CANNOT advance to Order Confirmation yet
        $this->actingAs($customer)
            ->get(route('order.confirmation', $order->order_number))
            ->assertRedirect(route('checkout.khqr.pay', $order->order_number));

        // Poll #1: Still pending in Bakong API
        Http::fake([
            'https://api-bakong.nbc.gov.kh/v1/check_transaction_by_md5' => Http::sequence()
                ->push([
                    'responseCode' => 1,
                    'errorCode' => 1,
                    'responseMessage' => 'Transaction could not be found.',
                    'data' => null,
                ], 200)
                ->push([
                    'responseCode' => 0,
                    'errorCode' => null,
                    'responseMessage' => 'Getting transaction successfully.',
                    'data' => [
                        'hash' => '9f8e7d6c5b4a3210fedcba9876543210',
                        'fromAccountId' => 'buyer@aba',
                        'toAccountId' => 'daro_shop@aclb',
                        'currency' => 'USD',
                        'amount' => 50.00,
                    ],
                ], 200),
        ]);

        $this->actingAs($customer)
            ->postJson(route('checkout.khqr.check', $order->order_number))
            ->assertStatus(200)
            ->assertJson([
                'paid' => false,
                'status' => 'pending',
            ]);

        // Poll #2: Paid!
        $this->actingAs($customer)
            ->postJson(route('checkout.khqr.check', $order->order_number))
            ->assertStatus(200)
            ->assertJson([
                'paid' => true,
                'status' => 'paid',
                'redirect' => route('order.confirmation', $order->order_number),
            ]);

        $order->refresh();
        $payment = Payment::where('order_id', $order->id)->first();

        $this->assertSame('Processing', $order->status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame('9f8e7d6c5b4a3210fedcba9876543210', $order->payment_reference);
        $this->assertSame('Successful', $payment->status);
        $this->assertSame('9f8e7d6c5b4a3210fedcba9876543210', $payment->bakong_hash);
    }

    public function test_static_qr_checkout_without_payment_slip_cannot_proceed(): void
    {
        SiteSetting::set('bakong_enabled', '0', 'payment');

        $customer = User::create([
            'name' => 'Dara',
            'email' => 'dara@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        $product = Product::create([
            'name' => 'Essential Tee',
            'slug' => 'essential-tee',
            'description' => '240 GSM',
            'price' => 20.00,
            'category' => 'Plain T-Shirts',
            'color' => 'White',
            'sizes' => 'L',
            'image' => '/images/products/tee-white.jpg',
            'stock' => 5,
            'in_stock' => true,
        ]);

        $cart = [
            $product->id . '_L' => [
                'id' => $product->id,
                'name' => $product->name,
                'price' => 20.00,
                'quantity' => 1,
                'size' => 'L',
                'color' => 'White',
                'image' => $product->image,
            ],
        ];

        $response = $this->actingAs($customer)
            ->withSession(['cart' => $cart])
            ->post('/checkout', [
                'customer_name' => 'Dara',
                'customer_email' => 'dara@example.com',
                'customer_phone' => '012999888',
                'shipping_address' => 'St 271',
                'city' => 'Phnom Penh',
                'delivery_method' => 'Standard',
                'payment_method' => 'QR Code',
            ]);

        $response->assertSessionHasErrors('payment_slip');
        $this->assertSame(0, Order::count());
    }

    public function test_admin_can_decode_khqr_string_into_bakong_fields(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'decoder@bakongtest.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        $generated = \KHQR\BakongKHQR::generateIndividual(
            new \KHQR\Models\IndividualInfo(
                bakongAccountID: 'kvav_mesa@cadi',
                merchantName: 'KVAV MESA',
                merchantCity: 'PHNOM PENH',
                currency: \KHQR\Helpers\KHQRData::CURRENCY_KHR,
                amount: 0
            )
        );

        $this->actingAs($admin)
            ->postJson(route('admin.settings.bakong.decode'), [
                'qr_string' => $generated->data['qr'],
            ])
            ->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'data' => [
                    'bakong_account_id' => 'kvav_mesa@cadi',
                    'bakong_account_type' => 'individual',
                    'bakong_merchant_name' => 'KVAV MESA',
                    'bakong_currency' => 'KHR',
                ],
            ]);
    }

    public function test_bakong_daily_rate_limit_error_is_surfaced_not_masked_as_pending(): void
    {
        SiteSetting::set('bakong_enabled', '1', 'payment');
        SiteSetting::set('bakong_token', 'test_token_123', 'payment');
        SiteSetting::set('bakong_account_id', 'mesa_kvav1@bkrt', 'payment');

        Http::fake([
            'https://api-bakong.nbc.gov.kh/v1/check_transaction_by_md5' => Http::response([
                'responseCode' => 1,
                'responseMessage' => 'Daily request limit of 100 exceeded. Please try again tomorrow.',
                'errorCode' => 17,
                'data' => null,
            ], 200),
        ]);

        $result = app(BakongService::class)->checkTransactionByMd5(md5('sample-qr'));

        $this->assertFalse($result['paid']);
        $this->assertSame('error', $result['status']);
        $this->assertTrue($result['rate_limited']);
        $this->assertSame(17, $result['error_code']);
        $this->assertStringContainsString('Daily request limit of 100 exceeded', $result['message']);
    }
}
