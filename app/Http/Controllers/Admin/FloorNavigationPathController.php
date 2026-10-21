<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use App\Models\FloorNavigationPath;
use App\Models\FloorNavigationPoint;
use Illuminate\Http\Request;

class FloorNavigationPathController extends Controller
{
    public function store(Request $request, Floor $floor)
    {
        $validated = $request->validate([
            'from_point_id' => ['required', 'integer'],
            'to_point_id' => ['required', 'integer'],
        ]);

        if (
            (int) $validated['from_point_id'] ===
            (int) $validated['to_point_id']
        ) {
            return response()->json([
                'message' => 'Titik awal dan titik tujuan tidak boleh sama.',
            ], 422);
        }

        $fromPoint = FloorNavigationPoint::where('id', $validated['from_point_id'])
            ->where('floor_id', $floor->id)
            ->where('status', true)
            ->first();

        $toPoint = FloorNavigationPoint::where('id', $validated['to_point_id'])
            ->where('floor_id', $floor->id)
            ->where('status', true)
            ->first();

        if (! $fromPoint || ! $toPoint) {
            return response()->json([
                'message' => 'Titik navigasi tidak ditemukan pada lantai ini.',
            ], 404);
        }

        $exists = FloorNavigationPath::where('floor_id', $floor->id)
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
            ->first();

        if ($exists) {
            return response()->json([
                'message' => 'Jalur antara kedua titik tersebut sudah ada.',
            ], 422);
        }
        /*
        |--------------------------------------------------------------------------
        | Hitung jarak berdasarkan ukuran nyata lantai
        |--------------------------------------------------------------------------
        |
        | Denah menggunakan koordinat logis:
        | X = 0 - 1000
        | Y = 0 - 600
        |
        | real_width_m  = ukuran horizontal sebenarnya dalam meter
        | real_height_m = ukuran vertikal sebenarnya dalam meter
        |
        */

        if (
            ! $floor->real_width_m ||
            ! $floor->real_height_m
        ) {
            return response()->json([
                'message' => 'Ukuran referensi lantai belum diatur. Isi lebar dan tinggi lantai terlebih dahulu.',
            ], 422);
        }

        $dx = $toPoint->position_x - $fromPoint->position_x;
        $dy = $toPoint->position_y - $fromPoint->position_y;

        /*
        |--------------------------------------------------------------------------
        | Skala koordinat
        |--------------------------------------------------------------------------
        */

        $scaleX = $floor->real_width_m / 1000;
        $scaleY = $floor->real_height_m / 600;

        /*
        |--------------------------------------------------------------------------
        | Konversi jarak koordinat denah menjadi meter
        |--------------------------------------------------------------------------
        */

        $dxMeters = $dx * $scaleX;
        $dyMeters = $dy * $scaleY;

        /*
        |--------------------------------------------------------------------------
        | Jarak sebenarnya dalam meter
        |--------------------------------------------------------------------------
        */

        $distance = sqrt(
            ($dxMeters * $dxMeters) +
            ($dyMeters * $dyMeters)
        );
        $path = FloorNavigationPath::create([
            'floor_id' => $floor->id,
            'from_point_id' => $fromPoint->id,
            'to_point_id' => $toPoint->id,
            'distance' => $distance,
            'status' => true,
        ]);

        return response()->json([
            'message' => 'Jalur navigasi berhasil dibuat.',
            'data' => $path->load(['fromPoint', 'toPoint']),
        ], 201);
    }

    public function destroy(
        Floor $floor,
        FloorNavigationPath $floorNavigationPath
    ) {
        if (
            (int) $floorNavigationPath->floor_id !==
            (int) $floor->id
        ) {
            abort(404);
        }

        $floorNavigationPath->delete();

        return response()->json([
            'message' => 'Jalur navigasi berhasil dihapus.',
        ]);
    }
}
