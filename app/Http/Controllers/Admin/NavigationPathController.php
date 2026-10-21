<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\NavigationPath;
use App\Models\NavigationPoint;
use Illuminate\Http\Request;

class NavigationPathController extends Controller
{
    /**
     * Menyimpan jalur navigasi antar titik.
     */
    public function store(Request $request, Location $location)
    {
        $validated = $request->validate([
            'from_point_id' => 'required|integer|exists:navigation_points,id',
            'to_point_id' => 'required|integer|exists:navigation_points,id',
            'distance' => 'nullable|numeric|min:0',
            'status' => 'nullable|boolean',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pastikan kedua titik berada di lokasi kampus yang sama.
        |--------------------------------------------------------------------------
        */

        $fromPoint = NavigationPoint::where('id', $validated['from_point_id'])
            ->where('location_id', $location->id)
            ->first();

        $toPoint = NavigationPoint::where('id', $validated['to_point_id'])
            ->where('location_id', $location->id)
            ->first();

        if (! $fromPoint || ! $toPoint) {
            return response()->json([
                'message' => 'Titik navigasi tidak berada pada lokasi kampus ini.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Tidak boleh menghubungkan titik dengan dirinya sendiri.
        |--------------------------------------------------------------------------
        */

        if ($fromPoint->id === $toPoint->id) {
            return response()->json([
                'message' => 'Titik awal dan titik tujuan tidak boleh sama.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Cegah jalur duplikat.
        |--------------------------------------------------------------------------
        | Kita juga mengecek arah sebaliknya:
        | A -> B dianggap sama dengan B -> A.
        |--------------------------------------------------------------------------
        */

        $duplicate = NavigationPath::where('location_id', $location->id)
            ->where(function ($query) use ($fromPoint, $toPoint) {
                $query
                    ->where(function ($q) use ($fromPoint, $toPoint) {
                        $q->where('from_point_id', $fromPoint->id)
                            ->where('to_point_id', $toPoint->id);
                    })
                    ->orWhere(function ($q) use ($fromPoint, $toPoint) {
                        $q->where('from_point_id', $toPoint->id)
                            ->where('to_point_id', $fromPoint->id);
                    });
            })
            ->exists();

        if ($duplicate) {
            return response()->json([
                'message' => 'Jalur antara kedua titik tersebut sudah ada.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Jika distance tidak diberikan, hitung jarak berdasarkan koordinat
        | denah 1000 x 600.
        |--------------------------------------------------------------------------
        */

        $distance = $validated['distance'] ?? sqrt(
            pow($toPoint->position_x - $fromPoint->position_x, 2) +
            pow($toPoint->position_y - $fromPoint->position_y, 2)
        );

        $navigationPath = NavigationPath::create([
            'location_id' => $location->id,
            'from_point_id' => $fromPoint->id,
            'to_point_id' => $toPoint->id,
            'distance' => $distance,
            'status' => $request->boolean('status', true),
        ]);

        $navigationPath->load([
            'fromPoint',
            'toPoint',
        ]);

        return response()->json([
            'message' => 'Jalur navigasi berhasil ditambahkan.',
            'data' => $navigationPath,
        ], 201);
    }

    /**
     * Menghapus jalur navigasi.
     */
    public function destroy(NavigationPath $navigationPath)
    {
        $navigationPath->delete();

        return response()->json([
            'message' => 'Jalur navigasi berhasil dihapus.',
        ]);
    }
}
