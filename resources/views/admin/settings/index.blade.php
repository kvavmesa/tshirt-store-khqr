@extends('layouts.admin')

@section('title', 'System & Store Settings')
@section('page-title', 'System & Store Settings')

@section('styles')
<style>
    /* ==========================================================================
       SETTINGS HERO BANNER & BENTO OVERVIEW
       ========================================================================== */
    /* ==========================================================================
       SETTINGS HERO BANNER & BENTO OVERVIEW
       ========================================================================== */
    .settings-hero-banner {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 22px;
        margin-bottom: 14px;
        position: relative;
        overflow: hidden;
    }

    .settings-hero-banner::before {
        display: none;
    }

    .settings-hero-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .settings-hero-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a !important;
        letter-spacing: -0.4px;
        margin-bottom: 4px;
    }

    .settings-hero-sub {
        display: none;
    }

    .settings-metrics-pills {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .metric-pill-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 14px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .metric-pill-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b !important;
        letter-spacing: 0.5px;
    }

    .metric-pill-val {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a !important;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ==========================================================================
       SEGMENTED NAVIGATION TABS
       ========================================================================== */
    .settings-nav-bar {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 10px;
        margin-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .nav-tab-item {
        padding: 8px 16px;
        border-radius: var(--radius-full);
        font-weight: 600;
        font-size: 0.84rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        text-decoration: none;
        white-space: nowrap;
    }

    .nav-tab-item.active {
        background: #0f172a;
        color: #ffffff !important;
        border: 1px solid #0f172a;
    }

    .nav-tab-item:not(.active) {
        background: #ffffff;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .nav-tab-item:not(.active):hover {
        background: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    /* ==========================================================================
       CARDS & BENTO PANELS
       ========================================================================== */
    .settings-content-wrap {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 26px 28px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    /* Clean SaaS Payment Configuration Layout */
    .pay-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .pay-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        padding: 16px 22px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .pay-panel-brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pay-khqr-badge {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #0f172a;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.6px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .pay-panel-title-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .pay-panel-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    .pay-pill-live {
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 9999px;
    }

    .pay-panel-sub {
        font-size: 0.81rem;
        color: #64748b;
        margin-top: 2px;
        display: block;
    }

    .pay-panel-body {
        padding: 20px 22px;
    }

    .pay-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 20px;
        margin-bottom: 16px;
    }

    .pay-field-label {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .pay-field-hint {
        font-size: 0.74rem;
        font-weight: 500;
        color: #64748b;
    }

    .pay-input {
        width: 100%;
        height: 40px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 0.88rem;
        font-weight: 500;
        color: #0f172a !important;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .pay-input:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
    }

    .pay-token-row {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .pay-token-btn {
        height: 40px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .pay-token-btn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .pay-panel-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px 22px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }

    .pay-test-btn {
        height: 36px;
        padding: 0 16px;
        border-radius: 8px;
        border: 1px solid #0f172a;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .pay-test-btn:hover {
        background: #1e293b;
    }

    .pay-methods-group {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .pay-methods-head {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
    }

    .pay-method-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .pay-method-row:last-child {
        border-bottom: none;
    }

    .pay-vat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    @media (max-width: 768px) {
        .pay-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    .bento-split-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 26px;
        align-items: start;
        margin-bottom: 28px;
    }

    @media (max-width: 1024px) {
        .bento-split-grid {
            grid-template-columns: 1fr;
        }
    }

    .section-headline {
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }

    .section-title {
        font-size: 1.35rem;
        font-weight: 850;
        color: #0f172a !important;
        letter-spacing: -0.3px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-desc {
        font-size: 0.9rem;
        color: #475569 !important;
        margin-top: 4px;
        line-height: 1.55;
    }

    /* Form Fields */
    .form-group-block {
        margin-bottom: 20px;
    }

    .form-group-label {
        display: block;
        font-size: 0.85rem;
        font-weight: 750;
        color: #0f172a;
        letter-spacing: 0.2px;
        margin-bottom: 8px;
        line-height: 1.5;
    }

    .form-group-label .kh-text {
        color: #64748b;
        font-weight: 500;
        font-size: 0.82rem;
        margin-left: 4px;
    }

    .field-input-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .field-left-icon {
        position: absolute;
        left: 14px;
        color: #64748b;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .settings-input-control {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #0f172a !important;
        font-weight: 600;
        padding: 12px 14px 12px 44px;
        border-radius: var(--radius-md);
        font-size: 0.94rem;
        outline: none;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
    }

    .settings-input-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        background: #ffffff;
    }

    .settings-select-control {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #0f172a !important;
        font-weight: 600;
        padding: 12px 14px 12px 44px;
        border-radius: var(--radius-md);
        font-size: 0.94rem;
        outline: none;
        cursor: pointer;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
    }

    .settings-select-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Live Store Preview Card */
    .live-preview-card {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: var(--radius-lg);
        padding: 22px;
        position: relative;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .preview-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .preview-brand-badge {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .preview-logo-box {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #0f172a;
        color: #ffffff;
        font-weight: 800;
        font-size: 1.05rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Toggle Option Cards */
    .toggle-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 20px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: var(--radius-md);
        margin-bottom: 14px;
        transition: all 0.2s ease;
    }

    .toggle-option-card:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .toggle-info-title {
        font-weight: 800;
        font-size: 0.95rem;
        color: #0f172a !important;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .toggle-info-desc {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 3px;
        line-height: 1.45;
    }

    .status-select-pill {
        background-color: #ffffff !important;
        border: 1.5px solid #cbd5e1 !important;
        color: #0f172a !important;
        padding: 8px 32px 8px 14px;
        border-radius: var(--radius-md);
        font-weight: 750;
        font-size: 0.88rem;
        cursor: pointer;
        outline: none;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
        appearance: auto;
        -webkit-appearance: auto;
    }

    .status-select-pill:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .status-select-pill option {
        background: #ffffff;
        color: #0f172a;
        font-weight: 600;
        padding: 6px;
    }

    /* Floating Save Bar */
    .save-actions-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 24px;
        border-top: 1px solid var(--border-subtle);
        margin-top: 28px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .btn-executive-save-settings {
        background: #0f172a;
        color: #ffffff;
        border: 1px solid #0f172a;
        padding: 10px 22px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .btn-executive-save-settings:hover {
        transform: translateY(-1px);
        background: #1e293b;
    }

    .settings-qr-grid {
        display: grid;
        grid-template-columns: 1fr 1.35fr;
        gap: 26px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .settings-qr-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .settings-content-wrap {
            padding: 20px 16px;
        }
        .settings-hero-banner {
            padding: 20px 18px;
        }
        .settings-hero-title {
            font-size: 1.35rem;
        }
        .btn-executive-save-settings {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div style="width:100%;">

    <!-- 1. HERO BANNER OVERVIEW -->
    <div class="settings-hero-banner">
        <div class="settings-hero-flex">
            <div>
                <h2 class="settings-hero-title">System & Store Configuration</h2>
                <p class="settings-hero-sub">
                    Manage global store parameters, KHQR payment gateways, automated fulfillment, and administrative policies.
                </p>
            </div>

            <div class="settings-metrics-pills">
                <div class="metric-pill-item">
                    <span class="metric-pill-label">Storefront</span>
                    <span class="metric-pill-val">
                        <span style="color:#16a34a;">●</span>
                        <span>Online</span>
                        <a href="{{ route('home') }}" target="_blank" style="color:#475569; font-size:0.75rem; text-decoration:none;">↗</a>
                    </span>
                </div>

                <div class="metric-pill-item">
                    <span class="metric-pill-label">Currency</span>
                    <span class="metric-pill-val">
                        <span>{{ $settings['currency'] ?? 'USD' }}</span>
                    </span>
                </div>

                <div class="metric-pill-item">
                    <span class="metric-pill-label">VAT Tax</span>
                    <span class="metric-pill-val">
                        <span>{{ number_format(floatval($settings['tax_rate'] ?? 10), 1) }}%</span>
                    </span>
                </div>

                <div class="metric-pill-item">
                    <span class="metric-pill-label">QR Pay</span>
                    <span class="metric-pill-val">
                        <span>{{ ($settings['enable_qr'] ?? '1') == '1' ? 'Active' : 'Off' }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. SEGMENTED NAVIGATION TABS -->
    <div class="settings-nav-bar">
        <a href="{{ route('admin.settings.index', ['group' => 'website']) }}" 
           class="nav-tab-item {{ $group === 'website' ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            <span>Website & Branding</span>
        </a>

        <a href="{{ route('admin.settings.index', ['group' => 'payment']) }}" 
           class="nav-tab-item {{ $group === 'payment' ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
            <span>Payment & QR Gateways</span>
        </a>

        <a href="{{ route('admin.settings.index', ['group' => 'shipping']) }}" 
           class="nav-tab-item {{ $group === 'shipping' ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            <span>Shipping & Delivery</span>
        </a>

        <a href="{{ route('admin.settings.index', ['group' => 'notification']) }}" 
           class="nav-tab-item {{ $group === 'notification' ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
            <span>Alerts & Notifications</span>
        </a>

        <a href="{{ route('admin.settings.index', ['group' => 'security']) }}" 
           class="nav-tab-item {{ $group === 'security' ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
            <span>Security & Governance</span>
        </a>
    </div>

    <!-- 3. MAIN SETTINGS FORM CONTAINER -->
    <div class="settings-content-wrap">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="group" value="{{ $group }}">

            {{-- ============================================================
                 1. WEBSITE & BRAND IDENTITY (Clean Bento Layout)
                 ============================================================ --}}
            @if ($group === 'website')
                <div class="section-headline">
                    <div class="section-title">Website & Brand Identity</div>
                    <a href="{{ route('home') }}" target="_blank" class="btn-outline" style="font-size:0.82rem; padding:7px 14px;">
                        Live Storefront ↗
                    </a>
                </div>

                <div class="bento-split-grid">
                    <!-- Left Column: Core Brand & Currency -->
                    <div>
                        <!-- Store Name -->
                        <div class="form-group-block">
                            <label class="form-group-label">Store Brand Name <span class="kh-text">(ឈ្មោះហាង)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                </span>
                                <input type="text" name="store_name" id="storeNameInput" class="settings-input-control" value="{{ old('store_name', $settings['store_name']) }}" required placeholder="e.g. T-Shirt Online" oninput="updateLivePreview()">
                            </div>
                        </div>

                        <!-- Store Tagline -->
                        <div class="form-group-block">
                            <label class="form-group-label">Brand Tagline / Slogan <span class="kh-text">(ពាក្យស្លោកហាង)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="9" x2="20" y2="9"></line><line x1="4" y1="15" x2="20" y2="15"></line><line x1="10" y1="3" x2="8" y2="21"></line><line x1="16" y1="3" x2="14" y2="21"></line></svg>
                                </span>
                                <input type="text" name="store_tagline" id="storeTaglineInput" class="settings-input-control" value="{{ old('store_tagline', $settings['store_tagline']) }}" placeholder="e.g. Premium Streetwear & Graphic T-Shirts" oninput="updateLivePreview()">
                            </div>
                        </div>

                        <!-- Store Currency -->
                        <div class="form-group-block">
                            <label class="form-group-label">Default Store Currency <span class="kh-text">(រូបិយប័ណ្ណលក់)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                </span>
                                <select name="currency" id="storeCurrencySelect" class="settings-select-control" onchange="updateLivePreview()">
                                    <option value="USD" {{ $settings['currency'] == 'USD' ? 'selected' : '' }}>💵 USD ($ - United States Dollar)</option>
                                    <option value="KHR" {{ $settings['currency'] == 'KHR' ? 'selected' : '' }}>🇰🇭 KHR (៛ - Cambodian Riel)</option>
                                    <option value="EUR" {{ $settings['currency'] == 'EUR' ? 'selected' : '' }}>💶 EUR (€ - Euro)</option>
                                    <option value="GBP" {{ $settings['currency'] == 'GBP' ? 'selected' : '' }}>💷 GBP (£ - British Pound)</option>
                                    <option value="CAD" {{ $settings['currency'] == 'CAD' ? 'selected' : '' }}>🍁 CAD ($ - Canadian Dollar)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Physical Studio / Store Address -->
                        <div class="form-group-block">
                            <label class="form-group-label">Store Location & Legal Address <span class="kh-text">(អាសយដ្ឋានផ្លូវការ)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                </span>
                                <input type="text" name="address" class="settings-input-control" value="{{ old('address', $settings['address'] ?? 'Studio 4A, Street 123, Sangkat Boeung Keng Kang 1, Phnom Penh, Cambodia') }}" placeholder="Street address for invoices and receipts">
                            </div>
                        </div>

                        <!-- Official Tax ID (VAT TIN) -->
                        <div class="form-group-block">
                            <label class="form-group-label">Tax Identification Number <span class="kh-text">(VAT TIN / លេខអត្តសញ្ញាណកម្មពន្ធ)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                                </span>
                                <input type="text" name="tax_id" class="settings-input-control" value="{{ old('tax_id', $settings['tax_id'] ?? 'VAT-K008-902188442') }}" placeholder="e.g. VAT-K008-902188442 (Printed on Tax Invoices)">
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Contact Details & Live Preview -->
                    <div>
                        <!-- Public Support Email -->
                        <div class="form-group-block">
                            <label class="form-group-label">Public Customer Support Email <span class="kh-text">(អ៊ីមែលទំនាក់ទំនង)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                </span>
                                <input type="email" name="support_email" id="supportEmailInput" class="settings-input-control" value="{{ old('support_email', $settings['support_email']) }}" required placeholder="support@tshirtstore.com" oninput="updateLivePreview()">
                            </div>
                        </div>

                        <!-- Customer Helpline Phone -->
                        <div class="form-group-block">
                            <label class="form-group-label">Customer Helpline Phone <span class="kh-text">(លេខទូរស័ព្ទ)</span></label>
                            <div class="field-input-box">
                                <span class="field-left-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                </span>
                                <input type="text" name="phone" class="settings-input-control" value="{{ old('phone', $settings['phone']) }}" placeholder="+1 (800) 555-TEES">
                            </div>
                        </div>

                        <!-- Live Brand Card Preview -->
                        <div class="live-preview-card">
                            <div class="preview-card-header">
                                <span style="font-size:0.75rem; font-weight:800; color:#38bdf8; text-transform:uppercase; letter-spacing:0.8px;">
                                    👁️ Live Brand Mockup Preview
                                </span>
                                <span style="font-size:0.72rem; color:var(--text-muted);">Real-Time</span>
                            </div>

                            <div class="preview-brand-badge">
                                <div class="preview-logo-box" id="previewLogoBox">TC</div>
                                <div>
                                    <div style="font-size:1.15rem; font-weight:850; color:#0f172a;" id="previewStoreName">
                                        {{ $settings['store_name'] ?? 'T-Shirt Online' }}
                                    </div>
                                    <div style="font-size:0.82rem; color:#4f46e5; font-weight:600;" id="previewStoreTagline">
                                        {{ $settings['store_tagline'] ?? 'Premium Streetwear & Graphic T-Shirts' }}
                                    </div>
                                </div>
                            </div>

                            <div style="background:#ffffff; border:1px solid #cbd5e1; border-radius:var(--radius-sm); padding:10px 14px; font-size:0.82rem; color:#334155; display:flex; justify-content:space-between; align-items:center; box-shadow:0 1px 2px rgba(0,0,0,0.03);">
                                <span>Active Currency: <strong style="color:#d97706; font-weight:800;" id="previewCurrency">{{ $settings['currency'] ?? 'USD' }}</strong></span>
                                <span id="previewSupportEmail" style="font-family:'JetBrains Mono', monospace; color:#0f172a; font-weight:700;">{{ $settings['support_email'] ?? 'admin@tshirtstore.com' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Official Social Media Channels (បណ្តាញសង្គមផ្លូវការទាំង ៤ ក្នុង Footer) -->
                <div style="margin-top:28px; background:#ffffff; border:1.5px solid #e2e8f0; border-radius:var(--radius-md); padding:24px; box-shadow:0 4px 18px rgba(15,23,42,0.03);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px; padding-bottom:14px; border-bottom:1.5px solid #f1f5f9;">
                        <div>
                            <div style="font-size:1.05rem; font-weight:850; color:#0f172a; display:flex; align-items:center; gap:8px;">
                                <span>📱</span>
                                <span>Official Social Media Channels (បណ្តាញសង្គមផ្លូវការទាំង ៤ ក្នុង Footer)</span>
                            </div>
                            <div style="font-size:0.84rem; color:#64748b; font-weight:500;">
                                Manage the 4 official social media buttons displayed in the storefront footer (Telegram, Facebook, TikTok, Instagram).
                            </div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                        <!-- Telegram -->
                        <div class="form-group-block">
                            <label class="form-group-label" style="font-size:0.86rem; font-weight:800; color:#0f172a;">
                                ✈️ Telegram Channel / Bot
                            </label>
                            <div class="field-input-box">
                                <input type="text" name="social_telegram" class="settings-input-control" style="padding-left:14px;" value="{{ old('social_telegram', $settings['social_telegram'] ?? 'https://t.me/Tdelivery4_bot') }}" placeholder="https://t.me/your_handle">
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; margin-top:4px; display:block;">Enter full Telegram URL or username.</span>
                        </div>

                        <!-- Facebook -->
                        <div class="form-group-block">
                            <label class="form-group-label" style="font-size:0.86rem; font-weight:800; color:#0f172a;">
                                🌐 Facebook Page
                            </label>
                            <div class="field-input-box">
                                <input type="text" name="social_facebook" class="settings-input-control" style="padding-left:14px;" value="{{ old('social_facebook', $settings['social_facebook'] ?? 'https://facebook.com/tshirtonline.cambodia') }}" placeholder="https://facebook.com/your_page">
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; margin-top:4px; display:block;">Enter your official Facebook page URL.</span>
                        </div>

                        <!-- TikTok -->
                        <div class="form-group-block">
                            <label class="form-group-label" style="font-size:0.86rem; font-weight:800; color:#0f172a;">
                                🎵 TikTok Account
                            </label>
                            <div class="field-input-box">
                                <input type="text" name="social_tiktok" class="settings-input-control" style="padding-left:14px;" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? 'https://tiktok.com/@tshirtonline.cambodia') }}" placeholder="https://tiktok.com/@your_handle">
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; margin-top:4px; display:block;">Enter your official TikTok profile URL.</span>
                        </div>

                        <!-- Instagram -->
                        <div class="form-group-block">
                            <label class="form-group-label" style="font-size:0.86rem; font-weight:800; color:#0f172a;">
                                📸 Instagram Profile
                            </label>
                            <div class="field-input-box">
                                <input type="text" name="social_instagram" class="settings-input-control" style="padding-left:14px;" value="{{ old('social_instagram', $settings['social_instagram'] ?? 'https://instagram.com/tshirtonline.cambodia') }}" placeholder="https://instagram.com/your_handle">
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; margin-top:4px; display:block;">Enter your official Instagram profile URL.</span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================================
                 2. PAYMENT & QR GATEWAYS (Featured KHQR)
                 ============================================================ --}}
            @if ($group === 'payment')
                <div class="section-headline" style="margin-bottom:20px; padding-bottom:16px; border-bottom:1px solid #f1f5f9;">
                    <div>
                        <div class="section-title" style="font-size:1.15rem; font-weight:700;">
                            <span>Payment Gateways &amp; Bakong KHQR</span>
                        </div>
                        <div class="section-desc" style="font-size:0.84rem; margin-top:2px;">
                            Manage dynamic Bakong Open API payments, alternative checkout methods, and VAT tax rate.
                        </div>
                    </div>
                    <a href="{{ route('checkout.index') }}" target="_blank" style="height:36px; padding:0 14px; display:inline-flex; align-items:center; gap:6px; color:#0f172a; background:#ffffff; border:1px solid #cbd5e1; border-radius:8px; font-size:0.82rem; font-weight:600; text-decoration:none;">
                        <span>Test Checkout</span>
                        <span>↗</span>
                    </a>
                </div>

                <!-- REAL-TIME BAKONG KHQR (NBC OPEN API AUTO-VERIFY) -->
                <div class="pay-panel">
                    <div class="pay-panel-header">
                        <div class="pay-panel-brand">
                            <div class="pay-khqr-badge">KHQR</div>
                            <div>
                                <div class="pay-panel-title-row">
                                    <h4 class="pay-panel-title">Bakong Open API (Auto-Verify KHQR)</h4>
                                    <span class="pay-pill-live">Dynamic QR</span>
                                </div>
                                <span class="pay-panel-sub">Generates exact-amount KHQR codes and verifies payments via NBC Open API.</span>
                            </div>
                        </div>

                        <div style="display:flex; align-items:center; gap:10px;">
                            <label for="bakongEnabledSelect" style="font-size:0.78rem; font-weight:600; color:#475569;">Status</label>
                            <select name="bakong_enabled" id="bakongEnabledSelect" class="status-select-pill" style="min-width:170px; height:36px; padding:0 12px; font-size:0.83rem;">
                                <option value="1" {{ ($settings['bakong_enabled'] ?? '0') == '1' ? 'selected' : '' }}>Enabled (Dynamic QR)</option>
                                <option value="0" {{ ($settings['bakong_enabled'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                        </div>
                    </div>

                    <div class="pay-panel-body">
                        <div class="pay-grid-2">
                            <div>
                                <label class="pay-field-label" for="bakongAccountIdInput">
                                    <span>Bakong Account ID *</span>
                                    <span class="pay-field-hint">e.g. name@aba, name@aclb</span>
                                </label>
                                <input type="text" name="bakong_account_id" id="bakongAccountIdInput" class="pay-input" value="{{ old('bakong_account_id', $settings['bakong_account_id'] ?? '') }}" placeholder="yourname@aclb">
                            </div>

                            <div>
                                <label class="pay-field-label" for="bakongEnvSelect">
                                    <span>Environment</span>
                                </label>
                                <select name="bakong_environment" id="bakongEnvSelect" class="pay-input">
                                    <option value="production" {{ ($settings['bakong_environment'] ?? 'production') === 'production' ? 'selected' : '' }}>Production (api-bakong.nbc.gov.kh)</option>
                                    <option value="sit" {{ ($settings['bakong_environment'] ?? 'production') === 'sit' ? 'selected' : '' }}>Sandbox / SIT (sit-api-bakong.nbc.gov.kh)</option>
                                </select>
                            </div>

                            <div>
                                <label class="pay-field-label" for="bakongAccountTypeSelect">
                                    <span>Account Type</span>
                                </label>
                                <select name="bakong_account_type" id="bakongAccountTypeSelect" class="pay-input" onchange="toggleBakongMerchantFields()">
                                    <option value="individual" {{ ($settings['bakong_account_type'] ?? 'individual') === 'individual' ? 'selected' : '' }}>Individual Account</option>
                                    <option value="merchant" {{ ($settings['bakong_account_type'] ?? 'individual') === 'merchant' ? 'selected' : '' }}>Merchant Account</option>
                                </select>
                            </div>

                            <div>
                                <label class="pay-field-label" for="bakongMerchantNameInput">
                                    <span>Merchant / Store Name</span>
                                    <span class="pay-field-hint">Max 25 chars</span>
                                </label>
                                <input type="text" name="bakong_merchant_name" id="bakongMerchantNameInput" class="pay-input" value="{{ old('bakong_merchant_name', $settings['bakong_merchant_name'] ?? 'T-SHIRT ONLINE') }}" maxlength="25" placeholder="T-SHIRT ONLINE">
                            </div>
                        </div>

                        <div id="bakongMerchantOnlyFields" style="display:{{ ($settings['bakong_account_type'] ?? 'individual') === 'merchant' ? 'grid' : 'none' }}; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:16px 20px; margin-bottom:16px; padding:14px 16px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
                            <div>
                                <label class="pay-field-label" for="bakongMerchantIdInput"><span>Merchant ID</span></label>
                                <input type="text" name="bakong_merchant_id" id="bakongMerchantIdInput" class="pay-input" value="{{ old('bakong_merchant_id', $settings['bakong_merchant_id'] ?? '') }}" placeholder="e.g. 123456">
                            </div>
                            <div>
                                <label class="pay-field-label" for="bakongAcquiringBankInput"><span>Acquiring Bank</span></label>
                                <input type="text" name="bakong_acquiring_bank" id="bakongAcquiringBankInput" class="pay-input" value="{{ old('bakong_acquiring_bank', $settings['bakong_acquiring_bank'] ?? '') }}" placeholder="e.g. ABA Bank / ACLEDA">
                            </div>
                        </div>

                        <div class="pay-grid-2">
                            <div>
                                <label class="pay-field-label" for="bakongMerchantCityInput">
                                    <span>Merchant City</span>
                                </label>
                                <input type="text" name="bakong_merchant_city" id="bakongMerchantCityInput" class="pay-input" value="{{ old('bakong_merchant_city', $settings['bakong_merchant_city'] ?? 'PHNOM PENH') }}" maxlength="15" placeholder="Phnom Penh">
                            </div>

                            <div>
                                <label class="pay-field-label" for="bakongCurrencySelect">
                                    <span>QR Currency</span>
                                </label>
                                <select name="bakong_currency" id="bakongCurrencySelect" class="pay-input">
                                    <option value="USD" {{ ($settings['bakong_currency'] ?? 'USD') === 'USD' ? 'selected' : '' }}>USD ($) — US Dollar</option>
                                    <option value="KHR" {{ ($settings['bakong_currency'] ?? 'USD') === 'KHR' ? 'selected' : '' }}>KHR (៛) — Cambodian Riel</option>
                                </select>
                            </div>

                            <div>
                                <label class="pay-field-label" for="bakongRateInput">
                                    <span>USD → KHR Exchange Rate</span>
                                </label>
                                <input type="number" step="1" name="bakong_exchange_rate" id="bakongRateInput" class="pay-input" value="{{ old('bakong_exchange_rate', $settings['bakong_exchange_rate'] ?? '4100') }}" placeholder="4100">
                            </div>

                            <div>
                                <label class="pay-field-label" for="bakongTokenInput">
                                    <span>Bakong API Token (Bearer JWT) *</span>
                                    <span class="pay-field-hint">Saved in database</span>
                                </label>
                                <div class="pay-token-row">
                                    <input type="password" name="bakong_token" id="bakongTokenInput" class="pay-input" style="font-family:'JetBrains Mono', monospace; font-size:0.82rem; flex:1;" value="{{ old('bakong_token', $settings['bakong_token'] ?? '') }}" placeholder="eyJhbGciOi...">
                                    <button type="button" onclick="toggleBakongTokenVisibility()" id="toggleTokenBtn" class="pay-token-btn">Show</button>
                                </div>
                            </div>
                        </div>

                        <div id="bakongTestResult" style="display:none; margin-top:12px; padding:12px 14px; border-radius:8px; font-size:0.84rem; font-weight:500;"></div>
                    </div>

                    <div class="pay-panel-footer">
                        <span style="font-size:0.8rem; color:#64748b;">Verify your Bakong Token &amp; Account ID before saving changes.</span>
                        <button type="button" onclick="testBakongConnection()" id="testBakongBtn" class="pay-test-btn">
                            Test Connection &amp; Preview QR
                        </button>
                    </div>
                </div>

                <!-- OTHER GATEWAYS -->
                <div class="pay-methods-group">
                    <div class="pay-methods-head">Additional Payment Methods</div>

                    <div class="pay-method-row">
                        <div>
                            <div class="toggle-info-title" style="font-size:0.9rem; font-weight:600;">Stripe Credit &amp; Debit Cards</div>
                            <div class="toggle-info-desc" style="font-size:0.81rem;">Accept Visa, MasterCard, and American Express at checkout.</div>
                        </div>
                        <select name="enable_stripe" class="status-select-pill" style="min-width:120px; height:36px; padding:0 12px; font-size:0.83rem;">
                            <option value="1" {{ $settings['enable_stripe'] == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $settings['enable_stripe'] == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>

                    <div class="pay-method-row">
                        <div>
                            <div class="toggle-info-title" style="font-size:0.9rem; font-weight:600;">PayPal Express Checkout</div>
                            <div class="toggle-info-desc" style="font-size:0.81rem;">Allow customers to pay with their PayPal balance or linked cards.</div>
                        </div>
                        <select name="enable_paypal" class="status-select-pill" style="min-width:120px; height:36px; padding:0 12px; font-size:0.83rem;">
                            <option value="1" {{ $settings['enable_paypal'] == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $settings['enable_paypal'] == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>

                    <div class="pay-method-row">
                        <div>
                            <div class="toggle-info-title" style="font-size:0.9rem; font-weight:600;">Cash on Delivery (COD)</div>
                            <div class="toggle-info-desc" style="font-size:0.81rem;">Allow customers to pay in cash when their order is delivered.</div>
                        </div>
                        <select name="enable_cod" class="status-select-pill" style="min-width:120px; height:36px; padding:0 12px; font-size:0.83rem;">
                            <option value="1" {{ $settings['enable_cod'] == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ $settings['enable_cod'] == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                </div>

                <!-- SALES TAX / VAT RATE -->
                <div class="pay-vat-box">
                    <div>
                        <div style="font-weight:700; font-size:0.92rem; color:#0f172a;">Standard Sales Tax / VAT Rate (%)</div>
                        <div style="font-size:0.81rem; color:#64748b; margin-top:2px;">
                            Applied to customer invoices at checkout (standard rate: 10.00%).
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <input type="number" step="0.01" name="tax_rate" value="{{ old('tax_rate', $settings['tax_rate']) }}" class="pay-input" style="width:105px; text-align:right; font-weight:600;">
                        <span style="font-weight:700; font-size:0.95rem; color:#475569;">%</span>
                    </div>
                </div>
            @endif

            {{-- ============================================================
                 3. SHIPPING & FULFILLMENT THRESHOLDS
                 ============================================================ --}}
            @if ($group === 'shipping')
                <div class="section-headline">
                    <div>
                        <div class="section-title">
                            <span>🚚</span>
                            <span>Shipping & Fulfillment Thresholds</span>
                        </div>
                        <div class="section-desc">
                            Set standard flat delivery rates, express courier options, and free shipping qualification.
                        </div>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
                    <div class="form-group-block">
                        <label class="form-group-label">Free Shipping Qualification Threshold ($)</label>
                        <div class="field-input-box">
                            <span class="field-left-icon">🎁</span>
                            <input type="number" step="0.01" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $settings['free_shipping_threshold']) }}" class="settings-input-control" required>
                        </div>
                        <span style="font-size:0.75rem; color:var(--text-muted); margin-top:5px; display:block;">Orders above this cart subtotal receive free standard shipping.</span>
                    </div>

                    <div class="form-group-block">
                        <label class="form-group-label">Standard Delivery Flat Rate ($)</label>
                        <div class="field-input-box">
                            <span class="field-left-icon">📦</span>
                            <input type="number" step="0.01" name="standard_shipping_rate" value="{{ old('standard_shipping_rate', $settings['standard_shipping_rate']) }}" class="settings-input-control" required>
                        </div>
                        <span style="font-size:0.75rem; color:var(--text-muted); margin-top:5px; display:block;">Applied when cart is below free threshold.</span>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                    <div class="form-group-block">
                        <label class="form-group-label">Express Courier Upgrade ($)</label>
                        <div class="field-input-box">
                            <span class="field-left-icon">⚡</span>
                            <input type="number" step="0.01" name="express_shipping_rate" value="{{ old('express_shipping_rate', $settings['express_shipping_rate']) }}" class="settings-input-control" required>
                        </div>
                    </div>

                    <div class="form-group-block">
                        <label class="form-group-label">Primary Dispatch / Fulfillment Origin</label>
                        <div class="field-input-box">
                            <span class="field-left-icon">📍</span>
                            <input type="text" name="shipping_origin" value="{{ old('shipping_origin', $settings['shipping_origin']) }}" class="settings-input-control" placeholder="Phnom Penh Distribution Hub">
                        </div>
                    </div>
                </div>
            @endif

            {{-- ============================================================
                 4. NOTIFICATION & ALERT SETTINGS
                 ============================================================ --}}
            @if ($group === 'notification')
                <div class="section-headline">
                    <div>
                        <div class="section-title">
                            <span>🔔</span>
                            <span>Automated Alerts & Dispatch Notifications</span>
                        </div>
                        <div class="section-desc">
                            Configure administrative order alerts, customer notification triggers, and low stock warnings.
                        </div>
                    </div>
                </div>

                <div class="form-group-block" style="margin-bottom:24px;">
                    <label class="form-group-label">Manager Notification Alert Email</label>
                    <div class="field-input-box">
                        <span class="field-left-icon">✉️</span>
                        <input type="email" name="admin_notify_email" value="{{ old('admin_notify_email', $settings['admin_notify_email']) }}" class="settings-input-control" required>
                    </div>
                </div>

                <div class="toggle-option-card">
                    <div>
                        <div class="toggle-info-title">📩 Instant New Order Email Ping</div>
                        <div class="toggle-info-desc">Send immediate notification to store managers whenever a new customer checkout occurs.</div>
                    </div>
                    <select name="notify_on_order" class="status-select-pill">
                        <option value="1" {{ $settings['notify_on_order'] == '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ $settings['notify_on_order'] == '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>

                <div class="toggle-option-card">
                    <div>
                        <div class="toggle-info-title">⚠️ Low Stock Inventory Alert</div>
                        <div class="toggle-info-desc">Trigger dashboard and email warnings when any shirt SKU stock drops below 10 units.</div>
                    </div>
                    <select name="notify_on_low_stock" class="status-select-pill">
                        <option value="1" {{ $settings['notify_on_low_stock'] == '1' ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ $settings['notify_on_low_stock'] == '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>

                <!-- Telegram Order Bot Automated Notifications -->
                <div style="margin-top:28px; background:linear-gradient(135deg, #f0fdf4 0%, #eff6ff 100%); border:1.5px solid #bfdbfe; border-radius:var(--radius-md); padding:24px; box-shadow:0 4px 16px rgba(37,99,235,0.06);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:12px;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div style="width:40px; height:40px; border-radius:10px; background:#0284c7; color:#ffffff; display:flex; align-items:center; justify-content:center; box-shadow:0 3px 10px rgba(2,132,199,0.3);">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.198 2.433a2.242 2.242 0 0 0-1.022.215l-16.5 6.75a2.25 2.25 0 0 0 .126 4.16l4.026 1.487 1.488 4.027a2.25 2.25 0 0 0 4.16.126l6.75-16.5a2.242 2.242 0 0 0-.215-1.022 2.25 2.25 0 0 0-1.813-1.243z"></path></svg>
                            </div>
                            <div>
                                <div style="font-size:1.1rem; font-weight:850; color:#0f172a;">Instant Telegram Order Notifications</div>
                                <div style="font-size:0.84rem; color:#475569; font-weight:500;">Receive automatic alerts + payment receipt slips directly in your Telegram group or private chat.</div>
                            </div>
                        </div>

                        <select name="enable_telegram_notifications" class="status-select-pill" style="min-width:120px;">
                            <option value="1" {{ ($settings['enable_telegram_notifications'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ ($settings['enable_telegram_notifications'] ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:14px;">
                        <div>
                            <label class="form-group-label" style="font-size:0.86rem; font-weight:800; color:#0f172a;">Telegram Bot Token</label>
                            <div class="field-input-box">
                                <span class="field-left-icon">🤖</span>
                                <input type="text" name="telegram_bot_token" value="{{ old('telegram_bot_token', $settings['telegram_bot_token'] ?? '') }}" class="settings-input-control" placeholder="e.g. 123456789:ABCdefGhIJKlmNoPQRsTUVwxyZ">
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; margin-top:4px; display:block;">Obtained from <a href="https://t.me/BotFather" target="_blank" style="color:#2563eb; font-weight:700;">@BotFather</a> on Telegram.</span>
                        </div>

                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <label class="form-group-label" style="font-size:0.86rem; font-weight:800; color:#0f172a;">Telegram Chat / Group ID</label>
                                <button type="submit" formaction="{{ route('admin.settings.telegram.detect') }}" formmethod="POST" style="background:#eff6ff; border:1px solid #bfdbfe; color:#1d4ed8; font-size:0.75rem; font-weight:750; padding:2px 8px; border-radius:6px; cursor:pointer;" title="Click to auto-fetch your ID from /start">
                                    🔍 Auto-Detect ID
                                </button>
                            </div>
                            <div class="field-input-box">
                                <span class="field-left-icon">💬</span>
                                <input type="text" name="telegram_chat_id" value="{{ old('telegram_chat_id', $settings['telegram_chat_id'] ?? '') }}" class="settings-input-control" placeholder="e.g. 1660281294 or -1001234567890">
                            </div>
                            <span style="font-size:0.75rem; color:#64748b; margin-top:4px; display:block;">Chat ID must be numeric (e.g. <code>1660281294</code>), <strong>not</strong> your bot's username.</span>
                        </div>
                    </div>

                    <!-- Connection Action Controls -->
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-top:14px; padding-top:14px; border-top:1px dashed #bfdbfe; flex-wrap:wrap; gap:10px;">
                        <div style="font-size:0.82rem; color:#0369a1; display:flex; align-items:center; gap:6px;">
                            <span>💡</span>
                            <span>Open your Telegram bot and tap <strong>/start</strong>, then click <strong>Auto-Detect ID</strong> or <strong>Send Test Notification</strong>.</span>
                        </div>
                        <button type="submit" formaction="{{ route('admin.settings.telegram.test') }}" formmethod="POST" style="background:linear-gradient(135deg, #0284c7, #0369a1); color:#ffffff; border:none; padding:8px 18px; border-radius:8px; font-size:0.82rem; font-weight:750; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 2px 8px rgba(2,132,199,0.35);">
                            <span>⚡</span>
                            <span>Send Test Notification (សាកល្បងផ្ញើសារ)</span>
                        </button>
                    </div>
                </div>
            @endif

            {{-- ============================================================
                 5. SECURITY & ACCESS CONTROL
                 ============================================================ --}}
            @if ($group === 'security')
                <div class="section-headline">
                    <div>
                        <div class="section-title">
                            <span>🔒</span>
                            <span>Security Protocols & Access Governance</span>
                        </div>
                        <div class="section-desc">
                            Enforce session lifespans, brute-force rate-limiting, and two-factor authentication for administrators.
                        </div>
                    </div>
                </div>

                <div class="toggle-option-card">
                    <div>
                        <div class="toggle-info-title">🛡️ Two-Factor Authentication (2FA) for Admins</div>
                        <div class="toggle-info-desc">Require OTP authenticator confirmation upon accessing the admin control center.</div>
                    </div>
                    <select name="two_factor_auth" class="status-select-pill">
                        <option value="0" {{ $settings['two_factor_auth'] == '0' ? 'selected' : '' }}>Disabled (Standard)</option>
                        <option value="1" {{ $settings['two_factor_auth'] == '1' ? 'selected' : '' }}>Enforced (Strict)</option>
                    </select>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                    <div class="form-group-block">
                        <label class="form-group-label">Admin Session Idle Timeout (Minutes)</label>
                        <div class="field-input-box">
                            <span class="field-left-icon">⏱️</span>
                            <input type="number" name="session_timeout" value="{{ old('session_timeout', $settings['session_timeout']) }}" class="settings-input-control" required>
                        </div>
                    </div>

                    <div class="form-group-block">
                        <label class="form-group-label">Max Failed Login Rate Limit</label>
                        <div class="field-input-box">
                            <span class="field-left-icon">🚫</span>
                            <input type="number" name="login_attempt_limit" value="{{ old('login_attempt_limit', $settings['login_attempt_limit']) }}" class="settings-input-control" required>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Save Action Button -->
            <div class="save-actions-bar">
                <div style="font-size:0.82rem; color:var(--text-muted); display:flex; align-items:center; gap:6px;">
                    <span>💾</span>
                    <span>Modifications apply globally across customer storefront and admin suites.</span>
                </div>

                <button type="submit" class="btn-executive-save-settings">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    <span>Save {{ ucfirst($group) }} Settings (រក្សាទុក)</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // Live Brand Preview Sync
    function updateLivePreview() {
        const nameInput = document.getElementById('storeNameInput');
        const taglineInput = document.getElementById('storeTaglineInput');
        const currencySelect = document.getElementById('storeCurrencySelect');
        const emailInput = document.getElementById('supportEmailInput');

        if (nameInput) {
            document.getElementById('previewStoreName').textContent = nameInput.value || 'T-Shirt Online';
            const initials = nameInput.value.trim().split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase() || 'TO';
            document.getElementById('previewLogoBox').textContent = initials;
        }

        if (taglineInput) {
            document.getElementById('previewStoreTagline').textContent = taglineInput.value || 'Premium Streetwear & Graphic T-Shirts';
        }

        if (currencySelect) {
            document.getElementById('previewCurrency').textContent = currencySelect.value;
        }

        if (emailInput) {
            document.getElementById('previewSupportEmail').textContent = emailInput.value || 'admin@tshirtstore.com';
        }
    }

    // Toggle Merchant-only Bakong fields
    function toggleBakongMerchantFields() {
        const typeSelect = document.getElementById('bakongAccountTypeSelect');
        const box = document.getElementById('bakongMerchantOnlyFields');
        if (!typeSelect || !box) return;
        box.style.display = typeSelect.value === 'merchant' ? 'grid' : 'none';
    }

    // Show/Hide Bakong Bearer Token
    function toggleBakongTokenVisibility() {
        const inp = document.getElementById('bakongTokenInput');
        const btn = document.getElementById('toggleTokenBtn');
        if (!inp || !btn) return;
        if (inp.type === 'password') {
            inp.type = 'text';
            btn.textContent = 'Hide';
        } else {
            inp.type = 'password';
            btn.textContent = 'Show';
        }
    }

    // Live AJAX Test of Bakong Token + KHQR Generator
    async function testBakongConnection() {
        const btn = document.getElementById('testBakongBtn');
        const resBox = document.getElementById('bakongTestResult');
        if (!btn || !resBox) return;

        const payload = {
            bakong_enabled: document.getElementById('bakongEnabledSelect')?.value || '1',
            bakong_environment: document.getElementById('bakongEnvSelect')?.value || 'production',
            bakong_account_id: document.getElementById('bakongAccountIdInput')?.value || '',
            bakong_account_type: document.getElementById('bakongAccountTypeSelect')?.value || 'individual',
            bakong_merchant_name: document.getElementById('bakongMerchantNameInput')?.value || 'T-SHIRT ONLINE',
            bakong_merchant_city: document.getElementById('bakongMerchantCityInput')?.value || 'PHNOM PENH',
            bakong_merchant_id: document.getElementById('bakongMerchantIdInput')?.value || '',
            bakong_acquiring_bank: document.getElementById('bakongAcquiringBankInput')?.value || '',
            bakong_currency: document.getElementById('bakongCurrencySelect')?.value || 'USD',
            bakong_exchange_rate: document.getElementById('bakongRateInput')?.value || '4100',
            bakong_token: document.getElementById('bakongTokenInput')?.value || '',
        };

        btn.disabled = true;
        btn.textContent = 'Testing...';
        resBox.style.display = 'none';

        try {
            const resp = await fetch("{{ route('admin.settings.bakong.test') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            });

            const data = await resp.json();
            resBox.style.display = 'block';

            if (resp.ok && data.ok) {
                resBox.style.background = '#ecfdf5';
                resBox.style.border = '1.5px solid #6ee7b7';
                resBox.style.color = '#065f46';
                resBox.innerHTML = `
                    <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                        ${data.qr_data_uri ? `<img src="${data.qr_data_uri}" alt="Sample KHQR" style="width:92px; height:92px; background:#fff; padding:6px; border-radius:10px; border:1px solid #a7f3d0;">` : ''}
                        <div style="flex:1; min-width:220px;">
                            <div style="font-weight:850; margin-bottom:4px;">✅ ${data.message}</div>
                            <div style="font-size:0.78rem; color:#047857; font-family:'JetBrains Mono', monospace;">Sample MD5: ${data.md5 || ''}</div>
                        </div>
                    </div>
                `;
            } else {
                resBox.style.background = '#fef2f2';
                resBox.style.border = '1.5px solid #fca5a5';
                resBox.style.color = '#991b1b';
                resBox.innerHTML = `❌ <strong>Test Failed:</strong> ${data.message || 'Unknown error'}`;
            }
        } catch (err) {
            resBox.style.display = 'block';
            resBox.style.background = '#fef2f2';
            resBox.style.border = '1.5px solid #fca5a5';
            resBox.style.color = '#991b1b';
            resBox.innerHTML = `❌ <strong>Network Error:</strong> ${err.message}`;
        } finally {
            btn.disabled = false;
            btn.textContent = 'Test Connection & Preview QR';
        }
    }
</script>
@endsection
