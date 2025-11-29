<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\AbsensiController;

Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth:karyawan'])->group(function () {
    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/sakit', [AdminController::class, 'sakit'])->name('admin.sakit');
        Route::get('/admin/izin', [AdminController::class, 'izin'])->name('admin.izin');
        
        // Bidang CRUD
        Route::resource('bidang', BidangController::class)->names([
            'index' => 'bidang.index',
            'create' => 'bidang.create',
            'store' => 'bidang.store',
            'edit' => 'bidang.edit',
            'update' => 'bidang.update',
            'destroy' => 'bidang.destroy',
        ]);
        
        // Karyawan CRUD
        Route::resource('karyawan', KaryawanController::class)->names([
            'index' => 'karyawan.index',
            'create' => 'karyawan.create',
            'store' => 'karyawan.store',
            'edit' => 'karyawan.edit',
            'update' => 'karyawan.update',
            'destroy' => 'karyawan.destroy',
        ]);
    });
});

// User Routes (Karyawan)
Route::middleware(['auth:karyawan'])->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
    
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
    Route::post('/absensi-pulang', [AbsensiController::class, 'storeAbsenPulang'])->name('absensi.pulang');
    Route::post('/absensi-keterangan', [AbsensiController::class, 'storeKeterangan'])->name('absensi.keterangan');
    Route::get('/api/absensi-hari-ini', [AbsensiController::class, 'getAbsenHariIni'])->name('absensi.hari-ini');
});

