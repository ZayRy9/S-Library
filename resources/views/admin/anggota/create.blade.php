@extends('layouts.admin')

@section('content')
<style>
    .form-container {
        max-width: 650px;
        margin: 0 auto;
        padding-top: 20px;
    }
    .header-form-wrapper {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 40px;
    }
    .btn-back-circle {
        width: 40px;
        height: 40px;
        background-color: #000000;
        color: #ffffff !important;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: transform 0.2s ease, background-color 0.2s;
    }
    .btn-back-circle:hover {
        background-color: #212529;
        transform: scale(1.05);
    }
    .form-title {
        color: #1e293b;
        font-weight: 700;
        font-size: 1.6rem;
        margin: 0;
    }
    .custom-form-group {
        margin-bottom: 24px;
    }
    .custom-form-group label {
        font-weight: 600;
        color: #334155;
        font-size: 0.95rem;
        margin-bottom: 8px;
        display: block;
    }
    .custom-form-control {
        border: 1.5px solid #cbd5e1;
        border-radius: 12px !important;
        padding: 12px 16px;
        font-size: 0.95rem;
        color: #334155;
        background-color: #ffffff;
        transition: all 0.2s ease;
    }
    .custom-form-control:focus {
        border-color: #00695C;
        box-shadow: 0 0 0 3px rgba(0, 105, 92, 0.15);
        background-color: #ffffff;
    }
    /* Kustom Elemen Alert Info Catatan */
    .custom-alert-info {
        background-color: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 0.9rem;
        margin-top: 32px;
    }
    /* Area Tombol Aksi */
    .form-actions-wrapper {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin-top: 32px;
    }
    .btn-action-save {
        background-color: #00695C;
        color: #ffffff !important;
        font-weight: 600;
        padding: 10px 36px;
        border-radius: 12px;
        border: none;
        min-width: 140px;
        transition: all 0.2s;
    }
    .btn-action-save:hover {
        background-color: #004D40;
        box-shadow: 0 4px 12px rgba(0, 105, 92, 0.2);
    }
    .btn-action-cancel {
        background-color: #ffffff;
        color: #334155 !important;
        font-weight: 500;
        padding: 10px 36px;
        border-radius: 12px;
        border: 1.5px solid #00695C;
        min-width: 140px;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-action-cancel:hover {
        background-color: #f8fafc;
        border-color: #004D40;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<div class="form-container">
    <div class="header-form-wrapper">
        <a href="{{ route('buku.index') }}" class="btn-back-circle">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h2 class="form-title">Tambah Katalog Buku Baru</h2>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 mb-4" style="border-radius: 12px; background-color: #fef2f2; color: #991b1b;">
            <ul class="mb-0 py-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        
        <div class="custom-form-group">
            <label for="judul_buku">Judul Buku</label>
            <input type="text" name="judul_buku" id="judul_buku" class="form-control custom-form-control" value="{{ old('judul_buku', $sourceBuku->judul_buku ?? '') }}" required autocomplete="off">
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="custom-form-group">
                    <label for="pengarang">Penulis / Pengarang</label>
                    <input type="text" name="pengarang" id="pengarang" class="form-control custom-form-control" value="{{ old('pengarang', $sourceBuku->pengarang ?? '') }}" required autocomplete="off">
                </div>
            </div>
            <div class="col-md-6">
                <div class="custom-form-group">
                    <label for="penerbit">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" class="form-control custom-form-control" value="{{ old('penerbit', $sourceBuku->penerbit ?? '') }}" autocomplete="off">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="custom-form-group">
                    <label for="tahun_terbit">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control custom-form-control" value="{{ old('tahun_terbit', $sourceBuku->tahun_terbit ?? '') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-4">
                <div class="custom-form-group">
                    <label for="isbn">ISBN (Opsional)</label>
                    <input type="text" name="isbn" id="isbn" class="form-control custom-form-control" value="{{ old('isbn', $sourceBuku->isbn ?? '') }}" autocomplete="off">
                </div>
            </div>
            <div class="col-md-4">
                <div class="custom-form-group">
                    <label for="asal_buku">Asal Buku</label>
                    <select name="asal_buku" id="asal_buku" class="form-select custom-form-control" style="height: calc(2.25rem + 14px);">
                        <option value="Sumbangan" {{ (old('asal_buku', $sourceBuku->asal_buku ?? '') == 'Sumbangan') ? 'selected' : '' }}>Sumbangan</option>
                        <option value="Pembelian" {{ (old('asal_buku', $sourceBuku->asal_buku ?? '') == 'Pembelian') ? 'selected' : '' }}>Beli</option>
                        <option value="Dinas" {{ (old('asal_buku', $sourceBuku->asal_buku ?? '') == 'Dinas') ? 'selected' : '' }}>Bantuan</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="custom-alert-info shadow-sm">
            <i class="fas fa-info-circle me-1"></i> <strong>Catatan:</strong> Setelah menyimpan katalog ini, Anda dapat menambahkan Label RFID/Fisik buku pada menu "Eksemplar".
        </div>

        <div class="form-actions-wrapper">
            <a href="{{ route('buku.index') }}" class="btn-action-cancel">Batal</a>
            <button type="submit" class="btn-action-save shadow-sm">Simpan Katalog</button>
        </div>
    </form>
</div>
@endsection