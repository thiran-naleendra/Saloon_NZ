<!doctype html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif;">
    <h2>Booking Request Received ✅</h2>

    <p>Hi {{ $booking->customer_name }},</p>

    <p>We received your booking request. We will confirm your appointment soon.</p>

    <ul>
        <li><strong>Service:</strong> {{ optional($booking->service)->name }}</li>
        <li><strong>Date & Time (NZ):</strong>
            {{ $booking->booking_start_at->timezone('Pacific/Auckland')->format('d M Y, h:i A') }}
        </li>
        <li><strong>Status:</strong> {{ strtoupper($booking->status) }}</li>
    </ul>

    <hr>

    <h3 style="margin: 10px 0;">Payment Summary</h3>
    <table cellpadding="6" cellspacing="0" style="border-collapse: collapse; width: 100%; max-width: 520px;">
        <tr>
            <td style="border: 1px solid #ddd;">Service Cost</td>
            <td style="border: 1px solid #ddd; text-align:right;">
                ${{ number_format((float)($booking->service?->price ?? 0), 2) }} {{ $booking->currency }}
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd;">Booking Fee</td>
            <td style="border: 1px solid #ddd; text-align:right;">
                ${{ number_format((float)$booking->booking_fee, 2) }} {{ $booking->currency }}
            </td>
        </tr>
        <tr>
            <td style="border: 1px solid #ddd;"><strong>Total Cost</strong></td>
            <td style="border: 1px solid #ddd; text-align:right;">
                <strong>${{ number_format((float)(($booking->service?->price ?? 0) + (float)$booking->booking_fee), 2) }} {{ $booking->currency }}</strong>
            </td>
        </tr>
    </table>

    <p style="margin-top: 14px;">
        If you need to change your booking, please reply to this email or contact us.
    </p>

    <p>Thank you,<br>{{ config('app.name') }}</p>
</body>
</html>
