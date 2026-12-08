<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\PassengerType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'trip_code',
        'departure_at',
        'arrival_at',
        'duration',
        'route_id',
        'bus_id',
        'origin_city_name',
        'destination_city_name',
        'bus_name',
        'bus_type_name',
        'plate_number',
    ];

    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'arrival_at' => 'datetime',
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function bookingPassengers(): HasMany
    {
        return $this->hasMany(BookingPassenger::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeForReport(Builder $query): Builder
    {
        return $query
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
            ->whereHas('bookingPassengers', fn(Builder $q) => $q->paid())
            ->withCount([
                'bookingPassengers as tickets_count' => fn(Builder $q) => $q->paid(),
                'bookingPassengers as adults_count' => fn(Builder $q) => $q->paid()
                    ->where('passenger_type', PassengerType::Adult->value),
                'bookingPassengers as children_count' => fn(Builder $q) => $q->paid()
                    ->where('passenger_type', PassengerType::Child->value),
            ])
            ->withSum(['bookingPassengers as revenue' => fn(Builder $q) => $q->paid()], 'passenger_price')
            ->with([
                'bookings' => fn($q) => $q
                    ->select(['id', 'trip_id', 'book_code'])
                    ->where('status', BookingStatus::Paid->value)
                    ->orderBy('book_code'),
            ]);
    }

    public function scopeFilterReport(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['bus_id'] ?? null, fn(Builder $q, $v) => $q->where('bus_id', $v))
            ->when($filters['departure_from'] ?? null, fn(Builder $q, $v) => $q->whereDate('departure_at', '>=', $v))
            ->when($filters['departure_to'] ?? null, fn(Builder $q, $v) => $q->whereDate('departure_at', '<=', $v))
            ->when($filters['arrival_from'] ?? null, fn(Builder $q, $v) => $q->whereDate('arrival_at', '>=', $v))
            ->when($filters['arrival_to'] ?? null, fn(Builder $q, $v) => $q->whereDate('arrival_at', '<=', $v));
    }
}
