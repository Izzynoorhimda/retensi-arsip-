<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArsipController;
use Illuminate\Support\Facades\Route;
use App\Models\Arsip;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/tambah.data', function () {
    return view('tambahdata');
})->middleware(['auth', 'verified'])->name('tambah.data');

// Jalur Khusus Admin
// Jalur Khusus Admin
Route::get('/admin/dashboard', function () {
    // 1. Ambil SEMUA data dari tabel arsips
    // with('user') supaya kita bisa tau nama user yang upload
    $semua_arsip = \App\Models\Arsip::with('user')->get(); 

    // 2. Kirim data tersebut ke file admin.blade.php
    return view('admin', compact('semua_arsip'));
})->middleware(['auth', 'admin'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Halaman utama dashboard
Route::get('/dashboard', [ArsipController::class, 'index'])->name('dashboard');

// Proses simpan data
Route::post('/arsip-simpan', [ArsipController::class, 'store'])->name('arsip.store');
require __DIR__.'/auth.php';