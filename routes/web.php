<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\Total_userController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\Log_aktivitasController;
use App\Http\Controllers\Admin\Area_parkirController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Petugas\PetugasController;
use App\Http\Controllers\Petugas\TransaksiController;
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Owner\RekapController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LandingController;

// Halaman Utama Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/tarif', [LandingController::class, 'tariffs'])->name('landing.tariffs');

// Tambahkan baris ini untuk mengatasi error route 'landing.areas'
Route::get('/area-parkir', [LandingController::class, 'areas'])->name('landing.areas');
Route::get('/area-parkir/{id}', [LandingController::class, 'areaDetail'])->name('landing.area.detail');
Route::get('/cek-tiket', [LandingController::class, 'cekTiket'])->name('landing.cek_tiket');
Route::get('/kontak', [LandingController::class, 'contact'])->name('landing.contact');

// Halaman Login & Register
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

//profile (semua role yang login boleh edit profil sendiri)
Route::middleware('auth')->group(function () {
    Route::get('admin/profile', [ProfileController::class, 'index'])->name('admin.profile');
    Route::put('admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
});

// ==========================
//        ADMIN PANEL
// ==========================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    //TOTAL USER
    Route::get('/total_user', [Total_userController::class, 'index'])->name('total_user.index');
    Route::get('/total_user/create', [Total_userController::class, 'create'])->name('total_user.create');
    Route::post('/total_user', [Total_userController::class, 'store'])->name('total_user.store');
    Route::get('/total_user/{id}/edit', [Total_userController::class, 'edit'])->name('total_user.edit');
    Route::put('/total_user/{id}', [Total_userController::class, 'update'])->name('total_user.update');
    Route::delete('/total_user/{id}', [Total_userController::class, 'destroy'])->name('total_user.destroy');

    //TARIF PARKIR
    Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
    Route::get('/tarif/create', [TarifController::class, 'create'])->name('tarif.create');
    Route::post('/tarif', [TarifController::class, 'store'])->name('tarif.store');
    Route::get('/tarif/{id}/edit', [TarifController::class, 'edit'])->name('tarif.edit');
    Route::put('/tarif/{id}', [TarifController::class, 'update'])->name('tarif.update');
    Route::delete('/tarif/{id}', [TarifController::class, 'destroy'])->name('tarif.destroy');

    //AREA PARKIR
    Route::get('/area_parkir', [Area_parkirController::class, 'index'])->name('area_parkir.index');
    Route::get('/area_parkir/create', [Area_parkirController::class, 'create'])->name('area_parkir.create');
    Route::post('/area_parkir', [Area_parkirController::class, 'store'])->name('area_parkir.store');
    Route::get('/area_parkir/{id}/edit', [Area_parkirController::class, 'edit'])->name('area_parkir.edit');
    Route::put('/area_parkir/{id}', [Area_parkirController::class, 'update'])->name('area_parkir.update');
    Route::delete('/area_parkir/{id}', [Area_parkirController::class, 'destroy'])->name('area_parkir.destroy');

    //KENDARAAN
    Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
    Route::get('/kendaraan/create', [KendaraanController::class, 'create'])->name('kendaraan.create');
    Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
    Route::get('/kendaraan/{id}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
    Route::put('/kendaraan/{id}', [KendaraanController::class, 'update'])->name('kendaraan.update');
    Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');

    //LOG AKTIVITAS
    Route::get('/log_aktivitas', [Log_aktivitasController::class, 'index'])->name('log_aktivitas.index');
});

// ==========================
//        PETUGAS PANEL
// ==========================
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {

    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

    //TRANSAKSI (kendaraan masuk/keluar parkir + cetak struk)
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::put('/transaksi/{id}/keluar', [TransaksiController::class, 'keluar'])->name('transaksi.keluar');
    Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');
});

// ==========================
//        OWNER PANEL
// ==========================
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {

    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');

    //REKAP TRANSAKSI
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
});