<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\CampusArea;
use App\Models\Floor;
use App\Models\FloorNavigationPath;
use App\Models\FloorNavigationPoint;
use App\Models\Location;
use App\Models\NavigationPath;
use App\Models\NavigationPoint;
use App\Models\Room;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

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

        $areas = CampusArea::query()
            ->where('status', true)
            ->where('name', 'like', "%{$keyword}%")
            ->with(['location'])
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
                'area_id' => null,
                'area_name' => null,
                'area_type' => null,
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
                'area_id' => null,
                'area_name' => null,
                'area_type' => null,
            ];
        }

        foreach ($areas as $area) {
            $results[] = [
                'type' => 'area',
                'id' => $area->id,
                'name' => $area->name,
                'code' => null,
                'location_id' => $area->location_id,
                'location_name' => $area->location?->name,
                'building_id' => null,
                'building_name' => null,
                'floor_id' => null,
                'floor_name' => null,
                'room_id' => null,
                'room_name' => null,
                'area_id' => $area->id,
                'area_name' => $area->name,
                'area_type' => $area->type,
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

        if (! in_array($type, ['building', 'room', 'area'])) {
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
        | PREVIEW AREA KAMPUS
        |--------------------------------------------------------------------------
        */
        if ($type === 'area') {
            $area = CampusArea::with('location')
                ->where('status', true)
                ->find($id);

            if (! $area) {
                return response()->json([
                    'message' => 'Area kampus tidak ditemukan.',
                ], 404);
            }

            return response()->json([
                'type' => 'area',

                'location' => [
                    'id' => $area->location?->id,
                    'name' => $area->location?->name,
                ],

                'area' => [
                    'id' => $area->id,
                    'name' => $area->name,
                    'type' => $area->type,
                    'description' => $area->description,
                    'position_x' => (float) $area->position_x,
                    'position_y' => (float) $area->position_y,
                    'width' => (float) $area->width,
                    'height' => (float) $area->height,
                    'rotation' => (float) $area->rotation,
                ],
            ]);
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

        if (! in_array($type, ['building', 'room', 'area'])) {
            return response()->json([
                'message' => 'Target navigasi tidak valid.',
            ], 422);
        }

        if (! $id) {
            return response()->json([
                'message' => 'Target navigasi tidak ditemukan.',
            ], 422);
        }

        if ($type === 'area') {
            $area = CampusArea::with('location')
                ->where('status', true)
                ->find($id);

            if (! $area) {
                return response()->json([
                    'message' => 'Area kampus tidak ditemukan.',
                ], 404);
            }

            $location = $area->location;

            return response()->json([
                'type' => 'area',
                'target' => [
                    'id' => $area->id,
                    'name' => $area->name,
                ],
                'location' => [
                    'id' => $location?->id,
                    'name' => $location?->name,
                    'latitude' => (float) ($location?->latitude ?? 0),
                    'longitude' => (float) ($location?->longitude ?? 0),
                    'radius' => (float) ($location?->radius ?? 0),
                ],
                'area' => [
                    'id' => $area->id,
                    'name' => $area->name,
                    'type' => $area->type,
                    'description' => $area->description,
                    'position_x' => (float) $area->position_x,
                    'position_y' => (float) $area->position_y,
                    'width' => (float) $area->width,
                    'height' => (float) $area->height,
                    'rotation' => (float) $area->rotation,
                ],
            ]);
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
    public function internalPath(Request $request): JsonResponse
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

            'start_floor_id' => [
                'nullable',
                'integer',
                'exists:floors,id',
            ],

            'start_room_id' => [
                'nullable',
                'integer',
                'exists:rooms,id',
            ],

            'target_type' => [
                'nullable',
                'in:building,area,campus_area,campus_exit,navigation_point',
            ],

            'target_building_id' => [
                'nullable',
                'integer',
                'exists:buildings,id',
            ],

            'target_campus_area_id' => [
                'nullable',
                'integer',
                'exists:campus_areas,id',
            ],

            'target_area_id' => [
                'nullable',
                'integer',
                'exists:campus_areas,id',
            ],

            'target_navigation_point_id' => [
                'nullable',
                'integer',
                'exists:navigation_points,id',
            ],

            'target_floor_id' => [
                'nullable',
                'integer',
                'exists:floors,id',
            ],

            'target_room_id' => [
                'nullable',
                'integer',
                'exists:rooms,id',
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

        $startFloorId = ! empty($validated['start_floor_id'])
            ? (int) $validated['start_floor_id']
            : null;

        $startRoomId = ! empty($validated['start_room_id'])
            ? (int) $validated['start_room_id']
            : null;

        $targetBuildingId = ! empty($validated['target_building_id'])
            ? (int) $validated['target_building_id']
            : null;

        $targetCampusAreaId = ! empty($validated['target_campus_area_id'])
            ? (int) $validated['target_campus_area_id']
            : (! empty($validated['target_area_id']) ? (int) $validated['target_area_id'] : null);

        $targetNavigationPointId = ! empty($validated['target_navigation_point_id'])
            ? (int) $validated['target_navigation_point_id']
            : null;

        $targetFloorId = ! empty($validated['target_floor_id'])
            ? (int) $validated['target_floor_id']
            : null;

        $targetRoomId = ! empty($validated['target_room_id'])
            ? (int) $validated['target_room_id']
            : null;

        if ($targetType === 'building' && ! $targetBuildingId) {
            return response()->json([
                'success' => false,
                'message' => 'Gedung tujuan belum dipilih.',
            ], 422);
        }

        if (in_array($targetType, ['area', 'campus_area']) && ! $targetCampusAreaId) {
            return response()->json([
                'success' => false,
                'message' => 'Area kampus tujuan belum dipilih.',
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

        if (in_array($targetType, ['area', 'campus_area'])) {
            $targetCampusArea =
                CampusArea::query()
                    ->where('id', $targetCampusAreaId)
                    ->where('location_id', $locationId)
                    ->where('status', true)
                    ->first();

            if (! $targetCampusArea) {
                return response()->json([
                    'success' => false,
                    'message' => 'Area kampus tujuan tidak berada pada lokasi kampus yang dipilih.',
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

            if ($startNavigationPointId) {
                $specificPoint = $points->firstWhere('id', $startNavigationPointId);
                if ($specificPoint) {
                    $startPoints = collect([$specificPoint]);
                }
            }

            if ($startPoints->isEmpty()) {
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

                if ($startPoints->count() > 1 && ($startFloorId || $startRoomId)) {
                    try {
                        $indoorExitRoute = $this->computeMultiFloorRoute(
                            buildingId: (int) $startBuildingId,
                            startFloorId: $startFloorId,
                            startRoomId: $startRoomId,
                            mode: 'to_exit',
                            preference: 'stair'
                        );

                        if (! empty($indoorExitRoute['exit_outdoor_point_id'])) {
                            $exitPt = $startPoints->firstWhere('id', (int) $indoorExitRoute['exit_outdoor_point_id']);
                            if ($exitPt) {
                                $startPoints = collect([$exitPt]);
                            }
                        }
                    } catch (\Throwable $e) {
                        // fallback jika gagal, tetap gunakan semua entrance
                    }
                }
            }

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
        } elseif (in_array($targetType, ['area', 'campus_area'])) {
            $areaX = (float) $targetCampusArea->position_x + ((float) ($targetCampusArea->width ?? 0) / 2);
            $areaY = (float) $targetCampusArea->position_y + ((float) ($targetCampusArea->height ?? 0) / 2);

            $nearestPoint = null;
            $nearestDist = INF;

            foreach ($points as $p) {
                $dx = (float) $p->position_x - $areaX;
                $dy = (float) $p->position_y - $areaY;
                $dist = sqrt(($dx * $dx) + ($dy * $dy));

                if ($dist < $nearestDist) {
                    $nearestDist = $dist;
                    $nearestPoint = $p;
                }
            }

            if (! $nearestPoint) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ditemukan titik navigasi terdekat menuju area kampus tujuan.',
                ], 422);
            }

            $targetPoints = collect([$nearestPoint]);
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

            // Jika gedung memiliki lebih dari 1 pintu masuk dan tujuan merupakan ruangan/lantai spesifik:
            // Filter hanya pintu outdoor yang pintu indoor-nya memiliki akses rute valid ke tujuan
            if ($targetPoints->count() > 1 && ($targetFloorId || $targetRoomId)) {
                $targetBuildingFloors = Floor::with(['floorNavigationPoints', 'floorNavigationPaths', 'rooms'])
                    ->where('building_id', $targetBuildingId)
                    ->orderBy('floor_number')
                    ->get();

                if ($targetBuildingFloors->isNotEmpty()) {
                    $startFloor = $targetBuildingFloors->first(function ($f) {
                        return $f->floorNavigationPoints->contains('type', 'building_entrance');
                    }) ?: $targetBuildingFloors->first();

                    $targetFloor = $targetFloorId
                        ? $targetBuildingFloors->firstWhere('id', $targetFloorId)
                        : ($targetRoomId
                            ? $targetBuildingFloors->first(fn ($f) => $f->rooms->contains('id', $targetRoomId))
                            : $targetBuildingFloors->last());

                    if (! $targetFloor) {
                        $targetFloor = $startFloor;
                    }

                    $tPoint = null;
                    if ($targetRoomId) {
                        $tPoint = $targetFloor->floorNavigationPoints->firstWhere('room_id', $targetRoomId);
                        if (! $tPoint) {
                            $roomObj = $targetFloor->rooms->firstWhere('id', $targetRoomId);
                            if ($roomObj) {
                                $tPoint = $targetFloor->floorNavigationPoints->first(function ($p) use ($roomObj) {
                                    return $p->type === 'room_door' && (str_contains(strtolower($p->name), strtolower($roomObj->room_number ?? '')) || str_contains(strtolower($p->name), strtolower($roomObj->name ?? '')));
                                });
                            }
                        }
                    }

                    $validOutdoorCandidates = $targetPoints->filter(function ($outdoorPt) use ($targetFloor, $targetBuildingFloors, $tPoint) {
                        // Search for the indoor entrance point linked to this outdoor door across ALL floors
                        $indoorPt = null;
                        $matchedFloor = null;

                        foreach ($targetBuildingFloors as $floor) {
                            $pt = $floor->floorNavigationPoints->firstWhere('outdoor_point_id', $outdoorPt->id);
                            if ($pt) {
                                $indoorPt = $pt;
                                $matchedFloor = $floor;
                                break;
                            }
                        }

                        // Fallback: match via keyword in name across ALL floors
                        if (! $indoorPt) {
                            $outName = strtolower($outdoorPt->name);
                            $isOutdoorMain = str_contains($outName, 'utama') || str_contains($outName, 'depan') || str_contains($outName, 'lobby') || str_contains($outName, 'masuk');
                            foreach ($targetBuildingFloors as $floor) {
                                $pt = $floor->floorNavigationPoints->first(function ($p) use ($outName, $isOutdoorMain) {
                                    if ($p->type !== 'building_entrance') {
                                        return false;
                                    }
                                    $inName = strtolower($p->name);
                                    if ($isOutdoorMain && (str_contains($inName, 'kiri') || str_contains($inName, 'kanan') || str_contains($inName, 'samping') || str_contains($inName, 'belakang') || str_contains($inName, 'darurat'))) {
                                        return false;
                                    }
                                    if ($isOutdoorMain && (str_contains($inName, 'utama') || str_contains($inName, 'masuk') || str_contains($inName, 'depan') || str_contains($inName, 'lobby'))) {
                                        return true;
                                    }
                                    foreach (['kanan', 'kiri', 'utama', 'depan', 'belakang', 'barat', 'timur', 'utara', 'selatan', 'lobby', 'side'] as $kw) {
                                        if (str_contains($outName, $kw) && str_contains($inName, $kw)) {
                                            return true;
                                        }
                                    }

                                    return false;
                                });
                                if ($pt) {
                                    $indoorPt = $pt;
                                    $matchedFloor = $floor;
                                    break;
                                }
                            }
                        }

                        // If no indoor entrance point is linked to this outdoor door, it is NOT a valid entry
                        if (! $indoorPt) {
                            return false;
                        }

                        return $this->isEntranceConnectedToTarget(
                            $indoorPt,
                            $matchedFloor,
                            $targetFloor,
                            $targetBuildingFloors,
                            $tPoint
                        );
                    })->values();

                    if ($validOutdoorCandidates->isNotEmpty()) {
                        $targetPoints = $validOutdoorCandidates;
                    }
                }
            }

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
        | CEK APAKAH START DAN TARGET BERADA DI GEDUNG / AREA YANG SAMA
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

        if (in_array($targetType, ['area', 'campus_area']) && $startType === 'area') {
            if ($startCampusAreaId && (int) $startCampusAreaId === (int) $targetCampusAreaId) {
                return response()->json([
                    'success' => true,
                    'same_area' => true,
                    'message' => 'Posisi awal dan tujuan berada di area yang sama.',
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
            'target_area' => (in_array($targetType, ['area', 'campus_area']) && isset($targetCampusArea) && $targetCampusArea)
                ? [
                    'id' => $targetCampusArea->id,
                    'name' => $targetCampusArea->name,
                ]
                : null,
            'total_distance' => round($bestResult['distance'], 2),
            'segments' => $segments,
            'path' => $pathPoints,
            'target_entrance_point' => ! empty($pathPoints) ? end($pathPoints) : null,
            'target_entrance_point_id' => ! empty($pathPoints) ? end($pathPoints)['id'] : null,
            'start_entrance_point' => ! empty($pathPoints) ? $pathPoints[0] : null,
            'start_entrance_point_id' => ! empty($pathPoints) ? $pathPoints[0]['id'] : null,
            'indoor_route' => (function () use ($targetType, $targetBuildingId, $targetFloorId, $targetRoomId, $pathPoints, $request) {
                if ($targetType !== 'building' || ! $targetBuildingId || (! $targetRoomId && ! $targetFloorId)) {
                    return null;
                }
                $targetEntranceId = ! empty($pathPoints) ? end($pathPoints)['id'] : null;
                if (! $targetEntranceId) {
                    return null;
                }
                $res = $this->computeMultiFloorRoute(
                    $targetBuildingId,
                    null,
                    null,
                    null,
                    $targetFloorId,
                    $targetRoomId,
                    null,
                    $targetEntranceId,
                    'to_room',
                    $request->input('preference', 'lift')
                );

                return ! empty($res['success']) ? $res : null;
            })(),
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

        $result = $this->computeMultiFloorRoute(
            (int) $validated['building_id'],
            ! empty($validated['start_floor_id']) ? (int) $validated['start_floor_id'] : null,
            ! empty($validated['start_room_id']) ? (int) $validated['start_room_id'] : null,
            ! empty($validated['start_point_id']) ? (int) $validated['start_point_id'] : null,
            ! empty($validated['target_floor_id']) ? (int) $validated['target_floor_id'] : null,
            ! empty($validated['target_room_id']) ? (int) $validated['target_room_id'] : null,
            ! empty($validated['target_point_id']) ? (int) $validated['target_point_id'] : null,
            ! empty($validated['outdoor_point_id']) ? (int) $validated['outdoor_point_id'] : null,
            $validated['mode'] ?? 'auto',
            $validated['preference'] ?? 'lift'
        );

        return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
    }

    /**
     * Menghitung jalur navigasi multi-lantai dalam gedung (reusable core logic).
     */
    public function computeMultiFloorRoute(
        int $buildingId,
        ?int $startFloorId = null,
        ?int $startRoomId = null,
        ?int $startPointId = null,
        ?int $targetFloorId = null,
        ?int $targetRoomId = null,
        ?int $targetPointId = null,
        ?int $outdoorPointId = null,
        string $mode = 'auto',
        string $preference = 'lift'
    ): array {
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
            return [
                'success' => false,
                'message' => 'Gedung tidak memiliki data denah lantai.',
            ];
        }

        $allFloors = $building->floors->sortBy('floor_number')->values();

        // 1. Tentukan Start Floor & Target Floor
        $outdoorFloor = $outdoorPointId ? $allFloors->first(fn ($f) => $f->floorNavigationPoints->contains('outdoor_point_id', $outdoorPointId)) : null;
        if ($outdoorPointId && ! $outdoorFloor) {
            $outdoorPtObj = NavigationPoint::find($outdoorPointId);
            if ($outdoorPtObj) {
                $outName = strtolower($outdoorPtObj->name);
                foreach ($allFloors as $fl) {
                    $matchedPt = $fl->floorNavigationPoints->first(function ($p) use ($outName) {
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
                    if ($matchedPt) {
                        $outdoorFloor = $fl;
                        break;
                    }
                }
            }
        }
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

        // 2. Tentukan Titik Tujuan pada Target Floor
        $targetPoint = null;
        if ($mode === 'to_exit') {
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

        // 3. Tentukan Titik Awal pada Start Floor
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

        $doorSwitched = false;
        $originalDoorName = null;
        $switchedDoorName = null;

        if (! $startPoint) {
            if ($outdoorPointId) {
                // 1. Cari pertama pada lantai start
                $candidate = $startFloor->floorNavigationPoints->firstWhere('outdoor_point_id', $outdoorPointId);

                // 2. Jika belum ditemukan di startFloor, cari di seluruh lantai gedung

                // 2. Jika belum ditemukan di startFloor, cari di seluruh lantai gedung
                if (! $candidate) {
                    foreach ($allFloors as $fl) {
                        $pt = $fl->floorNavigationPoints->firstWhere('outdoor_point_id', $outdoorPointId);
                        if ($pt) {
                            $candidate = $pt;
                            $startFloor = $fl;
                            break;
                        }
                    }
                }

                // 3. Fallback pencocokan kata kunci nama pintu outdoor vs indoor
                if (! $candidate) {
                    foreach ($allFloors as $fl) {
                        $pt = $fl->floorNavigationPoints->firstWhere('outdoor_point_id', $outdoorPointId);
                        if ($pt) {
                            $candidate = $pt;
                            $startFloor = $fl;
                            break;
                        }
                    }
                }

                // 3. Fallback pencocokan kata kunci nama pintu outdoor vs indoor di semua lantai
                if (! $candidate) {
                    $outdoorPt = NavigationPoint::find($outdoorPointId);
                    if ($outdoorPt) {
                        $outName = strtolower($outdoorPt->name);
                        $isOutdoorMain = str_contains($outName, 'utama') || str_contains($outName, 'depan') || str_contains($outName, 'lobby') || str_contains($outName, 'masuk');

                        foreach ($allFloors as $fl) {
                            $pt = $fl->floorNavigationPoints->first(function ($p) use ($outName, $isOutdoorMain) {
                                if ($p->type !== 'building_entrance') {
                                    return false;
                                }
                                $inName = strtolower($p->name);

                                // Jika pintu outdoor utama, hindari mencocokkan ke pintu samping/kiri/kanan/belakang
                                if ($isOutdoorMain && (str_contains($inName, 'kiri') || str_contains($inName, 'kanan') || str_contains($inName, 'samping') || str_contains($inName, 'belakang') || str_contains($inName, 'darurat'))) {
                                    return false;
                                }

                                if ($isOutdoorMain && (str_contains($inName, 'utama') || str_contains($inName, 'masuk') || str_contains($inName, 'depan') || str_contains($inName, 'lobby'))) {
                                    return true;
                                }

                                foreach (['kanan', 'kiri', 'utama', 'depan', 'belakang', 'barat', 'timur', 'utara', 'selatan', 'lobby', 'side'] as $kw) {
                                    if (str_contains($outName, $kw) && str_contains($inName, $kw)) {
                                        return true;
                                    }
                                }

                                return false;
                            });

                            if ($pt) {
                                $candidate = $pt;
                                $startFloor = $fl;
                                break;
                            }
                        }
                    }
                }

                if ($candidate) {
                    // PENGUNCIAN TITIK AWAL (LOCKED):
                    // Pintu masuk gedung yang dicapai saat navigasi outdoor MUTLAK menjadi titik awal
                    // navigasi indoor. Pintu ini tidak boleh ditukar/di-override ke pintu lain!
                    $startPoint = $candidate;
                }
            }

            if (! $startPoint) {
                $allEntrances = $startFloor->floorNavigationPoints->where('type', 'building_entrance');
                if ($allEntrances->isNotEmpty()) {
                    // Prioritaskan pintu utama jika tidak ada pintu spesifik dari outdoor
                    $mainEntrances = $allEntrances->filter(function ($p) {
                        $inName = strtolower($p->name);

                        return ! (str_contains($inName, 'kiri') || str_contains($inName, 'kanan') || str_contains($inName, 'samping') || str_contains($inName, 'belakang') || str_contains($inName, 'darurat'));
                    });

                    $candidatesToResolve = $mainEntrances->isNotEmpty() ? $mainEntrances : $allEntrances;

                    $startPoint = $this->resolveSmartEntrancePoint(
                        $candidatesToResolve,
                        $startFloor,
                        $targetFloor,
                        $allFloors,
                        $targetPoint,
                        $preference
                    );
                }
            }

            if (! $startPoint) {
                $namedEntrances = $startFloor->floorNavigationPoints->filter(function ($p) {
                    $name = strtolower($p->name);

                    return str_contains($name, 'masuk') || str_contains($name, 'entrance') || str_contains($name, 'lobby') || str_contains($name, 'pintu masuk');
                });
                if ($namedEntrances->isNotEmpty()) {
                    $startPoint = $this->resolveSmartEntrancePoint(
                        $namedEntrances,
                        $startFloor,
                        $targetFloor,
                        $allFloors,
                        $targetPoint,
                        $preference
                    ) ?: $namedEntrances->first();
                }
            }

            if (! $startPoint) {
                $startPoint = $startFloor->floorNavigationPoints->sortByDesc('position_y')->first();
            }
        }

        $stages = [];
        $totalRouteDistance = 0;

        // KASUS A: LANTAI YANG SAMA
        if ($startFloor->id === $targetFloor->id) {
            $dijkstra = $this->floorDijkstra($startFloor, $startPoint?->id, $targetPoint?->id);
            if (! $dijkstra || empty($dijkstra['path'])) {
                return [
                    'success' => false,
                    'message' => 'Tidak ditemukan jalur indoor yang menghubungkan titik awal dan tujuan pada Lantai '.($startFloor->floor_number ?? '').'.',
                ];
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

            $routeFloors = $allFloors->filter(function ($f) use ($startNum, $targetNum) {
                $num = (int) ($f->floor_number ?? 1);

                return $num >= min($startNum, $targetNum) && $num <= max($startNum, $targetNum);
            })->values();

            if (! $isAscending) {
                $routeFloors = $routeFloors->sortByDesc('floor_number')->values();
            }

            $bestRoute = $this->findBestMultiFloorRoute(
                $routeFloors,
                $startPoint,
                $targetPoint,
                $preference,
                $targetRoomId,
                $mode
            );

            if (! $bestRoute || empty($bestRoute['stages'])) {
                return [
                    'success' => false,
                    'message' => 'Tidak ditemukan jalur indoor yang menghubungkan titik awal dan tujuan antar lantai pada gedung ini.',
                ];
            }

            $stages = $bestRoute['stages'];
            $totalRouteDistance = $bestRoute['total_distance'];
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

        $exitOutdoorPointId = null;
        if ($mode === 'to_exit' && $targetPoint) {
            $outdoorEntrances = NavigationPoint::query()
                ->where('building_id', $building->id)
                ->where('type', 'building_entrance')
                ->get();

            $inName = strtolower($targetPoint->name ?? '');
            if ($outdoorEntrances->isNotEmpty() && $inName !== '') {
                $matchedByKeyword = $outdoorEntrances->first(function ($p) use ($inName) {
                    $outName = strtolower($p->name ?? '');
                    foreach (['kanan', 'kiri', 'utama', 'depan', 'belakang', 'barat', 'timur', 'utara', 'selatan', 'lobby', 'side'] as $kw) {
                        if (str_contains($inName, $kw) && str_contains($outName, $kw)) {
                            return true;
                        }
                    }

                    return false;
                });
                if ($matchedByKeyword) {
                    $exitOutdoorPointId = $matchedByKeyword->id;
                }
            }

            if (! $exitOutdoorPointId && $targetPoint->outdoor_point_id) {
                $exitOutdoorPointId = (int) $targetPoint->outdoor_point_id;
            }

            if (! $exitOutdoorPointId && $outdoorEntrances->isNotEmpty()) {
                $exitOutdoorPointId = $outdoorEntrances->first()->id;
            }
        }

        return [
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
            'door_switched' => $doorSwitched,
            'original_door_name' => $originalDoorName,
            'switched_door_name' => $switchedDoorName,
            'exit_point' => ($mode === 'to_exit' && $targetPoint) ? [
                'id' => $targetPoint->id,
                'name' => $targetPoint->name,
                'outdoor_point_id' => $exitOutdoorPointId,
            ] : null,
            'exit_outdoor_point_id' => $exitOutdoorPointId,
            'total_distance' => round($totalRouteDistance, 2),
            'total_stages' => count($stages),
            'stages' => $stages,
        ];
    }

    /**
     * Cari rute navigasi multi-lantai terbaik dari startPoint menuju targetPoint.
     * Mengutamakan konektor vertikal direct/menerus (same shaft) yang cepat dan bebas transfer lorong.
     * Menghindari combinatorial recursive explosion untuk menjaga performa (< 5ms) dan konsumsi memori rendah.
     *
     * @param  Collection  $routeFloors  Urutan lantai dari start ke target
     * @param  FloorNavigationPoint|null  $startPoint  Titik awal navigasi
     * @param  FloorNavigationPoint|null  $targetPoint  Titik tujuan akhir
     * @param  string  $preference  Preferensi transit ('lift'|'stair')
     * @param  int|null  $targetRoomId  ID ruangan tujuan jika ada
     * @param  string  $mode  Mode navigasi ('to_room'|'to_exit'|'auto')
     * @return array{total_distance: float, stages: array<int, array<string, mixed>>, has_walk_transfer: bool}|null
     */
    private function findBestMultiFloorRoute(
        $routeFloors,
        $startPoint,
        $targetPoint,
        string $preference = 'lift',
        ?int $targetRoomId = null,
        string $mode = 'auto'
    ): ?array {
        $floorCount = $routeFloors->count();
        if ($floorCount < 2 || ! $startPoint || ! $targetPoint) {
            return null;
        }

        $startFloor = $routeFloors[0];
        $targetFloor = $routeFloors[$floorCount - 1];

        $startNum = (int) ($startFloor->floor_number ?? 1);
        $targetNum = (int) ($targetFloor->floor_number ?? 1);
        $isAscending = $startNum <= $targetNum;
        $directionWord = $isAscending ? 'naik' : 'turun';

        $targetRoom = $targetRoomId ? $targetFloor->rooms->firstWhere('id', $targetRoomId) : null;
        $targetLabel = $targetRoom
            ? ($targetRoom->room_number ? $targetRoom->room_number.' - '.$targetRoom->name : $targetRoom->name)
            : ($targetPoint ? $targetPoint->name : ($mode === 'to_exit' ? 'Pintu Keluar Gedung' : 'Ruangan Tujuan'));

        $completeRoutes = [];

        // Ambil konektor awal di startFloor
        $startConnectors = $startFloor->floorNavigationPoints->whereIn('type', ['lift', 'stair']);

        // 1. EVALUASI JALUR MENERUS (Direct Shaft) HANYA UNTUK KONEKTOR SESUAI PREFERENSI TERLEBIH DAHULU
        $preferredConnectors = $startConnectors->where('type', $preference);
        foreach ($preferredConnectors as $startCand) {
            $dStart = $this->floorDijkstra($startFloor, $startPoint?->id, $startCand->id);
            if (! $dStart || empty($dStart['path'])) {
                continue;
            }

            $startLabel = $startPoint ? $startPoint->name : 'Pintu Masuk';
            $connectorTypeName = ($startCand->type === 'lift') ? 'Lift' : 'Tangga';
            $stairLabel = $startCand->name ?: $connectorTypeName;
            $nextFloor = $routeFloors[1];

            $firstStage = [
                'floor_id' => $startFloor->id,
                'floor_number' => $startFloor->floor_number,
                'floor_name' => $startFloor->name ?: 'Lantai '.$startFloor->floor_number,
                'panorama' => $startFloor->panorama,
                'boundary' => $startFloor->boundary,
                'stage_type' => 'start_floor',
                'connector_type' => $startCand->type,
                'title' => 'Lantai '.$startFloor->floor_number.': Menuju '.$stairLabel,
                'instruction' => 'Dari '.$startLabel.', ikuti denah menuju '.$stairLabel.' untuk '.$directionWord.' ke Lantai '.$nextFloor->floor_number.'.',
                'same_stair_skip' => false,
                'start_point' => $startPoint,
                'target_point' => $startCand,
                'path' => $dStart['path'],
                'distance' => $dStart['distance'],
            ];

            $currCand = $startCand;
            $stages = [$firstStage];
            $totalDist = $dStart['distance'];
            $isContinuousSuccess = true;

            for ($fIdx = 1; $fIdx < $floorCount - 1; $fIdx++) {
                $fl = $routeFloors[$fIdx];
                $prevFl = $routeFloors[$fIdx - 1];
                $nextFl = $routeFloors[$fIdx + 1];

                $arrivalPt = $this->findArrivalPoint($fl, $currCand);
                if (! $arrivalPt) {
                    $isContinuousSuccess = false;
                    break;
                }

                $candidates = $fl->floorNavigationPoints->whereIn('type', ['lift', 'stair']);
                $directCand = $candidates->first(function ($c) use ($arrivalPt, $nextFl) {
                    $stairDist = 0;
                    if ($arrivalPt && $c) {
                        $dx = (float) $arrivalPt->position_x - (float) $c->position_x;
                        $dy = (float) $arrivalPt->position_y - (float) $c->position_y;
                        $stairDist = sqrt(($dx * $dx) + ($dy * $dy));
                    }
                    $isSameType = ($arrivalPt && $c && $arrivalPt->type === $c->type);
                    $isClose = ($arrivalPt->id === $c->id || ($arrivalPt->connector_key && $c->connector_key === $arrivalPt->connector_key && $stairDist < 60) || ($isSameType && $stairDist < 40));
                    if (! $isClose) {
                        return false;
                    }

                    // Direct connector harus benar-benar memiliki titik sambungan kedatangan valid di lantai berikutnya
                    return (bool) $this->findArrivalPoint($nextFl, $c);
                });

                if (! $directCand) {
                    $isContinuousSuccess = false;
                    break;
                }

                $cTypeName = ($directCand->type === 'lift') ? 'Lift' : 'Tangga';

                $stages[] = [
                    'floor_id' => $fl->id,
                    'floor_number' => $fl->floor_number,
                    'floor_name' => $fl->name ?: 'Lantai '.$fl->floor_number,
                    'panorama' => $fl->panorama,
                    'boundary' => $fl->boundary,
                    'stage_type' => 'transfer_floor_direct',
                    'connector_type' => $directCand->type ?: 'stair',
                    'title' => 'Lantai '.$fl->floor_number.': '.$cTypeName.' Menerus',
                    'instruction' => 'Posisi '.$cTypeName.' dari Lantai '.$prevFl->floor_number.' ke Lantai '.$nextFl->floor_number.' terhubung langsung. Anda dapat langsung '.$directionWord.' menuju Lantai '.$nextFl->floor_number.' menggunakan '.$cTypeName.' ini.',
                    'same_stair_skip' => true,
                    'start_point' => $arrivalPt,
                    'target_point' => $directCand,
                    'path' => [
                        [
                            'id' => $arrivalPt->id,
                            'name' => $arrivalPt->name,
                            'type' => $arrivalPt->type,
                            'position_x' => (float) $arrivalPt->position_x,
                            'position_y' => (float) $arrivalPt->position_y,
                        ],
                    ],
                    'distance' => 0,
                ];

                $currCand = $directCand;
            }

            if ($isContinuousSuccess) {
                $arrivalTarget = $this->findArrivalPoint($targetFloor, $currCand);
                if ($arrivalTarget) {
                    $dTarget = $this->floorDijkstra($targetFloor, $arrivalTarget->id, $targetPoint->id);
                    if ($dTarget && ! empty($dTarget['path'])) {
                        $arrivalConnectorName = $arrivalTarget->name ?: ($arrivalTarget->type === 'lift' ? 'Lift' : 'Tangga');
                        $stages[] = [
                            'floor_id' => $targetFloor->id,
                            'floor_number' => $targetFloor->floor_number,
                            'floor_name' => $targetFloor->name ?: 'Lantai '.$targetFloor->floor_number,
                            'panorama' => $targetFloor->panorama,
                            'boundary' => $targetFloor->boundary,
                            'stage_type' => 'target_floor',
                            'connector_type' => $arrivalTarget->type ?: 'stair',
                            'title' => 'Lantai '.$targetFloor->floor_number.': Menuju '.$targetLabel,
                            'instruction' => 'Tiba di Lantai '.$targetFloor->floor_number.' via '.$arrivalConnectorName.', ikuti denah menuju '.$targetLabel.'.',
                            'same_stair_skip' => false,
                            'start_point' => $arrivalTarget,
                            'target_point' => $targetPoint,
                            'path' => $dTarget['path'],
                            'distance' => $dTarget['distance'],
                        ];

                        $completeRoutes[] = [
                            'total_distance' => round($totalDist + $dTarget['distance'], 2),
                            'stages' => $stages,
                            'has_walk_transfer' => false,
                        ];
                    }
                }
            }
        }

        // 2. JIKA TIDAK ADA JALUR MENERUS, CARI JALUR DENGAN TRANSFER LORONG (DEPTH-BOUNDED)
        if (empty($completeRoutes)) {
            $search = function (int $fIdx, $currPt, array $stages, float $totalDist, bool $hasWalkTransfer) use (&$search, &$completeRoutes, $routeFloors, $floorCount, $targetPoint, $directionWord, $targetLabel, $preference) {
                if (count($completeRoutes) >= 5) {
                    return;
                }

                $floor = $routeFloors[$fIdx];
                $isFirst = ($fIdx === 0);
                $isLast = ($fIdx === $floorCount - 1);
                $nextFloor = ! $isLast ? $routeFloors[$fIdx + 1] : null;
                $prevFloor = ! $isFirst ? $routeFloors[$fIdx - 1] : null;

                if ($isLast) {
                    $d = $this->floorDijkstra($floor, $currPt?->id, $targetPoint?->id);
                    if ($d && ! empty($d['path'])) {
                        $arrivalConnectorName = $currPt ? $currPt->name : ($currPt?->type === 'lift' ? 'Lift' : 'Tangga');
                        $finalStage = [
                            'floor_id' => $floor->id,
                            'floor_number' => $floor->floor_number,
                            'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                            'panorama' => $floor->panorama,
                            'boundary' => $floor->boundary,
                            'stage_type' => 'target_floor',
                            'connector_type' => $currPt?->type ?: 'stair',
                            'title' => 'Lantai '.$floor->floor_number.': Menuju '.$targetLabel,
                            'instruction' => 'Tiba di Lantai '.$floor->floor_number.' via '.$arrivalConnectorName.', ikuti denah menuju '.$targetLabel.'.',
                            'same_stair_skip' => false,
                            'start_point' => $currPt,
                            'target_point' => $targetPoint,
                            'path' => $d['path'],
                            'distance' => $d['distance'],
                        ];

                        $completeRoutes[] = [
                            'total_distance' => round($totalDist + $d['distance'], 2),
                            'stages' => array_merge($stages, [$finalStage]),
                            'has_walk_transfer' => $hasWalkTransfer,
                        ];
                    }

                    return;
                }

                $candidates = $floor->floorNavigationPoints->whereIn('type', ['lift', 'stair']);

                if ($isFirst) {
                    // Filter konektor di lantai pertama yang terhubung ke lantai berikutnya
                    $validStartCands = $candidates->filter(function ($c) use ($nextFloor) {
                        return (bool) $this->findArrivalPoint($nextFloor, $c);
                    });

                    if ($validStartCands->isEmpty()) {
                        $validStartCands = $candidates;
                    }

                    // Urutkan sesuai preferensi pengguna
                    $validStartCands = $validStartCands->sortBy(function ($c) use ($preference) {
                        return ($c->type === $preference) ? 0 : 1;
                    });

                    foreach ($validStartCands as $cand) {
                        $d = $this->floorDijkstra($floor, $currPt?->id, $cand->id);
                        if (! $d || empty($d['path'])) {
                            continue;
                        }
                        $connectorTypeName = ($cand->type === 'lift') ? 'Lift' : 'Tangga';
                        $stairLabel = $cand->name ?: $connectorTypeName;
                        $stage = [
                            'floor_id' => $floor->id,
                            'floor_number' => $floor->floor_number,
                            'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                            'panorama' => $floor->panorama,
                            'boundary' => $floor->boundary,
                            'stage_type' => 'start_floor',
                            'connector_type' => $cand->type,
                            'title' => 'Lantai '.$floor->floor_number.': Menuju '.$stairLabel,
                            'instruction' => 'Dari '.($currPt ? $currPt->name : 'Pintu Masuk').', ikuti denah menuju '.$stairLabel.' untuk '.$directionWord.' ke Lantai '.$nextFloor->floor_number.'.',
                            'same_stair_skip' => false,
                            'start_point' => $currPt,
                            'target_point' => $cand,
                            'path' => $d['path'],
                            'distance' => $d['distance'],
                        ];

                        $arrivalNext = $this->findArrivalPoint($nextFloor, $cand);
                        if ($arrivalNext) {
                            $search($fIdx + 1, $arrivalNext, array_merge($stages, [$stage]), $totalDist + $d['distance'], $hasWalkTransfer);
                        }
                    }
                } else {
                    $directCand = $candidates->first(function ($c) use ($currPt, $nextFloor) {
                        $stairDist = 0;
                        if ($currPt && $c) {
                            $dx = (float) $currPt->position_x - (float) $c->position_x;
                            $dy = (float) $currPt->position_y - (float) $c->position_y;
                            $stairDist = sqrt(($dx * $dx) + ($dy * $dy));
                        }
                        $isSameType = ($currPt && $c && $currPt->type === $c->type);
                        $isClose = ($currPt && ($currPt->id === $c->id || ($currPt->connector_key && $c->connector_key === $currPt->connector_key && $stairDist < 60) || ($isSameType && $stairDist < 40)));
                        if (! $isClose) {
                            return false;
                        }

                        return (bool) $this->findArrivalPoint($nextFloor, $c);
                    });

                    if ($directCand) {
                        $cTypeName = ($directCand->type === 'lift') ? 'Lift' : 'Tangga';
                        $stage = [
                            'floor_id' => $floor->id,
                            'floor_number' => $floor->floor_number,
                            'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                            'panorama' => $floor->panorama,
                            'boundary' => $floor->boundary,
                            'stage_type' => 'transfer_floor_direct',
                            'connector_type' => $directCand->type ?: 'stair',
                            'title' => 'Lantai '.$floor->floor_number.': '.$cTypeName.' Menerus',
                            'instruction' => 'Posisi '.$cTypeName.' dari Lantai '.$prevFloor->floor_number.' ke Lantai '.$nextFloor->floor_number.' terhubung langsung. Anda dapat langsung '.$directionWord.' menuju Lantai '.$nextFloor->floor_number.' menggunakan '.$cTypeName.' ini.',
                            'same_stair_skip' => true,
                            'start_point' => $currPt,
                            'target_point' => $directCand,
                            'path' => [
                                [
                                    'id' => $currPt->id,
                                    'name' => $currPt->name,
                                    'type' => $currPt->type,
                                    'position_x' => (float) $currPt->position_x,
                                    'position_y' => (float) $currPt->position_y,
                                ],
                            ],
                            'distance' => 0,
                        ];

                        $arrivalNext = $this->findArrivalPoint($nextFloor, $directCand);
                        if ($arrivalNext) {
                            $search($fIdx + 1, $arrivalNext, array_merge($stages, [$stage]), $totalDist, $hasWalkTransfer);
                        }
                    } else {
                        // Tidak ada direct connector, cari konektor yang TERHUBUNG KE $nextFloor
                        $connectingCands = $candidates->filter(function ($c) use ($nextFloor) {
                            return (bool) $this->findArrivalPoint($nextFloor, $c);
                        });

                        if ($connectingCands->isEmpty()) {
                            $connectingCands = $candidates;
                        }

                        // Prioritaskan konektor yang sesuai dengan preferensi pengguna terlebih dahulu
                        $prefCands = $connectingCands->where('type', $preference);
                        $altCands = $connectingCands->where('type', '!=', $preference);

                        $bestAlt = null;
                        $bestAltDist = INF;
                        $bestAltD = null;

                        foreach ($prefCands as $cand) {
                            $d = $this->floorDijkstra($floor, $currPt?->id, $cand->id);
                            if ($d && ! empty($d['path']) && $d['distance'] < $bestAltDist) {
                                $bestAlt = $cand;
                                $bestAltDist = $d['distance'];
                                $bestAltD = $d;
                            }
                        }

                        if (! $bestAlt) {
                            foreach ($altCands as $cand) {
                                $d = $this->floorDijkstra($floor, $currPt?->id, $cand->id);
                                if ($d && ! empty($d['path']) && $d['distance'] < $bestAltDist) {
                                    $bestAlt = $cand;
                                    $bestAltDist = $d['distance'];
                                    $bestAltD = $d;
                                }
                            }
                        }

                        if ($bestAlt && $bestAltD) {
                            $cTypeName = ($bestAlt->type === 'lift') ? 'Lift' : 'Tangga';
                            $stairLabel = $bestAlt->name ?: $cTypeName;
                            $arrivalLabel = $currPt ? ($currPt->name ?: ($currPt->type === 'lift' ? 'Lift' : 'Tangga')) : $cTypeName;

                            $stage = [
                                'floor_id' => $floor->id,
                                'floor_number' => $floor->floor_number,
                                'floor_name' => $floor->name ?: 'Lantai '.$floor->floor_number,
                                'panorama' => $floor->panorama,
                                'boundary' => $floor->boundary,
                                'stage_type' => 'transfer_floor_walk',
                                'connector_type' => $bestAlt->type ?: 'stair',
                                'title' => 'Lantai '.$floor->floor_number.': Berpindah '.$cTypeName,
                                'instruction' => 'Tiba di Lantai '.$floor->floor_number.' via '.$arrivalLabel.', telusuri lorong menuju '.$stairLabel.' untuk '.$directionWord.' ke Lantai '.$nextFloor->floor_number.'.',
                                'same_stair_skip' => false,
                                'start_point' => $currPt,
                                'target_point' => $bestAlt,
                                'path' => $bestAltD['path'],
                                'distance' => $bestAltD['distance'],
                            ];

                            $arrivalNext = $this->findArrivalPoint($nextFloor, $bestAlt);
                            if ($arrivalNext) {
                                $search($fIdx + 1, $arrivalNext, array_merge($stages, [$stage]), $totalDist + $bestAltD['distance'], true);
                            }
                        }
                    }
                }
            };

            $search(0, $startPoint, [], 0, false);
        }

        if (empty($completeRoutes)) {
            return null;
        }

        // Urutkan rute kandidat berdasarkan:
        // 1. Preferensi transit (lift vs stair)
        // 2. Prioritas rute menerus tanpa transfer lorong di lantai antara
        // 3. Total jarak rute terpendek
        usort($completeRoutes, function ($a, $b) use ($preference) {
            $aPref = 0;
            foreach ($a['stages'] as $s) {
                if (($s['connector_type'] ?? null) === $preference) {
                    $aPref++;
                }
            }
            $bPref = 0;
            foreach ($b['stages'] as $s) {
                if (($s['connector_type'] ?? null) === $preference) {
                    $bPref++;
                }
            }

            if ($aPref !== $bPref) {
                return $bPref <=> $aPref;
            }

            if ($a['has_walk_transfer'] !== $b['has_walk_transfer']) {
                return $a['has_walk_transfer'] ? 1 : -1;
            }

            return $a['total_distance'] <=> $b['total_distance'];
        });

        $winning = $completeRoutes[0];

        // Hydrate HANYA rute pemenang dengan rooms, all_points, paths
        foreach ($winning['stages'] as &$st) {
            $fl = $routeFloors->firstWhere('id', $st['floor_id']);
            if ($fl) {
                $st['rooms'] = $fl->rooms;
                $st['all_points'] = $fl->floorNavigationPoints;
                $st['paths'] = $fl->floorNavigationPaths;
            }
        }

        return $winning;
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
     * Cek apakah titik pintu masuk memiliki jalur Dijkstra yang valid menuju target:
     * - Pada lantai yang sama: terhubung langsung ke targetPoint.
     * - Pada beda lantai: terhubung ke titik konektor vertikal (lift/tangga) di lantai start.
     *
     * @param  mixed  $entrancePoint  Objek FloorNavigationPoint
     * @param  mixed  $startFloor  Lantai awal (objek Floor)
     * @param  mixed  $targetFloor  Lantai tujuan (objek Floor)
     * @param  Collection  $allFloors  Semua lantai gedung terurut
     * @param  mixed  $targetPoint  Titik tujuan akhir (FloorNavigationPoint|null)
     * @param  string  $preference  Preferensi transit ('lift'|'stair')
     */
    private function isEntranceConnectedToTarget(
        $entrancePoint,
        $startFloor,
        $targetFloor,
        $allFloors,
        $targetPoint,
        string $preference = 'lift'
    ): bool {
        if (! $entrancePoint || ! $startFloor || ! $targetFloor) {
            return false;
        }

        $isSameFloor = (int) $startFloor->id === (int) $targetFloor->id;

        if ($isSameFloor) {
            if (! $targetPoint) {
                return true;
            }

            $dijkstra = $this->floorDijkstra($startFloor, $entrancePoint->id, $targetPoint->id);

            return (bool) ($dijkstra && ! empty($dijkstra['path']));
        }

        $startNum = (int) ($startFloor->floor_number ?? 1);
        $targetNum = (int) ($targetFloor->floor_number ?? 1);
        $isAscending = $startNum <= $targetNum;

        $routeFloors = $allFloors->filter(function ($f) use ($startNum, $targetNum) {
            $num = (int) ($f->floor_number ?? 1);

            return $num >= min($startNum, $targetNum) && $num <= max($startNum, $targetNum);
        })->values();

        if (! $isAscending) {
            $routeFloors = $routeFloors->sortByDesc('floor_number')->values();
        }

        $nextFloor = $routeFloors->count() > 1 ? $routeFloors[1] : null;
        if (! $nextFloor) {
            return true;
        }

        if (! $targetPoint) {
            $result = $this->findVerticalConnector($startFloor, $nextFloor, $entrancePoint, $preference);

            return (bool) ($result['connector'] && $result['dijkstra'] && ! empty($result['dijkstra']['path']));
        }

        $bestRoute = $this->findBestMultiFloorRoute($routeFloors, $entrancePoint, $targetPoint, $preference);

        return (bool) ($bestRoute && ! empty($bestRoute['stages']));
    }

    /**
     * Pilih pintu masuk terbaik dari sekumpulan kandidat building_entrance.
     *
     * Validasi dilakukan dengan Dijkstra:
     * - Jika start dan target berada di lantai yang SAMA: pastikan ada jalur langsung.
     * - Jika beda lantai: pastikan ada jalur dari pintu ke stair/lift di lantai start.
     *
     * Jika $referencePoint diberikan, utamakan pintu valid yang posisinya paling DEKAT
     * ke $referencePoint (kasus berpindah dari pintu asal yang buntu ke pintu lain terdekat).
     * Jika tidak, pilih pintu valid dengan jarak rute Dijkstra terpendek.
     *
     * @param  Collection  $candidates  Koleksi FloorNavigationPoint (building_entrance)
     * @param  mixed  $startFloor  Lantai awal (objek Floor)
     * @param  mixed  $targetFloor  Lantai tujuan (objek Floor)
     * @param  Collection  $allFloors  Semua lantai gedung terurut
     * @param  mixed  $targetPoint  Titik tujuan akhir (FloorNavigationPoint|null)
     * @param  string  $preference  Preferensi transit ('lift'|'stair')
     * @param  mixed  $referencePoint  Titik referensi pembanding (FloorNavigationPoint|null)
     * @return mixed FloorNavigationPoint|null
     */
    private function resolveSmartEntrancePoint(
        $candidates,
        $startFloor,
        $targetFloor,
        $allFloors,
        $targetPoint,
        string $preference = 'lift',
        $referencePoint = null
    ) {
        $validCandidates = collect();

        foreach ($candidates as $candidate) {
            if ($this->isEntranceConnectedToTarget($candidate, $startFloor, $targetFloor, $allFloors, $targetPoint, $preference)) {
                $validCandidates->push($candidate);
            }
        }

        if ($validCandidates->isNotEmpty()) {
            if ($referencePoint) {
                // Pilih pintu valid yang posisinya paling dekat ke referencePoint
                $refX = (float) $referencePoint->position_x;
                $refY = (float) $referencePoint->position_y;

                return $validCandidates->sortBy(function ($p) use ($refX, $refY) {
                    $dx = (float) $p->position_x - $refX;
                    $dy = (float) $p->position_y - $refY;

                    return sqrt($dx * $dx + $dy * $dy);
                })->first();
            } else {
                // Pilih pintu valid dengan jarak rute Dijkstra terpendek
                return $validCandidates->sortBy(function ($p) use ($startFloor, $targetFloor, $allFloors, $targetPoint, $preference) {
                    if ((int) $startFloor->id === (int) $targetFloor->id) {
                        if ($targetPoint) {
                            $dijkstra = $this->floorDijkstra($startFloor, $p->id, $targetPoint->id);

                            return $dijkstra ? $dijkstra['distance'] : INF;
                        }

                        return 0;
                    } else {
                        $startNum = (int) ($startFloor->floor_number ?? 1);
                        $targetNum = (int) ($targetFloor->floor_number ?? 1);
                        $isAscending = $startNum <= $targetNum;

                        $routeFloors = $allFloors->filter(function ($f) use ($startNum, $targetNum) {
                            $num = (int) ($f->floor_number ?? 1);

                            return $num >= min($startNum, $targetNum) && $num <= max($startNum, $targetNum);
                        })->values();

                        if (! $isAscending) {
                            $routeFloors = $routeFloors->sortByDesc('floor_number')->values();
                        }

                        if ($routeFloors->count() > 1 && $targetPoint) {
                            $route = $this->findBestMultiFloorRoute($routeFloors, $p, $targetPoint, $preference);

                            return $route ? $route['total_distance'] : INF;
                        }

                        return 0;
                    }
                })->first();
            }
        }

        // Fallback Euclidean jika tidak ada satupun pintu yang valid
        if ($referencePoint && $candidates->isNotEmpty()) {
            $refX = (float) $referencePoint->position_x;
            $refY = (float) $referencePoint->position_y;

            return $candidates->sortBy(function ($p) use ($refX, $refY) {
                $dx = (float) $p->position_x - $refX;
                $dy = (float) $p->position_y - $refY;

                return sqrt($dx * $dx + $dy * $dy);
            })->first();
        }

        if ($targetPoint && $candidates->isNotEmpty()) {
            return $candidates->sortBy(function ($p) use ($targetPoint) {
                $dx = (float) $p->position_x - (float) $targetPoint->position_x;
                $dy = (float) $p->position_y - (float) $targetPoint->position_y;

                return sqrt($dx * $dx + $dy * $dy);
            })->first();
        }

        return $candidates->first();
    }

    /**
     * Cari titik kedatangan di lantai berikutnya berdasarkan titik keberangkatan dari lantai sebelumnya.
     * Mencocokkan connector_key dan tipe yang sama persis, atau poros koordinat fisik vertikal (X, Y berdekatan).
     * Jika tidak ada yang cocok, mengembalikan null agar tidak menyambung ke sembarang tangga di lantai lain.
     */
    private function findArrivalPoint($nextFloor, $stairOut): ?FloorNavigationPoint
    {
        if (! $stairOut || ! $nextFloor) {
            return null;
        }

        $nextPoints = $nextFloor->floorNavigationPoints;
        if (! $nextPoints || $nextPoints->isEmpty()) {
            return null;
        }

        // 1. Cocokkan connector_key dan tipe yang sama persis
        if ($stairOut->connector_key) {
            $exactMatch = $nextPoints->first(function ($p) use ($stairOut) {
                return $p->connector_key === $stairOut->connector_key && $p->type === $stairOut->type;
            });
            if ($exactMatch) {
                return $exactMatch;
            }

            // Cocokkan connector_key yang sama untuk jenis vertikal (lift / stair)
            $keyMatch = $nextPoints->first(function ($p) use ($stairOut) {
                return $p->connector_key === $stairOut->connector_key && in_array($p->type, ['lift', 'stair']);
            });
            if ($keyMatch) {
                return $keyMatch;
            }

            // Jika connector_key ada tetapi tidak ditemukan pada lantai berikutnya,
            // berarti tangga/lift segmen ini memang tidak berlanjut ke lantai berikutnya.
            return null;
        }

        // 2. Jika connector_key kosong, cocokkan poros koordinat fisik vertikal (X, Y berdekatan dan tipe sama)
        $candidates = $nextPoints->where('type', $stairOut->type);
        $closestPhysical = null;
        $closestDist = INF;

        foreach ($candidates as $cand) {
            $dx = (float) $cand->position_x - (float) $stairOut->position_x;
            $dy = (float) $cand->position_y - (float) $stairOut->position_y;
            $dist = sqrt(($dx * $dx) + ($dy * $dy));
            if ($dist < $closestDist) {
                $closestDist = $dist;
                $closestPhysical = $cand;
            }
        }

        // Ambang batas toleransi poros fisik vertikal adalah 60 px
        if ($closestPhysical && $closestDist < 60) {
            return $closestPhysical;
        }

        return null;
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
