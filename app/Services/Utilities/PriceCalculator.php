<?php

namespace App\Services\Utilities;

use App\Models\Route;
use App\Models\Seat;
use Carbon\Carbon;

class PriceCalculator
{
    public static function passengerType(Carbon $birth, Carbon $departure): string
    {
        return (int) $birth->diffInYears($departure) >= 17 ? 'adult' : 'child';
    }

    public static function price(Route $route, Seat $seat, string $type): int
    {
        $subtotal = $route->distance_km * config('system.price_per_km')
            + $seat->seatClass->price;
        $discount = $type === 'child'
            ? $subtotal * $seat->seatClass->child_discount_percent / 100
            : 0;

        return (int) round($subtotal - $discount);
    }
}
