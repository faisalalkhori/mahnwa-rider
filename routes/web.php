<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManhwaController;

// Halaman Utama (Home / Discovery)
Route::get('/', [ManhwaController::class, 'index'])->name('manhwa.index');

// Halaman Portal / Welcome (Opsional dari ide temanmu)
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Halaman Detail & Baca Chapter
Route::get('/manhwa/{slug}', [ManhwaController::class, 'show'])->name('manhwa.show');
Route::get('/manhwa/{slug}/chapter/{chapterNumber}', [ManhwaController::class, 'read'])->name('manhwa.read');