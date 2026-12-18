
<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // OWNER
    Route::middleware('role:OWNER')->group(function () {
        Route::resource('/keuangan', KeuanganController::class)->names('keuangan');
    });

    // RESEPSIONIS
    Route::middleware('role:RESEPSIONIS')->group(function () {
        Route::get('/pasien/getData', [PasienController::class, 'getData'])->name('pasien.getData');
        Route::resource('/pasien', PasienController::class)->names('pasien');

        Route::get('/pendaftaran/getData', [PendaftaranController::class, 'getData'])->name('pendaftaran.getData');
        Route::resource('/pendaftaran', PendaftaranController::class)->names('pendaftaran');
    });

    // DOKTER
    Route::middleware('role:DOKTER')->group(function () {
        Route::resource('/pemeriksaan', PemeriksaanController::class)->names('pemeriksaan');
    });

    Route::middleware('role:RESEPSIONIS,DOKTER')->group(function () {
        Route::get('/antrean-pemeriksaan/getData', [AntreanController::class, 'getData'])->name('antrean-pemeriksaan.getData');
        Route::resource('/antrean-pemeriksaan', AntreanController::class)->names('antrean-pemeriksaan');
        Route::patch('/antrean-pemeriksaan/{id}/status', [AntreanController::class, 'updateStatus'])->name('antrean-pemeriksaan.updateStatus');
    });
});

require __DIR__ . '/auth.php';
