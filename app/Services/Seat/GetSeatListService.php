<?php

namespace App\Services\Seat;

use App\Models\Seat;
use App\Models\SeatClass;

class GetSeatListService
{
    public function execute()
    {
        return SeatClass::orderBy('id')
            ->paginate(5);
    }
}
