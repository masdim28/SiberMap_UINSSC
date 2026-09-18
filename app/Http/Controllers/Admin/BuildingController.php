<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Location;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    /**
     * Menampilkan daftar gedung.
     */
    public function index()
    {
        $buildings = Building::with('location')
            ->latest()
            ->get();

        return view('admin.buildings.index', compact('buildings'));
    }

    /**
     * Menampilkan form tambah gedung.
     */
    public function create(Request $request)
    {
        $locations = Location::where('status', true)
            ->orderBy('name')
            ->get();

        $selectedLocation = null;

        if ($request->filled('location_id')) {
            $selectedLocation = Location::find($request->location_id);
        }

        return view(
            'admin.buildings.create',
            compact('locations', 'selectedLocation')
        );
    }

    /**
     * Menyimpan gedung baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',

            'name' => 'required|string|max:255',

            'code' => 'nullable|string|max:100',

            'description' => 'nullable|string',

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'position_x' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'position_y' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'width' => [
                'nullable',
                'numeric',
                'min:50',
            ],

            'height' => [
                'nullable',
                'numeric',
                'min:50',
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'panorama' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:15360',

            'status' => 'nullable|boolean',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Default posisi dan ukuran gedung
        |--------------------------------------------------------------------------
        */

        $validated['position_x'] = $validated['position_x'] ?? 50;

        $validated['position_y'] = $validated['position_y'] ?? 50;

        $validated['width'] = $validated['width'] ?? 150;

        $validated['height'] = $validated['height'] ?? 100;

        $validated['status'] = $request->boolean('status', true);


        /*
        |--------------------------------------------------------------------------
        | Upload foto gedung
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $validated['image'] = $request
                ->file('image')
                ->store('buildings', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | Upload panorama gedung
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('panorama')) {

            $validated['panorama'] = $request
                ->file('panorama')
                ->store('building-panoramas', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan ke database
        |--------------------------------------------------------------------------
        */

        $building = Building::create($validated);


        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman detail lokasi
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('locations.show', $building->location_id)
            ->with(
                'success',
                'Gedung berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan detail gedung.
     */
    public function show(Building $building)
    {
        $building->load([
            'location',
            'floors.rooms',
        ]);

        return view(
            'admin.buildings.show',
            compact('building')
        );
    }

    /**
     * Menampilkan form edit gedung.
     */
    public function edit(Building $building)
    {
        $locations = Location::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.buildings.edit',
            compact('building', 'locations')
        );
    }

    /**
     * Memperbarui gedung.
     */
    public function update(
        Request $request,
        Building $building
    ) {
        $validated = $request->validate([
            'location_id' => 'required|exists:locations,id',

            'name' => 'required|string|max:255',

            'code' => 'nullable|string|max:100',

            'description' => 'nullable|string',

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'position_x' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'position_y' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'width' => [
                'nullable',
                'numeric',
                'min:50',
            ],

            'height' => [
                'nullable',
                'numeric',
                'min:50',
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'panorama' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:15360',

            'status' => 'nullable|boolean',
        ]);

        $validated['position_x'] =
            $validated['position_x']
            ?? $building->position_x;

        $validated['position_y'] =
            $validated['position_y']
            ?? $building->position_y;

        $validated['width'] =
            $validated['width']
            ?? $building->width;

        $validated['height'] =
            $validated['height']
            ?? $building->height;

        $validated['status'] =
            $request->boolean('status', true);


        /*
        |--------------------------------------------------------------------------
        | Upload foto baru
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $validated['image'] = $request
                ->file('image')
                ->store('buildings', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | Upload panorama baru
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('panorama')) {

            $validated['panorama'] = $request
                ->file('panorama')
                ->store('building-panoramas', 'public');
        }


        $building->update($validated);


        return redirect()
            ->route('locations.show', $building->location_id)
            ->with(
                'success',
                'Gedung berhasil diperbarui.'
            );
    }

    /**
     * Menghapus gedung.
     */
    public function destroy(Building $building)
    {
        $locationId = $building->location_id;

        $building->delete();

        return redirect()
            ->route('locations.show', $locationId)
            ->with(
                'success',
                'Gedung berhasil dihapus.'
            );
    }
    /**
 * Menyimpan posisi dan ukuran seluruh gedung pada denah kampus.
 */
public function savePositions(Request $request, Location $location)
{
    $validated = $request->validate([
        'buildings' => 'required|array',

        'buildings.*.id' => [
            'required',
            'integer',
            'exists:buildings,id',
        ],

        'buildings.*.position_x' => [
            'required',
            'numeric',
            'min:0',
        ],

        'buildings.*.position_y' => [
            'required',
            'numeric',
            'min:0',
        ],

        'buildings.*.width' => [
            'required',
            'numeric',
            'min:50',
        ],

        'buildings.*.height' => [
            'required',
            'numeric',
            'min:50',
        ],
    ]);


    foreach ($validated['buildings'] as $data) {

        $building = Building::where('id', $data['id'])
            ->where('location_id', $location->id)
            ->first();

        if (!$building) {
            continue;
        }

        $building->update([
            'position_x' => $data['position_x'],
            'position_y' => $data['position_y'],
            'width' => $data['width'],
            'height' => $data['height'],
        ]);
    }


    return response()->json([
        'success' => true,
        'message' => 'Posisi denah berhasil disimpan.',
    ]);
}
}