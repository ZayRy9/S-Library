<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::latest()->paginate(10);
        return view('admin.anggota.index', compact('anggota')); // Folder view juga harus disesuaikan namanya
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_anggota' => 'required|string|max:255',
            'kelas'        => 'required|string|max:50',
            'no_wa'        => 'required|numeric',
            'uid_rfid'     => 'required|unique:anggota,uid_rfid',
        ]);

        if (substr($validated['no_wa'], 0, 1) == '0') {
            $validated['no_wa'] = '62' . substr($validated['no_wa'], 1);
        }

        // 1. Simpan member
        $anggota = Anggota::create($validated);

        // 2. Generate username unik berdasarkan nama_anggota
        $baseUsername = strtolower(preg_replace('/[^a-z0-9]/', '', explode(' ', trim($anggota->nama_anggota))[0]));
        $baseUsername = empty($baseUsername) ? 'siswa' : $baseUsername;
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // 3. Buat akun user otomatis (Sesuaikan dengan tabel users baru)
        User::create([
            'id_anggota' => $anggota->id_anggota, // Gunakan id_anggota
            'username'   => $username,
            'password'   => Hash::make($username . '123'), // Default password
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota & akun berhasil dibuat!');
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $validated = $request->validate([
            'nama_anggota' => 'required|string|max:255',
            'kelas'        => 'required|string|max:50',
            'no_wa'        => 'required|numeric',
        ]);

        if (substr($validated['no_wa'], 0, 1) == '0') {
            $validated['no_wa'] = '62' . substr($validated['no_wa'], 1);
        }

        $anggota->update($validated);

        return redirect()->route('anggota.index')->with('success', 'Data anggota diperbarui');
    }

    public function destroy(Anggota $anggota)
    {
        // Karena ada constraint cascade di database, user terkait akan otomatis terhapus
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota dihapus');
    }

    public function exportPdf()
    {
        $anggota = Anggota::latest()->get();
        $pdf = Pdf::loadView('admin.anggota.pdf', compact('anggota'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Laporan_Data_Anggota.pdf'); 
    }
}