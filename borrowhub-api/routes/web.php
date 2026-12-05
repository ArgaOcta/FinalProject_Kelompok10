
<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

// Kelola Barang dan Ruangan Admin
Route::get('/admin/kelola-barang-ruangan', function () {
    return view('admin.kelola-barang-ruangan');
})->name('admin.kelola-barang-ruangan');

// Kategori Admin
Route::get('/admin/kategori', function () {
    return view('admin.kategori');
})->name('admin.kategori');

// Approval Admin
Route::get('/admin/approval', function () {
    return view('admin.approval');
})->name('admin.approval');

// Dashboard User
Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard');

// Riwayat User
Route::get('/user/riwayat', function () {
    return view('user.riwayat');
})->name('user.riwayat');

// Profil User
Route::get('/user/profil', function () {
    return view('user.profil');
})->name('user.profil');
