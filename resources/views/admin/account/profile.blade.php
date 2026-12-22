@extends('layouts.admin')

@section('title', 'Admin Account & Security')
@section('page-title', 'Admin Account & Security')

@section('styles')
<style>
    /* ==========================================================================
       HERO BANNER - Sleek Executive Identity Header
       ========================================================================== */
    .admin-hero-card {
        background:
            radial-gradient(600px circle at 92% -10%, rgba(56, 189, 248, 0.14), transparent 55%),
            radial-gradient(500px circle at 8% 120%, rgba(99, 102, 241, 0.14), transparent 55%),
            linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border: 1px solid #1e293b;
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 22px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 28px -8px rgba(15, 23, 42, 0.28);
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
        gap: 18px;
    }

    .hero-avatar-box {
        position: relative;
        width: 68px;
        height: 68px;
        border-radius: 16px;
        padding: 2px;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.38), rgba(255, 255, 255, 0.08));
        flex-shrink: 0;
    }

    .hero-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 14px;
        background: #1e293b;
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
        color: #f8fafc;
    }

    .hero-status-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #22c55e;
        border: 3px solid #0f172a;
        box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.35);
    }

    .hero-name {
        font-size: 1.38rem;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.4px;
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.2;
    }

    .hero-role-pill {
        display: inline-flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.12);
        color: #f8fafc;
        border: 1px solid rgba(255, 255, 255, 0.18);
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: var(--radius-full);
        letter-spacing: 0.3px;
    }

    .hero-meta-row {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 7px;
        flex-wrap: wrap;
        font-size: 0.82rem;
        color: #94a3b8;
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
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        padding: 10px 16px;
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 126px;
        backdrop-filter: blur(8px);
    }

    .stat-mini-label {
        font-size: 0.66rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    .stat-mini-value {
        font-size: 0.88rem;
        font-weight: 700;
        color: #f8fafc;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ==========================================================================
       TWO-COLUMN EQUAL-HEIGHT DASHBOARD GRID
       ========================================================================== */
    .admin-forms-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        align-items: stretch;
        margin-bottom: 12px;
    }

    @media (max-width: 1024px) {
        .admin-forms-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-panel-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    .panel-card-header {
        padding: 16px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .panel-header-title {
        font-size: 1rem;
        font-weight: 750;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .panel-header-sub {
        font-size: 0.78rem;
        color: #64748b;
        font-weight: 500;
        margin-top: 2px;
    }

    .panel-pill {
        font-size: 0.72rem;
        font-weight: 650;
        padding: 4px 10px;
        border-radius: 9999px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        white-space: nowrap;
    }

    .panel-pill-verified {
        background: #ecfdf5;
        color: #15803d;
        border-color: #bbf7d0;
    }

    .panel-card-body {
        padding: 22px 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .panel-form-flex {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .panel-form-actions {
        margin-top: auto;
        padding-top: 10px;
    }

    /* Avatar Upload Preview Box */
    .avatar-upload-zone {
        display: flex;
        align-items: center;
        gap: 16px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 18px;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .avatar-upload-zone:hover {
        border-color: #0f172a;
        background: #f1f5f9;
    }

    .avatar-preview-circle {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        object-fit: cover;
        border: 2px solid #ffffff;
        background: #ffffff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.12);
        flex-shrink: 0;
    }

    /* Form Inputs */
    .input-field-group {
        margin-bottom: 16px;
    }

    .input-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 650;
        color: #334155;
        letter-spacing: 0.2px;
        margin-bottom: 6px;
    }

    .input-with-icon {
        position: relative;
        display: flex;
        align-items: center;
    }

    .field-icon {
        position: absolute;
        left: 13px;
        color: #64748b;
        pointer-events: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .admin-input {
        width: 100%;
        height: 42px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        font-weight: 550;
        padding: 0 40px 0 40px;
        border-radius: 8px;
        font-size: 0.89rem;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .admin-input:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
        background: #ffffff;
    }

    .password-toggle-btn {
        position: absolute;
        right: 10px;
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: color 0.15s, background 0.15s;
    }

    .password-toggle-btn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }

    /* Password Strength Meter & Live Rules */
    .strength-meter-wrap {
        margin-top: 8px;
    }

    .strength-bars-track {
        display: flex;
        gap: 5px;
        height: 5px;
        margin-bottom: 5px;
    }

    .strength-bar-seg {
        flex: 1;
        height: 100%;
        border-radius: 9999px;
        background: #e2e8f0;
        transition: background 0.25s ease;
    }

    .strength-text {
        font-size: 0.76rem;
        font-weight: 600;
        color: #64748b;
        display: flex;
        justify-content: space-between;
    }

    .pwd-rules-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 18px;
    }

    .pwd-rule-item {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.76rem;
        font-weight: 550;
        color: #64748b;
        transition: color 0.2s ease;
    }

    .pwd-rule-dot {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        font-size: 0.62rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .pwd-rule-item.passed {
        color: #15803d;
        font-weight: 650;
    }

    .pwd-rule-item.passed .pwd-rule-dot {
        background: #16a34a;
        color: #ffffff;
    }

    /* Buttons */
    .btn-executive-save,
    .btn-executive-pwd {
        width: 100%;
        height: 42px;
        background: #0f172a;
        color: #ffffff;
        border: 1px solid #0f172a;
        padding: 0 20px;
        border-radius: 8px;
        font-size: 0.86rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn-executive-save:hover,
    .btn-executive-pwd:hover {
        background: #1e293b;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.28);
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
                    <span class="hero-status-dot" title="Online"></span>
                </div>

                <div>
                    <div class="hero-name">
                        <span>{{ $admin->name }}</span>
                        <span class="hero-role-pill">Super Admin</span>
                    </div>

                    <div class="hero-meta-row">
                        <div class="hero-meta-item">
                            <span style="font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-weight:500; color:#e2e8f0;">{{ $admin->email }}</span>
                        </div>
                        <div class="hero-meta-item">
                            <span style="color:#4ade80;">●</span>
                            <span style="color:#bbf7d0; font-weight:600;">Active Session</span>
                        </div>
                        <div class="hero-meta-item">
                            <span>Member since {{ $admin->created_at ? $admin->created_at->format('M Y') : 'Oct 2026' }}</span>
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
                    <span class="stat-mini-label">Security</span>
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
                <div>
                    <div class="panel-header-title">Profile Identity</div>
                    <div class="panel-header-sub">Update your display name, email, phone, and avatar</div>
                </div>
                <span class="panel-pill panel-pill-verified">Verified</span>
            </div>

            <div class="panel-card-body">
                <form action="{{ route('admin.account.profile.update') }}" method="POST" enctype="multipart/form-data" class="panel-form-flex">
                    @csrf

                    <!-- Avatar Upload Zone -->
                    <div class="avatar-upload-zone">
                        <img id="profileAvatarPreview" 
                             src="{{ $admin->avatar ? asset($admin->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($admin->name) . '&background=0f172a&color=fff&size=128' }}" 
                             alt="Avatar" 
                             class="avatar-preview-circle">

                        <div style="flex:1;">
                            <label style="font-size:0.8rem; font-weight:700; color:#0f172a; display:block; margin-bottom:2px;">
                                Profile Photo
                            </label>
                            <div style="font-size:0.75rem; color:#64748b; margin-bottom:9px;">
                                Square JPG, PNG, or WEBP (Max 5MB)
                            </div>

                            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                                <label for="avatarFileInput" class="btn-outline" style="cursor:pointer; height:32px; padding:0 12px; font-size:0.78rem; font-weight:600; color:#0f172a; background:#ffffff; border:1px solid #cbd5e1; border-radius:7px; display:inline-flex; align-items:center; gap:6px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                                    <span>Change Photo</span>
                                </label>
                                <input type="file" id="avatarFileInput" name="avatar" accept="image/*" style="display:none;" onchange="previewAdminAvatar(this)">

                                @if ($admin->avatar)
                                    <label style="font-size:0.76rem; font-weight:600; color:#dc2626; display:inline-flex; align-items:center; gap:5px; cursor:pointer;">
                                        <input type="checkbox" name="remove_avatar" value="1" style="accent-color:#ef4444;">
                                        <span>Remove</span>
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
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            </span>
                            <input type="text" name="name" class="admin-input" value="{{ old('name', $admin->name) }}" required placeholder="Enter administrator name">
                        </div>
                    </div>

                    <!-- Administrator Email Address -->
                    <div class="input-field-group">
                        <label class="input-label">Admin Email</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </span>
                            <input type="email" name="email" class="admin-input" value="{{ old('email', $admin->email) }}" required placeholder="admin@tshirtstore.com">
                        </div>
                    </div>

                    <!-- Administrator Contact Phone -->
                    <div class="input-field-group">
                        <label class="input-label">Contact Phone</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </span>
                            <input type="text" name="phone" class="admin-input" value="{{ old('phone', $admin->phone ?? '+1 (800) 555-TEES') }}" placeholder="+855 (0) 12 345 678">
                        </div>
                    </div>

                    <div class="panel-form-actions">
                        <button type="submit" class="btn-executive-save">
                            <span>Save Profile</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- COLUMN 2: Master Security & Password -->
        <div class="form-panel-card">
            <div class="panel-card-header">
                <div>
                    <div class="panel-header-title">Security &amp; Password</div>
                    <div class="panel-header-sub">Rotate password regularly to keep access protected</div>
                </div>
                <span class="panel-pill">Bcrypt-12</span>
            </div>

            <div class="panel-card-body">
                <form action="{{ route('admin.account.password') }}" method="POST" id="passwordChangeForm" class="panel-form-flex">
                    @csrf

                    <!-- Current Password -->
                    <div class="input-field-group">
                        <label class="input-label">Current Password</label>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </span>
                            <input type="password" id="current_password" name="current_password" class="admin-input" required placeholder="Enter current password">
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
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 9.9-1"></path></svg>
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
                                <span id="strengthLabel">Enter new password</span>
                                <span id="strengthScore">0 / 4</span>
                            </div>
                        </div>
                    </div>

                    <!-- Live Requirements Checklist -->
                    <div class="pwd-rules-grid">
                        <div class="pwd-rule-item" id="ruleLen"><span class="pwd-rule-dot">✓</span><span>8+ characters</span></div>
                        <div class="pwd-rule-item" id="ruleCase"><span class="pwd-rule-dot">✓</span><span>Upper &amp; lowercase</span></div>
                        <div class="pwd-rule-item" id="ruleNum"><span class="pwd-rule-dot">✓</span><span>At least 1 number</span></div>
                        <div class="pwd-rule-item" id="ruleSym"><span class="pwd-rule-dot">✓</span><span>Special symbol</span></div>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="input-field-group">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                            <label class="input-label" style="margin-bottom:0;">Confirm Password</label>
                            <span id="matchIndicator" style="font-size:0.74rem; font-weight:650;"></span>
                        </div>
                        <div class="input-with-icon">
                            <span class="field-icon">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            </span>
                            <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="admin-input" required placeholder="Repeat new password" oninput="verifyPasswordMatch()">
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('new_password_confirmation', this)">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            </button>
                        </div>
                    </div>

                    <div class="panel-form-actions">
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

    // Real-Time Password Strength Evaluator + Live Rule Checklist
    function checkPasswordStrength(password) {
        const hasLen = password.length >= 8;
        const hasCase = /[A-Z]/.test(password) && /[a-z]/.test(password);
        const hasNum = /[0-9]/.test(password);
        const hasSym = /[^A-Za-z0-9]/.test(password);

        document.getElementById('ruleLen')?.classList.toggle('passed', hasLen);
        document.getElementById('ruleCase')?.classList.toggle('passed', hasCase);
        document.getElementById('ruleNum')?.classList.toggle('passed', hasNum);
        document.getElementById('ruleSym')?.classList.toggle('passed', hasSym);

        let score = 0;
        if (!password) {
            updateStrengthUI(0, 'Enter new password', '#64748b');
            verifyPasswordMatch();
            return;
        }

        if (hasLen) score++;
        if (hasCase) score++;
        if (hasNum) score++;
        if (hasSym) score++;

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
