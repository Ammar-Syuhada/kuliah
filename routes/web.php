<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\RuangKuliahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (Auth::user()->role == 'admin') {
        return view('admin_dashboard');
    } else {
        return view('dashboard');    
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Halaman Dashboard Spesifik
Route::view('/dashboard-admin', 'admin_dashboard')->middleware(['auth'])->name('admin.dashboard');
Route::view('/dashboard-user', 'user_dashboard')->middleware(['auth'])->name('user.dashboard');

Route::middleware('auth')->group(function() {
    //Rute yang bisa diakses SEMUA USER 
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/ruang_kuliah', [RuangKuliahController::class, 'index'])->name('ruang_kuliah.index');
   
    Route::middleware('admin')->group(function () { 
    // CRUD Mahasiswa 
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create'); 
    Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store'); 
    Route::get('/mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit'); 
    Route::put('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update'); 
    Route::delete('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy'); 
    Route::get('/mahasiswa/pdf', [MahasiswaController::class, 'cetakPdf'])->name('mahasiswa.cetakPdf'); 

    // CRUD Ruang Kuliah (resource route lebih ringkas) 
    // Route::resource('ruang_kuliah', RuangKuliahController::class)->except(['index']);
    Route::resource('ruang_kuliah', RuangKuliahController::class)->except(['index'])->names('ruang_kuliah');
    // Route::resource('/ruang_kuliah', RuangKuliahController::class);


        //Route baru untuk import excel
        Route::get('/mahasiswa/import', [MahasiswaController::class, 'showImportForm'])->name('mahasiswa.showImportForm');
        Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');


        // Route baru untuk Permintaan cetak PDF
        Route::get('/mahasiswa/pdf', [MahasiswaController::class, 'cetakPdf'])->name('mahasiswa.pdf');
        Route::get('/ruang_kuliah/pdf', [RuangKuliahController::class, 'cetakPdf'])->name('ruang_kuliah.pdf');
        Route::get('/matakuliah/pdf', [MataKuliahController::class,'cetakPdf'])->name('matakuliah.pdf');
        // Cetak PDF Dosen
        Route::get('/dosen/pdf', [DosenController::class, 'cetakPdf'])->name('dosen.pdf');
    }); 

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); 
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mata Kuliah
    Route::get('/matakuliah', [MataKuliahController::class, 'index'])->name('matakuliah.index');
    Route::get('/matakuliah/create', [MataKuliahController::class, 'create'])->name('matakuliah.create');
    Route::post('/matakuliah', [MataKuliahController::class, 'store'])->name('matakuliah.store');

    // route untuk EDIT Mata kuliah
    Route::get('/matakuliah/{matakuliah}/edit', [MataKuliahController::class, 'edit'])->name('matakuliah.edit');
    Route::put('/matakuliah/{matakuliah}', [MataKuliahController::class, 'update'])->name('matakuliah.update');
    Route::delete('/matakuliah/{matakuliah}', [MataKuliahController::class, 'destroy'])->name('matakuliah.destroy');

    // Dosen
    Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
    Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
    Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');

    // route untuk Edit Dosen
    Route::get('/dosen/{dosen}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
    Route::put('/dosen/{dosen}', [DosenController::class, 'update'])->name('dosen.update');
    Route::delete('/dosen/{dosen}', [DosenController::class, 'destroy'])->name('dosen.destroy');

    // Route baru untuk import excel Mata Kuliah
    Route::get('/matakuliah/import', [MataKuliahController::class, 'showImportForm'])->name('matakuliah.showImportForm');
    Route::post('/matakuliah/import', [MataKuliahController::class, 'import'])->name('matakuliah.import');
});
require __DIR__.'/auth.php';
