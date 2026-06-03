<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Filter Bulan & Tahun (Default: Bulan ini)
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        // 2. Ambil Data Presensi sesuai filter
        $attendances = Presensi::with('anggota') // ✅ Pakai relasi anggota
            ->whereYear('tanggal_presensi', $year) // ✅ Sesuaikan nama kolom
            ->whereMonth('tanggal_presensi', $month) // ✅ Sesuaikan nama kolom
            ->orderBy('tanggal_presensi', 'asc') // ✅ Sesuaikan nama kolom
            ->get();

        // 3. LOGIKA GROUPING MINGGUAN
        $groupedAttendances = $attendances->groupBy(function ($item) {
            return Carbon::parse($item->tanggal_presensi)->weekOfMonth; // ✅ Sesuaikan nama kolom
        });

        return view('admin.presensi.index', compact('groupedAttendances', 'month', 'year'));
    }

    public function exportPdf(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        // Ambil data dengan filter yang sama
        $attendances = Presensi::with('anggota')
            ->whereYear('tanggal_presensi', $year)
            ->whereMonth('tanggal_presensi', $month)
            ->orderBy('tanggal_presensi', 'asc')
            ->get();

        $groupedAttendances = $attendances->groupBy(function ($item) {
            return Carbon::parse($item->tanggal_presensi)->weekOfMonth;
        });

        // Buat string nama bulan untuk judul laporan (Contoh: "April 2026")
        $periode = Carbon::createFromDate($year, $month, 1)->translatedFormat('F Y');

        $pdf = Pdf::loadView('admin.presensi.pdf', compact('groupedAttendances', 'periode'));
        
        // Kertas A4 Portrait sudah cukup untuk presensi
        $pdf->setPaper('a4', 'portrait');

        // Nama file dinamis sesuai bulan
        return $pdf->stream('Laporan_Data_Presensi_'.$periode.'.pdf');
    }
}