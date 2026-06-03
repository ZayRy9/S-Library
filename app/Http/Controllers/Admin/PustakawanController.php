<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pustakawan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PustakawanController extends Controller
{
    /**
     * Menampilkan daftar semua pustakawan (Admin)
     */
    public function index()
    {
        $pustakawan = Pustakawan::with('user')->latest()->paginate(10);
        return view('admin.pustakawan.index', compact('pustakawan'));
    }

    /**
     * Menampilkan form tambah pustakawan baru
     */
    public function create()
    {
        return view('admin.pustakawan.create');
    }

    /**
     * Menyimpan data pustakawan dan membuat akun user otomatis
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pustakawan' => 'required|string|max:255', // ✅ Ganti nama_admin jadi nama_pustakawan
            'email'           => 'required|email|unique:pustakawan,email', // ✅ Cek ke tabel pustakawan
            'username'        => 'required|string|unique:users,username',
            'password'        => 'required|string|min:8', 
        ]);

        $pustakawanBaru = Pustakawan::create([
            'nama_pustakawan' => $request->nama_pustakawan,
            'email'           => $request->email,
        ]);

        User::create([
            'id_pustakawan' => $pustakawanBaru->id_pustakawan, // ✅ Gunakan id_pustakawan
            'username'      => $request->username,
            'password'      => Hash::make($request->password),
        ]);

        return redirect()->route('pustakawan.index')
                         ->with('success', 'Akun Pustakawan baru berhasil dibuat!');
    }

    /**
     * Menampilkan form edit data pustakawan
     */
    public function edit(Pustakawan $pustakawan)
    {
        $pustakawan->load('user');
        return view('admin.pustakawan.edit', compact('pustakawan'));
    }

    /**
     * Memperbarui data profil dan login pustakawan
     */
    public function update(Request $request, Pustakawan $pustakawan)
    {
        $request->validate([
            'nama_pustakawan' => 'required|string|max:255',
            'email'           => 'required|email|unique:pustakawan,email,' . $pustakawan->id_pustakawan . ',id_pustakawan',
            'username'        => 'required|string|unique:users,username,' . $pustakawan->user->id_user . ',id_user',
            'password'        => 'nullable|string|min:8', 
        ]);

        $pustakawan->update([
            'nama_pustakawan' => $request->nama_pustakawan,
            'email'           => $request->email,
        ]);

        $userData = ['username' => $request->username];
        
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $pustakawan->user->update($userData);

        return redirect()->route('pustakawan.index')
                         ->with('success', 'Data Pustakawan berhasil diperbarui.');
    }

    /**
     * Menghapus akun pustakawan
     */
    public function destroy(Pustakawan $pustakawan)
    {
        // ✅ Cek id_pustakawan
        if (Auth::user()->id_pustakawan === $pustakawan->id_pustakawan) {
            return back()->with('error', 'Tindakan ditolak! Anda tidak dapat menghapus akun Anda sendiri yang sedang digunakan.');
        }

        $pustakawan->delete();

        return redirect()->route('pustakawan.index')
                         ->with('success', 'Akun Pustakawan berhasil dihapus secara permanen.');
    }
}