<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MotorSeeder::class,
            CustomerSeeder::class,
            BookingSeeder::class,
            SeoSettingSeeder::class,
        ]);
    }
}