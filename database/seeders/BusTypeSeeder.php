<?php

namespace Database\Seeders;

use App\Models\BusType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Small', 'max_seat_lower' => 20, 'max_seat_upper' => 0],
            ['name' => 'Big', 'max_seat_lower' => 35, 'max_seat_upper' => 0],
            ['name' => 'Double Decker', 'max_seat_lower' => 25, 'max_seat_upper' => 12],
        ];
        foreach ($types as $t) {
            BusType::firstOrCreate(['name' => $t['name']], $t);
        }
    }
}
