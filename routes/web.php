<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\MasyarakatLoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PetugasLoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Admin\AdminTransaksiController;
use App\Http\Controllers\Admin\AdminUserController;

/*
|--------------------------------------------------------------------------
| Rute Autentikasi Masyarakat
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [MasyarakatLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [MasyarakatLoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth:web');

/*
|--------------------------------------------------------------------------
| Rute Autentikasi Petugas
|--------------------------------------------------------------------------
*/
Route::middleware('guest:petugas')->group(function () {
    Route::get('/petugas/login', [PetugasLoginController::class, 'showLoginForm'])->name('petugas.login');
    Route::post('/petugas/login', [PetugasLoginController::class, 'login']);
});

Route::post('/petugas/logout', [LogoutController::class, 'logout'])->name('petugas.logout')->middleware('auth:petugas');

/*
|--------------------------------------------------------------------------
| Rute Dashboard & Barang — Bisa diakses Administrator & Petugas
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:petugas'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('/barang', \App\Http\Controllers\Admin\BarangController::class)
        ->except(['show'])
        ->names([
            'index'   => 'admin.barang.index',
            'create'  => 'admin.barang.create',
            'store'   => 'admin.barang.store',
            'edit'    => 'admin.barang.edit',
            'update'  => 'admin.barang.update',
            'destroy' => 'admin.barang.destroy',
        ]);

    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('admin.laporan.index');
});

/*
|--------------------------------------------------------------------------
| Rute Petugas (CRUD) — Administrator only
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:petugas', 'role:administrator'])->group(function () {
    Route::resource('/petugas', \App\Http\Controllers\Admin\PetugasController::class)
        ->except(['show'])
        ->names([
            'index'   => 'admin.petugas.index',
            'create'  => 'admin.petugas.create',
            'store'   => 'admin.petugas.store',
            'edit'    => 'admin.petugas.edit',
            'update'  => 'admin.petugas.update',
            'destroy' => 'admin.petugas.destroy',
        ]);
});

/*
|--------------------------------------------------------------------------
| Rute Lelang (buka/tutup) — Petugas only
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:petugas', 'role:petugas'])->group(function () {
    Route::get('/lelang', [\App\Http\Controllers\Admin\LelangController::class, 'index'])->name('admin.lelang.index');
    Route::get('/lelang/create', [\App\Http\Controllers\Admin\LelangController::class, 'create'])->name('admin.lelang.create');
    Route::post('/lelang', [\App\Http\Controllers\Admin\LelangController::class, 'store'])->name('admin.lelang.store');
    Route::post('/lelang/{id}/tutup', [\App\Http\Controllers\Admin\LelangController::class, 'tutup'])->name('admin.lelang.tutup');
});

/*
|--------------------------------------------------------------------------
| Rute Transaksi Masyarakat
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'not.blocked'])->group(function () {
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{id}/upload-proof', [TransaksiController::class, 'uploadProof'])->name('transaksi.upload-proof');
});

/*
|--------------------------------------------------------------------------
| Rute Transaksi Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:petugas'])->group(function () {
    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('admin.transaksi.index');
    Route::get('/transaksi/{id}', [AdminTransaksiController::class, 'show'])->name('admin.transaksi.show');
    Route::post('/transaksi/{id}/verify', [AdminTransaksiController::class, 'verify'])->name('admin.transaksi.verify');
    Route::post('/transaksi/{id}/reject', [AdminTransaksiController::class, 'reject'])->name('admin.transaksi.reject');
    Route::post('/transaksi/{id}/unblock', [AdminTransaksiController::class, 'unblockUser'])->name('admin.transaksi.unblock');

    Route::middleware(['role:administrator'])->group(function () {
        Route::get('/users/blocked', [AdminUserController::class, 'blockedUsers'])->name('admin.users.blocked');
        Route::post('/users/{id}/unblock', [AdminUserController::class, 'unblock'])->name('admin.users.unblock');
    });
});

/*
|--------------------------------------------------------------------------
| Rute Pembayaran Midtrans (Publik - untuk redirect dari email & Midtrans)
|--------------------------------------------------------------------------
*/
Route::get('/payment/checkout/{snap_token}', [\App\Http\Controllers\PaymentController::class, 'checkout'])->name('payment.checkout');
Route::get('/payment/success', [\App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/failed', [\App\Http\Controllers\PaymentController::class, 'failed'])->name('payment.failed');

/*
|--------------------------------------------------------------------------
| Rute Publik (Guest)
|--------------------------------------------------------------------------
*/
Route::get('/', [\App\Http\Controllers\LelangPublicController::class, 'index'])->name('home');
Route::get('/lelang', [\App\Http\Controllers\LelangPublicController::class, 'index'])->name('lelang.index');
Route::get('/lelang/{id}', [\App\Http\Controllers\LelangPublicController::class, 'show'])->name('lelang.show');
