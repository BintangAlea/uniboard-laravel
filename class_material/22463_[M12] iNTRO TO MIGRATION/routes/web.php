<?php

use App\Http\Controllers\ExportImportController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\IntroController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\TutorDB;
use App\Http\Controllers\TutorFormController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('contoh')->group(function () {
    // localhost:8000/contoh/aboutme
    Route::get('aboutme', [IntroController::class, 'daftarMahasiswa']);

    // http://localhost:8000/contoh/detail/dosen/nama/jojo
    // http://localhost:8000/contoh/detail/dosen/nama
    Route::get('detail/{jabatan}/nama/{namasaya?}', [IntroController::class, 'detail']);
});

Route::prefix('tutorform')->group(function () {
    Route::prefix('buku')->group(function () {
        // GET localhost:8000/tutorform/buku/
        Route::get('/', [TutorFormController::class, 'index']);
        // POST localhost:8000/tutorform/buku/
        Route::post('/', [TutorFormController::class, 'store']);
        // DELETE localhost:8000/tutorform/buku/67
        Route::delete('/{id}', [TutorFormController::class, 'destroy']);

        // url untuk fitur edit
        Route::get('/{id}', [TutorFormController::class, 'show']);
        Route::put('/{id}', [TutorFormController::class, 'update']);
    });

    Route::prefix('sessioncookie')->group(function () {
        // localhost:8000/tutorform/sessioncookie/buat
        Route::get('buat', [TutorFormController::class, 'buat']);
        Route::get('baca', [TutorFormController::class, 'baca']);
        Route::get('hapus', [TutorFormController::class, 'hapus']);
    });
});

// tutordb
Route::prefix('tutordb')->middleware(['CekRole:admin'])->group(function () {
    Route::get('/', [TutorDB::class, 'index']);
    Route::post('/', [TutorDB::class, 'store']);
    Route::delete('/{id}', [TutorDB::class, 'destroy']);
    Route::get('/{id}', [TutorDB::class, 'edit']);
    Route::put('/{id}', [TutorDB::class, 'update']);
});


// toko
Route::prefix('toko')->group(function () {
    Route::get('/', [TokoController::class, 'index']);
    Route::post('/proses', [TokoController::class, 'proses']);
    Route::get('/hapus/{toko_id}/{book_id}', [TokoController::class, 'hapus']);
});

Route::get('/login', [LoginController::class, 'login']);
Route::post('/dologin', [LoginController::class, 'doLogin']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::get('/kecualisupp', [LoginController::class, 'kecualiSupplier'])->middleware(['CekRole:admin,pengguna']);


Route::prefix('galeri')->middleware(['CekRole:admin,pengguna,supplier'])->group(function () {
    Route::get('/upload', [GaleriController::class, 'upload']);
    Route::post('/doupload', [GaleriController::class, 'doUpload']);
    Route::get('/download/{namafile}', [GaleriController::class, 'download']);
});


Route::prefix('surat')->group(function () {
    Route::get('/preview', [SuratController::class, 'preview']);
    Route::get('/kirim', [SuratController::class, 'kirim']);
});


Route::prefix('exportimport')->name('exportimport.')->group(function () {
    Route::get('/', [ExportImportController::class, 'index'])->name('index');
    Route::get('/excel', [ExportImportController::class, 'exportExcel'])->name('excel');
    Route::post('/import', [ExportImportController::class, 'importExcel'])->name('import.store');
    Route::get('/template', [ExportImportController::class, 'templateExcel'])->name('template');
    Route::get('/pdf', [ExportImportController::class, 'exportPdf'])->name('pdf');
});
