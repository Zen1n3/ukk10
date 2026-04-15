<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('siswa.login.form');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showSiswaLoginForm'])->name('siswa.login.form');
    Route::post('/login', [AuthController::class, 'loginSiswa'])->name('siswa.login');

    Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login.form');
    Route::post('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [SiswaController::class, 'myReports'])->name('reports.index');
    Route::get('/reports/create', [SiswaController::class, 'createReport'])->name('reports.create');
    Route::post('/reports', [SiswaController::class, 'storeReport'])->name('reports.store');
    Route::get('/reports/{reportId}/edit', [SiswaController::class, 'editReport'])->name('reports.edit');
    Route::put('/reports/{reportId}', [SiswaController::class, 'updateReport'])->name('reports.update');
    Route::delete('/reports/{reportId}', [SiswaController::class, 'destroyReport'])->name('reports.destroy');
    Route::get('/reports/{reportId}', [SiswaController::class, 'showReport'])->name('reports.show');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/aspirations', [AdminController::class, 'aspirations'])->name('aspirations.index');
    Route::get('/aspirations/{reportId}', [AdminController::class, 'showAspiration'])->name('aspirations.show');
    Route::put('/aspirations/{reportId}', [AdminController::class, 'updateAspiration'])->name('aspirations.update');

    Route::get('/categories', [AdminController::class, 'categories'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{kategoriId}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');

    Route::get('/students', [AdminController::class, 'students'])->name('students.index');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::put('/students/{siswaId}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{siswaId}', [AdminController::class, 'destroyStudent'])->name('students.destroy');
});
