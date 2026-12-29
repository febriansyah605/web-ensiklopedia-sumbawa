<?php

use App\Http\Controllers\Pengunjung\BerandaController;
use App\Http\Controllers\Pengunjung\KomentarController;
use App\Http\Controllers\Pengunjung\HalamanController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\TourController;
use App\Http\Controllers\Pengunjung\TourController as TourPengunjung;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/kata-sambutan', [HalamanController::class, 'sambutan'])->name('sambutan');
Route::get('/artikel', [HalamanController::class, 'daftar'])->name('artikel.daftar');
Route::get('/artikel/{slug}', [HalamanController::class, 'artikel'])->name('artikel.tampil');
Route::post('/kunjungan/{slug}', [HalamanController::class, 'catatKunjungan'])->middleware('throttle:30,1')->name('kunjungan.catat');
Route::get('/video', [HalamanController::class, 'video'])->name('video');
Route::get('/tour/{tour}', [TourPengunjung::class, 'tampil'])->name('tour.tampil');

Route::post('/komentar', [KomentarController::class, 'simpan'])
    ->middleware('throttle:10,1')
    ->name('komentar.simpan');

Route::prefix('adminpanel')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/', [AuthController::class, 'form'])->name('login');
        Route::post('/', [AuthController::class, 'masuk'])->middleware('throttle:5,1')->name('admin.masuk');
    });
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::delete('/komentar/{komentar}', [DashboardController::class, 'hapusKomentar'])->name('admin.komentar.hapus');
        Route::post('/keluar', [AuthController::class, 'keluar'])->name('admin.keluar');
        Route::get('/draft', [TourController::class, 'draftGabungan'])->name('admin.draft');
        Route::get('/tour', [TourController::class, 'index'])->name('admin.tour');
        Route::get('/tour/tambah', [TourController::class, 'form'])->name('admin.tour.create');
        Route::get('/tour/{tour}/edit', [TourController::class, 'form'])->name('admin.tour.edit');
        Route::delete('/tour/{tour}', [TourController::class, 'destroy'])->name('admin.tour.hapus');
        Route::post('/tour/media', [TourController::class, 'media'])->name('admin.tour.media');
        Route::delete('/tour/scene/{scene}', [TourController::class, 'hapusScene'])->name('admin.tour.scene.hapus');
        Route::post('/tour/simpan/{tour?}', [TourController::class, 'simpan'])->name('admin.tour.simpan');
        Route::resource('artikel', ArtikelController::class)->except('show')->names([
            'index' => 'admin.artikel', 'create' => 'admin.artikel.create', 'store' => 'admin.artikel.store',
            'edit' => 'admin.artikel.edit', 'update' => 'admin.artikel.update', 'destroy' => 'admin.artikel.destroy',
        ])->parameters(['artikel' => 'artikel']);
        Route::controller(KontenController::class)->group(function () {
            Route::get('/video', 'video')->name('admin.video');
            Route::get('/video/tambah', 'videoForm')->name('admin.video.create');
            Route::get('/video/{video}/edit', 'videoForm')->name('admin.video.edit');
            Route::post('/video/{video?}', 'videoSimpan')->name('admin.video.simpan');
            Route::delete('/video/{video}', 'videoHapus')->name('admin.video.hapus');
            Route::get('/tentang', 'tentang')->name('admin.tentang');
            Route::get('/tentang/edit', 'tentangForm')->name('admin.tentang.edit');
            Route::post('/tentang', 'tentangSimpan')->name('admin.tentang.simpan');
        });
    });
});



