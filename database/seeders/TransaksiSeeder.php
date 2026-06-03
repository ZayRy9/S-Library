<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Eksemplar;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        // =========================================================================
        // DATA 1: TRANSAKSI PEMINJAMAN YANG DIBAWA PULANG (Jumlah otomatis 1)
        // =========================================================================
        $dibawaPulang = [
            ['nama' => 'Nurul Khofifah', 'buku' => 'Gaza I\'m Coming', 'pinjam' => '2025-08-04', 'kembali' => '2025-08-11', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Silent Love', 'pinjam' => '2025-08-07', 'kembali' => '2025-08-08', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-08-07', 'kembali' => '2025-08-08', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Hikmatul H', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-14', 'kembali' => '2025-08-15', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Hikmatul H', 'buku' => 'Fiqih Muamalah', 'pinjam' => '2025-08-14', 'kembali' => '2025-08-14', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Hikmatul H', 'buku' => 'Al Qur\'an Cermin Kehidupan', 'pinjam' => '2025-08-14', 'kembali' => '2025-08-14', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Kharisma Kamal', 'buku' => 'We Dont It', 'pinjam' => '2025-08-16', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Kharisma Kamal', 'buku' => 'Kamus Bahasa Inggris', 'pinjam' => '2025-08-16', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Zoom', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-27', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Naely Maghfiroh', 'buku' => 'Al Quran Hadits Kelas XII', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-21', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Naely Maghfiroh', 'buku' => 'Ulumul Qur\'an', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-27', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Citra Oktifany', 'buku' => 'Silent Love', 'pinjam' => '2025-08-25', 'kembali' => '2025-09-03', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Citra Oktifany', 'buku' => 'We Dont It', 'pinjam' => '2025-08-25', 'kembali' => '2025-09-03', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Rofiq Muslim M', 'buku' => 'Gaza I\'m Coming', 'pinjam' => '2025-08-30', 'kembali' => '2025-09-06', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Rofiq Muslim M', 'buku' => 'Bunyi Bahasa', 'pinjam' => '2025-08-30', 'kembali' => '2025-09-06', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Ahmad Muzakki', 'buku' => 'Teknik Menghafal Al-Qur\'an', 'pinjam' => '2025-09-03', 'kembali' => '2025-09-10', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Ahmad Muzakki', 'buku' => 'Zoom', 'pinjam' => '2025-09-03', 'kembali' => '2025-09-04', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Ahmad Muzakki', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-09-03', 'kembali' => '2025-09-04', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Anwar Ibrahim', 'buku' => 'Fiqih Kesehatan', 'pinjam' => '2025-09-11', 'kembali' => '2025-09-18', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Dian Atmi M', 'buku' => 'Akhlak Muslim', 'pinjam' => '2025-09-12', 'kembali' => '2025-09-19', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Bunyi Bahasa', 'pinjam' => '2025-09-17', 'kembali' => '2025-09-24', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-09-17', 'kembali' => '2025-09-24', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Wisnu Ginanjar', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-09-23', 'kembali' => '2025-09-30', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Wisnu Ginanjar', 'buku' => 'Zoom', 'pinjam' => '2025-09-23', 'kembali' => '2025-09-30', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Zalfa Nafisa', 'buku' => 'Silent Love', 'pinjam' => '2025-09-28', 'kembali' => '2025-10-02', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Zalfa Nafisa', 'buku' => 'Zoom', 'pinjam' => '2025-09-28', 'kembali' => '2025-10-02', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Qonita Zahro', 'buku' => 'Fiqih Muamalah', 'pinjam' => '2025-09-30', 'kembali' => '2025-10-05', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Qonita Zahro', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-09-30', 'kembali' => '2025-10-01', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Qonita Zahro', 'buku' => 'We Dont It', 'pinjam' => '2025-09-30', 'kembali' => '2025-10-05', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Gaza I\'m Coming', 'pinjam' => '2025-10-07', 'kembali' => '2025-10-14', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Malika Shofi', 'buku' => 'Bahasa Indonesia Kelas X', 'pinjam' => '2025-10-07', 'kembali' => '2025-10-08', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Nurul Khofifah', 'buku' => 'Hidup adalah Perjuangan', 'pinjam' => '2025-10-13', 'kembali' => '2025-10-20', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Nurul Khofifah', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-10-13', 'kembali' => '2025-10-24', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Nurul Khofifah', 'buku' => 'Akhlak Muslim', 'pinjam' => '2025-10-13', 'kembali' => '2025-10-20', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 1],
        ];

        $this->seedTransaksiPeminjaman($dibawaPulang, true);

        // =========================================================================
        // DATA 2: PEMINJAMAN DI TEMPAT / KELAS (DENGAN JUMLAH DINAMIS)
        // =========================================================================
        $tanpaDibawaPulang = [
            ['nama' => 'Maryam', 'buku' => 'Ensiklopedi Sains dan Kehidupan', 'pinjam' => '2025-07-19', 'kembali' => '2025-07-19', 'jam_pinjam' => '5', 'jam_kembali' => '10', 'jumlah' => 1],
            ['nama' => 'Tio', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-07-19', 'kembali' => '2025-07-19', 'jam_pinjam' => '5', 'jam_kembali' => '10', 'jumlah' => 10],
            ['nama' => 'Maryam', 'buku' => 'Akidah Akhlak Kelas XII', 'pinjam' => '2025-07-19', 'kembali' => '2025-07-19', 'jam_pinjam' => '10', 'jam_kembali' => '3', 'jumlah' => 10], 
            ['nama' => 'Farih', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '1', 'jam_kembali' => '3', 'jumlah' => 7],
            ['nama' => 'Lubab', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '6', 'jam_kembali' => '8', 'jumlah' => 20],
            ['nama' => 'Fatimah', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '1', 'jam_kembali' => '8', 'jumlah' => 16],
            ['nama' => 'Puja', 'buku' => 'Look Ahead 3', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 13],
            ['nama' => 'Farhan', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '9', 'jam_kembali' => '9', 'jumlah' => 11],
            ['nama' => 'Sofi', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '3', 'jam_kembali' => '3', 'jumlah' => 14],
            ['nama' => 'Anisa', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-07-21', 'kembali' => '2025-07-21', 'jam_pinjam' => '6', 'jam_kembali' => '6', 'jumlah' => 14],
            ['nama' => 'Farhan', 'buku' => 'Akidah Akhlak Kelas XII', 'pinjam' => '2025-07-25', 'kembali' => '2025-07-25', 'jam_pinjam' => '3', 'jam_kembali' => '6', 'jumlah' => 16],
            ['nama' => 'Alila', 'buku' => 'Look Ahead 3', 'pinjam' => '2025-07-25', 'kembali' => '2025-07-25', 'jam_pinjam' => '5', 'jam_kembali' => '8', 'jumlah' => 11],
            ['nama' => 'Ulin', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '3', 'jam_kembali' => '8', 'jumlah' => 7],
            ['nama' => 'Nita', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '5', 'jam_kembali' => '8', 'jumlah' => 10],
            ['nama' => 'Ngismatul', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '5', 'jam_kembali' => '3', 'jumlah' => 10],
            ['nama' => 'Indah', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '1', 'jam_kembali' => '5', 'jumlah' => 8],
            ['nama' => 'Zahro', 'buku' => 'Sejarah Kebudayaan Islam Kelas XII', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '3', 'jam_kembali' => '8', 'jumlah' => 12],
            ['nama' => 'Naeli', 'buku' => 'Akidah Akhlak Kelas XII', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '1', 'jam_kembali' => '1', 'jumlah' => 1],
            ['nama' => 'Lubab', 'buku' => 'Bahasa Arab Kelas XII', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '7', 'jam_kembali' => '8', 'jumlah' => 15],
            ['nama' => 'Zamal', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-07-26', 'kembali' => '2025-07-26', 'jam_pinjam' => '5', 'jam_kembali' => '8', 'jumlah' => 10],
            ['nama' => 'Shofi', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-07-31', 'kembali' => '2025-07-31', 'jam_pinjam' => '3', 'jam_kembali' => '3', 'jumlah' => 1],
            ['nama' => 'Reza', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-07-31', 'kembali' => '2025-07-31', 'jam_pinjam' => '3-4', 'jam_kembali' => '4', 'jumlah' => 16],
            ['nama' => 'Lukman', 'buku' => 'Sejarah Kebudayaan Islam Kelas XII', 'pinjam' => '2025-07-31', 'kembali' => '2025-07-31', 'jam_pinjam' => '7-8', 'jam_kembali' => '2', 'jumlah' => 15],
            ['nama' => 'Nurul', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-01', 'kembali' => '2025-08-01', 'jam_pinjam' => '1', 'jam_kembali' => '3', 'jumlah' => 9],
            ['nama' => 'Anisa', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-01', 'kembali' => '2025-08-01', 'jam_pinjam' => '2', 'jam_kembali' => '5', 'jumlah' => 7],
            ['nama' => 'Reza', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-08-02', 'kembali' => '2025-08-02', 'jam_pinjam' => '3-4', 'jam_kembali' => '8-9', 'jumlah' => 8],
            ['nama' => 'Reza', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-08-02', 'kembali' => '2025-08-02', 'jam_pinjam' => '2', 'jam_kembali' => '9', 'jumlah' => 10],
            ['nama' => 'Nuha', 'buku' => 'Sejarah Kebudayaan Islam Kelas XII', 'pinjam' => '2025-08-04', 'kembali' => '2025-08-04', 'jam_pinjam' => '3', 'jam_kembali' => '10', 'jumlah' => 12],
            ['nama' => 'Shofi', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-08-21', 'kembali' => '2025-08-21', 'jam_pinjam' => '3', 'jam_kembali' => '10', 'jumlah' => 1],
            ['nama' => 'Muhammad Annasyulloh', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-10', 'kembali' => '2025-08-10', 'jam_pinjam' => '7', 'jam_kembali' => '3-4', 'jumlah' => 10],
            ['nama' => 'Rohmatun n', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-10', 'kembali' => '2025-08-10', 'jam_pinjam' => '7', 'jam_kembali' => '3', 'jumlah' => 1],
            ['nama' => 'Tabi\'atin Nafila', 'buku' => 'Pathway to English For SMA/MA Grade X', 'pinjam' => '2025-08-10', 'kembali' => '2025-08-10', 'jam_pinjam' => '8-10', 'jam_kembali' => '11', 'jumlah' => 16],
            ['nama' => 'Anis', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-10', 'kembali' => '2025-08-10', 'jam_pinjam' => '10-11', 'jam_kembali' => '12', 'jumlah' => 10],
            ['nama' => 'Rafil Alfiaris', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '3-4', 'jam_kembali' => '9', 'jumlah' => 12],
            ['nama' => 'Nasiatus Sa\'diyah', 'buku' => 'Sosiologi untuk SMA Kelas X', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '3', 'jam_kembali' => '11', 'jumlah' => 1],
            ['nama' => 'Fahmi Z. A', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '3', 'jam_kembali' => '9', 'jumlah' => 2],
            ['nama' => 'Affatul Azizah', 'buku' => 'Fiqih Kelas XII', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '5', 'jam_kembali' => '8-9', 'jumlah' => 1],
            ['nama' => 'Huraini khn', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '5-9', 'jam_kembali' => '10', 'jumlah' => 13],
            ['nama' => 'Rohmatun N', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '6-7', 'jam_kembali' => '10-11', 'jumlah' => 19],
            ['nama' => 'Andri Nugrah', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '8', 'jam_kembali' => '1-2', 'jumlah' => 1],
            ['nama' => 'Ghina Fahristu R', 'buku' => 'Fiqih Kelas XII', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '8-9', 'jam_kembali' => '7-8', 'jumlah' => 15],
            ['nama' => 'Salma', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '8-9', 'jam_kembali' => '3-4', 'jumlah' => 5],
            ['nama' => 'Ulfa', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-11', 'kembali' => '2025-08-11', 'jam_pinjam' => '10-11', 'jam_kembali' => '1-2', 'jumlah' => 18],
            ['nama' => 'Anis', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-12', 'kembali' => '2025-08-12', 'jam_pinjam' => '1-2', 'jam_kembali' => '7-8', 'jumlah' => 18],
            ['nama' => 'Wahyu', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-08-12', 'kembali' => '2025-08-12', 'jam_pinjam' => '1-3', 'jam_kembali' => '9-10', 'jumlah' => 22],
            ['nama' => 'Laily', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-12', 'kembali' => '2025-08-12', 'jam_pinjam' => '3-4', 'jam_kembali' => '7-8', 'jumlah' => 15],
            ['nama' => 'Anis', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-08-12', 'kembali' => '2025-08-12', 'jam_pinjam' => '1-2', 'jam_kembali' => '1-3', 'jumlah' => 10],
            ['nama' => 'Tahilatin Nafila', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-12', 'kembali' => '2025-08-12', 'jam_pinjam' => '5', 'jam_kembali' => '5-6', 'jumlah' => 3],
            ['nama' => 'Luthfial', 'buku' => 'Sosiologi untuk SMA Kelas X', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '1-3', 'jam_kembali' => '9', 'jumlah' => 20],
            ['nama' => 'Lutfi', 'buku' => 'Al-Qur\'an Hadits Kelas XI', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '4-5', 'jam_kembali' => '6-7', 'jumlah' => 5],
            ['nama' => 'Huda', 'buku' => 'Sosiologi untuk SMA Kelas X', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '1-3', 'jam_kembali' => '11', 'jumlah' => 20],
            ['nama' => 'Sofi', 'buku' => 'Al Quran Hadits Kelas X', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '5-6', 'jam_kembali' => '4', 'jumlah' => 15],
            ['nama' => 'Tahilatin Nafila', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '5', 'jam_kembali' => '3-4', 'jumlah' => 3],
            ['nama' => 'Lalfa', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '5-6', 'jam_kembali' => '3-4', 'jumlah' => 17],
            ['nama' => 'Salma', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-08-13', 'kembali' => '2025-08-13', 'jam_pinjam' => '8-10', 'jam_kembali' => '3-4', 'jumlah' => 10],
            ['nama' => 'Winda', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '1-2', 'jam_kembali' => '5-9', 'jumlah' => 23],
            ['nama' => 'Andri', 'buku' => 'Al Quran Hadits Kelas X', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '3-4', 'jam_kembali' => '5-9', 'jumlah' => 14],
            ['nama' => 'Tofa', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '1-4', 'jam_kembali' => '8-9', 'jumlah' => 10],
            ['nama' => 'Layla N.Z', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '5-9', 'jam_kembali' => '9-10', 'jumlah' => 11],
            ['nama' => 'Rohmatun N', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '6-7', 'jam_kembali' => '1-2', 'jumlah' => 20],
            ['nama' => 'Hamdun F', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '8-9', 'jam_kembali' => '5-6', 'jumlah' => 2],
            ['nama' => 'Ainul', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '8-9', 'jam_kembali' => '8-9', 'jumlah' => 9],
            ['nama' => 'Lukman', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-18', 'kembali' => '2025-08-18', 'jam_pinjam' => '9-10', 'jam_kembali' => '3-4', 'jumlah' => 10],
            ['nama' => 'Risma', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-19', 'kembali' => '2025-08-19', 'jam_pinjam' => '1-3', 'jam_kembali' => '4', 'jumlah' => 24],
            ['nama' => 'Razita', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-08-19', 'kembali' => '2025-08-19', 'jam_pinjam' => '2', 'jam_kembali' => '10', 'jumlah' => 13],
            ['nama' => 'Mirza', 'buku' => 'Akidah Akhlak Kelas XII', 'pinjam' => '2025-08-19', 'kembali' => '2025-08-19', 'jam_pinjam' => '6-7', 'jam_kembali' => '7', 'jumlah' => 18],
            ['nama' => 'Afifatul Azizah', 'buku' => 'Al Quran Hadits Kelas XII', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '3-4', 'jam_kembali' => '7', 'jumlah' => 20],
            ['nama' => 'Tabi\'atin Nafila', 'buku' => 'Al Quran Hadits Kelas X', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '3-4', 'jam_kembali' => '7', 'jumlah' => 18],
            ['nama' => 'Lutfi Azizah', 'buku' => 'Al Quran Hadits Kelas XI', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '5', 'jam_kembali' => '7', 'jumlah' => 2],
            ['nama' => 'Andri', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '5', 'jam_kembali' => '10', 'jumlah' => 15],
            ['nama' => 'Rohmatun N', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '10', 'jam_kembali' => '8-9', 'jumlah' => 18],
            ['nama' => 'Suci Amelia', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '8', 'jam_kembali' => '10', 'jumlah' => 15],
            ['nama' => 'Muhammad Annasruilah', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '8', 'jam_kembali' => '1', 'jumlah' => 12],
            ['nama' => 'Muhammad Bahrul Ulum', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '8-9', 'jam_kembali' => '1', 'jumlah' => 15],
            ['nama' => 'Miftahul Huda', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-08-20', 'kembali' => '2025-08-20', 'jam_pinjam' => '9', 'jam_kembali' => '10', 'jumlah' => 13],
            ['nama' => 'A Lutfi H', 'buku' => 'Bahasa Arab Kelas XII', 'pinjam' => '2025-08-22', 'kembali' => '2025-08-22', 'jam_pinjam' => '1', 'jam_kembali' => '3', 'jumlah' => 3],
            ['nama' => 'Aisyah Febriznki', 'buku' => 'Bahasa Arab Kelas XII', 'pinjam' => '2025-08-22', 'kembali' => '2025-08-22', 'jam_pinjam' => '1', 'jam_kembali' => '10', 'jumlah' => 1],
            ['nama' => 'Ika Nurlaela', 'buku' => 'Bahasa Arab Kelas XII', 'pinjam' => '2025-08-22', 'kembali' => '2025-08-22', 'jam_pinjam' => '4', 'jam_kembali' => '1', 'jumlah' => 19],
            ['nama' => 'Fahmi Nu\'ma a', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-08-22', 'kembali' => '2025-08-22', 'jam_pinjam' => '4', 'jam_kembali' => '7', 'jumlah' => 1],
            ['nama' => 'Tabi\'atin Nafila', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '1-2', 'jam_kembali' => '7-8', 'jumlah' => 3],
            ['nama' => 'Miftahul Ulum', 'buku' => 'Bahasa Arab Kelas XII', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '1-2', 'jam_kembali' => '8-9', 'jumlah' => 13],
            ['nama' => 'Ahmad Lutfi H', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '10', 'jumlah' => 3],
            ['nama' => 'Astria Prima R', 'buku' => 'Al Quran Hadits Kelas XI', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '1', 'jumlah' => 5],
            ['nama' => 'Nafis', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 18],
            ['nama' => 'Syahrul Anam', 'buku' => 'Sosiologi untuk SMA Kelas XII', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '5-6', 'jam_kembali' => '10', 'jumlah' => 15],
            ['nama' => 'Winda Wulansari', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '8', 'jam_kembali' => '2', 'jumlah' => 16],
            ['nama' => 'Sufi', 'buku' => 'Akidah Akhlak Kelas XII', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '1', 'jam_kembali' => '6', 'jumlah' => 1],
            ['nama' => 'Lubna Malicha', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '2', 'jam_kembali' => '5-6', 'jumlah' => 1],
            ['nama' => 'Wingu', 'buku' => 'Fiqih', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '8-9', 'jumlah' => 1],
            ['nama' => 'Sunngatu', 'buku' => 'Fiqih', 'pinjam' => '2025-08-23', 'kembali' => '2025-08-23', 'jam_pinjam' => '5', 'jam_kembali' => '9-10', 'jumlah' => 1],
            ['nama' => 'Muhammad Ikhsan', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '1', 'jam_kembali' => '9', 'jumlah' => 16],
            ['nama' => 'Ika Nurlaela', 'buku' => 'Sosiologi untuk SMA Kelas XII', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '5-6', 'jam_kembali' => '1-2', 'jumlah' => 13],
            ['nama' => 'Suci Amelia A', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '6', 'jam_kembali' => '3-4', 'jumlah' => 1],
            ['nama' => 'Nuraini K.', 'buku' => 'Fiqih Untuk MA Kelas XI', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '5-6', 'jam_kembali' => '6', 'jumlah' => 13],
            ['nama' => 'Lubna Malicha', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '3', 'jam_kembali' => '8-9', 'jumlah' => 20],
            ['nama' => 'Syahrul Anam', 'buku' => 'Sejarah Kebudayaan Islam Kelas XII', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '8-9', 'jam_kembali' => '1', 'jumlah' => 15],
            ['nama' => 'Dea', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '8-9', 'jam_kembali' => '1-2', 'jumlah' => 15],
            ['nama' => 'Lukman', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-08-25', 'kembali' => '2025-08-25', 'jam_pinjam' => '10-11', 'jam_kembali' => '1-2', 'jumlah' => 7],
            ['nama' => 'A Lutfi Hasan', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-08-26', 'kembali' => '2025-08-26', 'jam_pinjam' => '1', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Muhammaf Annasrulloh', 'buku' => 'Fiqih Untuk MA Kelas XI', 'pinjam' => '2025-08-26', 'kembali' => '2025-08-26', 'jam_pinjam' => '3-4', 'jam_kembali' => '3-4', 'jumlah' => 12],
            ['nama' => 'Fahim Nuina a', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-26', 'kembali' => '2025-08-26', 'jam_pinjam' => '3', 'jam_kembali' => '1', 'jumlah' => 1],
            ['nama' => 'Durrotun Najibah', 'buku' => 'Akidah Akhlak Kelas X', 'pinjam' => '2025-08-26', 'kembali' => '2025-08-26', 'jam_pinjam' => '6-7', 'jam_kembali' => '3', 'jumlah' => 16],
            ['nama' => 'Nida', 'buku' => 'Bahasa Indonesia untuk SMA Kelas X', 'pinjam' => '2025-08-26', 'kembali' => '2025-08-26', 'jam_pinjam' => '1', 'jam_kembali' => '5', 'jumlah' => 3],
            ['nama' => 'Naely', 'buku' => 'Kimia untuk Kelas XI', 'pinjam' => '2025-08-26', 'kembali' => '2025-08-26', 'jam_pinjam' => '3', 'jam_kembali' => '2', 'jumlah' => 7],
            ['nama' => 'Suci Amelia A', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-08-27', 'kembali' => '2025-08-27', 'jam_pinjam' => '1', 'jam_kembali' => '1', 'jumlah' => 1],
            ['nama' => 'Winda Wulansari', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-08-27', 'kembali' => '2025-08-27', 'jam_pinjam' => '1', 'jam_kembali' => '2', 'jumlah' => 13],
            ['nama' => 'Anis Mahmudah', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-08-27', 'kembali' => '2025-08-27', 'jam_pinjam' => '1-2', 'jam_kembali' => '1', 'jumlah' => 8],
            ['nama' => 'Tabi\'atin Nafila', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-08-27', 'kembali' => '2025-08-27', 'jam_pinjam' => '3-4', 'jam_kembali' => '3', 'jumlah' => 15],
            ['nama' => 'Lutfi Aulia W', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-08-27', 'kembali' => '2025-08-27', 'jam_pinjam' => '3-4', 'jam_kembali' => '10', 'jumlah' => 1],
            ['nama' => 'Nailatul M', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-08-27', 'kembali' => '2025-08-27', 'jam_pinjam' => '3-4', 'jam_kembali' => '1', 'jumlah' => 1],
            ['nama' => 'Karisma', 'buku' => 'Sains Biologi 1', 'pinjam' => '2025-08-28', 'kembali' => '2025-08-28', 'jam_pinjam' => '2', 'jam_kembali' => '5', 'jumlah' => 1],
            ['nama' => 'Sofi', 'buku' => 'Romawi Kuno', 'pinjam' => '2025-08-30', 'kembali' => '2025-08-30', 'jam_pinjam' => '3', 'jam_kembali' => '7', 'jumlah' => 6],
            ['nama' => 'Nisa', 'buku' => 'Sains Biologi 1', 'pinjam' => '2025-09-03', 'kembali' => '2025-09-03', 'jam_pinjam' => '1', 'jam_kembali' => '7', 'jumlah' => 1],
            ['nama' => 'Ibnu', 'buku' => 'Bahasa Arab Kelas XII', 'pinjam' => '2025-09-08', 'kembali' => '2025-09-08', 'jam_pinjam' => '2', 'jam_kembali' => '1', 'jumlah' => 10],
            ['nama' => 'Nida', 'buku' => 'Sains Biologi 1', 'pinjam' => '2025-09-10', 'kembali' => '2025-09-10', 'jam_pinjam' => '1', 'jam_kembali' => '6', 'jumlah' => 1],
            ['nama' => 'Akbar', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-09-10', 'kembali' => '2025-09-10', 'jam_pinjam' => '3', 'jam_kembali' => '9', 'jumlah' => 12],
            ['nama' => 'Gisna', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-09-18', 'kembali' => '2025-09-18', 'jam_pinjam' => '10', 'jam_kembali' => '10', 'jumlah' => 2],
            ['nama' => 'Nida Ratna', 'buku' => 'Bahasa Arab Kelas XI', 'pinjam' => '2025-09-24', 'kembali' => '2025-09-24', 'jam_pinjam' => '1', 'jam_kembali' => '11', 'jumlah' => 10],
            ['nama' => 'Endya', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-09-24', 'kembali' => '2025-09-24', 'jam_pinjam' => '1', 'jam_kembali' => '7', 'jumlah' => 5],
            ['nama' => 'Fikri Haykal', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-09-24', 'kembali' => '2025-09-24', 'jam_pinjam' => '5', 'jam_kembali' => '11', 'jumlah' => 10],
            ['nama' => 'Sofi', 'buku' => 'Al Quran Hadits Kelas X', 'pinjam' => '2025-09-24', 'kembali' => '2025-09-24', 'jam_pinjam' => '7', 'jam_kembali' => '7', 'jumlah' => 11],
            ['nama' => 'Malika Shofi', 'buku' => 'Biologi untuk SMA Kelas X', 'pinjam' => '2025-09-30', 'kembali' => '2025-09-30', 'jam_pinjam' => '2', 'jam_kembali' => '10', 'jumlah' => 1],
            ['nama' => 'Naely', 'buku' => 'Pathway to English For SMA/MA Grade X', 'pinjam' => '2025-10-01', 'kembali' => '2025-10-01', 'jam_pinjam' => '1', 'jam_kembali' => '4', 'jumlah' => 1],
            ['nama' => 'Sofi', 'buku' => 'Al Quran Hadits Kelas X', 'pinjam' => '2025-10-01', 'kembali' => '2025-10-01', 'jam_pinjam' => '1', 'jam_kembali' => '2', 'jumlah' => 6],
            ['nama' => 'Citra', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-10-01', 'kembali' => '2025-10-01', 'jam_pinjam' => '2', 'jam_kembali' => '5', 'jumlah' => 11],
            ['nama' => 'Caca', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-10-01', 'kembali' => '2025-10-01', 'jam_pinjam' => '1', 'jam_kembali' => '10', 'jumlah' => 8],
            ['nama' => 'Khusni', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-10-09', 'kembali' => '2025-10-09', 'jam_pinjam' => '10', 'jam_kembali' => '10', 'jumlah' => 12],
            ['nama' => 'Syifa', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-10-10', 'kembali' => '2025-10-10', 'jam_pinjam' => '6', 'jam_kembali' => '12', 'jumlah' => 7],
            ['nama' => 'Maryam', 'buku' => 'Al Quran Hadits Kelas XII', 'pinjam' => '2025-10-11', 'kembali' => '2025-10-11', 'jam_pinjam' => '3', 'jam_kembali' => '10', 'jumlah' => 11],
            ['nama' => 'Himahul', 'buku' => 'Akidah Akhlak Kelas XII', 'pinjam' => '2025-10-14', 'kembali' => '2025-10-14', 'jam_pinjam' => '7', 'jam_kembali' => '3-4', 'jumlah' => 12],
            ['nama' => 'Inda dan Fatiah', 'buku' => 'Al Quran Hadits Kelas XI', 'pinjam' => '2025-10-14', 'kembali' => '2025-10-14', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 7],
            ['nama' => 'Sell dan Qotul', 'buku' => 'Pathway to English For SMA/MA Grade X', 'pinjam' => '2025-10-15', 'kembali' => '2025-10-15', 'jam_pinjam' => '3-4', 'jam_kembali' => '6', 'jumlah' => 14],
            ['nama' => 'Ibnu dan Akbar', 'buku' => 'Fiqih Untuk MA Kelas XII', 'pinjam' => '2025-10-15', 'kembali' => '2025-10-15', 'jam_pinjam' => '2', 'jam_kembali' => '8', 'jumlah' => 16],
            ['nama' => 'Alvin', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-10-15', 'kembali' => '2025-10-15', 'jam_pinjam' => '5', 'jam_kembali' => '3-6', 'jumlah' => 10],
            ['nama' => 'Cahyo', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-10-15', 'kembali' => '2025-10-15', 'jam_pinjam' => '10', 'jam_kembali' => '8', 'jumlah' => 15],
            ['nama' => 'Ulin', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-10-15', 'kembali' => '2025-10-15', 'jam_pinjam' => '10', 'jam_kembali' => '5', 'jumlah' => 15],
            ['nama' => 'Shofi', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-10-27', 'kembali' => '2025-10-27', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 15],
            ['nama' => 'Ulin', 'buku' => 'Al Quran Hadits Kelas XI', 'pinjam' => '2025-10-28', 'kembali' => '2025-10-28', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 21],
            ['nama' => 'Rasya', 'buku' => 'Fiqih Kelas XII', 'pinjam' => '2025-10-29', 'kembali' => '2025-10-29', 'jam_pinjam' => '7', 'jam_kembali' => '5', 'jumlah' => 13],
            ['nama' => 'Hilya', 'buku' => 'Al Quran Hadits Kelas X', 'pinjam' => '2025-10-30', 'kembali' => '2025-10-30', 'jam_pinjam' => '3-4', 'jam_kembali' => '5', 'jumlah' => 19],
            ['nama' => 'Nida dan Fatimah', 'buku' => 'Sejarah Kebudayaan Islam Kelas XI', 'pinjam' => '2025-10-31', 'kembali' => '2025-10-31', 'jam_pinjam' => '3', 'jam_kembali' => '5', 'jumlah' => 8],
            ['nama' => 'Surur', 'buku' => 'Akidah Akhlak Kelas XI', 'pinjam' => '2025-10-31', 'kembali' => '2025-10-31', 'jam_pinjam' => '3-4', 'jam_kembali' => '5', 'jumlah' => 15],
            ['nama' => 'Nurul', 'buku' => 'Fiqih Kelas X', 'pinjam' => '2025-10-31', 'kembali' => '2025-10-31', 'jam_pinjam' => '3-4', 'jam_kembali' => '5', 'jumlah' => 14],
            ['nama' => 'Syaiful', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-10-31', 'kembali' => '2025-10-31', 'jam_pinjam' => '3-4', 'jam_kembali' => '5', 'jumlah' => 14],
            ['nama' => 'Ulin', 'buku' => 'Fiqih Kelas XI', 'pinjam' => '2025-10-31', 'kembali' => '2025-10-31', 'jam_pinjam' => '3-4', 'jam_kembali' => '5', 'jumlah' => 7],
            ['nama' => 'Shofi', 'buku' => 'Bahasa Arab Kelas X', 'pinjam' => '2025-11-01', 'kembali' => '2025-11-01', 'jam_pinjam' => '3-4', 'jam_kembali' => '5', 'jumlah' => 15],
            ['nama' => 'Shofi', 'buku' => 'Sejarah Kebudayaan Islam Kelas X', 'pinjam' => '2025-11-03', 'kembali' => '2025-11-03', 'jam_pinjam' => '5', 'jam_kembali' => '5', 'jumlah' => 15],
        ];

        $this->seedTransaksiPeminjaman($tanpaDibawaPulang, false);
    }

    private function seedTransaksiPeminjaman(array $dataset, bool $isDibawaPulang): void
    {
        foreach ($dataset as $dt) {
            $anggota = Anggota::where('nama_anggota', 'LIKE', '%' . $dt['nama'] . '%')->first() ?? Anggota::first();
            $buku = Buku::where('judul_buku', 'LIKE', '%' . $dt['buku'] . '%')->first();

            if ($buku) {
                $eksemplar = $buku->eksemplar()->where('status', 'tersedia')->first() ?? $buku->eksemplar()->first();

                if ($eksemplar) {
                    $waktuPinjam  = $this->getJamWaktu($dt['jam_pinjam'], 'pinjam');
                    $waktuKembali = $this->getJamWaktu($dt['jam_kembali'], 'kembali');

                    $tglPinjam = Carbon::parse($dt['pinjam'])->setTime($waktuPinjam['hour'], $waktuPinjam['minute'], 0);
                    $tglKembali = Carbon::parse($dt['kembali'])->setTime($waktuKembali['hour'], $waktuKembali['minute'], 0);

                    if ($isDibawaPulang) {
                        $tglJatuhTempo = Carbon::parse($dt['pinjam'])->setTime(14, 0, 0)->addDays(7);
                        $selisihHari = Carbon::parse($dt['pinjam'])->startOfDay()->diffInDays(Carbon::parse($dt['kembali'])->startOfDay(), false);
                        $denda = ($selisihHari > 7) ? ($selisihHari - 7) * 1000 : 0;
                    } else {
                        $tglJatuhTempo = Carbon::parse($dt['pinjam'])->setTime($waktuKembali['hour'], $waktuKembali['minute'], 0);
                        $denda = 0; 
                    }

                    Transaksi::create([
                        'id_anggota'           => $anggota->id_anggota,
                        'id_eksemplar'         => $eksemplar->id_eksemplar,
                        'tanggal_peminjaman'   => $tglPinjam,
                        'tanggal_jatuh_tempo'  => $tglJatuhTempo,
                        'tanggal_pengembalian' => $tglKembali,
                        'status'               => 'dikembalikan',
                        'denda'                => $denda,
                        'jumlah_buku'          => $dt['jumlah'], // ✅ Menyimpan jumlah buku riil dari list
                    ]);
                }
            }
        }
    }

    private function getJamWaktu(?string $jamKe, string $tipe): array
    {
        if (empty($jamKe) || trim($jamKe) === '') {
            return ($tipe === 'pinjam') ? ['hour' => 9, 'minute' => 45] : ['hour' => 12, 'minute' => 10];
        }

        if (str_contains($jamKe, '-')) {
            $range = explode('-', $jamKe);
            $jamKe = ($tipe === 'pinjam') ? $range[0] : $range[1];
        }

        $jamKe = filter_var($jamKe, FILTER_SANITIZE_NUMBER_INT);

        switch ((int)$jamKe) {
            case 1:  return ['hour' => 7,  'minute' => 15];
            case 2:  return ['hour' => 7,  'minute' => 50];
            case 3:  return ['hour' => 8,  'minute' => 30];
            case 4:  return ['hour' => 9,  'minute' => 10];
            case 5:  return ['hour' => 9,  'minute' => 45];
            case 6:  return ['hour' => 10, 'minute' => 15];
            case 7:  return ['hour' => 10, 'minute' => 50];
            case 8:  return ['hour' => 11, 'minute' => 30];
            case 9:  return ['hour' => 12, 'minute' => 10];
            case 10: return ['hour' => 12, 'minute' => 45];
            case 11: return ['hour' => 13, 'minute' => 20];
            case 12: return ['hour' => 14, 'minute' => 00];
            default: return ['hour' => 14, 'minute' => 40];
        }
    }
}