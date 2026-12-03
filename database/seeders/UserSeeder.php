<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $userRole = Role::where('name', 'user')->first();

        User::firstOrCreate(
            ['username' => 'Johny'],
            [
                'firstname' => 'John',
                'lastname' => 'English',
                'email' => 'john@gmail.com',
                'password' => Hash::make('password'),
                'phone' => '08123457891',
                'address' => 'Groove Street 9 District 8',
                'role_id' => $adminRole->id
            ]
        );

        User::firstOrCreate(
            ['username' => 'Jacky'],
            [
                'firstname' => 'Jack',
                'lastname' => 'English',
                'email' => 'jack@gmail.com',
                'password' => Hash::make('password'),
                'phone' => '08123457891',
                'address' => 'Groove Street 9 District 8',
                'role_id' => $userRole->id
            ]
        );

        User::factory()->count(5)->create(['role_id' => $userRole->id]);
    }
}
