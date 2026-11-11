<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use Illuminate\Http\Request;

class FloorController extends Controller
{
    public function index()
    {
        $firstBuilding = Building::first();

        if ($firstBuilding) {
            return redirect()->route('buildings.show', $firstBuilding);
        }

        return redirect()->route('locations.index');
    }

    public function create(Request $request)
    {
        $buildings = Building::with('location')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        $selectedBuilding = null;

        if ($request->filled('building_id')) {
            $selectedBuilding = Building::find($request->building_id);
        }

        return view(
            'admin.floors.create',
            compact('buildings', 'selectedBuilding')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'floor_number' => 'required|integer|min:1|max:100',
            'name' => 'required|string|max:255',

            'real_width_m' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:10000',
            ],

            'real_height_m' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:10000',
            ],

            'compass_bearing' => [
                'nullable',
                'numeric',
                'between:0,360',
            ],
        ]);

        $floor = Floor::create($validated);

        return redirect()
            ->route('buildings.show', $floor->building_id)
            ->with('success', 'Lantai berhasil ditambahkan.');
    }

    public function show(Floor $floor)
    {
        $floor->load([
            'building.location',
            'building.navigationPoints' => function ($q) {
                $q->where('type', 'building_entrance');
            },
            'rooms.images',
            'floorNavigationPoints.outdoorPoint',
            'floorNavigationPaths',
        ]);

        $previousFloor = Floor::where('building_id', $floor->building_id)
            ->where('id', '!=', $floor->id)
            ->where(function ($query) use ($floor) {
                $query->where('floor_number', '<', $floor->floor_number)
                    ->orWhere(function ($sub) use ($floor) {
                        $sub->where('floor_number', $floor->floor_number)
                            ->where('id', '<', $floor->id);
                    });
            })
            ->orderByDesc('floor_number')
            ->orderByDesc('id')
            ->first();

        if (! $previousFloor) {
            $previousFloor = Floor::where('building_id', $floor->building_id)
                ->where('id', '<', $floor->id)
                ->orderByDesc('id')
                ->first();
        }

        $otherFloors = Floor::where('building_id', $floor->building_id)
            ->where('id', '!=', $floor->id)
            ->orderBy('floor_number')
            ->orderBy('id')
            ->get(['id', 'building_id', 'floor_number', 'name', 'boundary']);

        return view(
            'admin.floors.show',
            compact('floor', 'previousFloor', 'otherFloors')
        );
    }

    public function edit(Floor $floor)
    {
        $buildings = Building::with('location')
            ->where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.floors.edit',
            compact('floor', 'buildings')
        );
    }

    public function update(Request $request, Floor $floor)
    {
        $validated = $request->validate([
            'building_id' => 'required|exists:buildings,id',
            'floor_number' => 'required|integer|min:1|max:100',
            'name' => 'required|string|max:255',

            'real_width_m' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:10000',
            ],

            'real_height_m' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:10000',
            ],

            'compass_bearing' => [
                'nullable',
                'numeric',
                'between:0,360',
            ],

            'boundary' => 'nullable',

            'panorama' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        if ($request->has('boundary')) {
            $boundary = $request->input('boundary');
            if (is_string($boundary)) {
                $decoded = json_decode($boundary, true);
                $validated['boundary'] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : null;
            } else {
                $validated['boundary'] = $boundary;
            }
        }

        // =========================================
        // Upload panorama baru
        // =========================================
        if ($request->hasFile('panorama')) {

            // Hapus panorama lama
            if ($floor->panorama) {
                $oldPath = storage_path(
                    'app/public/'.$floor->panorama
                );

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Simpan panorama baru
            $validated['panorama'] = $request
                ->file('panorama')
                ->store('floors/panoramas', 'public');
        }

        $floor->update($validated);

        return redirect()
            ->route('buildings.show', $floor->building_id)
            ->with('success', 'Lantai berhasil diperbarui.');
    }

    public function destroy(Floor $floor)
    {
        $buildingId = $floor->building_id;

        // Load semua ruangan beserta media
        $floor->load([
            'rooms.images',
        ]);

        // =========================================
        // Hapus semua media dari setiap ruangan
        // =========================================
        foreach ($floor->rooms as $room) {

            // -------------------------
            // Foto ruangan
            // -------------------------
            foreach ($room->images as $image) {

                if ($image->image) {

                    $imagePath = storage_path(
                        'app/public/'.$image->image
                    );

                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }
        }

        // =========================================
        // Hapus lantai
        // =========================================
        // Database menggunakan cascadeOnDelete(),
        // sehingga semua room, image dan panorama
        // yang terkait akan ikut terhapus dari database.
        $floor->delete();

        return redirect()
            ->route('buildings.show', $buildingId)
            ->with(
                'success',
                'Lantai dan seluruh data ruangan di dalamnya berhasil dihapus.'
            );
    }

    public function deletePanorama(Floor $floor)
    {
        if ($floor->panorama) {

            $panoramaPath = storage_path(
                'app/public/'.$floor->panorama
            );

            if (file_exists($panoramaPath)) {
                unlink($panoramaPath);
            }
        }

        $floor->update([
            'panorama' => null,
        ]);

        return back()->with(
            'success',
            'Panorama 360° lantai berhasil dihapus.'
        );
    }

    public function updateBoundary(Request $request, Floor $floor)
    {
        $request->validate([
            'boundary' => 'nullable',
        ]);

        $boundary = $request->input('boundary');
        if (is_string($boundary)) {
            $decoded = json_decode($boundary, true);
            $boundary = (json_last_error() === JSON_ERROR_NONE) ? $decoded : null;
        }

        $floor->update([
            'boundary' => $boundary,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Batas bentuk denah lantai berhasil diperbarui.',
                'boundary' => $floor->boundary,
            ]);
        }

        return back()->with(
            'success',
            'Batas bentuk denah lantai berhasil diperbarui.'
        );
    }

    /**
     * Memperbarui arah kompas kustom lantai via AJAX.
     * Jika compass_bearing null, lantai akan kembali mengikuti perhitungan otomatis kampus & rotasi gedung.
     */
    public function updateCompass(Request $request, Floor $floor)
    {
        $validated = $request->validate([
            'compass_bearing' => 'nullable|numeric|between:0,360',
        ]);

        $floor->update([
            'compass_bearing' => $validated['compass_bearing'] ?? null,
        ]);

        $floor->load('building.location');

        return response()->json([
            'success' => true,
            'message' => 'Arah kompas lantai berhasil diperbarui.',
            'compass_bearing' => $floor->compass_bearing,
            'effective_compass_bearing' => $floor->effective_compass_bearing,
        ]);
    }
}
