@extends('layouts.admin')

@section('title', 'Analytics & Reports')
@section('page-title', 'Store Performance Reports')

@section('styles')
<style>
    /* ==========================================================================
       SCREEN VIEW STYLING (Modern High-Contrast Dark Analytics)
       ========================================================================== */

    .reports-action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .report-btn-group {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-print-primary {
        background: #0f172a;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.84rem;
        padding: 8px 16px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #0f172a;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .btn-print-primary:hover {
        background: #1e293b;
        color: #ffffff;
    }

    .btn-action-outline {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-weight: 600;
        font-size: 0.84rem;
        padding: 8px 14px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .btn-action-outline:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    /* Screen Metrics Cards */
    .screen-metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 20px;
        margin-bottom: 32px;
    }

    .screen-metric-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
        transition: all 0.25s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .screen-metric-card:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
    }

    .metric-icon-bubble {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
    }

    .metric-top-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #475569;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .metric-main-value {
        font-size: 2.1rem;
        font-weight: 850;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    .metric-sub-detail {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 600;
    }

    /* Screen Tables Layout */
    .screen-reports-two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
        margin-bottom: 30px;
    }

    @media (max-width: 960px) {
        .screen-reports-two-col {
            grid-template-columns: 1fr;
        }
    }

    .table-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04), 0 6px 18px rgba(0, 0, 0, 0.02);
    }

    .table-card-header {
        padding: 18px 22px;
        border-bottom: 1.5px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
    }

    .table-card-header h3 {
        font-size: 1.1rem;
        font-weight: 850;
        color: #0f172a;
        margin: 0;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .custom-table th {
        background: #f8fafc;
        padding: 14px 22px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #334155;
        font-weight: 800;
        border-bottom: 1.5px solid #e2e8f0;
    }

    .custom-table td {
        padding: 16px 22px;
        font-size: 0.92rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
    }

    .custom-table tr:last-child td {
        border-bottom: none;
    }

    .custom-table tr:hover td {
        background: #f8fafc;
    }

    .badge-status {
        padding: 4px 10px;
        border-radius: var(--radius-full);
        font-size: 0.75rem;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        display: inline-block;
    }

    .badge-blue {
        background: #e0e7ff;
        color: #4338ca;
        border: 1.5px solid #c7d2fe;
    }

    .badge-green {
        background: #dcfce7;
        color: #15803d;
        border: 1.5px solid #bbf7d0;
    }

    .badge-amber {
        background: #fef3c7;
        color: #b45309;
        border: 1.5px solid #fde68a;
    }

    .badge-red {
        background: #fee2e2;
        color: #b91c1c;
        border: 1.5px solid #fecaca;
    }

    /* ==========================================================================
       PRINT PREVIEW MODAL (ON SCREEN)
       ========================================================================== */
    .print-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(3, 7, 18, 0.88);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.25s ease;
        padding: 24px;
    }

    .print-modal-backdrop.is-open {
        opacity: 1;
        visibility: visible;
    }

    .print-modal-box {
        background: #ffffff;
        color: #0f172a;
        width: 100%;
        max-width: 900px;
        max-height: 90vh;
        border-radius: 18px;
        overflow-y: auto;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
        display: flex;
        flex-direction: column;
    }

    .print-modal-toolbar {
        background: #0f172a;
        color: #ffffff;
        padding: 16px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    /* ==========================================================================
       OFFICIAL PRINT REPORT DOCUMENT ARCHITECTURE
       ========================================================================== */

    /* Hide printable report on screen by default */
    .print-report-sheet {
        display: none;
    }

    /* Print Preview inside modal */
    .print-modal-box .print-report-sheet {
        display: block;
        padding: 40px;
    }

    /* Specific Print Rules */
    @media print {
        /* Hide all admin chrome, navigations, sidebars, headers, and screen elements */
        .admin-sidebar,
        .admin-header,
        .screen-dashboard,
        .print-modal-backdrop,
        .flash-box,
        header,
        aside,
        nav,
        button,
        .no-print {
            display: none !important;
            visibility: hidden !important;
        }

        body {
            background: #ffffff !important;
            color: #0f172a !important;
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important;
            font-size: 10pt !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .admin-layout,
        .admin-main,
        .admin-content {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: #ffffff !important;
        }

        @page {
            size: A4 portrait;
            margin: 12mm 14mm 14mm 14mm;
        }

        /* Show the official report sheet cleanly */
        .print-report-sheet {
            display: block !important;
            width: 100% !important;
            background: #ffffff !important;
            color: #0f172a !important;
            padding: 0 !important;
        }

        /* Prevent awkward breaks */
        .print-card-break-avoid,
        .print-table-wrap,
        .print-header-block,
        .print-sign-block {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
    }

    /* Document Sheet Elements */
    .sheet-letterhead {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding-bottom: 16px;
        border-bottom: 1.5px solid #0f172a;
        margin-bottom: 18px;
    }

    .sheet-brand-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sheet-logo-badge {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #0f172a;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sheet-brand-title h1 {
        font-size: 1.25rem;
        font-weight: 800;
        letter-spacing: -0.3px;
        color: #0f172a;
        margin: 0;
        line-height: 1.2;
    }

    .sheet-brand-title p {
        font-size: 0.78rem;
        color: #64748b;
        margin: 2px 0 0;
        font-weight: 500;
    }

    .sheet-meta-right {
        text-align: right;
        font-size: 0.76rem;
        color: #475569;
        line-height: 1.55;
    }

    /* Print Metrics Row */
    .sheet-metrics-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .sheet-metric-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 14px;
    }

    .sheet-metric-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 4px;
    }

    .sheet-metric-val {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }

    /* Print Tables */
    .sheet-section-title {
        font-size: 0.88rem;
        font-weight: 750;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 4px;
    }

    .sheet-section-title span:last-child {
        font-size: 0.72rem;
        font-weight: 600;
        color: #64748b;
    }

    .sheet-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        font-size: 0.8rem;
    }

    .sheet-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 8px 10px;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #cbd5e1;
        text-align: left;
    }

    .sheet-table td {
        padding: 7px 10px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .sheet-table tr:last-child td {
        border-bottom: 1px solid #e2e8f0;
    }

    .sheet-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 9999px;
        font-size: 0.68rem;
        font-weight: 650;
    }

    .sheet-badge-green {
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .sheet-badge-blue {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
    }

    .sheet-badge-amber {
        background: #fefce8;
        color: #854d0e;
        border: 1px solid #fef08a;
    }

    .sheet-badge-red {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Print Two-Column Tables Grid */
    .sheet-tables-row {
        display: grid;
        grid-template-columns: 1.25fr 0.75fr;
        gap: 18px;
        margin-bottom: 16px;
    }

    .sheet-footer-legal {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.7rem;
        color: #94a3b8;
        border-top: 1px solid #e2e8f0;
        padding-top: 10px;
        margin-top: 8px;
    }
</style>
@endsection

@section('content')

<!-- ==========================================================================
     1. SCREEN-ONLY ANALYTICS DASHBOARD
     ========================================================================== -->
<div class="screen-dashboard">
    <div class="reports-action-bar" style="margin-bottom:20px;">
        <h2 style="font-size:1.35rem; font-weight:800; color:#0f172a; letter-spacing:-0.4px; margin:0;">Performance & Financial Reports</h2>

        <div class="report-btn-group">
            <button type="button" class="btn-action-outline" onclick="openPrintPreview();">
                <span>Preview Sheet</span>
            </button>

            <button type="button" class="btn-action-outline" onclick="exportReportToCSV();" title="Download CSV">
                <span>Export CSV</span>
            </button>

            <button type="button" class="btn-print-primary" onclick="window.print();">
                <span>Export PDF</span>
            </button>
        </div>
    </div>

    <!-- Summary Metrics -->
    <div class="screen-metrics-grid" style="gap:16px; margin-bottom:24px;">
        <div class="screen-metric-card" style="border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px; box-shadow:none;">
            <div class="metric-top-label" style="color:#64748b; font-size:0.74rem;">Gross Revenue</div>
            <div class="metric-main-value" style="color:#0f172a; font-size:1.75rem; margin-bottom:0;">${{ number_format($totalRevenue, 2) }}</div>
        </div>

        <div class="screen-metric-card" style="border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px; box-shadow:none;">
            <div class="metric-top-label" style="color:#64748b; font-size:0.74rem;">Average Order Value</div>
            <div class="metric-main-value" style="color:#0f172a; font-size:1.75rem; margin-bottom:0;">${{ number_format($averageOrderValue, 2) }}</div>
        </div>

        <div class="screen-metric-card" style="border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px; box-shadow:none;">
            <div class="metric-top-label" style="color:#64748b; font-size:0.74rem;">Units Sold</div>
            <div class="metric-main-value" style="color:#0f172a; font-size:1.75rem; margin-bottom:0;">{{ number_format($totalUnitsSold ?? 0) }}</div>
        </div>

        <div class="screen-metric-card" style="border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px; box-shadow:none;">
            <div class="metric-top-label" style="color:#64748b; font-size:0.74rem;">Customers</div>
            <div class="metric-main-value" style="color:#0f172a; font-size:1.75rem; margin-bottom:0;">{{ number_format($totalCustomers) }}</div>
        </div>
    </div>

    <!-- Two-Column Reports Layout -->
    <div class="screen-reports-two-col">
        <!-- 1. Top Selling Products -->
        <div class="table-card" style="border:1px solid #e2e8f0; border-radius:12px; box-shadow:none;">
            <div class="table-card-header" style="padding:14px 20px; border-bottom:1px solid #e2e8f0;">
                <h3 style="font-size:0.95rem;">Top Selling Products</h3>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Units</th>
                        <th style="text-align:right;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topProducts as $tp)
                        <tr>
                            <td style="font-weight:650; color:#0f172a;">{{ $tp->product_name }}</td>
                            <td style="color:#475569;">{{ $tp->total_qty }} pcs</td>
                            <td style="text-align:right; font-weight:750; color:#0f172a;">${{ number_format($tp->total_revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding:24px; color:#64748b;">No product sales recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 2. Order Pipeline By Status -->
        <div class="table-card" style="border:1px solid #e2e8f0; border-radius:12px; box-shadow:none;">
            <div class="table-card-header" style="padding:14px 20px; border-bottom:1px solid #e2e8f0;">
                <h3 style="font-size:0.95rem;">Order Pipeline ({{ $totalOrders }})</h3>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Orders</th>
                        <th style="text-align:right;">Value</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordersByStatus as $obs)
                        <tr>
                            <td>
                                @php
                                    $st = strtolower($obs->status);
                                    $badgeClass = 'badge-blue';
                                    if(in_array($st, ['delivered', 'completed', 'paid'])) $badgeClass = 'badge-green';
                                    elseif(in_array($st, ['processing', 'pending'])) $badgeClass = 'badge-amber';
                                    elseif(in_array($st, ['cancelled', 'failed', 'refunded'])) $badgeClass = 'badge-red';
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">{{ ucfirst($obs->status) }}</span>
                            </td>
                            <td style="color:#475569;">{{ $obs->count }}</td>
                            <td style="text-align:right; font-weight:750; color:#0f172a;">${{ number_format($obs->revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; padding:24px; color:#64748b;">No orders in pipeline.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. Top VIP Customers -->
    <div class="table-card" style="border:1px solid #e2e8f0; border-radius:12px; box-shadow:none;">
        <div class="table-card-header" style="padding:14px 20px; border-bottom:1px solid #e2e8f0;">
            <h3 style="font-size:0.95rem;">Top Customers</h3>
        </div>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Orders</th>
                    <th style="text-align:right;">Total Spend</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topCustomers as $tc)
                    <tr>
                        <td style="font-weight:650; color:#0f172a;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:30px; height:30px; border-radius:50%; background:#f1f5f9; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; color:#334155; font-size:0.75rem; font-weight:700;">
                                    {{ strtoupper(substr($tc->customer_name, 0, 1)) }}
                                </div>
                                <span>{{ $tc->customer_name }}</span>
                            </div>
                        </td>
                        <td style="font-family:ui-monospace,SFMono-Regular,Consolas,monospace; color:#475569; font-size:0.84rem;">{{ $tc->customer_email }}</td>
                        <td style="color:#475569;">{{ $tc->order_count }}</td>
                        <td style="text-align:right; font-weight:750; color:#0f172a;">${{ number_format($tc->spend, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:24px; color:#64748b;">No customer purchase history yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<!-- ==========================================================================
     2. CLEAN EXECUTIVE PRINT REPORT SHEET (RENDERED FOR PRINT & MODAL)
     ========================================================================== -->
<div class="print-report-sheet" id="officialReportSheet">
    <!-- Letterhead -->
    <div class="sheet-letterhead print-header-block">
        <div class="sheet-brand-left">
            <div class="sheet-logo-badge">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                </svg>
            </div>
            <div class="sheet-brand-title">
                <h1>T-Shirt Online</h1>
                <p>Sales &amp; Performance Report</p>
            </div>
        </div>

        <div class="sheet-meta-right">
            <div><strong>Report ID:</strong> TC-REP-{{ date('Ymd') }}-{{ strtoupper(substr(md5($totalRevenue . $totalOrders), 0, 6)) }}</div>
            <div><strong>Generated:</strong> {{ now()->format('M d, Y • h:i A') }}</div>
            <div><strong>Prepared by:</strong> {{ Auth::user()->name ?? 'Admin' }}</div>
        </div>
    </div>

    <!-- Executive Metrics Strip -->
    <div class="sheet-metrics-row print-card-break-avoid">
        <div class="sheet-metric-box">
            <div class="sheet-metric-label">Gross Revenue</div>
            <div class="sheet-metric-val">${{ number_format($totalRevenue, 2) }}</div>
        </div>

        <div class="sheet-metric-box">
            <div class="sheet-metric-label">Avg. Order Value</div>
            <div class="sheet-metric-val">${{ number_format($averageOrderValue, 2) }}</div>
        </div>

        <div class="sheet-metric-box">
            <div class="sheet-metric-label">Units Sold</div>
            <div class="sheet-metric-val">{{ number_format($totalUnitsSold ?? 0) }} pcs</div>
        </div>

        <div class="sheet-metric-box">
            <div class="sheet-metric-label">Customers</div>
            <div class="sheet-metric-val">{{ number_format($totalCustomers) }}</div>
        </div>
    </div>

    <!-- Two-Column Data Section: Products & Status -->
    <div class="sheet-tables-row print-card-break-avoid">
        <!-- Top Products Table -->
        <div>
            <div class="sheet-section-title">
                <span>Top Selling Products</span>
                <span>By Revenue</span>
            </div>
            <table class="sheet-table">
                <thead>
                    <tr>
                        <th style="width:28px;">#</th>
                        <th>Product</th>
                        <th style="text-align:center; white-space:nowrap;">Units</th>
                        <th style="text-align:right; white-space:nowrap;">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topProducts as $index => $tp)
                        <tr>
                            <td style="color:#64748b; font-weight:600;">{{ $index + 1 }}</td>
                            <td style="font-weight:650; color:#0f172a;">{{ $tp->product_name }}</td>
                            <td style="text-align:center; white-space:nowrap;">{{ $tp->total_qty }} pcs</td>
                            <td style="text-align:right; font-weight:700; color:#0f172a; white-space:nowrap;">${{ number_format($tp->total_revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:#64748b;">No product sales records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Order Fulfillment Status Table -->
        <div>
            <div class="sheet-section-title">
                <span>Order Pipeline</span>
                <span>{{ $totalOrders }} Orders</span>
            </div>
            <table class="sheet-table">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th style="text-align:center;">Orders</th>
                        <th style="text-align:right;">Value</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordersByStatus as $obs)
                        @php
                            $st = strtolower($obs->status);
                            $badgeStyle = 'sheet-badge-blue';
                            if(in_array($st, ['delivered', 'completed', 'paid'])) $badgeStyle = 'sheet-badge-green';
                            elseif(in_array($st, ['processing', 'pending'])) $badgeStyle = 'sheet-badge-amber';
                            elseif(in_array($st, ['cancelled', 'failed', 'refunded'])) $badgeStyle = 'sheet-badge-red';
                        @endphp
                        <tr>
                            <td>
                                <span class="sheet-badge {{ $badgeStyle }}">{{ ucfirst($obs->status) }}</span>
                            </td>
                            <td style="text-align:center; font-weight:600;">{{ $obs->count }}</td>
                            <td style="text-align:right; font-weight:700; color:#0f172a; white-space:nowrap;">${{ number_format($obs->revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align:center; color:#64748b;">No pipeline records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- VIP Customers Table -->
    <div class="print-table-wrap print-card-break-avoid">
        <div class="sheet-section-title">
            <span>Top Customers</span>
            <span>By Total Spend</span>
        </div>
        <table class="sheet-table">
            <thead>
                <tr>
                    <th style="width:28px;">#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th style="text-align:center; white-space:nowrap;">Orders</th>
                    <th style="text-align:right; white-space:nowrap;">Total Spend</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($topCustomers as $index => $tc)
                    <tr>
                        <td style="color:#64748b; font-weight:600;">{{ $index + 1 }}</td>
                        <td style="font-weight:650; color:#0f172a;">{{ $tc->customer_name }}</td>
                        <td style="color:#475569;">{{ $tc->customer_email }}</td>
                        <td style="text-align:center; font-weight:600;">{{ $tc->order_count }}</td>
                        <td style="text-align:right; font-weight:700; color:#0f172a; white-space:nowrap;">${{ number_format($tc->spend, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#64748b;">No customer transactions recorded.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Document Footer -->
    <div class="sheet-footer-legal">
        <span>T-Shirt Online • Sales &amp; Performance Report</span>
        <span>Generated {{ now()->format('M d, Y') }}</span>
    </div>
</div>


<!-- ==========================================================================
     3. PRINT PREVIEW MODAL (ON-SCREEN INTERACTIVE PREVIEW)
     ========================================================================== -->
<div class="print-modal-backdrop" id="printPreviewModal" onclick="handleBackdropClick(event);">
    <div class="print-modal-box">
        <div class="print-modal-toolbar">
            <div>
                <h4 style="font-size:0.95rem; font-weight:700; margin:0; color:#ffffff;">PDF Report Preview</h4>
                <span style="font-size:0.75rem; color:#94a3b8;">A4 Portrait</span>
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <button type="button" class="btn-print-primary" onclick="window.print();" style="padding:7px 14px; font-size:0.82rem; background:#ffffff; color:#0f172a; border-color:#ffffff;">
                    <span>Print / Save PDF</span>
                </button>
                <button type="button" class="btn-action-outline" onclick="closePrintPreview();" style="padding:7px 12px; font-size:0.82rem; background:transparent; color:#e2e8f0; border-color:#475569;">
                    Close
                </button>
            </div>
        </div>

        <div id="modalPrintSheetContent">
            <!-- Sheet content is mirrored dynamically here when preview opens -->
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // 1. OPEN PRINT PREVIEW MODAL
    function openPrintPreview() {
        const sheet = document.getElementById('officialReportSheet');
        const modalTarget = document.getElementById('modalPrintSheetContent');
        if (sheet && modalTarget) {
            modalTarget.innerHTML = sheet.outerHTML;
            // Ensure mirrored sheet is visible in modal
            const childSheet = modalTarget.querySelector('.print-report-sheet');
            if (childSheet) childSheet.style.display = 'block';
        }
        const modal = document.getElementById('printPreviewModal');
        if (modal) modal.classList.add('is-open');
    }

    // 2. CLOSE PRINT PREVIEW MODAL
    function closePrintPreview() {
        const modal = document.getElementById('printPreviewModal');
        if (modal) modal.classList.remove('is-open');
    }

    function handleBackdropClick(e) {
        if (e.target.id === 'printPreviewModal') {
            closePrintPreview();
        }
    }

    // 3. EXPORT CLEAN CSV DATA (CLIENT-SIDE ONE-CLICK DOWNLOAD)
    function exportReportToCSV() {
        const rows = [
            ["T-SHIRT ONLINE APPAREL STUDIO — OFFICIAL PERFORMANCE & REVENUE AUDIT"],
            ["Audit Reference", "TC-REP-{{ date('Ymd') }}-{{ strtoupper(substr(md5($totalRevenue . $totalOrders), 0, 6)) }}"],
            ["Generated At", "{{ now()->format('Y-m-d H:i:s') }}"],
            ["Auditor", "{{ Auth::user()->name ?? 'Administrator' }}"],
            [""],
            ["EXECUTIVE FINANCIAL SUMMARY"],
            ["Gross Revenue ($)", "{{ number_format($totalRevenue, 2, '.', '') }}"],
            ["Average Order Value ($)", "{{ number_format($averageOrderValue, 2, '.', '') }}"],
            ["Total Units Sold (pcs)", "{{ $totalUnitsSold ?? 0 }}"],
            ["Total Orders", "{{ $totalOrders }}"],
            ["Total Customer Base", "{{ $totalCustomers }}"],
            [""],
            ["TOP PERFORMING PRODUCTS"],
            ["Rank", "Product Name", "Units Sold", "Gross Revenue ($)"],
            @foreach ($topProducts as $idx => $tp)
            ["{{ $idx + 1 }}", "{{ addslashes($tp->product_name) }}", "{{ $tp->total_qty }}", "{{ number_format($tp->total_revenue, 2, '.', '') }}"],
            @endforeach
            [""],
            ["ORDER PIPELINE BY STATUS"],
            ["Status Stage", "Order Volume", "Valuation ($)"],
            @foreach ($ordersByStatus as $obs)
            ["{{ strtoupper($obs->status) }}", "{{ $obs->count }}", "{{ number_format($obs->revenue, 2, '.', '') }}"],
            @endforeach
            [""],
            ["VIP CUSTOMERS BY LIFETIME SPEND"],
            ["Rank", "Customer Name", "Customer Email", "Completed Orders", "Lifetime Spend ($)"],
            @foreach ($topCustomers as $idx => $tc)
            ["{{ $idx + 1 }}", "{{ addslashes($tc->customer_name) }}", "{{ addslashes($tc->customer_email) }}", "{{ $tc->order_count }}", "{{ number_format($tc->spend, 2, '.', '') }}"],
            @endforeach
        ];

        let csvContent = "data:text/csv;charset=utf-8," 
            + rows.map(e => e.map(item => `"${(item || '').toString().replace(/"/g, '""')}"`).join(",")).join("\n");

        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "tshirt_online_audit_{{ date('Y-m-d') }}.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
@endsection
