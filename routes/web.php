<?php

use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProduksiController;
use Illuminate\Support\Facades\Route;

//   agar langsung masuk ke index
Route::get('/', [KaryawanController::class, 'index']);


//  tempat routing fungsi karyawan index
Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');;

//  tempat routing fungsi karyawan create
Route::get('/karyawan/create', [KaryawanController::class, 'create'])->name('karyawan.create');
Route::post('/karyawan/store', [KaryawanController::class, 'store'])->name('karyawan.store');

//  tempat routing karyawan edit dan update
Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');

// tempat routing karyawan hapus 
Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.destroy');

//tempat routing Produk index
Route::resource('produk', ProdukController::class);

//tempat routing Produksi index
Route::resource('produksi', ProduksiController::class);