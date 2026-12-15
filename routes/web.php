<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PeminjamanController;

// =====================================
// ROUTE UTAMA
// =====================================

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, selamat datang di Laravel 13!';
});

Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// Parameter wajib
Route::get('/profil/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});

// Parameter opsional
Route::get('/kategori/{nama?}', function (string $nama = 'semua') {
    return "Menampilkan kategori: {$nama}";
});

// Lebih dari satu parameter
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {
    return "Kelas {$kode}, NIM {$nim}";
});

// Pembatasan parameter
Route::get('/artikel/{id}', function (int $id) {
    return "Artikel nomor {$id}";
})->whereNumber('id');

Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');

// Route langsung ke View dan Named Route
Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/kontak', function () {
    return view('kontak', ['email' => 'info@kampus.ac.id']);
})->name('kontak');

// Route Group dan Prefix
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard Admin')
        ->name('dashboard');

    Route::get('/pengaturan', fn () => 'Pengaturan Admin')
        ->name('pengaturan');
});

// Redirect
Route::redirect('/beranda', '/');


// =====================================
// LATIHAN MAHASISWA A, B, DAN C
// =====================================

// A. Profil mahasiswa
Route::get('/profil-mahasiswa', [
    MahasiswaController::class,
    'profil'
])->name('mahasiswa.profil');

// B. Daftar mahasiswa
Route::get('/mahasiswa', [
    MahasiswaController::class,
    'daftar'
])->name('mahasiswa.daftar');

// C. Detail mahasiswa berdasarkan NIM
Route::get('/mahasiswa/{nim}', [
    MahasiswaController::class,
    'detail'
])->name('mahasiswa.detail');


// =====================================
// ROUTE ELOQUENT JURUSAN
// =====================================

// Daftar jurusan
Route::get('/jurusan', [
    JurusanController::class,
    'index'
])->name('jurusan.index');

// Form tambah jurusan
Route::get('/jurusan/create', [
    JurusanController::class,
    'create'
])->name('jurusan.create');

// Menyimpan jurusan
Route::post('/jurusan', [
    JurusanController::class,
    'store'
])->name('jurusan.store');

// Detail jurusan berdasarkan ID
Route::get('/jurusan/{id}', [
    JurusanController::class,
    'show'
]);


// =====================================
// ROUTE PRODUK
// =====================================

Route::get('/products', [
    ProdukController::class,
    'index'
]);


// =====================================
// PRAKTIKUM JOIN MENGGUNAKAN ELOQUENT
// =====================================

Route::controller(PeminjamanController::class)->group(function () {

    // Inner Join
    Route::get('/inner', 'inner');

    // Left Join
    Route::get('/left', 'left');

    // Relasi Eloquent
    Route::get('/relasi', 'relasi');

    // Has
    Route::get('/aktif', 'aktif');

    // With Count
    Route::get('/jumlah', 'jumlah');

});


// =====================================
// FALLBACK HARUS PALING BAWAH
// =====================================

Route::fallback(function () {
    return response('Halaman tidak ditemukan (kustom).', 404);
});
