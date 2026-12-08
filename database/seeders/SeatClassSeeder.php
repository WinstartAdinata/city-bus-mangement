<?php

namespace Database\Seeders;

use App\Models\SeatClass;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeatClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            ['name' => 'Standard', 'price' => 5000, 'child_discount_percent' => 50],
            ['name' => 'Executive', 'price' => 10000, 'child_discount_percent' => 50],
            ['name' => 'President', 'price' => 15000, 'child_discount_percent' => 30],
        ];
        foreach ($classes as $c) {
            SeatClass::firstOrCreate(['name' => $c['name']], $c);
        }
    }
}
