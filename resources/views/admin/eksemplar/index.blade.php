@extends('layouts.admin')

@section('content')
<style>
    /* 1. BORDER HIJAU PERMANEN UNTUK FORM INPUT */
    .border-hijau-permanen {
        border: 1px solid #00695C !important;
        border-radius: 8px !important;
    }

    .border-hijau-permanen:focus {
        border-color: #004D40 !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 105, 92, 0.2) !important;
    }

    /* 2. THEME HEADER KARTU & TABEL (HIJAU SOFT MINT) */
    .bg-green-soft {
        background-color: #E0F2F1 !important; /* Soft Mint */
        color: #004D40 !important; /* Teks Hijau Gelap */
        border-bottom: 1px solid #b2dfdb !important;
    }

    .table-green-soft {
        background-color: #E0F2F1 !important;
        color: #004D40 !important;
        border-color: #b2dfdb !important;
    }

    /* 3. MATIKAN EFEK HOVER ABU-ABU TABEL */
    .table-clean-hover > tbody > tr:hover > * {
        background-color: transparent !important;
        color: inherit !important;
    }

    .table-bordered th, .table-bordered td {
        border-color: #e2e8f0 !important;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('buku.index') }}" 
        class="btn btn-sm rounded-3 px-3" 
        style="border: 1px solid #00695C; color: #00695C; font-weight: 500; background-color: #fff; transition: 0.2s;"
        onmouseover="this.style.backgroundColor='#00695C'; this.style.color='#fff';" 
        onmouseout="this.style.backgroundColor='#fff'; this.style.color='#00695C';">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Buku
    </a>
    
    <a href="{{ route('buku.eksemplar.pdf', $buku->id_buku) }}" class="btn btn-danger btn-sm rounded-3 px-3" target="_blank">
        <i class="fas fa-file-pdf me-1"></i> Cetak PDF Eksemplar
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-green-soft py-3">
                <h5 class="mb-0 fw-bold" style="font-size: 1rem;"><i class="fas fa-book me-2"></i>Detail Katalog Buku</h5>
            </div>
            <div class="card-body p-4">
                <h5 class="card-title fw-bold mb-3" style="color: #0f172a;">{{ $buku->judul_buku }}</h5>
                <hr class="text-muted my-3">
                <p class="card-text mb-2 fs-6"><strong>Kategori:</strong> <span class="text-secondary">{{ ucfirst($buku->kategori ?? '-') }}</span></p>
                <p class="card-text mb-2 fs-6"><strong>Pengarang:</strong> <span class="text-secondary">{{ $buku->pengarang }}</span></p>
                <p class="card-text mb-2 fs-6"><strong>Penerbit:</strong> <span class="text-secondary">{{ $buku->penerbit ?? '-' }}</span></p>
                <p class="card-text mb-2 fs-6"><strong>Tahun:</strong> <span class="text-secondary">{{ $buku->tahun_terbit ?? '-' }}</span></p>
                <p class="card-text mb-2 fs-6"><strong>ISBN:</strong> <span class="text-secondary">{{ $buku->isbn ?? '-' }}</span></p>
                <p class="card-text mb-0 fs-6"><strong>Asal:</strong> <span class="text-secondary">{{ $buku->asal_buku ?? '-' }}</span></p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if(session('success'))
            <div class="alert border-0 text-white shadow-sm mb-3" style="background-color: #00695C; border-radius: 8px;">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert bg-danger border-0 text-white shadow-sm mb-3" style="border-radius: 8px;">
                <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        <div class="card shadow-sm mb-4 border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-green-soft py-3">
                <h5 class="mb-0 fw-bold" style="font-size: 1rem;"><i class="fas fa-plus-circle me-2"></i>Tambah Eksemplar Fisik</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('buku.eksemplar.store', $buku->id_buku) }}" method="POST" class="row align-items-end g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small"><i class="fas fa-barcode me-1"></i> Label Internal</label>
                        <input type="text" name="label_internal" class="form-control border-hijau-permanen py-2" placeholder="Masukkan kode label internal" required>
                        @error('label_internal')
                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Status Awal</label>
                        <select name="status" class="form-select border-hijau-permanen py-2">
                            <option value="tersedia">Tersedia</option>
                            <option value="hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn text-white w-100 py-2 fw-semibold shadow-sm" style="background-color: #00695C; border-radius: 8px;">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="mb-0 fw-bold text-dark" style="font-size: 1rem;">
                    <i class="fas fa-list me-2" style="color: #00695C;"></i>Daftar Eksemplar Buku (<span class="text-medium" style="color: #00695C;">{{ $eksemplar->count() }} Fisik</span>)
                </h5>
            </div>
            
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-clean-hover align-middle text-center mb-0">
                        <thead>
                            <tr>
                                <th class="table-green-soft" width="8%">No</th>
                                <th class="table-green-soft" width="47%">Label Internal</th>
                                <th class="table-green-soft" width="30%">Status Fisik</th>
                                <th class="table-green-soft" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($eksemplar as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-light text-dark px-3 py-1 fs-6 fw-normal">
                                        {{ $item->label_internal }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->status == 'tersedia')
                                        <span class="badge bg-success px-3 py-1.5 rounded-pill" style="font-size: 0.8rem; font-weight: 500;">Tersedia</span>
                                    @elseif($item->status == 'dipinjam')
                                        <span class="badge bg-warning text-dark px-3 py-1.5 rounded-pill" style="font-size: 0.8rem; font-weight: 500;">Dipinjam</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-1.5 rounded-pill" style="font-size: 0.8rem; font-weight: 500;">Hilang</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('buku.eksemplar.destroy', [$buku->id_buku, $item->id_eksemplar]) }}" method="POST" onsubmit="return confirm('Yakin menghapus eksemplar fisik buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-3" title="Hapus Fisik">
                                            <i class="fas fa-trash px-1"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted small">Belum ada data eksemplar fisik terdaftar untuk buku ini. Silakan masukkan nomor barcode di atas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection