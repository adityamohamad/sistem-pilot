<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PilotController;

/*
|--------------------------------------------------------------------------
| ROUTE UMUM
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | CRUD DATA PILOT
    |--------------------------------------------------------------------------
    */
    Route::prefix('pilots')->name('pilots.')->group(function () {
        Route::get('/', [AdminController::class, 'indexPilot'])->name('index');
        Route::get('/create', [AdminController::class, 'createPilot'])->name('create');
        Route::post('/store', [AdminController::class, 'storePilot'])->name('store');
        Route::get('/edit/{id}', [AdminController::class, 'editPilot'])->name('edit');
        Route::post('/update/{id}', [AdminController::class, 'updatePilot'])->name('update');
        Route::get('/delete/{id}', [AdminController::class, 'deletePilot'])->name('delete');
    });

    /*
    |--------------------------------------------------------------------------
    | CRUD JADWAL PENERBANGAN
    |--------------------------------------------------------------------------
    */
    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [AdminController::class, 'indexJadwal'])->name('index');
        Route::get('/create', [AdminController::class, 'createJadwal'])->name('create');
        Route::post('/store', [AdminController::class, 'storeJadwal'])->name('store');
        Route::get('/edit/{id}', [AdminController::class, 'editJadwal'])->name('edit');
        Route::post('/update/{id}', [AdminController::class, 'updateJadwal'])->name('update');
        Route::get('/delete/{id}', [AdminController::class, 'deleteJadwal'])->name('delete');
    });


    /*
    |--------------------------------------------------------------------------
    | LAPORAN PENERBANGAN (DARI PILOT)
    |--------------------------------------------------------------------------
    */
    Route::prefix('laporan')->name('laporan.')->group(function () {
        // Halaman daftar seluruh laporan pilot
        Route::get('/', [AdminController::class, 'indexLaporan'])->name('index');

        // Detail laporan berdasarkan pilot tertentu
        Route::get('/pilot/{pilot}', [AdminController::class, 'showLaporan'])->name('show');
        Route::put('/verifikasi/{id}', [AdminController::class, 'verifikasiLaporan'])->name('verifikasi');
        Route::get('/download/{id}', [AdminController::class, 'downloadPDF'])->name('download');
    });
});

/*
|--------------------------------------------------------------------------
| ROUTE PILOT
|--------------------------------------------------------------------------
*/
Route::prefix('pilot')->name('pilot.')->group(function () {
    // Dashboard Pilot
    Route::get('/dashboard', [PilotController::class, 'dashboard'])->name('dashboard');

    // Jadwal yang ditugaskan untuk pilot
    Route::get('/jadwal', [PilotController::class, 'jadwal'])->name('jadwal');

    // Detail jadwal tertentu
    Route::get('/jadwal/{id}', [PilotController::class, 'detailJadwal'])->name('jadwal.detail');
    Route::put('/jadwal/update-status/{id}', [\App\Http\Controllers\PilotController::class, 'updateStatus'])
        ->name('jadwal.updateStatus');

    // Laporan penerbangan (pilot mengisi)
    Route::get('/laporan', [PilotController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/create/{jadwal_id?}', [PilotController::class, 'createLaporan'])->name('laporan.create');

    Route::post('/laporan/store', [PilotController::class, 'storeLaporan'])->name('laporan.store');
});
