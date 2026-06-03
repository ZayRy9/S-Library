<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // API LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);
    
        // Otentikasi menggunakan username
        if (!Auth::attempt($request->only('username', 'password'))) {
            return response()->json([
                'status' => 'error',
                'message' => 'Username atau password salah!'
            ], 401);
        }
    
        $user = User::where('username', $request->username)->first();
    
        // Opsional tapi disarankan: Cegah admin login di HP
        if ($user->role !== 'student') {
            $request->user()->currentAccessToken()->delete(); // Batalkan token
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Aplikasi ini khusus siswa.'
            ], 403);
        }

        $token = $user->createToken('flutter_auth_token')->plainTextToken;
    
        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'access_token' => $token,
            'user' => [
                'id' => $user->id,
                'role' => $user->role,
                // Data nama bisa diambil dari relasi member jika diperlukan
            ]
        ]);
    }

    // API LUPA PASSWORD (Hanya untuk Siswa)
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string'
        ]);

        $user = User::with('member')->where('username', $request->username)->where('role', 'student')->first();

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Username tidak ditemukan atau bukan akun siswa.'], 404);
        }

        $phone = $user->member->phone ?? null;
        if (!$phone) {
            return response()->json(['status' => 'error', 'message' => 'No WA tidak terdaftar di akun ini. Hubungi admin.'], 400);
        }

        $fonnteToken = \App\Models\Whatsapp::where('key', 'fonnte_token')->value('value');
        if (!$fonnteToken) {
            return response()->json(['status' => 'error', 'message' => 'Sistem WA sedang gangguan (Token Admin Kosong).'], 500);
        }

        $token = \Illuminate\Support\Str::random(60);

        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['username' => $user->username],
            ['token' => \Illuminate\Support\Facades\Hash::make($token), 'created_at' => \Carbon\Carbon::now()]
        );

        $resetLink = url("/reset-password/{$token}?username={$user->username}");
        $pesanWa = "Halo {$user->name},\n\nPermintaan reset password dari Aplikasi S-Library.\nKlik link berikut untuk mengubah password:\n{$resetLink}";

        try {
            \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => $fonnteToken
            ])->post('https://api.fonnte.com/send', [
                'target' => $phone,
                'message' => $pesanWa,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal mengirim WA.'], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Link reset password telah dikirim ke WA Anda.'
        ], 200);
    }
    // API LOGOUT
    public function logout(Request $request)
    {
        // Hapus token yang sedang digunakan
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil'
        ], 200);
    }
}