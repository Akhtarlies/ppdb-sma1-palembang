<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\InformasiController;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/informasi', [LandingController::class, 'informasi'])->name('informasi');
Route::get('/alur-pendaftaran', [LandingController::class, 'alurPendaftaran'])->name('alur-pendaftaran');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('kontak');
Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/pengaturan',  [PengaturanController::class, 'index'])->name('pengaturan');
Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi');


Route::get('/', function () {
    return view('pages.landing'); // atau merujuk ke controller jika kamu sudah pakai controller
})->name('home'); // <- Tambahkan bagian ini

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::get('/pendaftaran/{id}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::get('/pendaftaran/{id}/dokumen', [PendaftaranController::class, 'dokumen'])->name('pendaftaran.dokumen');
    Route::get('/pendaftaran/{id}/surat', [PendaftaranController::class, 'surat'])->name('pendaftaran.surat');
    Route::post('/pendaftaran/{id}/dokumen', [PendaftaranController::class, 'uploadDokumen'])->name('pendaftaran.dokumen');
    Route::post('/pendaftaran/{id}/ajukan', [PendaftaranController::class, 'ajukan'])->name('pendaftaran.ajukan');
    Route::get('/pendaftaran/{id}/cetak', [PendaftaranController::class, 'cetak'])->name('pendaftaran.cetak');
Route::get('/pendaftaran/{id}/bukti', [PendaftaranController::class, 'bukti'])->name('pendaftaran.bukti');
Route::get('/pendaftaran/{id}/cetak', [PendaftaranController::class, 'cetak'])->name('pendaftaran.cetak');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',                [AdminController::class, 'index'])->name('dashboard');
    Route::get('/peserta',                  [AdminController::class, 'peserta'])->name('peserta');
    Route::get('/peserta/{id}',             [AdminController::class, 'showPeserta'])->name('peserta.show');
    Route::patch('/peserta/{id}/status',    [AdminController::class, 'updateStatus'])->name('peserta.status');
    Route::get('/verifikasi',               [AdminController::class, 'verifikasi'])->name('verifikasi');
    Route::patch('/dokumen/{id}/status',    [AdminController::class, 'updateDokumen'])->name('dokumen.status');
    Route::get('/laporan',                  [AdminController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/ekspor',           [AdminController::class, 'ekspor'])->name('laporan.ekspor');
    Route::get('/pengaturan',               [AdminController::class, 'pengaturan'])->name('pengaturan');
    Route::post('/pengaturan',              [AdminController::class, 'updatePengaturan'])->name('pengaturan.update');
    // Verifikasi
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi');
    Route::get('/verifikasi/{pendaftaran}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::patch('/verifikasi/dokumen/{dokumen}', [VerifikasiController::class, 'updateDokumen'])->name('verifikasi.dokumen.update');
    Route::patch('/verifikasi/{pendaftaran}/status', [VerifikasiController::class, 'updatePendaftaran'])->name('verifikasi.update');

    // Pengumuman
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman');
    Route::get('/pengumuman/tambah', [PengumumanController::class, 'create'])->name('pengumuman.create');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::get('/pengumuman/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
    Route::patch('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('pengumuman.update');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
});

require __DIR__.'/auth.php';
