<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TenagaPendidikController;
use App\Http\Controllers\PesertaDidikController;

/*
|--------------------------------------------------------------------------
| 1. HALAMAN UTAMA & REDIRECT LOGIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    if (auth('admin')->check()) return redirect()->route('admin.dashboard');
    if (auth('guru')->check() || auth('tendik')->check()) return redirect()->route('pegawai.dashboard');
    return redirect()->route('welcome');
})->name('dashboard');

// Route login default
Route::get('/login', function () {
    return redirect()->route('pegawai.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATION (GUEST AREA)
|--------------------------------------------------------------------------
*/
// ADMIN LOGIN
Route::middleware('guest:admin')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'loginAdmin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'processAdmin'])->name('admin.login.submit');
});

// PEGAWAI LOGIN (GURU & TENDIK)
Route::middleware('guest:guru,tendik')->group(function () {
    Route::get('/pegawai/login', [AuthController::class, 'loginEmployee'])->name('pegawai.login');
    Route::post('/pegawai/login', [AuthController::class, 'processEmployee'])->name('pegawai.authenticate');
});

/*
|--------------------------------------------------------------------------
| 3. DATA PUBLIK (Bebas Akses Tanpa Login)
|--------------------------------------------------------------------------
*/
// GURU
Route::prefix('guru')->name('guru.')->group(function () {
    Route::get('/', [TenagaPendidikController::class, 'guru'])->name('index');
    Route::get('/show/{id}', [TenagaPendidikController::class, 'show'])->name('show');
    Route::post('/import', [TenagaPendidikController::class, 'import'])->name('import'); 
    
    // Rute Edit & Update dipindah ke sini agar bebas diakses publik
    Route::get('/{id}/edit', [TenagaPendidikController::class, 'edit'])->name('edit'); 
    Route::put('/{id}', [TenagaPendidikController::class, 'update'])->name('update');
    
    // RUTE EDIT FULL (ADMIN & PEMILIK DATA) - Pengecekan ada di Controller
    Route::get('/{id}/edit-admin', [TenagaPendidikController::class, 'editAdmin'])->name('edit-admin');
});

// TENAGA KEPENDIDIKAN
Route::prefix('tenaga-kependidikan')->name('tenaga-kependidikan.')->group(function () {
    Route::get('/', [TenagaPendidikController::class, 'tendik'])->name('index');
    Route::get('/show/{id}', [TenagaPendidikController::class, 'show'])->name('show');
    Route::post('/import', [TenagaPendidikController::class, 'import'])->name('import'); 
    
    // Rute Edit & Update dipindah ke sini agar bebas diakses publik
    Route::get('/{id}/edit', [TenagaPendidikController::class, 'edit'])->name('edit'); 
    Route::put('/{id}', [TenagaPendidikController::class, 'update'])->name('update');
    
    // RUTE EDIT FULL (ADMIN & PEMILIK DATA) - Pengecekan ada di Controller
    Route::get('/{id}/edit-admin', [TenagaPendidikController::class, 'editAdmin'])->name('edit-admin');
});

// PESERTA DIDIK
Route::prefix('peserta-didik')->name('peserta-didik.')->group(function () {
    Route::get('/', [PesertaDidikController::class, 'index'])->name('index');
    Route::get('/show/{id}', [PesertaDidikController::class, 'show'])->name('show');
    Route::post('/import', [PesertaDidikController::class, 'import'])->name('import'); 
    
    // Rute Edit & Update dipindah ke sini agar bebas diakses publik
    Route::get('/{id}/edit', [PesertaDidikController::class, 'edit'])->name('edit'); 
    Route::put('/{id}', [PesertaDidikController::class, 'update'])->name('update');
});

/*
|--------------------------------------------------------------------------
| 4. ADMIN AREA (PROTECTED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logoutAdmin'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| 5. PEGAWAI AREA (PROTECTED)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:guru,tendik'])->prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', function () { return view('pegawai.dashboard'); })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logoutPegawai'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| 6. SHARED ACTION (TAMBAH & HAPUS TETAP WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin,guru,tendik'])->group(function () {
    
    // -- GURU --
    Route::get('/tambah-guru', [TenagaPendidikController::class, 'create'])->name('guru.create');
    Route::post('/simpan-guru', [TenagaPendidikController::class, 'store'])->name('guru.store');
    Route::delete('/guru/{id}', [TenagaPendidikController::class, 'destroy'])->name('guru.destroy');

    // -- TENAGA KEPENDIDIKAN --
    Route::get('/tambah-tendik', [TenagaPendidikController::class, 'create'])->name('tenaga-kependidikan.create');
    Route::post('/simpan-tendik', [TenagaPendidikController::class, 'store'])->name('tenaga-kependidikan.store');
    Route::delete('/tenaga-kependidikan/{id}', [TenagaPendidikController::class, 'destroy'])->name('tenaga-kependidikan.destroy');

    // -- PESERTA DIDIK --
    Route::get('/tambah-siswa', [PesertaDidikController::class, 'create'])->name('peserta-didik.create');
    Route::post('/simpan-siswa', [PesertaDidikController::class, 'store'])->name('peserta-didik.store');
    Route::delete('/peserta-didik/{id}', [PesertaDidikController::class, 'destroy'])->name('peserta-didik.destroy');
});