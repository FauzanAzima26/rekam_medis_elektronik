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

    // =====================================================
    // DASHBOARD
    // =====================================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // =====================================================
    // OWNER
    // =====================================================

    Route::middleware('role:OWNER')->group(function () {

        // Manajemen Pengguna
        Route::get('/users/getData', [UsersController::class, 'getData'])
            ->name('users.getData');

        Route::resource('/users', UsersController::class)
            ->names('users');


        // Laporan Keuangan
        Route::get('/keuangan/getData', [KeuanganController::class, 'getData'])
            ->name('keuangan.getData');

        Route::get('/keuangan/statistik', [KeuanganController::class, 'statistik'])
            ->name('keuangan.statistik');

        Route::get('/keuangan/show/{id}', [KeuanganController::class, 'show'])
            ->name('keuangan.show');

        Route::get('/keuangan/cetak', [KeuanganController::class, 'cetak'])
            ->name('keuangan.cetak');

        Route::get('/keuangan/cetak-struk/{id}', [KeuanganController::class, 'cetakStruk'])
            ->name('keuangan.struk');

        Route::resource('/keuangan', KeuanganController::class)
            ->names('keuangan');


        // Tempat Sampah - Hapus Permanen
        Route::delete('/arsip/pasien/{id}', [ArsipController::class, 'destroyPasien'])
            ->name('arsip.pasien.destroy');

        Route::delete('/arsip/pendaftaran/{id}', [ArsipController::class, 'destroyPendaftaran'])
            ->name('arsip.pendaftaran.destroy');
    });


    // =====================================================
    // RESEPSIONIS
    // =====================================================

    Route::middleware('role:RESEPSIONIS')->group(function () {

        // Manajemen Pasien
        Route::get('/pasien/getData', [PasienController::class, 'getData'])
            ->name('pasien.getData');

        Route::resource('/pasien', PasienController::class)
            ->names('pasien');


        // Pendaftaran
        Route::get('/pendaftaran/getData', [PendaftaranController::class, 'getData'])
            ->name('pendaftaran.getData');

        Route::resource('/pendaftaran', PendaftaranController::class)
            ->names('pendaftaran');


        // Pembayaran
        Route::get('/pembayaran/getData', [PembayaranController::class, 'getData'])
            ->name('pembayaran.getData');

        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])
            ->name('pembayaran.show');

        Route::post('/pembayaran/konfirmasi', [PembayaranController::class, 'konfirmasi'])
            ->name('pembayaran.konfirmasi');

        Route::resource('/pembayaran', PembayaranController::class)
            ->names('pembayaran');
    });


    // =====================================================
    // DOKTER
    // =====================================================

    Route::middleware('role:DOKTER')->group(function () {

        // Pemeriksaan Pasien
        Route::resource('/pemeriksaan', PemeriksaanController::class)
            ->names('pemeriksaan');
    });


    // =====================================================
    // MODUL BERSAMA
    // =====================================================

    // Tempat Sampah - OWNER & RESEPSIONIS
    Route::middleware('role:OWNER,RESEPSIONIS')->group(function () {

        Route::get('/arsip', [ArsipController::class, 'index'])
            ->name('arsip.index');

        Route::get('/arsip/pasien', [ArsipController::class, 'getPasienData'])
            ->name('arsip.pasien');

        Route::get('/arsip/pendaftaran', [ArsipController::class, 'getPendaftaranData'])
            ->name('arsip.pendaftaran');

        Route::post('/arsip/pasien/{id}/restore', [ArsipController::class, 'restorePasien'])
            ->name('arsip.pasien.restore');

        Route::post('/arsip/pendaftaran/{id}/restore', [ArsipController::class, 'restorePendaftaran'])
            ->name('arsip.pendaftaran.restore');
    });


    // Antrean Pemeriksaan - RESEPSIONIS & DOKTER
    Route::middleware('role:RESEPSIONIS,DOKTER')->group(function () {

        Route::get('/antrean-pemeriksaan/getData', [AntreanController::class, 'getData'])
            ->name('antrean-pemeriksaan.getData');

        Route::patch('/antrean-pemeriksaan/{id}/status', [AntreanController::class, 'updateStatus'])
            ->name('antrean-pemeriksaan.updateStatus');

        Route::resource('/antrean-pemeriksaan', AntreanController::class)
            ->names('antrean-pemeriksaan');
    });
});

require __DIR__ . '/auth.php';