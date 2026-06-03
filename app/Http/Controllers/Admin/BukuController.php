<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku; // Menggunakan model Buku
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage; // Tambahan untuk urusan hapus file cover

class BukuController extends Controller
{
    public function index(Request $request)
    {
        // Ambil buku beserta relasi eksemplar untuk menghitung stok
        $query = Buku::with('eksemplar'); 

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('judul_buku', 'like', "%{$search}%")
                  ->orWhere('pengarang', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
        }

        $buku = $query->latest()->paginate(10);
        $buku->appends(['search' => $request->search]);

        return view('admin.buku.index', compact('buku'));
    }

    // 2. FORM TAMBAH BUKU (Murni Baru)
    public function create()
    {
        return view('admin.buku.create');
    }

    // 3. FORM TAMBAH EKSEMPLAR (Copy Data Lama)
    public function createCopy($id)
    {
        $sourceBuku = Buku::findOrFail($id);
        return view('admin.buku.create', compact('sourceBuku'));
    }

    // 4. PROSES SIMPAN (Sama untuk Baru maupun Copy)
    public function store(Request $request)
    {
        // PERBAIKAN: Validasi kategori dan cover_buku ditambahkan
        $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'kategori'     => 'required|in:modul,umum,sastra', // Ditambahkan
            'pengarang'    => 'required|string|max:255',
            'penerbit'     => 'nullable|string',
            'tahun_terbit' => 'nullable|numeric',
            'asal_buku'    => 'nullable|string',
            'isbn'         => 'nullable|string', 
            'cover_buku'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Ditambahkan
        ]);

        $data = $request->all();

        // PERBAIKAN: Logika simpan gambar ke storage public/covers
        if ($request->hasFile('cover_buku')) {
            $data['cover_buku'] = $request->file('cover_buku')->store('covers', 'public');
        }

        Buku::create($data);
        
        return redirect()->route('buku.index')->with('success', 'Katalog Buku berhasil ditambahkan. Silakan tambahkan Eksemplar fisiknya.');
    }

    public function edit(Buku $buku)
    {
        return view('admin.buku.edit', compact('buku'));
    }

    // 5. PROSES UPDATE
    public function update(Request $request, Buku $buku)
    {
        // PERBAIKAN: Validasi kategori dan cover_buku ditambahkan
        $request->validate([
            'judul_buku'   => 'required|string|max:255',
            'kategori'     => 'required|in:modul,umum,sastra', // Ditambahkan
            'pengarang'    => 'required|string|max:255',
            'penerbit'     => 'nullable|string',
            'tahun_terbit' => 'nullable|numeric',
            'asal_buku'    => 'nullable|string',
            'isbn'         => 'nullable|string',
            'cover_buku'   => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Ditambahkan
        ]);

        $data = $request->all();

        // PERBAIKAN: Jalankan upload jika user mengunggah file cover baru
        if ($request->hasFile('cover_buku')) {
            // Hapus file cover lama jika sebelumnya sudah ada file ter-upload
            if ($buku->cover_buku && Storage::disk('public')->exists($buku->cover_buku)) {
                Storage::disk('public')->delete($buku->cover_buku);
            }
            // Simpan yang baru
            $data['cover_buku'] = $request->file('cover_buku')->store('covers', 'public');
        }

        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Data katalog berhasil diperbarui');
    }

    // 6. PROSES HAPUS BUKU
    public function destroy(Buku $buku)
    {
        // PERBAIKAN: Pastikan file gambar ikut terhapus dari storage server agar tidak jadi sampah sampah media
        if ($buku->cover_buku && Storage::disk('public')->exists($buku->cover_buku)) {
            Storage::disk('public')->delete($buku->cover_buku);
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }

    public function exportPdf()
    {
        $buku = Buku::latest()->get();
        $pdf = Pdf::loadView('admin.buku.pdf', compact('buku'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Data_Buku.pdf'); 
    }

    /**
     * Menampilkan tabel khusus Detail Buku (Penerbit, Tahun, ISBN, Cover)
     */
    public function detailTable(Request $request)
    {
        $search = $request->input('search');
        
        $buku = Buku::when($search, function($query, $search) {
            return $query->where('judul_buku', 'like', "%{$search}%")
                         ->orWhere('pengarang', 'like', "%{$search}%")
                         ->orWhere('isbn', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('admin.buku.detail', compact('buku'));
    }
}