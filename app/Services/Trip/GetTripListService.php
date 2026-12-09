<?php

namespace App\Services\Trip;

use App\Models\Trip;

class GetTripListService
{
    public function execute()
    {
        return Trip::with(['route.origin', 'route.destination', 'bus'])
            ->orderBy('id')
            ->paginate(5);
    }
}
