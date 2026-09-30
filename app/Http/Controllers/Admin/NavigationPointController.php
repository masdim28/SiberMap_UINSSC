<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\NavigationPoint;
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
            'type' => 'required|in:campus_entrance,campus_exit,building_entrance,junction',
            'building_id' => 'nullable|exists:buildings,id',
            'position_x' => 'required|numeric|min:0|max:1000',
            'position_y' => 'required|numeric|min:0|max:600',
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
}