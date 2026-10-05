<?php

namespace Database\Seeders;

use App\Models\Motor;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    public function run(): void
    {
        Motor::create([
            'brand' => 'Honda',
            'name' => 'Honda Scoopy',
            'slug' => 'honda-scoopy',
            'cc' => 110,
            'transmission' => 'Automatic',
            'capacity' => 2,
            'price_per_day' => 75000,
            'image' => '/images/motor/honda-scoopy.jpg',
            'description' => 'Honda Scoopy yang nyaman dan cocok untuk perjalanan di sekitar Denpasar dan Bali.',
            'status' => true,
        ]);

        Motor::create([
            'brand' => 'Honda',
            'name' => 'Honda Vario 125',
            'slug' => 'honda-vario-125',
            'cc' => 125,
            'transmission' => 'Automatic',
            'capacity' => 2,
            'price_per_day' => 80000,
            'image' => '/images/motor/honda-vario-125.jpg',
            'description' => 'Honda Vario 125 dengan performa nyaman untuk perjalanan sehari-hari.',
            'status' => true,
        ]);

        Motor::create([
            'brand' => 'Honda',
            'name' => 'Honda Vario 160',
            'slug' => 'honda-vario-160',
            'cc' => 160,
            'transmission' => 'Automatic',
            'capacity' => 2,
            'price_per_day' => 100000,
            'image' => '/images/motor/honda-vario-160.jpg',
            'description' => 'Honda Vario 160 dengan performa lebih bertenaga untuk perjalanan di Bali.',
            'status' => true,
        ]);

        Motor::create([
            'brand' => 'Yamaha',
            'name' => 'Yamaha NMAX',
            'slug' => 'yamaha-nmax',
            'cc' => 155,
            'transmission' => 'Automatic',
            'capacity' => 2,
            'price_per_day' => 120000,
            'image' => '/images/motor/yamaha-nmax.jpg',
            'description' => 'Yamaha NMAX yang nyaman untuk perjalanan jarak dekat maupun jauh di Bali.',
            'status' => true,
        ]);
    }
}