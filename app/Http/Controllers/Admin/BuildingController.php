<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuildingController extends Controller
{
    /**
     * Menampilkan daftar gedung.
     */
    public function index(Request $request)
    {
        $search = $request->input('search', '');

        // Ambil semua lokasi beserta gedung-gedungnya (dengan filter pencarian)
        $locations = Location::with(['buildings' => function ($query) use ($search) {
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }
            $query->orderBy('name');
        }])
        ->orderBy('name')
        ->get();

        $totalBuildings = Building::count();

        return view('admin.buildings.index', compact('locations', 'search', 'totalBuildings'));
    }


    /**
     * Form tambah gedung.
     */
    public function create(Request $request)
    {
        $locations = Location::where('status', true)
            ->orderBy('name')
            ->get();

        $selectedLocation = null;

        if ($request->filled('location_id')) {

            $selectedLocation = Location::find(
                $request->location_id
            );

        }

        return view(
            'admin.buildings.create',
            compact(
                'locations',
                'selectedLocation'
            )
        );
    }


    /**
     * Simpan gedung baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'location_id' => [
                'required',
                'exists:locations,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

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

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'panorama' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Default posisi dan ukuran
        |--------------------------------------------------------------------------
        */

        $validated['position_x'] =
            $validated['position_x'] ?? 50;

        $validated['position_y'] =
            $validated['position_y'] ?? 50;

        $validated['width'] =
            $validated['width'] ?? 150;

        $validated['height'] =
            $validated['height'] ?? 100;

        $validated['status'] =
            $request->boolean('status', true);


        /*
        |--------------------------------------------------------------------------
        | Upload foto gedung
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            $validated['image'] =
                $request
                    ->file('image')
                    ->store('buildings', 'public');

        }


        /*
        |--------------------------------------------------------------------------
        | Upload panorama gedung
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('panorama')) {

            $validated['panorama'] =
                $request
                    ->file('panorama')
                    ->store('building-panoramas', 'public');

        }


        $building = Building::create(
            $validated
        );


        return redirect()
            ->route(
                'locations.show',
                $building->location_id
            )
            ->with(
                'success',
                'Gedung berhasil ditambahkan.'
            );
    }


    /**
     * Detail gedung.
     */
    public function show(Building $building)
    {
        $building->load([
            'location',
            'floors.rooms.images',
            'floors.rooms.panoramas',
        ]);

        return view(
            'admin.buildings.show',
            compact('building')
        );
    }


    /**
     * Form edit gedung.
     */
    public function edit(Building $building)
    {
        $locations = Location::where('status', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.buildings.edit',
            compact(
                'building',
                'locations'
            )
        );
    }


    /**
     * Update gedung.
     */
    public function update(
        Request $request,
        Building $building
    ) {

        $validated = $request->validate([

            'location_id' => [
                'required',
                'exists:locations,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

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

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'panorama' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],

        ]);


        $validated['status'] =
            $request->boolean('status', true);


        /*
        |--------------------------------------------------------------------------
        | Ganti foto gedung
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            if (
                $building->image &&
                Storage::disk('public')
                    ->exists($building->image)
            ) {

                Storage::disk('public')
                    ->delete($building->image);

            }


            $validated['image'] =
                $request
                    ->file('image')
                    ->store('buildings', 'public');
        }


        /*
        |--------------------------------------------------------------------------
        | Ganti panorama gedung
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('panorama')) {

            if (
                $building->panorama &&
                Storage::disk('public')
                    ->exists($building->panorama)
            ) {

                Storage::disk('public')
                    ->delete($building->panorama);

            }


            $validated['panorama'] =
                $request
                    ->file('panorama')
                    ->store(
                        'building-panoramas',
                        'public'
                    );
        }


        $building->update(
            $validated
        );


        return redirect()
            ->route(
                'buildings.show',
                $building
            )
            ->with(
                'success',
                'Data gedung berhasil diperbarui.'
            );
    }


    /**
     * Hapus gedung.
     */
    public function destroy(Building $building)
    {
        $locationId = $building->location_id;

        // Load semua data yang akan ikut terhapus
        $building->load([
            'floors.rooms.images',
            'floors.rooms.panoramas',
        ]);

        // =========================================
        // 1. Hapus foto gedung
        // =========================================
        if ($building->image) {
            $imagePath = storage_path('app/public/' . $building->image);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // =========================================
        // 2. Hapus panorama gedung
        // =========================================
        if ($building->panorama) {
            $panoramaPath = storage_path('app/public/' . $building->panorama);

            if (file_exists($panoramaPath)) {
                unlink($panoramaPath);
            }
        }

        // =========================================
        // 3. Hapus semua media ruangan
        // =========================================
        foreach ($building->floors as $floor) {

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
        }

        // =========================================
        // 4. Hapus data gedung
        // =========================================
        $building->delete();

        return redirect()
            ->route('locations.show', $locationId)
            ->with('success', 'Gedung dan seluruh data di dalamnya berhasil dihapus.');
    }

    /**
     * Menyimpan posisi gedung pada denah kampus.
     */
    public function savePositions(
        Request $request,
        Location $location
    ) {

        $validated = $request->validate([

            'buildings' => [
                'required',
                'array',
            ],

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


        foreach (
            $validated['buildings']
            as $data
        ) {

            $building = Building::where(
                'id',
                $data['id']
            )
            ->where(
                'location_id',
                $location->id
            )
            ->first();


            if (!$building) {
                continue;
            }


            $building->update([

                'position_x' =>
                    $data['position_x'],

                'position_y' =>
                    $data['position_y'],

                'width' =>
                    $data['width'],

                'height' =>
                    $data['height'],

            ]);

        }


        return response()->json([

            'success' => true,

            'message' =>
                'Posisi denah gedung berhasil disimpan.',

        ]);
    }

    /**
     * Hapus panorama gedung.
     */
    public function deletePanorama(Building $building)
    {
        if ($building->panorama) {

            $panoramaPath = storage_path(
                'app/public/' . $building->panorama
            );

            if (file_exists($panoramaPath)) {
                unlink($panoramaPath);
            }
        }

        $building->update([
            'panorama' => null,
        ]);

        return back()->with(
            'success',
            'Panorama 360° gedung berhasil dihapus.'
        );
    }
}