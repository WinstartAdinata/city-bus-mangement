<?php

namespace App\Services\Seat;

use App\Models\SeatClass;

class UpdateSeatService
{
    public function execute(SeatClass $seat, array $data): SeatClass
    {
        $seat->update($data);

        return $seat;
    }
}
