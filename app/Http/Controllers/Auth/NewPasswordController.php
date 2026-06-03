<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Validation\Rules;

class NewPasswordController extends Controller
{
    public function create(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    public function store(Request $request)
    {
        // 1. Validasi Input (Ubah email menjadi username)
        $request->validate([
            'token' => ['required'],
            'username' => ['required', 'string', 'exists:users,username'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Ambil token dari database berdasarkan username
        $record = DB::table('password_reset_tokens')->where('username', $request->username)->first();

        // 3. Cek apakah token ada dan cocok (karena di database di-hash)
        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['username' => 'Token reset password tidak valid atau sudah kadaluarsa. Silakan request ulang.']);
        }

        // 4. Update Password User
        $user = User::where('username', $request->username)->first();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // 5. Hapus token agar tidak bisa dipakai lagi
        DB::table('password_reset_tokens')->where('username', $request->username)->delete();

        return redirect()->route('login')->with('status', 'Password berhasil direset! Silakan login dengan password baru Anda.');
    }
}