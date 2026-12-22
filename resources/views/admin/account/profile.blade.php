@extends('layouts.admin')

@section('title', 'Admin Account & Security')
@section('page-title', 'Admin Account & Security')

@section('styles')
<style>
    /* ==========================================================================
       HERO BANNER - Clean Identity Card
       ========================================================================== */
    .admin-hero-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 22px 24px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }

    .admin-hero-card::before {
        display: none;
    }

    .hero-flex-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .hero-identity-left {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .hero-avatar-box {
        position: relative;
        width: 64px;
        height: 64px;
        border-radius: 14px;
        padding: 0;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
        overflow: hidden;
    }

    .hero-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 14px;
        background: #f1f5f9;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-avatar-initials {
        font-size: 1.65rem;
        font-weight: 800;
        color: #334155;
    }

    .hero-name {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.4px;
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.2;
    }

    .hero-role-pill {
        display: inline-flex;
        align-items: center;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 650;
        padding: 2px 9px;
        border-radius: var(--radius-full);
        letter-spacing: 0.3px;
    }

    .hero-meta-row {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 6px;
        flex-wrap: wrap;
        font-size: 0.84rem;
        color: #64748b;
    }

    .hero-meta-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .hero-metrics-right {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .stat-mini-pill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 120px;
    }

    .stat-mini-label {
        font-size: 0.68rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-mini-value {
        font-size: 0.88rem;
        font-weight: 750;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ==========================================================================
       TWO-COLUMN DASHBOARD GRID
       ========================================================================== */
    .admin-forms-grid {
        display: grid;
        grid-template-columns: 1.2fr 1.15fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 28px;
    }

    @media (max-width: 1024px) {
        .admin-forms-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-panel-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 6px 18px rgba(0, 0, 0, 0.02);
    }

    .panel-card-header {
        padding: 18px 24px;
        border-bottom: 1.5px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .panel-header-title {
        font-size: 1.12rem;
        font-weight: 850;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .panel-header-sub {
        font-size: 0.84rem;
        color: #475569;
        font-weight: 500;
        margin-top: 3px;
    }

    .panel-card-body {
        padding: 24px 26px;
    }

    /* Avatar Upload Preview Box */
    .avatar-upload-zone {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        border-radius: var(--radius-md);
        padding: 18px;
        margin-bottom: 22px;
        transition: all 0.2s ease;
    }

    .avatar-upload-zone:hover {
        border-color: #4f46e5;
        background: #f1f5f9;
    }

    .avatar-preview-circle {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #cbd5e1;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Form Inputs */
    .input-field-group {
        margin-bottom: 18px;
    }

    .input-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 7px;
    }

    .input-with-icon {
        position: relative;
        display: flex;
        align-items: center;
    }

    .field-icon {
        position: absolute;
        left: 14px;
        color: #64748b;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .admin-input {
        width: 100%;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        color: #0f172a;
        font-weight: 650;
        padding: 12px 14px 12px 42px;
        border-radius: 10px;
        font-size: 0.92rem;
        outline: none;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease;
    }

    .admin-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        background: #ffffff;
    }

    .password-toggle-btn {
        position: absolute;
        right: 12px;
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.2s;
    }

    .password-toggle-btn:hover {
        color: #0f172a;
    }

    /* Password Strength Meter */
    .strength-meter-wrap {
        margin-top: 8px;
    }

    .strength-bars-track {
        display: flex;
        gap: 5px;
        height: 6px;
        margin-bottom: 6px;
    }

    .strength-bar-seg {
        flex: 1;
        height: 100%;
        border-radius: 3px;
        background: #e2e8f0;
        transition: background 0.25s ease;
    }

    .strength-text {
        font-size: 0.78rem;
        font-weight: 700;
        color: #475569;
        display: flex;
        justify-content: space-between;
    }

    /* Buttons */
    .btn-executive-save,
    .btn-executive-pwd {
        width: 100%;
        background: #0f172a;
        color: #ffffff;
        border: 1px solid #0f172a;
        padding: 11px 20px;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.15s ease, transform 0.15s ease;
    }

    .btn-executive-save:hover,
    .btn-executive-pwd:hover {
        background: #1e293b;
        transform: translateY(-1px);
    }

    /* Security Notice Box */
    .security-notice-callout {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.82rem;
        color: #475569;
        line-height: 1.45;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    /* ==========================================================================
       BOTTOM TELEMETRY CARDS (Security Specs)
       ========================================================================== */
    .telemetry-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    @media (max-width: 900px) {
        .telemetry-cards-grid {
            grid-template-columns: 1fr;
        }
    }

    .telemetry-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px 22px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .telemetry-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #334155;
        letter-spacing: 0.5px;
    }

    .telemetry-main {
        font-size: 1.15rem;
        font-weight: 850;
        color: #0f172a;
    }

    .telemetry-desc {
        font-size: 0.82rem;
        color: #475569;
        font-weight: 500;
        line-height: 1.5;
    }
</style>
@endsection

@section('content')

    <!-- 1. HERO IDENTITY BENTO BANNER -->
    <div class="admin-hero-card">
        <div class="hero-flex-wrap">
            <div class="hero-identity-left">
                <div class="hero-avatar-box">
                    <div class="hero-avatar-inner">
                        @if ($admin->avatar)
                            <img src="{{ asset($admin->avatar) }}" alt="{{ $admin->name }}" class="hero-avatar-img" id="heroAvatarDisplay">
                        @else
                            <span class="hero-avatar-initials" id="heroAvatarDisplay">{{ strtoupper(substr($admin->name, 0, 1)) }}</span>
                        @endif
                    </div>
                </div>

                <div>
                    <div class="hero-name">
                        <span>{{ $admin->name }}</span>
                        <span class="hero-role-pill">Admin</span>
                    </div>

                    <div class="hero-meta-row">
                        <div class="hero-meta-item">
                            <span style="font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-weight:600; color:#334155;">{{ $admin->email }}</span>
                        </div>
                        <div class="hero-meta-item">
                            <span style="color:#16a34a;">●</span>
                            <span style="color:#166534; font-weight:600;">Active Session</span>
                        </div>
                        <div class="hero-meta-item">
                            <span>Since {{ $admin->created_at ? $admin->created_at->format('M Y') : 'Oct 2026' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-metrics-right">
                <div class="stat-mini-pill">
                    <span class="stat-mini-label">Role</span>
                    <span class="stat-mini-value">Root Access</span>
                </div>

                <div class="stat-mini-pill">
                    <span class="stat-mini-label">Encryption</span>
                    <span class="stat-mini-value">Bcrypt-12</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. TWO-COLUMN INTERACTIVE FORMS GRID -->
    <div class="admin-forms-grid">

        <!-- COLUMN 1: Profile & Identity Management -->
        <div class="form-panel-card">
            <div class="panel-card-header">
                <div class="panel-header-title">Profile Identity</div>
                <span class="badge-status badge-blue">Verified</span>
            </div>

            <div class="panel-card-body">
                <form action="{{ route('admin.account.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Avatar Upload Zone -->
                    <div class="avatar-upload-zone">
                        <img id="profileAvatarPreview" 
                             src="{{ $admin->avatar ? asset($admin->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($admin->name) . '&background=4f46e5&color=fff&size=128' }}" 
                             alt="Avatar" 
                             class="avatar-preview-circle">

                        <div style="flex:1;">
                            <label style="font-size:0.82rem; font-weight:800; color:#0f172a; text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:4px;">
                                Profile Avatar Photo
                            </label>
                            <div style="font-size:0.78rem; color:#64748b; font-weight:500; margin-bottom:10px;">
                                Recommended: Square JPG, PNG, or WEBP (Max 5MB).
                            </div>

                            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                                <label for="avatarFileInput" class="btn-outline" style="cursor:pointer; padding:7px 14px; font-size:0.82rem; font-weight:750; color:#1e293b; background:#ffffff; border:1.5px solid #cbd5e1; border-radius:8px; display:inline-flex; align-items:center; gap:6px;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                    <span>Upload New Photo</span>
                                </label>
                                <input type="file" id="avatarFileInput" name="avatar" accept="image/*" style="display:none;" onchange="previewAdminAvatar(this)">

                                @if ($admin->avatar)
                                    <label style="font-size:0.8rem; font-weight:700; color:#dc2626; display:inline-flex; align-items:center; gap:5px; cursor:pointer;">
                                        <input type="checkbox" name="remove_avatar" value="1" style="accent-color:#ef4444;">
                                        <span>Remove avatar</span>
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Administrator Full Name -->
                    <div class="input-field-group">
                        <label class="input-label">Display Name</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            </span>
                            <input type="text" name="name" class="admin-input" value="{{ old('name', $admin->name) }}" required placeholder="Enter administrator name">
                        </div>
                    </div>

                    <!-- Administrator Email Address -->
                    <div class="input-field-group">
                        <label class="input-label">Admin Email</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </span>
                            <input type="email" name="email" class="admin-input" value="{{ old('email', $admin->email) }}" required placeholder="admin@tshirtstore.com">
                        </div>
                    </div>

                    <!-- Administrator Contact Phone -->
                    <div class="input-field-group">
                        <label class="input-label">Phone</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                            <input type="text" name="phone" class="admin-input" value="{{ old('phone', $admin->phone ?? '+1 (800) 555-TEES') }}" placeholder="+855 (0) 12 345 678">
                        </div>
                    </div>

                    <button type="submit" class="btn-executive-save">
                        <span>Save Profile</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- COLUMN 2: Master Security & Password -->
        <div class="form-panel-card">
            <div class="panel-card-header">
                <div class="panel-header-title">Security & Password</div>
                <span class="badge-status badge-blue">Bcrypt 12</span>
            </div>

            <div class="panel-card-body">
                <form action="{{ route('admin.account.password') }}" method="POST" id="passwordChangeForm">
                    @csrf

                    <!-- Current Password -->
                    <div class="input-field-group">
                        <label class="input-label">Current Password</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </span>
                            <input type="password" id="current_password" name="current_password" class="admin-input" required placeholder="Enter current admin password">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('current_password', this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="input-field-group">
                        <label class="input-label">New Password</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 9.9-1"></path></svg>
                            </span>
                            <input type="password" id="new_password" name="new_password" class="admin-input" required placeholder="Minimum 8 characters" oninput="checkPasswordStrength(this.value)">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('new_password', this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>

                        <!-- Live Strength Meter -->
                        <div class="strength-meter-wrap">
                            <div class="strength-bars-track">
                                <div class="strength-bar-seg" id="seg1"></div>
                                <div class="strength-bar-seg" id="seg2"></div>
                                <div class="strength-bar-seg" id="seg3"></div>
                                <div class="strength-bar-seg" id="seg4"></div>
                            </div>
                            <div class="strength-text">
                                <span id="strengthLabel" style="font-weight:700;">Enter new password</span>
                                <span id="strengthScore" style="font-weight:800;">0 / 4</span>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="input-field-group">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:7px;">
                            <label class="input-label" style="margin-bottom:0;">Confirm Password</label>
                            <span id="matchIndicator" style="font-size:0.75rem; font-weight:700;"></span>
                        </div>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            </span>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="admin-input" required placeholder="Repeat new password" oninput="verifyPasswordMatch()">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('new_password_confirmation', this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <div style="margin-top:24px;">
                        <button type="submit" class="btn-executive-pwd">
                            <span>Update Password</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection

@section('scripts')
<script>
    // Live Avatar Preview Handler
    function previewAdminAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileAvatarPreview').src = e.target.result;
                const heroAvatar = document.getElementById('heroAvatarDisplay');
                if (heroAvatar) {
                    if (heroAvatar.tagName.toLowerCase() === 'img') {
                        heroAvatar.src = e.target.result;
                    } else {
                        heroAvatar.outerHTML = `<img src="${e.target.result}" alt="Avatar" class="hero-avatar-img" id="heroAvatarDisplay">`;
                    }
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Toggle Password Visibility
    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>`;
            btn.style.color = '#0284c7';
        } else {
            input.type = 'password';
            btn.innerHTML = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>`;
            btn.style.color = '#64748b';
        }
    }

    // Real-Time Password Strength Evaluator
    function checkPasswordStrength(password) {
        let score = 0;
        if (!password) {
            updateStrengthUI(0, 'Enter new password', '#64748b');
            return;
        }

        if (password.length >= 8) score++;
        if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        let label = 'Weak';
        let color = '#dc2626'; // Red

        if (score === 2) {
            label = 'Fair';
            color = '#d97706'; // Amber
        } else if (score === 3) {
            label = 'Good';
            color = '#0284c7'; // Blue
        } else if (score >= 4) {
            label = 'Strong & Secure';
            color = '#15803d'; // Green
        }

        updateStrengthUI(score, label, color);
        verifyPasswordMatch();
    }

    function updateStrengthUI(score, label, color) {
        for (let i = 1; i <= 4; i++) {
            const seg = document.getElementById('seg' + i);
            if (i <= score) {
                seg.style.background = color;
            } else {
                seg.style.background = '#e2e8f0';
            }
        }
        const labelEl = document.getElementById('strengthLabel');
        const scoreEl = document.getElementById('strengthScore');
        if (labelEl) {
            labelEl.textContent = label;
            labelEl.style.color = color;
        }
        if (scoreEl) {
            scoreEl.textContent = score + ' / 4';
            scoreEl.style.color = color;
        }
    }

    // Live Password Match Verifier
    function verifyPasswordMatch() {
        const pwd = document.getElementById('new_password').value;
        const confirm = document.getElementById('new_password_confirmation').value;
        const indicator = document.getElementById('matchIndicator');

        if (!confirm) {
            indicator.textContent = '';
            return;
        }

        if (pwd === confirm) {
            indicator.textContent = '✓ Passwords Match';
            indicator.style.color = '#15803d';
        } else {
            indicator.textContent = '✕ Passwords do not match';
            indicator.style.color = '#dc2626';
        }
    }
</script>
@endsection
