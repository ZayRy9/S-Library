<?php

use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\EksemplarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\PustakawanController; // ✅ TAMBAHAN: Import Controller Pustakawan
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// =========================================================================
// ROUTE DASHBOARD & ADMIN 
// =========================================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    
    // --- Route Profil Admin & Pengaturan (Akun Sendiri) ---
    Route::get('/profil', [ProfilController::class, 'index'])->name('admin.profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('admin.profil.edit');
    Route::patch('/profil/update', [ProfilController::class, 'update'])->name('admin.profil.update');
    Route::delete('/profil/destroy', [ProfilController::class, 'destroy'])->name('admin.profil.destroy');
    Route::patch('/profil/password', [ProfilController::class, 'updatePassword'])->name('admin.profil.password');
    Route::patch('/profil/fonnte', [ProfilController::class, 'updateFonnte'])->name('admin.profil.fonnte');
    Route::get('/profil/password', [ProfilController::class, 'editPassword'])->name('admin.profil.password.edit');
    Route::get('/profil/fonnte', [ProfilController::class, 'editFonnte'])->name('admin.profil.fonnte.edit');
    
    // --- ✅ TAMBAHAN: Route Manajemen Pustakawan (Kelola Akun Admin Lain) ---
    Route::resource('pustakawan', PustakawanController::class);
    
    // --- Routes PDF ---
    Route::get('/anggota/pdf', [AnggotaController::class, 'exportPdf'])->name('anggota.pdf');
    Route::get('/buku/pdf', [BukuController::class, 'exportPdf'])->name('buku.pdf');
    Route::get('/buku/{buku}/eksemplar/pdf', [EksemplarController::class, 'exportPdf'])->name('buku.eksemplar.pdf');
    Route::get('/presensi/pdf', [PresensiController::class, 'exportPdf'])->name('presensi.pdf');
    Route::get('/transaksi/pdf', [TransaksiController::class, 'exportPdf'])->name('transaksi.pdf');
    Route::get('/denda/pdf', [TransaksiController::class, 'exportFinesPdf'])->name('denda.pdf');
    
    Route::get('/buku/detail-tabel', [BukuController::class, 'detailTable'])->name('buku.detailTable');
    // --- Route CRUD Buku & Eksemplar ---
    Route::resource('buku', BukuController::class);
    Route::get('/buku/{id}/copy', [BukuController::class, 'createCopy'])->name('buku.copy');
    Route::get('/buku/{buku}/eksemplar', [EksemplarController::class, 'index'])->name('buku.eksemplar.index');
    Route::post('/buku/{buku}/eksemplar', [EksemplarController::class, 'store'])->name('buku.eksemplar.store');
    Route::delete('/buku/{buku}/eksemplar/{eksemplar}', [EksemplarController::class, 'destroy'])->name('buku.eksemplar.destroy');
    
    // --- Route CRUD Anggota ---
    Route::resource('anggota', AnggotaController::class)->parameters([
    'anggota' => 'anggota' 
    ]);
    
    // --- Route Presensi ---
    Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
    
    // --- Route Transaksi & Denda ---
    Route::get('/denda', [TransaksiController::class, 'fines'])->name('denda.index');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi/{id}/return', [TransaksiController::class, 'returnBook'])->name('transaksi.return');
    
});

require __DIR__.'/auth.php';