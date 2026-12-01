<?php

use App\Http\Controllers\KelolaLaporanController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.catalog');
Route::get('/laporan/create', [LaporanController::class, 'create'])->name('laporan.create');
Route::post('/laporan', [LaporanController::class, 'store'])->middleware('throttle:10,1')->name('laporan.store');
Route::get('/laporan/details/{kodeLaporan}', [LaporanController::class, 'show'])->name('laporan.show');

Route::get('/kelola', [KelolaLaporanController::class, 'loginForm'])->name('kelola.login');
Route::post('/kelola/login', [KelolaLaporanController::class, 'login'])->middleware('throttle:5,1')->name('kelola.login.process');
Route::get('/kelola/laporan/{kodeLaporan}/edit', [KelolaLaporanController::class, 'edit'])->name('kelola.edit');
Route::put('/kelola/laporan/{kodeLaporan}', [KelolaLaporanController::class, 'update'])->middleware('throttle:20,1')->name('kelola.update');
Route::post('/kelola/logout', [KelolaLaporanController::class, 'logout'])->name('kelola.logout');
