<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum SeatClass: string
{
    use HasValues;

    case Standard = 'standard';
    case Executive = 'executive';
    case President = 'president';
}
