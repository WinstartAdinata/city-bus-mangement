<?php

namespace App\Services\Report;

use App\Enums\BookingStatus;
use App\Enums\PassengerType;
use App\Models\Trip;

class GetReportDetailService
{
    public function execute(Trip $trip): array
    {
        $bookings = $trip->bookings()
            ->where('status', BookingStatus::Paid->value)
            ->with('passengers')
            ->orderBy('book_code')
            ->get();

        $passengers = $bookings->flatMap->passengers;

        return [
            'bookings' => $bookings,
            'adults' => $passengers->where('passenger_type', PassengerType::Adult)->count(),
            'children' => $passengers->where('passenger_type', PassengerType::Child)->count(),
            'revenue' => (int) $passengers->sum('passenger_price'),
        ];
    }
}
