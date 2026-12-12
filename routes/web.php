<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManhwaController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [ManhwaController::class, 'index'])->name('manhwa.index');
Route::get('/manhwa/{slug}', [ManhwaController::class, 'show'])->name('manhwa.show');
Route::get('/manhwa/{slug}/chapter/{chapterNumber}', [ManhwaController::class, 'read'])->name('manhwa.read');
