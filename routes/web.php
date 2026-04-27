<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayfairController;

// Redirect root ke halaman enkripsi
Route::get('/', function () {
    return redirect()->route('playfair.encrypt');
});

// =========================
// HALAMAN ENKRIPSI
// =========================
Route::get('/encrypt', [PlayfairController::class, 'encrypt'])->name('playfair.encrypt');

// =========================
// ENKRIPSI STEP BY STEP
// =========================
Route::post('/encrypt/row', [PlayfairController::class, 'processEncryptRow'])->name('playfair.encrypt.row');
Route::post('/encrypt/column', [PlayfairController::class, 'processEncryptColumn'])->name('playfair.encrypt.column');

// =========================
// DEKRIPSI STEP BY STEP
// =========================
Route::post('/decrypt/column', [PlayfairController::class, 'processDecryptColumn'])->name('playfair.decrypt.column');
Route::post('/decrypt/row', [PlayfairController::class, 'processDecryptRow'])->name('playfair.decrypt.row');

// =========================
// GENERATOR MATRIKS
// =========================
Route::get('/matrix', [PlayfairController::class, 'matrix'])->name('playfair.matrix');
Route::post('/matrix/generate', [PlayfairController::class, 'generateMatrix'])->name('playfair.matrix.generate');
