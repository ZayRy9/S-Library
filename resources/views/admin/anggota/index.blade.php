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
    .custom-table tbody tr:hover > * {
        background-color: transparent !important; /* Mencegah perubahan warna latar belakang */
        color: inherit !important; /* Mempertahankan warna teks asli */
    }

    /* Custom Styling untuk Tombol Aksi Operasional (Warna Asli Dipertahankan) */
    .btn-action-edit {
        background-color: #FFB300;
        color: #ffffff !important;
        border-radius: 8px;
        padding: 6px 10px;
        transition: all 0.2s;
    }
    .btn-action-edit:hover {
        background-color: #FF8F00;
    }
    
    .btn-action-delete {
        background-color: #E53935;
        color: #ffffff !important;
        border-radius: 8px;
        padding: 6px 10px;
        transition: all 0.2s;
    }
    .btn-action-delete:hover {
        background-color: #C62828;
    }

    /* Styling Link WhatsApp */
    .wa-link {
        color: #334155;
        transition: color 0.2s;
    }
    .wa-link:hover {
        color: #25D366 !important;
    }

    /* Kustomisasi Navigasi Pagination Laravel */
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

    /* Pastikan pembungkus navigasi terdorong rapi ke kanan */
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
    <h2 class="page-title mb-0">Anggota Perpustakaan</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('anggota.pdf') }}" class="btn btn-danger px-3 shadow-sm" target="_blank" style="background-color: #E53935; border: none; border-radius: 10px;">
            <i class="fas fa-file-pdf me-1"></i> Cetak PDF
        </a>
        
        <a href="{{ route('anggota.create') }}" class="btn btn-primary px-3 shadow-sm" style="background-color: #2979FF; border: none; border-radius: 10px;">
            <i class="fas fa-user-plus me-1"></i> Tambah Anggota
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-3 border-0 shadow-sm" style="background-color: #E0F2F1; color: #004D40; border-radius: 10px;">
        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-bordered custom-table align-middle text-center text-nowrap mb-0">
                <thead>
                    <tr>
                        <th class="table-green-soft" width="60">No</th>
                        <th class="table-green-soft" class="text-start">Nama</th>
                        <th class="table-green-soft" width="100">Kelas</th>
                        <th class="table-green-soft">Nomor WhatsApp</th>
                        <th class="table-green-soft" width="180">UID RFID</th>
                        <th class="table-green-soft" width="120">Aksi</th> 
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggota as $key => $item)
                    <tr>
                        {{-- Penomoran Pagination agar berlanjut di halaman berikutnya --}}
                        <td>{{ $anggota->firstItem() + $key }}.</td>
                        
                        {{-- Kolom Nama & Kelas --}}
                        <td class="text-start fw-medium text-dark">{{ $item->nama_anggota }}</td>
                        <td>{{ $item->kelas }}</td>
                        
                        {{-- Kolom WhatsApp --}}
                        <td>
                            @if($item->no_wa)
                                <a href="https://wa.me/{{ $item->no_wa }}" target="_blank" class="text-decoration-none wa-link fw-medium">
                                    <i class="fab fa-whatsapp text-success me-1"></i>{{ $item->no_wa }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        {{-- Kolom UID RFID --}}
                        <td>
                            @if($item->uid_rfid)
                                <span class="badge bg-success bg-opacity-10 text-success border font-monospace px-2.5 py-1.5" style="font-size: 0.82rem;">
                                    <i class="fas fa-id-card me-1"></i>{{ $item->uid_rfid }}
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border px-2.5 py-1.5" style="font-size: 0.8rem;">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Belum Terikat
                                </span>
                            @endif
                        </td>
                        
                        
                        
                        {{-- Kolom Aksi (Tombol Edit & Hapus yang Sudah Diperbaiki) --}}
                        <td>
                            {{-- Tombol Edit --}}
                            <a href="{{ route('anggota.edit', $item->id_anggota) }}" class="btn btn-sm btn-action-edit border-0 shadow-sm" title="Ubah Data">
                                <i class="fas fa-pen-to-square"></i>
                            </a>
                
                            {{-- Form Hapus --}}
                            <form action="{{ route('anggota.destroy', $item->id_anggota) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini? Data presensi dan peminjaman juga akan terhapus.')">
                                @csrf
                                @method('DELETE') {{-- 💡 Menggunakan directive bawaan Laravel yang benar --}}
                                <button type="submit" class="btn btn-sm btn-action-delete border-0 shadow-sm" title="Hapus Anggota">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-folder-open d-block mb-2 fs-2 text-secondary"></i>
                            Belum ada data anggota perpustakaan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 d-flex justify-content-end pagination-clean">
            {{ $anggota->links() }}
        </div>
    </div>
</div>
@endsection