@extends('layouts.admin')

@section('title', 'Promotions & Discounts')
@section('page-title', 'Promotions & Discount Codes')
@section('fixed-page', '1')

@section('styles')
<style>
    .promo-header-box {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .promo-title-group h2 {
        font-size: 1.55rem;
        font-weight: 850;
        color: #0f172a;
        margin: 0 0 4px;
        letter-spacing: -0.02em;
    }

    .promo-title-group p {
        color: #64748b;
        font-size: 0.88rem;
        margin: 0;
    }

    /* Helpful Banner explaining Home Page Promo Visibility */
    .promo-tip-card {
        background: #f0fdf4;
        border: 1.5px solid #bbf7d0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.05);
    }

    .promo-tip-icon {
        font-size: 1.35rem;
        line-height: 1;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .promo-tip-text {
        font-size: 0.88rem;
        color: #166534;
        line-height: 1.55;
    }

    .promo-tip-text strong {
        color: #14532d;
        font-weight: 800;
    }

    /* Main Grid Layout */
    .promo-main-grid {
        display: grid;
        grid-template-columns: 1.8fr 1.2fr;
        gap: 24px;
        align-items: stretch;
        flex: 1;
        min-height: 0;
    }

    /* Studio Card */
    .promo-studio-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .promo-card-header {
        padding: 18px 22px;
        border-bottom: 1.5px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
    }

    .promo-card-header h3 {
        font-size: 1.05rem;
        font-weight: 850;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .promo-badge-counter {
        font-size: 0.72rem;
        font-weight: 800;
        background: #e2e8f0;
        color: #334155;
        padding: 2px 8px;
        border-radius: 9999px;
    }

    /* Table Styles */
    .promo-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .promo-table th {
        font-size: 0.72rem;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        background: #ffffff;
        padding: 12px 18px;
        border-bottom: 1.5px solid #e2e8f0;
    }

    .promo-table td {
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
        color: #334155;
        vertical-align: middle;
    }

    .promo-table tr:hover td {
        background: #f8fafc;
    }

    .promo-code-chip {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.95rem;
        font-weight: 850;
        color: #0f172a;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .promo-discount-badge {
        display: inline-flex;
        align-items: center;
        font-weight: 700;
        font-size: 0.8rem;
        color: #0f172a;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 3px 9px;
        border-radius: 6px;
    }

    .promo-status-active {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
        font-size: 0.74rem;
        font-weight: 650;
        padding: 3px 9px;
        border-radius: 9999px;
    }

    .promo-status-disabled {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fefce8;
        border: 1px solid #fef08a;
        color: #854d0e;
        font-size: 0.74rem;
        font-weight: 650;
        padding: 3px 9px;
        border-radius: 9999px;
    }

    .promo-status-expired {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        font-size: 0.74rem;
        font-weight: 650;
        padding: 3px 9px;
        border-radius: 9999px;
    }

    /* Action Buttons in Row */
    .promo-actions-group {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
    }

    .btn-promo-action {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 10px;
        border-radius: 7px;
        font-size: 0.75rem;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
        text-decoration: none;
    }

    .btn-promo-action:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .btn-promo-pause {
        border-color: #e2e8f0;
        background: #ffffff;
        color: #475569;
    }

    .btn-promo-pause:hover {
        background: #fefce8;
        border-color: #fde68a;
        color: #854d0e;
    }

    .btn-promo-enable {
        border-color: #bbf7d0;
        background: #ffffff;
        color: #166534;
    }

    .btn-promo-enable:hover {
        background: #f0fdf4;
        border-color: #86efac;
    }

    .btn-promo-delete {
        border-color: #e2e8f0;
        background: #ffffff;
        color: #64748b;
    }

    .btn-promo-delete:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #dc2626;
    }

    /* Form Card Styling */
    .promo-form-panel {
        padding: 24px;
        align-self: start;
        max-height: 100%;
        overflow-y: auto;
    }

    .promo-form-group {
        margin-bottom: 16px;
    }

    .promo-form-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        margin-bottom: 6px;
    }

    .promo-input-ctrl {
        width: 100%;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.90rem;
        font-weight: 600;
        outline: none;
        box-sizing: border-box;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .promo-input-ctrl:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
    }

    .promo-btn-submit {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 850;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        transition: all 0.2s;
    }

    .promo-btn-submit:hover {
        background: #1e293b;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.22);
    }

    /* Edit Modal Card */
    .edit-modal-box {
        background: #ffffff;
        border-radius: 20px;
        border: 1.5px solid #e2e8f0;
        max-width: 500px;
        width: 90%;
        padding: 26px;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
        position: relative;
    }

    @media (max-width: 900px) {
        .promo-main-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')

    <!-- Header Box -->
    <div class="promo-header-box" style="margin-bottom:18px;">
        <div class="promo-title-group">
            <h2 style="font-size:1.35rem; margin:0;">Promotions & Discount Codes</h2>
        </div>
    </div>

    <div class="promo-main-grid">
        <!-- 1. All Promotions Table Card -->
        <div class="promo-studio-card" style="border-width:1px; border-radius:12px;">
            <div class="promo-card-header" style="border-bottom-width:1px; padding:14px 18px;">
                <h3 style="font-size:0.95rem;">
                    <span>Discount Codes</span>
                    <span class="promo-badge-counter">{{ $promotions->count() }}</span>
                </h3>
            </div>

            <div class="admin-table-scroll" style="overflow-x:auto;">
                <table class="promo-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Min Spend</th>
                            <th>Uses</th>
                            <th>Status</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($promotions as $promo)
                            <tr>
                                <td>
                                    <div class="promo-code-chip">
                                        <span>{{ $promo->code }}</span>
                                    </div>
                                    <div style="font-size:0.74rem; color:#64748b; margin-top:2px;">
                                        {{ $promo->description ?: 'Checkout discount' }}
                                        @if ($promo->expires_at)
                                            • <span style="color:{{ $promo->expires_at->isPast() ? '#dc2626' : '#64748b' }};">Exp: {{ $promo->expires_at->format('M d, Y') }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="promo-discount-badge">{{ $promo->discount_percent }}% OFF</span>
                                </td>
                                <td>
                                    <span style="font-weight:650; color:#0f172a;">${{ number_format($promo->min_spend, 2) }}</span>
                                </td>
                                <td>
                                    <span style="font-size:0.82rem; color:#64748b;">{{ $promo->uses_count }}</span>
                                </td>
                                <td>
                                    @if ($promo->status == 'Active')
                                        <span class="promo-status-active">Active</span>
                                    @elseif ($promo->status == 'Disabled')
                                        <span class="promo-status-disabled">Disabled</span>
                                    @else
                                        <span class="promo-status-expired">{{ $promo->status }}</span>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <div class="promo-actions-group">
                                        <button type="button" class="btn-promo-action" onclick='openEditPromo(@json($promo))' title="Edit">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.promotions.toggle', $promo->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @if ($promo->status === 'Active')
                                                <button type="submit" class="btn-promo-action btn-promo-pause" title="Pause">
                                                    Pause
                                                </button>
                                            @else
                                                <button type="submit" class="btn-promo-action btn-promo-enable" title="Enable">
                                                    Enable
                                                </button>
                                            @endif
                                        </form>

                                        <form action="{{ route('admin.promotions.destroy', $promo->id) }}" method="POST"
                                              data-confirm="Are you sure you want to permanently delete this discount code? Customers holding this code will no longer be able to use it."
                                              data-confirm-title="Delete Promotion?"
                                              data-confirm-item="{{ $promo->code }} ({{ $promo->discount_percent }}% OFF)"
                                              data-confirm-badge="MARKETING PROMOTION"
                                              data-confirm-btn="Delete Promo"
                                              data-confirm-type="danger"
                                              data-confirm-icon="trash"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-promo-action btn-promo-delete" title="Delete">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:36px; color:#64748b;">
                                    No promotions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. Create Promotion Form Card -->
        <div class="promo-studio-card promo-form-panel" style="border-width:1px; border-radius:12px;">
            <div style="margin-bottom:16px; padding-bottom:12px; border-bottom:1px solid #f1f5f9;">
                <h3 style="font-size:1rem; font-weight:750; color:#0f172a; margin:0;">New Promo Code</h3>
            </div>

            <form action="{{ route('admin.promotions.store') }}" method="POST">
                @csrf

                <div class="promo-form-group">
                    <label class="promo-form-label">Coupon Code *</label>
                    <input type="text" name="code" required class="promo-input-ctrl" style="text-transform:uppercase; font-family:'JetBrains Mono', monospace; font-weight:700;" placeholder="e.g. SUMMER25">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;" class="promo-form-group">
                    <div>
                        <label class="promo-form-label">Discount % *</label>
                        <input type="number" name="discount_percent" min="1" max="100" required class="promo-input-ctrl" placeholder="20">
                    </div>

                    <div>
                        <label class="promo-form-label">Min Spend ($)</label>
                        <input type="number" step="0.01" name="min_spend" class="promo-input-ctrl" placeholder="0.00">
                    </div>
                </div>

                <div class="promo-form-group">
                    <label class="promo-form-label">Description</label>
                    <input type="text" name="description" class="promo-input-ctrl" placeholder="e.g. Weekend flash sale">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;" class="promo-form-group">
                    <div>
                        <label class="promo-form-label">Status</label>
                        <select name="status" class="promo-input-ctrl">
                            <option value="Active">Active</option>
                            <option value="Disabled">Disabled</option>
                        </select>
                    </div>

                    <div>
                        <label class="promo-form-label">Expiry Date</label>
                        <input type="date" name="expires_at" class="promo-input-ctrl">
                    </div>
                </div>

                <button type="submit" class="promo-btn-submit">
                    <span>Create Code</span>
                </button>
            </form>
        </div>
    </div>

    <!-- 3. Edit Promotion Modal -->
    <div id="editPromoModal" class="cool-modal-backdrop" aria-hidden="true">
        <div class="edit-modal-box">
            <button type="button" class="cool-modal-close" onclick="closeEditPromoModal()">✕</button>

            <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
                <span style="font-size:1.4rem;">✏️</span>
                <h3 style="font-size:1.2rem; font-weight:850; color:#0f172a; margin:0;">Edit Promotion Code</h3>
            </div>

            <form id="editPromoForm" method="POST">
                @csrf
                @method('PUT')

                <div class="promo-form-group">
                    <label class="promo-form-label">Coupon Code *</label>
                    <input type="text" id="edit_code" name="code" required class="promo-input-ctrl" style="text-transform:uppercase; font-family:'JetBrains Mono', monospace; font-weight:800;">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;" class="promo-form-group">
                    <div>
                        <label class="promo-form-label">Discount % *</label>
                        <input type="number" id="edit_discount_percent" name="discount_percent" min="1" max="100" required class="promo-input-ctrl">
                    </div>

                    <div>
                        <label class="promo-form-label">Min Spend ($)</label>
                        <input type="number" step="0.01" id="edit_min_spend" name="min_spend" class="promo-input-ctrl">
                    </div>
                </div>

                <div class="promo-form-group">
                    <label class="promo-form-label">Description</label>
                    <input type="text" id="edit_description" name="description" class="promo-input-ctrl">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;" class="promo-form-group">
                    <div>
                        <label class="promo-form-label">Status</label>
                        <select id="edit_status" name="status" class="promo-input-ctrl">
                            <option value="Active">Active (បើកដំណើរការ)</option>
                            <option value="Disabled">Disabled (បិទ/ផ្អាក)</option>
                            <option value="Expired">Expired (ផុតកំណត់)</option>
                        </select>
                    </div>

                    <div>
                        <label class="promo-form-label">Expiry Date</label>
                        <input type="date" id="edit_expires_at" name="expires_at" class="promo-input-ctrl">
                    </div>
                </div>

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:24px;">
                    <button type="button" class="btn-promo-action" style="padding:10px 18px;" onclick="closeEditPromoModal()">Cancel</button>
                    <button type="submit" class="promo-btn-submit" style="width:auto; padding:10px 22px;">Save Changes →</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('scripts')
<script>
    function openEditPromo(promo) {
        const modal = document.getElementById('editPromoModal');
        const form = document.getElementById('editPromoForm');
        form.action = '/admin/promotions/' + promo.id;

        document.getElementById('edit_code').value = promo.code;
        document.getElementById('edit_discount_percent').value = promo.discount_percent;
        document.getElementById('edit_min_spend').value = promo.min_spend;
        document.getElementById('edit_description').value = promo.description || '';
        document.getElementById('edit_status').value = promo.status;
        document.getElementById('edit_expires_at').value = promo.expires_at ? promo.expires_at.substring(0, 10) : '';

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeEditPromoModal() {
        const modal = document.getElementById('editPromoModal');
        if (modal) {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditPromoModal();
        }
    });

    const editModal = document.getElementById('editPromoModal');
    if (editModal) {
        editModal.addEventListener('click', function(e) {
            if (e.target === editModal) closeEditPromoModal();
        });
    }
</script>
@endsection
