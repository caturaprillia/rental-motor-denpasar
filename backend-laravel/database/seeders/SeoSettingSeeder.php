<?php

namespace Database\Seeders;

use App\Models\SeoSetting;
use Illuminate\Database\Seeder;

class SeoSettingSeeder extends Seeder
{
    public function run(): void
    {
        SeoSetting::updateOrCreate(
            ['page' => 'home'],
            [
                'title' => 'Rental Motor Denpasar | Sewa Motor di Bali',
                'description' => 'Rental motor Denpasar untuk kebutuhan perjalanan di Bali. Temukan berbagai pilihan motor terawat dengan harga transparan dan proses booking yang mudah.',
                'og_title' => 'Rental Motor Denpasar',
                'og_description' => 'Sewa motor di Denpasar dengan harga transparan dan proses booking yang mudah.',
                'og_image' => '/images/hero-rental1.jpg',
            ]
        );

        SeoSetting::updateOrCreate(
            ['page' => 'motor'],
            [
                'title' => 'Daftar Motor | Rental Motor Denpasar',
                'description' => 'Lihat pilihan motor rental di Denpasar. Tersedia berbagai motor matic dengan harga rental terjangkau untuk kebutuhan perjalanan di Bali.',
                'og_title' => 'Daftar Motor Rental Denpasar',
                'og_description' => 'Temukan berbagai pilihan motor untuk disewa di Denpasar dan Bali.',
                'og_image' => '/images/hero-rental1.jpg',
            ]
        );
    }
}