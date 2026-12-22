@extends('layouts.admin')

@section('title', 'Order Management')
@section('page-title', 'Order Management & Fulfillment')
@section('fixed-page', '1')

@section('content')
    <!-- Top Action Bar -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:14px;">
        <h2 style="font-size:1.35rem; font-weight:800; color:#0f172a; letter-spacing:-0.4px; margin:0;">Store Orders</h2>
    </div>

    <!-- Status Tabs -->
    <div style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap; align-items:center;">
        @foreach ($statusCounts as $stName => $stCount)
            @php
                $isActive = (request('status') == $stName) || (!request('status') && $stName == 'All');
            @endphp
            <a href="{{ route('admin.orders.index', ['status' => ($stName == 'All' ? null : $stName)]) }}" 
               class="btn-outline" 
               style="{{ $isActive ? 'background:#0f172a; border-color:#0f172a; color:#ffffff; font-weight:650;' : 'background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-weight:550;' }} border-radius:9999px; padding:6px 14px; font-size:0.82rem;">
                {{ $stName }}
                <span style="background:{{ $isActive ? 'rgba(255,255,255,0.2)' : '#f1f5f9' }}; color:{{ $isActive ? '#ffffff' : '#475569' }}; padding:1px 7px; border-radius:9999px; font-size:0.74rem; margin-left:4px; font-weight:700;">
                    {{ $stCount }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- Orders Table -->
    <div class="admin-table-scroll" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Order #</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Customer</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Items</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Total</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Payment</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Date</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr style="border-bottom:1px solid #f1f5f9; transition:background 0.15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                        <!-- Order # & Tracking -->
                        <td style="padding:14px 18px;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" style="font-family:ui-monospace,SFMono-Regular,Consolas,monospace; font-weight:700; color:#0f172a; font-size:0.88rem; text-decoration:none; display:inline-block;">
                                {{ $order->order_number }}
                            </a>
                            @if ($order->tracking_code)
                                <div style="font-size:0.72rem; color:#64748b; font-family:monospace; margin-top:2px;">
                                    {{ $order->tracking_code }}
                                </div>
                            @endif
                        </td>

                        <!-- Customer Details -->
                        <td style="padding:14px 18px;">
                            <div style="font-weight:650; color:#0f172a; font-size:0.88rem;">{{ $order->customer_name }}</div>
                            <div style="font-size:0.76rem; color:#64748b; margin-top:1px;">{{ $order->customer_email }}</div>
                        </td>

                        <!-- Items Count -->
                        <td style="padding:14px 18px;">
                            <span style="font-size:0.82rem; font-weight:600; color:#475569;">
                                {{ $order->items->count() }} item(s)
                            </span>
                        </td>

                        <!-- Total Amount -->
                        <td style="padding:14px 18px;">
                            <span style="font-weight:750; color:#0f172a; font-size:0.95rem;">
                                ${{ number_format($order->total, 2) }}
                            </span>
                        </td>

                        <!-- Payment Method -->
                        <td style="padding:14px 18px;">
                            <span style="font-size:0.84rem; font-weight:550; color:#475569;">
                                {{ $order->payment_method }}
                            </span>
                        </td>

                        <!-- Status Badge -->
                        <td style="padding:14px 18px;">
                            @php
                                $st = strtolower($order->status);
                            @endphp
                            @if ($st === 'delivered')
                                <span style="display:inline-flex; align-items:center; background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Delivered
                                </span>
                            @elseif ($st === 'shipped')
                                <span style="display:inline-flex; align-items:center; background:#f1f5f9; color:#334155; border:1px solid #cbd5e1; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Shipped
                                </span>
                            @elseif ($st === 'processing')
                                <span style="display:inline-flex; align-items:center; background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Processing
                                </span>
                            @elseif ($st === 'pending')
                                <span style="display:inline-flex; align-items:center; background:#fefce8; color:#854d0e; border:1px solid #fef08a; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Pending
                                </span>
                            @elseif ($st === 'cancelled')
                                <span style="display:inline-flex; align-items:center; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    Cancelled
                                </span>
                            @else
                                <span style="display:inline-flex; align-items:center; background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.73rem;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            @endif
                        </td>

                        <!-- Date -->
                        <td style="padding:14px 18px;">
                            <div style="font-size:0.83rem; color:#334155; font-weight:600;">
                                {{ $order->created_at->format('M d, Y') }}
                            </div>
                            <div style="font-size:0.73rem; color:#94a3b8; font-family:monospace;">
                                {{ $order->created_at->format('H:i') }}
                            </div>
                        </td>

                        <!-- Action Buttons -->
                        <td style="padding:14px 18px; text-align:right;">
                            <div style="display:flex; justify-content:flex-end; align-items:center; gap:6px;">
                                <a href="{{ route('admin.orders.invoice', $order->id) }}?download=1" target="_blank" style="background:#ffffff; color:#334155; border:1px solid #e2e8f0; padding:5px 10px; font-size:0.76rem; font-weight:600; border-radius:7px; text-decoration:none;" title="Download PDF Invoice">
                                    PDF
                                </a>
                                <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" style="background:#ffffff; color:#334155; border:1px solid #e2e8f0; padding:5px 10px; font-size:0.76rem; font-weight:600; border-radius:7px; text-decoration:none;" title="Print Sales Receipt">
                                    Receipt
                                </a>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-primary" style="padding:5px 12px; font-size:0.76rem;">
                                    Manage
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:40px 20px; color:#64748b;">
                            <div style="font-size:0.95rem; font-weight:700; color:#1e293b;">No orders found</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="margin-top:12px;">
        {{ $orders->links() }}
    </div>
@endsection
