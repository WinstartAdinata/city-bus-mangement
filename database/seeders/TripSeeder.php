<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\City;
use App\Models\Route;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::pluck('id', 'name');

        $trips = [
            ['TR0001', 'Jakarta', 'Surabaya', 'BUS001', 2, 8, 10],
            ['TR0002', 'Jakarta', 'Bandung', 'BUS002', 2, 9, 3],
            ['TR0003', 'Surabaya', 'Malang', 'BUS003', 2, 13, 2],
            ['TR0004', 'Jakarta', 'Yogyakarta', 'BUS001', 3, 20, 10],
        ];

        foreach ($trips as [$code, $from, $to, $busCode, $days, $hour, $hours]) {
            $route = Route::where('origin_city_id', $cities[$from])
                ->where('destination_city_id', $cities[$to])
                ->firstOrFail();

            $bus = Bus::with('busType')
                ->where('bus_code', $busCode)
                ->firstOrFail();

            $departure = now()->addDays($days)->setTime($hour, 0);
            $arrival = $departure->copy()->addHours($hours);

            Trip::firstOrCreate(
                ['trip_code' => $code],
                [
                    'route_id' => $route->id,
                    'bus_id' => $bus->id,
                    'origin_city_name' => $from,
                    'destination_city_name' => $to,
                    'bus_name' => $bus->name,
                    'bus_type_name' => $bus->busType->name,
                    'plate_number' => $bus->plate_number,
                    'departure_at' => $departure,
                    'arrival_at' => $arrival,
                    'duration' => $hours * 60,
                ]
            );
        }
    }
}
