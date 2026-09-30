<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'rooms.images',
            'rooms.panoramas',
        ]);

        return view(
            'admin.floors.show',
            compact('floor')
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
            'panorama' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        // =========================================
        // Upload panorama baru
        // =========================================
        if ($request->hasFile('panorama')) {

            // Hapus panorama lama
            if ($floor->panorama) {
                $oldPath = storage_path(
                    'app/public/' . $floor->panorama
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
            'rooms.panoramas',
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
                        'app/public/' . $image->image
                    );

                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }

            // -------------------------
            // Panorama ruangan
            // -------------------------
            foreach ($room->panoramas as $panorama) {

                if ($panorama->panorama) {

                    $panoramaPath = storage_path(
                        'app/public/' . $panorama->panorama
                    );

                    if (file_exists($panoramaPath)) {
                        unlink($panoramaPath);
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
                'app/public/' . $floor->panorama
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
}