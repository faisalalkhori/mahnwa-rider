
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ManhwaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManhwaAdminController;

// Halaman Portal
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Halaman Index Manhwa
Route::get('/manhwa', [ManhwaController::class, 'index'])
    ->name('manhwa.index');

// Halaman Komik
Route::get('/komik', [ManhwaController::class, 'komik'])
    ->name('komik.index');

// Halaman Detail Manhwa
Route::get('/manhwa/{slug}', [ManhwaController::class, 'show'])
    ->name('manhwa.show');

// Halaman Baca Chapter
Route::get('/manhwa/{slug}/chapter/{chapterNumber}', [ManhwaController::class, 'read'])
    ->name('manhwa.read');

// Halaman Pustaka (Bisa diakses guest & auth)
Route::get('/pustaka', [BookmarkController::class, 'index'])
    ->name('library');

// Bookmark Toggle (Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::post('/bookmark/toggle', [BookmarkController::class, 'toggle'])
        ->name('bookmark.toggle');
});

// Rute Admin
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::middleware(['admin'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/manhwa', [ManhwaAdminController::class, 'store'])
            ->name('manhwa.store');

        Route::post('/manhwa/{manhwa}/cover', [ManhwaAdminController::class, 'updateCover'])
            ->name('manhwa.cover.update');

        Route::delete('/manhwa/{manhwa}', [ManhwaAdminController::class, 'destroy'])
            ->name('manhwa.destroy');

        Route::post('/scrape', [ManhwaAdminController::class, 'scrape'])
            ->name('scrape');
    });
});
