<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\PelajaranController;
use App\Http\Controllers\TugasController;

// Main
Route::get('/index', [MainController::class, 'main']);

// Dosen
Route::post('/dosen', [DosenController::class, 'tambah']);

//MK
Route::post('/matakuliah', [PelajaranController::class, 'tambah']);

//Tugas
Route::post('/matakuliah', [TugasController::class, 'tambah']);
