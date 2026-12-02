<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

// Dashboard User
Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard');

// Halaman login dan pendaftaran
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
// Kelola Barang & Ruangan
Route::get('/admin/kelola-barang-ruangan', function () {
    return view('admin.kelola-barang-ruangan');
})->name('admin.kelola-barang-ruangan');

// Halaman Kategori
Route::get('/admin/kategori', function () {
    return view('admin.kategori');
})->name('admin.kategori');
// Halaman Approval
Route::get('/admin/approval', function () {
    return view('admin.approval');
})->name('admin.approval');
// Riwayat Peminjaman dan Booking User
Route::get('/riwayat', function () {
    return view('user.riwayat-booking');
})->name('user.riwayat');