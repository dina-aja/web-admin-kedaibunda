<?php

use Illuminate\Support\Facades\Route;

// 1. Halaman Login
Route::view('/', 'admin.auth.login');

// 2. Dashboard
Route::view('/admin/dashboard', 'admin.dashboard.index');

// 3. Manajemen Menu
Route::view('/admin/menu', 'admin.menu.index');
Route::view('/admin/menu/tambah', 'admin.menu.tambah');
Route::view('/admin/menu/edit', 'admin.menu.edit');

// 4. Manajemen Cabang
Route::view('/admin/cabang', 'admin.cabang.index');
Route::view('/admin/cabang/tambah', 'admin.cabang.tambah');
Route::view('/admin/cabang/edit', 'admin.cabang.edit');

// 5. Manajemen Tentang
Route::view('/admin/tentang', 'admin.tentang.index');

// 6. Manajemen Testimoni
Route::view('/admin/testimoni', 'admin.testimoni.index');
Route::view('/admin/testimoni/detail', 'admin.testimoni.detail');