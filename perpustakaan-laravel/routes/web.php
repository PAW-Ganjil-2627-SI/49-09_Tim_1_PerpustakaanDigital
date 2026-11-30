<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BookController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Register dan Login hanya untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

// Semua halaman berikut wajib login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Penerbit
    Route::get('/penerbit', [PenerbitController::class, 'index'])
        ->middleware('role:admin,mahasiswa')
        ->name('penerbit.index');

    Route::resource('penerbit', PenerbitController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');

    // Supplier
    Route::get('/supplier', [SupplierController::class, 'index'])
        ->middleware('role:admin,mahasiswa')
        ->name('supplier.index');

    Route::resource('supplier', SupplierController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');

    // Placeholder modul anggota dan buku
    Route::view('/anggota', 'placeholder', [
        'judul' => 'Data Anggota',
        'deskripsi' => 'Modul Data Anggota dikerjakan oleh Individu B.',
    ])->name('anggota.placeholder');
    // Buku
    Route::get('/books', [BookController::class, 'index'])
        ->middleware('role:admin,mahasiswa')
        ->name('books.index');

    Route::resource('books', BookController::class)
        ->except(['index', 'show'])
        ->middleware('role:admin');
});