<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Seat;
use App\Models\Trip;
use App\Models\User;
use App\Services\Utilities\PriceCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('username', 'Johny')->firstOrFail();

        $paymentMethodIds = PaymentMethod::pluck('id')->all();

        if (empty($paymentMethodIds)) {
            return;
        }

        $monthlyTargets = [
            1 => 4,
            2 => 8,
            3 => 6,
            4 => 12,
            5 => 5,
            6 => 10,
            7 => 15,
            8 => 7,
            9 => 11,
            10 => 6,
            11 => 14,
            12 => 9,
        ];

        $statuses = [
            'paid',
            'paid',
            'paid',
            'pending',
            'cancelled',
        ];

        $trips = Trip::with('route')->get();

        $availableSeats = collect();

        foreach ($trips as $trip) {
            $bookedSeatIds = DB::table('booking_passengers')
                ->where('trip_id', $trip->id)
                ->pluck('seat_id');

            $seats = Seat::with('seatClass')
                ->where('bus_id', $trip->bus_id)
                ->whereNotIn('id', $bookedSeatIds)
                ->get();

            foreach ($seats as $seat) {
                $availableSeats->push([
                    'trip_id' => $trip->id,
                    'seat_id' => $seat->id,
                ]);
            }
        }

        $availableSeats = $availableSeats->shuffle();

        $bookingNumber = 1;

        foreach ($monthlyTargets as $month => $target) {
            for ($i = 0; $i < $target; $i++) {
                if ($availableSeats->isEmpty()) {
                    break 2;
                }

                $item = $availableSeats->pop();

                $trip = $item['trip'];
                $seat = $item['seat'];

                $lastDay = Carbon::create(2026, $month, 1)->daysInMonth;

                $bookedAt = Carbon::create(
                    2026,
                    $month,
                    rand(1, $lastDay),
                    rand(7, 21),
                    rand(0, 59)
                );

                $birthDate = Carbon::create(
                    rand(1970, 2010),
                    rand(1, 12),
                    rand(1, 28)
                )->toDateString();

                $paymentMethodId = fake()->randomElement(
                    $paymentMethodIds
                );

                $status = fake()->randomElement($statuses);

                $this->make(
                    $user,
                    $trip,
                    $seat,
                    $paymentMethodId,
                    $status,
                    $bookedAt,
                    $bookingNumber,
                    $birthDate
                );

                $bookingNumber++;
            }
        }
    }

    private function make(
        User $user,
        Trip $trip,
        Seat $seat,
        int $paymentMethodId,
        string $status,
        Carbon $bookedAt,
        int $bookingNumber,
        string $birthDate
    ): void {
        DB::transaction(function () use ($user, $trip, $seat, $paymentMethodId, $status, $bookedAt, $bookingNumber, $birthDate) {
            $paymentMethod = PaymentMethod::findOrFail($paymentMethodId);

            $booking = Booking::create([
                'book_code' => 'BK' . str_pad(
                    $bookingNumber,
                    6,
                    '0',
                    STR_PAD_LEFT
                ),
                'user_id' => $user->id,
                'trip_id' => $trip->id,
                'payment_method_id' => $paymentMethod->id,
                'booked_at' => $bookedAt,
                'status' => $status,
                'total_amount' => 0,
                'booker_name' => $user->firstname . ' ' . $user->lastname,
                'payment_method_name' => $paymentMethod->name,
            ]);

            $passengerType = PriceCalculator::passengerType(
                Carbon::parse($birthDate),
                $trip->departure_at
            );

            $price = PriceCalculator::price(
                $trip->route,
                $seat,
                $passengerType
            );

            $booking->passengers()->create([
                'trip_id' => $trip->id,
                'seat_id' => $seat->id,
                'firstname' => fake()->firstName(),
                'lastname' => fake()->lastName(),
                'birth_date' => $birthDate,
                'phone' => fake()->phoneNumber(),
                'id_number' => fake()->numerify('################'),
                'gender' => fake()->randomElement(['male', 'female']),
                'passenger_type' => $passengerType,
                'seat_code' => $seat->seat_code,
                'seat_class_name' => $seat->seatClass->name,
                'passenger_price' => $price,
            ]);

            $booking->update([
                'total_amount' => $price,
            ]);
        });
    }
}
