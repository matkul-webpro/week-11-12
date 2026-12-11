<?php

use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

// Route Manajemen Pegawai (Database + Eloquent)
Route::get('/', [PegawaiController::class, 'index']);
Route::get('/tambah', [PegawaiController::class, 'createView']);
Route::post('/tambah', [PegawaiController::class, 'create']);

// Route Form & Tampilan Mahasiswa (MVC + Session)
Route::get('/session', [SessionController::class, 'index']);
Route::post('/session', [SessionController::class, 'store']);
Route::get('/session/tampil', [SessionController::class, 'show']);
