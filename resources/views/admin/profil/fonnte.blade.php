@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pengaturan WhatsApp API (Fonnte)</h2>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="alert alert-info border-0 shadow-sm mb-4">
                    <i class="bi bi-info-circle me-2"></i> Token ini digunakan agar sistem dapat mengirimkan notifikasi dan tautan *reset* kata sandi ke WhatsApp siswa.
                </div>

                <form method="POST" action="{{ route('admin.profil.fonnte') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label for="fonnte_token" class="form-label fw-medium">Token API Fonnte</label>
                        <input type="text" class="form-control @error('fonnte_token') is-invalid @enderror" id="fonnte_token" name="fonnte_token" value="{{ old('fonnte_token', $fonnteToken) }}" required>
                        @error('fonnte_token') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Token</button>
                        <a href="{{ route('admin.profil.index') }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection