<?php

namespace Database\Seeders;

use App\Enums\BusBrand;
use App\Enums\BusColor;
use App\Enums\SeatDeck;
use App\Models\Bus;
use App\Models\BusType;
use App\Models\Seat;
use App\Models\SeatClass;
use App\Services\Utilities\CodeGenerator;
use App\Services\Utilities\PlateNumber;
use Illuminate\Database\Seeder;
use RuntimeException;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $classes = SeatClass::all()->keyBy('name');
        $types = BusType::pluck('id', 'name');

        $buses = [
            [
                'name' => 'Nusantara Jaya',
                'brand' => BusBrand::Mitsubishi->value,
                'type' => 'Big',
                'color' => BusColor::Blue->value,
                'plate_number' => 'B 1234 CD',
                'decks' => [
                    'lower' => [8, 4],
                ],
            ],
            [
                'name' => 'Sinar Jaya',
                'brand' => BusBrand::Toyota->value,
                'type' => 'Double Decker',
                'color' => BusColor::Red->value,
                'plate_number' => 'B 5678 EF',
                'decks' => [
                    'lower' => [6, 4],
                    'upper' => [3, 4],
                ],
            ],
            [
                'name' => 'Dharma Trans',
                'brand' => BusBrand::Suzuki->value,
                'type' => 'Small',
                'color' => BusColor::White->value,
                'plate_number' => 'B 9012 GH',
                'decks' => [
                    'lower' => [5, 4],
                ],
            ],
        ];

        foreach ($buses as $data) {
            if (!isset($types[$data['type']])) {
                throw new RuntimeException(
                    "Bus Type {$data['type']} was not found."
                );
            }

            $plateNumber = PlateNumber::validated($data['plate_number']);

            $bus = Bus::firstOrNew([
                'plate_number' => $plateNumber,
            ]);

            $isNew = !$bus->exists;

            $bus->fill([
                'bus_code' => $bus->bus_code
                    ?? CodeGenerator::temporary(),
                'name' => $data['name'],
                'brand' => $data['brand'],
                'bus_type_id' => $types[$data['type']],
                'color' => $data['color'],
            ]);

            $bus->save();

            $bus->update([
                'bus_code' => CodeGenerator::make('BU', $bus->id),
            ]);

            if (!$isNew) {
                continue;
            }

            foreach ($data['decks'] as $deck => [$rows, $columns]) {
                $this->makeSeats(
                    $bus,
                    $deck,
                    $rows,
                    $columns,
                    $classes
                );
            }
        }
    }

    private function makeSeats(
        Bus $bus,
        string $deck,
        int $rows,
        int $columns,
        $classes
    ): void {
        $seatDeck = $deck === 'upper'
            ? SeatDeck::Upper
            : SeatDeck::Lower;

        // L = Lower Deck, U = Upper Deck
        $prefix = $deck === 'upper' ? 'U' : 'L';

        for ($row = 1; $row <= $rows; $row++) {
            for ($column = 1; $column <= $columns; $column++) {
                $className = match (true) {
                    $deck === 'lower' && $row === 1 => 'President',
                    $deck === 'lower' && $row <= 3 => 'Executive',
                    default => 'Standard',
                };

                if (!isset($classes[$className])) {
                    throw new RuntimeException(
                        "Seat Type {$className} was not found."
                    );
                }

                $class = $classes[$className];

                Seat::create([
                    'bus_id' => $bus->id,
                    'seat_code' => "{$prefix}-R{$row}C{$column}",
                    'deck' => $seatDeck,
                    'row_number' => $row,
                    'column_number' => $column,
                    'seat_class_id' => $class->id,
                    'price' => $class->price,
                ]);
            }
        }
    }
}
