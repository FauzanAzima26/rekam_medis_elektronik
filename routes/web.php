
<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/arsip/getData', [ArsipController::class, 'getData'])->name('arsip.getData');
    Route::resource('/arsip', ArsipController::class)->names('arsip');
    Route::post('/arsip/{id}/restore', [ArsipController::class, 'restore'])->name('arsip.restore');

    // OWNER
    Route::middleware('role:OWNER')->group(function () {
        Route::get('/keuangan/getData', [KeuanganController::class, 'getData'])->name('keuangan.getData');
        Route::get('/keuangan/statistik', [KeuanganController::class, 'statistik'])->name('keuangan.statistik');
        Route::get('/keuangan/show/{id}', [KeuanganController::class, 'show'])->name('keuangan.show');
        Route::get('/keuangan/cetak', [KeuanganController::class, 'cetak'])->name('keuangan.cetak');
        Route::get('/keuangan/cetak-struk/{id}', [KeuanganController::class, 'cetakStruk'])->name('keuangan.struk');
        Route::resource('/keuangan', KeuanganController::class)->names('keuangan');

        Route::get('/users/getData', [UsersController::class, 'getData'])->name('users.getData');
        Route::resource('/users', UsersController::class)->names('users');

        Route::delete('/arsip/{id}', [ArsipController::class, 'destroy'])->name('arsip.destroy');
    });

    // RESEPSIONIS
    Route::middleware('role:RESEPSIONIS')->group(function () {
        Route::get('/pasien/getData', [PasienController::class, 'getData'])->name('pasien.getData');
        Route::resource('/pasien', PasienController::class)->names('pasien');

        Route::get('/pendaftaran/getData', [PendaftaranController::class, 'getData'])->name('pendaftaran.getData');
        Route::resource('/pendaftaran', PendaftaranController::class)->names('pendaftaran');

        Route::get('/pembayaran/getData', [PembayaranController::class, 'getData'])->name('pembayaran.getData');
        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::resource('/pembayaran', PembayaranController::class)->names('pembayaran');
        Route::post('/pembayaran/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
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
