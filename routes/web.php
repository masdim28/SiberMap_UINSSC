<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiberMapController;
use App\Http\Controllers\Admin\FloorNavigationPointController;
/*
|--------------------------------------------------------------------------
| Public Routes (SiberMap - Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [SiberMapController::class, 'index'])
    ->name('sibermap.index');

Route::get('/sibermap/search', [SiberMapController::class, 'search'])
    ->name('sibermap.search');

Route::get('/sibermap/navigate', [SiberMapController::class, 'navigate'])
    ->name('sibermap.navigate');

Route::get('/sibermap/preview', [SiberMapController::class, 'preview'])
    ->name('sibermap.preview');

Route::get('/sibermap/internal-path', [SiberMapController::class, 'internalPath'])
    ->name('sibermap.internal-path');
Route::get('/sibermap/indoor-path', [SiberMapController::class, 'indoorPath'])
    ->name('sibermap.indoor-path');
Route::get('/sibermap/multi-floor-path', [SiberMapController::class, 'multiFloorIndoorPath'])
    ->name('sibermap.multi-floor-path');
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('SiberMapadmin')
    ->group(function () {

        Route::get(
            '/dashboardsibermap',
            [\App\Http\Controllers\Admin\DashboardController::class, 'index']
        )->name('admin.dashboard');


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
        | Campus Areas (Area Kampus)
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/locations/{location}/campus-areas',
            [\App\Http\Controllers\Admin\CampusAreaController::class, 'store']
        )->name('locations.campus-areas.store');

        Route::post(
            '/locations/{location}/campus-areas/positions',
            [\App\Http\Controllers\Admin\CampusAreaController::class, 'savePositions']
        )->name('locations.campus-areas.positions');

        Route::delete(
            '/locations/{location}/campus-areas/{campusArea}',
            [\App\Http\Controllers\Admin\CampusAreaController::class, 'destroy']
        )->name('locations.campus-areas.destroy');


        /*
        |--------------------------------------------------------------------------
        | Gedung
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'buildings',
            \App\Http\Controllers\Admin\BuildingController::class
        );

        Route::post(
            '/locations/{location}/buildings/positions',
            [\App\Http\Controllers\Admin\BuildingController::class, 'savePositions']
        )->name('locations.buildings.positions');

        Route::delete(
            '/buildings/{building}/panorama',
            [\App\Http\Controllers\Admin\BuildingController::class, 'deletePanorama']
        )->name('buildings.panorama.destroy');


        /*
        |--------------------------------------------------------------------------
        | Navigation Points & Panoramas
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/locations/{location}/navigation-points',
            [\App\Http\Controllers\Admin\NavigationPointController::class, 'store']
        )->name('locations.navigation-points.store');

        Route::post(
            '/locations/{location}/navigation-points/positions',
            [\App\Http\Controllers\Admin\NavigationPointController::class, 'savePositions']
        )->name('locations.navigation-points.positions');

        Route::post(
            '/locations/{location}/navigation-points/{navigationPoint}/coordinates',
            [\App\Http\Controllers\Admin\NavigationPointController::class, 'updateCoordinates']
        )->name('locations.navigation-points.coordinates.update');

        Route::post(
            '/navigation-points/{navigationPoint}/panorama',
            [\App\Http\Controllers\Admin\NavigationPointController::class, 'updatePanorama']
        )->name('navigation-points.panorama.update');
        
        Route::post(
            '/locations/{location}/navigation-points/path',
            [
                \App\Http\Controllers\Admin\NavigationPointController::class,
                'createPath'
            ]
        )->name('locations.navigation-points.path.store');

        Route::delete(
            '/navigation-points/{navigationPoint}/panorama',
            [\App\Http\Controllers\Admin\NavigationPointController::class, 'destroyPanorama']
        )->name('navigation-points.panorama.destroy');

        Route::delete(
            '/navigation-points/{navigationPoint}',
            [\App\Http\Controllers\Admin\NavigationPointController::class, 'destroy']
        )->name('navigation-points.destroy');


        /*
        |--------------------------------------------------------------------------
        | Navigation Paths
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/locations/{location}/navigation-paths',
            [\App\Http\Controllers\Admin\NavigationPathController::class, 'store']
        )->name('locations.navigation-paths.store');

        Route::delete(
            '/navigation-paths/{navigationPath}',
            [\App\Http\Controllers\Admin\NavigationPathController::class, 'destroy']
        )->name('navigation-paths.destroy');


        /*
        |--------------------------------------------------------------------------
        | Lantai
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'floors',
            \App\Http\Controllers\Admin\FloorController::class
        );

        Route::delete(
            '/floors/{floor}/panorama',
            [\App\Http\Controllers\Admin\FloorController::class, 'deletePanorama']
        )->name('floors.panorama.destroy');

        Route::put(
            '/floors/{floor}/boundary',
            [\App\Http\Controllers\Admin\FloorController::class, 'updateBoundary']
        )->name('floors.boundary.update');
Route::post(
    '/floors/{floor}/navigation-points',
    [FloorNavigationPointController::class, 'store']
)->name('floors.navigation-points.store');

Route::post(
    '/floors/{floor}/navigation-points/positions',
    [FloorNavigationPointController::class, 'savePositions']
)->name('floors.navigation-points.positions');

Route::delete(
    '/floors/{floor}/navigation-points/{floorNavigationPoint}',
    [FloorNavigationPointController::class, 'destroy']
)->name('floors.navigation-points.destroy');

Route::match(
    ['POST', 'PUT'],
    '/floors/{floor}/navigation-points/{floorNavigationPoint}/panorama',
    [FloorNavigationPointController::class, 'updatePanorama']
)->name('floors.navigation-points.panorama.update');

Route::delete(
    '/floors/{floor}/navigation-points/{floorNavigationPoint}/panorama',
    [FloorNavigationPointController::class, 'destroyPanorama']
)->name('floors.navigation-points.panorama.destroy');
Route::post(
    '/floors/{floor}/navigation-paths',
    [\App\Http\Controllers\Admin\FloorNavigationPathController::class, 'store']
)->name('floors.navigation-paths.store');

Route::delete(
    '/floors/{floor}/navigation-paths/{floorNavigationPath}',
    [\App\Http\Controllers\Admin\FloorNavigationPathController::class, 'destroy']
)->name('floors.navigation-paths.destroy');        
        /*
        |--------------------------------------------------------------------------
        | Ruangan, Gambar & Panorama Ruangan
        |--------------------------------------------------------------------------
        */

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

        Route::post(
            '/floors/{floor}/rooms/positions',
            [\App\Http\Controllers\Admin\RoomController::class, 'savePositions']
        )->name('floors.rooms.positions');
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