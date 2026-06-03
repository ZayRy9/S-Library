<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pustakawan;

class PustakawanSeeder extends Seeder
{
    public function run(): void
    {
        // Pustakawan Utama / Kepala
    Pustakawan::create([
        'nama_pustakawan' => 'Zainur Rofiq',
        'email'           => 'zryrofiq343@gmail.com',
        'jabatan'         => 'Kepala Perpustakaan',
    ]);

    // Staf Pustakawan
    Pustakawan::create([
        'nama_pustakawan' => 'Rizki Aziz',
        'email'           => 'cengis63@gmail.com',
        'jabatan'         => 'Pustakawan',
    ]);
    }
}