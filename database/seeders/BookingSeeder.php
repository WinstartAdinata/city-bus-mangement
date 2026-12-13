<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Seat;
use App\Models\Trip;
use App\Models\User;
use App\Services\Utilities\CodeGenerator;
use App\Services\Utilities\PriceCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('username', 'Johny')->firstOrFail();

        $paymentMethods = PaymentMethod::all();

        if ($paymentMethods->isEmpty()) {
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

        $statuses = ['paid', 'paid', 'paid', 'pending', 'cancelled'];

        $groupSizes = [1, 1, 1, 2, 2, 2, 3, 4, 4, 5];

        /** @var \Illuminate\Database\Eloquent\Collection<int, Trip> $trips */
        $trips = Trip::with('route')->get();

        $pool = $trips->mapWithKeys(function (Trip $trip) {
            $booked = DB::table('booking_passengers')
                ->where('trip_id', $trip->id)
                ->pluck('seat_id');

            return [
                $trip->id => Seat::with('seatClass')
                    ->where('bus_id', $trip->bus_id)
                    ->whereNotIn('id', $booked)
                    ->orderBy('id')
                    ->get(),
            ];
        });

        foreach ($monthlyTargets as $month => $target) {
            $monthTrips = $trips->filter(
                fn(Trip $trip) => $trip->departure_at->year === 2026
                    && $trip->departure_at->month === $month
            );

            for ($i = 0; $i < $target; $i++) {
                $available = $monthTrips->filter(fn(Trip $trip) => $pool[$trip->id]->isNotEmpty());

                if ($available->isEmpty()) {
                    break;
                }

                $trip = $available->random();
                $seatsLeft = $pool[$trip->id];

                $size = min(fake()->randomElement($groupSizes), $seatsLeft->count());
                $start = fake()->numberBetween(0, $seatsLeft->count() - $size);
                $seats = $seatsLeft->splice($start, $size);

                $from = Carbon::create(2026, $month, 1, 7, 0);
                $to = $trip->departure_at->copy()->subHours(2);

                $bookedAt = Carbon::instance(
                    fake()->dateTimeBetween($from, $to->greaterThan($from) ? $to : $from->copy()->addHour())
                );

                $this->makeBooking(
                    $user,
                    $trip,
                    $seats,
                    $paymentMethods->random(),
                    fake()->randomElement($statuses),
                    $bookedAt
                );
            }
        }
    }

    private function makeBooking(
        User $user,
        Trip $trip,
        Collection $seats,
        PaymentMethod $paymentMethod,
        string $status,
        Carbon $bookedAt
    ): void {
        DB::transaction(function () use ($user, $trip, $seats, $paymentMethod, $status, $bookedAt) {
            $booking = Booking::create([
                'book_code' => CodeGenerator::temporary(),
                'user_id' => $user->id,
                'trip_id' => $trip->id,
                'payment_method_id' => $paymentMethod->id,
                'booked_at' => $bookedAt,
                'status' => $status,
                'total_amount' => 0,
                'booker_name' => $user->firstname . ' ' . $user->lastname,
                'payment_method_name' => $paymentMethod->name,
            ]);

            $booking->update(['book_code' => CodeGenerator::make('BK', $booking->id)]);

            $lastName = fake()->lastName();
            $count = $seats->count();
            $children = $count > 1 && fake()->boolean(60)
                ? fake()->numberBetween(1, $count - 1)
                : 0;

            $total = 0;

            foreach ($seats->values() as $index => $seat) {
                $isChild = $index >= $count - $children;

                $birthDate = $trip->departure_at->copy()
                    ->subYears($isChild ? fake()->numberBetween(2, 15) : fake()->numberBetween(18, 60))
                    ->subDays(fake()->numberBetween(0, 300))
                    ->toDateString();

                $passengerType = PriceCalculator::passengerType(
                    Carbon::parse($birthDate),
                    $trip->departure_at
                );

                $price = PriceCalculator::price($trip->route, $seat, $passengerType);
                $total += $price;

                $booking->passengers()->create([
                    'trip_id' => $trip->id,
                    'seat_id' => $seat->id,
                    'firstname' => fake()->firstName(),
                    'lastname' => $lastName,
                    'birth_date' => $birthDate,
                    'phone' => fake()->numerify('08##########'),
                    'id_number' => fake()->numerify('################'),
                    'gender' => fake()->randomElement(['male', 'female']),
                    'passenger_type' => $passengerType,
                    'seat_code' => $seat->seat_code,
                    'seat_class_name' => $seat->seatClass->name,
                    'passenger_price' => $price,
                ]);
            }

            $booking->update(['total_amount' => $total]);
        });
    }
}
