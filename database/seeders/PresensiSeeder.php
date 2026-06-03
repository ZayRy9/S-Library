<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Presensi;
use App\Models\Transaksi;
use Carbon\Carbon;

class PresensiSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ambil semua data transaksi peminjaman & pengembalian yang ada di DB
        $allTransaksi = Transaksi::all();

        // Koleksi untuk menampung presensi unik agar tidak double presensi di hari yang sama
        $presensiList = collect();

        foreach ($allTransaksi as $transaksi) {
            // Ambil tanggal & waktu peminjaman asli dari transaksi
            if ($transaksi->tanggal_peminjaman) {
                $tglPinjam = Carbon::parse($transaksi->tanggal_peminjaman);
                
                $presensiList->push([
                    'id_anggota'       => $transaksi->id_anggota,
                    'tanggal_presensi' => $tglPinjam->format('Y-m-d'),
                    'waktu_presensi'   => $tglPinjam->format('H:i:s'),
                ]);
            }

            // Ambil tanggal & waktu pengembalian asli dari transaksi (jika sudah dikembalikan)
            if ($transaksi->tanggal_pengembalian) {
                $tglKembali = Carbon::parse($transaksi->tanggal_pengembalian);
                
                $presensiList->push([
                    'id_anggota'       => $transaksi->id_anggota,
                    'tanggal_presensi' => $tglKembali->format('Y-m-d'),
                    'waktu_presensi'   => $tglKembali->format('H:i:s'),
                ]);
            }
        }

        // 2. Filter menggunakan unique() supaya jika siswa pinjam 2 buku bersamaan,
        // presensi kunjungannya hanya tercatat 1 kali di menit tersebut.
        $uniquePresensi = $presensiList->unique(function ($item) {
            return $item['id_anggota'] . $item['tanggal_presensi'] . $item['waktu_presensi'];
        });

        // 3. Masukkan data presensi riil ke database
        foreach ($uniquePresensi as $p) {
            Presensi::create([
                'id_anggota'       => $p['id_anggota'],
                'tanggal_presensi' => $p['tanggal_presensi'],
                'waktu_presensi'   => $p['waktu_presensi'],
            ]);
        }
    }
}