<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AboutSectionController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TrashController;

Route::get('/', [UserController::class, 'index'])->name('home');
Route::get('/tentang-kami', [UserController::class, 'show'])->name('tentang-kami');
Route::get('/berita', [UserController::class, 'news'])->name('berita');
Route::get('/berita/{id}', [UserController::class, 'showBerita'])->name('beritus.show');

Route::get('/geleri', [UserController::class, 'gallery'])->name('gallery');
Route::get('/kontak', [UserController::class, 'contact'])->name('kontak-kami');
Route::post('/kontak', [UserController::class, 'store'])->name('kontak.store');



Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/admin/profile', [AdminController::class, 'edit'])->name('profile.edit');
    Route::post('/admin/profile', [AdminController::class, 'update'])->name('profile.update');
    Route::post('/admin/profile/password', [AdminController::class, 'updatePassword'])->name('profile.updatePassword');
    // Berita
    Route::get('/admin/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/admin/berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/admin/berita/store', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/admin/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');
    Route::get('/admin/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/admin/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/admin/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');

    // Galeri
    Route::get('/admin/galeri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('/admin/galeri/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/admin/galeri/store', [GaleriController::class, 'store'])->name('galeri.store');
    Route::delete('/admin/galeri/{id}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

    // Kontak
    Route::get('/admin/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::delete('/admin/kontak/{id}', [KontakController::class, 'destroy'])->name('kontak.destroy');


    // About Section
    Route::get('/admin/about', [AboutSectionController::class, 'show'])->name('about.index');
    Route::get('/admin/about/create', [AboutSectionController::class, 'create'])->name('about.create');
    Route::post('/admin/about/store', [AboutSectionController::class, 'store'])->name('about.store');
    Route::get('/admin/about/{id}/edit', [AboutSectionController::class, 'edit'])->name('about.edit');
    Route::put('/admin/about/{id}', [AboutSectionController::class, 'update'])->name('about.update');
    Route::delete('/admin/about/{id}', [AboutSectionController::class, 'destroy'])->name('about.destroy');

    // routes/web.php
    Route::get('/admin/about/kontak', [AboutSectionController::class, 'editKontak'])->name('about.kontak.index');
    Route::put('/admin/about/kontak/update', [AboutSectionController::class, 'updateKontak'])->name('about.kontak.update');

    // routes dalete
    Route::get('/admin/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/admin/trash/restore/{type}/{id}', [TrashController::class, 'restore'])->name('trash.restore');
    Route::delete('/admin/trash/force-delete/{type}/{id}', [TrashController::class, 'forceDelete'])->name('trash.forceDelete');

});
