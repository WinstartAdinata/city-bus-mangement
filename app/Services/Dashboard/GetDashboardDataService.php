<?php

namespace App\Services\Dashboard;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\Bus;
use Illuminate\Support\Facades\DB;

class GetDashboardDataService
{
    public function execute(): array
    {
        return [
            'totalBuses' => Bus::count(),

            'totalBookings' => Booking::count(),

            'totalPassengers' => BookingPassenger::whereHas(
                'booking',
                fn($query) => $query->where('status', BookingStatus::Paid->value)
            )->count(),

            'totalRevenue' => Booking::where(
                'status',
                BookingStatus::Paid->value
            )->sum('total_amount'),

            'bookingTrend' => $this->getBookingTrend(),

            'bookingStatuses' => $this->getBookingStatuses(),

            'revenueByRoute' => $this->getRevenueByRoute(),
        ];
    }

    private function getBookingTrend()
    {
        return Booking::query()
            ->selectRaw("TO_CHAR(booked_at, 'YYYY-MM') as month")
            ->selectRaw('COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    private function getBookingStatuses()
    {
        return Booking::query()
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->get();
    }

    private function getRevenueByRoute()
    {
        return Booking::query()
            ->join('trips', 'bookings.trip_id', '=', 'trips.id')
            ->join('routes', 'trips.route_id', '=', 'routes.id')
            ->join('cities as origin', 'routes.origin_city_id', '=', 'origin.id')
            ->join('cities as destination', 'routes.destination_city_id', '=', 'destination.id')
            ->where('bookings.status', BookingStatus::Paid->value)
            ->selectRaw("
                origin.name as origin,
                destination.name as destination,
                SUM(bookings.total_amount) as revenue
            ")
            ->groupBy('origin.name', 'destination.name')
            ->orderByDesc('revenue')
            ->get();
    }
}
