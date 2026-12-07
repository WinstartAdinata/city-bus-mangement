<?php

namespace App\Services\Trip;

use App\Models\Trip;

class DeleteTripService
{
    public function execute(Trip $trip): void
    {
        $trip->delete();
    }
}
