<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\CampusArea;
use App\Models\FloorNavigationPath;
use App\Models\FloorNavigationPoint;
use App\Models\Location;
use App\Models\NavigationPath;
use App\Models\NavigationPoint;
use App\Models\Room;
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
                                            ]);
                                    },
                                    'floorNavigationPoints.outdoorPoint',
                                    'floorNavigationPaths',
                                ]);
                            },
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
                'data' => [],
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
            'data' => $results,
        ]);
    }

    /**
     * Preview informasi gedung atau ruangan
     */
    public function preview(Request $request)
    {
        $type = $request->input('type');
        $id = $request->input('id');

        if (! in_array($type, ['building', 'room'])) {
            return response()->json([
                'message' => 'Target preview tidak valid.',
            ], 422);
        }

        if (! $id) {
            return response()->json([
                'message' => 'Target preview tidak ditemukan.',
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
                'floors.rooms',
            ])
                ->where('status', true)
                ->find($id);

            if (! $building) {
                return response()->json([
                    'message' => 'Gedung tidak ditemukan.',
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
                        ? asset('storage/'.$building->image)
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
            'images',     // Dukung jika nama relasi di model bernama images
        ])
            ->where('status', true)
            ->find($id);

        if (! $room) {
            return response()->json([
                'message' => 'Ruangan tidak ditemukan.',
            ], 404);
        }

        $floor = $room->floor;
        $building = $floor?->building;
        $location = $building?->location;

        if (! $floor || ! $building || ! $location) {
            return response()->json([
                'message' => 'Data lokasi ruangan belum lengkap.',
            ], 422);
        }

        // Ambil daftar gambar ruangan
        $roomImagesList = $room->roomImages->count() ? $room->roomImages : ($room->images ?? collect([]));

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

                // --- FIELD TAMBAHAN UNTUK GALERI FOTO ---
                'room_images' => $roomImagesList->map(function ($img) {
                    return [
                        'id' => $img->id,
                        'image' => $img->image ?? $img->path ?? null,
                        'caption' => $img->caption ?? null,
                    ];
                })->values(),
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

        if (! in_array($type, ['building', 'room'])) {
            return response()->json([
                'message' => 'Target navigasi tidak valid.',
            ], 422);
        }

        if (! $id) {
            return response()->json([
                'message' => 'Target navigasi tidak ditemukan.',
            ], 422);
        }

        if ($type === 'building') {
            $building = Building::with('location')
                ->where('status', true)
                ->find($id);

            if (! $building) {
                return response()->json([
                    'message' => 'Gedung tidak ditemukan.',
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
            'floor.building.location',
        ])
            ->where('status', true)
            ->find($id);

        if (! $room) {
            return response()->json([
                'message' => 'Ruangan tidak ditemukan.',
            ], 404);
        }

        $floor = $room->floor;
        $building = $floor?->building;
        $location = $building?->location;

        if (! $floor || ! $building || ! $location) {
            return response()->json([
                'message' => 'Data lokasi ruangan belum lengkap.',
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

            'target_type' => [
                'nullable',
                'in:building,campus_exit,navigation_point',
            ],

            'target_building_id' => [
                'nullable',
                'integer',
                'exists:buildings,id',
            ],

            'target_navigation_point_id' => [
                'nullable',
                'integer',
                'exists:navigation_points,id',
            ],
        ]);

        $locationId = (int) $validated['location_id'];
        $startType = $validated['start_type'];
        $targetType = $validated['target_type'] ?? 'building';

        $startBuildingId = ! empty($validated['start_building_id'])
            ? (int) $validated['start_building_id']
            : null;

        $startCampusAreaId = ! empty($validated['start_campus_area_id'])
            ? (int) $validated['start_campus_area_id']
            : null;

        $startNavigationPointId = ! empty($validated['start_navigation_point_id'])
            ? (int) $validated['start_navigation_point_id']
            : null;

        $targetBuildingId = ! empty($validated['target_building_id'])
            ? (int) $validated['target_building_id']
            : null;

        $targetNavigationPointId = ! empty($validated['target_navigation_point_id'])
            ? (int) $validated['target_navigation_point_id']
            : null;

        if ($targetType === 'building' && ! $targetBuildingId) {
            return response()->json([
                'success' => false,
                'message' => 'Gedung tujuan belum dipilih.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA START BERDASARKAN LOKASI
        |--------------------------------------------------------------------------
        */

        if ($startBuildingId) {

            $buildingExists =
                Building::query()
                    ->where('id', $startBuildingId)
                    ->where('location_id', $locationId)
                    ->exists();

            if (! $buildingExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gedung awal tidak berada pada lokasi kampus yang dipilih.',
                ], 422);
            }
        }

        if ($startCampusAreaId) {

            $areaExists =
                CampusArea::query()
                    ->where('id', $startCampusAreaId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->exists();

            if (! $areaExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Area kampus awal tidak valid.',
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

            if (! $pointExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Titik navigasi awal tidak valid.',
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI GEDUNG TUJUAN
        |--------------------------------------------------------------------------
        */

        if ($targetType === 'building') {
            $targetBuilding =
                Building::query()
                    ->where('id', $targetBuildingId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->first();

            if (! $targetBuilding) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gedung tujuan tidak berada pada lokasi kampus yang dipilih.',
                ], 422);
            }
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
                'message' => 'Belum ada titik navigasi pada kampus ini.',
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
                'message' => 'Belum ada jalur navigasi pada kampus ini.',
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

            if (! $startBuildingId) {

                return response()->json([
                    'success' => false,
                    'message' => 'Gedung awal belum dipilih.',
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
                $startBuildingObj = Building::query()
                    ->where('id', $startBuildingId)
                    ->where('location_id', $locationId)
                    ->first();

                if ($startBuildingObj && $startBuildingObj->position_x !== null && $startBuildingObj->position_y !== null) {
                    $bX = (float) $startBuildingObj->position_x + ((float) ($startBuildingObj->width ?? 0) / 2);
                    $bY = (float) $startBuildingObj->position_y + ((float) ($startBuildingObj->height ?? 0) / 2);

                    $nearestPoint = null;
                    $nearestDist = INF;
                    foreach ($points as $p) {
                        $dx = (float) $p->position_x - $bX;
                        $dy = (float) $p->position_y - $bY;
                        $dist = sqrt(($dx * $dx) + ($dy * $dy));
                        if ($dist < $nearestDist) {
                            $nearestDist = $dist;
                            $nearestPoint = $p;
                        }
                    }

                    if ($nearestPoint) {
                        $startPoints = collect([$nearestPoint]);
                    }
                }
            }

            if ($startPoints->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gedung awal belum memiliki titik Pintu Masuk Gedung atau titik navigasi terdekat.',
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. START DARI TITIK NAVIGASI
        |--------------------------------------------------------------------------
        */ elseif ($startType === 'navigation_point') {

            if (! $startNavigationPointId) {

                return response()->json([
                    'success' => false,
                    'message' => 'Titik navigasi awal belum dipilih.',
                ], 422);
            }

            $selectedPoint =
                $points->firstWhere(
                    'id',
                    $startNavigationPointId
                );

            if (! $selectedPoint) {

                return response()->json([
                    'success' => false,
                    'message' => 'Titik navigasi awal tidak ditemukan.',
                ], 422);
            }

            $startPoints =
                collect([
                    $selectedPoint,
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
        */ elseif ($startType === 'area') {

            if (! $startCampusAreaId) {

                return response()->json([
                    'success' => false,
                    'message' => 'Area kampus awal belum dipilih.',
                ], 422);
            }

            $campusArea =
                CampusArea::query()
                    ->where('id', $startCampusAreaId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->first();

            if (! $campusArea) {

                return response()->json([
                    'success' => false,
                    'message' => 'Area kampus tidak ditemukan.',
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

            if (! $nearestPoint) {

                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ditemukan titik navigasi terdekat dari area tersebut.',
                ], 422);
            }

            $startPoints =
                collect([
                    $nearestPoint,
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | TITIK TUJUAN
        |--------------------------------------------------------------------------
        */

        if ($targetType === 'campus_exit') {
            $targetPoints = $points
                ->where('type', 'campus_exit')
                ->values();

            if ($targetPoints->isEmpty()) {
                $targetPoints = $points
                    ->where('type', 'campus_entrance')
                    ->values();
            }

            if ($targetPoints->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum ada titik Pintu Keluar Kampus pada lokasi ini.',
                ], 422);
            }
        } elseif ($targetType === 'navigation_point' && $targetNavigationPointId) {
            $targetPoints = $points
                ->where('id', $targetNavigationPointId)
                ->values();

            if ($targetPoints->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Titik navigasi tujuan tidak ditemukan.',
                ], 422);
            }
        } else {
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

            if ($targetPoints->isEmpty() && isset($targetBuilding) && $targetBuilding) {
                if ($targetBuilding->position_x !== null && $targetBuilding->position_y !== null) {
                    $tX = (float) $targetBuilding->position_x + ((float) ($targetBuilding->width ?? 0) / 2);
                    $tY = (float) $targetBuilding->position_y + ((float) ($targetBuilding->height ?? 0) / 2);

                    $nearestPoint = null;
                    $nearestDist = INF;
                    foreach ($points as $p) {
                        $dx = (float) $p->position_x - $tX;
                        $dy = (float) $p->position_y - $tY;
                        $dist = sqrt(($dx * $dx) + ($dy * $dy));
                        if ($dist < $nearestDist) {
                            $nearestDist = $dist;
                            $nearestPoint = $p;
                        }
                    }

                    if ($nearestPoint) {
                        $targetPoints = collect([$nearestPoint]);
                    }
                }
            }

            if ($targetPoints->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gedung tujuan belum memiliki titik Pintu Masuk Gedung atau titik navigasi terdekat.',
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CEK APAKAH START DAN TARGET BERADA DI GEDUNG YANG SAMA
        |--------------------------------------------------------------------------
        */

        if ($targetType === 'building') {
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
                    'message' => 'Posisi awal dan tujuan berada di gedung yang sama.',
                    'path' => [],
                    'total_distance' => 0,
                ]);
            }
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
                'point_id' => $path->to_point_id,

                'distance' => $distance,
            ];

            /*
            | B → A
            */

            $graph[$path->to_point_id][] = [
                'point_id' => $path->from_point_id,

                'distance' => $distance,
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

                if (! $result) {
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

        if (! $bestResult) {

            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan jalur navigasi dari posisi awal menuju gedung tujuan.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | DETAIL TITIK & JARAK ANTAR SEGMEN HASIL DIJKSTRA
        |--------------------------------------------------------------------------
        */

        $pathIds = $bestResult['path'];
        $pathPoints = [];
        $segments = [];
        $accumulated = 0;

        for ($i = 0; $i < count($pathIds); $i++) {
            $pointId = $pathIds[$i];
            $point = $points->firstWhere('id', $pointId);

            if (! $point) {
                continue;
            }

            $segmentDist = 0;
            if ($i < count($pathIds) - 1) {
                $nextId = $pathIds[$i + 1];
                foreach ($graph[$pointId] ?? [] as $neighbor) {
                    if ((int) $neighbor['point_id'] === (int) $nextId) {
                        $segmentDist = (float) $neighbor['distance'];
                        break;
                    }
                }
                $nextPoint = $points->firstWhere('id', $nextId);
                $segments[] = [
                    'step' => $i + 1,
                    'from_id' => $point->id,
                    'from_name' => $point->name,
                    'to_id' => $nextId,
                    'to_name' => $nextPoint ? $nextPoint->name : 'Titik '.$nextId,
                    'distance' => round($segmentDist, 2),
                ];
            }

            $pathPoints[] = [
                'id' => $point->id,
                'name' => $point->name,
                'type' => $point->type,
                'building_id' => $point->building_id,
                'position_x' => (float) $point->position_x,
                'position_y' => (float) $point->position_y,
                'latitude' => $point->latitude !== null ? (float) $point->latitude : null,
                'longitude' => $point->longitude !== null ? (float) $point->longitude : null,
                'segment_distance' => round($segmentDist, 2),
                'accumulated_distance' => round($accumulated, 2),
                'panorama' => $point->panorama
                    ? asset('storage/'.$point->panorama)
                    : null,
            ];

            $accumulated += $segmentDist;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'same_building' => false,
            'message' => 'Jalur navigasi berhasil ditemukan.',
            'start_type' => $startType,
            'start_point' => $startPoints->first()
                ? [
                    'id' => $startPoints->first()->id,
                    'name' => $startPoints->first()->name,
                    'building_id' => $startPoints->first()->building_id,
                ]
                : null,
            'target_building' => ($targetType === 'building' && isset($targetBuilding) && $targetBuilding)
                ? [
                    'id' => $targetBuilding->id,
                    'name' => $targetBuilding->name,
                ]
                : null,
            'total_distance' => round($bestResult['distance'], 2),
            'segments' => $segments,
            'path' => $pathPoints,
            'target_entrance_point' => ! empty($pathPoints) ? end($pathPoints) : null,
            'target_entrance_point_id' => ! empty($pathPoints) ? end($pathPoints)['id'] : null,
            'start_entrance_point' => ! empty($pathPoints) ? $pathPoints[0] : null,
            'start_entrance_point_id' => ! empty($pathPoints) ? $pathPoints[0]['id'] : null,
        ]);
    }

    /**
     * Menghitung jalur navigasi indoor menggunakan Dijkstra.
     *
     * Digunakan untuk mencari jalur antar titik navigasi
     * pada lantai yang sama.
     */
    public function indoorPath(Request $request)
    {
        $validated = $request->validate([
            'floor_id' => [
                'required',
                'integer',
                'exists:floors,id',
            ],

            'start_point_id' => [
                'required',
                'integer',
                'exists:floor_navigation_points,id',
            ],

            'target_point_id' => [
                'required',
                'integer',
                'exists:floor_navigation_points,id',
            ],
        ]);

        $floorId = (int) $validated['floor_id'];
        $startPointId = (int) $validated['start_point_id'];
        $targetPointId = (int) $validated['target_point_id'];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TITIK TIDAK BOLEH SAMA
        |--------------------------------------------------------------------------
        */

        if ($startPointId === $targetPointId) {
            return response()->json([
                'success' => true,
                'message' => 'Titik awal dan tujuan berada pada titik yang sama.',
                'total_distance' => 0,
                'path' => [],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA TITIK PADA LANTAI
        |--------------------------------------------------------------------------
        */

        $points = FloorNavigationPoint::query()
            ->where('floor_id', $floorId)
            ->where('status', true)
            ->get();

        if ($points->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada titik navigasi indoor pada lantai ini.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TITIK AWAL
        |--------------------------------------------------------------------------
        */

        $startPoint = $points->firstWhere(
            'id',
            $startPointId
        );

        if (! $startPoint) {
            return response()->json([
                'success' => false,
                'message' => 'Titik awal tidak ditemukan pada lantai ini.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TITIK TUJUAN
        |--------------------------------------------------------------------------
        */

        $targetPoint = $points->firstWhere(
            'id',
            $targetPointId
        );

        if (! $targetPoint) {
            return response()->json([
                'success' => false,
                'message' => 'Titik tujuan tidak ditemukan pada lantai ini.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA JALUR INDOOR
        |--------------------------------------------------------------------------
        */

        $paths = FloorNavigationPath::query()
            ->where('floor_id', $floorId)
            ->where('status', true)
            ->whereNotNull('distance')
            ->get();

        if ($paths->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada jalur navigasi indoor pada lantai ini.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | BANGUN GRAPH
        |--------------------------------------------------------------------------
        |
        | Jalur dianggap dua arah:
        |
        | A → B
        | B → A
        |
        */

        $graph = [];

        foreach ($points as $point) {
            $graph[$point->id] = [];
        }

        foreach ($paths as $path) {

            /*
            |--------------------------------------------------------------------------
            | A → B
            |--------------------------------------------------------------------------
            */

            $graph[$path->from_point_id][] = [
                'point_id' => (int) $path->to_point_id,
                'distance' => (float) $path->distance,
            ];

            /*
            |--------------------------------------------------------------------------
            | B → A
            |--------------------------------------------------------------------------
            */

            $graph[$path->to_point_id][] = [
                'point_id' => (int) $path->from_point_id,
                'distance' => (float) $path->distance,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | DIJKSTRA
        |--------------------------------------------------------------------------
        */

        $result = $this->runDijkstra(
            $graph,
            $startPointId,
            $targetPointId
        );

        if (! $result) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan jalur indoor dari titik awal menuju titik tujuan.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | DETAIL TITIK HASIL DIJKSTRA
        |--------------------------------------------------------------------------
        */

        $pathPoints = collect($result['path'])
            ->map(function ($pointId) use ($points) {

                $point = $points->firstWhere(
                    'id',
                    $pointId
                );

                if (! $point) {
                    return null;
                }

                return [
                    'id' => $point->id,

                    'name' => $point->name,

                    'type' => $point->type,

                    'floor_id' => $point->floor_id,

                    'position_x' => (float) $point->position_x,

                    'position_y' => (float) $point->position_y,

                    'connector_key' => $point->connector_key,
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

            'message' => 'Jalur navigasi indoor berhasil ditemukan.',

            'floor_id' => $floorId,

            'start_point' => [
                'id' => $startPoint->id,
                'name' => $startPoint->name,
                'type' => $startPoint->type,
            ],

            'target_point' => [
                'id' => $targetPoint->id,
                'name' => $targetPoint->name,
                'type' => $targetPoint->type,
            ],

            'total_distance' => round(
                $result['distance'],
                2
            ),

            'path' => $pathPoints,
            'all_points' => $points,
        ]);
    }

    /**
     * Menghitung jalur navigasi multi-lantai dalam gedung.
     * Mendukung skenario:
     * 1. Masuk gedung dari lantai dasar menuju ruangan tujuan di lantai atas.
     * 2. Navigasi antar lantai dalam gedung yang sama.
     * 3. Navigasi keluar gedung (dari lantai ruangan menuju pintu keluar gedung).
     *
     * Memeriksa apakah tangga dari lantai 2 ke 3 posisinya sama (langsung naik)
     * atau berbeda (tampilkan denah lorong yang menghubungkan antar tangga).
     */
    public function multiFloorIndoorPath(Request $request)
    {
        $validated = $request->validate([
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'start_floor_id' => ['nullable', 'integer'],
            'start_room_id' => ['nullable', 'integer'],
            'start_point_id' => ['nullable', 'integer'],
            'target_floor_id' => ['nullable', 'integer'],
            'target_room_id' => ['nullable', 'integer'],
            'target_point_id' => ['nullable', 'integer'],
            'outdoor_point_id' => ['nullable', 'integer'],
            'mode' => ['nullable', 'in:to_room,to_exit,auto'],
            'preference' => ['nullable', 'in:lift,stair'],
        ]);

        $buildingId = (int) $validated['building_id'];
        $mode = $validated['mode'] ?? 'auto';
        $preference = $validated['preference'] ?? 'lift';

        $building = Building::with([
            'location',
            'floors' => function ($floorQuery) {
                $floorQuery->orderBy('floor_number', 'asc')->with([
                    'rooms' => function ($rq) {
                        $rq->where('status', true);
                    },
                    'floorNavigationPoints' => function ($pq) {
                        $pq->where('status', true);
                    },
                    'floorNavigationPaths' => function ($pathQuery) {
                        $pathQuery->where('status', true)->whereNotNull('distance');
                    },
                ]);
            },
        ])->find($buildingId);

        if (! $building || $building->floors->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Gedung tidak memiliki data denah lantai.',
            ], 422);
        }

        $allFloors = $building->floors->sortBy('floor_number')->values();

        // 1. Tentukan Start Floor & Target Floor
        $startFloorId = ! empty($validated['start_floor_id']) ? (int) $validated['start_floor_id'] : null;
        $startRoomId = ! empty($validated['start_room_id']) ? (int) $validated['start_room_id'] : null;
        $startPointId = ! empty($validated['start_point_id']) ? (int) $validated['start_point_id'] : null;
        $outdoorPointId = ! empty($validated['outdoor_point_id']) ? (int) $validated['outdoor_point_id'] : null;

        $targetFloorId = ! empty($validated['target_floor_id']) ? (int) $validated['target_floor_id'] : null;
        $targetRoomId = ! empty($validated['target_room_id']) ? (int) $validated['target_room_id'] : null;
        $targetPointId = ! empty($validated['target_point_id']) ? (int) $validated['target_point_id'] : null;

        $outdoorFloor = $outdoorPointId ? $allFloors->first(fn ($f) => $f->floorNavigationPoints->contains('outdoor_point_id', $outdoorPointId)) : null;
        $entranceFloor = $outdoorFloor ?: $allFloors->first(fn ($f) => $f->floorNavigationPoints->contains('type', 'building_entrance'));

        if ($mode === 'to_exit') {
            $exitFloor = $entranceFloor ?: $allFloors->first();
            $startFloor = $startFloorId ? $allFloors->firstWhere('id', $startFloorId) : ($startRoomId ? $allFloors->first(fn ($f) => $f->rooms->contains('id', $startRoomId)) : $allFloors->last());
            $targetFloor = $exitFloor ?: $allFloors->first(); // lantai pintu keluar
        } else {
            // Start floor
            if ($startFloorId) {
                $startFloor = $allFloors->firstWhere('id', $startFloorId);
            } elseif ($startRoomId) {
                $startFloor = $allFloors->first(fn ($f) => $f->rooms->contains('id', $startRoomId));
            } else {
                $startFloor = $entranceFloor ?: $allFloors->first(); // lantai pintu masuk gedung
            }

            // Target floor
            if ($targetFloorId) {
                $targetFloor = $allFloors->firstWhere('id', $targetFloorId);
            } elseif ($targetRoomId) {
                $targetFloor = $allFloors->first(fn ($f) => $f->rooms->contains('id', $targetRoomId));
            } else {
                $targetFloor = $allFloors->first();
            }
        }

        if (! $startFloor) {
            $startFloor = $entranceFloor ?: $allFloors->first();
        }
        if (! $targetFloor) {
            $targetFloor = $allFloors->last();
        }

        // 2. Tentukan Titik Awal pada Start Floor
        $startPoint = null;
        if ($startPointId) {
            $startPoint = $startFloor->floorNavigationPoints->firstWhere('id', $startPointId);
        }
        if (! $startPoint && $startRoomId) {
            $startPoint = $startFloor->floorNavigationPoints->firstWhere('room_id', $startRoomId);
            if (! $startPoint) {
                $roomObj = $startFloor->rooms->firstWhere('id', $startRoomId);
                if ($roomObj) {
                    $startPoint = $startFloor->floorNavigationPoints->first(function ($p) use ($roomObj) {
                        return $p->type === 'room_door' && (str_contains(strtolower($p->name), strtolower($roomObj->room_number ?? '')) || str_contains(strtolower($p->name), strtolower($roomObj->name ?? '')));
                    });
                }
            }
        }
        $outdoorPointId = ! empty($validated['outdoor_point_id']) ? (int) $validated['outdoor_point_id'] : null;

        if (! $startPoint) {
            // Prioritas 0: Jika ada outdoor_point_id, cari titik indoor yang terhubung langsung
            if ($outdoorPointId) {
                $startPoint = $startFloor->floorNavigationPoints->firstWhere('outdoor_point_id', $outdoorPointId);
                if (! $startPoint) {
                    $outdoorPt = NavigationPoint::find($outdoorPointId);
                    if ($outdoorPt) {
                        $outName = strtolower($outdoorPt->name);
                        $startPoint = $startFloor->floorNavigationPoints->first(function ($p) use ($outName) {
                            if ($p->type !== 'building_entrance') {
                                return false;
                            }
                            $inName = strtolower($p->name);
                            foreach (['kanan', 'kiri', 'utama', 'depan', 'belakang', 'barat', 'timur', 'utara', 'selatan', 'lobby', 'side'] as $kw) {
                                if (str_contains($outName, $kw) && str_contains($inName, $kw)) {
                                    return true;
                                }
                            }

                            return false;
                        });
                    }
                }
            }

            // Prioritas 1: Titik Pintu Masuk Gedung (building_entrance)
            if (! $startPoint) {
                $startPoint = $startFloor->floorNavigationPoints->firstWhere('type', 'building_entrance');
            }

            // Prioritas 2: Titik dengan nama masuk / entrance / lobby
            if (! $startPoint) {
                $startPoint = $startFloor->floorNavigationPoints->first(function ($p) {
                    $name = strtolower($p->name);

                    return str_contains($name, 'masuk') || str_contains($name, 'entrance') || str_contains($name, 'lobby') || str_contains($name, 'pintu masuk');
                });
            }
            if (! $startPoint) {
                // Ambil titik terjauh/bawah denah atau titik pertama yang ada
                $startPoint = $startFloor->floorNavigationPoints->sortByDesc('position_y')->first();
            }
        }

        // 3. Tentukan Titik Tujuan pada Target Floor
        $targetPoint = null;
        if ($mode === 'to_exit') {
            // Prioritas 0: Jika ditentukan pintu keluar tertentu dari outdoor
            if ($outdoorPointId) {
                $targetPoint = $targetFloor->floorNavigationPoints->firstWhere('outdoor_point_id', $outdoorPointId);
                if (! $targetPoint) {
                    $outdoorPt = NavigationPoint::find($outdoorPointId);
                    if ($outdoorPt) {
                        $outName = strtolower($outdoorPt->name);
                        $targetPoint = $targetFloor->floorNavigationPoints->first(function ($p) use ($outName) {
                            if ($p->type !== 'building_entrance') {
                                return false;
                            }
                            $inName = strtolower($p->name);
                            foreach (['kanan', 'kiri', 'utama', 'depan', 'belakang', 'barat', 'timur', 'utara', 'selatan', 'lobby', 'side'] as $kw) {
                                if (str_contains($outName, $kw) && str_contains($inName, $kw)) {
                                    return true;
                                }
                            }

                            return false;
                        });
                    }
                }
            }

            // Prioritas 1: Titik Pintu Keluar/Masuk Gedung (building_entrance)
            if (! $targetPoint) {
                $targetPoint = $targetFloor->floorNavigationPoints->firstWhere('type', 'building_entrance');
            }
            if (! $targetPoint) {
                $targetPoint = $targetFloor->floorNavigationPoints->first(function ($p) {
                    $name = strtolower($p->name);

                    return str_contains($name, 'keluar') || str_contains($name, 'exit') || str_contains($name, 'masuk') || str_contains($name, 'lobby');
                });
            }
            if (! $targetPoint) {
                $targetPoint = $targetFloor->floorNavigationPoints->sortByDesc('position_y')->first();
            }
        } else {
            if ($targetPointId) {
                $targetPoint = $targetFloor->floorNavigationPoints->firstWhere('id', $targetPointId);
            }
            if (! $targetPoint && $targetRoomId) {
                $targetPoint = $targetFloor->floorNavigationPoints->firstWhere('room_id', $targetRoomId);
                if (! $targetPoint) {
                    $roomObj = $targetFloor->rooms->firstWhere('id', $targetRoomId);
                    if ($roomObj) {
                        $targetPoint = $targetFloor->floorNavigationPoints->first(function ($p) use ($roomObj) {
                            return $p->type === 'room_door' && (str_contains(strtolower($p->name), strtolower($roomObj->room_number ?? '')) || str_contains(strtolower($p->name), strtolower($roomObj->name ?? '')));
                        });
                    }
                }
            }
            if (! $targetPoint) {
                $targetPoint = $targetFloor->floorNavigationPoints->firstWhere('type', 'room_door')
                    ?: $targetFloor->floorNavigationPoints->first();
            }
        }

        $stages = [];
        $totalRouteDistance = 0;

        // KASUS A: LANTAI YANG SAMA
        if ($startFloor->id === $targetFloor->id) {
            $dijkstra = $this->floorDijkstra($startFloor, $startPoint?->id, $targetPoint?->id);
            if (! $dijkstra || empty($dijkstra['path'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ditemukan jalur indoor yang menghubungkan titik awal dan tujuan pada Lantai '.($startFloor->floor_number ?? '').'.',
                ], 422);
            }

            $targetRoom = $targetRoomId ? $targetFloor->rooms->firstWhere('id', $targetRoomId) : null;
            $targetLabel = $targetRoom ? ($targetRoom->room_number ? $targetRoom->room_number.' - '.$targetRoom->name : $targetRoom->name) : ($targetPoint ? $targetPoint->name : 'Tujuan');
            $startLabel = $startPoint ? $startPoint->name : 'Posisi Awal';

            $stages[] = [
                'floor_id' => $startFloor->id,
                'floor_number' => $startFloor->floor_number,
                'floor_name' => $startFloor->name ?: 'Lantai '.$startFloor->floor_number,
                'panorama' => $startFloor->panorama,
                'boundary' => $startFloor->boundary,
                'stage_type' => 'same_floor',
                'title' => 'Lantai '.$startFloor->floor_number.': Menuju '.$targetLabel,
                'instruction' => 'Dari '.$startLabel.', ikuti denah lantai menuju '.$targetLabel.'.',
                'same_stair_skip' => false,
                'start_point' => $startPoint,
                'target_point' => $targetPoint,
                'path' => $dijkstra['path'],
                'distance' => $dijkstra['distance'],
                'rooms' => $startFloor->rooms,
                'all_points' => $startFloor->floorNavigationPoints,
                'paths' => $startFloor->floorNavigationPaths,
            ];
            $totalRouteDistance += $dijkstra['distance'];
        } else {
            // KASUS B: BEDA LANTAI (MULTI-LANTAI)
            $startNum = (int) ($startFloor->floor_number ?? 1);
            $targetNum = (int) ($targetFloor->floor_number ?? 1);
            $isAscending = $startNum <= $targetNum;

            // Dapatkan urutan lantai yang dilewati
            $routeFloors = $allFloors->filter(function ($f) use ($startNum, $targetNum) {
                $num = (int) ($f->floor_number ?? 1);

                return $num >= min($startNum, $targetNum) && $num <= max($startNum, $targetNum);
            })->values();

            if (! $isAscending) {
                $routeFloors = $routeFloors->sortByDesc('floor_number')->values();
            }

            $currentPoint = $startPoint;

            for ($i = 0; $i < $routeFloors->count(); $i++) {
                $floor = $routeFloors[$i];
                $floorPoints = $floor->floorNavigationPoints;
                $isFirst = ($i === 0);
                $isLast = ($i === $routeFloors->count() - 1);
                $nextFloor = ! $isLast ? $routeFloors[$i + 1] : null;
                $prevFloor = ! $isFirst ? $routeFloors[$i - 1] : null;

                if ($isFirst) {
                    // Lantai Awal: cari lift/tangga menuju lantai berikutnya sesuai preferensi (default: lift)
                    $result = $this->findVerticalConnector($floor, $nextFloor, $currentPoint, $preference);
                    $stairOut = $result['connector'];
                    $dijkstra = $result['dijkstra'];

                    if (! $stairOut || ! $dijkstra || empty($dijkstra['path'])) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Tidak ditemukan jalur indoor menuju lift/tangga pada Lantai '.($floor->floor_number ?? '').'.',
                        ], 422);
                    }

                    $directionWord = $isAscending ? 'naik' : 'turun';
                    $startLabel = $currentPoint ? $currentPoint->name : 'Pintu Masuk';
                    $connectorTypeName = ($stairOut->type === 'lift') ? 'Lift' : 'Tangga';
                    $stairLabel = $stairOut->name ?: $connectorTypeName;

                    $stages[] = [
                        'floor_id' => $floor->id,
                        'floor_number' => $floor->floor_number,
                        'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                        'panorama' => $floor->panorama,
                        'boundary' => $floor->boundary,
                        'stage_type' => 'start_floor',
                        'connector_type' => $stairOut->type,
                        'title' => 'Lantai '.$floor->floor_number.': Menuju '.$stairLabel,
                        'instruction' => 'Dari '.$startLabel.', ikuti denah menuju '.$stairLabel.' untuk '.$directionWord.' ke Lantai '.$nextFloor->floor_number.'.',
                        'same_stair_skip' => false,
                        'start_point' => $currentPoint,
                        'target_point' => $stairOut,
                        'path' => $dijkstra['path'],
                        'distance' => $dijkstra['distance'],
                        'rooms' => $floor->rooms,
                        'all_points' => $floor->floorNavigationPoints,
                        'paths' => $floor->floorNavigationPaths,
                    ];
                    $totalRouteDistance += $dijkstra['distance'];

                    // Titik kedatangan di lantai berikutnya
                    $currentPoint = $this->findArrivalPoint($nextFloor, $stairOut);

                } elseif (! $isLast) {
                    // Lantai Antara:
                    // $currentPoint adalah konektor kedatangan dari lantai sebelumnya.
                    // Cari konektor keluar menuju lantai berikutnya ($nextFloor).
                    $result = $this->findVerticalConnector($floor, $nextFloor, $currentPoint, $preference);
                    $stairOut = $result['connector'];
                    $dijkstra = $result['dijkstra'];

                    // Cek apakah posisi kedatangan dan keluar SAMA (langsung menerus tanpa jalan lorong)
                    $stairDist = 0;
                    if ($currentPoint && $stairOut) {
                        $dx = (float) $currentPoint->position_x - (float) $stairOut->position_x;
                        $dy = (float) $currentPoint->position_y - (float) $stairOut->position_y;
                        $stairDist = sqrt(($dx * $dx) + ($dy * $dy));
                    }

                    $isSameType = ($currentPoint && $stairOut && $currentPoint->type === $stairOut->type);
                    $samePosition = ($currentPoint && $stairOut && ($currentPoint->id === $stairOut->id || ($currentPoint->connector_key === $stairOut->connector_key && $stairDist < 60) || ($isSameType && $stairDist < 40)));
                    $directionWord = $isAscending ? 'naik' : 'turun';
                    $isLift = ($stairOut?->type === 'lift');
                    $connectorTypeName = $isLift ? 'Lift' : 'Tangga';
                    $stairLabel = $stairOut ? ($stairOut->name ?: $connectorTypeName) : $connectorTypeName;
                    $arrivalLabel = $currentPoint ? ($currentPoint->name ?: ($currentPoint->type === 'lift' ? 'Lift' : 'Tangga')) : $connectorTypeName;

                    if ($samePosition) {
                        // Posisi konektor sama! Berikan arahan langsung tanpa perlu jalan di denah
                        $stages[] = [
                            'floor_id' => $floor->id,
                            'floor_number' => $floor->floor_number,
                            'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                            'panorama' => $floor->panorama,
                            'boundary' => $floor->boundary,
                            'stage_type' => 'transfer_floor_direct',
                            'connector_type' => $stairOut?->type ?: 'stair',
                            'title' => 'Lantai '.$floor->floor_number.': '.$connectorTypeName.' Menerus',
                            'instruction' => 'Posisi '.$connectorTypeName.' dari Lantai '.$prevFloor->floor_number.' ke Lantai '.$nextFloor->floor_number.' terhubung langsung. Anda dapat langsung '.$directionWord.' menuju Lantai '.$nextFloor->floor_number.' menggunakan '.$connectorTypeName.' ini.',
                            'same_stair_skip' => true,
                            'start_point' => $currentPoint,
                            'target_point' => $stairOut,
                            'path' => $currentPoint ? [
                                [
                                    'id' => $currentPoint->id,
                                    'name' => $currentPoint->name,
                                    'type' => $currentPoint->type,
                                    'position_x' => (float) $currentPoint->position_x,
                                    'position_y' => (float) $currentPoint->position_y,
                                ],
                            ] : [],
                            'distance' => 0,
                            'rooms' => $floor->rooms,
                            'all_points' => $floor->floorNavigationPoints,
                        ];
                    } else {
                        // Posisi konektor berbeda! Tampilkan denah lantai mengarahkan ke konektor berikutnya
                        if (! $dijkstra || empty($dijkstra['path'])) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Tidak ditemukan jalur lorong yang menghubungkan antar '.$connectorTypeName.' pada Lantai '.($floor->floor_number ?? '').'.',
                            ], 422);
                        }

                        $stages[] = [
                            'floor_id' => $floor->id,
                            'floor_number' => $floor->floor_number,
                            'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                            'panorama' => $floor->panorama,
                            'boundary' => $floor->boundary,
                            'stage_type' => 'transfer_floor_walk',
                            'connector_type' => $stairOut?->type ?: 'stair',
                            'title' => 'Lantai '.$floor->floor_number.': Berpindah '.$connectorTypeName,
                            'instruction' => 'Tiba di Lantai '.$floor->floor_number.' via '.$arrivalLabel.', telusuri lorong menuju '.$stairLabel.' untuk '.$directionWord.' ke Lantai '.$nextFloor->floor_number.'.',
                            'same_stair_skip' => false,
                            'start_point' => $currentPoint,
                            'target_point' => $stairOut,
                            'path' => $dijkstra['path'],
                            'distance' => $dijkstra['distance'],
                            'rooms' => $floor->rooms,
                            'all_points' => $floor->floorNavigationPoints,
                            'paths' => $floor->floorNavigationPaths,
                        ];
                        $totalRouteDistance += $dijkstra['distance'];
                    }

                    // Titik kedatangan di lantai berikutnya
                    $currentPoint = $this->findArrivalPoint($nextFloor, $stairOut);

                } else {
                    // Lantai Tujuan:
                    // $currentPoint adalah konektor kedatangan di lantai tujuan.
                    // Menuju ke $targetPoint (ruangan atau pintu keluar gedung).
                    $dijkstra = $this->floorDijkstra($floor, $currentPoint?->id, $targetPoint?->id);
                    if (! $dijkstra || empty($dijkstra['path'])) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Tidak ditemukan jalur indoor dari tangga/lift menuju tujuan pada Lantai '.($floor->floor_number ?? '').'.',
                        ], 422);
                    }

                    $targetRoom = $targetRoomId ? $floor->rooms->firstWhere('id', $targetRoomId) : null;
                    $targetLabel = $targetRoom ? ($targetRoom->room_number ? $targetRoom->room_number.' - '.$targetRoom->name : $targetRoom->name) : ($targetPoint ? $targetPoint->name : ($mode === 'to_exit' ? 'Pintu Keluar Gedung' : 'Ruangan Tujuan'));
                    $arrivalConnectorName = $currentPoint ? $currentPoint->name : ($currentPoint?->type === 'lift' ? 'Lift' : 'Tangga');

                    $stages[] = [
                        'floor_id' => $floor->id,
                        'floor_number' => $floor->floor_number,
                        'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                        'panorama' => $floor->panorama,
                        'boundary' => $floor->boundary,
                        'stage_type' => 'target_floor',
                        'connector_type' => $currentPoint?->type ?: 'stair',
                        'title' => 'Lantai '.$floor->floor_number.': Menuju '.$targetLabel,
                        'instruction' => 'Tiba di Lantai '.$floor->floor_number.' via '.$arrivalConnectorName.', ikuti denah menuju '.$targetLabel.'.',
                        'same_stair_skip' => false,
                        'start_point' => $currentPoint,
                        'target_point' => $targetPoint,
                        'path' => $dijkstra['path'],
                        'distance' => $dijkstra['distance'],
                        'rooms' => $floor->rooms,
                        'all_points' => $floor->floorNavigationPoints,
                        'paths' => $floor->floorNavigationPaths,
                    ];
                    $totalRouteDistance += $dijkstra['distance'];
                }
            }
        }

        $usedTransitTypes = [];
        foreach ($stages as $st) {
            if (isset($st['connector_type']) && in_array($st['connector_type'], ['lift', 'stair'])) {
                $usedTransitTypes[$st['connector_type']] = true;
            }
        }

        if (isset($usedTransitTypes['lift']) && isset($usedTransitTypes['stair'])) {
            $usedTransitType = 'mixed';
        } elseif (isset($usedTransitTypes['lift'])) {
            $usedTransitType = 'lift';
        } elseif (isset($usedTransitTypes['stair'])) {
            $usedTransitType = 'stair';
        } else {
            $usedTransitType = null;
        }

        $hasLiftInBuilding = $allFloors->contains(fn ($f) => $f->floorNavigationPoints->contains('type', 'lift'));
        $hasStairInBuilding = $allFloors->contains(fn ($f) => $f->floorNavigationPoints->contains('type', 'stair'));

        return response()->json([
            'success' => true,
            'message' => 'Jalur navigasi multi-lantai berhasil dihitung.',
            'building' => [
                'id' => $building->id,
                'name' => $building->name,
                'code' => $building->code,
                'location_id' => $building->location_id,
                'location_name' => $building->location?->name,
            ],
            'mode' => $mode,
            'preference' => $preference,
            'used_transit_type' => $usedTransitType,
            'has_lift' => $hasLiftInBuilding,
            'has_stair' => $hasStairInBuilding,
            'total_distance' => round($totalRouteDistance, 2),
            'total_stages' => count($stages),
            'stages' => $stages,
        ]);
    }

    /**
     * Cari titik penghubung vertikal antar lantai (lift / tangga) berdasarkan preferensi pengguna.
     * Prioritaskan jenis konektor sesuai $preference ('lift' atau 'stair'),
     * mencocokkan connector_key dan memastikan ada jalur Dijkstra yang valid dari $currentPoint.
     *
     * @return array{connector: ?FloorNavigationPoint, dijkstra: ?array}
     */
    private function findVerticalConnector($floor, $nextFloor, $currentPoint, string $preference = 'lift'): array
    {
        $typesInOrder = ($preference === 'stair') ? ['stair', 'lift'] : ['lift', 'stair'];

        $floorPoints = $floor->floorNavigationPoints;
        $nextFloorPoints = $nextFloor->floorNavigationPoints;

        // Loop melalui urutan prioritas: pertama preference, kedua alternatif
        foreach ($typesInOrder as $type) {
            $matchingFloorCandidates = $floorPoints->where('type', $type);
            if ($matchingFloorCandidates->isEmpty()) {
                continue;
            }

            $nextSameTypeCandidates = $nextFloorPoints->where('type', $type);
            $nextAnyCandidates = $nextFloorPoints->whereIn('type', ['lift', 'stair']);

            // 1. Cari kandidat yang connector_key-nya cocok dengan titik di lantai berikutnya
            $bestCandidate = null;
            $bestDijkstra = null;

            foreach ($matchingFloorCandidates as $candidate) {
                $hasMatchingTarget = $candidate->connector_key && (
                    $nextSameTypeCandidates->contains('connector_key', $candidate->connector_key) ||
                    $nextAnyCandidates->contains('connector_key', $candidate->connector_key)
                );

                if ($hasMatchingTarget) {
                    $dijkstra = $this->floorDijkstra($floor, $currentPoint?->id, $candidate->id);
                    if ($dijkstra && ! empty($dijkstra['path'])) {
                        if ($bestDijkstra === null || $dijkstra['distance'] < $bestDijkstra['distance']) {
                            $bestCandidate = $candidate;
                            $bestDijkstra = $dijkstra;
                        }
                    }
                }
            }

            if ($bestCandidate && $bestDijkstra) {
                return ['connector' => $bestCandidate, 'dijkstra' => $bestDijkstra];
            }

            // 2. Fallback tanpa connector_key: hanya boleh digunakan bila lantai berikutnya
            //    benar-benar memiliki titik dengan tipe yang sama (misalnya lift → lift).
            //    Ini mencegah pemilihan lift di lantai ini ketika lantai berikutnya tidak ada lift.
            if ($nextSameTypeCandidates->isEmpty()) {
                // Lantai berikutnya tidak memiliki tipe konektor ini, lewati ke tipe alternatif.
                continue;
            }

            foreach ($matchingFloorCandidates as $candidate) {
                $dijkstra = $this->floorDijkstra($floor, $currentPoint?->id, $candidate->id);
                if ($dijkstra && ! empty($dijkstra['path'])) {
                    if ($bestDijkstra === null || $dijkstra['distance'] < $bestDijkstra['distance']) {
                        $bestCandidate = $candidate;
                        $bestDijkstra = $dijkstra;
                    }
                }
            }

            if ($bestCandidate && $bestDijkstra) {
                return ['connector' => $bestCandidate, 'dijkstra' => $bestDijkstra];
            }
        }

        // Fallback mutlak: coba titik lift/stair apa pun yang terhubung ke lantai berikutnya
        foreach ($floorPoints->whereIn('type', ['lift', 'stair']) as $candidate) {
            // Pastikan lantai berikutnya memiliki titik dengan tipe atau connector_key yang cocok
            $nextHasMatch = $nextFloorPoints->contains(function ($p) use ($candidate) {
                return $p->type === $candidate->type
                    || ($candidate->connector_key && $p->connector_key === $candidate->connector_key);
            });

            if (! $nextHasMatch) {
                continue;
            }

            $dijkstra = $this->floorDijkstra($floor, $currentPoint?->id, $candidate->id);
            if ($dijkstra && ! empty($dijkstra['path'])) {
                return ['connector' => $candidate, 'dijkstra' => $dijkstra];
            }
        }

        // Fallback terakhir tanpa pengecekan lantai berikutnya (edge case)
        foreach ($floorPoints->whereIn('type', ['lift', 'stair']) as $candidate) {
            $dijkstra = $this->floorDijkstra($floor, $currentPoint?->id, $candidate->id);
            if ($dijkstra && ! empty($dijkstra['path'])) {
                return ['connector' => $candidate, 'dijkstra' => $dijkstra];
            }
        }

        return ['connector' => null, 'dijkstra' => null];
    }

    /**
     * Cari titik kedatangan di lantai berikutnya berdasarkan titik keberangkatan dari lantai sebelumnya.
     */
    private function findArrivalPoint($nextFloor, $stairOut): ?FloorNavigationPoint
    {
        if (! $stairOut) {
            return $nextFloor->floorNavigationPoints->whereIn('type', ['lift', 'stair'])->first()
                ?: $nextFloor->floorNavigationPoints->first();
        }

        $nextPoints = $nextFloor->floorNavigationPoints;

        // 1. Cocokkan connector_key dan tipe yang sama
        if ($stairOut->connector_key) {
            $exactMatch = $nextPoints->first(function ($p) use ($stairOut) {
                return $p->connector_key === $stairOut->connector_key && $p->type === $stairOut->type;
            });
            if ($exactMatch) {
                return $exactMatch;
            }

            // 2. Cocokkan connector_key
            $keyMatch = $nextPoints->firstWhere('connector_key', $stairOut->connector_key);
            if ($keyMatch) {
                return $keyMatch;
            }
        }

        // 3. Cocokkan tipe yang sama
        $typeMatch = $nextPoints->firstWhere('type', $stairOut->type);
        if ($typeMatch) {
            return $typeMatch;
        }

        // 4. Fallback ke tipe vertikal lain
        return $nextPoints->whereIn('type', ['lift', 'stair'])->first() ?: $nextPoints->first();
    }

    /**
     * Helper perhitungan Dijkstra pada satu lantai.
     * Mengembalikan jalur Dijkstra dan total jarak, atau null jika rute tidak ditemukan / titik tidak valid.
     */
    private function floorDijkstra($floor, $startPointId, $targetPointId): ?array
    {
        if (! $floor || ! $startPointId || ! $targetPointId) {
            return null;
        }

        $points = $floor->floorNavigationPoints;
        if (! $points || $points->isEmpty()) {
            return null;
        }

        $pStart = $points->firstWhere('id', (int) $startPointId);
        $pTarget = $points->firstWhere('id', (int) $targetPointId);

        if (! $pStart || ! $pTarget) {
            return null;
        }

        if ((int) $startPointId === (int) $targetPointId) {
            return [
                'path' => [
                    [
                        'id' => $pStart->id,
                        'name' => $pStart->name,
                        'type' => $pStart->type,
                        'floor_id' => $pStart->floor_id,
                        'position_x' => (float) $pStart->position_x,
                        'position_y' => (float) $pStart->position_y,
                        'connector_key' => $pStart->connector_key,
                    ],
                ],
                'distance' => 0.0,
            ];
        }

        $paths = $floor->floorNavigationPaths;
        if (! $paths || $paths->isEmpty()) {
            return null;
        }

        $graph = [];
        foreach ($points as $p) {
            $graph[$p->id] = [];
        }
        foreach ($paths as $p) {
            $dist = (float) ($p->distance ?: 1);
            $graph[$p->from_point_id][] = ['point_id' => (int) $p->to_point_id, 'distance' => $dist];
            $graph[$p->to_point_id][] = ['point_id' => (int) $p->from_point_id, 'distance' => $dist];
        }

        $result = $this->runDijkstra($graph, (int) $startPointId, (int) $targetPointId);

        if (! $result || empty($result['path'])) {
            return null;
        }

        $pathPoints = collect($result['path'])->map(function ($id) use ($points) {
            $pt = $points->firstWhere('id', $id);
            if (! $pt) {
                return null;
            }

            return [
                'id' => $pt->id,
                'name' => $pt->name,
                'type' => $pt->type,
                'floor_id' => $pt->floor_id,
                'position_x' => (float) $pt->position_x,
                'position_y' => (float) $pt->position_y,
                'connector_key' => $pt->connector_key,
            ];
        })->filter()->values()->all();

        return [
            'path' => $pathPoints,
            'distance' => round($result['distance'], 2),
        ];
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

        if (! isset($distances[$start])) {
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
                    ! $visited[$pointId] &&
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
            ! isset($distances[$target]) ||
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
