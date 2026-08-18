<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\ActivityLogController;
use App\Models\Surat;
use Illuminate\Support\Facades\Route;

// ========== LANDING PAGE ==========
Route::get('/', function () {
    $totalSurat = Surat::count();
    $suratMasuk = Surat::where('jenis_surat', 'Masuk')->count();
    $suratKeluar = Surat::where('jenis_surat', 'Keluar')->count();

    return view('landing', compact('totalSurat', 'suratMasuk', 'suratKeluar'));
})->name('landing');

// ========== AUTHENTICATION ==========
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== PROTECTED ROUTES (Semua User Login) ==========
Route::middleware(['auth'])->group(function () {
    // Halaman utama surat
    Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
    Route::get('/surat/masuk', [SuratController::class, 'masuk'])->name('surat.masuk');
    Route::get('/surat/keluar', [SuratController::class, 'keluar'])->name('surat.keluar');
});

// ========== ADMIN ROUTES (Hanya Admin) ==========
Route::middleware(['auth', 'admin'])->group(function () {
    // CRUD Surat
    Route::get('/surat/create', [SuratController::class, 'create'])->name('surat.create');
    Route::post('/surat', [SuratController::class, 'store'])->name('surat.store');
    Route::get('/surat/{id}/edit', [SuratController::class, 'edit'])->name('surat.edit');
    Route::put('/surat/{id}', [SuratController::class, 'update'])->name('surat.update');
    Route::delete('/surat/{id}', [SuratController::class, 'destroy'])->name('surat.destroy');

    // Log Aktivitas
    Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('log.index');
});