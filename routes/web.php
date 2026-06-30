<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\LaporanController;

// Halaman utama — Pencarian Pegawai
Route::get('/', [PegawaiController::class, 'index'])->name('pegawai.index');
Route::post('/cari', [PegawaiController::class, 'cari'])->name('pegawai.cari');

// Export
Route::get('/export/excel/{nip}', [PegawaiController::class, 'exportExcel'])->name('export.excel');
Route::get('/export/pdf/{nip}', [PegawaiController::class, 'exportPdf'])->name('export.pdf');

// Laporan / Query
Route::get('/laporan/presensi-januari', [LaporanController::class, 'presensiJanuari'])->name('laporan.presensi');
Route::get('/laporan/jumlah-divisi', [LaporanController::class, 'jumlahPerDivisi'])->name('laporan.divisi');
Route::get('/laporan/pegawai-bogor', [LaporanController::class, 'pegawaiBogor'])->name('laporan.bogor');
