<!doctype html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>New Booking Received 📩</h2>

    <p><strong>Customer:</strong> {{ $booking->customer_name }}</p>
    <p><strong>Email:</strong> {{ $booking->customer_email }}</p>
    <p><strong>Phone:</strong> {{ $booking->customer_phone }}</p>

    <hr>

    <ul>
        <li><strong>Service:</strong> {{ optional($booking->service)->name }}</li>
        <li><strong>Date & Time (NZ):</strong>
            {{ $booking->booking_start_at->timezone('Pacific/Auckland')->format('d M Y, h:i A') }}
        </li>
        <li><strong>Status:</strong> {{ strtoupper($booking->status) }}</li>
    </ul>

    <h3 style="margin: 10px 0;">Payment Summary</h3>
    @php
        $servicePrice = (float)($booking->service?->price ?? 0);
        $fee = (float)$booking->booking_fee;
        $total = $servicePrice + $fee;
    @endphp

    <ul>
        <li><strong>Service Cost:</strong> ${{ number_format($servicePrice, 2) }} {{ $booking->currency }}</li>
        <li><strong>Booking Fee:</strong> ${{ number_format($fee, 2) }} {{ $booking->currency }}</li>
        <li><strong>Total:</strong> ${{ number_format($total, 2) }} {{ $booking->currency }}</li>
    </ul>

    <p style="margin-top: 14px;">
        Login to admin panel to manage this booking.
    </p>

    <p>— {{ config('app.name') }}</p>
</body>
</html>
