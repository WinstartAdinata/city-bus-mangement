<?php

namespace App\Services\Booking;

use App\Models\Booking;

class PrintBookingTicketService
{
    public function execute(Booking $booking): Booking
    {
        return $booking->load(['user', 'trip', 'paymentMethod', 'passengers']);
    }
}
