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

    /* Menyembunyikan teks detail bawaan pagination Laravel (Showing x to x of x) */
    .pagination-clean nav > div:first-child {
        display: none !important;
    }
    .pagination-clean nav p.text-sm {
        display: none !important;
    }

    /* Pastikan blok murni berisi tombol angka didorong penuh ke kanan */
    .pagination-clean nav {
        width: 100%;
        display: flex;
        justify-content: flex-end;
    }
    .pagination-clean nav > div:last-child {
        box-shadow: none !important;
        border: none !important;
        background: transparent !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0">Detail Buku</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Koleksi
        </a>
        <a href="{{ route('buku.pdf') }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> Cetak PDF
        </a>
    </div>
</div>

<div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center text-nowrap mb-0">
                <thead>
                    <tr>
                        <th class="table-green-soft" width="5%">No</th>
                        <th class="table-green-soft" width="25%">Judul Buku</th>
                        <th class="table-green-soft" width="20%">Pengarang</th>
                        <th class="table-green-soft" width="15%">Penerbit</th>
                        <th class="table-green-soft" width="10%">Tahun Terbit</th>
                        <th class="table-green-soft" width="10%">ISBN</th> 
                        <th class="table-green-soft" width="15%">Cover Buku</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $item)
                    <tr>
                        <td>{{ $loop->iteration + $buku->firstItem() - 1 }}</td>
                        <td class="text-wrap text-start fw-medium" style="color: #1e293b;">
                            {{ $item->judul_buku }}
                        </td>
                        <td>{{ $item->pengarang }}</td>
                        <td>{{ $item->penerbit ?? '-' }}</td>
                        <td>{{ $item->tahun_terbit ?? '-' }}</td>
                        <td>{{ $item->isbn ?? '-' }}</td>
                        <td>
                            @if($item->cover_buku)
                                <img src="{{ asset('storage/' . $item->cover_buku) }}" alt="Cover" style="max-height: 60px; border-radius: 4px;" class="img-thumbnail shadow-sm">
                            @else
                                <span class="text-muted small">Tidak ada cover</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Data buku tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 d-flex justify-content-end pagination-clean">
            {{ $buku->links() }}
        </div>
    </div>
</div>
@endsection