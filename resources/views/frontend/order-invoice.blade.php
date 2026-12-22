<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->order_number }} — {{ $storeInfo['name'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        :root {
            --ink: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --surface-subtle: #f8fafc;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Kantumruy Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f1f5f9;
            color: var(--ink);
            min-height: 100vh;
            padding-bottom: 48px;
            -webkit-font-smoothing: antialiased;
        }

        /* ==========================================================================
           1. TOP SCREEN ACTION BAR (Hidden in Print & PDF)
           ========================================================================== */
        .no-print-toolbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 12px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .toolbar-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toolbar-title {
            font-weight: 700;
            font-size: 0.92rem;
            color: var(--ink);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbar-order-pill {
            font-family: 'JetBrains Mono', monospace;
            background: #f1f5f9;
            border: 1px solid var(--border);
            color: var(--text-body);
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            font-size: 0.84rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s ease;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-body);
        }

        .btn-action:hover {
            background: var(--surface-subtle);
            border-color: #cbd5e1;
            color: var(--ink);
        }

        .btn-print {
            background: var(--ink);
            color: #ffffff;
            border-color: var(--ink);
        }

        .btn-print:hover {
            background: #1e293b;
            border-color: #1e293b;
            color: #ffffff;
        }

        /* ==========================================================================
           2. INVOICE A4 SHEET CONTAINER
           ========================================================================== */
        .invoice-sheet-container {
            max-width: 820px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }

        .invoice-paper {
            background: #ffffff;
            border: 1px solid var(--border);
            box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
            border-radius: 10px;
            padding: 48px 52px;
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        /* ==========================================================================
           3. HEADER SECTION
           ========================================================================== */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            padding-bottom: 24px;
            border-bottom: 1.5px solid var(--ink);
        }

        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-badge {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--ink);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .business-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .business-sub {
            font-size: 0.78rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 2px;
        }

        .invoice-heading-right {
            text-align: right;
        }

        .invoice-word-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: 0.04em;
            line-height: 1;
            margin-bottom: 6px;
        }

        .invoice-meta-line {
            font-size: 0.82rem;
            color: var(--text-muted);
            font-weight: 500;
            line-height: 1.5;
        }

        .invoice-meta-line strong {
            color: var(--ink);
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
        }

        /* Addresses Row */
        .addresses-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
        }

        .addr-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .addr-name {
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 3px;
        }

        .addr-detail {
            font-size: 0.85rem;
            color: var(--text-body);
            line-height: 1.55;
        }

        /* ==========================================================================
           4. ITEMS TABLE
           ========================================================================== */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
        }

        .invoice-table thead tr {
            background: var(--surface-subtle);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid #cbd5e1;
        }

        .invoice-table thead th {
            padding: 11px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .th-desc { text-align: left; width: 52%; }
        .th-price { text-align: right; width: 16%; }
        .th-qty { text-align: center; width: 12%; }
        .th-total { text-align: right; width: 20%; }

        .invoice-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .invoice-table tbody tr:last-child {
            border-bottom: 1px solid var(--border);
        }

        .invoice-table tbody td {
            padding: 14px;
            vertical-align: middle;
        }

        .item-main-name {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--ink);
        }

        .item-sub-desc {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .td-price {
            text-align: right;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--text-body);
            white-space: nowrap;
        }

        .td-qty {
            text-align: center;
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--ink);
        }

        .td-total {
            text-align: right;
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--ink);
            white-space: nowrap;
        }

        /* ==========================================================================
           5. TOTALS & NOTES SECTION
           ========================================================================== */
        .calculation-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.9fr;
            gap: 32px;
            align-items: start;
        }

        .notes-heading {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .notes-body {
            font-size: 0.82rem;
            color: var(--text-body);
            line-height: 1.55;
        }

        .totals-column {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .subtotal-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.86rem;
            color: var(--text-body);
            padding: 3px 0;
        }

        .subtotal-value {
            font-weight: 650;
            color: var(--ink);
            white-space: nowrap;
        }

        .total-due-row {
            border-top: 1.5px solid var(--ink);
            margin-top: 6px;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-due-title {
            font-size: 0.92rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: 0.02em;
        }

        .total-due-amount {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--ink);
            white-space: nowrap;
        }

        /* ==========================================================================
           6. FOOTER
           ========================================================================== */
        .invoice-footer {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr 1.2fr;
            gap: 24px;
            font-size: 0.78rem;
            color: var(--text-body);
            line-height: 1.55;
        }

        .col-header {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .meta-line {
            margin-bottom: 2px;
        }

        .meta-line strong {
            color: var(--ink);
            font-weight: 650;
        }

        .terms-note-text {
            color: var(--text-muted);
            font-size: 0.76rem;
            line-height: 1.5;
        }

        @media (max-width: 680px) {
            .invoice-paper { padding: 28px 22px; }
            .invoice-header, .addresses-grid, .calculation-grid, .invoice-footer {
                grid-template-columns: 1fr;
                flex-direction: column;
            }
            .invoice-heading-right { text-align: left; }
        }

        /* ==========================================================================
           7. PRINT STYLES (Strict A4 Paper Optimization)
           ========================================================================== */
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                color: #000000 !important;
            }

            .no-print-toolbar {
                display: none !important;
            }

            .invoice-sheet-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .invoice-paper {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                padding: 16mm 16mm !important;
            }

            @page {
                size: A4 portrait;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- 1. Top Navigation Toolbar (Screen Only) -->
    <div class="no-print-toolbar">
        <div class="toolbar-info">
            <div class="toolbar-title">
                <span>Invoice</span>
                <span class="toolbar-order-pill">#{{ $order->order_number }}</span>
            </div>
        </div>
        @php
            $backFallbackUrl = (auth()->check() && auth()->user()->role === 'admin')
                ? route('admin.orders.show', $order->id)
                : (auth()->check() ? route('order.history') : route('order.confirmation', $order->order_number));
        @endphp
        <div class="toolbar-actions">
            <a href="{{ $backFallbackUrl }}" onclick="return handleInvoiceBack(event, '{{ $backFallbackUrl }}')" class="btn-action">
                <span>← Back</span>
            </a>
            <button type="button" id="btnDownloadPdf" onclick="downloadInvoicePDF()" class="btn-action">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Download PDF</span>
            </button>
            <button type="button" onclick="window.print()" class="btn-action btn-print">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                <span>Print Invoice</span>
            </button>
        </div>
    </div>

    @php
        $appliedTaxRate = (isset($taxRate) && floatval($taxRate) > 0) ? floatval($taxRate) : 0;
        $subtotal = floatval($order->subtotal);
        $taxAmount = $appliedTaxRate > 0 ? round($subtotal * ($appliedTaxRate / 100), 2) : 0;
        $isPaid = in_array($order->status, ['Delivered', 'Processing', 'Shipped']) || $order->payment_method === 'Credit Card' || !empty($order->paid_at);
    @endphp

    <!-- 2. Printable Paper Sheet -->
    <div class="invoice-sheet-container">
        <div class="invoice-paper" id="printableInvoice">

            <!-- Header -->
            <div class="invoice-header">
                <div class="brand-lockup">
                    <div class="brand-badge">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="business-title">{{ $storeInfo['name'] }}</div>
                        <div class="business-sub">{{ $storeInfo['email'] }}</div>
                    </div>
                </div>

                <div class="invoice-heading-right">
                    <div class="invoice-word-title">INVOICE</div>
                    <div class="invoice-meta-line">
                        <div>No: <strong>#{{ $order->order_number }}</strong></div>
                        <div>Date: {{ $order->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- From / To Addresses -->
            <div class="addresses-grid">
                <div>
                    <div class="addr-label">From</div>
                    <div class="addr-name">{{ $storeInfo['name'] }}</div>
                    <div class="addr-detail">
                        {{ $storeInfo['address'] }}<br>
                        {{ $storeInfo['phone'] }}
                    </div>
                </div>

                <div>
                    <div class="addr-label">Bill To</div>
                    <div class="addr-name">{{ $order->customer_name }}</div>
                    <div class="addr-detail">
                        {{ $order->shipping_address }}<br>
                        {{ $order->city }}{{ $order->postal_code ? ', ' . $order->postal_code : '' }}
                        @if ($order->customer_phone)
                            <br>{{ $order->customer_phone }}
                        @endif
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th class="th-desc">Item</th>
                        <th class="th-price">Price</th>
                        <th class="th-qty">Qty</th>
                        <th class="th-total">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="td-desc">
                                <div class="item-main-name">{{ $item->product_name }}</div>
                                @if ($item->size || $item->color)
                                    <div class="item-sub-desc">
                                        @if ($item->size) Size: {{ $item->size }} @endif
                                        @if ($item->size && $item->color) &bull; @endif
                                        @if ($item->color) Color: {{ $item->color }} @endif
                                    </div>
                                @endif
                            </td>
                            <td class="td-price">${{ number_format($item->price, 2) }}</td>
                            <td class="td-qty">{{ $item->quantity }}</td>
                            <td class="td-total">${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals & Notes -->
            <div class="calculation-grid">
                <div>
                    <div class="notes-heading">Notes</div>
                    <div class="notes-body">
                        {{ $order->notes ?: 'Thank you for shopping with ' . $storeInfo['name'] . '.' }}
                    </div>
                </div>

                <div class="totals-column">
                    <div class="subtotal-row">
                        <span>Subtotal</span>
                        <span class="subtotal-value">${{ number_format($order->subtotal, 2) }}</span>
                    </div>

                    @if ($appliedTaxRate > 0)
                        <div class="subtotal-row">
                            <span>Tax ({{ number_format($appliedTaxRate, 0) }}%)</span>
                            <span class="subtotal-value">${{ number_format($taxAmount, 2) }}</span>
                        </div>
                    @endif

                    @if ($order->discount > 0)
                        <div class="subtotal-row">
                            <span>Discount</span>
                            <span class="subtotal-value" style="color:#16a34a;">-${{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="subtotal-row">
                        <span>Shipping</span>
                        <span class="subtotal-value">{{ $order->shipping_fee > 0 ? '$' . number_format($order->shipping_fee, 2) : 'Free' }}</span>
                    </div>

                    <div class="total-due-row">
                        <span class="total-due-title">Total</span>
                        <span class="total-due-amount">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="invoice-footer">
                <div>
                    <div class="col-header">Contact</div>
                    <div class="meta-line">{{ $storeInfo['email'] }}</div>
                    <div class="meta-line">{{ $storeInfo['phone'] }}</div>
                </div>

                <div>
                    <div class="col-header">Payment</div>
                    <div class="meta-line">Method: <strong>{{ $order->payment_method }}</strong></div>
                    <div class="meta-line">Status: <strong>{{ $isPaid ? 'Paid' : 'Pending' }}</strong></div>
                </div>

                <div>
                    <div class="col-header">Terms</div>
                    <div class="terms-note-text">
                        Exchanges accepted within 14 days with original packaging and receipt.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function handleInvoiceBack(e, fallbackUrl) {
            if (window.history.length > 1 && document.referrer && document.referrer.startsWith(window.location.origin)) {
                e.preventDefault();
                window.history.back();
                return false;
            }
            if (window.opener) {
                e.preventDefault();
                window.close();
                setTimeout(function() {
                    window.location.href = fallbackUrl;
                }, 150);
                return false;
            }
            return true;
        }

        function downloadInvoicePDF() {
            const btn = document.getElementById('btnDownloadPdf');
            const origHtml = btn ? btn.innerHTML : '';
            if (btn) {
                btn.innerHTML = '<span>Generating...</span>';
                btn.disabled = true;
            }

            const element = document.getElementById('printableInvoice');
            if (!element) {
                window.print();
                return;
            }

            const opt = {
                margin:       [8, 8, 8, 8],
                filename:     'Invoice-{{ $order->order_number }}.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  {
                    scale: 2,
                    useCORS: true,
                    letterRendering: true,
                    logging: false,
                    windowWidth: 960
                },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' },
                pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
            };

            if (typeof html2pdf !== 'undefined') {
                html2pdf().set(opt).from(element).save().then(() => {
                    if (btn) {
                        btn.innerHTML = '<span>Downloaded</span>';
                        setTimeout(() => {
                            btn.innerHTML = origHtml;
                            btn.disabled = false;
                        }, 2000);
                    }
                }).catch(err => {
                    console.error('PDF Generation Error:', err);
                    window.print();
                    if (btn) {
                        btn.innerHTML = origHtml;
                        btn.disabled = false;
                    }
                });
            } else {
                window.print();
                if (btn) {
                    btn.innerHTML = origHtml;
                    btn.disabled = false;
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('download') === '1') {
                setTimeout(function() {
                    downloadInvoicePDF();
                }, 700);
            }
        });
    </script>
</body>
</html>
