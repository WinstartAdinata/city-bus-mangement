<?php

namespace App\Services\Trip;

use App\Models\Bus;
use App\Models\Route as BusRoute;

class GetTripOptionService
{
    public function execute(): array
    {
        $routes = BusRoute::with(['origin', 'destination'])
            ->orderBy('id')
            ->get()
            ->map(fn($route) => (object) [
                'id' => $route->id,
                'name' => $route->origin->name . ' - ' . $route->destination->name,
            ]);

        $buses = Bus::orderBy('name')
            ->get()
            ->map(fn($bus) => (object) [
                'id' => $bus->id,
                'name' => $bus->name . ' (' . $bus->plate_number . ')',
            ]);

        return [
            'routes' => $routes,
            'buses' => $buses,
        ];
    }
}
