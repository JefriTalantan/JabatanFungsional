<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN UTAMA -> Redirect ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. DASHBOARD (Bisa diakses Dosen & Admin)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. GROUP ROUTE: USER / DOSEN (Wajib Login)
Route::middleware('auth')->group(function () {

    // -- Profil User (Breeze Default) --
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // -- Fitur Pengajuan Jafung (CRUD) --
    Route::resource('pengajuan', PengajuanController::class);

    // Route Arsip Pribadi
    Route::get('/arsip-saya', [DokumenController::class, 'index'])->name('dokumen.index');

    // Route untuk tombol Finalisasi Submit
    Route::post('/pengajuan/{id}/submit', [PengajuanController::class, 'submit'])->name('pengajuan.submit');

    // -- Fitur Upload Dokumen --
    Route::post('pengajuan/{id}/upload', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::delete('dokumen/{id}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
});

// 4. GROUP ROUTE: ADMIN (Wajib Login & Wajib Role Admin)
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')        // URL diawali /admin/...
    ->name('admin.')         // Nama route diawali admin....
    ->group(function () {

        // Menggunakan Route Controller Group agar lebih rapi
        Route::controller(AdminController::class)->group(function () {

            // Dashboard Admin (List Pengajuan)
            Route::get('/dashboard', 'index')->name('index');

            // Halaman Detail Verifikasi
            Route::get('/verifikasi/{id}', 'show')->name('show');

            // Proses Simpan Status (Terima/Tolak)
            Route::post('/verifikasi/{id}', 'updateStatus')->name('update');
            
            Route::resource('users', \App\Http\Controllers\UserController::class);
        });
    });

// Load file route otentikasi bawaan Breeze (Login, Register, dll)
require __DIR__ . '/auth.php';
