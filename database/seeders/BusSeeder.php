<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\BusType;
use App\Models\Seat;
use App\Models\SeatClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = SeatClass::pluck('id', 'name');
        $types = BusType::pluck('id', 'name');

        $buses = [
            [
                'bus_code' => 'BUS001',
                'name' => 'Nusantara Jaya',
                'brand' => 'Mercedes-Benz',
                'type' => 'Besar',
                'color' => 'Biru',
                'plate_number' => 'B 1234 CD',
                'decks' => ['lower' => [8, 4]]
            ],
            [
                'bus_code' => 'BUS002',
                'name' => 'Sinar Jaya',
                'brand' => 'Scania',
                'type' => 'Double Decker',
                'color' => 'Merah',
                'plate_number' => 'B 5678 EF',
                'decks' => ['lower' => [6, 4], 'upper' => [3, 4]]
            ],
            [
                'bus_code' => 'BUS003',
                'name' => 'Dharma Trans',
                'brand' => 'Hino',
                'type' => 'Kecil',
                'color' => 'Putih',
                'plate_number' => 'B 9012 GH',
                'decks' => ['lower' => [5, 4]]
            ],
        ];

        foreach ($buses as $b) {
            $bus = Bus::firstOrCreate(['bus_code' => $b['bus_code']], [
                'name' => $b['name'],
                'brand' => $b['brand'],
                'bus_type_id' => $types[$b['type']],
                'color' => $b['color'],
                'plate_number' => $b['plate_number'],
            ]);

            if (!$bus->wasRecentlyCreated) {
                continue;
            }

            foreach ($b['decks'] as $deck => [$rows, $cols]) {
                $this->makeSeats($bus, $deck, $rows, $cols, $classes);
            }
        }
    }

    private function makeSeats(Bus $bus, string $deck, int $rows, int $cols, $classes): void
    {
        $prefix = $deck === 'upper' ? 'U' : '';

        for ($r = 1; $r <= $rows; $r++) {
            for ($c = 0; $c < $cols; $c++) {
                $class = $deck === 'lower'
                    ? ($r === 1 ? 'Presiden' : ($r <= 3 ? 'Executive' : 'Standard'))
                    : 'Standard';

                Seat::create([
                    'bus_id' => $bus->id,
                    'seat_class_id' => $classes[$class],
                    'seat_code' => $prefix . $r . chr(65 + $c),
                    'deck' => $deck,
                ]);
            }
        }
    }
}
