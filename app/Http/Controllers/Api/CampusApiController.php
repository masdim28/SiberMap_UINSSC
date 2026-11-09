<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class CampusApiController extends Controller
{
    // Informasi kampus
    public function kampus(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Location::where('status', true)
                ->select('id', 'name')
                ->get(),
        ]);
    }

    // Semua gedung
    public function gedung(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Building::where('status', true)
                ->select('id', 'location_id', 'name')
                ->with('location:id,name')
                ->get(),
        ]);
    }
    // Detail gedung
    public function detailGedung($id): JsonResponse
    {
        $building = Building::where('status', true)
            ->select('id', 'location_id', 'name')
            ->with('location:id,name')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $building,
        ]);
    }
    // Daftar lantai dalam gedung
    public function lantai($id): JsonResponse
    {
        $building = Building::where('status', true)->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => Floor::where('building_id', $building->id)
                ->select('id', 'building_id', 'name')
                ->with('building:id,name')
                ->orderBy('id')
                ->get(),
        ]);
    }
    // Semua ruangan dalam gedung
    public function ruanganGedung($id): JsonResponse
    {
        $building = Building::where('status', true)->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => Room::whereHas('floor', function ($query) use ($building) {
                $query->where('building_id', $building->id);
            })
                ->where('status', true)
                ->with([
                    'floor:id,building_id,name',
                    'floor.building:id,location_id,name',
                    'floor.building.location:id,name',
                ])
                ->select('id', 'floor_id', 'room_number', 'name')
                ->orderBy('floor_id')
                ->orderBy('room_number')
                ->get(),
        ]);
    }
    // Semua ruangan
    public function semuaRuangan(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => Room::where('status', true)
                ->with([
                    'floor:id,building_id,name',
                    'floor.building:id,location_id,name',
                    'floor.building.location:id,name',
                ])
                ->select('id', 'floor_id', 'room_number', 'name')
                ->orderBy('floor_id')
                ->orderBy('room_number')
                ->get(),
        ]);
    }
    // Detail ruangan
    public function detailRuangan($id): JsonResponse
    {
        $room = Room::where('status', true)
            ->with([
                'floor:id,building_id,name',
                'floor.building:id,location_id,name',
                'floor.building.location:id,name',
            ])
            ->select('id', 'floor_id', 'room_number', 'name')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $room,
        ]);
    }
}