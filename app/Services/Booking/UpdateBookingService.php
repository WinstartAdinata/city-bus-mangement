<?php

namespace App\Services\Booking;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\PaymentMethod;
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

            // Booking yang sudah dibayar hanya bisa dilihat; tolak perubahan walau lewat request langsung.
            if ($booking->status === BookingStatus::Paid) {
                throw ValidationException::withMessages([
                    'status' => __('messages.booking.paid_locked'),
                ]);
            }
            $trip = Trip::with('route')->lockForUpdate()->findOrFail($data['trip_id']);

            if ($trip->departure_at->isPast() && $trip->id !== (int) $booking->trip_id) {
                throw ValidationException::withMessages([
                    'trip_id' => __('messages.booking.trip_unavailable'),
                ]);
            }

            $payment = PaymentMethod::where(
                fn($query) => $query->where('status', true)->orWhere('id', $booking->payment_method_id)
            )->find($data['payment_method_id']);

            if (!$payment) {
                throw ValidationException::withMessages([
                    'payment_method_id' => __('messages.booking.payment_invalid'),
                ]);
            }

            $seats = $this->creator->resolveSeats($trip, $data['passengers']);

            if ($data['status'] !== BookingStatus::Cancelled->value) {
                $this->creator->ensureSeatsAvailable($trip, $seats, $booking->id);
            }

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
