@extends('layouts.admin')

@section('content')
<style>
    /* 1. BORDER HIJAU SEJAK AWAL (PERMANEN) */
    .border-hijau-permanen {
        border: 1px solid #00695C !important; /* Warna hijau utama */
        border-radius: 8px !important;
    }

    /* Efek sedikit bersinar saat input diklik agar lebih interaktif */
    .border-hijau-permanen:focus {
        border-color: #004D40 !important; /* Hijau agak gelap saat diklik */
        box-shadow: 0 0 0 0.25rem rgba(0, 105, 92, 0.2) !important;
    }

    /* 2. KUSTOMISASI TOMBOL CHOOSE FILE (BOOTSTRAP 5 WAY) */
    /* Mengubah tombol "Choose File" bawaan Bootstrap menjadi hijau muda / abu manis */
    .input-file-id::file-selector-button {
        background-color: #E0F2F1 !important; /* Warna soft mint */
        color: #00695C !important;
        font-weight: 600;
        border-right: 1px solid #00695C !important;
        border-top: none !important;
        border-left: none !important;
        border-bottom: none !important;
        padding: 0.375rem 0.75rem;
    }

    .input-file-id::file-selector-button:hover {
        background-color: #B2DFDB !important;
        cursor: pointer;
    }
</style>

<div class="d-flex justify-content-center align-items-start py-3">
    
    <div class="card shadow-sm bg-white" style="max-width: 800px; width: 100%; border-radius: 14px; border: 1px solid #e2e8f0; border-top: 5px solid #00695C;">
        
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom" style="border-color: #f1f5f9 !important;">
                <a href="{{ route('buku.index') }}" class="btn btn-light rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f8fafc;">
                    <i class="fas fa-arrow-left text-secondary" style="font-size: 0.9rem;"></i>
                </a>
                <div>
                    <h5 class="mb-0 fw-bold" style="color: #0f172a; letter-spacing: -0.3px;">Edit Katalog Buku</h5>
                    <small class="text-muted">Perbarui detail informasi arsip buku perpustakaan</small>
                </div>
            </div>

            <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold text-secondary small">Judul Buku</label>
                        <input type="text" name="judul_buku" class="form-control border-hijau-permanen" value="{{ old('judul_buku', $buku->judul_buku) }}" placeholder="Masukkan judul lengkap buku" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Kategori Buku</label>
                        <select name="kategori" class="form-select border-hijau-permanen" required>
                            <option value="modul" {{ old('kategori', $buku->kategori) == 'modul' ? 'selected' : '' }}>Modul</option>
                            <option value="umum" {{ old('kategori', $buku->kategori) == 'umum' ? 'selected' : '' }}>Umum</option>
                            <option value="sastra" {{ old('kategori', $buku->kategori) == 'sastra' ? 'selected' : '' }}>Sastra</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small">Penulis / Pengarang</label>
                        <input type="text" name="pengarang" class="form-control border-hijau-permanen" value="{{ old('pengarang', $buku->pengarang) }}" placeholder="Nama penulis" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control border-hijau-permanen" value="{{ old('penerbit', $buku->penerbit) }}" placeholder="Nama perusahaan penerbit">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control border-hijau-permanen" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" placeholder="Contoh: 2024">
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">ISBN</label>
                        <input type="text" name="isbn" class="form-control border-hijau-permanen" value="{{ old('isbn', $buku->isbn) }}" placeholder="Kode unik ISBN jika ada">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary small">Asal Buku</label>
                        <select name="asal_buku" class="form-select border-hijau-permanen" style="border-radius: 8px;">
                            <option value="Sumbangan" {{ old('asal_buku', $buku->asal_buku) == 'Sumbangan' ? 'selected' : '' }}>Sumbangan</option>
                            <option value="Pembelian" {{ old('asal_buku', $buku->asal_buku) == 'Pembelian' ? 'selected' : '' }}>Pembelian Sekolah</option>
                            <option value="Dinas" {{ old('asal_buku', $buku->asal_buku) == 'Dinas' ? 'selected' : '' }}>Dropping Dinas</option>
                            <option value="Lainnya" {{ old('asal_buku', $buku->asal_buku) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="p-3 mb-4" style="background-color: #f8fafc; border: 1px dashed #00695C; border-radius: 10px;">
                    <label class="form-label fw-semibold text-dark small mb-2">Sampul / Cover Buku</label>
                    
                    <div class="input-group border-hijau-permanen bg-white">
                        <label class="input-group-text btn" for="cover_buku" style="background-color: #E0F2F1; color: #00695C; font-weight: 600; border: none;">
                            <i class="fas fa-image me-1"></i> Pilih Sampul
                        </label>
                        <input type="file" name="cover_buku" id="cover_buku" class="form-control input-file-id" accept="image/*" style="display: none;">
                        <span id="file-chosen" class="form-control border-0 text-muted small d-flex align-items-center bg-transparent">Belum ada file dipilih</span>
                    </div>
                    
                    @if($buku->cover_buku)
                        <div class="d-flex align-items-start gap-3 mt-3 p-2 bg-white rounded shadow-sm border" style="max-width: max-content;">
                            <img src="{{ asset('storage/' . $buku->cover_buku) }}" alt="Cover Buku" style="max-height: 90px; border-radius: 4px;" class="img-thumbnail">
                            <div>
                                <span class="text-secondary d-block fw-medium" style="font-size: 0.75rem;">File Aktif Saat Ini</span>
                                <span class="text-muted d-block text-truncate small" style="max-width: 150px;">{{ basename($buku->cover_buku) }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: #f1f5f9 !important;">
                    <a href="{{ route('buku.index') }}" class="btn btn-light px-4 fw-medium text-secondary" style="border-radius: 8px; font-size: 0.95rem;">Batal</a>
                    <button type="submit" class="btn text-white px-4 fw-semibold shadow-sm" style="background-color: #00695C; border-radius: 8px; font-size: 0.95rem;">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    const fileInput = document.getElementById('cover_buku');
    const fileChosen = document.getElementById('file-chosen');

    fileInput.addEventListener('change', function(){
        if(this.files.length > 0) {
            fileChosen.textContent = this.files[0].name;
            fileChosen.classList.remove('text-muted');
            fileChosen.classList.add('text-dark', 'fw-medium');
        } else {
            fileChosen.textContent = "Belum ada file dipilih";
            fileChosen.classList.remove('text-dark', 'fw-medium');
            fileChosen.classList.add('text-muted');
        }
    });
</script>
@endsection