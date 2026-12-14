<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ManhwaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManhwaAdminController;

/*
|--------------------------------------------------------------------------
| Rute User / Publik
|--------------------------------------------------------------------------
*/
// Halaman Utama (Portal / Welcome)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Halaman Katalog / Discovery Manhwa
Route::get('/manhwa', [ManhwaController::class, 'index'])->name('manhwa.index');

// Halaman Detail & Baca Chapter
Route::get('/manhwa/{slug}', [ManhwaController::class, 'show'])->name('manhwa.show');
Route::get('/manhwa/{slug}/chapter/{chapterNumber}', [ManhwaController::class, 'read'])->name('manhwa.read');

/*
|--------------------------------------------------------------------------
| Rute Admin (URL Terpisah)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Halaman login & logout admin
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman dashboard & fitur admin (terproteksi middleware 'admin')
    Route::middleware(['admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/manhwa', [ManhwaAdminController::class, 'store'])->name('manhwa.store');
        Route::delete('/manhwa/{manhwa}', [ManhwaAdminController::class, 'destroy'])->name('manhwa.destroy');
        Route::post('/scrape', [ManhwaAdminController::class, 'scrape'])->name('scrape');
    });
});