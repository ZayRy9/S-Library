@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 fw-bold text-dark">Laporan Presensi Perpustakaan</h2>
    
    {{-- Tombol Cetak PDF tetap Merah (standar dokumen) namun dengan gaya modern shadow --}}
    <a href="{{ route('presensi.pdf', ['month' => $month, 'year' => $year]) }}" class="btn btn-danger shadow-sm" target="_blank">
        <i class="fas fa-file-pdf me-1"></i> Cetak PDF Bulan Ini
    </a>
</div>

{{-- AREA FILTER MODERN --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('presensi.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <select name="month" class="form-select border-light-subtle shadow-sm">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="year" class="form-select border-light-subtle shadow-sm">
                    @foreach(range(date('Y'), 2024) as $y)
                        <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary shadow-sm px-4">Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- HANDLING KONDISI JIKA DATA BELUM ADA --}}
@if($groupedAttendances->isEmpty())
    <div class="alert alert-info border-0 shadow-sm" role="alert">
        <i class="fas fa-info-circle me-1"></i> Belum ada data presensi pada bulan ini.
    </div>
@else
    {{-- DAFTAR PRESENSI MINGGUAN --}}
    @foreach($groupedAttendances as $week => $data)
    <div class="card mb-4 shadow-sm border-0 overflow-hidden">
        
        {{-- HEADER MINGGU: Menggunakan kombinasi warna Soft Green yang elegan --}}
        <div class="card-header bg-success bg-opacity-10 border-0 py-3">
            <h5 class="mb-0 fw-bold text-success">
                <i class="fas fa-calendar-week me-2"></i>Minggu Ke-{{ $week }}
            </h5>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th width="5%" class="text-center px-4 py-3">No</th>
                            <th width="20%">Hari / Tanggal</th>
                            <th width="25%">Nama Anggota</th>
                            <th width="15%">Kelas</th>
                            <th width="15%" class="text-center">Jam Hadir</th>
                            <th width="20%">Keterangan Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center px-4 text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <span class="text-dark fw-medium">
                                    {{ \Carbon\Carbon::parse($row->tanggal_presensi)->translatedFormat('l, d M Y') }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark fw-bold">{{ $row->anggota->nama_anggota }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-20 px-2 py-1">
                                    {{ $row->anggota->kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{-- Badge Jam Hadir disamakan dengan warna Hijau Utama Sistem (btn-primary) --}}
                                <span class="badge bg-primary px-3 py-2 font-monospace">
                                    {{ \Carbon\Carbon::parse($row->waktu_presensi)->format('H:i') }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small fw-medium">
                                    <i class="far fa-clock me-1 text-primary"></i>{{ $row->period }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach
@endif
@endsection