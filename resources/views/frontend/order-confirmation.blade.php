@extends('layouts.store')

@section('title', 'Order Confirmed #' . $order->order_number . ' — T-Shirt Online')

@section('styles')
<style>
    /* ==========================================================================
       CLEAN ORDER CONFIRMATION UI
       ========================================================================== */
    .confirm-container {
        max-width: 880px;
        margin: 36px auto 84px;
        padding: 0 20px;
    }

    /* 1. Stacked Clean Hero */
    .confirm-hero {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin-bottom: 28px;
    }

    .confirm-check-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #ecfdf5;
        border: 1.5px solid #a7f3d0;
        color: #059669;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .confirm-eyebrow-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 9999px;
        color: #15803d;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .confirm-title {
        font-size: clamp(1.75rem, 3.5vw, 2.25rem);
        font-weight: 850;
        letter-spacing: -0.03em;
        color: #0f172a;
        margin: 0 0 8px 0;
        line-height: 1.15;
    }

    .confirm-desc {
        color: #64748b;
        font-size: 0.94rem;
        max-width: 540px;
        margin: 0 auto;
        line-height: 1.55;
    }

    .confirm-desc strong {
        color: #0f172a;
        font-weight: 650;
    }

    /* Subtle Admin Quick Bar */
    .admin-quick-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
        margin-bottom: 18px;
        font-size: 0.82rem;
    }

    .admin-quick-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 650;
        color: #334155;
    }

    .admin-quick-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #0f172a;
    }

    .admin-quick-link {
        color: #0f172a;
        font-weight: 650;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.78rem;
        transition: background 0.15s, border-color 0.15s;
    }

    .admin-quick-link:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    /* 2. Lifecycle Progress Stepper */
    .lifecycle-stepper-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 20px;
    }

    .stepper-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        position: relative;
        gap: 12px;
    }

    .stepper-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
        z-index: 2;
    }

    .step-icon-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        color: #94a3b8;
        transition: all 0.2s;
    }

    .step-icon-circle.is-done {
        background: #ecfdf5;
        border-color: #10b981;
        color: #059669;
    }

    .step-icon-circle.is-active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
        box-shadow: 0 0 0 4px #f1f5f9;
    }

    .step-icon-circle.is-cancelled {
        background: #fef2f2;
        border-color: #ef4444;
        color: #dc2626;
    }

    .step-label {
        font-size: 0.81rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 2px;
    }

    .step-sub {
        font-size: 0.72rem;
        color: #64748b;
        font-weight: 500;
    }

    .stepper-track-bar {
        position: absolute;
        top: 18px;
        left: 12%;
        right: 12%;
        height: 2px;
        background: #e2e8f0;
        z-index: 1;
        border-radius: 999px;
    }

    .stepper-track-fill {
        height: 100%;
        background: #10b981;
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    /* 3. Main Receipt Card */
    .order-receipt-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        text-align: left;
        margin-bottom: 22px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .receipt-meta-banner {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 26px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .receipt-meta-cell {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .meta-eyebrow {
        font-size: 0.69rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .meta-headline-val {
        font-size: 0.98rem;
        font-weight: 750;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .order-ref-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        color: #0f172a;
        font-size: 0.95rem;
    }

    .btn-copy-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 7px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }

    .btn-copy-chip:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .tracking-link-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        padding: 3px 9px;
        border-radius: 7px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.8rem;
        font-weight: 650;
        text-decoration: none;
        transition: border-color 0.15s, background 0.15s;
    }

    .tracking-link-pill:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .status-badge-clean {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 0.76rem;
        font-weight: 650;
    }

    .status-dot-clean {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #16a34a;
    }

    .total-paid-figure {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
    }

    .receipt-body-content {
        padding: 24px 26px;
    }

    .items-header-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
    }

    .items-header-title {
        font-size: 0.96rem;
        font-weight: 750;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .items-count-badge {
        font-size: 0.72rem;
        font-weight: 650;
        background: #f1f5f9;
        color: #475569;
        padding: 2px 8px;
        border-radius: 9999px;
    }

    .item-luxury-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .item-luxury-row:last-child {
        border-bottom: none;
    }

    .item-media-box {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .item-thumb-img {
        width: 54px;
        height: 54px;
        border-radius: 10px;
        object-fit: cover;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }

    .item-title-meta {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .item-name-heading {
        font-weight: 700;
        font-size: 0.92rem;
        color: #0f172a;
        line-height: 1.3;
    }

    .item-pills-row {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .item-spec-pill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .item-pricing-box {
        text-align: right;
    }

    .item-line-total {
        font-size: 0.96rem;
        font-weight: 750;
        color: #0f172a;
    }

    .item-unit-note {
        font-size: 0.72rem;
        color: #94a3b8;
        font-weight: 500;
        margin-top: 2px;
    }

    .receipt-split-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .detail-card-panel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
    }

    .detail-panel-title {
        font-size: 0.76rem;
        font-weight: 750;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e2e8f0;
    }

    .detail-panel-content {
        color: #334155;
        font-size: 0.86rem;
        line-height: 1.55;
    }

    .detail-recipient-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.92rem;
        margin-bottom: 2px;
    }

    .detail-phone-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #64748b;
        font-size: 0.8rem;
        margin-top: 6px;
        font-weight: 500;
    }

    .payment-verified-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 650;
        margin-top: 8px;
    }

    .receipt-ledger-box {
        margin-top: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ledger-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.86rem;
        color: #64748b;
        font-weight: 500;
    }

    .ledger-row.is-total {
        margin-top: 6px;
        padding-top: 10px;
        border-top: 1px solid #e2e8f0;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
    }

    /* 4. Action Buttons */
    .actions-cta-dock {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .btn-cta-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        padding: 0 20px;
        background: #0f172a;
        border: 1px solid #0f172a;
        color: #ffffff !important;
        font-weight: 650;
        font-size: 0.86rem;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.15s, transform 0.15s;
    }

    .btn-cta-primary:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    .btn-cta-secondary {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 42px;
        padding: 0 18px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.15s, border-color 0.15s;
    }

    .btn-cta-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    /* 5. Support Strip */
    .support-concierge-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        text-align: left;
    }

    .concierge-text h4 {
        margin: 0 0 2px;
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
    }

    .concierge-text p {
        margin: 0;
        font-size: 0.8rem;
        color: #64748b;
    }

    .concierge-links {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .concierge-pill-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 6px 13px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #0f172a;
        text-decoration: none;
        transition: background 0.15s, border-color 0.15s;
    }

    .concierge-pill-link:hover {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    @media (max-width: 768px) {
        .receipt-meta-banner {
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            padding: 16px;
        }
        .receipt-body-content {
            padding: 18px 16px;
        }
        .receipt-split-grid {
            grid-template-columns: 1fr;
        }
        .stepper-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .stepper-track-bar {
            display: none;
        }
        .support-concierge-card {
            flex-direction: column;
            align-items: flex-start;
        }
        .actions-cta-dock {
            flex-direction: column;
            width: 100%;
        }
        .actions-cta-dock a {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
    @php
        $currentStatus = strtolower($order->status ?? 'processing');
        $isPaid = in_array($currentStatus, ['processing', 'shipped', 'delivered']) || $order->payment_method === 'Credit Card' || !empty($order->paid_at);

        if (in_array($currentStatus, ['cancelled', 'cancel', 'canceled'])) {
            $step2Class = 'is-cancelled';
            $step2Label = 'Order Cancelled';
            $step2Sub = 'Not processed';
        } elseif ($isPaid) {
            $step2Class = 'is-done';
            $step2Label = 'Payment Verified';
            $step2Sub = $order->payment_method === 'QR Code' ? 'KHQR Paid' : ($order->payment_method === 'Cash on Delivery' ? 'Cash on Delivery' : $order->payment_method);
        } else {
            $step2Class = 'is-active';
            $step2Label = 'Payment Pending';
            $step2Sub = $order->payment_method === 'Cash on Delivery' ? 'Pay upon Delivery' : 'Awaiting Review';
        }

        if (in_array($currentStatus, ['shipped', 'delivered'])) {
            $step3Class = 'is-done';
            $step3Label = 'Production Complete';
            $step3Sub = 'Ready to ship';
        } elseif ($currentStatus === 'processing') {
            $step3Class = 'is-active';
            $step3Label = 'In Production';
            $step3Sub = 'Preparing order';
        } else {
            $step3Class = '';
            $step3Label = 'In Production';
            $step3Sub = 'Queued';
        }

        if ($currentStatus === 'delivered') {
            $step4Class = 'is-done';
            $step4Label = 'Delivered';
            $step4Sub = 'Completed';
        } elseif ($currentStatus === 'shipped') {
            $step4Class = 'is-active';
            $step4Label = 'Out for Delivery';
            $step4Sub = $order->tracking_code ?: ($order->delivery_method . ' Courier');
        } else {
            $step4Class = '';
            $step4Label = 'Out for Delivery';
            $step4Sub = $order->delivery_method . ' Courier';
        }

        if (in_array($currentStatus, ['cancelled', 'cancel', 'canceled'])) {
            $trackWidth = '0%';
        } elseif ($currentStatus === 'pending') {
            $trackWidth = $isPaid ? '33%' : '15%';
        } elseif ($currentStatus === 'processing') {
            $trackWidth = '62%';
        } elseif ($currentStatus === 'shipped') {
            $trackWidth = '86%';
        } elseif ($currentStatus === 'delivered') {
            $trackWidth = '100%';
        } else {
            $trackWidth = '62%';
        }
    @endphp

    <div class="confirm-container">
        <!-- 1. Clean Stacked Hero -->
        <div class="confirm-hero">
            <div class="confirm-check-circle">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <div class="confirm-eyebrow-pill">
                <span>Order Confirmed</span>
                <span>•</span>
                <span>{{ ucfirst($order->status ?? 'Processing') }}</span>
            </div>
            <h1 class="confirm-title">Thank you for your order</h1>
            <p class="confirm-desc">
                We've received your order and our team is preparing your items. An official receipt has been sent to <strong>{{ $order->customer_email }}</strong>.
            </p>
        </div>

        @if(Auth::check() && Auth::user()->role === 'admin')
            <!-- Clean Subtle Admin Link Bar -->
            <div class="admin-quick-bar">
                <span class="admin-quick-badge">
                    <span class="admin-quick-dot"></span>
                    <span>Admin Preview • Order #{{ $order->order_number }}</span>
                </span>
                <a href="{{ route('admin.orders.show', $order->id) }}" target="_blank" class="admin-quick-link">
                    <span>Manage in Admin Panel</span>
                    <span>↗</span>
                </a>
            </div>
        @endif

        <!-- 2. Lifecycle Progress Stepper -->
        <div class="lifecycle-stepper-card">
            <div class="stepper-grid">
                <div class="stepper-track-bar">
                    <div class="stepper-track-fill" style="width: {{ $trackWidth }};"></div>
                </div>

                <div class="stepper-item">
                    <div class="step-icon-circle is-done">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <div class="step-label">Order Placed</div>
                    <div class="step-sub">{{ $order->created_at->format('M d, h:i A') }}</div>
                </div>

                <div class="stepper-item">
                    <div class="step-icon-circle {{ $step2Class }}">
                        @if($step2Class === 'is-done')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        @elseif($step2Class === 'is-cancelled')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        @else
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg>
                        @endif
                    </div>
                    <div class="step-label">{{ $step2Label }}</div>
                    <div class="step-sub">{{ $step2Sub }}</div>
                </div>

                <div class="stepper-item">
                    <div class="step-icon-circle {{ $step3Class }}">
                        @if($step3Class === 'is-done')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        @else
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15 14"></polyline></svg>
                        @endif
                    </div>
                    <div class="step-label">{{ $step3Label }}</div>
                    <div class="step-sub">{{ $step3Sub }}</div>
                </div>

                <div class="stepper-item">
                    <div class="step-icon-circle {{ $step4Class }}">
                        @if($step4Class === 'is-done')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        @else
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        @endif
                    </div>
                    <div class="step-label">{{ $step4Label }}</div>
                    <div class="step-sub">{{ $step4Sub }}</div>
                </div>
            </div>
        </div>

        <!-- 3. Main Receipt Card -->
        <div class="order-receipt-card">
            <div class="receipt-meta-banner">
                <div class="receipt-meta-cell">
                    <span class="meta-eyebrow">Order Reference</span>
                    <div class="meta-headline-val">
                        <span class="order-ref-code" id="orderRefText">#{{ $order->order_number }}</span>
                        <button type="button" class="btn-copy-chip" id="copyRefBtn" onclick="copyOrderRef('{{ $order->order_number }}')" title="Copy Order Number">
                            <span id="copyBtnLabel">Copy</span>
                        </button>
                    </div>
                </div>

                <div class="receipt-meta-cell">
                    <span class="meta-eyebrow">Tracking Code</span>
                    <div class="meta-headline-val">
                        <a href="{{ route('order.track', ['code' => $order->tracking_code]) }}" class="tracking-link-pill">
                            <span>{{ $order->tracking_code }}</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>

                <div class="receipt-meta-cell">
                    <span class="meta-eyebrow">Status</span>
                    <div class="meta-headline-val">
                        <span class="status-badge-clean">
                            <span class="status-dot-clean"></span>
                            <span>{{ $order->status ?? 'Processing' }}</span>
                        </span>
                    </div>
                </div>

                <div class="receipt-meta-cell">
                    <span class="meta-eyebrow">Total Paid</span>
                    <div class="meta-headline-val">
                        <span class="total-paid-figure">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="receipt-body-content">
                <div class="items-header-bar">
                    <div class="items-header-title">
                        <span>Order Items</span>
                        <span class="items-count-badge">{{ $order->items->count() }} {{ Str::plural('Item', $order->items->count()) }}</span>
                    </div>
                </div>

                @foreach ($order->items as $item)
                    <div class="item-luxury-row">
                        <div class="item-media-box">
                            <img src="{{ asset($item->image) }}" alt="{{ $item->product_name }}" class="item-thumb-img" onerror="this.src='/images/placeholder.jpg';">
                            <div class="item-title-meta">
                                <span class="item-name-heading">{{ $item->product_name }}</span>
                                <div class="item-pills-row">
                                    <span class="item-spec-pill">Size: {{ $item->size }}</span>
                                    @if ($item->color)
                                        <span class="item-spec-pill">Color: {{ $item->color }}</span>
                                    @endif
                                    <span class="item-spec-pill">Qty: {{ $item->quantity }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="item-pricing-box">
                            <div class="item-line-total">${{ number_format($item->price * $item->quantity, 2) }}</div>
                            @if ($item->quantity > 1)
                                <div class="item-unit-note">${{ number_format($item->price, 2) }} each</div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="receipt-split-grid">
                    <div class="detail-card-panel">
                        <div class="detail-panel-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span>Shipping Address</span>
                        </div>
                        <div class="detail-panel-content">
                            <div class="detail-recipient-name">{{ $order->customer_name }}</div>
                            <div>{{ $order->shipping_address }}</div>
                            <div>{{ $order->city }}, {{ $order->postal_code }}</div>
                            @if ($order->customer_phone)
                                <div class="detail-phone-tag">{{ $order->customer_phone }}</div>
                            @endif
                            @if ($order->notes)
                                <div style="margin-top:8px; font-size:0.78rem; color:#64748b; background:#ffffff; padding:6px 10px; border-radius:8px; border:1px solid #e2e8f0;">
                                    Note: {{ $order->notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="detail-card-panel">
                        <div class="detail-panel-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                            <span>Delivery &amp; Payment</span>
                        </div>
                        <div class="detail-panel-content">
                            <div><strong>Delivery:</strong> {{ $order->delivery_method }} Courier</div>
                            <div style="margin-top:3px;">
                                <strong>Method:</strong>
                                <span>{{ $order->payment_method === 'QR Code' ? 'Bakong KHQR' : $order->payment_method }}</span>
                            </div>
                            @if ($order->payment_reference)
                                <div style="font-size:0.78rem; color:#475569; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; margin-top:4px; word-break:break-all;">
                                    Ref: {{ $order->payment_reference }}
                                </div>
                            @endif
                            @if ($isPaid)
                                <div class="payment-verified-badge">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>{{ !empty($order->paid_at) ? 'KHQR Verified' : 'Payment Confirmed' }}</span>
                                </div>
                            @else
                                <div class="payment-verified-badge" style="background:#fffbeb; color:#b45309; border-color:#fde68a;">
                                    <span>Pending Verification</span>
                                </div>
                                @if (!empty($order->khqr_md5) && $order->payment_method === 'QR Code')
                                    <div style="margin-top:10px;">
                                        <a href="{{ route('checkout.khqr.pay', $order->order_number) }}" style="display:inline-flex; align-items:center; gap:6px; background:#0f172a; color:#ffffff; padding:7px 14px; border-radius:8px; font-size:0.78rem; font-weight:650; text-decoration:none;">
                                            <span>Pay with Bakong KHQR</span>
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <div class="receipt-ledger-box">
                    <div class="ledger-row">
                        <span>Subtotal</span>
                        <span style="font-weight:650; color:#0f172a;">${{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    <div class="ledger-row">
                        <span>Shipping</span>
                        <span style="font-weight:650; color:#0f172a;">
                            @if ($order->shipping_fee > 0)
                                ${{ number_format($order->shipping_fee, 2) }}
                            @else
                                <span style="color:#15803d;">Free</span>
                            @endif
                        </span>
                    </div>

                    @if ($order->discount > 0)
                        <div class="ledger-row" style="color:#15803d;">
                            <span>Discount</span>
                            <span style="font-weight:650;">-${{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="ledger-row is-total">
                        <span>Total Paid</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Action Buttons -->
        <div class="actions-cta-dock">
            <a href="{{ route('order.invoice', $order->order_number) }}?download=1" target="_blank" class="btn-cta-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Download Invoice (PDF)</span>
            </a>

            <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank" class="btn-cta-secondary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Print Invoice</span>
            </a>

            <a href="{{ route('order.track', ['code' => $order->tracking_code]) }}" class="btn-cta-secondary">
                <span>Track Delivery</span>
                <span>→</span>
            </a>

            <a href="{{ route('shop.index') }}" class="btn-cta-secondary">
                <span>Continue Shopping</span>
            </a>
        </div>

        <!-- 5. Minimal Support Bar -->
        <div class="support-concierge-card">
            <div class="concierge-text">
                <h4>Need help with your order?</h4>
                <p>Our support team is available 7 days a week.</p>
            </div>
            <div class="concierge-links">
                <a href="https://t.me/Tdelivery4_bot" target="_blank" class="concierge-pill-link">Telegram Support</a>
                <a href="{{ route('contact') }}" class="concierge-pill-link">Contact Us ↗</a>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function copyOrderRef(text) {
        if (!navigator.clipboard) {
            const input = document.createElement('input');
            input.value = text;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showCopiedUI();
            return;
        }

        navigator.clipboard.writeText(text).then(function() {
            showCopiedUI();
        });
    }

    function showCopiedUI() {
        const label = document.getElementById('copyBtnLabel');
        const btn = document.getElementById('copyRefBtn');
        if (label && btn) {
            const originalText = label.textContent;
            label.textContent = 'Copied!';
            btn.style.background = '#0f172a';
            btn.style.color = '#ffffff';
            btn.style.borderColor = '#0f172a';
            setTimeout(function() {
                label.textContent = originalText;
                btn.style.background = '';
                btn.style.color = '';
                btn.style.borderColor = '';
            }, 2000);
        }
    }
</script>
@endsection
