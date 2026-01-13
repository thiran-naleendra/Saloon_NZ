@extends('layouts.admin', ['title' => 'Bookings'])

@section('content')
<style>
    .page-head{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:12px;
        flex-wrap:wrap;
        margin-bottom:16px;
    }
    .card-soft{
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 18px;
        box-shadow: 0 10px 26px rgba(0,0,0,.06);
        overflow:hidden;
        background:#fff;
    }
    .bk-card{
        border: 1px solid rgba(0,0,0,.08);
        border-radius: 16px;
        background:#fff;
        box-shadow: 0 10px 22px rgba(0,0,0,.06);
        padding: 14px;
    }
    .bk-id{
        font-size:12px;
        color:#6c757d;
    }
    .bk-title{
        font-weight:800;
        line-height:1.2;
    }
    .bk-meta{
        font-size:12px;
        color:#6c757d;
    }
    .bk-actions .btn{
        border-radius:999px;
        padding: 6px 12px;
        font-weight:600;
    }
</style>

<div class="page-head">
    <div>
        <h1 class="h5 fw-semibold mb-1">Bookings</h1>
        <div class="text-muted small">View booking requests and manage statuses.</div>
    </div>
</div>

@php
    $badgeClass = function ($status) {
        return match($status) {
            'pending'   => 'text-bg-warning',
            'paid'      => 'text-bg-info',
            'confirmed' => 'text-bg-success',
            'cancelled' => 'text-bg-danger',
            default     => 'text-bg-secondary',
        };
    };
@endphp

{{-- ✅ MOBILE VIEW (Cards) --}}
<div class="d-md-none">
    <div class="d-grid gap-3">
        @forelse($bookings as $b)
            <div class="bk-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="bk-id">Booking #{{ $b->id }}</div>
                        <div class="bk-title mt-1">
                            {{ optional($b->service)->name ?? '—' }}
                        </div>
                        <div class="bk-meta mt-1">
                            {{ $b->booking_start_at->timezone('Pacific/Auckland')->format('d M Y, h:i A') }} (NZ)
                        </div>
                    </div>

                    <span class="badge {{ $badgeClass($b->status) }}">
                        {{ strtoupper($b->status) }}
                    </span>
                </div>

                <div class="mt-3">
                    <div class="fw-semibold">{{ $b->customer_name }}</div>
                    <div class="bk-meta">
                        {{ $b->customer_email }} • {{ $b->customer_phone }}
                    </div>
                </div>

                <div class="bk-actions mt-3">
                    <a class="btn btn-outline-primary btn-sm w-100"
                       href="{{ route('admin.bookings.show', $b) }}">View Details</a>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-4">No bookings yet.</div>
        @endforelse
    </div>
</div>

{{-- ✅ DESKTOP VIEW (Table) --}}
<div class="card-soft d-none d-md-block">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 90px;">ID</th>
                    <th class="text-nowrap" style="min-width: 190px;">Date/Time (NZ)</th>
                    <th style="min-width: 180px;">Service</th>
                    <th style="min-width: 280px;">Customer</th>
                    <th style="width: 130px;">Status</th>
                    <th class="text-end" style="width: 110px;">Details</th>
                </tr>
            </thead>
            <tbody>
            @forelse($bookings as $b)
                <tr>
                    <td class="text-muted">#{{ $b->id }}</td>
                    <td class="text-nowrap">
                        {{ $b->booking_start_at->timezone('Pacific/Auckland')->format('d M Y, h:i A') }}
                    </td>
                    <td>{{ optional($b->service)->name ?? '—' }}</td>
                    <td>
                        <div class="fw-semibold">{{ $b->customer_name }}</div>
                        <div class="small text-muted">{{ $b->customer_email }} • {{ $b->customer_phone }}</div>
                    </td>
                    <td>
                        <span class="badge {{ $badgeClass($b->status) }}">
                            {{ strtoupper($b->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-outline-primary btn-sm"
                           href="{{ route('admin.bookings.show', $b) }}">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No bookings yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $bookings->links() }}
</div>
@endsection
