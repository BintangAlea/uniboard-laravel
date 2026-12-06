<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminExportImportController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\AdminPostDataTableController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPostController::class, 'index'])->name('home');
Route::prefix('pengumuman')->name('posts.public.')->group(function () {
    Route::get('/', [PublicPostController::class, 'index'])->name('index');
    Route::get('/{slug}/download', [PublicPostController::class, 'downloadAttachment'])->name('download');
    Route::get('/{slug}', [PublicPostController::class, 'show'])->name('show');
});
Route::get('/kategori/{slug}', [PublicPostController::class, 'byCategory'])->name('posts.public.category');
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
        Route::get('/export/excel', [AdminExportImportController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [AdminExportImportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/import/template', [AdminExportImportController::class, 'downloadTemplate'])->name('import.template');
        Route::post('/import', [AdminExportImportController::class, 'import'])->name('import');
        Route::get('/datatable', [AdminExportImportController::class, 'dataTable'])->name('datatable');
        Route::get('/datatable/data', AdminPostDataTableController::class)->name('datatable.data');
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
