<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Eksemplar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class EksemplarController extends Controller
{
    /**
     * Menampilkan daftar eksemplar dari suatu katalog buku.
     */
    public function index(Buku $buku)
    {
        $eksemplar = $buku->eksemplar()->latest()->get();
        return view('admin.eksemplar.index', compact('buku', 'eksemplar'));
    }

    /**
     * Menyimpan eksemplar baru ke katalog buku.
     */
    public function store(Request $request, Buku $buku)
    {
        $request->validate([
            'label_internal' => 'required|string|unique:eksemplar,label_internal',
            'status'         => 'required|in:tersedia,dipinjam,hilang', // Sesuaikan jika enum di database pakai bahasa indonesia
        ]);

        $buku->eksemplar()->create([
            'label_internal' => $request->label_internal,
            'status'         => $request->status,
        ]);

        return redirect()->route('buku.eksemplar.index', $buku->id_buku)
                         ->with('success', 'Eksemplar baru berhasil ditambahkan.');
    }
    /**
     * Menghapus eksemplar.
     */
    public function destroy(Buku $buku, Eksemplar $eksemplar)
    {
        if ($eksemplar->id_buku !== $buku->id_buku) {
            abort(404);
        }

        if ($eksemplar->status === 'dipinjam') {
            return back()->with('error', 'Tidak dapat menghapus eksemplar yang sedang dipinjam.');
        }

        $eksemplar->delete();

        return redirect()->route('buku.eksemplar.index', $buku->id_buku)
                         ->with('success', 'Eksemplar berhasil dihapus.');
    }
    public function exportPdf(Buku $buku)
    {
        $eksemplar = $buku->eksemplar()->get();
        $pdf = Pdf::loadView('admin.eksemplar.pdf', compact('buku', 'eksemplar'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->stream('Detail_Eksemplar_' . \Illuminate\Support\Str::slug($buku->judul_buku) . '.pdf');
    }
}