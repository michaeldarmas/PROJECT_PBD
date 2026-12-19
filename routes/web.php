<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuStokController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// Autentikasi (Login & Logout)
Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.proses');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Semua rute di bawah ini wajib login
Route::middleware(['cek.login'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Master Satuan
    Route::middleware(['cek.akses:satuan'])->group(function () {
        Route::get('/master/satuan',         [MasterController::class, 'satuan'])->name('master.satuan');
        Route::post('/master/satuan',        [MasterController::class, 'storeSatuan'])->name('master.satuan.store');
        Route::put('/master/satuan/{id}',    [MasterController::class, 'updateSatuan'])->name('master.satuan.update');
        Route::delete('/master/satuan/{id}', [MasterController::class, 'destroySatuan'])->name('master.satuan.destroy');
    });

    // Master Role
    Route::middleware(['cek.akses:role'])->group(function () {
        Route::get('/master/role',           [MasterController::class, 'role'])->name('master.role');
        Route::post('/master/role',          [MasterController::class, 'storeRole'])->name('master.role.store');
        Route::put('/master/role/{id}',      [MasterController::class, 'updateRole'])->name('master.role.update');
        Route::delete('/master/role/{id}',   [MasterController::class, 'destroyRole'])->name('master.role.destroy');
    });

    // Master User
    Route::middleware(['cek.akses:user'])->group(function () {
        Route::get('/master/user',           [MasterController::class, 'user'])->name('master.user');
        Route::post('/master/user',          [MasterController::class, 'storeUser'])->name('master.user.store');
        Route::put('/master/user/{id}',      [MasterController::class, 'updateUser'])->name('master.user.update');
        Route::delete('/master/user/{id}',   [MasterController::class, 'destroyUser'])->name('master.user.destroy');
    });

    // Master Margin Penjualan
    Route::middleware(['cek.akses:margin'])->group(function () {
        Route::get('/master/margin',         [MasterController::class, 'margin'])->name('master.margin');
        Route::post('/master/margin',        [MasterController::class, 'storeMargin'])->name('master.margin.store');
        Route::put('/master/margin/{id}',    [MasterController::class, 'updateMargin'])->name('master.margin.update');
        Route::delete('/master/margin/{id}', [MasterController::class, 'destroyMargin'])->name('master.margin.destroy');
    });

    // Master Barang
    Route::middleware(['cek.akses:barang'])->group(function () {
        Route::get('/barang',                [BarangController::class, 'index'])->name('barang.index');
        Route::post('/barang',               [BarangController::class, 'store'])->name('barang.store');
        Route::put('/barang/{id}',           [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{id}',        [BarangController::class, 'destroy'])->name('barang.destroy');
    });

    // Master Vendor
    Route::middleware(['cek.akses:vendor'])->group(function () {
        Route::get('/vendor',                [VendorController::class, 'index'])->name('vendor.index');
        Route::post('/vendor',               [VendorController::class, 'store'])->name('vendor.store');
        Route::put('/vendor/{id}',           [VendorController::class, 'update'])->name('vendor.update');
        Route::delete('/vendor/{id}',        [VendorController::class, 'destroy'])->name('vendor.destroy');
    });

    // Transaksi Pengadaan
    Route::middleware(['cek.akses:pengadaan'])->group(function () {
        Route::get('/pengadaan',             [PengadaanController::class, 'index'])->name('pengadaan.index');
        Route::post('/pengadaan',            [PengadaanController::class, 'store'])->name('pengadaan.store');
    });

    // Transaksi Penerimaan
    Route::middleware(['cek.akses:penerimaan'])->group(function () {
        Route::get('/penerimaan',            [PenerimaanController::class, 'index'])->name('penerimaan.index');
        Route::post('/penerimaan',           [PenerimaanController::class, 'store'])->name('penerimaan.store');
        Route::post('/penerimaan/header',    [PenerimaanController::class, 'storeHeader'])->name('penerimaan.header');
    });

    // Transaksi Penjualan
    Route::middleware(['cek.akses:penjualan'])->group(function () {
        Route::get('/penjualan',             [PenjualanController::class, 'index'])->name('penjualan.index');
        Route::post('/penjualan',            [PenjualanController::class, 'store'])->name('penjualan.store');
    });

    // Transaksi Retur
    Route::middleware(['cek.akses:retur'])->group(function () {
        Route::get('/retur',                 [ReturController::class, 'index'])->name('retur.index');
        Route::post('/retur',                [ReturController::class, 'store'])->name('retur.store');
    });

    // Laporan Kartu Stok
    Route::middleware(['cek.akses:kartu_stok'])->group(function () {
        Route::get('/kartu-stok',            [KartuStokController::class, 'index'])->name('kartu-stok.index');
    });
});
