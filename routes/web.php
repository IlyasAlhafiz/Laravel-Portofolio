<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\VerifikasiUserController;
use App\Http\Controllers\BerandaUserController;
use App\Http\Controllers\BerandaAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\pendingcontroller;
use App\Http\Middleware\isAdmin;

Route::get('/', [BerandaController::class, 'index'])->name('beranda')->name('welcome');
Route::get('/karya/{slug}', [BerandaController::class, 'showkarya'])->name('karya.detail');
Route::get('/prestasi/{slug}', [BerandaController::class, 'showprestasi'])->name('prestasi.detail');
Route::get('/pending', [pendingcontroller::class, 'indexs'])->name('pending');

Auth::routes();

Route::prefix('user')->as('user.')->middleware('auth', isAdmin::class . ':user')->group(function () {
    Route::resource('beranda', UserController::class);
    Route::resource('karya', KaryaController::class);
    Route::resource('prestasi', PrestasiController::class);
    Route::resource('verifikasi', VerifikasiUserController::class);
    Route::put('/verifikasi/{id}/pengajuan', [VerifikasiUserController::class, 'ajukanPerubahan'])->name('pengajuan.update');
    Route::get('/profil', [UserController::class, 'profil'])->name('profil.index');
    Route::put('/profil', [UserController::class, 'updateProfil'])->name('profil.update');
    Route::patch('/karya/foto/{id}/cover', [KaryaController::class, 'setCover'])->name('karya.cover.set');
    Route::patch('/prestasi/foto/{id}/cover', [PrestasiController::class, 'setCover'])->name('prestasi.cover.set');
    Route::delete('/karya/foto/{id}', [KaryaController::class, 'destroyFoto'])->name('karya.foto.destroy');
    Route::delete('/prestasi/foto/{id}', [PrestasiController::class, 'destroyFoto'])->name('prestasi.foto.destroy');
});

Route::prefix('admin')->as('admin.')->middleware(['auth', isAdmin::class . ':admin'])->group(function () {
    Route::resource('beranda', AdminController::class);
    Route::get('user', [AdminController::class, 'indexUserKaryaPrestasi'])->name('user.index');
    Route::get('user/{id}', [AdminController::class, 'show'])->name('user.show');
    Route::get('karya', [AdminController::class, 'karyaList'])->name('karya.index');
    Route::get('prestasi', [AdminController::class, 'prestasiList'])->name('prestasi.index');
    Route::get('verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('verifikasi/{slug}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('verifikasi/{slug}/{aksi}', [VerifikasiController::class, 'aksi'])->name('verifikasi.aksi');
    Route::post('/admin/verifikasi/{slug}/{status}', [VerifikasiController::class, 'aksi'])->name('verifikasi.aksi');
    Route::get('/prestasi/{id}', [PrestasiController::class, 'show'])->name('prestasi.show');
});
