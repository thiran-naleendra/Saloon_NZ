@extends('layouts.public', ['title' => 'Booking Submitted'])

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h5 fw-semibold">Booking Submitted ✅</h1>
        <p class="text-muted mb-3">
            Your booking request is saved as <strong>{{ strtoupper($booking->status) }}</strong>.
            We will contact you soon.
        </p>

        <ul class="list-group mb-3">
            <li class="list-group-item d-flex justify-content-between">
                <span>Service</span>
                <strong>{{ optional($booking->service)->name }}</strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Date & Time</span>
                <strong>{{ $booking->booking_start_at->timezone('Pacific/Auckland')->format('d M Y, h:i A') }}</strong>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span>Booking Fee</span>
                <strong>${{ number_format((float)$booking->booking_fee, 2) }} {{ $booking->currency }}</strong>
            </li>
        </ul>

        <a href="{{ route('home') }}" class="btn btn-dark">Back to Home</a>
    </div>
</div>
@endsection
