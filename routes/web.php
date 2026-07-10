<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan/create', [MahasiswaController::class, 'create'])->name('create');
    Route::post('/pengajuan', [MahasiswaController::class, 'store'])->name('store');
    Route::get('/pengajuan/{pengajuan}', [MahasiswaController::class, 'show'])->name('show');
    Route::get('/pengajuan/{pengajuan}/download', [MahasiswaController::class, 'download'])->name('download');
    Route::get('/pengajuan/{pengajuan}/lampiran', [MahasiswaController::class, 'downloadLampiran'])->name('pengajuan.lampiran');
});

// Area Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan/{pengajuan}', [AdminController::class, 'show'])->name('show');
    Route::post('/pengajuan/{pengajuan}/proses', [AdminController::class, 'proses'])->name('proses');
    Route::post('/pengajuan/{pengajuan}/tolak', [AdminController::class, 'tolak'])->name('tolak');
    Route::post('/pengajuan/{pengajuan}/setujui', [AdminController::class, 'setujui'])->name('setujui');
    Route::get('/pengajuan/{pengajuan}/pdf', [AdminController::class, 'downloadPdf'])->name('pdf');
    
    // DIPERBAIKI: Otomatis menghasilkan name: 'admin.pengajuan.lampiran'
    Route::get('/pengajuan/{pengajuan}/lampiran', [AdminController::class, 'downloadLampiran'])->name('pengajuan.lampiran');
    Route::delete('/pengajuan/{pengajuan}', [AdminController::class, 'destroy'])->name('destroy');
});