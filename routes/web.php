<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController;

// ── Halaman Publik ──────────────────────────────────
Route::get('/', [BeritaController::class, 'index'])->name('home');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/kategori/{slug}', [BeritaController::class, 'byCategory'])->name('berita.kategori');

// ── Auth ────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Admin ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('berita', PostController::class)->parameters(['berita' => 'berita']);
    Route::resource('kategori', CategoryController::class)->parameters(['kategori' => 'kategori'])
         ->except(['create', 'show', 'edit']);
});