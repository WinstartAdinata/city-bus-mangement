<?php

namespace App\Services\Trip;

use App\Models\Trip;

class DeleteTripService
{
    public function execute(Trip $trip): bool
    {
        if ($trip->bookings()->exists()) {
            return false;
        }

        return $trip->delete();
    }
}
