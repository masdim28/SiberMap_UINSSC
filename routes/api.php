<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CampusApiController;

// Informasi lokasi kampus
Route::get('/kampus', [CampusApiController::class, 'kampus']);

// Data gedung
Route::get('/gedung', [CampusApiController::class, 'gedung']);
Route::get('/gedung/{id}', [CampusApiController::class, 'detailGedung']);

// Data lantai dan ruangan
Route::get('/gedung/{id}/lantai', [CampusApiController::class, 'lantai']);
Route::get('/gedung/{id}/ruangan', [CampusApiController::class, 'ruanganGedung']);

// Semua ruangan
Route::get('/ruangan', [CampusApiController::class, 'semuaRuangan']);
Route::get('/ruangan/{id}', [CampusApiController::class, 'detailRuangan']);
