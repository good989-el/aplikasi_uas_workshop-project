<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Workshop;

class WorkshopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // updateOrCreate supaya aman dijalankan berkali-kali tanpa duplikat data
        Workshop::updateOrCreate(
            ['pembicara' => 'Eldorado Sinaga'],
            [
                'tema'          => 'Mengevaluasi Perkembangan Teknologi Di era modern ini',
                'lokasi'        => 'Online / Zoom Meeting',
                'tanggal'       => '2026-07-15',
                'penyelenggara' => 'Workshop IT',
                'gambar'        => 'asset/image/Eldorado_Sinaga.jpeg',
            ]
        );
    }
}