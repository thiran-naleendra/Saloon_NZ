<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingSlotsController extends Controller
{
    /**
     * Simple salon hours (NZ time)
     * You can later move this to Settings table.
     */
    private int $openHour = 9;     // 09:00
    private int $closeHour = 18;   // 18:00 (closing time)
    private int $slotStepMinutes = 30; // slot interval

    public function index(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'service_id' => ['required', 'exists:services,id'],
        ]);

        $tz = 'Pacific/Auckland';

        $service = Service::findOrFail($data['service_id']);
        $duration = (int) ($service->duration_minutes ?: 30); // default 30 mins

        // Day boundaries in NZ
        $dayStartNZ = Carbon::createFromFormat('Y-m-d', $data['date'], $tz)->startOfDay();
        $dayEndNZ   = (clone $dayStartNZ)->endOfDay();

        // Fetch bookings for that day (stored in DB; treat as UTC when comparing)
        // We load only booking_start_at and service duration (no customer data).
        $bookings = Booking::query()
            ->select(['id', 'service_id', 'booking_start_at', 'status'])
            ->whereBetween('booking_start_at', [
                $dayStartNZ->copy()->timezone('UTC'),
                $dayEndNZ->copy()->timezone('UTC'),
            ])
            ->whereIn('status', ['pending', 'confirmed', 'paid']) // reserved
            ->with(['service:id,duration_minutes']) // used only to calculate end time
            ->get();

        // Build reserved time ranges in NZ time
        // Each booking blocks from start -> start + duration
        $reservedRanges = $bookings->map(function ($b) use ($tz) {
            $startNZ = Carbon::parse($b->booking_start_at)->timezone($tz);

            $dur = (int) ($b->service?->duration_minutes ?: 30);
            $endNZ = $startNZ->copy()->addMinutes($dur);

            return [$startNZ, $endNZ];
        });

        // Generate slot candidates (NZ time)
        $openNZ  = $dayStartNZ->copy()->setTime($this->openHour, 0);
        $closeNZ = $dayStartNZ->copy()->setTime($this->closeHour, 0);

        $nowNZ = now($tz);

        $slots = [];
        $slotStart = $openNZ->copy();

        while ($slotStart->lt($closeNZ)) {
            $slotEnd = $slotStart->copy()->addMinutes($duration);

            // Slot must finish before closing time
            if ($slotEnd->gt($closeNZ)) {
                break;
            }

            // If booking date is today, block past time slots
            $isPast = $slotStart->lt($nowNZ);

            // Check overlap with ANY reserved booking range
            $overlaps = $reservedRanges->contains(function ($range) use ($slotStart, $slotEnd) {
                [$resStart, $resEnd] = $range;

                // overlap condition: start < reservedEnd AND end > reservedStart
                return $slotStart->lt($resEnd) && $slotEnd->gt($resStart);
            });

            $available = !$isPast && !$overlaps;

            $slots[] = [
                'time' => $slotStart->format('H:i'),
                'available' => $available,
            ];

            $slotStart->addMinutes($this->slotStepMinutes);
        }

        return response()->json([
            'date' => $data['date'],
            'service_id' => $service->id,
            'service_name' => $service->name,
            'duration_minutes' => $duration,
            'open' => sprintf('%02d:00', $this->openHour),
            'close' => sprintf('%02d:00', $this->closeHour),
            'step' => $this->slotStepMinutes,
            'slots' => $slots,
        ]);
    }
}
