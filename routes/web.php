<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ArtworkController;

// Home page
Route::get('/', function () {
    return view('welcome');
});

// About page
Route::get('/about', [PageController::class, 'about'])->name('about');

// Artists
Route::get('/artists', [ArtistController::class, 'index'])->name('artists');

// Artworks
Route::get('/artworks', [ArtworkController::class, 'index'])->name('artworks');

Route::get('/artists/create', [ArtistController::class, 'create'])->name('artists.create');

// Artists CRUD
Route::get('/artists', [ArtistController::class, 'index'])->name('artists');
Route::get('/artists/create', [ArtistController::class, 'create'])->name('artists.create');
Route::post('/artists', [ArtistController::class, 'store'])->name('artists.store');
Route::get('/artists/{id}/edit', [ArtistController::class, 'edit'])->name('artists.edit');
Route::put('/artists/{id}', [ArtistController::class, 'update'])->name('artists.update');
Route::delete('/artists/{id}', [ArtistController::class, 'destroy'])->name('artists.destroy');

