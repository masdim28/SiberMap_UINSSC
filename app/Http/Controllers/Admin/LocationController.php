<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Menampilkan semua lokasi kampus.
     */
    public function index()
    {
        $locations = Location::latest()->get();

        return view('admin.locations.index', compact('locations'));
    }

    /**
     * Menampilkan form tambah lokasi kampus.
     */
    public function create()
    {
        return view('admin.locations.create');
    }

    /**
     * Menyimpan lokasi kampus baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:1|max:10000',
            'compass_bearing' => 'nullable|numeric|between:0,360',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->boolean('status', true);
        $validated['compass_bearing'] = $request->input('compass_bearing', 0) ?? 0;

        Location::create($validated);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi kampus berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail lokasi kampus.
     */
    public function show(Location $location)
    {
        $location->load([
            'buildings.floors.rooms',
            'navigationPoints.building',
            'navigationPaths.fromPoint',
            'navigationPaths.toPoint',
        ]);

        return view('admin.locations.show', compact('location'));
    }

    /**
     * Menampilkan form edit lokasi kampus.
     */
    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    /**
     * Memperbarui lokasi kampus.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:1|max:10000',
            'compass_bearing' => 'nullable|numeric|between:0,360',
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->boolean('status', true);
        $validated['compass_bearing'] = $request->input('compass_bearing', 0) ?? 0;

        $location->update($validated);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi kampus berhasil diperbarui.');
    }

    /**
     * Memperbarui arah kompas (derajat utara) via AJAX.
     */
    public function updateCompass(Request $request, Location $location)
    {
        $validated = $request->validate([
            'compass_bearing' => 'required|numeric|between:0,360',
        ]);

        $location->update([
            'compass_bearing' => $validated['compass_bearing'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Arah kompas kampus berhasil diperbarui.',
            'compass_bearing' => (float) $location->compass_bearing,
        ]);
    }

    /**
     * Menghapus lokasi kampus.
     */
    public function destroy(Location $location)
    {
        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi kampus berhasil dihapus.');
    }
}
