<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/artikel/{id}', [HomeController::class, 'detail']);
Route::get('/kategori/{id}', [HomeController::class, 'kategori']);
Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'proses']);
Route::get(
    '/dashboard',
    [LoginController::class, 'dashboard']
);
Route::get(
    '/admin/artikel',
    [HomeController::class, 'adminArtikel']
);
Route::get('/admin/artikel/tambah', [HomeController::class, 'tambahArtikel']);
Route::post('/admin/artikel/simpan', [HomeController::class, 'simpanArtikel']);
Route::get(
    '/admin/artikel/edit/{id}',
    [HomeController::class, 'editArtikel']
);

Route::post(
    '/admin/artikel/update/{id}',
    [HomeController::class, 'updateArtikel']
);
Route::get(
    '/admin/artikel/hapus/{id}',
    [HomeController::class, 'hapusArtikel']
);
Route::get(
    '/logout',
    [LoginController::class, 'logout']
);
Route::get(
    '/admin/kategori',
    [HomeController::class, 'adminKategori']
);
Route::get(
    '/admin/kategori/tambah',
    [HomeController::class, 'tambahKategori']
);
Route::post(
    '/admin/kategori/simpan',
    [HomeController::class, 'simpanKategori']
);
Route::get(
    '/admin/kategori/edit/{id}',
    [HomeController::class, 'editKategori']
);
Route::post(
    '/admin/kategori/update/{id}',
    [HomeController::class, 'updateKategori']
);
Route::get(
    '/admin/kategori/hapus/{id}',
    [HomeController::class, 'hapusKategori']
);
Route::get(
    '/admin/penulis',
    [HomeController::class, 'adminPenulis']
);
Route::get(
    '/admin/penulis/tambah',
    [HomeController::class, 'tambahPenulis']
);
Route::post(
    '/admin/penulis/simpan',
    [HomeController::class, 'simpanPenulis']
);
Route::get(
    '/admin/penulis/edit/{id}',
    [HomeController::class, 'editPenulis']
);
Route::post(
    '/admin/penulis/update/{id}',
    [HomeController::class, 'updatePenulis']
);
Route::get(
    '/admin/penulis/hapus/{id}',
    [HomeController::class, 'hapusPenulis']
);