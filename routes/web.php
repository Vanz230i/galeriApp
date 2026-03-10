<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\FotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::get('/album', [AlbumController::class, 'index'])->name('album');
Route::get('/albums', [AlbumController::class, 'index'])->name('albums');
Route::get('/foto', [FotoController::class, 'index'])->name('foto');

Route::middleware('auth')->group(function () {
    Route::post('/album', [AlbumController::class, 'store'])->name('album.store');
    Route::delete('/album/{album}', [AlbumController::class, 'destroy'])->name('album.destroy');
    Route::post('/foto', [FotoController::class, 'store'])->name('foto.store');
    Route::delete('/foto/{foto}', [FotoController::class, 'destroy'])->name('foto.destroy');
    Route::post('/foto/{foto}/like', [FotoController::class, 'toggleLike'])->name('foto.like');
    Route::post('/foto/{foto}/komentar', [FotoController::class, 'storeKomentar'])->name('foto.komentar');
    Route::delete('/foto/komentar/{komentarFoto}', [FotoController::class, 'destroyKomentar'])->name('foto.komentar.destroy');
    Route::view('/komentar', 'pages.komentar')->name('komentar');
    Route::view('/like', 'pages.like')->name('like');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
