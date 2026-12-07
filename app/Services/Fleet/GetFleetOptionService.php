<?php

namespace App\Services\Fleet;

use App\Models\BusType;
use App\Models\SeatClass;

class GetFleetOptionService
{
    public function execute(): array
    {
        return [
            'busTypes' => BusType::orderBy('name')->get(),
            'seatTypes' => SeatClass::orderBy('name')->get(),
        ];
    }
}
