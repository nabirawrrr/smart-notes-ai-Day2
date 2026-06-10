<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;

// Mau diakses lewat mana aja, tetep dipaksa buka halaman NOTES!
Route::get('/', [NoteController::class, 'index']);
Route::get('/login', [NoteController::class, 'index']);
Route::get('/notes', [NoteController::class, 'index']);
Route::post('/notes/summary', [NoteController::class, 'summary']);