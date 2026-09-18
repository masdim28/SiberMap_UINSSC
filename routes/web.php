<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | Lokasi Kampus
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'locations',
            \App\Http\Controllers\Admin\LocationController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Gedung
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'buildings',
            \App\Http\Controllers\Admin\BuildingController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Simpan Posisi Gedung pada Denah
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/locations/{location}/buildings/positions',
            [\App\Http\Controllers\Admin\BuildingController::class, 'savePositions']
        )->name('locations.buildings.positions');

        Route::resource(
            'floors',
            \App\Http\Controllers\Admin\FloorController::class
        );
    });

/*
|--------------------------------------------------------------------------
| Breeze Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';