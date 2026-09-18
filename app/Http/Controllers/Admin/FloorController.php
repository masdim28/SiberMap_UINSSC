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
        $floors = Floor::with('building.location')
            ->latest()
            ->get();

        return view('admin.floors.index', compact('floors'));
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
        ]);

        $floor->update($validated);

        return redirect()
            ->route('buildings.show', $floor->building_id)
            ->with('success', 'Lantai berhasil diperbarui.');
    }

    public function destroy(Floor $floor)
    {
        $buildingId = $floor->building_id;

        $floor->delete();

        return redirect()
            ->route('buildings.show', $buildingId)
            ->with('success', 'Lantai berhasil dihapus.');
    }
}