<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/halo', function () {
    return 'Halo, Laravel berjalan di Docker dan terhubung ke Neon.tech';
});

Route::get('/home', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Tambahkan route resource posts di sini
Route::resource('posts', PostController::class);