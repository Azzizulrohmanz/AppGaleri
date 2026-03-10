<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\LikeKomentarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth Routes
Route::get('/', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.showLogin');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.showRegister');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Gallery Routes (Public)
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.public');
Route::get('/album/{album_id}', [GalleryController::class, 'album'])->name('gallery.album');
Route::get('/foto/{foto_id}', [GalleryController::class, 'foto'])->name('gallery.foto');
Route::get('/user/{user_id}', [GalleryController::class, 'user'])->name('gallery.user');

// Auth Profile Routes
Route::get('/profile', [AuthController::class, 'profile'])->name('auth.profile');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('auth.updateProfile');

// Photo Upload Route (Authenticated)
Route::post('/foto/upload', [FotoController::class, 'uploadFromGallery'])->name('foto.uploadFromGallery');

// Album Create Route (Authenticated)
Route::post('/album/create', [AlbumController::class, 'createFromGallery'])->name('album.createFromGallery');

// Like & Komentar Routes (Authenticated)
Route::post('/foto/{foto_id}/like', [LikeKomentarController::class, 'toggleLike'])->name('foto.toggleLike');
Route::post('/foto/{foto_id}/komentar', [LikeKomentarController::class, 'addComment'])->name('foto.addComment');
Route::get('/foto/{foto_id}/komentars', [LikeKomentarController::class, 'getComments'])->name('foto.getComments');
Route::get('/foto/{foto_id}/check-like', [LikeKomentarController::class, 'checkUserLike'])->name('foto.checkLike');

// Admin CRUD Routes
Route::prefix('admin')->group(function () {
    // Albums CRUD
    Route::resource('albums', AlbumController::class, [
        'parameters' => ['album' => 'album_id']
    ]);

    // Fotos CRUD
    Route::resource('fotos', FotoController::class, [
        'parameters' => ['foto' => 'foto_id']
    ]);

    // Users CRUD
    Route::resource('users', UserController::class, [
        'parameters' => ['user' => 'user_id']
    ]);
});
