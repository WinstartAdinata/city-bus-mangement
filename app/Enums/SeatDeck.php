<?php
namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum SeatDeck: string
{
    use HasValues;

    case Lower = 'lower';
    case Upper = 'upper';
}
