<?php

namespace App\Services\Fleet;

use App\Models\Bus;

class GetFleetListService
{
    public function execute()
    {
        return Bus::with('busType')
            ->orderBy('bus_code', 'asc')
            ->paginate(5);
    }
}
