<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\NavigationPoint;
use App\Models\NavigationPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NavigationPointController extends Controller
{
    /**
     * Menyimpan titik navigasi baru.
     */
    public function store(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'type' => [
                'required',
                'in:campus_entrance,campus_exit,building_entrance,junction',
            ],

            'building_id' => 'nullable|exists:buildings,id',

            'position_x' => 'required|numeric|min:0|max:1000',

            'position_y' => 'required|numeric|min:0|max:600',

            'latitude' => 'nullable|numeric|between:-90,90',

            'longitude' => 'nullable|numeric|between:-180,180',

            'status' => 'nullable|boolean',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Validasi building
        |--------------------------------------------------------------------------
        | Jika titik merupakan pintu masuk gedung, building wajib diisi
        | dan gedung tersebut harus berada di lokasi kampus yang sama.
        |--------------------------------------------------------------------------
        */

        if ($validated['type'] === 'building_entrance') {
            if (empty($validated['building_id'])) {
                return response()->json([
                    'message' => 'Pintu masuk gedung harus memilih gedung.'
                ], 422);
            }

            $buildingExists = $location->buildings()
                ->where('id', $validated['building_id'])
                ->exists();

            if (!$buildingExists) {
                return response()->json([
                    'message' => 'Gedung tidak berada pada lokasi kampus ini.'
                ], 422);
            }
        } else {
            $validated['building_id'] = null;
        }

        $validated['location_id'] = $location->id;
        $validated['status'] = $request->boolean('status', true);

        $navigationPoint = NavigationPoint::create($validated);

        $navigationPoint->load('building');

        return response()->json([
            'message' => 'Titik navigasi berhasil ditambahkan.',
            'data' => $navigationPoint,
        ], 201);
    }

    /**
     * Menyimpan perubahan posisi titik navigasi.
     */
    public function savePositions(Request $request, Location $location)
    {
        $validated = $request->validate([
            'points' => 'required|array',
            'points.*.id' => 'required|integer',
            'points.*.position_x' => 'required|numeric|min:0|max:1000',
            'points.*.position_y' => 'required|numeric|min:0|max:600',
        ]);

        foreach ($validated['points'] as $pointData) {
            NavigationPoint::where('id', $pointData['id'])
                ->where('location_id', $location->id)
                ->update([
                    'position_x' => $pointData['position_x'],
                    'position_y' => $pointData['position_y'],
                ]);
        }

        return response()->json([
            'message' => 'Posisi titik navigasi berhasil disimpan.',
        ]);
    }

    /**
     * Mengubah/memperbarui koordinat GPS titik navigasi.
     */
    public function updateCoordinates(
        Request $request,
        Location $location,
        NavigationPoint $navigationPoint
    ) {
        // Pastikan titik memang milik lokasi kampus yang sedang dibuka
        if ($navigationPoint->location_id !== $location->id) {
            abort(404);
        }

        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $navigationPoint->update([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ]);

        return response()->json([
            'message' => 'Koordinat titik navigasi berhasil disimpan.',
            'data' => [
                'id' => $navigationPoint->id,
                'latitude' => (float) $navigationPoint->latitude,
                'longitude' => (float) $navigationPoint->longitude,
            ],
        ]);
    }

    /**
     * Mengunggah / memperbarui panorama titik navigasi.
     */
    public function updatePanorama(
        Request $request,
        NavigationPoint $navigationPoint
    ) {
        $validated = $request->validate([
            'panorama' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        if ($navigationPoint->panorama) {
            $oldPath = storage_path(
                'app/public/' . $navigationPoint->panorama
            );

            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $path = $request
            ->file('panorama')
            ->store('navigation-panoramas', 'public');

        $navigationPoint->update([
            'panorama' => $path,
        ]);

        return response()->json([
            'message' => 'Panorama titik navigasi berhasil disimpan.',
            'data' => [
                'id' => $navigationPoint->id,
                'panorama' => asset('storage/' . $path),
            ],
        ]);
    }

    /**
     * Menghapus panorama titik navigasi.
     */
    public function destroyPanorama(
        NavigationPoint $navigationPoint
    ) {
        if ($navigationPoint->panorama) {
            $path = storage_path(
                'app/public/' . $navigationPoint->panorama
            );

            if (file_exists($path)) {
                unlink($path);
            }
        }

        $navigationPoint->update([
            'panorama' => null,
        ]);

        return response()->json([
            'message' => 'Panorama titik navigasi berhasil dihapus.',
        ]);
    }

    /**
     * Menghapus titik navigasi beserta file panorama jika ada.
     */
    public function destroy(NavigationPoint $navigationPoint)
    {
        // Hapus file panorama jika ada sebelum menghapus record dari database
        if ($navigationPoint->panorama) {
            $path = storage_path(
                'app/public/' . $navigationPoint->panorama
            );

            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Hapus titik navigasi.
        // Jalur yang terhubung akan ikut terhapus karena
        // foreign key navigation_paths menggunakan cascade delete.
        $navigationPoint->delete();

        return response()->json([
            'message' => 'Titik navigasi berhasil dihapus.',
        ]);
    }

    /**
     * Membuat jalur navigasi baru antar dua titik dan menghitung jarak riilnya (Haversine).
     */
    public function createPath(
        Request $request,
        Location $location
    ) {
        $validated = $request->validate([
            'from_point_id' => 'required|integer|exists:navigation_points,id',
            'to_point_id' => 'required|integer|exists:navigation_points,id',
        ]);

        if (
            (int) $validated['from_point_id']
            ===
            (int) $validated['to_point_id']
        ) {
            return response()->json([
                'message' => 'Titik awal dan tujuan tidak boleh sama.',
            ], 422);
        }

        $fromPoint = NavigationPoint::where(
            'id',
            $validated['from_point_id']
        )
            ->where(
                'location_id',
                $location->id
            )
            ->first();

        $toPoint = NavigationPoint::where(
            'id',
            $validated['to_point_id']
        )
            ->where(
                'location_id',
                $location->id
            )
            ->first();

        if (!$fromPoint || !$toPoint) {
            return response()->json([
                'message' =>
                    'Titik navigasi tidak ditemukan pada lokasi kampus ini.',
            ], 404);
        }

        // ---------------------------------------------
        // Pastikan koordinat tersedia
        // ---------------------------------------------
        if (
            $fromPoint->latitude === null
            ||
            $fromPoint->longitude === null
        ) {
            return response()->json([
                'message' =>
                    'Titik awal belum memiliki koordinat GPS.',
            ], 422);
        }

        if (
            $toPoint->latitude === null
            ||
            $toPoint->longitude === null
        ) {
            return response()->json([
                'message' =>
                    'Titik tujuan belum memiliki koordinat GPS.',
            ], 422);
        }

        // ---------------------------------------------
        // Hitung jarak nyata
        // ---------------------------------------------
        $distance = $this->calculateDistance(
            (float) $fromPoint->latitude,
            (float) $fromPoint->longitude,
            (float) $toPoint->latitude,
            (float) $toPoint->longitude
        );

        // ---------------------------------------------
        // Cek apakah jalur sudah ada
        // ---------------------------------------------
        $existingPath = NavigationPath::where(
            'location_id',
            $location->id
        )
            ->where(function ($query) use (
                $fromPoint,
                $toPoint
            ) {
                $query
                    ->where(function ($q) use (
                        $fromPoint,
                        $toPoint
                    ) {
                        $q
                            ->where(
                                'from_point_id',
                                $fromPoint->id
                            )
                            ->where(
                                'to_point_id',
                                $toPoint->id
                            );
                    })
                    ->orWhere(function ($q) use (
                        $fromPoint,
                        $toPoint
                    ) {
                        $q
                            ->where(
                                'from_point_id',
                                $toPoint->id
                            )
                            ->where(
                                'to_point_id',
                                $fromPoint->id
                            );
                    });
            })
            ->first();

        if ($existingPath) {
            return response()->json([
                'message' =>
                    'Jalur antara kedua titik tersebut sudah ada.',
                'data' => [
                    'id' => $existingPath->id,
                    'distance' => round(
                        (float) $existingPath->distance,
                        2
                    ),
                ],
            ], 422);
        }

        // ---------------------------------------------
        // Simpan jalur
        // ---------------------------------------------
        $path = NavigationPath::create([
            'location_id' => $location->id,
            'from_point_id' => $fromPoint->id,
            'to_point_id' => $toPoint->id,
            'distance' => $distance,
            'status' => true,
        ]);

        return response()->json([
            'message' =>
                'Jalur berhasil dibuat dan jaraknya berhasil dihitung.',
            'data' => [
                'id' => $path->id,
                'from_point_id' => $path->from_point_id,
                'to_point_id' => $path->to_point_id,
                'distance' => round(
                    (float) $path->distance,
                    2
                ),
            ],
        ]);
    }

    /**
     * Memhitung jarak antara dua koordinat GPS menggunakan Formula Haversine (dalam meter).
     */
    private function calculateDistance(
        float $latitude1,
        float $longitude1,
        float $latitude2,
        float $longitude2
    ): float {
        $earthRadius = 6371000; // meter

        $lat1 = deg2rad($latitude1);
        $lat2 = deg2rad($latitude2);

        $deltaLat = deg2rad(
            $latitude2 - $latitude1
        );

        $deltaLng = deg2rad(
            $longitude2 - $longitude1
        );

        $a =
            sin($deltaLat / 2) ** 2
            +
            cos($lat1)
            *
            cos($lat2)
            *
            sin($deltaLng / 2) ** 2;

        $c =
            2 * atan2(
                sqrt($a),
                sqrt(1 - $a)
            );

        return $earthRadius * $c;
    }
}