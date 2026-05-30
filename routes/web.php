<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PassengerController as AdminPassengerController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShipController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

// === PUBLIC ROUTES ===
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/{schedule}', [ScheduleController::class, 'show'])->name('jadwal.show');
Route::get('/tentang', fn () => view('pages.tentang'))->name('tentang');
Route::get('/bantuan', fn () => view('pages.bantuan'))->name('bantuan');

// === AUTH ROUTES ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth')->name('logout');

// === USER AUTHENTICATED ROUTES ===
Route::middleware('auth')->group(function () {
    Route::get('/pemesanan/create', [BookingController::class, 'create'])->name('pemesanan.create');
    Route::post('/pemesanan', [BookingController::class, 'store'])->name('pemesanan.store');
    Route::get('/pemesanan', fn () => redirect()->route('jadwal.index'));
    Route::get('/pemesanan/{booking:booking_code}/pembayaran', [PaymentController::class, 'show'])->name('pemesanan.pembayaran');
    Route::post('/pemesanan/{booking:booking_code}/pembayaran', [PaymentController::class, 'store'])->name('pemesanan.pembayaran.store');
    Route::get('/pemesanan/{booking:booking_code}/sukses', [BookingController::class, 'success'])->name('pemesanan.sukses');
    Route::get('/riwayat', [BookingController::class, 'history'])->name('riwayat');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});

// === ADMIN ROUTES ===
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kapal', ShipController::class);
    Route::resource('rute', RouteController::class);
    Route::resource('jadwal', App\Http\Controllers\Admin\ScheduleController::class);

    Route::get('/pemesanan', [App\Http\Controllers\Admin\BookingController::class, 'index'])->name('pemesanan.index');
    Route::get('/pemesanan/{booking}', [App\Http\Controllers\Admin\BookingController::class, 'show'])->name('pemesanan.show');

    Route::get('/pembayaran', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{payment}', [App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{payment}/verify', [App\Http\Controllers\Admin\PaymentController::class, 'verify'])->name('pembayaran.verify');
    Route::post('/pembayaran/{payment}/reject', [App\Http\Controllers\Admin\PaymentController::class, 'reject'])->name('pembayaran.reject');

    Route::get('/penumpang', [AdminPassengerController::class, 'index'])->name('penumpang.index');
    Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('laporan.export');
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('pengaturan.index');
});
