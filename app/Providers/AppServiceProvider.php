<?php

namespace App\Providers;

use App\Models\Building;
use App\Models\Floor;
use App\Models\Location;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Support\Facades\View;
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
        View::composer(['admin.*', 'admin.partials.sidebar'], function ($view) {
            try {
                $firstLoc = Location::first();
                $firstBld = Building::first();
                $firstFlr = Floor::first();
                $firstRm = Room::first();

                $buildingsCount = Building::count();
                $floorsCount = Floor::count();
                $roomsCount = Room::count();
                $mediaCount = RoomImage::count()
                                + Building::whereNotNull('panorama')->where('panorama', '!=', '')->count()
                                + Floor::whereNotNull('panorama')->where('panorama', '!=', '')->count();

                $view->with([
                    'navFirstLocation' => $firstLoc,
                    'navFirstBuilding' => $firstBld,
                    'navFirstFloor' => $firstFlr,
                    'navFirstRoom' => $firstRm,
                    'navBuildingsCount' => $buildingsCount,
                    'navFloorsCount' => $floorsCount,
                    'navRoomsCount' => $roomsCount,
                    'navMediaCount' => $mediaCount,
                ]);
            } catch (\Throwable $e) {
                $view->with([
                    'navFirstLocation' => null,
                    'navFirstBuilding' => null,
                    'navFirstFloor' => null,
                    'navFirstRoom' => null,
                    'navBuildingsCount' => 0,
                    'navFloorsCount' => 0,
                    'navRoomsCount' => 0,
                    'navMediaCount' => 0,
                ]);
            }
        });
    }
}
