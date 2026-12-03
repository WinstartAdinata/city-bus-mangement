<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = [
        'trip_code',
        'route_id',
        'bus_id',
        'departure_at',
        'arrival_at',
        'duration_minutes',
    ];

    protected function casts(): array
    {
        return [
            'departure_at' => 'datetime',
            'arrival_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Trip $trip) {
            if ($trip->isDirty('bus_id')) {
                $bus = Bus::with('busType')->findOrFail($trip->bus_id);
                $trip->bus_name = $bus->name;
                $trip->bus_type_name = $bus->busType->name;
                $trip->plate_number = $bus->plate_number;
            }
            if ($trip->isDirty('route_id')) {
                $route = Route::with(['originCity', 'destinationCity'])->findOrFail($trip->route_id);
                $trip->origin_city_name = $route->originCity->name;
                $trip->destination_city_name = $route->destinationCity->name;
            }
        });
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function bookingPassengers(): HasMany
    {
        return $this->hasMany(BookingPassenger::class);
    }
}
