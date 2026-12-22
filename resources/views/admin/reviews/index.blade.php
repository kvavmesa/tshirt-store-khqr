@extends('layouts.admin')

@section('title', 'Review Management')
@section('page-title', 'Customer Review Moderation')
@section('fixed-page', '1')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:14px;">
        <h2 style="font-size:1.35rem; font-weight:800; color:#0f172a; letter-spacing:-0.4px; margin:0;">Customer Reviews</h2>
    </div>

    <!-- Status Tabs -->
    <div style="display:flex; gap:8px; margin-bottom:20px; flex-wrap:wrap;">
        @foreach ($counts as $stName => $stCount)
            @php
                $isActive = (request('status') == $stName) || (!request('status') && $stName == 'All');
            @endphp
            <a href="{{ route('admin.reviews.index', ['status' => ($stName == 'All' ? null : $stName)]) }}" 
               class="btn-outline" 
               style="{{ $isActive ? 'background:#0f172a; border-color:#0f172a; color:#ffffff; font-weight:650;' : 'background:#ffffff; border:1px solid #e2e8f0; color:#475569; font-weight:550;' }} border-radius:9999px; padding:6px 14px; font-size:0.82rem;">
                {{ $stName }} <span style="background:{{ $isActive ? 'rgba(255,255,255,0.2)' : '#f1f5f9' }}; color:{{ $isActive ? '#ffffff' : '#475569' }}; padding:1px 7px; border-radius:9999px; font-size:0.74rem; margin-left:4px; font-weight:700;">{{ $stCount }}</span>
            </a>
        @endforeach
    </div>

    <div class="table-card admin-table-scroll" style="border-radius:12px;">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Reviewer</th>
                    <th>Product</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>
                            <strong style="color:#0f172a; font-size:0.9rem; font-weight:700;">{{ $review->reviewer_name }}</strong>
                            <div style="font-size:0.76rem; color:#64748b;">{{ $review->reviewer_email }}</div>
                        </td>
                        <td>
                            @if ($review->product)
                                <a href="{{ route('admin.products.edit', $review->product->id) }}" style="color:#0f172a; font-weight:650; text-decoration:none; display:block;" title="Edit Product">
                                    {{ $review->product->name }}
                                </a>
                            @else
                                <span style="color:#64748b;">Deleted Product</span>
                            @endif
                        </td>
                        <td><span style="display:inline-flex; align-items:center; gap:3px; background:#f1f5f9; color:#0f172a; border:1px solid #e2e8f0; padding:2px 8px; border-radius:6px; font-weight:700; font-size:0.78rem;">★ {{ $review->rating }}</span></td>
                        <td>
                            <div style="max-width:320px; font-size:0.86rem; color:#334155; line-height:1.45;">
                                "{{ $review->comment }}"
                            </div>
                        </td>
                        <td>
                            @if ($review->status == 'Approved')
                                <span class="badge-status badge-green">Approved</span>
                            @elseif ($review->status == 'Pending')
                                <span class="badge-status badge-yellow">Pending</span>
                            @else
                                <span class="badge-status badge-red">Hidden</span>
                            @endif
                        </td>
                        <td style="font-size:0.8rem; color:#64748b;">{{ $review->created_at->format('M d, Y') }}</td>
                        <td style="text-align:right;">
                            <div style="display:flex; justify-content:flex-end; gap:6px;">
                                @if ($review->status !== 'Approved')
                                    <form action="{{ route('admin.reviews.status', $review->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" style="background:#ffffff; color:#166534; border:1px solid #bbf7d0; padding:5px 10px; font-size:0.76rem; font-weight:600; border-radius:6px; cursor:pointer;">Approve</button>
                                    </form>
                                @endif

                                @if ($review->status !== 'Hidden')
                                    <form action="{{ route('admin.reviews.status', $review->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Hidden">
                                        <button type="submit" style="background:#ffffff; color:#475569; border:1px solid #e2e8f0; padding:5px 10px; font-size:0.76rem; font-weight:600; border-radius:6px; cursor:pointer;">Hide</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                                      data-confirm="Permanently purge this customer feedback and star rating? This will recompute the overall product review score."
                                      data-confirm-title="Delete Customer Review?"
                                      data-confirm-item="⭐ {{ $review->rating }}/5 by {{ $review->reviewer_name }}"
                                      data-confirm-badge="MODERATION ACTION"
                                      data-confirm-btn="Delete Review"
                                      data-confirm-type="danger"
                                      data-confirm-icon="🗑️">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:#ffffff; color:#64748b; border:1px solid #e2e8f0; padding:5px 10px; font-size:0.76rem; font-weight:600; border-radius:6px; cursor:pointer;" onmouseover="this.style.background='#fef2f2'; this.style.color='#dc2626'; this.style.borderColor='#fecaca';" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'; this.style.borderColor='#e2e8f0';">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:30px; color:var(--text-muted);">No reviews found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:12px;">
        {{ $reviews->links() }}
    </div>
@endsection
