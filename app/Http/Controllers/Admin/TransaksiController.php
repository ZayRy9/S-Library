<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Gunakan eager loading untuk menghemat query database (N+1 Problem)
        $query = Transaksi::with(['anggota', 'eksemplar.buku']);

        // Filter Berdasarkan Bulan Peminjaman
        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('tanggal_peminjaman', $request->month); 
        }

        // Filter Berdasarkan Tahun Peminjaman
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('tanggal_peminjaman', $request->year); 
        }

        // 💡 OPTIMASI: Urutkan data berdasarkan tanggal peminjaman terbaru dan ID transaksi
        $transaksi = $query->orderBy('tanggal_peminjaman', 'desc')
                           ->orderBy('id_transaksi', 'desc')
                           ->paginate(10)
                           ->withQueryString();

        return view('admin.transaksi.index', compact('transaksi'));
    }
    
    public function returnBook($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if (in_array($transaksi->status, ['dipinjam', 'terlambat'])) {
            $now   = Carbon::now(); 
            $denda = $transaksi->calculateFine($now); 

            $transaksi->update([
                'status'               => 'dikembalikan',
                'tanggal_pengembalian' => $now, 
                'denda'                => $denda
            ]);

            if ($transaksi->eksemplar) {
                $transaksi->eksemplar->update(['status' => 'tersedia']); 
            }

            return back()->with('success', 'Buku berhasil dikembalikan.');
        }

        return back()->with('error', 'Transaksi sudah selesai.');
    }

    public function fines(Request $request)
    {
        $rekapBulanan = Transaksi::select(
                DB::raw('YEAR(tanggal_pengembalian) as tahun'),
                DB::raw('MONTH(tanggal_pengembalian) as bulan'),
                DB::raw('SUM(denda) as total_denda'),
                DB::raw('COUNT(*) as total_transaksi')
            )
            ->where('denda', '>', 0)
            ->where('status', 'dikembalikan') 
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        $query = Transaksi::with(['anggota', 'eksemplar.buku'])
            ->where('denda', '>', 0)
            ->where('status', 'dikembalikan'); 

        if ($request->has('month') && $request->month != '') {
            $query->whereMonth('tanggal_pengembalian', $request->month);
        }
        if ($request->has('year') && $request->year != '') {
            $query->whereYear('tanggal_pengembalian', $request->year);
        }

        $denda = $query->orderBy('tanggal_pengembalian', 'desc')->paginate(10);

        return view('admin.denda.index', compact('denda', 'rekapBulanan'));
    }

    public function exportPdf(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        $query = Transaksi::with(['anggota', 'eksemplar.buku']);

        if ($month != '') {
            $query->whereMonth('tanggal_peminjaman', $month);
        }
        if ($year != '') {
            $query->whereYear('tanggal_peminjaman', $year);
        }

        $transaksi = $query->orderBy('tanggal_peminjaman', 'asc')->get();

        $periode = ($month != '' && $year != '') 
                    ? Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y') 
                    : 'Semua Periode';

        $pdf = Pdf::loadView('admin.transaksi.pdf', compact('transaksi', 'periode'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Peminjaman_'.$periode.'.pdf');
    }
}