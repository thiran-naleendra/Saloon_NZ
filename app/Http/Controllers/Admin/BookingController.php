<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingStatusUpdatedMail;


class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('service')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('service');
        return view('admin.bookings.show', compact('booking'));
    }
    public function updateStatus(Request $request, Booking $booking)
{
    $data = $request->validate([
        'status' => ['required', 'in:pending,paid,confirmed,cancelled'],
    ]);

    $oldStatus = $booking->status;

    // Update status
    $booking->update(['status' => $data['status']]);

    // Load service for email template
    $booking->load('service');

    // Send email only if status actually changed
    if ($oldStatus !== $booking->status) {
        Mail::to($booking->customer_email)->send(new BookingStatusUpdatedMail($booking, $oldStatus));
    }

    return redirect()
        ->route('admin.bookings.show', $booking)
        ->with('success', 'Booking status updated successfully (email sent to customer).');
}

}
