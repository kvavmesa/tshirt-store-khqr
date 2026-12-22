@extends('layouts.admin')

@section('title', 'Payment Management')
@section('page-title', 'Payment Management')
@section('fixed-page', '1')

@section('content')
    <!-- Top Action Bar -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:14px;">
        <h2 style="font-size:1.35rem; font-weight:800; color:#0f172a; letter-spacing:-0.4px; margin:0;">Payments & Transactions</h2>
        <a href="{{ route('admin.settings.index', ['group' => 'payment']) }}" class="btn-primary" style="padding:8px 16px; font-size:0.84rem;">
            Payment Settings
        </a>
    </div>

    <!-- Payment Overview KPI Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:16px; margin-bottom:20px;">
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Total Records</div>
            <div style="font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.1;">{{ number_format($counts['All'] ?? 0) }}</div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Successful</div>
            <div style="font-size:1.75rem; font-weight:800; color:#166534; line-height:1.1;">{{ number_format($counts['Successful'] ?? 0) }}</div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Pending</div>
            <div style="font-size:1.75rem; font-weight:800; color:#854d0e; line-height:1.1;">{{ number_format($counts['Pending'] ?? 0) }}</div>
        </div>

        @php
            $issuesCount = ($counts['Refunded'] ?? 0) + ($counts['Failed'] ?? 0);
        @endphp
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Refunded / Failed</div>
            <div style="font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.1;">{{ number_format($issuesCount) }}</div>
        </div>
    </div>

    <!-- Status Filter Tabs -->
    <div style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap; align-items:center;">
        @foreach ($counts as $stName => $stCount)
            @php
                $isActive = (request('status') == $stName) || (!request('status') && $stName == 'All');
            @endphp
            <a href="{{ route('admin.payments.index', ['status' => ($stName == 'All' ? null : $stName)]) }}" 
               class="btn-outline" 
               style="{{ $isActive ? 'background:#0f172a; border-color:#0f172a; color:#ffffff; font-weight:650;' : 'background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-weight:550;' }} border-radius:9999px; padding:6px 14px; font-size:0.82rem;">
                {{ $stName }}
                <span style="background:{{ $isActive ? 'rgba(255,255,255,0.2)' : '#f1f5f9' }}; color:{{ $isActive ? '#ffffff' : '#475569' }}; padding:1px 7px; border-radius:9999px; font-size:0.74rem; margin-left:4px; font-weight:700;">
                    {{ $stCount }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Payments Data Table -->
    <div class="admin-table-scroll" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Transaction ID</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Order</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Amount</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Method</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Date</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr style="border-bottom:1px solid #f1f5f9; transition:background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                        <!-- Transaction ID -->
                        <td style="padding:14px 18px;">
                            <span style="font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-weight:650; color:#0f172a; font-size:0.84rem;">
                                {{ $payment->transaction_id }}
                            </span>
                            @if ($payment->refund_reason)
                                <div style="font-size:0.74rem; color:#dc2626; margin-top:3px;">
                                    {{ $payment->refund_reason }}
                                </div>
                            @endif
                        </td>

                        <!-- Associated Order -->
                        <td style="padding:14px 18px;">
                            @if ($payment->order)
                                <a href="{{ route('admin.orders.show', $payment->order->id) }}" style="display:inline-flex; align-items:center; background:#f1f5f9; border:1px solid #e2e8f0; color:#0f172a; font-weight:650; font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-size:0.82rem; padding:3px 9px; border-radius:6px; text-decoration:none;">
                                    {{ $payment->order->order_number }}
                                </a>
                            @else
                                <span style="font-size:0.82rem; color:#64748b;">Direct Checkout</span>
                            @endif
                        </td>

                        <!-- Amount -->
                        <td style="padding:14px 18px;">
                            <span style="font-weight:750; color:#0f172a; font-size:0.95rem;">
                                ${{ number_format($payment->amount, 2) }}
                            </span>
                        </td>

                        <!-- Payment Method -->
                        <td style="padding:14px 18px;">
                            <div>
                                <span style="font-weight:550; color:#334155; font-size:0.86rem;">
                                    @if ($payment->payment_method === 'QR Code' || str_contains(strtolower($payment->payment_method), 'qr'))
                                        KHQR Scan
                                    @elseif (str_contains(strtolower($payment->payment_method), 'card'))
                                        Credit Card
                                    @elseif (str_contains(strtolower($payment->payment_method), 'cash') || str_contains(strtolower($payment->payment_method), 'cod'))
                                        Cash on Delivery
                                    @else
                                        {{ $payment->payment_method }}
                                    @endif
                                </span>
                                @if ($payment->payment_slip)
                                    <div style="margin-top:4px;">
                                        <a href="{{ asset($payment->payment_slip) }}" target="_blank" style="font-size:0.74rem; font-weight:600; color:#0f172a; text-decoration:underline;">
                                            View Slip
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </td>

                        <!-- Status Badge -->
                        <td style="padding:14px 18px;">
                            @php
                                $st = strtolower($payment->status);
                            @endphp
                            @if ($st === 'successful')
                                <span style="display:inline-flex; align-items:center; background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Successful
                                </span>
                            @elseif ($st === 'pending')
                                <span style="display:inline-flex; align-items:center; background:#fefce8; color:#854d0e; border:1px solid #fef08a; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Pending
                                </span>
                            @elseif ($st === 'failed')
                                <span style="display:inline-flex; align-items:center; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Failed
                                </span>
                            @elseif ($st === 'refunded')
                                <span style="display:inline-flex; align-items:center; background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Refunded
                                </span>
                            @else
                                <span style="display:inline-flex; align-items:center; background:#f1f5f9; color:#334155; border:1px solid #e2e8f0; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            @endif
                        </td>

                        <!-- Timestamp -->
                        <td style="padding:14px 18px;">
                            <div style="font-size:0.83rem; color:#334155; font-weight:600;">
                                {{ $payment->created_at->format('M d, Y') }}
                            </div>
                            <div style="font-size:0.73rem; color:#94a3b8; font-family:monospace;">
                                {{ $payment->created_at->format('H:i:s') }}
                            </div>
                        </td>

                        <!-- Action -->
                        <td style="padding:14px 18px; text-align:right;">
                            @if ($payment->status === 'Pending')
                                <form action="{{ route('admin.payments.confirm', $payment->id) }}" method="POST" style="display:inline-block; margin:0;">
                                    @csrf
                                    <button type="submit" style="background:#ffffff; color:#166534; border:1px solid #bbf7d0; padding:5px 12px; font-size:0.76rem; font-weight:600; border-radius:7px; cursor:pointer;">
                                        Confirm Paid
                                    </button>
                                </form>
                            @elseif ($payment->status === 'Successful')
                                <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST" style="display:inline; margin:0;"
                                      data-confirm="Process full customer refund of ${{ number_format($payment->amount, 2) }}? This will mark the ledger as Refunded and trigger notification."
                                      data-confirm-title="Issue Customer Refund?"
                                      data-confirm-item="${{ number_format($payment->amount, 2) }} (Txn: {{ $payment->transaction_id }})"
                                      data-confirm-badge="FINANCIAL REVERSAL"
                                      data-confirm-btn="Issue Refund Now"
                                      data-confirm-type="warning"
                                      data-confirm-icon="💸">
                                    @csrf
                                    <button type="submit" style="background:#ffffff; color:#64748b; border:1px solid #e2e8f0; padding:5px 12px; font-size:0.76rem; font-weight:600; border-radius:7px; cursor:pointer;" onmouseover="this.style.background='#fef2f2'; this.style.color='#dc2626'; this.style.borderColor='#fecaca';" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'; this.style.borderColor='#e2e8f0';">
                                        Refund
                                    </button>
                                </form>
                            @else
                                <span style="font-size:0.76rem; color:#94a3b8; font-weight:500;">Settled</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:40px 20px; color:#64748b;">
                            <div style="font-size:0.95rem; font-weight:700; color:#1e293b;">No payment records found</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top:12px;">
        {{ $payments->links() }}
    </div>
@endsection
