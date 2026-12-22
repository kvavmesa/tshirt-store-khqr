@extends('layouts.admin')

@section('title', 'Content Management')
@section('page-title', 'Storefront Content Management')
@section('fixed-page', '1')

@section('styles')
<style>
    @media (min-width: 901px) {
        #contentStudioForm {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        .studio-grid {
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
    }

    .content-studio-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 22px;
        margin-bottom: 16px;
        flex-shrink: 0;
    }

    .studio-title {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
        margin: 0;
    }

    .studio-sub {
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 2px;
    }

    .studio-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-studio-ghost {
        height: 38px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .btn-studio-ghost:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .btn-studio-primary {
        height: 38px;
        padding: 0 18px;
        border-radius: 8px;
        border: 1px solid #0f172a;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.83rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .btn-studio-primary:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    .studio-grid {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 18px;
        align-items: start;
        flex: 1 1 auto;
        min-height: 0;
    }

    @media (min-width: 1121px) {
        .studio-grid {
            overflow: hidden;
            align-items: stretch;
        }
        .studio-stack {
            height: 100%;
            min-height: 0;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .studio-stack::-webkit-scrollbar {
            width: 5px;
        }
        .studio-stack::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
    }

    @media (max-width: 1120px) {
        .studio-grid {
            grid-template-columns: 1fr;
        }
    }

    .studio-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .studio-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .studio-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .studio-card-title {
        font-size: 0.94rem;
        font-weight: 750;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .studio-step-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 750;
    }

    .studio-card-meta {
        font-size: 0.74rem;
        font-weight: 600;
        color: #64748b;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 3px 9px;
        border-radius: 9999px;
    }

    .studio-card-body {
        padding: 20px;
    }

    .studio-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 650;
        color: #334155;
        margin-bottom: 6px;
    }

    .studio-input,
    .studio-textarea {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        font-size: 0.86rem;
        font-weight: 500;
        border-radius: 8px;
        padding: 9px 12px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .studio-input {
        height: 40px;
    }

    .studio-textarea {
        resize: vertical;
        line-height: 1.5;
    }

    .studio-input:focus,
    .studio-textarea:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
    }

    .studio-field-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 14px;
    }

    @media (max-width: 640px) {
        .studio-field-grid-2 {
            grid-template-columns: 1fr;
        }
    }

    /* Live Banner Preview */
    .lookbook-preview-stage {
        position: relative;
        width: 100%;
        height: 205px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        margin-bottom: 14px;
        background: #0f172a;
    }

    .lookbook-preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: opacity 0.2s ease;
    }

    .lookbook-preview-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(95deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.7) 52%, rgba(15, 23, 42, 0.24) 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 24px 28px;
    }

    .lookbook-upload-row {
        display: grid;
        grid-template-columns: 1fr 1.25fr;
        gap: 14px;
        margin-bottom: 16px;
    }

    @media (max-width: 768px) {
        .lookbook-upload-row {
            grid-template-columns: 1fr;
        }
    }

    .lookbook-dropzone {
        border: 1px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 10px;
        padding: 16px;
        text-align: center;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .lookbook-dropzone:hover {
        border-color: #0f172a;
        background: #f1f5f9;
    }

    .lookbook-url-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 10px;
    }

    .preset-chip {
        height: 28px;
        padding: 0 10px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.74rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .preset-chip:hover {
        background: #f1f5f9;
        border-color: #0f172a;
        color: #0f172a;
    }

    /* Featured Drops Checklist */
    .featured-scroll-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        max-height: 265px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .featured-scroll-list::-webkit-scrollbar {
        width: 5px;
    }

    .featured-scroll-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }

    .featured-product-item {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 8px 12px;
        border-radius: 9px;
        cursor: pointer;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .featured-product-item:hover {
        background: #ffffff;
        border-color: #94a3b8;
    }

    .featured-product-item.is-selected {
        background: #ffffff;
        border-color: #0f172a;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    }
</style>
@endsection

@section('content')
    <form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data" id="contentStudioForm">
        @csrf

        <!-- Top Studio Bar -->
        <div class="content-studio-header">
            <div>
                <h2 class="studio-title">Storefront Content Studio</h2>
                <div class="studio-sub">Customize your homepage banner, announcements, featured drops, and brand details.</div>
            </div>

            <div class="studio-actions">
                <a href="{{ route('home') }}" target="_blank" class="btn-studio-ghost">
                    <span>Preview Storefront</span>
                    <span>↗</span>
                </a>
                <button type="submit" class="btn-studio-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                    <span>Save All Changes</span>
                </button>
            </div>
        </div>

        <div class="studio-grid">
            <!-- LEFT COLUMN: Lookbook Campaign Editor -->
            <div class="studio-stack">
                <div class="studio-card">
                    <div class="studio-card-head">
                        <h3 class="studio-card-title">
                            <span class="studio-step-pill">1</span>
                            <span>Lookbook Campaign Banner</span>
                        </h3>
                        <span class="studio-card-meta">Live Preview</span>
                    </div>

                    <div class="studio-card-body">
                        <!-- Live Interactive Preview -->
                        <div class="lookbook-preview-stage">
                            <img id="bannerLivePreview" src="{{ asset($settings['lookbook_banner_image']) }}" alt="Banner Preview" class="lookbook-preview-img">
                            <div class="lookbook-preview-scrim">
                                <span id="previewBadge" style="display:inline-block; align-self:flex-start; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.28); color:#ffffff; font-size:0.66rem; font-weight:700; padding:3px 10px; border-radius:9999px; margin-bottom:10px; letter-spacing:0.6px;">
                                    {{ $settings['lookbook_badge'] }}
                                </span>
                                <h4 style="font-size:1.4rem; font-weight:800; color:#ffffff; margin:0 0 8px 0; line-height:1.18;">
                                    <span id="previewTitleText">{{ $settings['lookbook_title'] }}</span>
                                    <span id="previewSubtitle" style="color:#a5b4fc;">{{ $settings['lookbook_subtitle'] }}</span>
                                </h4>
                                <p id="previewDesc" style="color:#cbd5e1; font-size:0.81rem; line-height:1.45; margin:0 0 14px 0; max-width:460px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                    {{ $settings['lookbook_desc'] }}
                                </p>
                                <span id="previewBtnText" style="display:inline-block; align-self:flex-start; background:#ffffff; color:#0f172a; font-size:0.74rem; font-weight:700; padding:7px 16px; border-radius:9999px;">
                                    {{ $settings['lookbook_btn_text'] }}
                                </span>
                            </div>
                            <div id="newBadgeNotice" style="position:absolute; top:12px; right:12px; background:rgba(16,185,129,0.94); color:#fff; font-size:0.7rem; font-weight:750; padding:4px 10px; border-radius:9999px; display:none;">
                                ✓ New Photo Ready
                            </div>
                        </div>

                        <!-- Upload & Image Source -->
                        <div class="lookbook-upload-row">
                            <div class="lookbook-dropzone" onclick="document.getElementById('lookbook_image_file').click()">
                                <input type="file" id="lookbook_image_file" name="lookbook_image_file" accept="image/*" style="display:none;" onchange="previewBannerFile(this)">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                <div style="font-size:0.84rem; font-weight:700; color:#0f172a;">Upload Banner Image</div>
                                <div style="font-size:0.72rem; color:#64748b;">PNG, JPG, WEBP</div>
                            </div>

                            <div class="lookbook-url-box">
                                <div>
                                    <label class="studio-label">Image URL / Path</label>
                                    <input type="text" id="lookbook_banner_image_input" name="lookbook_banner_image" class="studio-input" style="height:36px; font-size:0.8rem;" value="{{ $settings['lookbook_banner_image'] }}" oninput="previewBannerUrl(this.value)">
                                </div>

                                <div>
                                    <div style="font-size:0.68rem; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:5px;">Quick Presets</div>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                        <button type="button" onclick="selectPresetBanner('/images/hero-editorial.jpg')" class="preset-chip">Urban Streetwear</button>
                                        <button type="button" onclick="selectPresetBanner('/images/lookbook-portrait.jpg')" class="preset-chip">Studio Model</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Banner Copy Fields -->
                        <div class="studio-field-grid-2">
                            <div>
                                <label class="studio-label">Badge Text</label>
                                <input type="text" name="lookbook_badge" value="{{ $settings['lookbook_badge'] }}" class="studio-input" oninput="document.getElementById('previewBadge').textContent = this.value">
                            </div>
                            <div>
                                <label class="studio-label">Button Text</label>
                                <input type="text" name="lookbook_btn_text" value="{{ $settings['lookbook_btn_text'] }}" class="studio-input" oninput="document.getElementById('previewBtnText').textContent = this.value">
                            </div>
                        </div>

                        <div class="studio-field-grid-2">
                            <div>
                                <label class="studio-label">Main Headline (Line 1)</label>
                                <input type="text" name="lookbook_title" value="{{ $settings['lookbook_title'] }}" class="studio-input" oninput="document.getElementById('previewTitleText').textContent = this.value">
                            </div>
                            <div>
                                <label class="studio-label">Accent Subtitle (Line 2)</label>
                                <input type="text" name="lookbook_subtitle" value="{{ $settings['lookbook_subtitle'] }}" class="studio-input" oninput="document.getElementById('previewSubtitle').textContent = this.value">
                            </div>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label class="studio-label">Banner Description</label>
                            <textarea name="lookbook_desc" rows="2" class="studio-textarea" oninput="document.getElementById('previewDesc').textContent = this.value">{{ $settings['lookbook_desc'] }}</textarea>
                        </div>

                        <div>
                            <label class="studio-label">Button Target URL</label>
                            <input type="text" name="lookbook_btn_url" value="{{ $settings['lookbook_btn_url'] }}" class="studio-input" placeholder="/shop">
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Announcement, Featured Products & Brand Story -->
            <div class="studio-stack">
                <!-- 2. Announcement & Hero -->
                <div class="studio-card">
                    <div class="studio-card-head">
                        <h3 class="studio-card-title">
                            <span class="studio-step-pill">2</span>
                            <span>Announcement &amp; Hero Copy</span>
                        </h3>
                    </div>

                    <div class="studio-card-body">
                        <div style="margin-bottom:14px;">
                            <label class="studio-label">Top Announcement Bar Text</label>
                            <input type="text" name="announcement_text" class="studio-input" value="{{ $settings['announcement_text'] }}" placeholder="e.g. Free delivery on orders over $50">
                        </div>

                        <div>
                            <label class="studio-label">Hero Headline / Tagline</label>
                            <input type="text" name="hero_tagline" class="studio-input" value="{{ $settings['hero_tagline'] }}">
                        </div>
                    </div>
                </div>

                <!-- 3. Featured Products -->
                <div class="studio-card">
                    <div class="studio-card-head">
                        <h3 class="studio-card-title">
                            <span class="studio-step-pill">3</span>
                            <span>Featured Drops</span>
                        </h3>
                        <span class="studio-card-meta" id="featuredCountBadge">{{ $allProducts->where('is_featured', true)->count() }} Selected</span>
                    </div>

                    <div class="studio-card-body">
                        <div class="featured-scroll-list">
                            @foreach ($allProducts as $product)
                                <label class="featured-product-item {{ $product->is_featured ? 'is-selected' : '' }}">
                                    <input type="checkbox" name="featured_ids[]" value="{{ $product->id }}" {{ $product->is_featured ? 'checked' : '' }} onchange="syncFeaturedItem(this)" style="accent-color:#0f172a; width:15px; height:15px; flex-shrink:0;">
                                    <img src="{{ asset($product->image) }}" alt="" style="width:34px; height:34px; border-radius:6px; object-fit:cover; border:1px solid #e2e8f0; flex-shrink:0;">
                                    <span style="font-size:0.83rem; font-weight:600; color:#0f172a; flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $product->name }}</span>
                                    <span style="font-size:0.76rem; font-weight:650; color:#64748b;">${{ number_format($product->price, 2) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 4. About Us & Contact -->
                <div class="studio-card">
                    <div class="studio-card-head">
                        <h3 class="studio-card-title">
                            <span class="studio-step-pill">4</span>
                            <span>Brand Story &amp; Contact</span>
                        </h3>
                    </div>

                    <div class="studio-card-body">
                        <div style="margin-bottom:14px;">
                            <label class="studio-label">Our Brand Story</label>
                            <textarea name="about_story" rows="3" class="studio-textarea">{{ $settings['about_story'] }}</textarea>
                        </div>

                        <div class="studio-field-grid-2">
                            <div>
                                <label class="studio-label">Support Email</label>
                                <input type="email" name="support_email" class="studio-input" value="{{ $settings['support_email'] }}">
                            </div>

                            <div>
                                <label class="studio-label">Service Phone</label>
                                <input type="text" name="phone" class="studio-input" value="{{ $settings['phone'] }}">
                            </div>
                        </div>

                        <div>
                            <label class="studio-label">Studio Location &amp; Address</label>
                            <input type="text" name="address" class="studio-input" value="{{ $settings['address'] }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewBannerFile(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('bannerLivePreview');
                    if (img) img.src = e.target.result;
                    const notice = document.getElementById('newBadgeNotice');
                    if (notice) notice.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function selectPresetBanner(url) {
            const img = document.getElementById('bannerLivePreview');
            if (img) img.src = url;
            const input = document.getElementById('lookbook_banner_image_input');
            if (input) input.value = url;
            const fileInput = document.getElementById('lookbook_image_file');
            if (fileInput) fileInput.value = '';
            const notice = document.getElementById('newBadgeNotice');
            if (notice) notice.style.display = 'block';
        }

        function previewBannerUrl(url) {
            if (url && url.trim()) {
                const img = document.getElementById('bannerLivePreview');
                if (img) img.src = url.trim();
            }
        }

        function syncFeaturedItem(checkbox) {
            const label = checkbox.closest('.featured-product-item');
            if (label) {
                label.classList.toggle('is-selected', checkbox.checked);
            }
            const count = document.querySelectorAll('input[name="featured_ids[]"]:checked').length;
            const badge = document.getElementById('featuredCountBadge');
            if (badge) {
                badge.textContent = count + ' Selected';
            }
        }
    </script>
@endsection

