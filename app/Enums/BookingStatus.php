<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum BookingStatus: string
{
    use HasValues;

    case Pending = 'pending';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
}
