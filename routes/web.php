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

        Route::resource(
    'rooms',
    \App\Http\Controllers\Admin\RoomController::class
);

Route::get(
    '/rooms/{room}/images/create',
    [\App\Http\Controllers\Admin\RoomImageController::class, 'create']
)->name('rooms.images.create');

Route::post(
    '/rooms/{room}/images',
    [\App\Http\Controllers\Admin\RoomImageController::class, 'store']
)->name('rooms.images.store');

Route::delete(
    '/room-images/{roomImage}',
    [\App\Http\Controllers\Admin\RoomImageController::class, 'destroy']
)->name('rooms.images.destroy');

Route::get(
    '/rooms/{room}/panoramas/create',
    [\App\Http\Controllers\Admin\RoomPanoramaController::class, 'create']
)->name('rooms.panoramas.create');

Route::post(
    '/rooms/{room}/panoramas',
    [\App\Http\Controllers\Admin\RoomPanoramaController::class, 'store']
)->name('rooms.panoramas.store');

Route::delete(
    '/room-panoramas/{roomPanorama}',
    [\App\Http\Controllers\Admin\RoomPanoramaController::class, 'destroy']
)->name('rooms.panoramas.destroy');
Route::post(
    '/floors/{floor}/rooms/positions',
    [\App\Http\Controllers\Admin\RoomController::class, 'savePositions']
)->name('floors.rooms.positions');
    });
Route::delete(
    '/floors/{floor}/panorama',
    [\App\Http\Controllers\Admin\FloorController::class, 'deletePanorama']
)->name('floors.panorama.destroy');

Route::delete(
    '/buildings/{building}/panorama',
    [\App\Http\Controllers\Admin\BuildingController::class, 'deletePanorama']
)->name('buildings.panorama.destroy');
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