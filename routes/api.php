<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;

// === Genre Routes ===
Route::get('/genres', [GenreController::class, 'index']); // Read All
Route::post('/genres', [GenreController::class, 'store']); // Create

// === Author Routes ===
Route::get('/authors', [AuthorController::class, 'index']); // Read All
Route::post('/authors', [AuthorController::class, 'store']); // Create
