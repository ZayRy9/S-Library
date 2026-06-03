@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Data Pustakawan</h2>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('pustakawan.update', $pustakawan->id_pustakawan) }}">
                    @csrf
                    @method('PATCH')

                    <h5 class="fw-bold mb-3 text-primary">Info Pustakawan</h5>
                    
                    <div class="mb-3">
                        <label for="nama_pustakawan" class="form-label fw-medium">Nama Lengkap</label>
                        <input type="text" class="form-control @error('nama_pustakawan') is-invalid @enderror" id="nama_pustakawan" name="nama_pustakawan" value="{{ old('nama_pustakawan', $pustakawan->nama_pustakawan) }}" required>
                        @error('nama_pustakawan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $pustakawan->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr class="text-muted mb-4">
                    <h5 class="fw-bold mb-3 text-primary">Kredensial Login</h5>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-medium">Username Login</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $pustakawan->user->username ?? '') }}" required>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-medium">Kata Sandi Baru <span class="text-muted fw-normal">(Kosongkan jika tidak ingin diubah)</span></label>
                        <input type="password" class="form-control bg-light @error('password') is-invalid @enderror" id="password" name="password" placeholder="Ketik sandi baru untuk mereset">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui Data</button>
                        <a href="{{ route('pustakawan.index') }}" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection