<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Building;
use App\Models\Room;
use App\Models\NavigationPoint;
use App\Models\NavigationPath;
use Illuminate\Http\Request;

class SiberMapController extends Controller
{
    /**
     * Halaman utama SiberMap
     */
    public function index()
    {
        $locations = Location::where('status', true)
            ->with([
                'buildings' => function ($buildingQuery) {
                    $buildingQuery
                        ->where('status', true)
                        ->with([
                            'floors' => function ($floorQuery) {
                                $floorQuery->with([
                                    'rooms' => function ($roomQuery) {
                                        $roomQuery
                                            ->where('status', true)
                                            ->with([
                                                'roomImages',
                                                'roomPanoramas',
                                            ]);
                                    }
                                ]);
                            }
                        ]);
                },
                'campusAreas',
                'navigationPoints',
                'navigationPaths.fromPoint',
                'navigationPaths.toPoint',
            ])
            ->latest()
            ->get();

        return view(
            'sibermap.index',
            compact('locations')
        );
    }

    /**
     * Pencarian gedung dan ruangan
     */
    public function search(Request $request)
    {
        $keyword = trim($request->input('q', ''));

        if ($keyword === '') {
            return response()->json([
                'data' => []
            ]);
        }

        $buildings = Building::query()
            ->where('status', true)
            ->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('code', 'like', "%{$keyword}%");
            })
            ->with(['location'])
            ->limit(10)
            ->get();

        $rooms = Room::query()
            ->where('status', true)
            ->where(function ($query) use ($keyword) {
                $query->where('room_number', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            })
            ->with(['floor.building.location'])
            ->limit(10)
            ->get();

        $results = [];

        foreach ($buildings as $building) {
            $results[] = [
                'type' => 'building',
                'id' => $building->id,
                'name' => $building->name,
                'code' => $building->code,
                'location_id' => $building->location_id,
                'location_name' => $building->location?->name,
                'building_id' => $building->id,
                'building_name' => $building->name,
                'floor_id' => null,
                'floor_name' => null,
                'room_id' => null,
                'room_name' => null,
            ];
        }

        foreach ($rooms as $room) {
            $building = $room->floor?->building;
            $location = $building?->location;

            $results[] = [
                'type' => 'room',
                'id' => $room->id,
                'name' => $room->name ?: $room->room_number,
                'code' => $room->room_number,
                'location_id' => $location?->id,
                'location_name' => $location?->name,
                'building_id' => $building?->id,
                'building_name' => $building?->name,
                'floor_id' => $room->floor?->id,
                'floor_name' => $room->floor?->name,
                'room_id' => $room->id,
                'room_name' => $room->name ?: $room->room_number,
            ];
        }

        return response()->json([
            'data' => $results
        ]);
    }

    /**
     * Preview informasi gedung atau ruangan
     */
    public function preview(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');

        if (!in_array($type, ['building', 'room'])) {
            return response()->json([
                'message' => 'Target preview tidak valid.'
            ], 422);
        }

        if (!$id) {
            return response()->json([
                'message' => 'Target preview tidak ditemukan.'
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | PREVIEW GEDUNG
        |--------------------------------------------------------------------------
        */
        if ($type === 'building') {
            $building = Building::with([
                'location',
                'floors.rooms'
            ])
                ->where('status', true)
                ->find($id);

            if (!$building) {
                return response()->json([
                    'message' => 'Gedung tidak ditemukan.'
                ], 404);
            }

            return response()->json([
                'type' => 'building',

                'location' => [
                    'id' => $building->location?->id,
                    'name' => $building->location?->name,
                ],

                'building' => [
                    'id' => $building->id,
                    'name' => $building->name,
                    'code' => $building->code,
                    'position_x' => (float) $building->position_x,
                    'position_y' => (float) $building->position_y,
                    'width' => (float) $building->width,
                    'height' => (float) $building->height,
                    'image' => $building->image
                        ? asset('storage/' . $building->image)
                        : null,
                ],

                'floors' => $building->floors->map(function ($floor) {
                    return [
                        'id' => $floor->id,
                        'name' => $floor->name,
                        'floor_number' => $floor->floor_number,
                        'rooms' => $floor->rooms->map(function ($room) {
                            return [
                                'id' => $room->id,
                                'room_number' => $room->room_number,
                                'name' => $room->name,
                                'position_x' => (float) $room->position_x,
                                'position_y' => (float) $room->position_y,
                                'width' => (float) $room->width,
                                'height' => (float) $room->height,
                            ];
                        })->values(),
                    ];
                })->values(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PREVIEW RUANGAN (PERBAIKAN: SERTAKAN GAMBAR & PANORAMA)
        |--------------------------------------------------------------------------
        */
        $room = Room::with([
            'floor.building.location',
            'floor.rooms',
            'roomImages',
            'roomPanoramas',
            'panoramas', // Dukung jika nama relasi di model bernama panoramas
            'images'     // Dukung jika nama relasi di model bernama images
        ])
            ->where('status', true)
            ->find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Ruangan tidak ditemukan.'
            ], 404);
        }

        $floor = $room->floor;
        $building = $floor?->building;
        $location = $building?->location;

        if (!$floor || !$building || !$location) {
            return response()->json([
                'message' => 'Data lokasi ruangan belum lengkap.'
            ], 422);
        }

        // Ambil daftar gambar ruangan
        $roomImagesList = $room->roomImages->count() ? $room->roomImages : ($room->images ?? collect([]));
        
        // Ambil daftar panorama ruangan
        $roomPanoramasList = $room->roomPanoramas->count() ? $room->roomPanoramas : ($room->panoramas ?? collect([]));

        return response()->json([
            'type' => 'room',

            'location' => [
                'id' => $location->id,
                'name' => $location->name,
            ],

            'building' => [
                'id' => $building->id,
                'name' => $building->name,
                'code' => $building->code,
            ],

            'floor' => [
                'id' => $floor->id,
                'name' => $floor->name,
                'floor_number' => $floor->floor_number,
            ],

            'room' => [
                'id' => $room->id,
                'name' => $room->name ?: $room->room_number,
                'room_number' => $room->room_number,
                'description' => $room->description,
                'capacity' => $room->capacity,
                'facilities' => $room->facilities,
                'position_x' => (float) $room->position_x,
                'position_y' => (float) $room->position_y,
                'width' => (float) $room->width,
                'height' => (float) $room->height,
                
                // --- FIELD TAMBAHAN UNTUK PANORAMA & GALERI ---
                'room_images' => $roomImagesList->map(function ($img) {
                    return [
                        'id' => $img->id,
                        'image' => $img->image ?? $img->path ?? null,
                        'caption' => $img->caption ?? null,
                    ];
                })->values(),

                'room_panoramas' => $roomPanoramasList->map(function ($pano) {
                    return [
                        'id' => $pano->id,
                        'panorama' => $pano->panorama ?? $pano->path ?? null,
                        'title' => $pano->title ?? null,
                    ];
                })->values(),

                // Ambil 1 panorama utama agar dibaca oleh frontend
                'panorama' => $roomPanoramasList->first()?->panorama 
                    ?? $roomPanoramasList->first()?->path 
                    ?? $room->panorama 
                    ?? null,
            ],

            'rooms' => $floor->rooms->map(function ($item) {
                return [
                    'id' => $item->id,
                    'room_number' => $item->room_number,
                    'name' => $item->name,
                    'position_x' => (float) $item->position_x,
                    'position_y' => (float) $item->position_y,
                    'width' => (float) $item->width,
                    'height' => (float) $item->height,
                ];
            })->values(),
        ]);
    }

    /**
     * Menyiapkan data navigasi ke target
     */
    public function navigate(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');

        if (!in_array($type, ['building', 'room'])) {
            return response()->json([
                'message' => 'Target navigasi tidak valid.'
            ], 422);
        }

        if (!$id) {
            return response()->json([
                'message' => 'Target navigasi tidak ditemukan.'
            ], 422);
        }

        if ($type === 'building') {
            $building = Building::with('location')
                ->where('status', true)
                ->find($id);

            if (!$building) {
                return response()->json([
                    'message' => 'Gedung tidak ditemukan.'
                ], 404);
            }

            $location = $building->location;

            return response()->json([
                'type' => 'building',
                'target' => [
                    'id' => $building->id,
                    'name' => $building->name,
                ],
                'location' => [
                    'id' => $location->id,
                    'name' => $location->name,
                    'latitude' => (float) $location->latitude,
                    'longitude' => (float) $location->longitude,
                    'radius' => (float) $location->radius,
                ],
                'building' => [
                    'id' => $building->id,
                    'name' => $building->name,
                    'position_x' => (float) $building->position_x,
                    'position_y' => (float) $building->position_y,
                ],
            ]);
        }

        $room = Room::with([
            'floor.building.location'
        ])
            ->where('status', true)
            ->find($id);

        if (!$room) {
            return response()->json([
                'message' => 'Ruangan tidak ditemukan.'
            ], 404);
        }

        $floor = $room->floor;
        $building = $floor?->building;
        $location = $building?->location;

        if (!$floor || !$building || !$location) {
            return response()->json([
                'message' => 'Data lokasi ruangan belum lengkap.'
            ], 422);
        }

        return response()->json([
            'type' => 'room',

            'target' => [
                'id' => $room->id,
                'name' => $room->name ?: $room->room_number,
                'room_number' => $room->room_number,
            ],

            'location' => [
                'id' => $location->id,
                'name' => $location->name,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'radius' => (float) $location->radius,
            ],

            'building' => [
                'id' => $building->id,
                'name' => $building->name,
                'position_x' => (float) $building->position_x,
                'position_y' => (float) $building->position_y,
            ],

            'floor' => [
                'id' => $floor->id,
                'name' => $floor->name,
                'floor_number' => $floor->floor_number,
            ],

            'room' => [
                'id' => $room->id,
                'name' => $room->name,
                'room_number' => $room->room_number,
                'position_x' => (float) $room->position_x,
                'position_y' => (float) $room->position_y,
            ],
        ]);
    }

    /**
     * Menghitung jalur navigasi internal menggunakan Dijkstra.
     *
     * Posisi awal dapat berupa:
     * - building
     * - campus_area
     * - navigation_point
     */
    public function internalPath(Request $request)
    {
        $validated = $request->validate([
            'location_id' => [
                'required',
                'integer',
                'exists:locations,id',
            ],

            'start_type' => [
                'required',
                'in:building,area,navigation_point',
            ],

            'start_building_id' => [
                'nullable',
                'integer',
                'exists:buildings,id',
            ],

            'start_campus_area_id' => [
                'nullable',
                'integer',
                'exists:campus_areas,id',
            ],

            'start_navigation_point_id' => [
                'nullable',
                'integer',
                'exists:navigation_points,id',
            ],

            'target_building_id' => [
                'required',
                'integer',
                'exists:buildings,id',
            ],
        ]);


        $locationId =
            (int) $validated['location_id'];

        $startType =
            $validated['start_type'];

        $startBuildingId =
            !empty($validated['start_building_id'])
                ? (int) $validated['start_building_id']
                : null;

        $startCampusAreaId =
            !empty($validated['start_campus_area_id'])
                ? (int) $validated['start_campus_area_id']
                : null;

        $startNavigationPointId =
            !empty($validated['start_navigation_point_id'])
                ? (int) $validated['start_navigation_point_id']
                : null;

        $targetBuildingId =
            (int) $validated['target_building_id'];


        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA START BERDASARKAN LOKASI
        |--------------------------------------------------------------------------
        */

        if ($startBuildingId) {

            $buildingExists =
                \App\Models\Building::query()
                    ->where('id', $startBuildingId)
                    ->where('location_id', $locationId)
                    ->exists();

            if (!$buildingExists) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Gedung awal tidak berada pada lokasi kampus yang dipilih.',
                ], 422);
            }
        }


        if ($startCampusAreaId) {

            $areaExists =
                \App\Models\CampusArea::query()
                    ->where('id', $startCampusAreaId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->exists();

            if (!$areaExists) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Area kampus awal tidak valid.',
                ], 422);
            }
        }


        if ($startNavigationPointId) {

            $pointExists =
                NavigationPoint::query()
                    ->where('id', $startNavigationPointId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->exists();

            if (!$pointExists) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Titik navigasi awal tidak valid.',
                ], 422);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDASI GEDUNG TUJUAN
        |--------------------------------------------------------------------------
        */

        $targetBuilding =
            \App\Models\Building::query()
                ->where('id', $targetBuildingId)
                ->where('location_id', $locationId)
                ->where('status', true)
                ->first();

        if (!$targetBuilding) {

            return response()->json([
                'success' => false,
                'message' =>
                    'Gedung tujuan tidak berada pada lokasi kampus yang dipilih.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA TITIK NAVIGASI
        |--------------------------------------------------------------------------
        */

        $points =
            NavigationPoint::query()
                ->where('location_id', $locationId)
                ->where('status', true)
                ->get();


        if ($points->isEmpty()) {

            return response()->json([
                'success' => false,
                'message' =>
                    'Belum ada titik navigasi pada kampus ini.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA JALUR
        |--------------------------------------------------------------------------
        */

        $paths =
            NavigationPath::query()
                ->where('location_id', $locationId)
                ->where('status', true)
                ->get();


        if ($paths->isEmpty()) {

            return response()->json([
                'success' => false,
                'message' =>
                    'Belum ada jalur navigasi pada kampus ini.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | TENTUKAN TITIK AWAL
        |--------------------------------------------------------------------------
        */

        $startPoints = collect();


        /*
        |--------------------------------------------------------------------------
        | 1. START DARI GEDUNG
        |--------------------------------------------------------------------------
        */

        if ($startType === 'building') {

            if (!$startBuildingId) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Gedung awal belum dipilih.',
                ], 422);
            }


            $startPoints =
                $points
                    ->where(
                        'building_id',
                        $startBuildingId
                    )
                    ->where(
                        'type',
                        'building_entrance'
                    )
                    ->values();


            if ($startPoints->isEmpty()) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Gedung awal belum memiliki titik Pintu Masuk Gedung.',
                ], 422);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | 2. START DARI TITIK NAVIGASI
        |--------------------------------------------------------------------------
        */

        elseif ($startType === 'navigation_point') {

            if (!$startNavigationPointId) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Titik navigasi awal belum dipilih.',
                ], 422);
            }


            $selectedPoint =
                $points->firstWhere(
                    'id',
                    $startNavigationPointId
                );


            if (!$selectedPoint) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Titik navigasi awal tidak ditemukan.',
                ], 422);
            }


            $startPoints =
                collect([
                    $selectedPoint
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. START DARI AREA KAMPUS
        |--------------------------------------------------------------------------
        |
        | Area seperti parkiran/taman tidak memiliki node graph sendiri.
        | Karena itu kita mencari navigation point terdekat berdasarkan
        | koordinat canvas denah.
        |
        */

        elseif ($startType === 'area') {

            if (!$startCampusAreaId) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Area kampus awal belum dipilih.',
                ], 422);
            }


            $campusArea =
                \App\Models\CampusArea::query()
                    ->where('id', $startCampusAreaId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->first();


            if (!$campusArea) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Area kampus tidak ditemukan.',
                ], 422);
            }


            $areaX =
                (float) $campusArea->position_x +
                ((float) $campusArea->width / 2);


            $areaY =
                (float) $campusArea->position_y +
                ((float) $campusArea->height / 2);


            /*
            |--------------------------------------------------------------------------
            | Cari titik navigasi terdekat
            |--------------------------------------------------------------------------
            */

            $nearestPoint = null;

            $nearestDistance = INF;


            foreach ($points as $point) {

                $pointX =
                    (float) $point->position_x;

                $pointY =
                    (float) $point->position_y;


                $dx =
                    $pointX -
                    $areaX;

                $dy =
                    $pointY -
                    $areaY;


                $distance =
                    sqrt(
                        ($dx * $dx) +
                        ($dy * $dy)
                    );


                if ($distance < $nearestDistance) {

                    $nearestDistance =
                        $distance;

                    $nearestPoint =
                        $point;
                }
            }


            if (!$nearestPoint) {

                return response()->json([
                    'success' => false,
                    'message' =>
                        'Tidak ditemukan titik navigasi terdekat dari area tersebut.',
                ], 422);
            }


            $startPoints =
                collect([
                    $nearestPoint
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | GEDUNG TUJUAN
        |--------------------------------------------------------------------------
        */

        $targetPoints =
            $points
                ->where(
                    'building_id',
                    $targetBuildingId
                )
                ->where(
                    'type',
                    'building_entrance'
                )
                ->values();


        if ($targetPoints->isEmpty()) {

            return response()->json([
                'success' => false,
                'message' =>
                    'Gedung tujuan belum memiliki titik Pintu Masuk Gedung.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | CEK APAKAH START DAN TARGET BERADA DI GEDUNG YANG SAMA
        |--------------------------------------------------------------------------
        */

        $startBuildingFromPoint =
            $startPoints
                ->first()
                ?->building_id;


        if (
            $startBuildingFromPoint &&
            (int) $startBuildingFromPoint ===
            $targetBuildingId
        ) {

            return response()->json([
                'success' => true,
                'same_building' => true,
                'message' =>
                    'Posisi awal dan tujuan berada di gedung yang sama.',
                'path' => [],
                'total_distance' => 0,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | BANGUN GRAPH
        |--------------------------------------------------------------------------
        */

        $graph = [];


        foreach ($points as $point) {

            $graph[$point->id] = [];
        }


        foreach ($paths as $path) {

            /*
            |--------------------------------------------------------------------------
            | HANYA GUNAKAN DISTANCE YANG TERSIMPAN
            |--------------------------------------------------------------------------
            |
            | Distance navigation path dibuat dari koordinat GPS
            | pada saat admin membuat jalur.
            |
            */

            if ($path->distance === null) {

                continue;
            }


            $distance =
                (float) $path->distance;


            /*
            | A → B
            */

            $graph[$path->from_point_id][] = [
                'point_id' =>
                    $path->to_point_id,

                'distance' =>
                    $distance,
            ];


            /*
            | B → A
            */

            $graph[$path->to_point_id][] = [
                'point_id' =>
                    $path->from_point_id,

                'distance' =>
                    $distance,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | DIJKSTRA
        |--------------------------------------------------------------------------
        */

        $bestResult = null;


        foreach ($startPoints as $startPoint) {

            foreach ($targetPoints as $targetPoint) {

                $result =
                    $this->runDijkstra(
                        $graph,
                        (int) $startPoint->id,
                        (int) $targetPoint->id
                    );


                if (!$result) {
                    continue;
                }


                if (
                    $bestResult === null ||
                    $result['distance'] <
                    $bestResult['distance']
                ) {

                    $bestResult =
                        $result;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TIDAK ADA JALUR
        |--------------------------------------------------------------------------
        */

        if (!$bestResult) {

            return response()->json([
                'success' => false,
                'message' =>
                    'Tidak ditemukan jalur navigasi dari posisi awal menuju gedung tujuan.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | DETAIL TITIK HASIL DIJKSTRA
        |--------------------------------------------------------------------------
        */

        $pathPoints =
            collect($bestResult['path'])
                ->map(function ($pointId) use ($points) {

                    $point =
                        $points->firstWhere(
                            'id',
                            $pointId
                        );


                    if (!$point) {
                        return null;
                    }


                    return [
                        'id' =>
                            $point->id,

                        'name' =>
                            $point->name,

                        'type' =>
                            $point->type,

                        'building_id' =>
                            $point->building_id,

                        'position_x' =>
                            (float) $point->position_x,

                        'position_y' =>
                            (float) $point->position_y,

                        'panorama' =>
                            $point->panorama
                                ? asset(
                                    'storage/' .
                                    $point->panorama
                                )
                                : null,
                    ];
                })
                ->filter()
                ->values();


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,

            'same_building' => false,

            'message' =>
                'Jalur navigasi berhasil ditemukan.',

            'start_type' =>
                $startType,

            'start_point' =>
                $startPoints->first()
                    ? [
                        'id' =>
                            $startPoints->first()->id,

                        'name' =>
                            $startPoints->first()->name,

                        'building_id' =>
                            $startPoints->first()->building_id,
                    ]
                    : null,

            'target_building' => [
                'id' =>
                    $targetBuilding->id,

                'name' =>
                    $targetBuilding->name,
            ],

            'total_distance' =>
                round(
                    $bestResult['distance'],
                    2
                ),

            'path' =>
                $pathPoints,
        ]);
    }

    /**
     * Algoritma Dijkstra.
     */
    private function runDijkstra(
        array $graph,
        int $start,
        int $target
    ): ?array {

        $distances = [];
        $previous = [];
        $visited = [];

        /*
        |--------------------------------------------------------------------------
        | Inisialisasi
        |--------------------------------------------------------------------------
        */

        foreach ($graph as $pointId => $neighbors) {
            $distances[$pointId] = INF;
            $previous[$pointId] = null;
            $visited[$pointId] = false;
        }

        if (!isset($distances[$start])) {
            return null;
        }

        $distances[$start] = 0;

        /*
        |--------------------------------------------------------------------------
        | Proses Dijkstra
        |--------------------------------------------------------------------------
        */

        while (true) {

            $current = null;
            $currentDistance = INF;

            foreach ($distances as $pointId => $distance) {

                if (
                    !$visited[$pointId] &&
                    $distance < $currentDistance
                ) {
                    $current = (int) $pointId;
                    $currentDistance = $distance;
                }
            }

            /*
             * Tidak ada titik yang bisa dilanjutkan.
             */
            if ($current === null) {
                break;
            }

            /*
             * Target ditemukan.
             */
            if ($current === $target) {
                break;
            }

            $visited[$current] = true;

            /*
             |--------------------------------------------------------------------------
             | Periksa tetangga
             |--------------------------------------------------------------------------
             */

            foreach ($graph[$current] ?? [] as $neighbor) {

                $neighborId =
                    (int) $neighbor['point_id'];

                $newDistance =
                    $currentDistance +
                    (float) $neighbor['distance'];

                if (
                    $newDistance <
                    ($distances[$neighborId] ?? INF)
                ) {

                    $distances[$neighborId] =
                        $newDistance;

                    $previous[$neighborId] =
                        $current;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Tidak ditemukan
        |--------------------------------------------------------------------------
        */

        if (
            !isset($distances[$target]) ||
            $distances[$target] === INF
        ) {
            return null;
        }

        /*
        |--------------------------------------------------------------------------
        | Susun kembali jalur
        |--------------------------------------------------------------------------
        */

        $path = [];

        $current = $target;

        while ($current !== null) {

            array_unshift(
                $path,
                $current
            );

            if ($current === $start) {
                break;
            }

            $current =
                $previous[$current] ?? null;
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan benar-benar mencapai start
        |--------------------------------------------------------------------------
        */

        if (
            empty($path) ||
            $path[0] !== $start
        ) {
            return null;
        }

        return [
            'distance' => $distances[$target],
            'path' => $path,
        ];
    }
}