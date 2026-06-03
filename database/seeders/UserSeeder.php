<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Pustakawan;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // 1. BUAT AKUN UNTUK SEMUA PUSTAKAWAN
        // ==========================================
        $pustakawans = Pustakawan::all();

        // ==========================================
        // 1. BUAT AKUN UNTUK SEMUA PUSTAKAWAN
        // ==========================================
        $pustakawans = Pustakawan::all();

        foreach ($pustakawans as $pustakawan) {
            if (!User::where('id_pustakawan', $pustakawan->id_pustakawan)->exists()) {
                
                // Ambil nama depan murni
                $nameParts = explode(' ', trim($pustakawan->nama_pustakawan));
                $firstNameRaw = strtolower($nameParts[0]);
                
                // Bersihkan karakter aneh agar aman jadi username
                $baseUsername = preg_replace('/[^a-z0-9]/', '', $firstNameRaw);
                if (empty($baseUsername)) $baseUsername = 'pustakawan';

                // Aturan Username: Semuanya cek duplikat tanpa kecuali
                $username = $baseUsername;
                $counter = 1;
                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . $counter;
                    $counter++;
                }

                // Aturan Password: nama_depan + 7667
                $passwordText = $baseUsername . '7667';

                User::create([
                    'id_pustakawan' => $pustakawan->id_pustakawan,
                    'username'      => $username, 
                    'password'      => Hash::make($passwordText),
                    // Menentukan role berdasarkan jabatan di tabel pustakawan
                    'role'          => ($pustakawan->jabatan === 'Kepala Perpustakaan') ? 'kepala_perpus' : 'pustakawan',
                ]);
            }
        }
        
        // ==========================================
        // 2. BUAT AKUN UNTUK SEMUA ANGGOTA
        // ==========================================
        $anggota = Anggota::all();

        foreach ($anggota as $member) {
            if (!User::where('id_anggota', $member->id_anggota)->exists()) {
                
                $nameParts = explode(' ', trim($member->nama_anggota));
                $firstNameRaw = strtolower($nameParts[0]);

                $baseUsername = preg_replace('/[^a-z0-9]/', '', $firstNameRaw);
                if (empty($baseUsername)) $baseUsername = 'siswa';

                $username = $baseUsername;
                $counter = 1;
                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . $counter; 
                    $counter++;
                }

                $passwordText = $baseUsername . '123';

                User::create([
                    'id_anggota' => $member->id_anggota,
                    'username'   => $username, 
                    'password'   => Hash::make($passwordText),
                    'role'       => 'anggota',
                ]);
            }
        }
    }
}