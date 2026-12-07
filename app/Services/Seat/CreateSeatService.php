<?php

namespace App\Services\Seat;

use App\Models\SeatClass;

class CreateSeatService
{
    public function execute(array $data): SeatClass
    {
        return SeatClass::create($data);
    }
}
