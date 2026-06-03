<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\FonnteWa;
use App\Models\User;
use App\Models\Pustakawan; // Pastikan model Pustakawan dipanggil
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user(); 
        $fonnteToken = FonnteWa::where('key', 'token_fonnte')->value('value'); // Sesuaikan kolom 'kunci' dan 'nilai'

        return view('admin.profil.index', compact('user', 'fonnteToken'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('admin.profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->pustakawan) {
            return back()->with('error', 'Gagal: Akun ini tidak terikat dengan data Pustakawan.');
        }

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,'.$user->id_user.',id_user',
            'email'    => 'required|email|max:255|unique:pustakawan,email,'.$user->pustakawan->id_pustakawan.',id_pustakawan',
        ]);

        $user->update(['username' => $request->username]);
        $user->pustakawan->update(['email' => $request->email]);

        return redirect()->route('admin.profil.index')->with('success', 'Info profil berhasil diperbarui.');
    }

    // FUNGSI BARU: Tambah Pustakawan
    public function storePustakawan(Request $request)
    {
        $request->validate([
            'nama_pustakawan' => 'required|string|max:255',
            'username'        => 'required|string|max:255|unique:users,username',
            'email'           => 'required|email|max:255|unique:pustakawan,email',
            'password'        => ['required', Password::defaults(), 'confirmed'],
        ]);

        // 1. Simpan ke tabel Pustakawan
        $pustakawan = Pustakawan::create([
            'nama_pustakawan' => $request->nama_pustakawan,
            'email'           => $request->email,
        ]);

        // 2. Simpan ke tabel Users
        User::create([
            'id_pustakawan' => $pustakawan->id_pustakawan,
            'username'      => $request->username,
            'password'      => Hash::make($request->password),
            'role'          => 'admin', // Pastikan enum di DB terisi
        ]);

        return back()->with('success', 'Akun Pustakawan baru berhasil ditambahkan!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }

    public function updateFontte(Request $request)
    {
        $request->validate([
            'fonnte_token' => 'required|string',
        ]);

        FonnteWa::updateOrCreate(
            ['kunci' => 'token_fonnte'], 
            ['nilai' => $request->fonnte_token] 
        );

        return back()->with('success', 'Token WhatsApp (Fonnte) berhasil diperbarui!');
    }

    // TAMPILAN FORM GANTI KATA SANDI
    public function editPassword()
    {
        return view('admin.profil.password');
    }

    // TAMPILAN FORM GANTI FONNTE
    public function editFonnte()
    {
        $fonnteToken = FonnteWa::where('key', 'token_fonnte')->value('value');
        return view('admin.profil.fonnte', compact('fonnteToken'));
    }
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }
}