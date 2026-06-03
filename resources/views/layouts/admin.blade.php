<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S-Library Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #00695C;
            --active-bg: #E0F2F1; /* Soft Mint untuk menu aktif */
            --active-text: #00695C;
            --text-muted: #64748B;
        }
        
        body { 
            background-color: #f8fafc; 
            font-family: 'Inter', sans-serif; 
        }
    
        .sidebar { 
            width: 250px !important; 
            min-height: 100vh; 
            background: #ffffff; 
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

        .brand-section {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-title {
            font-size: 1.2rem;
            fw-bold: 700;
            color: #0f172a;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .mt-3 svg {
            width: 20px !important;
            height: 20px !important;
            display: inline-block;
        }
    
        .sidebar .nav-pills {
            padding: 0 12px;
        }

        .sidebar a { 
            color: #475569; 
            text-decoration: none; 
            display: flex; 
            align-items: center;
            padding: 12px 16px; 
            margin: 4px 0;
            transition: all 0.2s ease;
            font-size: 0.95rem;
            font-weight: 500;
            border-radius: 10px;
        }
    
        .sidebar a i {
            font-size: 1.15rem;
            width: 24px;
            margin-right: 12px;
            color: #64748b;
            transition: color 0.2s ease;
        }
    
        .sidebar a:hover { 
            color: var(--primary-color); 
            background: #f1f5f9;
        }

        .sidebar a:hover i {
            color: var(--primary-color);
        }
    
        .sidebar a.active { 
            background: var(--active-bg); 
            color: var(--active-text) !important; 
            font-weight: 600; 
        }

        .sidebar a.active i {
            color: var(--active-text) !important;
        }

        /* --- MODERN FOOTER PROFILE COMPONENT --- */
        .profile-container {
            padding: 20px 16px;
            margin-top: auto;
            border-top: 1px solid #f1f5f9;
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding: 4px;
        }

        .avatar-initial {
            width: 44px;
            height: 44px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(0,105,92,0.2);
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .profile-info .user-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .role-badge {
            background: #00695C;
            color: white;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            align-self: flex-start;
        }

        .btn-logout-sidebar {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px 16px;
            background: transparent;
            color: #ef4444;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-logout-sidebar i {
            font-size: 1.2rem;
            margin-right: 12px;
        }

        .btn-logout-sidebar:hover {
            background: #fef2f2;
            color: #dc2626;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar flex-shrink-0">
        <div class="brand-section">
            <img src="{{ asset('images/S-Library.png') }}" alt="Logo" style="width: 32px; height: 32px;">
            <h1 class="brand-title">Salafiyah Library</h1>
        </div>
        
        <ul class="nav nav-pills flex-column mb-auto">
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Anggota</a></li>
            <li><a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}"><i class="fas fa-book-open"></i> Buku</a></li>
            <li><a href="{{ route('presensi.index') }}" class="{{ request()->routeIs('presensi.*') ? 'active' : '' }}"><i class="fas fa-clock"></i> Presensi</a></li>
            <li><a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}"><i class="fas fa-exchange-alt"></i> Transaksi</a></li>
            {{-- <li><a href="{{ route('denda.index') }}" class="{{ request()->routeIs('denda.*') ? 'active' : '' }}"><i class="fas fa-wallet"></i> Denda</a></li> --}}
        </ul>
        
        <div class="profile-container">
            <div class="profile-card">
                @php
                    // 1. Ambil data nama lengkap dari tabel pustakawan, jika tidak ada fallback ke username
                    $namaLengkap = Auth::user()->pustakawan->nama_pustakawan ?? Auth::user()->username ?? 'Pustakawan';
                    
                    // 2. Pecah nama berdasarkan spasi untuk mengambil nama depan saja
                    $namaDepan = explode(' ', trim($namaLengkap))[0];
                    
                    // 3. Ambil data jabatan dari tabel pustakawan
                    $jabatan = Auth::user()->pustakawan->jabatan ?? 'Staf Perpustakaan';
                    
                    // 4. Ambil huruf pertama untuk inisial avatar
                    $inisial = strtoupper(substr($namaDepan, 0, 1));
                @endphp
        
                <div class="avatar-initial">
                    {{ $inisial }}
                </div>
                
                <div class="profile-info">
                    <span class="user-name text-truncate" title="{{ $namaLengkap }}">{{ $namaDepan }}</span>
                    <span class="role-badge">{{ $jabatan }}</span>
                </div>
            </div>
        
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout-sidebar border-0">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="flex-grow-1 p-4" style="height: 100vh; overflow-y: auto;">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>