<?php

namespace App\Services\Booking;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Seat;
use App\Models\Trip;
use App\Models\User;
use App\Services\Utilities\CodeGenerator;
use App\Services\Utilities\PriceCalculator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateBookingService
{
    public function execute(array $data, User $user): Booking
    {
        return DB::transaction(function () use ($data, $user) {
            $trip = Trip::with('route')
                ->lockForUpdate()
                ->findOrFail($data['trip_id']);

            if ($trip->departure_at->isPast()) {
                throw ValidationException::withMessages([
                    'trip_id' => __('messages.booking.trip_unavailable'),
                ]);
            }

            $payment = PaymentMethod::where('status', true)
                ->find($data['payment_method_id']);

            if (!$payment) {
                throw ValidationException::withMessages([
                    'payment_method_id' => __('messages.booking.payment_invalid'),
                ]);
            }

            $seats = $this->resolveSeats($trip, $data['passengers']);
            $this->ensureSeatsAvailable($trip, $seats);

            $booking = Booking::create([
                'book_code' => CodeGenerator::temporary(),
                'user_id' => $user->id,
                'trip_id' => $trip->id,
                'payment_method_id' => $payment->id,
                'booked_at' => now(),
                'status' => BookingStatus::Pending,
                'total_amount' => 0,
            ]);

            $booking->update([
                'book_code' => CodeGenerator::make('BK', $booking->id),
            ]);

            $this->syncPassengers($booking, $data['passengers'], $trip, $seats);

            return $booking->load(['passengers', 'trip', 'paymentMethod']);
        });
    }

    /** Kursi yang dipilih harus unik dan milik bus pada trip. */
    public function resolveSeats(Trip $trip, array $passengers): Collection
    {
        $seatIds = collect($passengers)
            ->pluck('seat_id')
            ->map(fn($id) => (int) $id);

        if ($seatIds->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'passengers' => __('messages.booking.duplicate_seat'),
            ]);
        }

        $seats = Seat::with('seatClass')
            ->where('bus_id', $trip->bus_id)
            ->whereIn('id', $seatIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($seats->count() !== $seatIds->count()) {
            throw ValidationException::withMessages([
                'passengers' => __('messages.booking.seat_invalid'),
            ]);
        }

        return $seats;
    }

    /** Kursi milik booking yang dibatalkan dianggap kosong kembali. */
    public function ensureSeatsAvailable(Trip $trip, Collection $seats, ?int $ignoreBookingId = null): void
    {
        $taken = DB::table('booking_passengers')
            ->join('bookings', 'bookings.id', '=', 'booking_passengers.booking_id')
            ->where('booking_passengers.trip_id', $trip->id)
            ->whereIn('booking_passengers.seat_id', $seats->keys())
            ->where('bookings.status', '!=', BookingStatus::Cancelled->value)
            ->when($ignoreBookingId, fn($query) => $query->where('bookings.id', '!=', $ignoreBookingId))
            ->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                'passengers' => __('messages.booking.seat_unavailable'),
            ]);
        }
    }

    public function syncPassengers(Booking $booking, array $passengers, Trip $trip, Collection $seats): void
    {
        $total = 0;

        foreach ($passengers as $data) {
            $seat = $seats->get((int) $data['seat_id']);
            $birth = Carbon::parse($data['birth_date']);
            $type = PriceCalculator::passengerType($birth, $trip->departure_at);
            $price = PriceCalculator::price($trip->route, $seat, $type);

            $booking->passengers()->create([
                'trip_id' => $trip->id,
                'seat_id' => $seat->id,
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'birth_date' => $birth,
                'phone' => $data['phone'] ?? null,
                'id_number' => $data['id_number'],
                'gender' => $data['gender'],
                'passenger_type' => $type,
                'seat_code' => $seat->seat_code,
                'seat_class_name' => $seat->seatClass->name,
                'passenger_price' => $price,
            ]);

            $total += $price;
        }

        $booking->update(['total_amount' => $total]);
    }
}
