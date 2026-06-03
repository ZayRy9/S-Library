@extends('layouts.admin')

@section('content')
<style>
    .page-title {
        color: #0f172a;
        font-weight: 700;
    }

    .table-green-soft {
        background-color: #E0F2F1 !important; 
        color: #004D40 !important; 
        border-color: #b2dfdb !important;
    }

    .table-bordered th, .table-bordered td {
        border-color: #e2e8f0 !important;
    }

    .table-hover > tbody > tr:hover > * {
        background-color: #f8fafc !important; /* Diberikan sedikit warna soft saat hover agar scannable */
        color: inherit !important;
    }

    .pagination .page-item.active .page-link {
        background-color: #00695C !important;
        border-color: #00695C !important;
        color: white !important;
    }

    .pagination .page-link {
        color: #00695C !important;
    }

    .pagination .page-link:hover {
        background-color: #E0F2F1 !important;
        color: #004D40 !important;
    }

    .form-filter:focus {
        border-color: #00695C !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 105, 92, 0.25) !important;
    }

    .btn-green-main {
        background-color: #00695C !important;
        color: #ffffff !important;
        border: none;
    }

    .btn-green-main:hover {
        background-color: #004D40 !important;
        color: #ffffff !important;
    }
</style>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title mb-0">Riwayat Peminjaman Buku</h2>
        
        <a href="{{ route('transaksi.pdf', ['month' => request('month'), 'year' => request('year')]) }}" class="btn btn-danger shadow-sm" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Cetak Laporan PDF
        </a>
    </div>

    {{-- System Flash Notification --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Filter Periode --}}
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <form action="{{ route('transaksi.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-auto">
                    <span class="text-secondary small fw-bold text-uppercase tracking-wider"><i class="fas fa-sliders-h me-1"></i> Filter Periode:</span>
                </div>
                <div class="col-6 col-sm-auto">
                    <select name="month" class="form-select form-filter border-gray-300">
                        <option value="">-- Semua Bulan --</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-sm-auto">
                    <select name="year" class="form-select form-filter border-gray-300">
                        <option value="">-- Semua Tahun --</option>
                        @foreach(range(date('Y') + 1, 2024) as $y) {{-- Ditambah range ke atas mengantisipasi data seeder 2025 --}}
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-auto d-flex gap-1">
                    <button type="submit" class="btn btn-green-main shadow-sm px-3">
                        <i class="fas fa-filter me-1"></i> Terapkan
                    </button>
                    @if(request('month') || request('year'))
                        <a href="{{ route('transaksi.index') }}" class="btn btn-light border text-secondary" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Utama Data Transaksi --}}
    <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center text-nowrap mb-0 ">
                    <thead>
                        <tr>
                            <th class="table-green-soft" width="3%">No</th>
                            <th class="table-green-soft" width="17%">Nama Peminjam</th>
                            <th class="table-green-soft" width="20%">Buku</th>
                            <th class="table-green-soft" width="8%">Jumlah</th> 
                            <th class="table-green-soft" width="13%">Peminjaman</th>
                            <th class="table-green-soft" width="12%">Jatuh Tempo</th>
                            <th class="table-green-soft" width="13%">Pengembalian</th>
                            <th class="table-green-soft" width="12%">Nilai Denda</th>
                            <th class="table-green-soft" width="10%">Status</th>
                            <th class="table-green-soft" width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $key => $loan)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $key }}</td>
                            
                            {{-- Kolom Peminjam --}}
                            <td class="text-start text-wrap">
                                <span class="fw-bold text-dark d-block" style="font-size: 0.95rem;">
                                    {{ $loan->anggota->nama_anggota ?? 'Anggota Dihapus' }}
                                </span>
                                <span class="badge bg-light text-secondary border mt-1" style="font-size: 0.75rem; font-weight: 500;">
                                    Kelas: {{ $loan->anggota->kelas ?? '-' }}
                                </span>
                            </td>
                            
                            {{-- Kolom Buku --}}
                            <td class="text-start text-wrap">
                                <span class="fw-medium text-slate-800 d-block" style="color: #334155; font-size: 0.9rem;">
                                    {{ $loan->eksemplar->buku->judul_buku ?? 'Katalog Dihapus' }}
                                </span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border font-monospace mt-1" style="font-size: 0.72rem;">
                                    {{ $loan->eksemplar->label_internal ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-dark bg-opacity-10 text-dark border fw-bold px-2 py-1" style="font-size: 0.85rem;">
                                    {{ $loan->jumlah_buku ?? 1 }} eks
                                </span>
                            </td>
                            
                            {{-- Waktu & Tanggal Pinjam --}}
                            <td>
                                <span class="fw-bold text-dark d-block">{{ \Carbon\Carbon::parse($loan->tanggal_peminjaman)->format('H:i') }}</span>
                                <span class="text-muted small d-block" style="font-size: 0.8rem;">
                                    {{ \Carbon\Carbon::parse($loan->tanggal_peminjaman)->format('d-m-Y') }}
                                </span>
                            </td>
                            
                            {{-- Tanggal Jatuh Tempo --}}
                            <td>
                                @php
                                    // Deteksi tipe pinjam: jika hari pinjam = hari jatuh tempo, berarti dibaca di tempat
                                    $isDibacaDiTempat = \Carbon\Carbon::parse($loan->tanggal_peminjaman)->isSameDay(\Carbon\Carbon::parse($loan->tanggal_jatuh_tempo));
                                @endphp

                                @if($isDibacaDiTempat)
                                    <span class="badge bg-light text-success" style="font-size: 0.75rem;">Transaksi Harian</span
                                @else
                                    <span class="text-dark fw-medium">{{ \Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->format('d-m-Y') }}</span>
                                @endif
                            </td>

                            {{-- Waktu & Tanggal Pengembalian (TERBARU) --}}
                            <td>
                                @if($loan->tanggal_pengembalian)
                                    <span class="fw-bold ">{{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('H:i') }}</span>
                                    <span class="text-muted small d-block" style="font-size: 0.8rem;">
                                        {{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d-m-Y') }}
                                    </span>
                                @else
                                    <span class="text-muted font-italic small">Belum Kembali</span>
                                @endif
                            </td>
                            
                            {{-- Nilai Denda --}}
                            <td class="fw-medium">
                                @if($loan->status == 'dikembalikan' || $loan->status == 'selesai')
                                    {{-- Menggunakan nominal statis hasil kalkulasi seeder di database --}}
                                    @if(($loan->denda ?? 0) > 0)
                                        <span class="text-danger fw-bold">
                                            Rp {{ number_format($loan->denda, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span>Rp 0</span>
                                    @endif
                                @elseif($loan->status == 'overdue' || $loan->status == 'terlambat')
                                    {{-- Kalkulasi realtime jika buku masih dibawa kabur/belum kembali --}}
                                    <span class="text-danger fw-bold animate-pulse">
                                        Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            
                            {{-- Badge Status --}}
                            <td>
                                @if($loan->status == 'dipinjam' || $loan->status == 'active')
                                    <span class="badge bg-warning text-dark px-2.5 py-1.5 border border-warning border-opacity-50 rounded-pill" style="font-size: 0.78rem; font-weight: 600;">Dipinjam</span>
                                @elseif($loan->status == 'dikembalikan' || $loan->status == 'selesai')
                                    <span class="badge bg-success bg-opacity-10 text-success px-2.5 py-1.5 border border-success border-opacity-50 rounded-pill" style="font-size: 0.78rem; font-weight: 600;">Selesai</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-2.5 py-1.5 border border-danger border-opacity-50 rounded-pill" style="font-size: 0.78rem; font-weight: 600;">Terlambat</span>
                                @endif
                            </td>
                            
                            {{-- Tombol Aksi --}}
                            <td>
                                @if($loan->status == 'dipinjam' || $loan->status == 'active')
                                    <form action="{{ route('transaksi.return', $loan->id_transaksi) }}" method="POST" onsubmit="return confirm('Proses pengembalian fisik eksemplar buku?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-primary py-1 px-3 w-100 fw-bold" style="font-size: 0.75rem;">
                                            Kembali
                                        </button>
                                    </form>
                                @elseif($loan->status == 'terlambat' || $loan->status == 'overdue')
                                    <form action="{{ route('transaksi.return', $loan->id_transaksi) }}" method="POST" onsubmit="return confirm('Pastikan denda keterlambatan telah dibayarkan?')">
                                        @csrf
                                        <button class="btn btn-sm btn-danger py-1 px-2 w-100 fw-bold" style="font-size: 0.75rem;">
                                            Bayar Denda
                                        </button>
                                    </form>
                                @else
                                    {{-- Ceklist jika transaksi sudah clean dan aman --}}
                                    <span class="text-success border border-success border-opacity-25 bg-success bg-opacity-10 rounded-circle p-1 d-inline-flex align-items-center justify-content-center" style="width: 24px; height: 24px;" title="Transaksi Selesai">
                                        <i class="fas fa-check" style="font-size: 0.75rem;"></i>
                                    </span>
                                @endif    
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data transaksi peminjaman pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 d-flex justify-content-end pagination-clean">
                {{ $transaksi->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    /* Menyembunyikan teks detail bawaan pagination Laravel (Showing x to x of x) */
    .pagination-clean nav .d-none.flex-shadow, 
    .pagination-clean nav div p.text-sm {
        display: none !important;
    }
    
    /* Memastikan pembungkus navigasi terdorong rapi ke kanan tanpa gangguan text box */
    .pagination-clean nav {
        display: flex;
        justify-content: flex-end;
        width: 100%;
    }
</style>
@endsection