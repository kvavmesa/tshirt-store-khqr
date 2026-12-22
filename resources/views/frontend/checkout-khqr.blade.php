@extends('layouts.store')

@section('title', 'Scan Bakong KHQR - ' . $order->order_number)

@section('styles')
<style>
    .khqr-pay-shell {
        max-width: 500px;
        margin: 28px auto 56px;
        padding: 0 20px;
    }

    .khqr-pay-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 12px 32px -12px rgba(15, 23, 42, 0.1);
    }

    .khqr-red-banner {
        background: #d91b42;
        color: #ffffff;
        padding: 15px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .khqr-brand-pill {
        background: #ffffff;
        color: #d91b42;
        font-weight: 900;
        font-size: 0.82rem;
        padding: 4px 11px;
        border-radius: 7px;
        letter-spacing: 0.6px;
        flex-shrink: 0;
    }

    .khqr-timer-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        background: rgba(15, 23, 42, 0.22);
        color: #ffffff;
        padding: 5px 11px;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .khqr-pay-body {
        padding: 24px 24px 20px;
        text-align: center;
    }

    .khqr-merchant-meta {
        margin-bottom: 14px;
    }

    .khqr-merchant-line {
        font-size: 0.78rem;
        font-weight: 650;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .khqr-amount-display {
        font-size: 1.95rem;
        font-weight: 850;
        color: #0f172a;
        letter-spacing: -0.03em;
        margin: 4px 0 2px;
        line-height: 1.15;
    }

    .khqr-amount-sub {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 600;
    }

    .khqr-svg-wrap {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        margin: 12px auto 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    }

    .khqr-svg-wrap img {
        width: 215px;
        height: 215px;
        display: block;
    }

    .khqr-md5-caption {
        font-size: 0.7rem;
        color: #94a3b8;
        font-weight: 600;
        margin-top: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .khqr-live-status {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: #f8fafc;
        color: #334155;
        border: 1px solid #e2e8f0;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 600;
        margin: 0 auto 14px;
    }

    .khqr-pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #2563eb;
        flex-shrink: 0;
        animation: khqrPulse 1.5s infinite;
    }

    @keyframes khqrPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.65); }
        70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(37, 99, 235, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }

    .khqr-action-row {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-khqr-primary {
        flex: 1.3;
        min-width: 170px;
        height: 40px;
        background: #0f172a;
        color: #ffffff;
        border: 1px solid #0f172a;
        padding: 0 16px;
        border-radius: 9px;
        font-weight: 650;
        font-size: 0.83rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: background 0.15s ease;
    }

    .btn-khqr-primary:hover {
        background: #1e293b;
        color: #ffffff;
    }

    .btn-khqr-secondary {
        flex: 1;
        min-width: 115px;
        height: 40px;
        background: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0 14px;
        border-radius: 9px;
        font-weight: 600;
        font-size: 0.82rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-khqr-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .khqr-banks-strip {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        font-size: 0.74rem;
        color: #64748b;
        font-weight: 500;
        line-height: 1.5;
    }

    .khqr-banks-strip strong {
        color: #334155;
        font-weight: 650;
    }
</style>
@endsection

@section('content')
<div class="khqr-pay-shell">
    <div class="khqr-pay-card">
        <div class="khqr-red-banner">
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="khqr-brand-pill">KHQR</span>
                <div style="text-align:left;">
                    <div style="font-weight:750; font-size:0.94rem; line-height:1.2;">Scan to Pay with Bakong</div>
                    <div style="font-size:0.74rem; opacity:0.88;">Order #{{ $order->order_number }}</div>
                </div>
            </div>
            <div class="khqr-timer-pill" title="QR Expiration Countdown">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span id="khqrCountdown">05:00</span>
            </div>
        </div>

        <div class="khqr-pay-body">
            <div class="khqr-merchant-meta">
                <div class="khqr-merchant-line">
                    <span style="text-transform:uppercase;">{{ $bakongConfig['merchant_name'] ?? 'T-SHIRT ONLINE' }}</span>
                    <span>•</span>
                    <span style="color:#0f172a; font-family:ui-monospace,SFMono-Regular,Menlo,monospace;">{{ $bakongConfig['account_id'] ?? '' }}</span>
                </div>

                <div class="khqr-amount-display">
                    @if (($order->khqr_currency ?? 'USD') === 'KHR')
                        {{ number_format((float) $order->khqr_amount) }} ៛
                        <div class="khqr-amount-sub">${{ number_format($order->total, 2) }} USD</div>
                    @else
                        ${{ number_format((float) ($order->khqr_amount ?? $order->total), 2) }} USD
                        <div class="khqr-amount-sub">≈ @khr($order->total)</div>
                    @endif
                </div>
            </div>

            <div class="khqr-svg-wrap">
                <img src="{{ $qrDataUri }}" alt="Dynamic Bakong KHQR">
                <div class="khqr-md5-caption">
                    Ref: {{ substr((string) $order->khqr_md5, 0, 12) }}...
                </div>
            </div>

            <div class="khqr-live-status" id="khqrStatusPill">
                <span class="khqr-pulse-dot" id="khqrPulseDot"></span>
                <span id="khqrStatusText">Waiting for payment — auto-verifies once scanned</span>
            </div>

            <div id="khqrErrorNotice" style="display:none; margin:0 auto 12px; padding:9px 12px; border-radius:8px; background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:0.78rem; font-weight:600;"></div>

            <div class="khqr-action-row">
                <button type="button" onclick="checkBakongNow(true)" id="manualVerifyBtn" class="btn-khqr-primary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                    <span>Verify Payment Now</span>
                </button>
                <a href="{{ $qrDataUri }}" download="KHQR_{{ $order->order_number }}.svg" class="btn-khqr-secondary">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    <span>Save QR</span>
                </a>
                <a href="{{ route('shop.index') }}" class="btn-khqr-secondary">
                    <span>Back to Shop</span>
                </a>
            </div>

            <div class="khqr-banks-strip">
                Supported apps: <strong>Bakong • ABA • ACLEDA • Wing • Canadia • Sathapana • Prince</strong>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const checkUrl = "{{ route('checkout.khqr.check', $order->order_number) }}";
    const csrfToken = "{{ csrf_token() }}";
    let isPaid = false;
    let isChecking = false;
    let secondsRemaining = 5 * 60;
    let autoPollTimer = null;
    let autoPollCount = 0;
    const MAX_AUTO_POLLS = 24;

    const verifyBtnDefaultHtml = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg><span>Verify Payment Now</span>`;

    function stopAutoPolling() {
        if (autoPollTimer) {
            clearInterval(autoPollTimer);
            autoPollTimer = null;
        }
    }

    function updateCountdown() {
        const el = document.getElementById('khqrCountdown');
        if (!el || isPaid) return;
        if (secondsRemaining <= 0) {
            el.textContent = 'Refreshing...';
            window.location.reload();
            return;
        }
        secondsRemaining--;
        const mins = String(Math.floor(secondsRemaining / 60)).padStart(2, '0');
        const secs = String(secondsRemaining % 60).padStart(2, '0');
        el.textContent = `${mins}:${secs}`;
    }

    async function checkBakongNow(isManual = false) {
        if (isPaid || isChecking) return;
        isChecking = true;

        const btn = document.getElementById('manualVerifyBtn');
        const statusPill = document.getElementById('khqrStatusPill');
        const statusText = document.getElementById('khqrStatusText');
        const pulseDot = document.getElementById('khqrPulseDot');
        const errorBox = document.getElementById('khqrErrorNotice');

        if (isManual && btn) {
            btn.disabled = true;
            btn.textContent = 'Checking Bakong...';
        }

        try {
            const resp = await fetch(checkUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({})
            });

            if (!resp.ok) {
                let errMsg = `Verification request failed (HTTP ${resp.status}).`;
                try {
                    const errJson = await resp.json();
                    if (errJson && errJson.message) errMsg = errJson.message;
                } catch (_) {}
                if (resp.status === 419) {
                    errMsg = 'Session expired (HTTP 419). Please refresh this page and click Verify Payment Now.';
                    stopAutoPolling();
                }
                if (errorBox) {
                    errorBox.style.display = 'block';
                    errorBox.textContent = errMsg;
                }
                return;
            }

            const data = await resp.json();

            if (data.paid) {
                isPaid = true;
                stopAutoPolling();
                if (errorBox) errorBox.style.display = 'none';
                if (statusPill) {
                    statusPill.style.background = '#ecfdf5';
                    statusPill.style.color = '#15803d';
                    statusPill.style.borderColor = '#bbf7d0';
                }
                if (pulseDot) {
                    pulseDot.style.background = '#16a34a';
                    pulseDot.style.animation = 'none';
                }
                if (statusText) {
                    statusText.textContent = 'Payment received! Redirecting to your receipt...';
                }
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 900);
                return;
            }

            if (data.status === 'error' && errorBox) {
                stopAutoPolling();
                errorBox.style.display = 'block';
                errorBox.textContent = data.rate_limited
                    ? `${data.message} (អស់កូតាសួរ Bakong 100 ដង/ថ្ងៃ — សូមរង់ចាំថ្ងៃស្អែក ឬប្រើ Token ថ្មី/គណនី Bakong Merchant)`
                    : (data.message || 'Bakong API error. Please check Admin Payment Settings.');
                if (statusText) {
                    statusText.textContent = 'Auto-verify paused due to Bakong API error';
                }
            } else if (isManual && errorBox && data.status === 'pending') {
                errorBox.style.display = 'none';
                if (statusText) {
                    statusText.textContent = 'Not yet received — please scan QR and wait a moment...';
                }
            }
        } catch (err) {
            console.warn('KHQR poll error:', err);
            if (isManual && errorBox) {
                errorBox.style.display = 'block';
                errorBox.textContent = 'Network error checking payment status. Please check your connection and try again.';
            }
        } finally {
            isChecking = false;
            if (isManual && btn && !isPaid) {
                btn.disabled = false;
                btn.innerHTML = verifyBtnDefaultHtml;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        setInterval(updateCountdown, 1000);
        // Poll every 10s (after 8s initial delay) to conserve Bakong API's 100 req/day quota
        autoPollTimer = setInterval(() => {
            if (++autoPollCount >= MAX_AUTO_POLLS) {
                stopAutoPolling();
                return;
            }
            checkBakongNow(false);
        }, 10000);
        setTimeout(() => checkBakongNow(false), 8000);
    });
</script>
@endsection
