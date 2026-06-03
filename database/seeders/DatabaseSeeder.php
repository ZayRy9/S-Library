<?php

namespace Database\Seeders;

use App\Models\FonnteWa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan ini sangat penting karena Foreign Key!
        $this->call([
            AnggotaSeeder::class,
            BukuSeeder::class,
            PustakawanSeeder::class,
            TransaksiSeeder::class,
            PresensiSeeder::class,
            DendaSeeder::class,
            UserSeeder::class,
        ]);
        
        // Inject Token Fonnte ke tabel baru
        FonnteWa::create([
            'key' => 'token_fonnte',
            'value' => 'tBeSYRSKtJbazTqgT7p7'
        ]);
    }
}