<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CitySeeder::class,
            BusTypeSeeder::class,
            SeatClassSeeder::class,
            PaymentMethodSeeder::class,
            BusSeeder::class,
            RouteSeeder::class,
            TripSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
