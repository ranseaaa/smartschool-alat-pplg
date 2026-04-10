<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. DASHBOARD & KATALOG
    Route::get('/dashboard', [AlatController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', [PeminjamanController::class, 'katalog'])->name('peminjaman.katalog');
    
    // 2. LAYANAN SISWA (RIWAYAT & PINJAM)
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/cetak', [PeminjamanController::class, 'cetakLaporan'])->name('peminjaman.cetak');
    Route::post('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikanSiswa'])->name('peminjaman.siswa.kembali');

    // 3. FITUR PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 4. KHUSUS ROLE: ADMIN & PETUGAS
    Route::middleware(['role:admin,petugas'])->group(function () {
        // Route untuk DataTables user (JSON)
        Route::get('/user/json', [UserController::class, 'json'])->name('user.json');
        
        Route::resource('alat', AlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('user', UserController::class);
        
        // DAFTAR PENGAJUAN (Halaman Utama Petugas)
        Route::get('/petugas/peminjaman', [PeminjamanController::class, 'indexPetugas'])->name('petugas.peminjaman');

        // AKSI PETUGAS (Setujui, Tolak, Selesaikan) - semuanya POST
        Route::post('/petugas/peminjaman/approve/{id}', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/petugas/peminjaman/reject/{id}', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        Route::post('/petugas/peminjaman/selesaikan/{id}', [PeminjamanController::class, 'selesaikanPetugas'])->name('peminjaman.selesaikan');
        
        // GET handler to prevent MethodNotAllowed on direct URL access
        Route::get('/petugas/peminjaman/selesaikan/{id}', [PeminjamanController::class, 'handleGetSelesaikan']);
        
        // LAPORAN PEMINJAMAN WITH FILTER
        Route::get('/laporan/peminjaman', [PeminjamanController::class, 'laporan'])->name('laporan.peminjaman');
    });
});

require __DIR__.'/auth.php';