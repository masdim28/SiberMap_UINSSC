<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomImageController extends Controller
{
    /**
     * Form tambah foto ruangan
     */
    public function create(Room $room)
    {
        return view(
            'admin.rooms.images.create',
            compact('room')
        );
    }

    /**
     * Simpan foto ruangan
     */
    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'caption' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload File
        |--------------------------------------------------------------------------
        */

        $path = $request->file('image')->store(
            'rooms',
            'public'
        );

        /*
        |--------------------------------------------------------------------------
        | Simpan ke Database
        |--------------------------------------------------------------------------
        */

        RoomImage::create([
            'room_id' => $room->id,
            'image' => $path,
            'caption' => $validated['caption'] ?? null,
            'sort_order' => $room->images()->count(),
        ]);

        return redirect()
            ->route('rooms.show', $room)
            ->with(
                'success',
                'Foto ruangan berhasil ditambahkan.'
            );
    }

    /**
     * Hapus foto
     */
    public function destroy(RoomImage $roomImage)
    {
        $room = $roomImage->room;

        /*
        |--------------------------------------------------------------------------
        | Hapus File dari Storage
        |--------------------------------------------------------------------------
        */

        if (
            $roomImage->image &&
            Storage::disk('public')->exists($roomImage->image)
        ) {
            Storage::disk('public')->delete(
                $roomImage->image
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus Data Database
        |--------------------------------------------------------------------------
        */

        $roomImage->delete();

        return redirect()
            ->route('rooms.show', $room)
            ->with(
                'success',
                'Foto ruangan berhasil dihapus.'
            );
    }
}
