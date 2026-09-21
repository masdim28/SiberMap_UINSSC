<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomPanorama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomPanoramaController extends Controller
{
    /**
     * Form tambah panorama 360°
     */
    public function create(Room $room)
    {
        return view(
            'admin.rooms.panoramas.create',
            compact('room')
        );
    }

    /**
     * Simpan panorama 360°
     */
    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'panorama' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:20480',
            ],

            'title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Panorama
        |--------------------------------------------------------------------------
        */

        $path = $request->file('panorama')->store(
            'panoramas',
            'public'
        );

        /*
        |--------------------------------------------------------------------------
        | Simpan ke Database
        |--------------------------------------------------------------------------
        */

        RoomPanorama::create([
            'room_id' => $room->id,
            'panorama' => $path,
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => $room->panoramas()->count(),
        ]);

        return redirect()
            ->route('rooms.show', $room)
            ->with(
                'success',
                'Panorama 360° berhasil ditambahkan.'
            );
    }

    /**
     * Hapus panorama
     */
    public function destroy(RoomPanorama $roomPanorama)
    {
        $room = $roomPanorama->room;

        /*
        |--------------------------------------------------------------------------
        | Hapus File dari Storage
        |--------------------------------------------------------------------------
        */

        if (
            $roomPanorama->panorama &&
            Storage::disk('public')->exists(
                $roomPanorama->panorama
            )
        ) {
            Storage::disk('public')->delete(
                $roomPanorama->panorama
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus Data Database
        |--------------------------------------------------------------------------
        */

        $roomPanorama->delete();

        return redirect()
            ->route('rooms.show', $room)
            ->with(
                'success',
                'Panorama 360° berhasil dihapus.'
            );
    }
}