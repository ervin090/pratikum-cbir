<?php

use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung diarahkan ke daftar gambar
Route::redirect('/', '/images');

// Route khusus WAJIB ditulis SEBELUM Route::resource
Route::controller(ImageController::class)->prefix('images')->name('images.')->group(function () {
    Route::get('/search', 'searchForm')->name('search.form');
    Route::post('/search', 'search')->name('search');
    Route::post('/reindex', 'reindex')->name('reindex');
});

// Satu baris ini membuat 7 route CRUD sekaligus
Route::resource('images', ImageController::class);