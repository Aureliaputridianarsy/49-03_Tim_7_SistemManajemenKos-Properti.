<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Kos & Properti
|--------------------------------------------------------------------------
*/

// ===== HALAMAN PUBLIK (LANDING PAGE & KATALOG KAMAR) =====
Route::get('/', [KamarController::class, 'index'])->name('home');
Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
Route::get('/kamar/detail', [KamarController::class, 'detail'])->name('kamar.detail');

// ===== AUTENTIKASI (GUEST) =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ===== LOGOUT (AUTH) =====
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== FITUR APLIKASI (AUTH TERPROTEKSI) =====
Route::middleware('auth')->group(function () {
    // Master Kamar (Admin)
    Route::get('/kamar/kelola', [KamarController::class, 'admin'])->name('kamar.admin');
    Route::resource('kamar', KamarController::class)->except(['index', 'show']);

    // Data Penghuni
    Route::resource('penghuni', PenghuniController::class)->except(['show']);

    // Housekeeper
    Route::resource('housekeepers', HousekeeperController::class)->except(['show']);

 // Inventaris Aset Kos
    Route::resource('inventaris', InventarisController::class)
        ->parameters(['inventaris' => 'inventaris'])
        ->except(['show']);
});

Route::get('/api/kamar', function () {
    return \App\Models\Kamar::all();
});

// ===== ENDPOINT JSON PUBLIK (TANPA LOGIN) =====
Route::get('/api/inventaris', function () {
    return \App\Models\Inventaris::all();
});
