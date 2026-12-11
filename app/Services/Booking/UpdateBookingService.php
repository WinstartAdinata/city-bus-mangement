<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Seat;
use App\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateBookingService
{
    public function __construct(private CreateBookingService $creator) {}

    public function execute(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            $trip = Trip::with('route')->lockForUpdate()->findOrFail($data['trip_id']);
            if ($trip->departure_at->isPast()) throw ValidationException::withMessages(['trip_id' => __('messages.booking.trip_unavailable')]);
            $payment = PaymentMethod::where('status', true)->find($data['payment_method_id']);
            if (!$payment) throw ValidationException::withMessages(['payment_method_id' => __('messages.booking.payment_invalid')]);
            $seatIds = collect($data['passengers'])->pluck('seat_id')->map(fn($id) => (int) $id);
            if ($seatIds->duplicates()->isNotEmpty()) throw ValidationException::withMessages(['passengers' => __('messages.booking.duplicate_seat')]);
            $seats = Seat::with('seatClass')->where('bus_id', $trip->bus_id)->whereIn('id', $seatIds)->lockForUpdate()->get()->keyBy('id');
            if ($seats->count() !== $seatIds->count()) throw ValidationException::withMessages(['passengers' => __('messages.booking.seat_invalid')]);
            $taken = DB::table('booking_passengers')
                ->join('bookings', 'bookings.id', '=', 'booking_passengers.booking_id')
                ->where('booking_passengers.trip_id', $trip->id)
                ->whereIn('booking_passengers.seat_id', $seatIds)
                ->where('booking_passengers.booking_id', '!=', $booking->id)
                ->where('bookings.status', '!=', 'cancelled')
                ->exists();
            if ($taken) throw ValidationException::withMessages(['passengers' => __('messages.booking.seat_unavailable')]);

            $booking->update([
                'trip_id' => $trip->id,
                'payment_method_id' => $payment->id,
                'payment_method_name' => $payment->name,
                'status' => $data['status'],
            ]);
            $booking->passengers()->delete();
            $this->creator->syncPassengers($booking, $data['passengers'], $trip, $seats);
            return $booking->load(['passengers', 'trip', 'paymentMethod']);
        });
    }
}
