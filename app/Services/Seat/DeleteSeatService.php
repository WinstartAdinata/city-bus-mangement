<?php

namespace App\Services\Seat;

use App\Models\SeatClass;

class DeleteSeatService
{
    public function execute(SeatClass $seat): bool
    {
        if ($seat->seats()->exists()) {
            return false;
        }

        return $seat->delete();
    }
}
