
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// API informasi antrean untuk halaman pengguna.
Route::get('/informasi-antrian', [
    DashboardController::class,
    'informasiAntrian'
]);
