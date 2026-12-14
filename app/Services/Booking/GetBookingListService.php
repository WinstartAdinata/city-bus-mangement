<?php

namespace App\Services\Booking;

use App\Models\Booking;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetBookingListService
{
    public function execute(): LengthAwarePaginator
    {
        return Booking::query()
            ->with(['user', 'trip', 'paymentMethod', 'passengers'])
            ->withCount('passengers')
            ->orderBy('book_code')
            ->paginate(5);
    }
}
