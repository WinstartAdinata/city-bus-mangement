<?php

namespace App\Services\Trip;

use App\Models\Bus;
use App\Models\Route as BusRoute;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class UpdateTripService
{
    public function execute(Trip $trip, array $data): Trip
    {
        // Kursi penumpang milik bus lama, jadi bus tidak boleh diganti.
        if ((int) $data['bus_id'] !== (int) $trip->bus_id && $trip->bookings()->exists()) {
            throw ValidationException::withMessages([
                'bus_id' => __('messages.trip.bus_locked'),
            ]);
        }

        $route = BusRoute::with(['origin', 'destination'])
            ->findOrFail($data['route_id']);

        $bus = Bus::with('busType')
            ->findOrFail($data['bus_id']);

        $departureAt = Carbon::parse($data['departure_at']);
        $arrivalAt = Carbon::parse($data['arrival_at']);

        $trip->update([
            'departure_at' => $departureAt,
            'arrival_at' => $arrivalAt,
            'duration' => (int) $departureAt->diffInMinutes($arrivalAt),
            'route_id' => $route->id,
            'bus_id' => $bus->id,
            'origin_city_name' => $route->origin->name,
            'destination_city_name' => $route->destination->name,
            'bus_name' => $bus->name,
            'bus_type_name' => $bus->busType->name,
            'plate_number' => $bus->plate_number,
        ]);

        return $trip;
    }
}
