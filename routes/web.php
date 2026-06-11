<?php

use App\Http\Controllers\DaftarController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\PelajaranController;

Route::get('/', function () {
    return view('welcome');
});

// Main
Route::get('/index', [MainController::class, 'main'])->name('index');

//daftar
Route::get('/daftarform', [DaftarController::class, 'form']);
Route::post('/daftar', [DaftarController::class, 'daftar']);

//login
Route::get('/loginform', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);

// Dosen
Route::post('/tambahdosen', [DosenController::class, 'tambah']);
Route::get('/dosen', [DosenController::class, 'form']);
Route::get('/dosen/{id}/edit', [DosenController::class, 'edit']);
Route::patch('/dosen/{id}/update', [DosenController::class, 'update']);
Route::get('/dosen/{id}/delete', [DosenController::class, 'delete']);

//MK
Route::post('/tambahmatakuliah', [PelajaranController::class, 'tambah']);
Route::get('/matakuliah', [PelajaranController::class, 'form']);    
Route::get('/matakuliah/{id}/edit', [PelajaranController::class, 'edit']);
Route::patch('/matakuliah/{id}/update', [PelajaranController::class, 'update']);
Route::get('/matakuliah/{id}/delete', [PelajaranController::class, 'delete']);

//Tambah tugas/task
Route::get('/tugas', [TugasController::class, 'form']);
Route::post('/tambahtugas', [TugasController::class, 'tambah']);
Route::delete('/hapus/{id}', [TugasController::class, 'hapus'])->name('hapustugas');
Route::patch('/selesai/{id}', [TugasController::class, 'selesai'])->name('tugasselesai');
Route::get('/tugasdone', [TugasController::class, 'done']);


