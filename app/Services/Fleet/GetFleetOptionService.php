<?php

namespace App\Services\Fleet;

use App\Enums\BusBrand;
use App\Enums\BusColor;
use App\Models\BusType;
use App\Models\SeatClass;
use Illuminate\Support\Collection;

class GetFleetOptionService
{
    public function execute(): array
    {
        return [
            'busTypes' => BusType::orderBy('name')->get(),
            'seatClasses' => SeatClass::orderBy('name')->get(),
            'brands' => $this->options(BusBrand::values()),
            'colors' => $this->options(BusColor::values()),
        ];
    }

    private function options(array $names): Collection
    {
        return collect($names)
            ->sort()
            ->values()
            ->map(fn(string $name) => (object) ['id' => $name, 'name' => $name]);
    }
}
