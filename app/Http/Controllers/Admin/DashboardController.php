<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Location;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\RoomPanorama;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard admin dengan total statistik dinamis.
     */
    public function index()
    {
        $locationsCount = Location::count();
        $buildingsCount = Building::count();
        $floorsCount    = Floor::count();
        $roomsCount     = Room::count();

        // Hitung total seluruh media (foto & panorama 360°)
        $roomImagesCount     = RoomImage::count();
        $roomPanoramasCount  = RoomPanorama::count();
        $buildingPanoramas   = Building::whereNotNull('panorama')->where('panorama', '!=', '')->count();
        $floorPanoramas      = Floor::whereNotNull('panorama')->where('panorama', '!=', '')->count();
        $mediaCount          = $roomImagesCount + $roomPanoramasCount + $buildingPanoramas + $floorPanoramas;

        $firstLocation   = Location::first();
        $firstBuilding   = Building::first();
        $firstFloor      = Floor::first();
        $firstRoom       = Room::first();

        // Data terbaru untuk tampilan ringkas aktivitas
        $recentLocations = Location::latest()->take(4)->get();
        $recentBuildings = Building::with('location')->latest()->take(4)->get();

        return view('admin.dashboard', compact(
            'locationsCount',
            'buildingsCount',
            'floorsCount',
            'roomsCount',
            'mediaCount',
            'firstLocation',
            'firstBuilding',
            'firstFloor',
            'firstRoom',
            'recentLocations',
            'recentBuildings'
        ));
    }
}
