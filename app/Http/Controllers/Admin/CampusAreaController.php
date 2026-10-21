<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampusArea;
use App\Models\Location;
use Illuminate\Http\Request;

class CampusAreaController extends Controller
{
    /**
     * Membuat area baru pada denah kampus.
     */
    public function store(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => [
                'required',
                'in:parking,garden,field,open_area,other',
            ],
            'position_x' => ['required', 'numeric', 'min:0', 'max:1000'],
            'position_y' => ['required', 'numeric', 'min:0', 'max:600'],
            'width' => ['required', 'numeric', 'min:50', 'max:1000'],
            'height' => ['required', 'numeric', 'min:50', 'max:600'],
            'rotation' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['status'] = $request->boolean('status', true);
        $validated['rotation'] = $validated['rotation'] ?? 0;

        $area = $location->campusAreas()->create($validated);

        return response()->json([
            'message' => 'Area kampus berhasil dibuat.',
            'data' => $area,
        ], 201);
    }

    /**
     * Menyimpan posisi dan ukuran seluruh area pada denah.
     */
    public function savePositions(Request $request, Location $location)
    {
        $validated = $request->validate([
            'areas' => ['required', 'array'],
            'areas.*.id' => ['required', 'integer'],
            'areas.*.position_x' => ['required', 'numeric', 'min:0', 'max:1000'],
            'areas.*.position_y' => ['required', 'numeric', 'min:0', 'max:600'],
            'areas.*.width' => ['required', 'numeric', 'min:50', 'max:1000'],
            'areas.*.height' => ['required', 'numeric', 'min:50', 'max:600'],
            'areas.*.rotation' => ['nullable', 'numeric'],
        ]);

        foreach ($validated['areas'] as $item) {
            CampusArea::where('id', $item['id'])
                ->where('location_id', $location->id)
                ->update([
                    'position_x' => $item['position_x'],
                    'position_y' => $item['position_y'],
                    'width' => $item['width'],
                    'height' => $item['height'],
                    'rotation' => $item['rotation'] ?? 0,
                ]);
        }

        return response()->json([
            'message' => 'Posisi dan ukuran area kampus berhasil disimpan.',
        ]);
    }

    /**
     * Menghapus area kampus.
     */
    public function destroy(Location $location, CampusArea $campusArea)
    {
        if ((int) $campusArea->location_id !== (int) $location->id) {
            abort(404);
        }

        $campusArea->delete();

        return response()->json([
            'message' => 'Area kampus berhasil dihapus.',
        ]);
    }
}
