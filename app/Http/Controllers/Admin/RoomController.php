<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Floor;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Menampilkan semua ruangan.
     */
    public function index()
    {
        $rooms = Room::with([
            'floor.building.location'
        ])
        ->latest()
        ->get();

        return view(
            'admin.rooms.index',
            compact('rooms')
        );
    }


    /**
     * Form tambah ruangan.
     */
    public function create(Request $request)
    {
        $floors = Floor::with([
            'building.location'
        ])
        ->orderBy('building_id')
        ->orderBy('floor_number')
        ->get();

        $selectedFloor = null;

        if ($request->filled('floor_id')) {
            $selectedFloor = Floor::with([
                'building.location'
            ])->find($request->floor_id);
        }

        return view(
            'admin.rooms.create',
            compact(
                'floors',
                'selectedFloor'
            )
        );
    }


    /**
     * Menyimpan ruangan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'floor_id' => [
                'required',
                'exists:floors,id',
            ],

            'room_number' => [
                'required',
                'string',
                'max:100',
            ],

            'name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'capacity' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000',
            ],

            'facilities' => [
                'nullable',
                'string',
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

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Nilai default denah
        |--------------------------------------------------------------------------
        */

        $validated['position_x'] =
            $validated['position_x'] ?? 50;

        $validated['position_y'] =
            $validated['position_y'] ?? 50;

        $validated['width'] =
            $validated['width'] ?? 120;

        $validated['height'] =
            $validated['height'] ?? 80;

        $validated['status'] =
            $request->boolean('status', true);


        /*
        |--------------------------------------------------------------------------
        | Simpan ruangan
        |--------------------------------------------------------------------------
        */

        $room = Room::create($validated);


        /*
        |--------------------------------------------------------------------------
        | Kembali ke halaman denah lantai
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'floors.show',
                $room->floor_id
            )
            ->with(
                'success',
                'Ruangan berhasil ditambahkan.'
            );
    }


    /**
     * Detail ruangan.
     */
    public function show(Room $room)
    {
        $room->load([
            'floor.building.location',
            'images',
            'panoramas',
        ]);

        return view(
            'admin.rooms.show',
            compact('room')
        );
    }


    /**
     * Form edit ruangan.
     */
    public function edit(Room $room)
    {
        $floors = Floor::with([
            'building.location'
        ])
        ->orderBy('building_id')
        ->orderBy('floor_number')
        ->get();

        return view(
            'admin.rooms.edit',
            compact(
                'room',
                'floors'
            )
        );
    }


    /**
     * Update ruangan.
     */
    public function update(
        Request $request,
        Room $room
    ) {
        $validated = $request->validate([
            'floor_id' => [
                'required',
                'exists:floors,id',
            ],

            'room_number' => [
                'required',
                'string',
                'max:100',
            ],

            'name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'capacity' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000',
            ],

            'facilities' => [
                'nullable',
                'string',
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

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Pertahankan posisi lama jika tidak dikirim
        |--------------------------------------------------------------------------
        */

        $validated['position_x'] =
            $validated['position_x']
            ?? $room->position_x;

        $validated['position_y'] =
            $validated['position_y']
            ?? $room->position_y;

        $validated['width'] =
            $validated['width']
            ?? $room->width;

        $validated['height'] =
            $validated['height']
            ?? $room->height;

        $validated['status'] =
            $request->boolean('status', true);


        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $room->update($validated);


        return redirect()
            ->route(
                'floors.show',
                $room->floor_id
            )
            ->with(
                'success',
                'Ruangan berhasil diperbarui.'
            );
    }


    /**
     * Hapus ruangan.
     */
    public function destroy(Room $room)
    {
        $floorId = $room->floor_id;

        $room->delete();

        return redirect()
            ->route(
                'floors.show',
                $floorId
            )
            ->with(
                'success',
                'Ruangan berhasil dihapus.'
            );
    }


    /**
     * Menyimpan posisi dan ukuran seluruh ruangan
     * pada denah lantai.
     */
    public function savePositions(
        Request $request,
        Floor $floor
    ) {
        $validated = $request->validate([
            'rooms' => [
                'required',
                'array',
            ],

            'rooms.*.id' => [
                'required',
                'integer',
                'exists:rooms,id',
            ],

            'rooms.*.position_x' => [
                'required',
                'numeric',
                'min:0',
            ],

            'rooms.*.position_y' => [
                'required',
                'numeric',
                'min:0',
            ],

            'rooms.*.width' => [
                'required',
                'numeric',
                'min:50',
            ],

            'rooms.*.height' => [
                'required',
                'numeric',
                'min:50',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Pastikan room memang milik floor yang sedang dibuka
        |--------------------------------------------------------------------------
        */

        foreach ($validated['rooms'] as $data) {

            $room = Room::where('id', $data['id'])
                ->where('floor_id', $floor->id)
                ->first();

            if (!$room) {
                continue;
            }


            $room->update([
                'position_x' => $data['position_x'],
                'position_y' => $data['position_y'],
                'width' => $data['width'],
                'height' => $data['height'],
            ]);
        }


        return response()->json([
            'success' => true,
            'message' => 'Posisi denah ruangan berhasil disimpan.',
        ]);
    }
}