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
    .custom-form-control:disabled {
        background-color: #ffffff;
        border-color: #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
    }
    /* Area Tombol Aksi di Bagian Bawah */
    .form-actions-wrapper {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin-top: 40px;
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
    /* Menghilangkan tanda spin arrow pada input type="number" */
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
        <a href="{{ route('anggota.index') }}" class="btn-back-circle">
            <i class="fas fa-chevron-left"></i>
        </a>
        <h2 class="form-title">     Edit Data Anggota</h2>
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

    <form action="{{ route('anggota.update', $anggota->id_anggota) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="custom-form-group">
            <label for="nama_anggota">Nama Anggota</label>
            <input type="text" name="nama_anggota" id="nama_anggota" class="form-control custom-form-control" value="{{ old('nama_anggota', $anggota->nama_anggota) }}" required autocomplete="off">
        </div>

        <div class="custom-form-group">
            <label for="kelas">Kelas</label>
            <input type="text" name="kelas" id="kelas" class="form-control custom-form-control" value="{{ old('kelas', $anggota->kelas) }}" required autocomplete="off">
        </div>
        
        <div class="custom-form-group">
            <label for="no_wa">Nomor WhatsApp</label>
            <input type="number" name="no_wa" id="no_wa" class="form-control custom-form-control" value="{{ old('no_wa', $anggota->no_wa) }}" required autocomplete="off">
        </div>

        <div class="custom-form-group">
            <label for="rfid_field">UID RFID</label>
            <input type="text" id="rfid_field" class="form-control custom-form-control" value="{{ $anggota->uid_rfid }}" disabled>
        </div>

        <div class="form-actions-wrapper">
            <a href="{{ route('anggota.index') }}" class="btn-action-cancel">Batal</a>
            <button type="submit" class="btn-action-save shadow-sm">Update Data</button>
        </div>
    </form>
</div>
@endsection