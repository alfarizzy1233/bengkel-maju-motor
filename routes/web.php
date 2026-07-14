<?php

use App\Http\Controllers\NotaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DetailSparepartController;
use App\Http\Controllers\DetailServisController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/login', [AuthController::class, 'index'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});



Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('mekanik', MekanikController::class);
    Route::resource('sparepart', SparepartController::class);
    Route::resource('servis', ServisController::class);
    Route::get(
        '/servis/{servis}/transaction',
        [ServisController::class, 'transaction']
    )->name('servis.transaction');
    Route::post(
        '/servis/{servis}/detail-jasa',
        [DetailServisController::class, 'store']
    )->name('detail-servis.store');

    Route::delete(
        '/detail-jasa/{detailServis}',
        [DetailServisController::class, 'destroy']
    )->name('detail-servis.destroy');
    Route::post(
        '/servis/{servis}/detail-sparepart',
        [DetailSparepartController::class, 'store']
    )->name('detail-sparepart.store');

    Route::delete(
        '/detail-sparepart/{detailSparepart}',
        [DetailSparepartController::class, 'destroy']
    )->name('detail-sparepart.destroy');
    Route::post(
        '/servis/{servis}/pembayaran',
        [PembayaranController::class, 'store']
    )->name('pembayaran.store');
    Route::get(
        '/nota/{servis}',
        [NotaController::class, 'show']
    )->name('nota.show');
    Route::get(
        '/laporan/',
        [LaporanController::class, 'index']
    )->name('laporan.index');
    Route::get(
        '/nota/{servis}/pdf',
        [NotaController::class, 'pdf']
    )->name('nota.pdf');
    Route::get(
        '/laporan/pdf',
        [LaporanController::class, 'pdf']
    )->name('laporan.pdf');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});