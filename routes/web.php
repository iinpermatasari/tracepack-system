<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Operator1Controller;
use App\Http\Controllers\Operator2Controller;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\SupervisorOperatorController;
use App\Http\Controllers\SupervisorProductController;
use Illuminate\Support\Facades\Route;

// 1. Jalur Autentikasi (Bisa diakses sebelum login)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. Ruang Kerja Operator 1 (Blister Insert & NG)
Route::middleware(['auth', 'role:operator_1'])->prefix('operator-1')->name('operator1.')->group(function () {
    Route::get('/dashboard', [Operator1Controller::class, 'index'])->name('dashboard');
    Route::post('/blister', [Operator1Controller::class, 'store'])->name('blister.store');
});

// 3. Ruang Kerja Operator 2 (Packing Box & Cetak Label)
Route::middleware(['auth', 'role:operator_2'])->prefix('operator-2')->name('operator2.')->group(function () {
    Route::get('/dashboard', [Operator2Controller::class, 'index'])->name('dashboard');
    Route::post('/boxes', [Operator2Controller::class, 'store'])->name('boxes.store');
    Route::get('/boxes/labels-bulk', [Operator2Controller::class, 'labelBulk'])->name('boxes.labels.bulk');
    Route::get('/boxes/{box}/label', [Operator2Controller::class, 'label'])->name('boxes.label');
});

// 4. Ruang Kerja Supervisor (Monitoring, Traceability & Laporan)
Route::middleware(['auth', 'role:supervisor'])->prefix('supervisor')->name('supervisor.')->group(function () {
    Route::get('/dashboard', [SupervisorController::class, 'index'])->name('dashboard');
    Route::get('/batches/{batch}', [SupervisorController::class, 'show'])->name('batches.show');
    Route::get('/report', [SupervisorController::class, 'export'])->name('report');
    Route::resource('products', SupervisorProductController::class)->except(['show']);
    Route::resource('operators', SupervisorOperatorController::class)->except(['show']);
});
