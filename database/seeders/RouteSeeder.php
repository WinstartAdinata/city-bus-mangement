<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Route;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $city = City::pluck('id', 'name');
        $routes = [
            ['Jakarta', 'Surabaya', 780],
            ['Jakarta', 'Bandung', 150],
            ['Surabaya', 'Malang', 95],
            ['Jakarta', 'Yogyakarta', 560],
        ];
        foreach ($routes as [$from, $to, $km]) {
            Route::firstOrCreate(
                ['origin_city_id' => $city[$from], 'destination_city_id' => $city[$to]],
                ['distance_km' => $km]
            );
        }
    }
}
