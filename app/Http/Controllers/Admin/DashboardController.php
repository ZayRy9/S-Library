<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Eksemplar;
use App\Models\Anggota;
use App\Models\Transaksi;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ===============================
        // FILTER BULAN (YYYY-MM)
        // ===============================
        $month = $request->get('month', now()->format('Y-m'));

        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate   = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        // ===============================
        // 6 INFO BOX METRICS
        // ===============================
        $eksemplarTersedia  = Eksemplar::where('status', 'tersedia')->count();
        $eksemplarDipinjam  = Eksemplar::where('status', 'dipinjam')->count();
        $totalJudulBuku     = Buku::count();
        $totalAnggota       = Anggota::count();
        $transaksiTerlambat = Transaksi::where('status', 'terlambat')->count();
        $pengunjungHariIni  = Presensi::whereDate('tanggal_presensi', Carbon::today())->count();


        // ===============================
        // AKTIVITAS PEMINJAMAN TERAKHIR (Timeline)
        // ===============================
        $aktivitasTerbaru = Transaksi::with(['anggota', 'eksemplar.buku'])
            ->latest()
            ->take(5)
            ->get();

        // ===============================
        // BUKU TERPOPULER
        // ===============================
        // Menggabungkan transaksi -> eksemplar -> buku untuk menghitung buku mana yang paling sering dipinjam
        $bukuTerpopuler = Transaksi::join('eksemplar', 'transaksi.id_eksemplar', '=', 'eksemplar.id_eksemplar')
            ->join('buku', 'eksemplar.id_buku', '=', 'buku.id_buku')
            ->select('buku.judul_buku', DB::raw('count(transaksi.id_transaksi) as total_pinjam'))
            ->whereBetween('transaksi.tanggal_peminjaman', [$startDate, $endDate])
            ->groupBy('buku.id_buku', 'buku.judul_buku')
            ->orderByDesc('total_pinjam')
            ->take(5)
            ->get();

        // ===============================
        // SISWA TERAKTIF (Sering meminjam)
        // ===============================
        $siswaTeraktif = Transaksi::with('anggota')
            ->select('id_anggota', DB::raw('count(id_transaksi) as total_pinjam'))
            ->whereBetween('tanggal_peminjaman', [$startDate, $endDate])
            ->groupBy('id_anggota')
            ->orderByDesc('total_pinjam')
            ->take(5)
            ->get();

        // ===============================
        // GRAFIK PEMINJAMAN HARIAN
        // ===============================
        $grafikPeminjaman = Transaksi::select(
                DB::raw('DATE(tanggal_peminjaman) as tanggal'),
                DB::raw('count(*) as total')
            )
            ->whereBetween('tanggal_peminjaman', [$startDate, $endDate])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // ===============================
        // GRAFIK KUNJUNGAN HARIAN (Presensi)
        // ===============================
        $grafikKunjungan = Presensi::select(
                DB::raw('DATE(tanggal_presensi) as tanggal'),
                DB::raw('count(*) as total')
            )
            ->whereBetween('tanggal_presensi', [$startDate, $endDate])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // (Jika diperlukan, grafik denda keterlambatan tetap dikirimkan juga)
        $grafikTerlambat = Transaksi::where('status', 'terlambat')
            ->whereBetween('tanggal_jatuh_tempo', [$startDate, $endDate])
            ->selectRaw('
                DATE(tanggal_jatuh_tempo) as label,
                COUNT(*) as total_late,
                SUM(GREATEST(DATEDIFF(CURDATE(), tanggal_jatuh_tempo), 0) * 1000) as total_fine
            ')
            ->groupBy('label')
            ->orderBy('label')
            ->get();

        return view('admin.dashboard', compact(
            'eksemplarTersedia',
            'eksemplarDipinjam',
            'totalJudulBuku',
            'totalAnggota',
            'transaksiTerlambat',
            'pengunjungHariIni',
            'aktivitasTerbaru',
            'bukuTerpopuler',     // ✅ Variabel yang menyebabkan error
            'siswaTeraktif',      // ✅ Variabel baru
            'grafikPeminjaman',   // ✅ Variabel baru untuk chart JS
            'grafikKunjungan',    // ✅ Variabel baru untuk chart JS
            'grafikTerlambat',
            'month'
        ));
    }
}