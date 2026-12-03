<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\City;
use App\Models\Route;
use App\Models\Trip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $city = City::pluck('id', 'name');
        $trips = [
            ['TR0001', 'Jakarta', 'Surabaya', 'BUS001', 2, 8, 10],
            ['TR0002', 'Jakarta', 'Bandung', 'BUS002', 2, 9, 3],
            ['TR0003', 'Surabaya', 'Malang', 'BUS003', 2, 13, 2],
            ['TR0004', 'Jakarta', 'Yogyakarta', 'BUS001', 3, 20, 10],
        ];

        foreach ($trips as [$code, $from, $to, $busCode, $days, $hour, $hours]) {
            $route = Route::where('origin_city_id', $city[$from])
                ->where('destination_city_id', $city[$to])->firstOrFail();
            $bus = Bus::where('bus_code', $busCode)->firstOrFail();

            $departure = now()->addDays($days)->setTime($hour, 0);
            $arrival = $departure->copy()->addHours($hours);

            Trip::firstOrCreate(['trip_code' => $code], [
                'route_id' => $route->id,
                'bus_id' => $bus->id,
                'departure_at' => $departure,
                'arrival_at' => $arrival,
                'duration' => $hours * 60,
            ]);
        }
    }
}
