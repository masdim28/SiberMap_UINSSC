<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer(['admin.*', 'admin.partials.sidebar'], function ($view) {
            try {
                $firstLoc = \App\Models\Location::first();
                $firstBld = \App\Models\Building::first();
                $firstFlr = \App\Models\Floor::first();
                $firstRm  = \App\Models\Room::first();

                $buildingsCount = \App\Models\Building::count();
                $floorsCount    = \App\Models\Floor::count();
                $roomsCount     = \App\Models\Room::count();
                $mediaCount     = \App\Models\RoomImage::count()
                                + \App\Models\RoomPanorama::count()
                                + \App\Models\Building::whereNotNull('panorama')->where('panorama', '!=', '')->count()
                                + \App\Models\Floor::whereNotNull('panorama')->where('panorama', '!=', '')->count();

                $view->with([
                    'navFirstLocation'  => $firstLoc,
                    'navFirstBuilding'  => $firstBld,
                    'navFirstFloor'     => $firstFlr,
                    'navFirstRoom'      => $firstRm,
                    'navBuildingsCount' => $buildingsCount,
                    'navFloorsCount'    => $floorsCount,
                    'navRoomsCount'     => $roomsCount,
                    'navMediaCount'     => $mediaCount,
                ]);
            } catch (\Throwable $e) {
                $view->with([
                    'navFirstLocation'  => null,
                    'navFirstBuilding'  => null,
                    'navFirstFloor'     => null,
                    'navFirstRoom'      => null,
                    'navBuildingsCount' => 0,
                    'navFloorsCount'    => 0,
                    'navRoomsCount'     => 0,
                    'navMediaCount'     => 0,
                ]);
            }
        });
    }
}
