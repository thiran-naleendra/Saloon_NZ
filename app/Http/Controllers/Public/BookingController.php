<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Mail\CustomerBookingSubmittedMail;
use App\Mail\OwnerNewBookingMail;

class BookingController extends Controller
{
    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $bookingFee = 10.00; // NZD

        // ✅ Barber list (hardcoded as you asked)
        $barbers = ['AJ', 'Jax'];

        return view('public.booking.form', compact('services', 'bookingFee', 'barbers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'      => ['required', 'exists:services,id'],
            'barber_name'     => ['required', 'in:AJ,Jax'],  // ✅ barber is required
            'date'            => ['required', 'date'],
            'time'            => ['required', 'date_format:H:i'],
            'customer_name'   => ['required', 'string', 'max:255'],
            'customer_email'  => ['required', 'email', 'max:255'],
            'customer_phone'  => ['required', 'string', 'max:30'],
            'notes'           => ['nullable', 'string', 'max:2000'],
        ]);

        // Combine date + time into datetime (NZ time)
        $nzDateTime = Carbon::createFromFormat(
            'Y-m-d H:i',
            $data['date'] . ' ' . $data['time'],
            'Pacific/Auckland'
        );

        if ($nzDateTime->isPast()) {
            return back()
                ->withErrors(['date' => 'Booking date/time must be in the future.'])
                ->withInput();
        }

        // ✅ Store as UTC in DB for best practice
        $utcDateTime = $nzDateTime->copy()->timezone('UTC');

        // Prevent double booking per barber (transaction + lock)
        $booking = DB::transaction(function () use ($data, $utcDateTime) {

            $alreadyBooked = Booking::query()
                ->where('barber_name', $data['barber_name']) // ✅ per barber
                ->where('booking_start_at', $utcDateTime)    // ✅ UTC safe
                ->whereIn('status', ['pending', 'paid', 'confirmed'])
                ->lockForUpdate()
                ->exists();

            if ($alreadyBooked) {
                return null;
            }

            return Booking::create([
                'service_id'       => $data['service_id'],
                'barber_name'      => $data['barber_name'],  // ✅ save barber
                'customer_name'    => $data['customer_name'],
                'customer_email'   => $data['customer_email'],
                'customer_phone'   => $data['customer_phone'],
                'booking_start_at' => $utcDateTime,          // ✅ store UTC
                'notes'            => $data['notes'] ?? null,
                'status'           => 'pending',
                'booking_fee'      => 10.00,
                'currency'         => 'NZD',
            ]);
        });

        if (!$booking) {
            return back()
                ->withErrors(['time' => 'Sorry, this barber is already booked at this time. Please choose another slot.'])
                ->withInput();
        }

        // Load service for email templates
        $booking->load('service');

        // 1) Send email to customer
        Mail::to($booking->customer_email)->send(new CustomerBookingSubmittedMail($booking));

        // 2) Send email to owner/admin
        $ownerEmail = env('SALON_OWNER_EMAIL');
        if (!empty($ownerEmail)) {
            Mail::to($ownerEmail)->send(new OwnerNewBookingMail($booking));
        }

        return redirect()->route('book.success', $booking);
    }

    public function success(Booking $booking)
    {
        $booking->load('service');
        return view('public.booking.success', compact('booking'));
    }
}
