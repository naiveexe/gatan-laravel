<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanBukuController;
use App\Http\Controllers\KeamananController;

// Halaman utama: menu semua pertemuan
Route::get('/', function () {
    return view('beranda');
});

/*
|--------------------------------------------------------------------------
| PERTEMUAN 13 - MVC
|--------------------------------------------------------------------------
*/
// Latihan: Katalog Mata Kuliah
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// Tugas: Direktori & Inventaris Laboratorium
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

/*
|--------------------------------------------------------------------------
| PERTEMUAN 14 - Autentikasi & Otorisasi
|--------------------------------------------------------------------------
*/
// Latihan: Portal Akademik Multi-Role
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// Tugas: Autentikasi & Hak Akses E-Perpustakaan
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])->middleware('auth');
    Route::post('/logout', [PerpusAuthController::class, 'logout'])->middleware('auth');

    Route::get('/kelola-buku', function () {
        return "<h1>Halaman Kelola Buku</h1><p>Halo Pustakawan! Di sini kamu dapat mengelola koleksi buku perpustakaan.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware(['auth', 'role:pustakawan']);

    Route::get('/pinjam-buku', function () {
        return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota! Silakan pilih buku yang ingin kamu pinjam.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
    })->middleware(['auth', 'role:anggota']);

    /*
    | PERTEMUAN 15 - Tugas: Halaman konsumen RESTful API Katalog Buku
    */
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });

    /*
    | PERTEMUAN 16 - Tugas: Peminjaman Buku (Error Handling & Testing)
    */
    Route::prefix('peminjaman')->group(function () {
        Route::get('/', [PeminjamanController::class, 'index']);
        Route::get('/{id}', [PeminjamanController::class, 'detail']);
        Route::post('/{id}/pinjam', [PeminjamanController::class, 'prosesPinjam']);
    });

    /*
    | PERTEMUAN 17 - Tugas: Laporan Stok Buku (Filter, Print, Export PDF & Excel)
    */
    Route::prefix('laporan')->group(function () {
        Route::get('/', [LaporanBukuController::class, 'index']);
        Route::get('/pdf', [LaporanBukuController::class, 'exportPdf']);
        Route::get('/excel', [LaporanBukuController::class, 'exportExcel']);
    });
});

/*
|--------------------------------------------------------------------------
| PERTEMUAN 15 - Latihan: Portal Konsumen RESTful API Mahasiswa
|--------------------------------------------------------------------------
*/
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

/*
|--------------------------------------------------------------------------
| PERTEMUAN 16 - Latihan: Error Handling, Debugging & Testing
|--------------------------------------------------------------------------
*/
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

/*
|--------------------------------------------------------------------------
| PERTEMUAN 17 - Latihan: Laporan Kas Himpunan Mahasiswa
|--------------------------------------------------------------------------
*/
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

/*
|--------------------------------------------------------------------------
| PERTEMUAN 19 - Latihan: Laboratorium Pengujian Keamanan Web (XSS & SQLi)
|--------------------------------------------------------------------------
*/
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});
