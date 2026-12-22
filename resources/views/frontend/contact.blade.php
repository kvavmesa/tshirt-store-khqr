@extends('layouts.store')

@section('title', 'Contact Us — T-Shirt Online')

@section('styles')
<style>
    /* ==========================================================================
       CLEAN CONTACT PAGE UI
       ========================================================================== */
    .contact-hero {
        background: #ffffff;
        padding: 36px 24px 28px;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
    }

    .contact-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 4px 12px;
        border-radius: 9999px;
        margin-bottom: 12px;
    }

    .contact-eyebrow-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #16a34a;
    }

    .contact-title {
        font-size: clamp(1.9rem, 3.8vw, 2.5rem);
        font-weight: 850;
        color: #0f172a;
        letter-spacing: -0.03em;
        line-height: 1.15;
        margin: 0 0 10px 0;
    }

    .contact-subtitle {
        color: #64748b;
        font-size: 0.96rem;
        max-width: 560px;
        margin: 0 auto;
        line-height: 1.55;
    }

    .contact-wrapper {
        max-width: 1120px;
        margin: 0 auto;
        padding: 28px 24px 68px;
    }

    /* 3 Channel Cards */
    .channels-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    @media (max-width: 900px) {
        .channels-grid {
            grid-template-columns: 1fr;
        }
    }

    .channel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .channel-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }

    .channel-icon-wrap {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .channel-info h4 {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        margin: 0 0 3px 0;
    }

    .channel-link {
        font-size: 0.96rem;
        font-weight: 700;
        color: #0f172a;
        text-decoration: none;
        display: block;
        margin-bottom: 3px;
        transition: color 0.15s ease;
        word-break: break-word;
    }

    .channel-link:hover {
        color: #334155;
    }

    .channel-meta {
        font-size: 0.78rem;
        color: #64748b;
        line-height: 1.4;
    }

    /* Main Form & Info Grid */
    .contact-main-grid {
        display: grid;
        grid-template-columns: 1fr 1.45fr;
        gap: 20px;
        align-items: stretch;
    }

    @media (max-width: 950px) {
        .contact-main-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Left Side Card */
    .side-info-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 24px;
        display: flex;
        flex-direction: column;
    }

    .side-heading {
        font-size: 1.08rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 6px 0;
        letter-spacing: -0.01em;
    }

    .side-desc {
        font-size: 0.86rem;
        color: #64748b;
        line-height: 1.5;
        margin: 0 0 20px 0;
    }

    .quick-topics-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #475569;
        margin-bottom: 10px;
        display: block;
    }

    .topic-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
    }

    .topic-chip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        padding: 7px 13px;
        border-radius: 9999px;
        font-size: 0.81rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        user-select: none;
    }

    .topic-chip:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
        color: #0f172a;
    }

    .topic-chip.active {
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }

    .perks-list {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 13px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
    }

    .perk-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .perk-check {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #15803d;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .perk-text {
        font-size: 0.84rem;
        color: #334155;
        font-weight: 500;
    }

    /* Right Side Form Card */
    .form-card-luxury {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px 28px;
        display: flex;
        flex-direction: column;
    }

    @media (max-width: 600px) {
        .form-card-luxury {
            padding: 22px 18px;
        }
    }

    .form-header-wrap {
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .form-title {
        font-size: 1.22rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin: 0 0 4px 0;
    }

    .form-subtitle {
        color: #64748b;
        font-size: 0.86rem;
        line-height: 1.45;
        margin: 0;
    }

    .alert-success-lux {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 0.86rem;
        font-weight: 550;
    }

    .alert-error-lux {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 0.85rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 16px;
    }

    @media (max-width: 640px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }

    .form-group-lux {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }

    .form-row .form-group-lux {
        margin-bottom: 0;
    }

    .form-label-lux {
        font-size: 0.76rem;
        font-weight: 650;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .form-label-lux span.req {
        color: #dc2626;
    }

    .form-control-lux {
        width: 100%;
        height: 42px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        padding: 0 13px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 500;
        font-family: inherit;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .form-control-lux:focus {
        background: #ffffff;
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
    }

    .form-control-lux::placeholder {
        color: #94a3b8;
    }

    textarea.form-control-lux {
        height: auto;
        padding: 10px 13px;
        resize: vertical;
        min-height: 112px;
        line-height: 1.5;
    }

    .submit-btn-lux {
        width: 100%;
        height: 44px;
        background: #0f172a;
        color: #ffffff;
        border: 1px solid #0f172a;
        border-radius: 9px;
        font-size: 0.88rem;
        font-weight: 650;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.15s ease, transform 0.15s ease;
        margin-top: 4px;
    }

    .submit-btn-lux:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
    @php
        $supportEmail = \App\Models\SiteSetting::get('support_email', 'admin@tshirtstore.com');
        $supportPhone = \App\Models\SiteSetting::get('phone', '+1 (800) 555-TEES');
        $storeAddress = \App\Models\SiteSetting::get('address', 'Studio 4A, Street 123, BKK1, Phnom Penh, Cambodia');
    @endphp

    <!-- Hero Header -->
    <div class="contact-hero">
        <div class="contact-eyebrow">
            <span class="contact-eyebrow-dot"></span>
            <span>Customer Support</span>
        </div>
        <h1 class="contact-title">Let’s Start a Conversation</h1>
        <p class="contact-subtitle">
            Questions about sizing, custom screen prints, bulk orders, or delivery tracking? Our support team is ready to help.
        </p>
    </div>

    <div class="contact-wrapper">
        <!-- 3 Direct Channel Cards -->
        <div class="channels-grid">
            <div class="channel-card">
                <div class="channel-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>
                <div class="channel-info">
                    <h4>Direct Support Line</h4>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $supportPhone) }}" class="channel-link">{{ $supportPhone }}</a>
                    <div class="channel-meta">Mon–Sat • 9:00 AM – 6:00 PM</div>
                </div>
            </div>

            <div class="channel-card">
                <div class="channel-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                </div>
                <div class="channel-info">
                    <h4>Email Support</h4>
                    <a href="mailto:{{ $supportEmail }}" class="channel-link">{{ $supportEmail }}</a>
                    <div class="channel-meta">Replies within 4 business hours</div>
                </div>
            </div>

            <div class="channel-card">
                <div class="channel-icon-wrap">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>
                <div class="channel-info">
                    <h4>Studio &amp; Warehouse</h4>
                    <span class="channel-link" style="cursor: default;">{{ $storeAddress }}</span>
                    <div class="channel-meta">Phnom Penh, Cambodia</div>
                </div>
            </div>
        </div>

        <!-- Main Form & Quick Assistance Grid -->
        <div class="contact-main-grid">
            <!-- Left Column: Quick Selector & Guarantees -->
            <div class="side-info-card">
                <h3 class="side-heading">How Can We Assist You?</h3>
                <p class="side-desc">Choose a quick topic below to pre-fill your inquiry subject, or write your message directly.</p>

                <span class="quick-topics-label">Quick Topic Select</span>
                <div class="topic-chips">
                    <button type="button" class="topic-chip" onclick="selectTopic(this, 'Order Tracking & Delivery Inquiry')">
                        Order Tracking
                    </button>
                    <button type="button" class="topic-chip" onclick="selectTopic(this, 'Sizing & Fit Advice')">
                        Sizing Advice
                    </button>
                    <button type="button" class="topic-chip" onclick="selectTopic(this, 'Custom Print & Bulk Order')">
                        Custom Prints
                    </button>
                    <button type="button" class="topic-chip" onclick="selectTopic(this, 'Returns, Exchanges & Refunds')">
                        Returns &amp; Exchanges
                    </button>
                    <button type="button" class="topic-chip" onclick="selectTopic(this, 'Wholesale & Press Inquiry')">
                        Wholesale &amp; Press
                    </button>
                </div>

                <div class="perks-list">
                    <div class="perk-item">
                        <div class="perk-check">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <span class="perk-text">Fast response within 4 business hours</span>
                    </div>

                    <div class="perk-item">
                        <div class="perk-check">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <span class="perk-text">Dedicated specialist for custom &amp; bulk orders</span>
                    </div>

                    <div class="perk-item">
                        <div class="perk-check">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <span class="perk-text">Private &amp; SSL-secured support inquiries</span>
                    </div>

                    <div class="perk-item">
                        <div class="perk-check">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <span class="perk-text">30-day hassle-free return &amp; exchange policy</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Clean Form -->
            <div class="form-card-luxury">
                <div class="form-header-wrap">
                    <h2 class="form-title">Send Us a Direct Message</h2>
                    <p class="form-subtitle">Fill in the form below and our team will reply to your email shortly.</p>
                </div>

                @if (session('success'))
                    <div class="alert-success-lux">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <div>
                            <strong>Message Delivered</strong>
                            <p style="margin:2px 0 0;">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error-lux">
                        <strong>Please resolve the following:</strong>
                        <ul style="margin:6px 0 0; padding-left:18px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" id="contactForm">
                    @csrf

                    <div class="form-row">
                        <div class="form-group-lux">
                            <label class="form-label-lux" for="contact_name">
                                Your Full Name <span class="req">*</span>
                            </label>
                            <input type="text"
                                   id="contact_name"
                                   name="name"
                                   class="form-control-lux"
                                   placeholder="Your name"
                                   required
                                   value="{{ old('name', auth()->user()?->name) }}">
                        </div>

                        <div class="form-group-lux">
                            <label class="form-label-lux" for="contact_email">
                                Email Address <span class="req">*</span>
                            </label>
                            <input type="email"
                                   id="contact_email"
                                   name="email"
                                   class="form-control-lux"
                                   placeholder="you@example.com"
                                   required
                                   value="{{ old('email', auth()->user()?->email) }}">
                        </div>
                    </div>

                    <div class="form-group-lux">
                        <label class="form-label-lux" for="contact_subject">
                            Subject / Inquiry Type <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="contact_subject"
                               name="subject"
                               class="form-control-lux"
                               placeholder="e.g. Sizing Advice / Custom Print Inquiry"
                               required
                               value="{{ old('subject') }}">
                    </div>

                    <div class="form-group-lux">
                        <label class="form-label-lux" for="contact_message">
                            Your Message <span class="req">*</span>
                        </label>
                        <textarea id="contact_message"
                                  name="message"
                                  class="form-control-lux"
                                  rows="4"
                                  placeholder="How can we help with your order, sizing, or custom request?"
                                  required>{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="submit-btn-lux">
                        <span>Send Message</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function selectTopic(button, topicText) {
        const subjectInput = document.getElementById('contact_subject');
        if (subjectInput) {
            subjectInput.value = topicText;
            subjectInput.focus();
        }

        document.querySelectorAll('.topic-chip').forEach(chip => chip.classList.remove('active'));
        button.classList.add('active');
    }
</script>
@endsection
