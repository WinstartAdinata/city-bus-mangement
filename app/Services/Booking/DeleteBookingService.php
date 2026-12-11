<?php

namespace App\Services\Booking;

use App\Models\Booking;

class DeleteBookingService
{
    public function execute(Booking $booking): void
    {
        $booking->delete();
    }
}
