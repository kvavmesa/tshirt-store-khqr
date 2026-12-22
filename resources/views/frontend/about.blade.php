@extends('layouts.store')

@section('title', 'About Us — T-Shirt Online')

@section('styles')
<style>
    /* ==========================================================================
       CLEAN EDITORIAL ABOUT PAGE UI
       ========================================================================== */
    .about-page-wrapper {
        background: #ffffff;
        padding-bottom: 72px;
    }

    .about-container {
        max-width: 1160px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* --------------------------------------------------------------------------
       1. HERO SECTION & METRICS BAR
       -------------------------------------------------------------------------- */
    .about-hero {
        padding: 48px 0 36px;
        text-align: center;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 48px;
    }

    .atelier-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        padding: 5px 14px;
        border-radius: 9999px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .atelier-pill-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #0f172a;
    }

    .hero-title {
        font-size: clamp(2.1rem, 4.5vw, 3.25rem);
        font-weight: 850;
        line-height: 1.12;
        letter-spacing: -0.035em;
        margin: 0 auto 14px;
        color: #0f172a;
        max-width: 780px;
    }

    .hero-title-muted {
        color: #475569;
    }

    .hero-lead-text {
        color: #64748b;
        font-size: 1rem;
        max-width: 660px;
        margin: 0 auto 26px;
        line-height: 1.65;
    }

    .hero-action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 36px;
    }

    .btn-about-primary {
        height: 44px;
        padding: 0 22px;
        border-radius: 10px;
        background: #0f172a;
        border: 1px solid #0f172a;
        color: #ffffff !important;
        font-weight: 650;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .btn-about-primary:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    .btn-about-secondary {
        height: 44px;
        padding: 0 20px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        font-weight: 600;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-about-secondary:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .metrics-bar-wrap {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px 20px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 900px) {
        .metrics-bar-wrap {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .metrics-bar-wrap {
            grid-template-columns: 1fr;
        }
    }

    .metric-card-item {
        text-align: center;
        padding: 6px 10px;
        position: relative;
    }

    .metric-card-item:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -8px;
        top: 15%;
        height: 70%;
        width: 1px;
        background: #e2e8f0;
    }

    @media (max-width: 900px) {
        .metric-card-item:nth-child(2)::after {
            display: none;
        }
    }

    @media (max-width: 520px) {
        .metric-card-item::after {
            display: none !important;
        }
    }

    .metric-number {
        font-size: clamp(1.55rem, 2.4vw, 2.05rem);
        font-weight: 850;
        line-height: 1.15;
        margin-bottom: 4px;
        color: #0f172a;
        letter-spacing: -0.03em;
        white-space: nowrap;
    }

    .metric-label {
        font-size: 0.86rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 2px;
    }

    .metric-sub {
        font-size: 0.76rem;
        color: #64748b;
    }

    /* --------------------------------------------------------------------------
       SHARED SECTION HEADERS
       -------------------------------------------------------------------------- */
    .section-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #64748b;
        margin-bottom: 10px;
    }

    .section-headline {
        font-size: clamp(1.6rem, 3vw, 2.2rem);
        font-weight: 850;
        line-height: 1.2;
        letter-spacing: -0.025em;
        color: #0f172a;
        margin: 0 0 14px 0;
    }

    .section-center-header {
        text-align: center;
        max-width: 620px;
        margin: 0 auto 32px;
    }

    .section-center-sub {
        color: #64748b;
        font-size: 0.94rem;
        line-height: 1.55;
        margin: 0;
    }

    /* --------------------------------------------------------------------------
       2. STORY SPLIT
       -------------------------------------------------------------------------- */
    .story-split-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 44px;
        align-items: center;
        margin-bottom: 64px;
    }

    @media (max-width: 960px) {
        .story-split-section {
            grid-template-columns: 1fr;
            gap: 28px;
        }
    }

    .editorial-media-wrapper {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        aspect-ratio: 4 / 3;
        background: #f8fafc;
    }

    .editorial-media-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .media-badge-floating {
        position: absolute;
        bottom: 16px;
        left: 16px;
        background: rgba(15, 23, 42, 0.88);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(8px);
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: calc(100% - 32px);
    }

    .media-badge-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .media-badge-text h4 {
        font-size: 0.82rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 1px;
    }

    .media-badge-text p {
        font-size: 0.72rem;
        color: #cbd5e1;
        margin: 0;
    }

    .story-paragraph {
        font-size: 0.95rem;
        line-height: 1.68;
        color: #475569;
        margin: 0 0 14px 0;
    }

    .quote-callout-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid #0f172a;
        border-radius: 0 12px 12px 0;
        padding: 16px 20px;
        margin-top: 20px;
    }

    .quote-callout-card p {
        font-style: italic;
        color: #1e293b;
        font-size: 0.92rem;
        line-height: 1.55;
        margin: 0 0 10px 0;
    }

    .quote-author-info h5 {
        font-size: 0.84rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0;
    }

    .quote-author-info span {
        font-size: 0.74rem;
        color: #64748b;
    }

    /* --------------------------------------------------------------------------
       3. MATERIAL MASTERY
       -------------------------------------------------------------------------- */
    .mastery-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 42px 36px;
        margin-bottom: 64px;
    }

    @media (max-width: 768px) {
        .mastery-section {
            padding: 28px 20px;
        }
    }

    .mastery-grid {
        display: grid;
        grid-template-columns: 1.05fr 1fr;
        gap: 32px;
        align-items: center;
    }

    @media (max-width: 960px) {
        .mastery-grid {
            grid-template-columns: 1fr;
        }
    }

    .spec-points-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .spec-point-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 15px 16px;
        border-radius: 12px;
        transition: border-color 0.15s ease;
    }

    .spec-point-item:hover {
        border-color: #cbd5e1;
    }

    .spec-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .spec-point-content h4 {
        font-size: 0.94rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 3px 0;
    }

    .spec-point-content p {
        font-size: 0.83rem;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
    }

    .fabric-visual-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #0f172a;
    }

    .fabric-visual-card img {
        width: 100%;
        height: auto;
        display: block;
    }

    .fabric-specs-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.9) 85%);
        padding: 28px 16px 16px;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        text-align: center;
    }

    .overlay-spec-tag {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 8px;
        padding: 7px 8px;
    }

    .overlay-spec-tag span {
        display: block;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #cbd5e1;
        margin-bottom: 1px;
    }

    .overlay-spec-tag strong {
        font-size: 0.82rem;
        color: #ffffff;
    }

    /* --------------------------------------------------------------------------
       4. PILLARS & 5. PROCESS TIMELINE
       -------------------------------------------------------------------------- */
    .pillars-section,
    .process-section,
    .team-section {
        margin-bottom: 64px;
    }

    .pillars-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 1024px) {
        .pillars-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .pillars-grid {
            grid-template-columns: 1fr;
        }
    }

    .pillar-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 20px;
        display: flex;
        flex-direction: column;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .pillar-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
    }

    .pillar-icon-badge {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    .pillar-card h3 {
        font-size: 1rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 8px 0;
    }

    .pillar-card p {
        font-size: 0.84rem;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 14px 0;
        flex: 1;
    }

    .pillar-tag {
        display: inline-block;
        align-self: flex-start;
        font-size: 0.7rem;
        font-weight: 650;
        color: #334155;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 3px 9px;
        border-radius: 9999px;
    }

    .process-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    @media (max-width: 1024px) {
        .process-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .process-grid {
            grid-template-columns: 1fr;
        }
    }

    .process-step-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 20px;
        transition: border-color 0.15s ease;
    }

    .process-step-card:hover {
        border-color: #cbd5e1;
    }

    .step-number {
        font-size: 1.45rem;
        font-weight: 850;
        color: #94a3b8;
        line-height: 1;
        margin-bottom: 12px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .process-step-card:hover .step-number {
        color: #0f172a;
    }

    .process-step-card h4 {
        font-size: 0.96rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 6px 0;
    }

    .process-step-card p {
        font-size: 0.83rem;
        color: #64748b;
        line-height: 1.55;
        margin: 0;
    }

    /* --------------------------------------------------------------------------
       6. STUDIO INSET BANNER
       -------------------------------------------------------------------------- */
    .studio-inset-banner {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid #1e293b;
        margin-bottom: 64px;
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        background: #0f172a;
    }

    @media (max-width: 900px) {
        .studio-inset-banner {
            grid-template-columns: 1fr;
        }
    }

    .studio-inset-img {
        min-height: 320px;
    }

    .studio-inset-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .studio-inset-content {
        padding: 40px 36px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #0f172a;
    }

    @media (max-width: 600px) {
        .studio-inset-content {
            padding: 28px 22px;
        }
    }

    .btn-studio-light {
        height: 42px;
        padding: 0 20px;
        border-radius: 9px;
        background: #ffffff;
        color: #0f172a !important;
        font-weight: 700;
        font-size: 0.86rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .btn-studio-light:hover {
        background: #f1f5f9;
        transform: translateY(-1px);
    }

    /* --------------------------------------------------------------------------
       7. TEAM CARDS
       -------------------------------------------------------------------------- */
    .team-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    @media (max-width: 860px) {
        .team-grid {
            grid-template-columns: 1fr;
        }
    }

    .team-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 26px 22px;
        text-align: center;
    }

    .team-monogram {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        margin: 0 auto 14px;
        background: #0f172a;
        color: #ffffff;
        font-size: 1.05rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .team-card h4 {
        font-size: 1.02rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0 0 3px 0;
    }

    .team-role {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 10px;
    }

    .team-card p {
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.55;
        margin: 0;
    }

    /* --------------------------------------------------------------------------
       8. GUARANTEE & FINALE CTA
       -------------------------------------------------------------------------- */
    .guarantee-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px 28px;
        margin-bottom: 48px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }

    .guarantee-left {
        max-width: 560px;
    }

    .guarantee-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #15803d;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        padding: 4px 10px;
        border-radius: 9999px;
        margin-bottom: 10px;
    }

    .guarantee-left h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
    }

    .guarantee-left p {
        font-size: 0.88rem;
        color: #475569;
        line-height: 1.55;
        margin: 0;
    }

    .guarantee-features {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .guarantee-feat-tag {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.8rem;
        font-weight: 650;
        color: #0f172a;
    }

    .about-cta-banner {
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 18px;
        padding: 48px 28px;
        text-align: center;
    }

    .cta-headline {
        font-size: clamp(1.7rem, 3.4vw, 2.3rem);
        font-weight: 850;
        letter-spacing: -0.025em;
        color: #ffffff;
        margin: 0 0 10px 0;
    }

    .cta-subtext {
        font-size: 0.96rem;
        color: #94a3b8;
        max-width: 560px;
        margin: 0 auto 24px;
        line-height: 1.55;
    }

    .cta-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-cta-outline-dark {
        height: 44px;
        padding: 0 20px;
        border-radius: 10px;
        background: transparent;
        border: 1px solid #334155;
        color: #f8fafc !important;
        font-weight: 600;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-cta-outline-dark:hover {
        background: #1e293b;
        border-color: #475569;
    }
</style>
@endsection

@section('content')

<div class="about-page-wrapper">
    <!-- 1. HERO SECTION -->
    <div class="about-hero">
        <div class="about-container">
            <div class="atelier-pill-badge">
                <span class="atelier-pill-dot"></span>
                <span>Our Craft &amp; Philosophy</span>
            </div>

            <h1 class="hero-title">
                Crafted for Comfort.<br>
                <span class="hero-title-muted">Engineered to Last.</span>
            </h1>

            <p class="hero-lead-text">
                We founded T-Shirt Online to replace disposable fast-fashion with heavyweight 240 GSM organic combed cotton, architectural drape, and eco-certified water-based prints.
            </p>

            <div class="hero-action-buttons">
                <a href="#story" class="btn-about-primary">
                    <span>Discover Our Story</span>
                    <span>↓</span>
                </a>
                <a href="{{ route('shop.index') }}" class="btn-about-secondary">
                    <span>Browse Collection</span>
                    <span>→</span>
                </a>
            </div>

            <!-- METRICS BAR -->
            <div class="metrics-bar-wrap">
                <div class="metric-card-item">
                    <div class="metric-number">240 GSM</div>
                    <div class="metric-label">Heavyweight Fabric</div>
                    <div class="metric-sub">1.6x denser than standard tees</div>
                </div>

                <div class="metric-card-item">
                    <div class="metric-number">100% GOTS</div>
                    <div class="metric-label">Organic Combed Cotton</div>
                    <div class="metric-sub">Zero synthetics or pesticides</div>
                </div>

                <div class="metric-card-item">
                    <div class="metric-number">50,000+</div>
                    <div class="metric-label">Garments Delivered</div>
                    <div class="metric-sub">Trusted across 40+ countries</div>
                </div>

                <div class="metric-card-item">
                    <div class="metric-number">365 Days</div>
                    <div class="metric-label">Quality Guarantee</div>
                    <div class="metric-sub">Anti-stretch collar warranty</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTAINER -->
    <div class="about-container">

        <!-- 2. ORIGIN & EDITORIAL SPLIT -->
        <section id="story" class="story-split-section">
            <div class="editorial-media-wrapper">
                <img src="/images/about/studio.jpg" alt="T-Shirt Online Design Atelier & Garment Workshop" loading="lazy">
                <div class="media-badge-floating">
                    <div class="media-badge-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="20" y1="4" x2="8.12" y2="15.88"></line><line x1="14.47" y1="14.48" x2="20" y2="20"></line><line x1="8.12" y1="8.12" x2="12" y2="12"></line></svg>
                    </div>
                    <div class="media-badge-text">
                        <h4>Atelier R&amp;D Lab</h4>
                        <p>18 Months Testing • 24 Fabric Calibrations</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="section-eyebrow">The Origin Story</div>
                <h2 class="section-headline">
                    Built to Replace Paper-Thin, Disposable T-Shirts.
                </h2>

                <p class="story-paragraph">
                    Founded in 2024, T-Shirt Online started out of frustration with thin 130 GSM shirts that lose their shape, shrink, and crack after a few washes.
                </p>

                <p class="story-paragraph">
                    We believed an everyday T-shirt deserves thoughtful tailoring—substantial fabric weight, structured drape, and durable stitching that holds up year after year.
                </p>

                <div class="quote-callout-card">
                    <p>
                        "A great t-shirt isn't disposable merch. It's the everyday essential closest to your skin—we obsess over every yarn count so you never have to compromise."
                    </p>
                    <div class="quote-author-info">
                        <h5>Alex Chen</h5>
                        <span>Founder &amp; Head of Silhouette</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. MATERIAL MASTERY -->
        <section class="mastery-section">
            <div class="section-center-header">
                <div class="section-eyebrow" style="justify-content:center;">Material Mastery</div>
                <h2 class="section-headline">The Anatomy of 240 GSM Jersey</h2>
                <p class="section-center-sub">
                    Combed long-staple organic cotton, pre-shrunk with cold enzymes for structure and softness.
                </p>
            </div>

            <div class="mastery-grid">
                <div class="spec-points-list">
                    <div class="spec-point-item">
                        <div class="spec-icon-box">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                        </div>
                        <div class="spec-point-content">
                            <h4>240 GSM Substantial Weight</h4>
                            <p>Dense single-jersey knit that holds a clean streetwear drape without clinging.</p>
                        </div>
                    </div>

                    <div class="spec-point-item">
                        <div class="spec-icon-box">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        </div>
                        <div class="spec-point-content">
                            <h4>Reinforced Ribbed Collar</h4>
                            <p>Dense rib collar with interior herringbone taping that stays flat wash after wash.</p>
                        </div>
                    </div>

                    <div class="spec-point-item">
                        <div class="spec-icon-box">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle><polyline points="9 12 11 14 15 10"></polyline></svg>
                        </div>
                        <div class="spec-point-content">
                            <h4>Pre-Shrunk Enzyme Finish</h4>
                            <p>Bio-enzyme wash eliminates post-purchase shrinkage with a smooth brushed hand-feel.</p>
                        </div>
                    </div>

                    <div class="spec-point-item">
                        <div class="spec-icon-box">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <div class="spec-point-content">
                            <h4>Twin-Needle Construction</h4>
                            <p>Double-needle stitching across shoulders, sleeves, and hem for long-term durability.</p>
                        </div>
                    </div>
                </div>

                <div class="fabric-visual-card">
                    <img src="/images/about/fabric.jpg" alt="Macro Texture of 240 GSM Organic Combed Cotton" loading="lazy">
                    <div class="fabric-specs-overlay">
                        <div class="overlay-spec-tag">
                            <span>Density</span>
                            <strong>240 GSM</strong>
                        </div>
                        <div class="overlay-spec-tag">
                            <span>Knit Type</span>
                            <strong>28-Gauge</strong>
                        </div>
                        <div class="overlay-spec-tag">
                            <span>Purity</span>
                            <strong>100% Organic</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. FOUR PILLARS -->
        <section class="pillars-section">
            <div class="section-center-header">
                <div class="section-eyebrow" style="justify-content:center;">Conscious Ethos</div>
                <h2 class="section-headline">Four Pillars of Responsible Craft</h2>
                <p class="section-center-sub">
                    Quality streetwear engineered with respect for both craftspeople and the environment.
                </p>
            </div>

            <div class="pillars-grid">
                <div class="pillar-card">
                    <div class="pillar-icon-badge">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    </div>
                    <h3>100% Organic Cotton</h3>
                    <p>Grown from non-GMO seeds without toxic pesticides or harsh chemical brighteners—safe for sensitive skin.</p>
                    <span class="pillar-tag">GOTS Certified</span>
                </div>

                <div class="pillar-card">
                    <div class="pillar-icon-badge">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path></svg>
                    </div>
                    <h3>Water-Based Inks</h3>
                    <p>Breathable eco-friendly inks bond directly into cotton fibers so prints stay soft and never crack or peel.</p>
                    <span class="pillar-tag">Zero Plastisol</span>
                </div>

                <div class="pillar-card">
                    <div class="pillar-icon-badge">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18M9 21V9"></path></svg>
                    </div>
                    <h3>Tailored Street Drape</h3>
                    <p>Balanced drop-shoulder cut and proportional boxy hem designed for effortless everyday layering.</p>
                    <span class="pillar-tag">Custom Silhouette</span>
                </div>

                <div class="pillar-card">
                    <div class="pillar-icon-badge">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                    </div>
                    <h3>Zero Plastic Mailers</h3>
                    <p>Shipped in 100% biodegradable cassava mailers sealed with recyclable FSC paper packaging.</p>
                    <span class="pillar-tag">Compostable</span>
                </div>
            </div>
        </section>

        <!-- 5. CRAFT PROCESS -->
        <section class="process-section">
            <div class="section-center-header">
                <div class="section-eyebrow" style="justify-content:center;">From Fiber to Garment</div>
                <h2 class="section-headline">How Every Tee Is Made</h2>
                <p class="section-center-sub">
                    A slow-fashion workflow designed for consistent fit and lasting quality.
                </p>
            </div>

            <div class="process-grid">
                <div class="process-step-card">
                    <div class="step-number">01</div>
                    <h4>Long-Staple Sourcing</h4>
                    <p>Certified organic cotton selected for long fiber strength that resists pilling.</p>
                </div>

                <div class="process-step-card">
                    <div class="step-number">02</div>
                    <h4>Pattern Drafting</h4>
                    <p>Precision-cut patterns calibrated for modern unisex fit and reinforced seams.</p>
                </div>

                <div class="process-step-card">
                    <div class="step-number">03</div>
                    <h4>Screen Printing</h4>
                    <p>Limited graphic runs printed through fine mesh screens with waterborne pigments.</p>
                </div>

                <div class="process-step-card">
                    <div class="step-number">04</div>
                    <h4>Wash Testing</h4>
                    <p>Each batch is wash-tested across multiple cycles to guarantee zero shrinkage.</p>
                </div>
            </div>
        </section>

        <!-- 6. STUDIO INSET BANNER -->
        <section class="studio-inset-banner">
            <div class="studio-inset-img">
                <img src="/images/about/printing.jpg" alt="Artisanal Screen Printing Workshop at T-Shirt Online" loading="lazy">
            </div>
            <div class="studio-inset-content">
                <div class="section-eyebrow" style="color:#94a3b8;">Artisanal Print Lab</div>
                <h3 style="font-size: clamp(1.5rem, 2.6vw, 2rem); font-weight:800; color:#ffffff; margin:0 0 12px 0; line-height:1.2;">
                    Slow Craft Over Fast Trends.
                </h3>
                <p style="color:#cbd5e1; font-size:0.92rem; line-height:1.65; margin:0 0 22px 0;">
                    We produce in controlled small batches so we can maintain strict control over ink density, mesh tension, and seam finishing on every garment.
                </p>
                <div>
                    <a href="{{ route('shop.index') }}" class="btn-studio-light">
                        <span>Explore Current Drops</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 7. TEAM -->
        <section class="team-section">
            <div class="section-center-header">
                <div class="section-eyebrow" style="justify-content:center;">Creative Collective</div>
                <h2 class="section-headline">The Minds Behind the Seams</h2>
                <p class="section-center-sub">
                    Designers, textile engineers, and printmakers dedicated to perfected everyday staples.
                </p>
            </div>

            <div class="team-grid">
                <div class="team-card">
                    <div class="team-monogram">AC</div>
                    <h4>Alex Chen</h4>
                    <div class="team-role">Founder &amp; Creative Director</div>
                    <p>"Streetwear should have architectural structure. If a shirt doesn't hold its line, it doesn't ship."</p>
                </div>

                <div class="team-card">
                    <div class="team-monogram">ER</div>
                    <h4>Elena Rostova</h4>
                    <div class="team-role">Lead Textile Engineer</div>
                    <p>"We tested 24 cotton weights before formulating our 240 GSM jersey—balancing drape and softness."</p>
                </div>

                <div class="team-card">
                    <div class="team-monogram">MV</div>
                    <h4>Marcus Vance</h4>
                    <div class="team-role">Master Printmaker</div>
                    <p>"Water-based inks cure directly inside the yarn—no plastic feel, no flaking, just breathable art."</p>
                </div>
            </div>
        </section>

        <!-- 8. QUALITY GUARANTEE -->
        <section class="guarantee-box">
            <div class="guarantee-left">
                <div class="guarantee-badge">365-Day Promise</div>
                <h3>The T-Shirt Online Quality Guarantee</h3>
                <p>
                    If any seam unravels, collar warps, or print flakes within 365 days of wear, we replace it immediately.
                </p>
            </div>

            <div class="guarantee-features">
                <div class="guarantee-feat-tag">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <span>365-Day Warranty</span>
                </div>
                <div class="guarantee-feat-tag">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                    <span>30-Day Returns</span>
                </div>
                <div class="guarantee-feat-tag">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                    <span>Worldwide Delivery</span>
                </div>
            </div>
        </section>

        <!-- 9. FINALE CTA -->
        <section class="about-cta-banner">
            <h2 class="cta-headline">Ready to Feel the 240 GSM Difference?</h2>
            <p class="cta-subtext">
                Upgrade your everyday wardrobe with heavyweight organic streetwear built to last.
            </p>
            <div class="cta-actions">
                <a href="{{ route('shop.index') }}" class="btn-studio-light" style="height:44px; padding:0 24px;">
                    <span>Shop Collection</span>
                    <span>→</span>
                </a>
                <a href="{{ route('contact') }}" class="btn-cta-outline-dark">
                    <span>Get in Touch</span>
                </a>
            </div>
        </section>

    </div>
</div>

@endsection
