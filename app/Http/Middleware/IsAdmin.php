<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah berhasil login
        if (Auth::check()) {
            
            // ✅ CEK YANG BENAR: Gunakan id_pustakawan (karena kolom 'role' sudah dihapus)
            if (Auth::user()->id_pustakawan !== null) {
                return $next($request); // Lolos, silakan masuk ke dashboard
            }

            // ==========================================
            // JIKA YANG LOGIN ADALAH SISWA (id_anggota)
            // ==========================================
            
            // 1. Paksa Logout agar tidak terjebak (freeze)
            Auth::guard('web')->logout();
            
            // 2. Hancurkan sesi loginnya
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // 3. Kembalikan ke halaman login dan bawa pesan error
            return redirect()->route('login')->with('error', 'Akses Ditolak! Halaman web ini khusus Pustakawan. Silakan masuk melalui Aplikasi Mobile S-Library.');
        }

        // Jika belum login sama sekali, lempar ke login
        return redirect()->route('login');
    }
}