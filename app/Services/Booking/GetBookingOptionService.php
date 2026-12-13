<?php

namespace App\Services\Booking;

use App\Enums\Gender;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\PaymentMethod;
use App\Models\Trip;
use App\Services\Utilities\PriceCalculator;
use Illuminate\Support\Carbon;

class GetBookingOptionService
{
    public function execute(?Booking $booking = null): array
    {
        $trips = Trip::query()
            ->with(['route', 'bus.seats.seatClass', 'bookingPassengers' => fn($query) => $query->whereHas('booking', fn($bookingQuery) => $bookingQuery->where('status', '!=', BookingStatus::Cancelled->value))])
            // Saat edit, trip milik booking tetap tampil walau sudah berangkat.
            ->where(fn($query) => $query->where('departure_at', '>', now())
                ->when($booking, fn($query) => $query->orWhere('id', $booking->trip_id)))
            ->orderBy('departure_at')
            ->get()
            ->map(function (Trip $trip) use ($booking) {
                $takenIds = $trip->bookingPassengers
                    ->when($booking, fn($items) => $items->reject(fn($passenger) => $passenger->booking_id === $booking->id))
                    ->pluck('seat_id')->map(fn($id) => (string) $id)->all();

                return [
                    'id' => $trip->id,
                    'code' => $trip->trip_code,
                    'origin' => $trip->origin_city_name,
                    'destination' => $trip->destination_city_name,
                    'departure' => $trip->departure_at->format('d M Y H:i'),
                    'arrival' => $trip->arrival_at->format('d M Y H:i'),
                    'bus' => $trip->bus_name,
                    'departureDate' => $trip->departure_at->format('Y-m-d'),
                    'seats' => $trip->bus->seats->map(fn($seat) => [
                        'id' => $seat->id,
                        'code' => $seat->seat_code,
                        'row' => $seat->row_number,
                        'column' => $seat->column_number,
                        'deck' => $seat->deck->value,
                        'class' => $seat->seatClass->name,
                        // Rumus yang sama dengan saat disimpan.
                        'adultPrice' => PriceCalculator::price($trip->route, $seat, 'adult'),
                        'childPrice' => PriceCalculator::price($trip->route, $seat, 'child'),
                        'taken' => in_array((string) $seat->id, $takenIds, true),
                    ])->values()->all(),
                ];
            })->values();

        return [
            'trips' => $trips,
            'paymentMethods' => PaymentMethod::where('status', true)
                ->when($booking, fn($query) => $query->orWhere('id', $booking->payment_method_id))
                ->orderBy('name')
                ->get(),
            'bookingStatuses' => collect(BookingStatus::cases())->map(fn($status) => [
                'value' => $status->value,
                'label' => __('messages.booking.status_' . $status->value),
            ])->values(),
            'genders' => collect(Gender::cases())->map(fn($gender) => [
                'value' => $gender->value,
                'label' => __('messages.booking.gender_' . $gender->value),
            ])->values(),
            'initialPassengers' => $booking?->passengers->map(fn($passenger) => [
                'firstname' => $passenger->firstname,
                'lastname' => $passenger->lastname,
                'birth_date' => $passenger->birth_date->format('Y-m-d'),
                'phone' => $passenger->phone,
                'id_number' => $passenger->id_number,
                'gender' => $passenger->gender->value,
                'seat_id' => (string) $passenger->seat_id,
            ])->values()->all() ?? [[
                'firstname' => '', 'lastname' => '', 'birth_date' => '', 'phone' => '',
                'id_number' => '', 'gender' => '', 'seat_id' => '',
            ]],
        ];
    }
}
