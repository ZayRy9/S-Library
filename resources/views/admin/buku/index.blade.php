@extends('layouts.admin')

@section('content')
<style>
    /* Mengubah warna judul halaman agar selaras dengan tema utama */
    .page-title {
        color: #0f172a;
        font-weight: 700;
    }

    /* Mengubah warna latar belakang header tabel menjadi Hijau Soft */
    .table-green-soft {
        background-color: #E0F2F1 !important; /* Soft Mint / Hijau Lembut */
        color: #004D40 !important; /* Teks hijau gelap untuk kontras yang baik */
        border-color: #b2dfdb !important;
    }

    /* Menyamakan garis pembatas tabel agar lebih menyatu dengan warna hijau lembut */
    .table-bordered th, .table-bordered td {
        border-color: #e2e8f0 !important;
    }

    /* MATIKAN EFEK HOVER ABU-ABU PADA BARIS TABEL */
    .table-hover > tbody > tr:hover > * {
        background-color: transparent !important; /* Mencegah perubahan warna latar belakang */
        color: inherit !important; /* Mempertahankan warna teks asli */
    }

    /* Kustomisasi Navigasi Pagination Laravel agar menggunakan tema hijau perpustakaan */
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

    /* Fokus Efek Input Cari */
    .form-search:focus {
        border-color: #00695C !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 105, 92, 0.25) !important;
    }

    .btn-search-green {
        background-color: #00695C !important;
        color: #ffffff !important;
        border: none;
    }

    .btn-search-green:hover {
        background-color: #004D40 !important;
        color: #ffffff !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0">Katalog Buku</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('buku.detailTable') }}" class="btn btn-secondary" title="Lihat Detail Tabel Buku">
            <i class="fas fa-table"></i> Detail Buku
        </a>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Koleksi
        </a>
        <a href="{{ route('buku.pdf', ['search' => request('search')]) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </a>
    </div>
</div>

<!-- ========================
     BARIS FILTER PENCARIAN BUKU 
     ======================== -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('buku.index') }}" method="GET" class="row g-2 justify-content-end">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 form-search" 
                           placeholder="Cari judul, pengarang, atau isbn..." value="{{ request('search') }}">
                    @if(request('search'))
                        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary border-start-0 border-end-0 text-muted d-flex align-items-center bg-transparent" title="Bersihkan Pencarian">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                    <button class="btn btn-search-green" type="submit">Cari</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center text-nowrap mb-0">
                <thead>
                    <tr>
                        <th class="table-green-soft" width="5%">No</th>
                        <th class="table-green-soft" width="25%">Judul Buku</th>
                        <th class="table-green-soft" width="20%">Pengarang</th>
                        <th class="table-green-soft" width="15%">Kategori</th>
                        <th class="table-green-soft" width="20%">Stok Buku</th> 
                        <th class="table-green-soft" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $item)
                    @php
                        // Logika perhitungan ketersediaan buku
                        $totalCopies = $item->eksemplar->count();
                        $tersedia    = $item->eksemplar->where('status', 'tersedia')->count();
                        $dipinjam    = $item->eksemplar->where('status', 'dipinjam')->count();
                        $terlambat   = 0; 
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration + $buku->firstItem() - 1 }}</td>
                        <td class="text-wrap text-start fw-medium" style="color: #1e293b;">
                            {{ $item->judul_buku }}
                        </td>
                        <td class="text-wrap text-start fw-medium" style="color: #1e293b;">{{ $item->pengarang }}</td>
                        <td>
                            <span class="badge bg-light text-dark px-2 py-1" style="font-size: 0.8rem; font-weight: 500;">
                                {{ ucfirst($item->kategori ?? '-') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column align-items-center" style="font-size: 0.8rem;">
                                <span class="badge bg-primary w-100 mb-1 py-1">Total: {{ $totalCopies }} eks</span>
                                <div class="d-flex gap-1 w-100 justify-content-center">
                                    <span class="badge bg-success w-100 py-1" title="Tersedia">Tersedia: {{ $tersedia }}</span>
                                    <span class="badge bg-warning text-dark w-100 py-1" title="Dipinjam">Dipinjam: {{ $dipinjam }}</span>
                                    <span class="badge bg-danger w-100 py-1" title="Terlambat">Terlambat: {{ $terlambat }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('buku.eksemplar.index', $item->id_buku) }}" class="btn btn-sm btn-secondary" title="Eksemplar">
                                <i class="fas fa-layer-group"></i>
                            </a>
                            <a href="{{ route('buku.edit', $item->id_buku) }}" class="btn btn-sm btn-warning text-dark" title="Edit Katalog">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('buku.destroy', $item->id_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus katalog buku ini beserta seluruh fisiknya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Data buku tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 d-flex justify-content-end pagination-clean">
            {{ $buku->appends(['search' => request('search')])->links() }}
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
