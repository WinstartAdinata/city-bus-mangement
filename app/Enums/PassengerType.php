<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum PassengerType: string
{
    use HasValues;

    case Adult = 'adult';
    case Child = 'child';
}
