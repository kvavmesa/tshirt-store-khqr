@extends('layouts.store')

@section('title', 'Track Your Package — T-Shirt Online')

@section('styles')
<style>
    /* -------------------------------------------------------------
       TRACKING PAGE — CLEAN MINIMAL SAAS UI
    ------------------------------------------------------------- */
    .track-wrap {
        max-width: 920px;
        margin: 40px auto 84px;
        padding: 0 20px;
    }

    /* Hero Header */
    .track-hero-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .track-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 5px 13px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .track-badge-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.16);
    }

    .track-hero-title {
        font-size: clamp(1.75rem, 3.2vw, 2.25rem);
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.03em;
        margin-bottom: 8px;
        line-height: 1.15;
    }

    .track-hero-sub {
        font-size: 0.94rem;
        color: #64748b;
        max-width: 540px;
        margin: 0 auto;
        line-height: 1.55;
    }

    /* Clean Search Command Card */
    .track-search-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .track-search-card:focus-within {
        border-color: #cbd5e1;
        box-shadow: 0 6px 20px -6px rgba(15, 23, 42, 0.08);
    }

    .search-track-form {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
    }

    .search-input-icon {
        position: absolute;
        left: 15px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        pointer-events: none;
    }

    .track-input {
        width: 100%;
        height: 46px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        padding: 0 16px 0 42px;
        border-radius: 10px;
        font-size: 0.92rem;
        font-weight: 600;
        outline: none;
        transition: all 0.16s ease;
    }

    .track-input::placeholder {
        color: #94a3b8;
        font-weight: 500;
    }

    .track-input:focus {
        background: #ffffff;
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.07);
    }

    .track-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        background: #0f172a;
        color: #ffffff;
        border: 1px solid #0f172a;
        padding: 0 22px;
        border-radius: 10px;
        font-size: 0.88rem;
        font-weight: 650;
        cursor: pointer;
        transition: background 0.16s ease, transform 0.16s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .track-btn-submit:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    .track-hint-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 0.78rem;
        color: #64748b;
        flex-wrap: wrap;
    }

    .track-hint-text {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .track-hint-link {
        color: #0f172a;
        font-weight: 650;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .track-hint-link:hover {
        text-decoration: underline;
    }

    /* Empty Pre-Search Minimal Steps Strip */
    .track-guide-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 18px;
    }

    .track-guide-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
    }

    .track-guide-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }

    .track-guide-title {
        font-size: 0.86rem;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 4px;
    }

    .track-guide-desc {
        font-size: 0.78rem;
        color: #64748b;
        line-height: 1.45;
    }

    /* Result Card */
    .timeline-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    /* Header Bar within Result */
    .tracking-result-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        padding-bottom: 22px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 24px;
    }

    .tracking-code-pill-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tracking-code-title {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }

    .tracking-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 1rem;
        font-weight: 750;
        padding: 6px 12px;
        border-radius: 9px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        letter-spacing: 0.02em;
    }

    .copy-btn-mini {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        border-radius: 8px;
        height: 34px;
        padding: 0 11px;
        font-size: 0.76rem;
        font-weight: 650;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }

    .copy-btn-mini:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    /* Status Pill Variants */
    .status-badge-lg {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        border-radius: 9999px;
        font-size: 0.80rem;
        font-weight: 700;
    }

    .status-badge-processing {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }

    .status-badge-shipped {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .status-badge-delivered {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .status-badge-cancelled {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .pulse-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }

    .pulse-dot.amber {
        background: #f59e0b;
        animation: pulseAmber 1.8s infinite;
    }

    .pulse-dot.blue {
        background: #2563eb;
        animation: pulseBlue 1.8s infinite;
    }

    .pulse-dot.green {
        background: #16a34a;
    }

    @keyframes pulseAmber {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.65); }
        70% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    @keyframes pulseBlue {
        0% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.65); }
        70% { box-shadow: 0 0 0 6px rgba(37, 99, 235, 0); }
        100% { box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
    }

    /* ETA Banner */
    .eta-banner {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .eta-banner-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .eta-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .eta-title {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .eta-val {
        font-size: 0.98rem;
        font-weight: 750;
        color: #0f172a;
        margin-top: 2px;
    }

    .eta-method-pill {
        font-size: 0.75rem;
        font-weight: 650;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        padding: 5px 12px;
        border-radius: 9999px;
    }

    /* Modern 4-Step Stepper */
    .stepper-container {
        margin: 28px 0 34px;
        padding: 0 8px;
        position: relative;
    }

    .stepper-track-bg {
        position: absolute;
        top: 21px;
        left: 54px;
        right: 54px;
        height: 3px;
        background: #e2e8f0;
        border-radius: 9999px;
        z-index: 1;
    }

    .stepper-track-fill {
        position: absolute;
        top: 21px;
        left: 54px;
        height: 3px;
        background: #0f172a;
        border-radius: 9999px;
        z-index: 2;
        transition: width 0.4s ease;
    }

    .stepper-nodes-row {
        position: relative;
        z-index: 3;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .step-item-node {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        width: 120px;
    }

    .step-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        transition: all 0.25s ease;
        margin-bottom: 10px;
    }

    .step-item-node.completed .step-circle {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }

    .step-item-node.active .step-circle {
        background: #ffffff;
        border-color: #0f172a;
        color: #0f172a;
        box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.10);
    }

    .step-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 2px;
        line-height: 1.3;
    }

    .step-item-node.completed .step-title,
    .step-item-node.active .step-title {
        color: #0f172a;
    }

    .step-desc {
        font-size: 0.73rem;
        font-weight: 500;
        color: #94a3b8;
        line-height: 1.3;
    }

    .step-item-node.completed .step-desc,
    .step-item-node.active .step-desc {
        color: #64748b;
    }

    /* Detail Grid (2-Column Cards) */
    .track-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 26px;
    }

    .info-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
    }

    .info-card-header {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.76rem;
        font-weight: 750;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .info-data-row {
        margin-bottom: 12px;
    }

    .info-data-row:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-size: 0.74rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 2px;
    }

    .info-value-bold {
        font-size: 0.92rem;
        font-weight: 750;
        color: #0f172a;
    }

    .info-value-sub {
        font-size: 0.84rem;
        color: #334155;
        line-height: 1.45;
    }

    /* Package Items Section */
    .package-items-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 18px;
    }

    .package-items-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
        flex-wrap: wrap;
        gap: 10px;
    }

    .package-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
        gap: 14px;
    }

    .package-item-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .item-thumb-box {
        width: 48px;
        height: 48px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
    }

    .item-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-meta-col {
        flex: 1;
        min-width: 0;
    }

    .item-title-text {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .item-badge-pill {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        margin-top: 4px;
    }

    .item-price-col {
        text-align: right;
        flex-shrink: 0;
    }

    .item-price-val {
        font-size: 0.90rem;
        font-weight: 750;
        color: #0f172a;
    }

    .item-qty-val {
        font-size: 0.74rem;
        color: #64748b;
        font-weight: 600;
    }

    /* Action Toolbar at Bottom */
    .track-actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .action-link-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 40px;
        padding: 0 16px;
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 650;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .action-link-default {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
    }

    .action-link-default:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .action-link-primary {
        background: #0f172a;
        border: 1px solid #0f172a;
        color: #ffffff;
    }

    .action-link-primary:hover {
        background: #1e293b;
        color: #ffffff;
    }

    /* Empty state card */
    .empty-track-box {
        text-align: center;
        padding: 44px 24px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .empty-track-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
    }

    @media (max-width: 768px) {
        .track-details-grid,
        .track-guide-grid {
            grid-template-columns: 1fr;
        }
        .timeline-card {
            padding: 20px;
        }
    }

    @media (max-width: 640px) {
        .search-track-form {
            flex-direction: column;
            align-items: stretch;
        }
        .stepper-container {
            margin: 22px 0 26px;
        }
        .stepper-track-bg, .stepper-track-fill {
            left: 30px;
            right: 30px;
            top: 19px;
        }
        .step-item-node {
            width: 76px;
        }
        .step-circle {
            width: 38px;
            height: 38px;
        }
        .step-title {
            font-size: 0.75rem;
        }
        .step-desc {
            font-size: 0.68rem;
        }
    }
</style>
@endsection

@section('content')

<div class="track-wrap">
    <!-- Hero Header -->
    <div class="track-hero-header">
        <span class="track-hero-badge">
            <span class="track-badge-dot"></span>
            <span>Real-Time Tracking</span>
        </span>
        <h1 class="track-hero-title">Track Your Package</h1>
        <p class="track-hero-sub">
            បញ្ចូលលេខកូដតាមដានទំនិញ (Tracking Code) ឬលេខបញ្ជាទិញ (Order Number) ដើម្បីពិនិត្យមើលស្ថានភាពដឹកជញ្ជូនជាក់ស្តែង។
        </p>
    </div>

    <!-- Search Form Card -->
    <div class="track-search-card">
        <form action="{{ route('order.track') }}" method="GET" class="search-track-form">
            <div class="search-input-wrap">
                <span class="search-input-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input type="text" name="code" class="track-input" placeholder="e.g. TRK-20261105-... or TC-..." value="{{ $trackingQuery }}" required autofocus>
            </div>
            <button type="submit" class="track-btn-submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
                <span>Track Package</span>
            </button>
        </form>

        @if(!$order && empty($trackingQuery))
            <div class="track-hint-row">
                <span class="track-hint-text">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                    <span>You can find your tracking code on your order confirmation or invoice.</span>
                </span>
                @auth
                    <a href="{{ route('order.history') }}" class="track-hint-link">
                        <span>View My Orders</span>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                @endauth
            </div>
        @endif
    </div>

    @if(!$order && empty($trackingQuery))
        <div class="track-guide-grid">
            <div class="track-guide-card">
                <div class="track-guide-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                </div>
                <div class="track-guide-title">1. Enter Order Code</div>
                <div class="track-guide-desc">Use your <code style="font-size:0.74rem; color:#0f172a; background:#f1f5f9; padding:1px 5px; border-radius:4px;">TC-...</code> order number or <code style="font-size:0.74rem; color:#0f172a; background:#f1f5f9; padding:1px 5px; border-radius:4px;">TRK-...</code> shipment ID.</div>
            </div>
            <div class="track-guide-card">
                <div class="track-guide-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                </div>
                <div class="track-guide-title">2. Live Courier Progress</div>
                <div class="track-guide-desc">Check packing, dispatch, and real-time transit milestones at a glance.</div>
            </div>
            <div class="track-guide-card">
                <div class="track-guide-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <div class="track-guide-title">3. Delivery & Receipt</div>
                <div class="track-guide-desc">Download your invoice or reach courier support anytime from your order page.</div>
            </div>
        </div>
    @endif

    @if ($order)
        @php
            $statusRaw = strtolower(trim($order->status));
            $displayTrackingCode = $order->tracking_code ?: ('TRK-' . date('Ymd', strtotime($order->created_at)) . '-' . $order->id);

            // Stepper state calculations
            $isCancelled = in_array($statusRaw, ['cancelled', 'cancel', 'canceled']);
            $isDelivered = in_array($statusRaw, ['delivered', 'completed']);
            $isShipped = in_array($statusRaw, ['shipped', 'in_transit', 'out_for_delivery']) || $isDelivered;
            $isProcessing = in_array($statusRaw, ['processing', 'confirmed', 'paid', 'pending']) || $isShipped;

            $fillWidth = '12%';
            if ($isCancelled) {
                $fillWidth = '0%';
            } elseif ($isDelivered) {
                $fillWidth = '100%';
            } elseif ($isShipped) {
                $fillWidth = '66%';
            } elseif ($isProcessing) {
                $fillWidth = '33%';
            }

            // Estimated Delivery Date calculation
            $orderDate = $order->created_at ?: now();
            if ($order->delivery_method === 'Express') {
                $etaStart = $orderDate->copy()->addDays(1)->format('D, M d');
                $etaEnd = $orderDate->copy()->addDays(2)->format('D, M d');
                $etaDays = '1 - 2 Business Days';
            } else {
                $etaStart = $orderDate->copy()->addDays(2)->format('D, M d');
                $etaEnd = $orderDate->copy()->addDays(4)->format('D, M d');
                $etaDays = '2 - 4 Business Days';
            }
        @endphp

        <!-- Main Tracking Result Panel -->
        <div class="timeline-card">

            <!-- Result Header -->
            <div class="tracking-result-header">
                <div>
                    <div class="tracking-code-title">Tracking Number / លេខកូដតាមដាន</div>
                    <div class="tracking-code-pill-wrap">
                        <span class="tracking-code-badge" id="trackingCodeText">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13"></rect>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                <circle cx="18.5" cy="18.5" r="2.5"></circle>
                            </svg>
                            <span>{{ $displayTrackingCode }}</span>
                        </span>
                        <button type="button" class="copy-btn-mini" onclick="copyTrackingCode('{{ $displayTrackingCode }}')">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                            <span id="copyBtnLabel">Copy</span>
                        </button>
                    </div>
                </div>

                <!-- Live Status Badge -->
                <div style="text-align:right;">
                    <div class="tracking-code-title">Current Status / ស្ថានភាពបច្ចុប្បន្ន</div>
                    @if ($isCancelled)
                        <span class="status-badge-lg status-badge-cancelled">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            <span>Cancelled</span>
                        </span>
                    @elseif ($isDelivered)
                        <span class="status-badge-lg status-badge-delivered">
                            <span class="pulse-dot green"></span>
                            <span>Delivered Successfully</span>
                        </span>
                    @elseif ($isShipped)
                        <span class="status-badge-lg status-badge-shipped">
                            <span class="pulse-dot blue"></span>
                            <span>In Transit / On the Way</span>
                        </span>
                    @else
                        <span class="status-badge-lg status-badge-processing">
                            <span class="pulse-dot amber"></span>
                            <span>Processing & Packing</span>
                        </span>
                    @endif
                    <div style="font-size:0.75rem; color:#64748b; margin-top:5px; font-weight:600;">
                        Order #{{ $order->order_number }}
                    </div>
                </div>
            </div>

            <!-- Estimated Delivery Banner -->
            @if (!$isCancelled)
                <div class="eta-banner">
                    <div class="eta-banner-left">
                        <div class="eta-icon-box">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13"></rect>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                <circle cx="18.5" cy="18.5" r="2.5"></circle>
                            </svg>
                        </div>
                        <div>
                            <div class="eta-title">
                                @if($isDelivered) Package Delivered @else Estimated Arrival Window @endif
                            </div>
                            <div class="eta-val">
                                @if($isDelivered)
                                    Delivered on {{ $order->updated_at ? $order->updated_at->format('M d, Y') : now()->format('M d, Y') }}
                                @else
                                    {{ $etaStart }} &ndash; {{ $etaEnd }} ({{ $etaDays }})
                                @endif
                            </div>
                        </div>
                    </div>
                    <span class="eta-method-pill">
                        {{ $order->delivery_method ?: 'Standard' }} Delivery
                    </span>
                </div>
            @else
                <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:14px 18px; margin-bottom:28px; display:flex; align-items:center; gap:12px; color:#991b1b;">
                    <div style="width:36px; height:36px; border-radius:9px; background:#fee2e2; color:#dc2626; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    </div>
                    <div>
                        <div style="font-weight:750; font-size:0.92rem;">Order Cancelled</div>
                        <div style="font-size:0.80rem; color:#b91c1c;">This order has been cancelled and will not be dispatched. Please contact support if you need assistance.</div>
                    </div>
                </div>
            @endif

            <!-- 4-Step Interactive Stepper -->
            <div class="stepper-container">
                <div class="stepper-track-bg"></div>
                <div class="stepper-track-fill" style="width: {{ $fillWidth }};"></div>

                <div class="stepper-nodes-row">
                    <!-- Step 1: Placed -->
                    <div class="step-item-node completed">
                        <div class="step-circle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div class="step-title">Order Placed</div>
                        <div class="step-desc">{{ $order->created_at->format('M d, Y') }}</div>
                    </div>

                    <!-- Step 2: Processing -->
                    <div class="step-item-node {{ $isProcessing && !$isCancelled ? ($isShipped ? 'completed' : 'active') : '' }}">
                        <div class="step-circle">
                            @if ($isShipped)
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            @else
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                </svg>
                            @endif
                        </div>
                        <div class="step-title">Processing</div>
                        <div class="step-desc">Quality & Packing</div>
                    </div>

                    <!-- Step 3: Shipped -->
                    <div class="step-item-node {{ $isShipped && !$isCancelled ? ($isDelivered ? 'completed' : 'active') : '' }}">
                        <div class="step-circle">
                            @if ($isDelivered)
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            @else
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13"></rect>
                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                </svg>
                            @endif
                        </div>
                        <div class="step-title">Shipped</div>
                        <div class="step-desc">In Courier Transit</div>
                    </div>

                    <!-- Step 4: Delivered -->
                    <div class="step-item-node {{ $isDelivered && !$isCancelled ? 'completed' : '' }}">
                        <div class="step-circle">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                <line x1="12" y1="22.08" x2="12" y2="12"></line>
                            </svg>
                        </div>
                        <div class="step-title">Delivered</div>
                        <div class="step-desc">Destination Arrival</div>
                    </div>
                </div>
            </div>

            <!-- Two-Column Information Cards -->
            <div class="track-details-grid">
                <!-- Card 1: Delivery Information -->
                <div class="info-card">
                    <div class="info-card-header">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>Delivery Destination / អាសយដ្ឋានដឹកជញ្ជូន</span>
                    </div>

                    <div class="info-data-row">
                        <div class="info-label">Recipient Name</div>
                        <div class="info-value-bold">{{ $order->customer_name }}</div>
                    </div>

                    <div class="info-data-row">
                        <div class="info-label">Contact Phone & Email</div>
                        <div class="info-value-sub">
                            <strong>{{ $order->customer_phone }}</strong>
                            @if($order->customer_email)
                                <span style="color:#64748b; font-size:0.80rem;">&bull; {{ $order->customer_email }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-data-row">
                        <div class="info-label">Street Address & City</div>
                        <div class="info-value-sub">
                            {{ $order->shipping_address }}
                            @if($order->city), {{ $order->city }} @endif
                            @if($order->postal_code) (Postal: {{ $order->postal_code }}) @endif
                        </div>
                    </div>

                    <div class="info-data-row" style="margin-top:12px; padding-top:10px; border-top:1px dashed #e2e8f0;">
                        <div class="info-label">Shipping Method</div>
                        <div style="display:flex; align-items:center; gap:8px; margin-top:2px;">
                            <span style="font-weight:750; font-size:0.86rem; color:#0f172a;">{{ $order->delivery_method ?: 'Standard' }} Delivery</span>
                            <span style="font-size:0.73rem; color:#15803d; font-weight:700; background:#ecfdf5; border:1px solid #bbf7d0; padding:2px 8px; border-radius:6px;">{{ $etaDays }}</span>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Payment & Order Information -->
                <div class="info-card">
                    <div class="info-card-header">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                        <span>Payment & Order Summary / ការទូទាត់ប្រាក់</span>
                    </div>

                    <div class="info-data-row">
                        <div class="info-label">Order Reference Number</div>
                        <div class="info-value-bold" style="font-family:ui-monospace, monospace; color:#0f172a;">#{{ $order->order_number }}</div>
                    </div>

                    <div class="info-data-row">
                        <div class="info-label">Payment Method</div>
                        <div style="display:flex; align-items:center; gap:7px; margin-top:2px;">
                            <span style="font-size:0.90rem; font-weight:750; color:#0f172a;">
                                @if($order->payment_method === 'QR Code')
                                    Bakong KHQR (Scan & Pay)
                                @elseif($order->payment_method === 'Cash on Delivery')
                                    Cash on Delivery (COD)
                                @elseif($order->payment_method === 'Credit Card')
                                    Credit / Debit Card
                                @else
                                    {{ $order->payment_method }}
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="info-data-row">
                        <div class="info-label">Total Amount</div>
                        <div style="display:flex; align-items:baseline; gap:8px;">
                            <span style="font-size:1.20rem; font-weight:800; color:#0f172a;">${{ number_format($order->total, 2) }}</span>
                            <span style="font-size:0.84rem; font-weight:650; color:#64748b;">(≈ @khr($order->total))</span>
                        </div>
                    </div>

                    <div class="info-data-row" style="margin-top:12px; padding-top:10px; border-top:1px dashed #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div class="info-label">Order Date</div>
                            <div style="font-size:0.82rem; font-weight:650; color:#334155;">{{ $order->created_at->format('M d, Y • h:i A') }}</div>
                        </div>
                        <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank" style="font-size:0.78rem; font-weight:700; color:#0f172a; text-decoration:none; display:inline-flex; align-items:center; gap:5px; padding:5px 10px; border-radius:7px; background:#ffffff; border:1px solid #cbd5e1;">
                            <span>Invoice</span>
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Items in this Shipment -->
            @if($order->items && $order->items->count() > 0)
                <div class="package-items-card">
                    <div class="package-items-heading">
                        <div style="font-size:0.88rem; font-weight:750; color:#0f172a; display:flex; align-items:center; gap:8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                            <span>Items in this Shipment</span>
                            <span style="font-size:0.74rem; background:#f1f5f9; color:#334155; font-weight:700; padding:2px 8px; border-radius:9999px;">{{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}</span>
                        </div>
                    </div>

                    <div class="package-items-list">
                        @foreach($order->items as $item)
                            <div class="package-item-row">
                                <div class="item-thumb-box">
                                    @if($item->image)
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->product_name }}" class="item-thumb-img" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=150&q=80';">
                                    @else
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                                    @endif
                                </div>
                                <div class="item-meta-col">
                                    <div class="item-title-text">{{ $item->product_name }}</div>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                        @if($item->size)
                                            <span class="item-badge-pill">Size: {{ strtoupper($item->size) }}</span>
                                        @endif
                                        @if($item->color)
                                            <span class="item-badge-pill">Color: {{ ucfirst($item->color) }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="item-price-col">
                                    <div class="item-price-val">${{ number_format($item->price, 2) }}</div>
                                    <div class="item-qty-val">Qty: {{ $item->quantity }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Bottom Action Toolbar -->
            <div class="track-actions-bar">
                <a href="{{ route('shop.index') }}" class="action-link-btn action-link-default">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                    <span>Continue Shopping</span>
                </a>

                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    @php
                        $tgSupport = \App\Models\SiteSetting::get('social_telegram', 'https://t.me/Tdelivery4_bot');
                        if (!str_starts_with($tgSupport, 'http://') && !str_starts_with($tgSupport, 'https://')) {
                            $tgSupport = 'https://t.me/' . ltrim($tgSupport, '@');
                        }
                    @endphp
                    <a href="{{ $tgSupport }}" target="_blank" class="action-link-btn action-link-default">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        <span>Courier Support</span>
                    </a>
                    <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank" class="action-link-btn action-link-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                        <span>Download Invoice</span>
                    </a>
                </div>
            </div>

        </div>
    @elseif($trackingQuery)
        <!-- Empty / Not Found State -->
        <div class="empty-track-box">
            <div class="empty-track-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <h3 style="font-size:1.2rem; font-weight:750; color:#0f172a; margin-bottom:8px;">
                រកមិនឃើញការបញ្ជាទិញ "{{ $trackingQuery }}"
            </h3>
            <p style="color:#64748b; font-size:0.90rem; max-width:460px; margin:0 auto 20px; line-height:1.55;">
                សូមពិនិត្យមើលលេខកូដតាមដាន ឬលេខបញ្ជាទិញម្តងទៀត ដែលបានផ្ញើទៅកាន់អ៊ីមែលរបស់អ្នក ឬចូលមើលក្នុងប្រវត្តិបញ្ជាទិញ។
            </p>
            <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('order.track') }}" class="action-link-btn action-link-default">
                    <span>ព្យាយាមម្តងទៀត</span>
                </a>
                @auth
                    <a href="{{ route('order.history') }}" class="action-link-btn action-link-primary">
                        <span>មើលប្រវត្តិបញ្ជាទិញ</span>
                    </a>
                @endauth
            </div>
        </div>
    @endif
</div>

<script>
function copyTrackingCode(code) {
    if (!code) return;
    navigator.clipboard.writeText(code).then(() => {
        const label = document.getElementById('copyBtnLabel');
        if (label) {
            const original = label.innerText;
            label.innerText = 'Copied';
            label.style.color = '#15803d';
            setTimeout(() => {
                label.innerText = original;
                label.style.color = '';
            }, 2000);
        }
    }).catch(err => {
        console.error('Copy failed:', err);
    });
}
</script>

@endsection
