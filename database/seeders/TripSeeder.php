<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\City;
use App\Models\Route;
use App\Models\Trip;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::pluck('id', 'name');

        $buses = Bus::with('busType')->orderBy('bus_code')->get()->values();

        $trips = [
            ['TR0001', 'Jakarta', 'Surabaya', 0, 2, 8, 10],
            ['TR0002', 'Jakarta', 'Bandung', 1, 2, 9, 3],
            ['TR0003', 'Surabaya', 'Malang', 2, 2, 13, 2],
            ['TR0004', 'Jakarta', 'Yogyakarta', 0, 3, 20, 10],
        ];

        foreach ($trips as [$code, $from, $to, $busIndex, $days, $hour, $hours]) {
            $departure = now()->addDays($days)->setTime($hour, 0);

            $this->createTrip($cities, $buses, $code, $from, $to, $busIndex, $departure, $hours);
        }

        $monthly = [
            ['Jakarta', 'Surabaya', 0, 10, 6],
            ['Jakarta', 'Bandung', 1, 3, 14],
            ['Surabaya', 'Malang', 2, 2, 22],
        ];

        $number = 5;

        for ($month = 1; $month <= 12; $month++) {
            foreach ($monthly as [$from, $to, $busIndex, $hours, $day]) {
                $code = 'TR' . str_pad($number++, 4, '0', STR_PAD_LEFT);
                $departure = Carbon::create(2026, $month, $day, 8 + $busIndex * 2, 0);

                $this->createTrip($cities, $buses, $code, $from, $to, $busIndex, $departure, $hours);
            }
        }
    }

    private function createTrip($cities, $buses, string $code, string $from, string $to, int $busIndex, CarbonInterface $departure, int $hours): void
    {
        $route = Route::where('origin_city_id', $cities[$from])
            ->where('destination_city_id', $cities[$to])
            ->firstOrFail();

        $bus = $buses[$busIndex]
            ?? throw new \RuntimeException(
                "Bus urutan ke-{$busIndex} tidak ada. Jumlah bus di database: {$buses->count()}"
            );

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
                'arrival_at' => $departure->copy()->addHours($hours),
                'duration' => $hours * 60,
            ]
        );
    }
}
