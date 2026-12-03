<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $methods = [
            ['name' => 'Cash', 'status' => true],
            ['name' => 'Bank BCA', 'status' => true],
            ['name' => 'Bank Mandiri', 'status' => true],
            ['name' => 'QRIS', 'status' => true],
            ['name' => 'GoPay', 'status' => false],
        ];
        foreach ($methods as $m) {
            PaymentMethod::firstOrCreate(['name' => $m['name']], $m);
        }
    }
}
