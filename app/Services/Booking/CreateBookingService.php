<?php

namespace App\Services\Booking;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Seat;
use App\Models\Trip;
use App\Models\User;
use App\Services\Utilities\PriceCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;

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

            $seatIds = collect($data['passengers'])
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

            $taken = DB::table('booking_passengers')
                ->where('trip_id', $trip->id)
                ->whereIn('seat_id', $seatIds)
                ->exists();

            if ($taken) {
                throw ValidationException::withMessages([
                    'passengers' => __('messages.booking.seat_unavailable'),
                ]);
            }

            $booking = Booking::create([
                'book_code' => null,
                'user_id' => $user->id,
                'trip_id' => $trip->id,
                'payment_method_id' => $payment->id,
                'booked_at' => now(),
                'status' => BookingStatus::Pending,
                'total_amount' => 0,
            ]);

            $booking->update([
                'book_code' => 'BK' . str_pad(
                    (string) $booking->id,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),
            ]);

            $this->syncPassengers(
                $booking,
                $data['passengers'],
                $trip,
                $seats
            );

            return $booking->load([
                'passengers',
                'trip',
                'paymentMethod',
            ]);
        });
    }

    public function syncPassengers(
        Booking $booking,
        array $passengers,
        Trip $trip,
        $seats
    ): void {
        $total = 0;

        foreach ($passengers as $data) {
            $seat = $seats->get((int) $data['seat_id']);

            $birth = Carbon::parse($data['birth_date']);

            $type = PriceCalculator::passengerType(
                $birth,
                $trip->departure_at
            );

            $price = PriceCalculator::price(
                $trip->route,
                $seat,
                $type
            );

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

        $booking->update([
            'total_amount' => $total,
        ]);
    }
}
