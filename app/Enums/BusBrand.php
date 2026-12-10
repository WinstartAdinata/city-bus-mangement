<?php

namespace App\Enums;

use App\Enums\Concerns\HasValues;

enum BusBrand: string
{
    use HasValues;

    case Toyota = 'Toyota';
    case Suzuki = 'Suzuki';
    case Honda = 'Honda';
    case Mitsubishi = 'Mitsubishi';
}
