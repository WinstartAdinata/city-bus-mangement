<?php

namespace App\Services\Trip;

use App\Models\Trip;

class GetTripListService
{
    public function execute()
    {
        return Trip::with(['route.origin', 'route.destination', 'bus'])
            ->orderByDesc('departure_at')
            ->paginate(5);
    }
}
