<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\MobilGambarController;
use App\Http\Controllers\Admin\MobilSumberDataController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenilaianController;
use App\Http\Controllers\Admin\PerhitunganController;
use App\Http\Controllers\Admin\RiwayatController;
use App\Http\Controllers\Admin\SubkriteriaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MetodeController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('katalog.index');
Route::get('/mobil/{mobil}', [CatalogController::class, 'show'])->name('mobil.show');
Route::get('/rekomendasi', [RecommendationController::class, 'create'])->name('rekomendasi.create');
Route::post('/rekomendasi', [RecommendationController::class, 'store'])->name('rekomendasi.store');
Route::get('/rekomendasi/{permintaan}/hasil', [RecommendationController::class, 'hasil'])->name('rekomendasi.hasil');
Route::get('/rekomendasi/{permintaan}/perhitungan', [RecommendationController::class, 'perhitungan'])->name('rekomendasi.perhitungan');
Route::get('/metode-saw', [MetodeController::class, 'index'])->name('metode');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])->name('login.store');
    });

    Route::post('logout', [LoginController::class, 'destroy'])
        ->middleware(['auth', 'admin'])
        ->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::put('kriteria/bobot', [KriteriaController::class, 'updateBobot'])->name('kriteria.bobot');
        Route::patch('kriteria/{kriteria}/toggle', [KriteriaController::class, 'toggle'])->name('kriteria.toggle');
        Route::resource('kriteria', KriteriaController::class)
            ->except(['show', 'destroy'])
            ->parameters(['kriteria' => 'kriteria']);

        Route::patch('mobil/{mobil}/nonaktif', [MobilController::class, 'nonaktif'])->name('mobil.nonaktif');
        Route::patch('mobil/{mobil}/aktifkan', [MobilController::class, 'aktifkan'])->name('mobil.aktifkan');
        Route::patch('mobil/{mobil}/review', [MobilController::class, 'review'])->name('mobil.review');

        Route::post('mobil/{mobil}/gambar', [MobilGambarController::class, 'store'])->name('mobil.gambar.store');
        Route::put('mobil/{mobil}/gambar/{gambar}', [MobilGambarController::class, 'update'])->name('mobil.gambar.update');
        Route::delete('mobil/{mobil}/gambar/{gambar}', [MobilGambarController::class, 'destroy'])->name('mobil.gambar.destroy');
        Route::patch('mobil/{mobil}/gambar/{gambar}/utama', [MobilGambarController::class, 'utama'])->name('mobil.gambar.utama');

        Route::post('mobil/{mobil}/sumber', [MobilSumberDataController::class, 'store'])->name('mobil.sumber.store');
        Route::put('mobil/{mobil}/sumber/{sumber}', [MobilSumberDataController::class, 'update'])->name('mobil.sumber.update');
        Route::delete('mobil/{mobil}/sumber/{sumber}', [MobilSumberDataController::class, 'destroy'])->name('mobil.sumber.destroy');

        Route::resource('mobil', MobilController::class)->except(['destroy']);

        Route::resource('subkriteria', SubkriteriaController::class)
            ->except(['show'])
            ->parameters(['subkriteria' => 'subkriteria']);
        Route::resource('penilaian', PenilaianController::class)->except(['show']);

        Route::get('perhitungan', [PerhitunganController::class, 'index'])->name('perhitungan.index');
        Route::post('perhitungan', [PerhitunganController::class, 'preview'])->name('perhitungan.preview');

        Route::get('riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
        Route::get('riwayat/{permintaan}', [RiwayatController::class, 'show'])->name('riwayat.show');

        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('pengaturan/profil', [PengaturanController::class, 'updateProfile'])->name('pengaturan.profil');
        Route::put('pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
    });
});
