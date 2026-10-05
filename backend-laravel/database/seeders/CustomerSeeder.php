<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'name' => 'Catur',
            'phone' => '081234567890',
            'id_number' => '5101010101010001',
        ]);

        Customer::create([
            'name' => 'Ayu',
            'phone' => '081234567891',
            'id_number' => '5101010101010002',
        ]);

        Customer::create([
            'name' => 'Made',
            'phone' => '081234567892',
            'id_number' => '5101010101010003',
        ]);
    }
}