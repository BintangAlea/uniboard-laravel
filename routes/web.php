<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPostController::class, 'index'])->name('home');
Route::get('/pengumuman', [PublicPostController::class, 'index'])->name('posts.public.index');
Route::get('/kategori/{slug}', [PublicPostController::class, 'byCategory'])->name('posts.public.category');
Route::get('/pengumuman/{slug}/download', [PublicPostController::class, 'downloadAttachment'])->name('posts.public.download');
Route::get('/pengumuman/{slug}', [PublicPostController::class, 'show'])->name('posts.public.show');
Route::get('/berita/{slug}/download', [PublicPostController::class, 'downloadAttachment']);
Route::get('/berita/{slug}', [PublicPostController::class, 'show']);
Route::post('/preferensi', [PublicPostController::class, 'savePreference'])->name('preferences.save');

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['CekRole:mahasiswa,admin'])->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

Route::prefix('admin')->name('admin.')->middleware(['CekRole:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [AdminCategoryController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force', [AdminCategoryController::class, 'forceDelete'])->name('forceDelete');
    });

    Route::prefix('posts')->name('posts.')->group(function () {
        Route::get('/', [AdminPostController::class, 'index'])->name('index');
        Route::get('/trash', [AdminPostController::class, 'trash'])->name('trash');
        Route::get('/create', [AdminPostController::class, 'create'])->name('create');
        Route::post('/', [AdminPostController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminPostController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminPostController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminPostController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [AdminPostController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force', [AdminPostController::class, 'forceDelete'])->name('forceDelete');
        Route::post('/{id}/notify', [AdminPostController::class, 'sendNotification'])->name('notify');
    });
});
