<?php

use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\TransaksiSayaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Halaman umum setelah login (semua role)
Route::middleware('auth')->group(function () {
    // Role user dialihkan ke "Transaksi Saya", role lain ke dashboard koperasi
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'user') {
            return redirect()->route('transaksi-saya.index');
        }

        return app()->call([app(DashboardController::class), 'index']);
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Role user saja: melihat simpanan dan pinjaman miliknya sendiri
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/transaksi-saya', [TransaksiSayaController::class, 'index'])
        ->name('transaksi-saya.index');
});

// Admin dan Pengurus: seluruh operasional koperasi
Route::middleware(['auth', 'role:admin,pengurus'])->group(function () {

    // Data anggota
    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota']);

    // Simpanan
    Route::resource('simpanan', SimpananController::class)
        ->parameters(['simpanan' => 'simpanan']);
    Route::post('/simpanan/{simpanan}/verifikasi', [SimpananController::class, 'verifikasi'])
        ->name('simpanan.verifikasi');
    Route::post('/simpanan/{simpanan}/tolak', [SimpananController::class, 'tolak'])
        ->name('simpanan.tolak');

    // Pinjaman
    Route::resource('pinjaman', PinjamanController::class)
        ->parameters(['pinjaman' => 'pinjaman']);
    Route::post('/pinjaman/{pinjaman}/approve', [PinjamanController::class, 'approve'])
        ->name('pinjaman.approve');
    Route::post('/pinjaman/{pinjaman}/reject', [PinjamanController::class, 'reject'])
        ->name('pinjaman.reject');
    Route::post('/pinjaman/{pinjaman}/cancel', [PinjamanController::class, 'cancel'])
        ->name('pinjaman.cancel');
    Route::post('/pinjaman/{pinjaman}/disburse', [PinjamanController::class, 'disburse'])
        ->name('pinjaman.disburse');
    Route::post('/pinjaman/{pinjaman}/paid', [PinjamanController::class, 'markPaid'])
        ->name('pinjaman.paid');

    // Angsuran
    Route::get('/angsuran', [AngsuranController::class, 'index'])
        ->name('angsuran.index');
    Route::get('/angsuran/pinjaman/{pinjaman}', [AngsuranController::class, 'show'])
        ->name('angsuran.show');
    Route::post('/angsuran/pinjaman/{pinjaman}/jadwal', [AngsuranController::class, 'generate'])
        ->name('angsuran.generate');
    Route::post('/angsuran/{angsuran}/bayar', [AngsuranController::class, 'bayar'])
        ->name('angsuran.bayar');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');
    Route::get('/laporan/simpanan', [LaporanController::class, 'simpanan'])
        ->name('laporan.simpanan');
    Route::get('/laporan/pinjaman', [LaporanController::class, 'pinjaman'])
        ->name('laporan.pinjaman');
    Route::get('/laporan/angsuran', [LaporanController::class, 'angsuran'])
        ->name('laporan.angsuran');
});

// Admin saja: manajemen user
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';