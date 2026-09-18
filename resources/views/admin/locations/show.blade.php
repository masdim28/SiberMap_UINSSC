<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        {{ $location->name }} - SiberMap UINSSC
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


    <style>

        /*
        |--------------------------------------------------------------------------
        | AREA DENAH
        |--------------------------------------------------------------------------
        */

        #campus-map-wrapper {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            background: #f3f4f6;
            border-radius: 12px;
            padding: 20px;
        }


        /*
        |--------------------------------------------------------------------------
        | CANVAS LOGICAL
        |--------------------------------------------------------------------------
        */

        #campus-map {

            position: relative;

            width: 100%;

            aspect-ratio: 1000 / 600;

            min-width: 700px;

            background-color: #ffffff;

            border: 2px solid #cbd5e1;

            border-radius: 12px;

            overflow: hidden;

            /*
            Grid denah
            */

            background-image:
                linear-gradient(
                    #e5e7eb 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    #e5e7eb 1px,
                    transparent 1px
                );

            background-size:
                40px 40px;

            user-select: none;

        }


        /*
        |--------------------------------------------------------------------------
        | GEDUNG
        |--------------------------------------------------------------------------
        */

        .building-item {

            position: absolute;

            background: #4f46e5;

            color: white;

            border: 3px solid #3730a3;

            border-radius: 10px;

            display: flex;

            align-items: center;

            justify-content: center;

            text-align: center;

            font-size: 14px;

            font-weight: 700;

            cursor: move;

            box-shadow:
                0 5px 10px rgba(0, 0, 0, 0.15);

            transition:
                box-shadow 0.15s,
                border-color 0.15s;

            z-index: 20;

        }


        /*
        |--------------------------------------------------------------------------
        | GEDUNG TERPILIH
        |--------------------------------------------------------------------------
        */

        .building-item.selected {

            border-color: #f59e0b;

            box-shadow:
                0 0 0 3px rgba(245, 158, 11, 0.3),
                0 8px 15px rgba(0, 0, 0, 0.2);

            z-index: 30;

        }


        /*
        |--------------------------------------------------------------------------
        | HANDLE RESIZE
        |--------------------------------------------------------------------------
        */

        .resize-handle {

            position: absolute;

            width: 14px;

            height: 14px;

            right: -7px;

            bottom: -7px;

            background: #f59e0b;

            border: 2px solid white;

            border-radius: 50%;

            cursor: nwse-resize;

        }


        /*
        |--------------------------------------------------------------------------
        | LABEL DENAH
        |--------------------------------------------------------------------------
        */

        .map-label {

            position: absolute;

            top: 15px;

            left: 15px;

            z-index: 50;

            pointer-events: none;

        }


        /*
        |--------------------------------------------------------------------------
        | TOOLBAR
        |--------------------------------------------------------------------------
        */

        .map-toolbar {

            display: flex;

            flex-wrap: wrap;

            align-items: center;

            gap: 10px;

            margin-bottom: 15px;

        }


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        #save-message {

            display: none;

        }


        #save-message.show {

            display: block;

        }

    </style>

</head>


<body class="bg-gray-100">


<div class="min-h-screen">


    {{-- ========================================================= --}}
    {{-- HEADER --}}
    {{-- ========================================================= --}}

    <header class="bg-white border-b">

        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">

                        {{ $location->name }}

                    </h1>

                    <p class="text-sm text-gray-500 mt-1">

                        Detail lokasi kampus SiberMap UINSSC

                    </p>

                </div>


                <div class="flex gap-3">

                    <a
                        href="{{ route('locations.index') }}"
                        class="px-4 py-2 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition"
                    >

                        ← Kembali

                    </a>


                    <a
                        href="{{ route('locations.edit', $location) }}"
                        class="px-4 py-2 bg-yellow-500 text-white font-semibold rounded-lg hover:bg-yellow-600 transition"
                    >

                        Edit Lokasi

                    </a>

                </div>

            </div>

        </div>

    </header>


    {{-- ========================================================= --}}
    {{-- MAIN --}}
    {{-- ========================================================= --}}

    <main class="max-w-7xl mx-auto px-6 py-8">


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-lg">

                {{ session('success') }}

            </div>

        @endif


        {{-- ========================================================= --}}
        {{-- INFORMASI LOKASI --}}
        {{-- ========================================================= --}}

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">


            {{-- INFORMASI --}}

            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border">

                <div class="p-6">

                    <div class="flex items-center justify-between mb-6">

                        <div>

                            <h2 class="text-lg font-bold text-gray-800">

                                Informasi Lokasi Kampus

                            </h2>

                            <p class="text-sm text-gray-500 mt-1">

                                Informasi dasar lokasi kampus

                            </p>

                        </div>


                        @if($location->status)

                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">

                                Aktif

                            </span>

                        @else

                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">

                                Tidak Aktif

                            </span>

                        @endif

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                        <div>

                            <p class="text-xs font-semibold text-gray-500 uppercase">

                                Nama Lokasi

                            </p>

                            <p class="text-gray-800 font-semibold mt-1">

                                {{ $location->name }}

                            </p>

                        </div>


                        <div>

                            <p class="text-xs font-semibold text-gray-500 uppercase">

                                Radius Wilayah

                            </p>

                            <p class="text-gray-800 font-semibold mt-1">

                                {{ number_format($location->radius) }} meter

                            </p>

                        </div>


                        <div>

                            <p class="text-xs font-semibold text-gray-500 uppercase">

                                Latitude

                            </p>

                            <p class="text-gray-800 font-mono mt-1">

                                {{ $location->latitude }}

                            </p>

                        </div>


                        <div>

                            <p class="text-xs font-semibold text-gray-500 uppercase">

                                Longitude

                            </p>

                            <p class="text-gray-800 font-mono mt-1">

                                {{ $location->longitude }}

                            </p>

                        </div>

                    </div>


                    @if($location->description)

                        <div class="mt-6 pt-6 border-t">

                            <p class="text-xs font-semibold text-gray-500 uppercase">

                                Deskripsi

                            </p>

                            <p class="text-gray-700 mt-2 leading-relaxed">

                                {{ $location->description }}

                            </p>

                        </div>

                    @endif

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- STATISTIK --}}
            {{-- ================================================= --}}

            <div class="bg-white rounded-xl shadow-sm border">

                <div class="p-6">

                    <h2 class="text-lg font-bold text-gray-800">

                        Statistik

                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-6">

                        Data objek pada lokasi ini

                    </p>


                    <div class="flex items-center justify-between py-4 border-b">

                        <div>

                            <p class="text-sm text-gray-500">

                                Gedung

                            </p>

                            <p class="text-2xl font-bold text-gray-800">

                                {{ $location->buildings->count() }}

                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center">

                            <span class="text-xl">

                                🏢

                            </span>

                        </div>

                    </div>


                    <div class="flex items-center justify-between py-4 border-b">

                        <div>

                            <p class="text-sm text-gray-500">

                                Lantai

                            </p>

                            <p class="text-2xl font-bold text-gray-800">

                                {{ $location->buildings->sum(function ($building) {
                                    return $building->floors->count();
                                }) }}

                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">

                            <span class="text-xl">

                                🏬

                            </span>

                        </div>

                    </div>


                    <div class="flex items-center justify-between py-4">

                        <div>

                            <p class="text-sm text-gray-500">

                                Ruangan

                            </p>

                            <p class="text-2xl font-bold text-gray-800">

                                {{ $location->buildings->sum(function ($building) {
                                    return $building->floors->sum(function ($floor) {
                                        return $floor->rooms->count();
                                    });
                                }) }}

                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">

                            <span class="text-xl">

                                🚪

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- DENAH KAMPUS --}}
        {{-- ========================================================= --}}

        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">


            {{-- HEADER DENAH --}}

            <div class="p-6 border-b">

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>

                        <h2 class="text-xl font-bold text-gray-800">

                            Denah Kampus

                        </h2>

                        <p class="text-sm text-gray-500 mt-1">

                            Drag gedung untuk mengatur posisi.
                            Gunakan titik kuning pada sudut untuk mengubah ukuran.

                        </p>

                    </div>


                    <div class="map-toolbar mb-0">


                        {{-- TAMBAH GEDUNG --}}

                        <a
                            href="{{ route('buildings.create', ['location_id' => $location->id]) }}"
                            class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition"
                        >

                            + Tambah Gedung

                        </a>


                        {{-- SIMPAN POSISI --}}

                        <button
                            type="button"
                            id="save-positions"
                            class="px-5 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition"
                        >

                            💾 Simpan Posisi Denah

                        </button>

                    </div>

                </div>


                {{-- NOTIFIKASI SAVE --}}

                <div
                    id="save-message"
                    class="mt-4 px-4 py-3 rounded-lg text-sm font-semibold"
                ></div>

            </div>


            {{-- ================================================= --}}
            {{-- AREA CANVAS --}}
            {{-- ================================================= --}}

            <div class="p-6">

                <div id="campus-map-wrapper">

                    <div id="campus-map">


                        {{-- LABEL --}}

                        <div class="map-label">

                            <div class="bg-white px-4 py-2 rounded-lg shadow border">

                                <p class="text-xs text-gray-500">

                                    Denah

                                </p>

                                <p class="font-bold text-gray-800">

                                    {{ $location->name }}

                                </p>

                            </div>

                        </div>


                        {{-- GEDUNG --}}

                        @foreach($location->buildings as $building)

                            <div
                                class="building-item"
                                data-id="{{ $building->id }}"
                                data-x="{{ $building->position_x }}"
                                data-y="{{ $building->position_y }}"
                                data-width="{{ $building->width }}"
                                data-height="{{ $building->height }}"
                                style="
                                    left: {{ ($building->position_x / 1000) * 100 }}%;
                                    top: {{ ($building->position_y / 600) * 100 }}%;
                                    width: {{ ($building->width / 1000) * 100 }}%;
                                    height: {{ ($building->height / 600) * 100 }}%;
                                "
                            >

                                <span class="building-name">

                                    {{ $building->name }}

                                </span>


                                {{-- RESIZE HANDLE --}}

                                <span class="resize-handle"></span>

                            </div>

                        @endforeach


                        {{-- EMPTY STATE --}}

                        @if($location->buildings->count() === 0)

                            <div
                                class="absolute inset-0 flex items-center justify-center"
                                id="empty-denah"
                            >

                                <div class="text-center">

                                    <div class="text-5xl mb-4">

                                        🏢

                                    </div>

                                    <h3 class="text-lg font-bold text-gray-700">

                                        Belum Ada Gedung

                                    </h3>

                                    <p class="text-sm text-gray-500 mt-1">

                                        Tambahkan gedung untuk mulai membuat denah kampus.

                                    </p>

                                </div>

                            </div>

                        @endif


                    </div>

                </div>


                {{-- PETUNJUK --}}

                <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">


                    <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4">

                        <p class="font-semibold text-indigo-800">

                            🖱️ Geser Gedung

                        </p>

                        <p class="text-sm text-indigo-700 mt-1">

                            Klik dan tahan gedung kemudian geser ke posisi yang sesuai.

                        </p>

                    </div>


                    <div class="bg-yellow-50 border border-yellow-100 rounded-lg p-4">

                        <p class="font-semibold text-yellow-800">

                            ↔️ Ubah Ukuran

                        </p>

                        <p class="text-sm text-yellow-700 mt-1">

                            Geser titik kuning di pojok kanan bawah gedung.

                        </p>

                    </div>


                    <div class="bg-green-50 border border-green-100 rounded-lg p-4">

                        <p class="font-semibold text-green-800">

                            💾 Simpan

                        </p>

                        <p class="text-sm text-green-700 mt-1">

                            Klik "Simpan Posisi Denah" setelah selesai mengatur gedung.

                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- DAFTAR GEDUNG --}}
        {{-- ========================================================= --}}

        <div class="mt-8 bg-white rounded-xl shadow-sm border">


            <div class="p-6 border-b">

                <h2 class="text-xl font-bold text-gray-800">

                    Daftar Gedung

                </h2>

                <p class="text-sm text-gray-500 mt-1">

                    Gedung yang terdaftar pada lokasi kampus ini.

                </p>

            </div>


            @if($location->buildings->count() > 0)

                <div class="divide-y">

                    @foreach($location->buildings as $building)

                        <div class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                            <div>

                                <h3 class="font-bold text-gray-800">

                                    {{ $building->name }}

                                </h3>


                                @if($building->code)

                                    <p class="text-sm text-gray-500 mt-1">

                                        Kode: {{ $building->code }}

                                    </p>

                                @endif


                                <p class="text-sm text-gray-500 mt-1">

                                    {{ $building->floors->count() }} lantai

                                </p>

                            </div>


                            <div class="flex gap-2">

                                <a
                                    href="{{ route('buildings.show', $building) }}"
                                    class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg font-semibold hover:bg-indigo-200 transition"
                                >

                                    Lihat Gedung

                                </a>


                                <a
                                    href="{{ route('buildings.edit', $building) }}"
                                    class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg font-semibold hover:bg-yellow-200 transition"
                                >

                                    Edit

                                </a>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="p-8 text-center">

                    <p class="text-gray-500">

                        Belum ada gedung pada lokasi ini.

                    </p>

                </div>

            @endif

        </div>


    </main>

</div>


{{-- ============================================================= --}}
{{-- JAVASCRIPT DENAH --}}
{{-- ============================================================= --}}

<script>

    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI CANVAS
    |--------------------------------------------------------------------------
    */

    const CANVAS_WIDTH = 1000;

    const CANVAS_HEIGHT = 600;


    /*
    |--------------------------------------------------------------------------
    | ELEMENT
    |--------------------------------------------------------------------------
    */

    const canvas =
        document.getElementById('campus-map');

    const buildings =
        document.querySelectorAll('.building-item');

    const saveButton =
        document.getElementById('save-positions');

    const saveMessage =
        document.getElementById('save-message');


    /*
    |--------------------------------------------------------------------------
    | STATUS DRAG
    |--------------------------------------------------------------------------
    */

    let activeBuilding = null;

    let dragOffsetX = 0;

    let dragOffsetY = 0;


    /*
    |--------------------------------------------------------------------------
    | STATUS RESIZE
    |--------------------------------------------------------------------------
    */

    let resizingBuilding = null;

    let resizeStartX = 0;

    let resizeStartY = 0;

    let resizeStartWidth = 0;

    let resizeStartHeight = 0;


    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    function clamp(
        value,
        min,
        max
    ) {

        return Math.max(
            min,
            Math.min(value, max)
        );

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE STYLE GEDUNG
    |--------------------------------------------------------------------------
    */

    function updateBuildingStyle(building) {

        const x =
            parseFloat(building.dataset.x) || 0;

        const y =
            parseFloat(building.dataset.y) || 0;

        const width =
            parseFloat(building.dataset.width) || 150;

        const height =
            parseFloat(building.dataset.height) || 100;


        building.style.left =
            ((x / CANVAS_WIDTH) * 100) + '%';

        building.style.top =
            ((y / CANVAS_HEIGHT) * 100) + '%';

        building.style.width =
            ((width / CANVAS_WIDTH) * 100) + '%';

        building.style.height =
            ((height / CANVAS_HEIGHT) * 100) + '%';

    }


    /*
    |--------------------------------------------------------------------------
    | PILIH GEDUNG
    |--------------------------------------------------------------------------
    */

    buildings.forEach(function(building) {


        building.addEventListener(
            'pointerdown',
            function(event) {

                /*
                Jangan drag jika klik resize handle
                */

                if (
                    event.target.classList.contains(
                        'resize-handle'
                    )
                ) {

                    return;

                }


                event.preventDefault();


                /*
                Pilih gedung
                */

                buildings.forEach(function(item) {

                    item.classList.remove('selected');

                });


                building.classList.add('selected');


                /*
                Ambil posisi canvas
                */

                const canvasRect =
                    canvas.getBoundingClientRect();


                const buildingRect =
                    building.getBoundingClientRect();


                /*
                Skala canvas
                */

                const scaleX =
                    CANVAS_WIDTH /
                    canvasRect.width;

                const scaleY =
                    CANVAS_HEIGHT /
                    canvasRect.height;


                /*
                Offset mouse terhadap gedung
                */

                dragOffsetX =
                    (event.clientX - buildingRect.left)
                    * scaleX;

                dragOffsetY =
                    (event.clientY - buildingRect.top)
                    * scaleY;


                activeBuilding =
                    building;


                building.setPointerCapture(
                    event.pointerId
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | DRAGGING
        |--------------------------------------------------------------------------
        */

        building.addEventListener(
            'pointermove',
            function(event) {

                if (
                    activeBuilding !== building
                ) {

                    return;

                }


                const canvasRect =
                    canvas.getBoundingClientRect();


                const scaleX =
                    CANVAS_WIDTH /
                    canvasRect.width;

                const scaleY =
                    CANVAS_HEIGHT /
                    canvasRect.height;


                let newX =
                    (event.clientX - canvasRect.left)
                    * scaleX
                    - dragOffsetX;


                let newY =
                    (event.clientY - canvasRect.top)
                    * scaleY
                    - dragOffsetY;


                const width =
                    parseFloat(
                        building.dataset.width
                    ) || 150;


                const height =
                    parseFloat(
                        building.dataset.height
                    ) || 100;


                /*
                Batasi supaya tidak keluar canvas
                */

                newX =
                    clamp(
                        newX,
                        0,
                        CANVAS_WIDTH - width
                    );


                newY =
                    clamp(
                        newY,
                        0,
                        CANVAS_HEIGHT - height
                    );


                building.dataset.x =
                    newX.toFixed(2);

                building.dataset.y =
                    newY.toFixed(2);


                updateBuildingStyle(
                    building
                );

            }
        );


        /*
        |--------------------------------------------------------------------------
        | SELESAI DRAG
        |--------------------------------------------------------------------------
        */

        building.addEventListener(
            'pointerup',
            function() {

                if (
                    activeBuilding === building
                ) {

                    activeBuilding = null;

                }

            }
        );


        building.addEventListener(
            'pointercancel',
            function() {

                activeBuilding = null;

            }
        );


        /*
        |--------------------------------------------------------------------------
        | RESIZE START
        |--------------------------------------------------------------------------
        */

        const resizeHandle =
            building.querySelector(
                '.resize-handle'
            );


        if (resizeHandle) {

            resizeHandle.addEventListener(
                'pointerdown',
                function(event) {

                    event.preventDefault();

                    event.stopPropagation();


                    buildings.forEach(
                        function(item) {

                            item.classList.remove(
                                'selected'
                            );

                        }
                    );


                    building.classList.add(
                        'selected'
                    );


                    resizingBuilding =
                        building;


                    resizeStartX =
                        event.clientX;

                    resizeStartY =
                        event.clientY;


                    resizeStartWidth =
                        parseFloat(
                            building.dataset.width
                        ) || 150;


                    resizeStartHeight =
                        parseFloat(
                            building.dataset.height
                        ) || 100;


                    resizeHandle.setPointerCapture(
                        event.pointerId
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | RESIZE MOVE
            |--------------------------------------------------------------------------
            */

            resizeHandle.addEventListener(
                'pointermove',
                function(event) {

                    if (
                        resizingBuilding !== building
                    ) {

                        return;

                    }


                    const canvasRect =
                        canvas.getBoundingClientRect();


                    const scaleX =
                        CANVAS_WIDTH /
                        canvasRect.width;

                    const scaleY =
                        CANVAS_HEIGHT /
                        canvasRect.height;


                    const deltaX =
                        (
                            event.clientX
                            - resizeStartX
                        ) * scaleX;


                    const deltaY =
                        (
                            event.clientY
                            - resizeStartY
                        ) * scaleY;


                    let newWidth =
                        resizeStartWidth
                        + deltaX;


                    let newHeight =
                        resizeStartHeight
                        + deltaY;


                    /*
                    Ukuran minimum
                    */

                    newWidth =
                        Math.max(
                            50,
                            newWidth
                        );


                    newHeight =
                        Math.max(
                            50,
                            newHeight
                        );


                    /*
                    Ambil posisi
                    */

                    const x =
                        parseFloat(
                            building.dataset.x
                        ) || 0;

                    const y =
                        parseFloat(
                            building.dataset.y
                        ) || 0;


                    /*
                    Jangan keluar canvas
                    */

                    newWidth =
                        Math.min(
                            newWidth,
                            CANVAS_WIDTH - x
                        );


                    newHeight =
                        Math.min(
                            newHeight,
                            CANVAS_HEIGHT - y
                        );


                    building.dataset.width =
                        newWidth.toFixed(2);

                    building.dataset.height =
                        newHeight.toFixed(2);


                    updateBuildingStyle(
                        building
                    );

                }
            );


            /*
            |--------------------------------------------------------------------------
            | SELESAI RESIZE
            |--------------------------------------------------------------------------
            */

            resizeHandle.addEventListener(
                'pointerup',
                function() {

                    if (
                        resizingBuilding === building
                    ) {

                        resizingBuilding = null;

                    }

                }
            );


            resizeHandle.addEventListener(
                'pointercancel',
                function() {

                    resizingBuilding = null;

                }
            );

        }

    });


    /*
    |--------------------------------------------------------------------------
    | SIMPAN SEMUA POSISI
    |--------------------------------------------------------------------------
    */

    saveButton.addEventListener(
        'click',
        async function() {

            /*
            Disable tombol sementara
            */

            saveButton.disabled = true;

            saveButton.innerText =
                'Menyimpan...';


            /*
            Ambil semua gedung
            */

            const data = [];


            buildings.forEach(
                function(building) {

                    data.push({

                        id:
                            parseInt(
                                building.dataset.id
                            ),

                        position_x:
                            parseFloat(
                                building.dataset.x
                            ) || 0,

                        position_y:
                            parseFloat(
                                building.dataset.y
                            ) || 0,

                        width:
                            parseFloat(
                                building.dataset.width
                            ) || 150,

                        height:
                            parseFloat(
                                building.dataset.height
                            ) || 100,

                    });

                }
            );


            try {

                const response =
                    await fetch(
                        "{{ route('locations.buildings.positions', $location) }}",
                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute(
                                            'content'
                                        ),

                            },

                            body:
                                JSON.stringify({
                                    buildings: data
                                }),

                        }
                    );


                const result =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Gagal menyimpan posisi.'
                    );

                }


                /*
                Berhasil
                */

                saveMessage.className =
                    'mt-4 px-4 py-3 rounded-lg text-sm font-semibold bg-green-100 border border-green-300 text-green-700 show';


                saveMessage.innerText =
                    '✓ Posisi dan ukuran gedung berhasil disimpan.';


            } catch (error) {

                console.error(error);


                saveMessage.className =
                    'mt-4 px-4 py-3 rounded-lg text-sm font-semibold bg-red-100 border border-red-300 text-red-700 show';


                saveMessage.innerText =
                    '✕ Gagal menyimpan posisi gedung: '
                    + error.message;

            }


            /*
            Kembalikan tombol
            */

            saveButton.disabled = false;

            saveButton.innerText =
                '💾 Simpan Posisi Denah';


            /*
            Hilangkan pesan setelah beberapa detik
            */

            setTimeout(
                function() {

                    saveMessage.classList.remove(
                        'show'
                    );

                },
                4000
            );

        }
    );

</script>


</body>

</html>