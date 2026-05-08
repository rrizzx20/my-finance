<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');
Route::view('penjualan', 'penjualan')->middleware(['auth', 'verified'])->name('penjualan');
Route::view('stok', 'stok')->middleware(['auth', 'verified'])->name('stok');
Route::view('barang-masuk', 'barang-masuk')->middleware(['auth', 'verified'])->name('barang-masuk');
Route::view('pengeluaran', 'pengeluaran')->middleware(['auth', 'verified'])->name('pengeluaran');
Route::view('pemasukan', 'pemasukan')->middleware(['auth', 'verified'])->name('pemasukan');
Route::view('tabungan', 'tabungan')->middleware(['auth', 'verified'])->name('tabungan');
Route::view('hutang', 'hutang')->middleware(['auth', 'verified'])->name('hutang');
Route::view('laporan', 'laporan')->middleware(['auth', 'verified'])->name('laporan');
Route::view('profile', 'profile')->middleware(['auth'])->name('profile');

require __DIR__.'/auth.php';
