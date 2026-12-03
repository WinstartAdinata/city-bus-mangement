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
        $paymentMethods = PaymentMethod::pluck('id', 'name');

        $this->make('BK001', $user, 'TR0001', $paymentMethods['Cash'], 'paid', [
            ['Winston', 'Adinata', '1990-05-10', '081200000001', '3174000000000001', 'male', '2A'],
            ['Ayu', 'Adinata', '1992-08-21', '081200000002', '3174000000000002', 'female', '2B'],
            ['Bima', 'Adinata', '2015-03-01', '081200000003', '3174000000000003', 'male', '3A'],
        ]);

        $this->make('BK002', $user, 'TR0002', $paymentMethods['Bank BCA'], 'pending', [
            ['Siti', 'Rahma', '1995-01-15', '081200000004', '3174000000000004', 'female', '1A'],
        ]);

        $this->make('BK003', $user, 'TR0003', $paymentMethods['QRIS'], 'paid', [
            ['Budi', 'Santoso', '1988-11-02', '081200000005', '3174000000000005', 'male', '4A'],
            ['Dewi', 'Lestari', '1990-07-19', '081200000006', '3174000000000006', 'female', '4B'],
        ]);
    }

    private function make(
        string $code,
        User $user,
        string $tripCode,
        int $pmId,
        string $status,
        array $passengers
    ): void {
        if (Booking::where('book_code', $code)->exists()) {
            return;
        }

        DB::transaction(function () use ($code, $user, $tripCode, $pmId, $status, $passengers) {
            $trip = Trip::with('route')
                ->where('trip_code', $tripCode)
                ->firstOrFail();

            $paymentMethod = PaymentMethod::findOrFail($pmId);

            $booking = Booking::create([
                'book_code' => $code,
                'user_id' => $user->id,
                'trip_id' => $trip->id,
                'payment_method_id' => $paymentMethod->id,
                'booked_at' => now(),
                'status' => $status,
                'total_amount' => 0,
                'booker_name' => $user->firstname . ' ' . $user->lastname,
                'payment_method_name' => $paymentMethod->name,
            ]);

            $totalAmount = 0;

            foreach ($passengers as [
                $first,
                $last,
                $birth,
                $phone,
                $idNo,
                $gender,
                $seatCode
            ]) {
                $seat = Seat::with('seatClass')
                    ->where('bus_id', $trip->bus_id)
                    ->where('seat_code', $seatCode)
                    ->firstOrFail();

                $type = PriceCalculator::passengerType(
                    Carbon::parse($birth),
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
                    'firstname' => $first,
                    'lastname' => $last,
                    'birth_date' => $birth,
                    'phone' => $phone,
                    'id_number' => $idNo,
                    'gender' => $gender,
                    'passenger_type' => $type,

                    // Snapshot
                    'seat_code' => $seat->seat_code,
                    'seat_class_name' => $seat->seatClass->name,
                    'passenger_price' => $price,
                ]);

                $totalAmount += $price;
            }

            $booking->update([
                'total_amount' => $totalAmount,
            ]);
        });
    }
}
