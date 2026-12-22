@extends('layouts.admin')

@section('title', 'Stock & Inventory Management')
@section('page-title', 'Inventory & Stock Control')
@section('fixed-page', '1')

@section('content')
    <!-- Top Action Bar -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:14px;">
        <h2 style="font-size:1.35rem; font-weight:800; color:#0f172a; letter-spacing:-0.4px; margin:0;">Inventory & Stock Levels</h2>
        <div style="display:flex; gap:10px;">
            <a href="{{ route('admin.products.index') }}" class="btn-outline" style="padding:8px 14px; font-size:0.84rem;">
                ← Back to Catalog
            </a>
            <a href="{{ route('admin.products.create') }}" class="btn-primary" style="padding:8px 16px; font-size:0.84rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Add Product</span>
            </a>
        </div>
    </div>

    <!-- Inventory Overview KPI Cards -->
    @php
        $totalStockUnits = $products->sum('stock');
        $inStockCount = $products->filter(fn($p) => !$p->isOutOfStock())->count();
        $lowStockCount = $products->filter(fn($p) => $p->isLowStock())->count();
        $stockoutCount = $products->filter(fn($p) => $p->isOutOfStock())->count();
    @endphp

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:16px; margin-bottom:24px;">
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Total Units</div>
            <div style="font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.1;">
                {{ number_format($totalStockUnits) }}
                <span style="font-size:0.84rem; color:#64748b; font-weight:500;">pcs</span>
            </div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">In Stock</div>
            <div style="font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.1;">
                {{ $inStockCount }}
                <span style="font-size:0.84rem; color:#64748b; font-weight:500;">items</span>
            </div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Low Stock (≤ 10)</div>
            <div style="font-size:1.75rem; font-weight:800; color:#0f172a; line-height:1.1;">
                {{ $lowStockCount }}
                <span style="font-size:0.84rem; color:#64748b; font-weight:500;">items</span>
            </div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:18px 20px;">
            <div style="font-size:0.74rem; font-weight:700; text-transform:uppercase; letter-spacing:0.5px; color:#64748b; margin-bottom:8px;">Stockout</div>
            <div style="font-size:1.75rem; font-weight:800; color:{{ $stockoutCount > 0 ? '#dc2626' : '#0f172a' }}; line-height:1.1;">
                {{ $stockoutCount }}
                <span style="font-size:0.84rem; color:#64748b; font-weight:500;">items</span>
            </div>
        </div>
    </div>

    <!-- Inventory Data Table -->
    <div class="admin-table-scroll" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Item</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Category</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Color</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Price</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; min-width:185px;">Stock Qty</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                    <th style="padding:13px 18px; font-size:0.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr style="border-bottom:1px solid #f1f5f9; transition:background 0.15s; {{ $product->isOutOfStock() ? 'background:#fffafa;' : '' }}" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='{{ $product->isOutOfStock() ? '#fffafa' : '#ffffff' }}'">
                        <!-- Item -->
                        <td style="padding:14px 18px;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="position:relative; width:44px; height:44px; flex-shrink:0;">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; border-radius:8px; object-fit:cover; border:1px solid #e2e8f0; {{ $product->isOutOfStock() ? 'filter:grayscale(65%); opacity:0.75;' : '' }}">
                                </div>
                                <div>
                                    <a href="{{ route('admin.products.edit', $product->id) }}" style="font-weight:700; color:#0f172a; font-size:0.9rem; text-decoration:none; display:inline-block;">
                                        {{ $product->name }}
                                    </a>
                                    <div style="font-size:0.74rem; font-weight:500; color:#64748b; margin-top:2px;">
                                        TC-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Category -->
                        <td style="padding:14px 18px;">
                            <span style="display:inline-block; font-size:0.78rem; font-weight:600; color:#334155; background:#f1f5f9; padding:3px 9px; border-radius:6px; border:1px solid #e2e8f0;">
                                {{ $product->category }}
                            </span>
                        </td>

                        <!-- Color Variant -->
                        <td style="padding:14px 18px;">
                            <span style="font-weight:550; color:#334155; font-size:0.86rem;">
                                {{ $product->color ?? 'Standard' }}
                            </span>
                        </td>

                        <!-- Unit Price -->
                        <td style="padding:14px 18px;">
                            <span style="font-weight:750; color:#0f172a; font-size:0.92rem;">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        </td>
                        
                        <!-- Quick Quantity Editor -->
                        <td style="padding:14px 18px;">
                            <form action="{{ route('admin.products.update_stock', $product->id) }}" method="POST" style="display:inline-flex; align-items:center; gap:6px; margin:0;">
                                @csrf
                                <div style="display:inline-flex; align-items:center; background:#ffffff; border:1px solid #cbd5e1; border-radius:8px; overflow:hidden;">
                                    <button type="button" onclick="let inp = this.nextElementSibling; if(parseInt(inp.value)>0){inp.value=parseInt(inp.value)-1;}" style="background:#f8fafc; border:none; border-right:1px solid #e2e8f0; color:#334155; width:28px; height:32px; cursor:pointer; font-weight:700; font-size:1rem; display:flex; align-items:center; justify-content:center;" title="Decrease Stock">−</button>
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" style="width:48px; text-align:center; background:#ffffff; border:none !important; color:#0f172a; font-weight:750; font-size:0.88rem; outline:none; -moz-appearance:textfield; padding:4px 0; box-shadow:none !important;" required>
                                    <button type="button" onclick="let inp = this.previousElementSibling; inp.value=parseInt(inp.value)+1;" style="background:#f8fafc; border:none; border-left:1px solid #e2e8f0; color:#334155; width:28px; height:32px; cursor:pointer; font-weight:700; font-size:1rem; display:flex; align-items:center; justify-content:center;" title="Increase Stock">+</button>
                                </div>
                                <button type="submit" style="background:#0f172a; color:#ffffff; border:1px solid #0f172a; padding:7px 12px; font-size:0.78rem; font-weight:600; border-radius:8px; cursor:pointer;" title="Save Updated Stock Count">
                                    Save
                                </button>
                            </form>
                        </td>

                        <!-- Stock Status Badge -->
                        <td style="padding:14px 18px;">
                            @if ($product->isOutOfStock())
                                <span style="display:inline-flex; align-items:center; gap:5px; background:#fef2f2; color:#991b1b; border:1px solid #fecaca; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.74rem;">
                                    Out of Stock
                                </span>
                            @elseif ($product->isLowStock())
                                <span style="display:inline-flex; align-items:center; gap:5px; background:#fefce8; color:#854d0e; border:1px solid #fef08a; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.74rem;">
                                    Low ({{ $product->stock }})
                                </span>
                            @else
                                <span style="display:inline-flex; align-items:center; gap:5px; background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; padding:3px 10px; border-radius:9999px; font-weight:650; font-size:0.74rem;">
                                    In Stock ({{ $product->stock }})
                                </span>
                            @endif
                        </td>

                        <!-- Action Button -->
                        <td style="padding:14px 18px; text-align:right;">
                            <div style="display:inline-flex; align-items:center; gap:6px;">
                                <form action="{{ route('admin.products.toggle_stock', $product->id) }}" method="POST" style="display:inline; margin:0;">
                                    @csrf
                                    @if ($product->isOutOfStock())
                                        <button type="submit" style="background:#ffffff; color:#166534; border:1px solid #bbf7d0; padding:6px 12px; font-size:0.78rem; font-weight:600; border-radius:8px; cursor:pointer;">
                                            Restock (+25)
                                        </button>
                                    @else
                                        <button type="submit" style="background:#ffffff; color:#64748b; border:1px solid #e2e8f0; padding:6px 12px; font-size:0.78rem; font-weight:600; border-radius:8px; cursor:pointer;" onmouseover="this.style.background='#fef2f2'; this.style.color='#dc2626'; this.style.borderColor='#fecaca';" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'; this.style.borderColor='#e2e8f0';">
                                            Mark Out
                                        </button>
                                    @endif
                                </form>
                                <a href="{{ route('admin.products.edit', $product->id) }}" style="background:#ffffff; color:#334155; border:1px solid #e2e8f0; width:32px; height:32px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; font-size:0.9rem; text-decoration:none;" title="Edit Product">
                                    ✎
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
