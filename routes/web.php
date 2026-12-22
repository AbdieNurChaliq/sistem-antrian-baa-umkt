
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetugasAuthController;
use App\Http\Controllers\HistoryController;

// Halaman utama mahasiswa.
Route::get('/', function () {
    return view('beranda');
});

// Mahasiswa mengambil nomor antrean.
Route::post('/antrian/ambil', [AntrianController::class, 'ambilNomor'])
    ->name('antrian.ambil');

// Mengecek status antrean pengguna.
Route::get('/antrian/status', [AntrianController::class, 'statusPengguna'])
    ->name('antrian.status');

// Halaman login petugas.
Route::get('/petugas/login', [PetugasAuthController::class, 'showLogin'])
    ->name('petugas.login');

Route::post('/petugas/login', [PetugasAuthController::class, 'login'])
    ->name('petugas.login.proses');

// Logout petugas.
Route::post('/petugas/logout', [PetugasAuthController::class, 'logout'])
    ->middleware('petugas')
    ->name('petugas.logout');

// Dashboard dan tindakan petugas.
Route::middleware('petugas')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Halaman history antrean.
    Route::get('/dashboard/history', [HistoryController::class, 'index'])
        ->name('history.index');

    // Download history antrean Excel.
    Route::get('/dashboard/history/export', [HistoryController::class, 'export'])
        ->name('history.export');

    Route::post('/dashboard/panggil', [DashboardController::class, 'panggilBerikutnya'])
        ->name('antrian.panggil');

    Route::post('/dashboard/selesaikan', [DashboardController::class, 'selesaikanPelayanan'])
        ->name('antrian.selesai');

});

// API ESP32 dilindungi token rahasia.
Route::middleware('esp32')->group(function () {

    Route::get('/api/status-antrian', [DashboardController::class, 'statusPerangkat'])
        ->name('api.status-antrian');

    Route::post('/api/panggil-antrian', [DashboardController::class, 'apiPanggilBerikutnya'])
        ->name('api.panggil-antrian');

    Route::post('/api/selesaikan-antrian', [DashboardController::class, 'apiSelesaikanPelayanan'])
        ->name('api.selesaikan-antrian');

});
