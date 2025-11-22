<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\DashboardController;


// Redirect ke halaman utama
Route::get('/', function () {
    return redirect()->route('penghuni.index');
});

// Resource CRUD Penghuni
Route::resource('penghuni', PenghuniController::class)
    ->parameters(['penghuni' => 'id_penghuni']);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
