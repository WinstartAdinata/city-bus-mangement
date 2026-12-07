<?php

namespace App\Services\Report;

use App\Enums\BookingStatus;
use App\Enums\PassengerType;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class GetReportListService
{
    public function execute(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $paid = fn(Builder $query) => $query->whereHas(
            'booking',
            fn(Builder $booking) => $booking->where('status', BookingStatus::Paid->value)
        );

        return Trip::query()
            ->select([
                'id',
                'trip_code',
                'bus_id',
                'bus_name',
                'bus_type_name',
                'origin_city_name',
                'destination_city_name',
                'departure_at',
                'arrival_at',
            ])
            ->whereHas('bookingPassengers', $paid)
            ->withCount([
                'bookingPassengers as tickets_count' => $paid,
                'bookingPassengers as adults_count' => fn(Builder $query) => $paid($query)
                    ->where('passenger_type', PassengerType::Adult->value),
                'bookingPassengers as children_count' => fn(Builder $query) => $paid($query)
                    ->where('passenger_type', PassengerType::Child->value),
            ])
            ->withSum(['bookingPassengers as revenue' => $paid], 'passenger_price')
            ->with([
                'bookings' => fn(Builder $query) => $query
                    ->select(['id', 'trip_id', 'book_code'])
                    ->where('status', BookingStatus::Paid->value)
                    ->orderBy('book_code'),
            ])
            ->when($filters['bus_id'] ?? null, fn(Builder $q, $v) => $q->where('bus_id', $v))
            ->when($filters['departure_from'] ?? null, fn(Builder $q, $v) => $q->whereDate('departure_at', '>=', $v))
            ->when($filters['departure_to'] ?? null, fn(Builder $q, $v) => $q->whereDate('departure_at', '<=', $v))
            ->when($filters['arrival_from'] ?? null, fn(Builder $q, $v) => $q->whereDate('arrival_at', '>=', $v))
            ->when($filters['arrival_to'] ?? null, fn(Builder $q, $v) => $q->whereDate('arrival_at', '<=', $v))
            ->orderByDesc('departure_at')
            ->paginate($perPage);
    }
}
