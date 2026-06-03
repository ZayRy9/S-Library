<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\FontteWa; // Pastikan pakai nama model bahasa indonesia yang baru
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class PasswordResetLinkController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
        ]);

        $loginInput = $request->login;
        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Cari User dengan relasi ke admin dan anggota
        $user = User::with(['admin', 'anggota'])->where($loginType, $loginInput)->first();

        // JIKA ADMIN YANG LUPA PASSWORD MENGGUNAKAN EMAIL (Cari via relasi)
        if (!$user && $loginType === 'email') {
            $user = User::whereHas('admin', function($query) use ($loginInput) {
                $query->where('email', $loginInput);
            })->first();
        }

        if (!$user) {
            return back()->withErrors(['login' => 'Akun tidak ditemukan di sistem.']);
        }

        // Buat Token Reset Acak
        $token = Str::random(60);

        // Simpan ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['username' => $user->username],
            [
                'token' => Hash::make($token),
                'created_at' => Carbon::now()
            ]
        );

        $resetLink = url("/reset-password/{$token}?username={$user->username}");

        // ==========================================
        // LOGIKA ADMIN (KIRIM EMAIL)
        // ==========================================
        if ($user->isAdmin()) {
            $adminEmail = $user->admin->email; // Ambil email dari tabel admin

            try {
                // Logika pengiriman email (Pastikan SMTP di .env sudah disetting)
                Mail::raw("Halo Admin,\n\nKlik link berikut untuk melakukan reset password Anda:\n{$resetLink}", function ($message) use ($adminEmail) {
                    $message->to($adminEmail)->subject('Reset Password Admin S-Library');
                });
                return back()->with('status', 'Berhasil! Tautan reset password telah dikirim ke Email Anda.');
            } catch (\Exception $e) {
                // Untuk testing lokal jika belum ada SMTP, lempar saja linknya ke error session sementara
                return back()->with('error', 'Gagal mengirim email (SMTP belum diatur). Link reset Anda: ' . $resetLink);
            }
        }

        // ==========================================
        // LOGIKA SISWA (KIRIM WA) 
        // (Tetap di sini sebagai fallback jika siswa iseng buka web)
        // ==========================================
        if ($user->isStudent()) {
            $phone = $user->anggota->no_wa ?? null;

            if (!$phone) {
                return back()->with('error', 'Nomor WhatsApp tidak terdaftar. Silakan hubungi Pustakawan.');
            }

            $fonnteToken = FontteWa::where('kunci', 'token_fonnte')->value('nilai');

            if (!$fonnteToken) {
                return back()->with('error', 'Sistem gagal mengirim pesan: Token API WhatsApp belum diatur oleh Admin.');
            }

            $pesanWa = "Halo {$user->anggota->nama_anggota},\n\nKami menerima permintaan reset password untuk akun Perpustakaan S-Library kamu.\n\nSilakan klik link berikut:\n{$resetLink}";

            try {
                $response = Http::withHeaders([
                    'Authorization' => $fonnteToken
                ])->post('https://api.fonnte.com/send', [
                    'target' => $phone,
                    'message' => $pesanWa,
                ]);

                return back()->with('status', 'Berhasil! Tautan reset password telah dikirim ke nomor WhatsApp ('. substr($phone, 0, 4) .'****).');
            } catch (\Exception $e) {
                return back()->with('error', 'Koneksi ke server WhatsApp gagal. Coba lagi nanti.');
            }
        }
    }
}