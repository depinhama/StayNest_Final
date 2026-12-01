<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            'WiFi',
            'AC',
            'Kamar Mandi Dalam',
            'Kamar Mandi Luar',
            'Kasur',
            'Lemari',
            'Meja Belajar',
            'Dapur Bersama',
            'Parkir Motor',
            'Parkir Mobil',
            'Laundry',
            'CCTV',
            'Keamanan 24 Jam',
            'Air Panas',
            'Listrik Token',
        ];

        foreach ($facilities as $name) {
            Facility::firstOrCreate(['name' => $name]);
        }
    }
}
