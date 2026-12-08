<?php

namespace Database\Seeders;

use App\Models\BusType;
use Illuminate\Database\Seeder;

class BusTypeSeeder extends Seeder
{
    public function run(): void
    {
        $busTypes = [
            [
                'name' => 'Small',
                'max_seat_lower' => 20,
                'max_seat_upper' => 0,
            ],
            [
                'name' => 'Big',
                'max_seat_lower' => 35,
                'max_seat_upper' => 0,
            ],
            [
                'name' => 'Double Decker',
                'max_seat_lower' => 25,
                'max_seat_upper' => 12,
            ],
        ];

        foreach ($busTypes as $busType) {
            BusType::updateOrCreate(
                ['name' => $busType['name']],
                [
                    'max_seat_lower' => $busType['max_seat_lower'],
                    'max_seat_upper' => $busType['max_seat_upper'],
                ]
            );
        }
    }
}
