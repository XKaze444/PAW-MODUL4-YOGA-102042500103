
<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;


// ============================================================
// 1. PUBLIC ROUTES (Dapat diakses semua pengguna / Guest)
// ============================================================

// Halaman utama / Katalog Buku
Route::get('/', [HomeController::class, 'index'])->name('home');

// Detail buku publik
Route::get('/katalog/{buku}', [HomeController::class, 'show'])
    ->name('buku.publik.show');


// ============================================================
// 2. AUTHENTICATION ROUTES
// ============================================================

// Login dan Register (Khusus pengguna yang belum login)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});


// Logout (Khusus pengguna yang sudah login)
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// ============================================================
// 3. ADMIN ROUTES (Khusus Admin)
// ============================================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // CRUD Data Buku
    Route::resource('buku', BukuController::class);


    // CRUD Data Anggota
    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota']);


    // CRUD Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);


    // Transaksi Pengembalian Buku
    Route::put('/peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembali'])
        ->name('peminjaman.kembali');

});
