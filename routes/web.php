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
    
    // DASHBOARD & KATALOG
    Route::get('/dashboard', [AlatController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', [PeminjamanController::class, 'katalog'])->name('peminjaman.katalog');
    
    // LAYANAN SISWA (RIWAYAT & PINJAM)
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikanSiswa'])->name('peminjaman.siswa.kembali');
    Route::post('/peminjaman/bayar-denda/{id}', [PeminjamanController::class, 'bayarDendaOnline'])->name('peminjaman.bayar.denda');
    Route::get('/peminjaman/pay/{id}', [PeminjamanController::class, 'formPembayaran'])->name('peminjaman.pay');
    Route::post('/peminjaman/pay/{id}', [PeminjamanController::class, 'prosesPembayaranSiswa'])->name('peminjaman.prosesPay');

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // KHUSUS ROLE: ADMIN & PETUGAS
    Route::middleware(['role:admin,petugas'])->group(function () {
        Route::get('/user/json', [UserController::class, 'json'])->name('user.json');
        
        Route::resource('alat', AlatController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('user', UserController::class);
        
        Route::get('/petugas/peminjaman', [PeminjamanController::class, 'indexPetugas'])->name('petugas.peminjaman');
        
        Route::post('/petugas/peminjaman/approve/{id}', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/petugas/peminjaman/reject/{id}', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
        
        Route::get('/petugas/peminjaman/selesaikan/{id}', [PeminjamanController::class, 'formSelesaikan'])->name('peminjaman.formSelesaikan');
        Route::post('/petugas/peminjaman/selesaikan/{id}', [PeminjamanController::class, 'prosesSelesaikan'])->name('peminjaman.prosesSelesaikan');
        
        Route::post('/petugas/peminjaman/bayar/{id}', [PeminjamanController::class, 'prosesPembayaran'])->name('peminjaman.bayar');
        
        Route::get('/laporan/peminjaman', [PeminjamanController::class, 'laporan'])->name('laporan.peminjaman');
        Route::get('/peminjaman/cetak', [PeminjamanController::class, 'cetakLaporan'])->name('peminjaman.cetak');
        Route::post('/petugas/peminjaman/tandai-lunas/{id}', [PeminjamanController::class, 'tandaiLunas'])->name('peminjaman.tandaiLunas');
        Route::post('/petugas/peminjaman/konfirmasi-bayar/{id}', [PeminjamanController::class, 'konfirmasiPembayaran'])->name('peminjaman.konfirmasi');
        
        // NOTIFIKASI WHATSAPP
        Route::post('/petugas/peminjaman/notifikasi-wa/{id}', [PeminjamanController::class, 'kirimNotifikasiWA'])->name('peminjaman.notifikasi.wa');
    });
});

require __DIR__.'/auth.php';