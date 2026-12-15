@extends('layouts.store')

@section('title', 'Scan Bakong KHQR - ' . $order->order_number)

@section('styles')
<style>
    .khqr-pay-shell {
        max-width: 680px;
        margin: 40px auto 70px;
        padding: 0 20px;
    }

    .khqr-pay-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 20px 50px -12px rgba(15, 23, 42, 0.12);
    }

    .khqr-red-banner {
        background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);
        color: #ffffff;
        padding: 20px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .khqr-brand-pill {
        background: #ffffff;
        color: #e11d48;
        font-weight: 900;
        font-size: 0.95rem;
        padding: 5px 14px;
        border-radius: 9999px;
        letter-spacing: 0.8px;
    }

    .khqr-pay-body {
        padding: 30px 28px;
        text-align: center;
    }

    .khqr-merchant-meta {
        margin-bottom: 18px;
    }

    .khqr-amount-display {
        font-size: 2.15rem;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.6px;
        margin: 6px 0 4px;
    }

    .khqr-svg-wrap {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        background: #ffffff;
        border: 2px solid #fecdd3;
        border-radius: 22px;
        padding: 18px;
        margin: 14px auto 18px;
        box-shadow: 0 10px 28px rgba(225, 29, 72, 0.08);
    }

    .khqr-svg-wrap img {
        width: 240px;
        height: 240px;
        display: block;
    }

    .khqr-live-status {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        padding: 10px 18px;
        border-radius: 9999px;
        font-size: 0.86rem;
        font-weight: 750;
        margin: 6px auto 18px;
    }

    .khqr-pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #2563eb;
        animation: khqrPulse 1.4s infinite;
    }

    @keyframes khqrPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(37, 99, 235, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }

    .khqr-action-row {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    .btn-khqr-primary {
        background: #0f172a;
        color: #ffffff;
        border: none;
        padding: 11px 22px;
        border-radius: 9999px;
        font-weight: 800;
        font-size: 0.88rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-khqr-primary:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    .btn-khqr-secondary {
        background: #f8fafc;
        color: #334155;
        border: 1.5px solid #cbd5e1;
        padding: 10px 20px;
        border-radius: 9999px;
        font-weight: 750;
        font-size: 0.86rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .khqr-banks-strip {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px dashed #e2e8f0;
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="khqr-pay-shell">
    <div class="khqr-pay-card">
        <div class="khqr-red-banner">
            <div style="display:flex; align-items:center; gap:12px;">
                <span class="khqr-brand-pill">KHQR</span>
                <div style="text-align:left;">
                    <div style="font-weight:850; font-size:1rem;">Scan to Pay with Bakong</div>
                    <div style="font-size:0.78rem; opacity:0.9;">Order #{{ $order->order_number }}</div>
                </div>
            </div>
            <div style="font-size:0.85rem; font-weight:800; background:rgba(0,0,0,0.2); padding:6px 14px; border-radius:9999px;">
                ⏳ <span id="khqrCountdown">15:00</span>
            </div>
        </div>

        <div class="khqr-pay-body">
            <div class="khqr-merchant-meta">
                <div style="font-size:0.8rem; letter-spacing:0.5px; font-weight:800; color:#64748b;">
                    <span style="text-transform:uppercase;">{{ $bakongConfig['merchant_name'] ?? 'T-SHIRT ONLINE' }}</span> • <span style="text-transform:none; color:#0f172a;">{{ $bakongConfig['account_id'] ?? '' }}</span>
                </div>
                <div class="khqr-amount-display">
                    @if (($order->khqr_currency ?? 'USD') === 'KHR')
                        {{ number_format((float) $order->khqr_amount) }} ៛
                        <div style="font-size:0.88rem; color:#64748b; font-weight:700;">(${{ number_format($order->total, 2) }} USD)</div>
                    @else
                        ${{ number_format((float) ($order->khqr_amount ?? $order->total), 2) }} USD
                        <div style="font-size:0.88rem; color:#059669; font-weight:700;">≈ @khr($order->total)</div>
                    @endif
                </div>
            </div>

            <div class="khqr-svg-wrap">
                <img src="{{ $qrDataUri }}" alt="Dynamic Bakong KHQR">
                <div style="font-size:0.72rem; color:#64748b; font-weight:700; margin-top:10px; font-family:'JetBrains Mono', monospace;">
                    MD5: {{ substr((string) $order->khqr_md5, 0, 12) }}...
                </div>
            </div>

            <div>
                <div class="khqr-live-status" id="khqrStatusPill">
                    <span class="khqr-pulse-dot" id="khqrPulseDot"></span>
                    <span id="khqrStatusText">កំពុងរង់ចាំការស្កេនទូទាត់... (Auto-checking Bakong)</span>
                </div>
            </div>

            <div id="khqrErrorNotice" style="display:none; max-width:480px; margin:0 auto 14px; padding:10px 14px; border-radius:12px; background:#fef2f2; border:1px solid #fecaca; color:#991b1b; font-size:0.82rem; font-weight:650;"></div>

            <div style="max-width:460px; margin:0 auto 16px; padding:10px 14px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0; color:#475569; font-size:0.81rem; font-weight:650;">
                🔒 ទំព័រនេះនឹងបន្តទៅមុខដោយស្វ័យប្រវត្តិ បន្ទាប់ពីអ្នកស្កេនបាញ់ប្រាក់តាម Bakong រួចរាល់ (មិនទាន់បាញ់លុយមិនអាចបន្តបានទេ)។
            </div>

            <div class="khqr-action-row">
                <button type="button" onclick="checkBakongNow(true)" id="manualVerifyBtn" class="btn-khqr-primary">
                    <span>🔄</span>
                    <span>Verify Payment Now</span>
                </button>
                <a href="{{ $qrDataUri }}" download="KHQR_{{ $order->order_number }}.svg" class="btn-khqr-secondary">
                    <span>⬇️</span>
                    <span>Save QR Image</span>
                </a>
                <a href="{{ route('shop.index') }}" class="btn-khqr-secondary">
                    <span>← Back to Shop</span>
                </a>
            </div>

            <div class="khqr-banks-strip">
                គាំទ្រគ្រប់ធនាគារ KHQR: <strong>Bakong • ABA Mobile • ACLEDA • Wing • Canadia • Sathapana • Prince</strong>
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
    let secondsRemaining = 15 * 60;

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
            btn.innerHTML = '<span>⏳</span><span>Checking Bakong...</span>';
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

            const data = await resp.json();

            if (data.paid) {
                isPaid = true;
                if (errorBox) errorBox.style.display = 'none';
                if (statusPill) {
                    statusPill.style.background = '#ecfdf5';
                    statusPill.style.color = '#065f46';
                    statusPill.style.borderColor = '#6ee7b7';
                }
                if (pulseDot) {
                    pulseDot.style.background = '#10b981';
                    pulseDot.style.animation = 'none';
                }
                if (statusText) {
                    statusText.textContent = '✅ ទូទាត់ជោគជ័យ! កំពុងបញ្ជូនទៅទំព័រវិក្កយបត្រ...';
                }
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 900);
                return;
            }

            if (data.status === 'error' && errorBox) {
                errorBox.style.display = 'block';
                errorBox.textContent = '⚠️ ' + (data.message || 'Bakong API error. Please check Admin Payment Settings.');
            } else if (isManual && errorBox && data.status === 'pending') {
                errorBox.style.display = 'none';
                if (statusText) {
                    statusText.textContent = 'មិនទាន់ឃើញទឹកប្រាក់ចូលនៅឡើយទេ — សូមស្កេនហើយរង់ចាំបន្តិច...';
                }
            }
        } catch (err) {
            console.warn('KHQR poll error:', err);
        } finally {
            isChecking = false;
            if (isManual && btn && !isPaid) {
                btn.disabled = false;
                btn.innerHTML = '<span>🔄</span><span>Verify Payment Now</span>';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        setInterval(updateCountdown, 1000);
        // Poll NBC Bakong API every 3.5 seconds
        setInterval(() => checkBakongNow(false), 3500);
        // Immediate check after 2 seconds
        setTimeout(() => checkBakongNow(false), 2000);
    });
</script>
@endsection
