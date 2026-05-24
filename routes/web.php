<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TeknisiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/',       [AuthController::class, 'showLogin'])->name('home');
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// Route untuk user
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard',        [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/jasa',             [UserController::class, 'jasaIndex'])->name('jasa');
    Route::get('/booking',          [UserController::class, 'bookingIndex'])->name('booking');
    Route::get('/booking/buat',     [UserController::class, 'bookingCreate'])->name('booking.create');
    Route::post('/booking',         [UserController::class, 'bookingStore'])->name('booking.store');
    Route::get('/booking/{booking}',[UserController::class, 'bookingShow'])->name('booking.show');
    Route::get('/booking/{booking}/sertifikat', [UserController::class, 'bookingSertifikat'])->name('booking.sertifikat');
    Route::post('/booking/{booking}/batal', [UserController::class, 'bookingCancel'])->name('booking.cancel');
    
    // Tambah route pembayaran
    Route::get('/booking/{booking}/pembayaran', [UserController::class, 'showPembayaran'])->name('pembayaran');
    Route::post('/booking/{booking}/pembayaran', [UserController::class, 'prosesPembayaran'])->name('pembayaran.proses');
});

// Route untuk teknisi
Route::middleware(['auth', 'role:teknisi'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/dashboard', [TeknisiController::class, 'dashboard'])->name('dashboard');
    Route::post('/booking/{id}/update-status', [TeknisiController::class, 'updateStatus'])->name('booking.update-status');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/booking',                        [AdminController::class, 'bookingIndex'])->name('booking');
    Route::post('/booking/{booking}/assign',      [AdminController::class, 'bookingAssign'])->name('booking.assign');

    // ROUTE SERVICE MENGGUNAKAN SERVICECONTROLLER
    Route::resource('service', ServiceController::class);
    // Atau jika ingin manual:
    // Route::get('/service',                        [ServiceController::class, 'index'])->name('service.index');
    // Route::get('/service/create',                 [ServiceController::class, 'create'])->name('service.create');
    // Route::post('/service',                       [ServiceController::class, 'store'])->name('service.store');
    // Route::get('/service/{service}',              [ServiceController::class, 'show'])->name('service.show');
    // Route::get('/service/{service}/edit',         [ServiceController::class, 'edit'])->name('service.edit');
    // Route::put('/service/{service}',              [ServiceController::class, 'update'])->name('service.update');
    // Route::delete('/service/{service}',           [ServiceController::class, 'destroy'])->name('service.destroy');

    Route::get('/barang',                         [AdminController::class, 'barangIndex'])->name('barang');
    Route::post('/barang',                        [AdminController::class, 'barangStore'])->name('barang.store');
    Route::put('/barang/{barang}',                [AdminController::class, 'barangUpdate'])->name('barang.update');
    Route::delete('/barang/{barang}',             [AdminController::class, 'barangDestroy'])->name('barang.destroy');

    Route::get('/pelanggan',                      [AdminController::class, 'pelangganIndex'])->name('pelanggan');

    Route::get('/teknisi',                        [AdminController::class, 'teknisiIndex'])->name('teknisi');
    Route::post('/teknisi',                       [AdminController::class, 'teknisiStore'])->name('teknisi.store');
    Route::delete('/teknisi/{user}',              [AdminController::class, 'teknisiDestroy'])->name('teknisi.destroy');

    Route::get('/transaksi',                      [AdminController::class, 'transaksiIndex'])->name('transaksi');
    Route::post('/transaksi/{transaksi}/lunas',   [AdminController::class, 'transaksiLunas'])->name('transaksi.lunas');
});