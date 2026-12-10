<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum BusColor: string
{
    use HasValues;

    case White = 'White';
    case Black = 'Black';
    case Blue = 'Blue';
    case Red = 'Red';
    case Silver = 'Silver';
}
