<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SepatuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;

Route::get('/', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::resource('sepatu', SepatuController::class)->except(['show']);
Route::resource('kategori', KategoriController::class)->except(['show']);
Route::get('/persediaan', [InventoryController::class, 'index']);
Route::get('/persediaan/masuk', [InventoryController::class, 'masuk'])->name('persediaan.masuk');
Route::post('/persediaan/masuk', [InventoryController::class, 'storeMasuk'])->name('persediaan.masuk.store');
Route::get('/persediaan/keluar', [InventoryController::class, 'keluar'])->name('persediaan.keluar');
Route::post('/persediaan/keluar', [InventoryController::class, 'storeKeluar'])->name('persediaan.keluar.store');
Route::resource('pengguna', UserController::class)->except(['show']);
Route::get('/laporan', [ReportController::class, 'index']);

Route::get('/laporan/persediaan', [ReportController::class, 'persediaan'])->name('laporan.persediaan');