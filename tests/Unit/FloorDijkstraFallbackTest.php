<?php

namespace Tests\Unit;

use App\Http\Controllers\SiberMapController;
use ReflectionMethod;

test('floorDijkstra mengembalikan jalur valid dan jarak dijkstra ketika rute terhubung dalam graf', function () {
    $controller = new SiberMapController();
    $reflection = new ReflectionMethod(SiberMapController::class, 'floorDijkstra');
    $reflection->setAccessible(true);

    // Titik A (1) ke B (2) dengan jarak bobot 12.5 meter
    $points = collect([
        (object) ['id' => 1, 'name' => 'Titik A', 'type' => 'corridor', 'floor_id' => 10, 'position_x' => 100, 'position_y' => 100, 'connector_key' => null],
        (object) ['id' => 2, 'name' => 'Titik B', 'type' => 'room_door', 'floor_id' => 10, 'position_x' => 200, 'position_y' => 200, 'connector_key' => null],
    ]);

    $paths = collect([
        (object) ['from_point_id' => 1, 'to_point_id' => 2, 'distance' => 12.5],
    ]);

    $dummyFloor = (object) [
        'id' => 10,
        'floorNavigationPoints' => $points,
        'floorNavigationPaths' => $paths,
    ];

    $result = $reflection->invoke($controller, $dummyFloor, 1, 2);

    expect($result)->not->toBeNull();
    expect($result['distance'])->toBe(12.5);
    expect($result['path'])->toHaveCount(2);
    expect($result['path'][0]['id'])->toBe(1);
    expect($result['path'][1]['id'])->toBe(2);
});

test('floorDijkstra mengembalikan null ketika titik valid tetapi graf tidak terhubung (tidak ada fallback garis lurus)', function () {
    $controller = new SiberMapController();
    $reflection = new ReflectionMethod(SiberMapController::class, 'floorDijkstra');
    $reflection->setAccessible(true);

    // Titik A (1) di posisi (100, 100) dan Titik C (3) di posisi (400, 400)
    // Jarak euclidean garis lurus adalah sqrt((300)^2 + (300)^2) * 0.1 = ~42.43
    // Namun TIDAK ADA jalur yang menghubungkan titik 1 dan 3
    $points = collect([
        (object) ['id' => 1, 'name' => 'Titik A', 'type' => 'corridor', 'floor_id' => 10, 'position_x' => 100, 'position_y' => 100, 'connector_key' => null],
        (object) ['id' => 2, 'name' => 'Titik B', 'type' => 'corridor', 'floor_id' => 10, 'position_x' => 200, 'position_y' => 200, 'connector_key' => null],
        (object) ['id' => 3, 'name' => 'Titik C', 'type' => 'room_door', 'floor_id' => 10, 'position_x' => 400, 'position_y' => 400, 'connector_key' => null],
    ]);

    // Jalur hanya ada antara 1 dan 2. Titik 3 terisolasi.
    $paths = collect([
        (object) ['from_point_id' => 1, 'to_point_id' => 2, 'distance' => 10.0],
    ]);

    $dummyFloor = (object) [
        'id' => 10,
        'floorNavigationPoints' => $points,
        'floorNavigationPaths' => $paths,
    ];

    $result = $reflection->invoke($controller, $dummyFloor, 1, 3);

    // Harus mengembalikan null, BUKAN array 2 titik dengan jarak garis lurus 42.43!
    expect($result)->toBeNull();
});

test('floorDijkstra mengembalikan null ketika titik awal atau tujuan tidak valid', function () {
    $controller = new SiberMapController();
    $reflection = new ReflectionMethod(SiberMapController::class, 'floorDijkstra');
    $reflection->setAccessible(true);

    $points = collect([
        (object) ['id' => 1, 'name' => 'Titik A', 'type' => 'corridor', 'floor_id' => 10, 'position_x' => 100, 'position_y' => 100, 'connector_key' => null],
    ]);

    $dummyFloor = (object) [
        'id' => 10,
        'floorNavigationPoints' => $points,
        'floorNavigationPaths' => collect([]),
    ];

    // Titik target 999 tidak ada di koleksi titik lantai
    $result = $reflection->invoke($controller, $dummyFloor, 1, 999);
    expect($result)->toBeNull();

    // Titik awal 888 tidak ada di koleksi titik lantai
    $result2 = $reflection->invoke($controller, $dummyFloor, 888, 1);
    expect($result2)->toBeNull();

    // Param null
    $result3 = $reflection->invoke($controller, $dummyFloor, null, 1);
    expect($result3)->toBeNull();
});

test('floorDijkstra mengembalikan titik tunggal dengan jarak 0 ketika titik awal sama dengan tujuan', function () {
    $controller = new SiberMapController();
    $reflection = new ReflectionMethod(SiberMapController::class, 'floorDijkstra');
    $reflection->setAccessible(true);

    $points = collect([
        (object) ['id' => 5, 'name' => 'Titik Pintu Ruangan', 'type' => 'room_door', 'floor_id' => 10, 'position_x' => 150, 'position_y' => 250, 'connector_key' => null],
    ]);

    $dummyFloor = (object) [
        'id' => 10,
        'floorNavigationPoints' => $points,
        'floorNavigationPaths' => collect([]),
    ];

    $result = $reflection->invoke($controller, $dummyFloor, 5, 5);

    expect($result)->not->toBeNull();
    expect($result['distance'])->toBe(0.0);
    expect($result['path'])->toHaveCount(1);
    expect($result['path'][0]['id'])->toBe(5);
});
