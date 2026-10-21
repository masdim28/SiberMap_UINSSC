<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use App\Models\FloorNavigationPath;
use App\Models\FloorNavigationPoint;
use App\Models\Room;
use Illuminate\Http\Request;

class FloorNavigationPointController extends Controller
{
    /**
     * Membuat titik navigasi baru.
     */
    public function store(Request $request, Floor $floor)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'type' => [
                'required',
                'in:room_door,path,junction,stair,lift,building_entrance',
            ],
            'room_id' => [
                'nullable',
                'integer',
                'exists:rooms,id',
            ],
            'outdoor_point_id' => [
                'nullable',
                'integer',
                'exists:navigation_points,id',
            ],
            'position_x' => [
                'required',
                'numeric',
                'min:0',
                'max:1000',
            ],

            'position_y' => [
                'required',
                'numeric',
                'min:0',
                'max:600',
            ],

            'width' => [
                'nullable',
                'numeric',
                'min:5',
                'max:500',
            ],

            'height' => [
                'nullable',
                'numeric',
                'min:5',
                'max:500',
            ],

            'connector_key' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);

        $validated['status'] = $request->boolean('status', true);
        if ($validated['type'] === 'room_door' && ! empty($validated['room_id'])) {
            $room = Room::where('id', $validated['room_id'])
                ->where('floor_id', $floor->id)
                ->first();

            if (! $room) {
                return response()->json([
                    'message' => 'Ruangan yang dipilih tidak berada pada lantai ini.',
                ], 422);
            }
        }
        $point = $floor->floorNavigationPoints()->create($validated);

        return response()->json([
            'message' => 'Titik navigasi berhasil dibuat.',
            'data' => $point,
        ], 201);
    }

    /**
     * Menyimpan posisi semua titik navigasi.
     */
    public function savePositions(Request $request, Floor $floor)
    {
        $validated = $request->validate([
            'points' => ['required', 'array'],

            'points.*.id' => [
                'nullable',
                'integer',
            ],

            'points.*.temp_id' => [
                'nullable',
                'string',
                'max:100',
            ],

            'points.*.name' => [
                'required',
                'string',
                'max:255',
            ],

            'points.*.type' => [
                'required',
                'in:room_door,path,junction,stair,lift,building_entrance',
            ],

            'points.*.room_id' => [
                'nullable',
                'integer',
                'exists:rooms,id',
            ],

            'points.*.outdoor_point_id' => [
                'nullable',
                'integer',
                'exists:navigation_points,id',
            ],

            'points.*.position_x' => [
                'required',
                'numeric',
                'min:0',
                'max:1000',
            ],

            'points.*.position_y' => [
                'required',
                'numeric',
                'min:0',
                'max:600',
            ],

            'points.*.width' => [
                'nullable',
                'numeric',
                'min:5',
                'max:500',
            ],

            'points.*.height' => [
                'nullable',
                'numeric',
                'min:5',
                'max:500',
            ],

            'points.*.connector_key' => [
                'nullable',
                'string',
                'max:255',
            ],

            'points.*.status' => [
                'nullable',
                'boolean',
            ],
        ]);

        $created = [];

        foreach ($validated['points'] as $item) {

            /*
            |--------------------------------------------------------------------------
            | Validasi room_id
            |--------------------------------------------------------------------------
            */

            if (
                $item['type'] === 'room_door' &&
                ! empty($item['room_id'])
            ) {

                $roomExists = $floor->rooms()
                    ->where('id', $item['room_id'])
                    ->exists();

                if (! $roomExists) {
                    return response()->json([
                        'message' => 'Ruangan yang dipilih tidak berada pada lantai ini.',
                    ], 422);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | TITIK BARU
            |--------------------------------------------------------------------------
            */

            if (empty($item['id'])) {

                $point = $floor->floorNavigationPoints()->create([
                    'room_id' => $item['room_id'] ?? null,
                    'outdoor_point_id' => $item['outdoor_point_id'] ?? null,
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'position_x' => $item['position_x'],
                    'position_y' => $item['position_y'],
                    'width' => $item['width'] ?? null,
                    'height' => $item['height'] ?? null,
                    'connector_key' => $item['connector_key'] ?? null,
                    'status' => $item['status'] ?? true,
                ]);

                $created[] = [
                    'temp_id' => $item['temp_id'] ?? null,
                    'id' => $point->id,
                    'position_x' => (float) $point->position_x,
                    'position_y' => (float) $point->position_y,
                    'width' => $point->width ? (float) $point->width : null,
                    'height' => $point->height ? (float) $point->height : null,
                    'outdoor_point_id' => $point->outdoor_point_id,
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | TITIK LAMA → UPDATE
            |--------------------------------------------------------------------------
            */

            $point = FloorNavigationPoint::where('id', $item['id'])
                ->where('floor_id', $floor->id)
                ->first();

            if (! $point) {
                continue;
            }

            $point->update([
                'position_x' => $item['position_x'],
                'position_y' => $item['position_y'],
                'width' => $item['width'] ?? null,
                'height' => $item['height'] ?? null,
                'room_id' => $item['room_id'] ?? null,
                'outdoor_point_id' => $item['outdoor_point_id'] ?? null,
                'name' => $item['name'],
                'type' => $item['type'],
                'connector_key' => $item['connector_key'] ?? null,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | HITUNG ULANG JARAK SEMUA JALUR PADA LANTAI INI
        |--------------------------------------------------------------------------
        |
        | Setiap kali titik digeser dan disimpan, jarak jalur dihitung ulang
        | berdasarkan koordinat baru dan skala nyata denah (real_width_m & real_height_m).
        |
        */
        $scaleX = ($floor->real_width_m && $floor->real_width_m > 0) ? ($floor->real_width_m / 1000) : 0.05;
        $scaleY = ($floor->real_height_m && $floor->real_height_m > 0) ? ($floor->real_height_m / 600) : 0.05;

        $floorPaths = FloorNavigationPath::where('floor_id', $floor->id)
            ->with(['fromPoint', 'toPoint'])
            ->get();

        $updatedPaths = [];
        foreach ($floorPaths as $path) {
            if ($path->fromPoint && $path->toPoint) {
                $dx = ($path->toPoint->position_x - $path->fromPoint->position_x) * $scaleX;
                $dy = ($path->toPoint->position_y - $path->fromPoint->position_y) * $scaleY;
                $distance = sqrt(($dx * $dx) + ($dy * $dy));

                $path->update([
                    'distance' => round($distance, 2),
                ]);

                $updatedPaths[] = [
                    'id' => $path->id,
                    'distance' => round($distance, 2),
                ];
            }
        }

        return response()->json([
            'message' => 'Semua titik navigasi & jarak jalur berhasil disimpan.',
            'created' => $created,
            'updated_paths' => $updatedPaths,
        ]);
    }

    /**
     * Mengunggah / memperbarui panorama 360 titik denah lantai (persimpangan, dll).
     */
    public function updatePanorama(
        Request $request,
        Floor $floor,
        FloorNavigationPoint $floorNavigationPoint
    ) {
        if ((int) $floorNavigationPoint->floor_id !== (int) $floor->id) {
            abort(404);
        }

        $request->validate([
            'panorama' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        if ($floorNavigationPoint->panorama) {
            $oldPath = storage_path('app/public/'.$floorNavigationPoint->panorama);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $path = $request->file('panorama')->store('floor-navigation-panoramas', 'public');

        $floorNavigationPoint->update([
            'panorama' => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Panorama 360° titik berhasil disimpan.',
            'panorama' => $path,
            'data' => [
                'id' => $floorNavigationPoint->id,
                'panorama' => asset('storage/'.$path),
            ],
        ]);
    }

    /**
     * Menghapus panorama 360 titik denah lantai.
     */
    public function destroyPanorama(
        Floor $floor,
        FloorNavigationPoint $floorNavigationPoint
    ) {
        if ((int) $floorNavigationPoint->floor_id !== (int) $floor->id) {
            abort(404);
        }

        if ($floorNavigationPoint->panorama) {
            $path = storage_path('app/public/'.$floorNavigationPoint->panorama);
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $floorNavigationPoint->update([
            'panorama' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Panorama 360° titik berhasil dihapus.',
        ]);
    }

    /**
     * Menghapus titik navigasi.
     */
    public function destroy(
        Floor $floor,
        FloorNavigationPoint $floorNavigationPoint
    ) {
        if ((int) $floorNavigationPoint->floor_id !== (int) $floor->id) {
            abort(404);
        }

        if ($floorNavigationPoint->panorama) {
            $path = storage_path('app/public/'.$floorNavigationPoint->panorama);
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $floorNavigationPoint->delete();

        return response()->json([
            'message' => 'Titik navigasi berhasil dihapus.',
        ]);
    }
}
