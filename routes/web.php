<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SistemPakarController;
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| USER (PUBLIK)
|--------------------------------------------------------------------------
*/

// Halaman index + penjelasan sistem pakar
Route::get('/', [SistemPakarController::class, 'index'])
    ->name('user.index');

// Form input kondisi sosial
Route::get('/form', [SistemPakarController::class, 'form'])
    ->name('user.form');

// Proses forward chaining (hasil online)
Route::post('/proses', [SistemPakarController::class, 'proses'])
    ->name('user.proses');

Route::post('/kirim-email', [SistemPakarController::class, 'kirimEmail'])
    ->name('user.kirim.email');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Auth::routes();


/*
|--------------------------------------------------------------------------
| REDIRECT SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/home', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('user.index');
})->middleware('auth')->name('home');


/*
|--------------------------------------------------------------------------
| ADMIN AREA (KHUSUS ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // ========================
    // DASHBOARD
    // ========================
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');


    // ========================
    // KONDISI SOSIAL (K)
    // ========================
    Route::get('/kondisi', [AdminController::class, 'kondisiIndex'])
        ->name('kondisi.index');

    Route::get('/kondisi/create', [AdminController::class, 'kondisiCreate'])
        ->name('kondisi.create');

    Route::post('/kondisi', [AdminController::class, 'kondisiStore'])
        ->name('kondisi.store');

    Route::get('/kondisi/{id}/edit', [AdminController::class, 'kondisiEdit'])
        ->name('kondisi.edit');

    Route::put('/kondisi/{id}', [AdminController::class, 'kondisiUpdate'])
        ->name('kondisi.update');

    Route::delete('/kondisi/{id}', [AdminController::class, 'kondisiDestroy'])
        ->name('kondisi.destroy');


    // ========================
    // KATEGORI KELAYAKAN (A)
    // ========================
    Route::get('/kategori', [AdminController::class, 'kategoriIndex'])
        ->name('kategori.index');

    Route::get('/kategori/create', [AdminController::class, 'kategoriCreate'])
        ->name('kategori.create');

    Route::post('/kategori', [AdminController::class, 'kategoriStore'])
        ->name('kategori.store');

    Route::get('/kategori/{id}/edit', [AdminController::class, 'kategoriEdit'])
        ->name('kategori.edit');

    Route::put('/kategori/{id}', [AdminController::class, 'kategoriUpdate'])
        ->name('kategori.update');

    Route::delete('/kategori/{id}', [AdminController::class, 'kategoriDestroy'])
        ->name('kategori.destroy');


    // ========================
    // RULE (FORWARD CHAINING)
    // ========================
    Route::get('/rule', [AdminController::class, 'ruleIndex'])
        ->name('rule.index');

    Route::post('/rule', [AdminController::class, 'ruleStore'])
        ->name('rule.store');

    // Data Pemohon
    Route::get('/pemohon', [AdminController::class, 'riwayatIndex'])
     ->name('pemohon.index');

});
