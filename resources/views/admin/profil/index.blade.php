@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        {{-- Header --}}
        <div class="col-12 mb-4">
            <h2 class="fw-bold">Account Settings</h2>
        </div>

        {{-- Sidebar Menu Internal --}}
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-3">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start py-3" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab">
                            Info Pustakawan
                        </button>
                        <button class="nav-link text-start py-3" id="pills-token-tab" data-bs-toggle="pill" data-bs-target="#pills-token" type="button" role="tab">
                            Token Fonnte
                        </button>
                        <button class="nav-link text-start py-3" id="pills-management-tab" data-bs-toggle="pill" data-bs-target="#pills-management" type="button" role="tab">
                            Manajemen Pustakawan
                        </button>
                        <button class="nav-link text-start py-3" id="pills-password-tab" data-bs-toggle="pill" data-bs-target="#pills-password" type="button" role="tab">
                            Ganti Kata Sandi
                        </button>
                        
                        <hr class="my-2 text-muted">
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-danger text-start py-3 w-100 border-0 bg-transparent">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Content Area --}}
        <div class="col-lg-9">
            <div class="tab-content" id="v-pills-tabContent">
                
                {{-- Tab 1: Info Pustakawan --}}
                <div class="tab-pane fade show active" id="pills-profile" role="tabpanel">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Profil Pustakawan</h5>
                            <a href="{{ route('admin.profil.edit') }}" class="btn btn-outline-secondary btn-sm px-3">Edit <i class="bi bi-pencil ms-1"></i></a>
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 80px; height: 80px; font-size: 2rem;">
                                {{ strtoupper(substr($user->pustakawan->nama_pustakawan ?? 'A', 0, 1)) }}
                            </div>
                            <div class="ms-4">
                                <h4 class="mb-1 fw-bold">{{ $user->pustakawan->nama_pustakawan ?? 'Admin' }}</h4>
                                <p class="text-muted mb-0">Pustakawan &bull; {{ $user->pustakawan->alamat ?? 'Lokasi Tidak Set' }}</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Nama Lengkap</label>
                                <span class="fw-medium">{{ $user->pustakawan->nama_pustakawan ?? '-' }}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Username</label>
                                <span class="fw-medium">{{ $user->username }}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Email</label>
                                <span class="fw-medium">{{ $user->pustakawan->email ?? '-' }}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Bio / Jabatan</label>
                                <span class="fw-medium text-primary">Pustakawan Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 2: Token Fonnte --}}
                <div class="tab-pane fade" id="pills-token" role="tabpanel">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Token WhatsApp API</h5>
                            <a href="{{ route('admin.profil.fonnte.edit') }}" class="btn btn-outline-secondary btn-sm px-3">Edit</a>
                        </div>
                        <p class="text-muted">Gunakan token ini untuk menghubungkan sistem dengan layanan Fonnte.</p>
                        <div class="bg-light p-3 rounded border text-break">
                            <code>{{ $user->token_fonnte ?? 'Token belum diatur' }}</code>
                        </div>
                    </div>
                </div>

                {{-- Tab 3: Manajemen Pustakawan --}}
                <div class="tab-pane fade" id="pills-management" role="tabpanel">
                    <div class="card border-0 shadow-sm p-4 text-center py-5">
                        <i class="bi bi-people fs-1 text-muted mb-3"></i>
                        <h5>Manajemen Tim Pustakawan</h5>
                        <p class="text-muted">Kelola akses dan data pustakawan lainnya di sini.</p>
                        <a href="{{ route('pustakawan.index') }}" class="btn btn-primary mx-auto">Buka Manajemen</a>
                    </div>
                </div>

                {{-- Tab 4: Ganti Password --}}
                <div class="tab-pane fade" id="pills-password" role="tabpanel">
                    <div class="card border-0 shadow-sm p-4 text-center py-5">
                        <i class="bi bi-shield-lock fs-1 text-muted mb-3"></i>
                        <h5>Keamanan Akun</h5>
                        <p class="text-muted">Pastikan kata sandi Anda kuat dan diperbarui secara berkala.</p>
                        <a href="{{ route('admin.profil.password.edit') }}" class="btn btn-dark mx-auto">Ganti Kata Sandi</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    /* Styling agar mirip gambar */
    .nav-pills .nav-link {
        color: #6c757d;
        font-weight: 500;
        border-radius: 8px;
        margin-bottom: 5px;
    }
    .nav-pills .nav-link.active {
        background-color: #f0f4ff;
        color: #0d6efd;
    }
    .card {
        border-radius: 12px;
    }
    .text-muted {
        color: #8e94a9 !important;
    }
</style>
@endsection