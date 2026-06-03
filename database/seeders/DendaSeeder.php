<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Anggota;
use App\Models\Eksemplar;
use Carbon\Carbon;

class DendaSeeder extends Seeder
{
    public function run(): void
    {
        $anggota   = Anggota::all();
        $eksemplar = Eksemplar::all();

        if ($anggota->isEmpty() || $eksemplar->isEmpty()) return;

        $targetMonths = [10, 11, 12];
        $year = 2025; 

        foreach ($targetMonths as $month) {
            $totalTransactions = rand(5, 10); 

            for ($i = 0; $i < $totalTransactions; $i++) {
                $member = $anggota->random();
                $copy   = $eksemplar->random();

                $day = rand(1, 20); 
                $borrowDate = Carbon::createFromDate($year, $month, $day)->startOfDay();
                $dueDate = $borrowDate->copy()->addDays(7);

                // SKENARIO TELAT 1 - 5 Hari (Agar denda berkisar 1000 - 5000 saja)
                $lateDays = rand(1, 5); 
                $returnDate = $dueDate->copy()->addDays($lateDays);
                $fineAmount = $lateDays * 1000;

                Transaksi::create([
                    'id_anggota'           => $member->id_anggota,
                    'id_eksemplar'         => $copy->id_eksemplar,
                    'tanggal_peminjaman'   => $borrowDate,
                    'tanggal_jatuh_tempo'  => $dueDate,
                    'tanggal_pengembalian' => $returnDate,
                    'status'               => 'dikembalikan', // atau 'returned'
                    'denda'                => $fineAmount
                ]);
            }
        }
    }
}