@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Dashboard Perpustakaan <br><span class="fs-5 text-muted">Periode: {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</span></h2>
    
    {{-- FILTER BULAN --}}
    <form method="GET" class="d-flex">
        <input type="month" name="month" value="{{ $month }}" class="form-control me-2 shadow-sm">
        <button class="btn btn-primary shadow-sm">Filter</button>
    </form>
</div>

{{-- INFO BOX REVISI --}}
<div class="row mb-4 g-3">
    @php
        $infoBoxes = [
            ['Total Judul', $totalJudulBuku, 'fa-book', 'text-primary', 'bg-light-primary'],
            ['Tersedia', $eksemplarTersedia, 'fa-check-circle', 'text-success', 'bg-light-success'],
            ['Dipinjam', $eksemplarDipinjam, 'fa-hand-holding', 'text-warning', 'bg-light-warning'],
            ['Anggota', $totalAnggota, 'fa-users', 'text-info', 'bg-light-info'],
            ['Terlambat', $transaksiTerlambat, 'fa-exclamation-triangle', 'text-danger', 'bg-light-danger'],
            ['Kunjungan', $pengunjungHariIni, 'fa-walking', 'text-secondary', 'bg-light-secondary']
        ];
    @endphp

    @foreach($infoBoxes as [$title, $value, $icon, $textColor, $bgColor])
    <div class="col-md-4 col-lg-2">
        <div class="card card-stat shadow-sm p-3">
            <div class="d-flex align-items-center mb-2">
                <div class="icon-box {{ $bgColor }} {{ $textColor }} me-2">
                    <i class="fas {{ $icon }}"></i>
                </div>
                <small class="text-muted fw-bold" style="font-size: 0.65rem;">{{ strtoupper($title) }}</small>
            </div>
            <h4 class="mb-0 fw-bold">{{ $value }}</h4>
        </div>
    </div>
    @endforeach
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-history me-2 text-primary"></i> Aktivitas Peminjaman Terakhir</h6>
            </div>
            <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">Waktu</th>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aktivitasTerbaru as $item)
                        <tr>
                            <td class="px-3 text-muted align-middle" style="font-size: 0.85rem;">{{ $item->created_at->diffForHumans() }}</td>
                            <td class="align-middle fw-medium">{{ $item->anggota->nama_anggota ?? 'Data Dihapus' }}</td>
                            <td class="align-middle">
                                {{ $item->eksemplar->buku->judul_buku ?? 'Buku Dihapus' }} <br>
                                <small class="text-muted">[{{ $item->eksemplar->label_internal ?? '-' }}]</small>
                            </td>
                            <td class="align-middle text-center">
                                @php
                                    $badgeColor = 'secondary';
                                    if(in_array($item->status, ['active', 'dipinjam'])) $badgeColor = 'warning text-dark';
                                    if(in_array($item->status, ['returned', 'dikembalikan', 'selesai'])) $badgeColor = 'success';
                                    if(in_array($item->status, ['overdue', 'terlambat'])) $badgeColor = 'danger';
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas terbaru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
{{-- GRAFIK BARU (PEMINJAMAN & KUNJUNGAN) --}}
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Grafik Peminjaman Harian</h6>
            </div>
            <div class="card-body">
                <canvas id="grafikPeminjaman" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h6 class="mb-0 fw-bold">Grafik Kunjungan Harian</h6>
            </div>
            <div class="card-body">
                <canvas id="grafikKunjungan" height="250"></canvas>
            </div>
        </div>
    </div>
</div>


    

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data Grafik Peminjaman
    const labelPeminjaman = {!! json_encode($grafikPeminjaman->pluck('tanggal')) !!};
    const dataPeminjaman = {!! json_encode($grafikPeminjaman->pluck('total')->map(fn($v) => (int) $v)) !!};
    
    // Data Grafik Kunjungan
    const labelKunjungan = {!! json_encode($grafikKunjungan->pluck('tanggal')) !!};
    const dataKunjungan = {!! json_encode($grafikKunjungan->pluck('total')->map(fn($v) => (int) $v)) !!};

    // Render Grafik Peminjaman (Line Chart)
    new Chart(document.getElementById('grafikPeminjaman'), {
        type: 'line',
        data: {
            labels: labelPeminjaman,
            datasets: [{
                label: 'Total Peminjaman',
                data: dataPeminjaman,
                borderColor: '#0d6efd', // Warna Primary Bootstrap
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });

    // Render Grafik Kunjungan (Bar Chart)
    new Chart(document.getElementById('grafikKunjungan'), {
        type: 'bar',
        data: {
            labels: labelKunjungan,
            datasets: [{
                label: 'Total Pengunjung',
                data: dataKunjungan,
                backgroundColor: '#20c997', // Warna Teal/Success Bootstrap
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endsection