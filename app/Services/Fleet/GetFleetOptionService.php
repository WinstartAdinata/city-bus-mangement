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
            'seatClasses' => SeatClass::orderBy('name')->get(),
            'brands' => [
                (object) ['id' => 1, 'name' => 'Toyota'],
                (object) ['id' => 2, 'name' => 'Suzuki'],
                (object) ['id' => 3, 'name' => 'Honda'],
            ],

            'colors' => [
                (object) ['id' => 1, 'name' => 'White'],
                (object) ['id' => 2, 'name' => 'Black'],
                (object) ['id' => 3, 'name' => 'Blue'],
                (object) ['id' => 4, 'name' => 'Red'],
                (object) ['id' => 5, 'name' => 'Silver'],
            ],
        ];
    }
}
