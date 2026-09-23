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
        {{ $floor->name }} - SiberMap UINSSC
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Pannellum CDN -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"
    >

    <script
        src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"
    ></script>

    <style>

        #floor-map-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        #floor-map {
            position: relative;

            width: 1000px;
            height: 600px;

            min-width: 1000px;

            background-color: #f8fafc;

            background-image:
                linear-gradient(#e2e8f0 1px, transparent 1px),
                linear-gradient(90deg, #e2e8f0 1px, transparent 1px);

            background-size: 25px 25px;

            border: 2px solid #cbd5e1;

            border-radius: 12px;

            overflow: hidden;

            user-select: none;
        }


        /*
        |--------------------------------------------------------------------------
        | ROOM
        |--------------------------------------------------------------------------
        */

        .room-item {

            position: absolute;

            min-width: 50px;
            min-height: 50px;

            background: #eef2ff;

            border: 2px solid #6366f1;

            border-radius: 8px;

            cursor: move;

            display: flex;

            align-items: center;

            justify-content: center;

            text-align: center;

            padding: 8px;

            box-sizing: border-box;

            transition:
                box-shadow 0.15s,
                background-color 0.15s;

            touch-action: none;

        }


        .room-item:hover {

            background: #e0e7ff;

            box-shadow:
                0 4px 12px rgba(0, 0, 0, 0.12);

        }


        .room-item.selected {

            border-color: #312e81;

            background: #c7d2fe;

            box-shadow:
                0 0 0 3px rgba(99, 102, 241, 0.25);

            z-index: 20;

        }


        .room-content {

            pointer-events: none;

            width: 100%;

        }


        .room-number {

            font-size: 14px;

            font-weight: 800;

            color: #312e81;

        }


        .room-name {

            margin-top: 2px;

            font-size: 11px;

            color: #4b5563;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        /*
        |--------------------------------------------------------------------------
        | RESIZE HANDLE
        |--------------------------------------------------------------------------
        */

        .resize-handle {

            position: absolute;

            right: -1px;
            bottom: -1px;

            width: 14px;
            height: 14px;

            background: #f59e0b;

            border: 2px solid white;

            border-radius: 3px;

            cursor: nwse-resize;

            z-index: 30;

            touch-action: none;

        }


        /*
        |--------------------------------------------------------------------------
        | MAP LABEL
        |--------------------------------------------------------------------------
        */

        .map-title {

            position: absolute;

            left: 20px;

            top: 15px;

            color: #64748b;

            font-size: 13px;

            font-weight: 600;

            pointer-events: none;

        }

    </style>
</head>


<body class="bg-gray-100 min-h-screen">


    {{-- HEADER --}}
    <header class="bg-white border-b border-gray-200">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex items-center justify-between gap-4">

                <div>

                    <a
                        href="{{ route('buildings.show', $floor->building_id) }}"
                        class="text-sm text-indigo-600 hover:text-indigo-800"
                    >
                        ← Kembali ke Gedung
                    </a>


                    <h1 class="mt-2 text-2xl font-bold text-gray-800">

                        {{ $floor->name }}

                    </h1>


                    <p class="text-sm text-gray-500 mt-1">

                        {{ $floor->building->name }}

                        @if($floor->building->code)

                            — {{ $floor->building->code }}

                        @endif

                    </p>

                </div>


                <div class="flex gap-2">

                    <a
                        href="{{ route('rooms.create', ['floor_id' => $floor->id]) }}"
                        class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white text-sm font-bold rounded-lg shadow-sm hover:bg-indigo-700 transition"
                    >
                        + Tambah Ruangan
                    </a>

                </div>

            </div>

        </div>

    </header>



    {{-- CONTENT --}}
    <main class="max-w-7xl mx-auto px-6 py-8">


        {{-- SUCCESS --}}
        @if(session('success'))

            <div
                class="mb-6 rounded-lg bg-green-50 border border-green-200 px-5 py-4 text-green-800"
            >

                {{ session('success') }}

            </div>

        @endif



        {{-- ERROR --}}
        @if($errors->any())

            <div
                class="mb-6 rounded-lg bg-red-50 border border-red-200 px-5 py-4 text-red-800"
            >

                <ul class="list-disc list-inside">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        {{-- INFORMATION --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">


            <div class="bg-white rounded-xl shadow-sm p-5">

                <p class="text-sm text-gray-500">
                    Gedung
                </p>

                <p class="font-bold text-gray-800 mt-1">
                    {{ $floor->building->name }}
                </p>

            </div>


            <div class="bg-white rounded-xl shadow-sm p-5">

                <p class="text-sm text-gray-500">
                    Lantai
                </p>

                <p class="font-bold text-gray-800 mt-1">
                    {{ $floor->name }}
                </p>

            </div>


            <div class="bg-white rounded-xl shadow-sm p-5">

                <p class="text-sm text-gray-500">
                    Jumlah Ruangan
                </p>

                <p class="font-bold text-gray-800 mt-1">
                    {{ $floor->rooms->count() }}
                </p>

            </div>

        </div>



        {{-- Panorama 360° Lantai --}}
        <div class="mb-8 rounded-xl bg-white p-6 shadow-sm">

            <div class="mb-4 flex items-center justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Panorama 360° Lantai
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Panorama dari titik pandang utama lantai ini.
                    </p>
                </div>

                @if ($floor->panorama)
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Tersedia
                    </span>
                @else
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                        Belum tersedia
                    </span>
                @endif

            </div>


            @if ($floor->panorama)

                <div
                    id="floor-panorama-viewer"
                    class="overflow-hidden rounded-xl bg-gray-900"
                    style="width: 100%; height: 500px;"
                ></div>

                <div class="mt-3 text-center text-sm text-gray-500">
                    Geser gambar untuk melihat sekeliling · Gunakan scroll untuk zoom
                </div>

            @else

                <div class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-10 text-center">

                    <div class="text-4xl mb-3">
                        📷
                    </div>

                    <p class="font-medium text-gray-700">
                        Panorama 360° belum tersedia
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Tambahkan panorama melalui Edit Lantai.
                    </p>

                    <a
                        href="{{ route('floors.edit', $floor) }}"
                        class="mt-4 inline-flex items-center rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                    >
                        Tambah Panorama
                    </a>

                </div>

            @endif
@if ($floor->panorama)

    <div class="mt-4 flex justify-end">

        <form
            action="{{ route('floors.panorama.destroy', $floor) }}"
            method="POST"
            onsubmit="return confirm('Yakin ingin menghapus panorama 360° lantai ini?')"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"
            >
                Hapus Panorama
            </button>
        </form>

    </div>

@endif
        </div>



        {{-- DENAH --}}
        <div class="bg-white rounded-xl shadow-sm p-6">


            <div class="flex items-center justify-between gap-4 mb-5">

                <div>

                    <h2 class="text-xl font-bold text-gray-800">
                        Denah {{ $floor->name }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">

                        Geser ruangan untuk mengatur posisi.
                        Gunakan kotak kuning untuk mengubah ukuran.

                    </p>

                </div>


                <button
                    type="button"
                    id="save-room-positions"
                    class="inline-flex items-center px-5 py-3 bg-green-600 text-white text-sm font-bold rounded-lg shadow-sm hover:bg-green-700 transition"
                >
                    💾 Simpan Posisi Denah
                </button>

            </div>



            {{-- SAVE MESSAGE --}}
            <div
                id="save-room-message"
                class="hidden mb-5 rounded-lg px-4 py-3 text-sm"
            >
            </div>



            {{-- MAP WRAPPER --}}
            <div id="floor-map-wrapper">

                <div id="floor-map">

                    <div class="map-title">
                        Denah Lantai
                    </div>


                    @foreach($floor->rooms as $room)

                        <div
                            class="room-item"
                            data-id="{{ $room->id }}"
                            data-x="{{ $room->position_x }}"
                            data-y="{{ $room->position_y }}"
                            data-width="{{ $room->width }}"
                            data-height="{{ $room->height }}"
                            style="
                                left: {{ ($room->position_x / 1000) * 100 }}%;
                                top: {{ ($room->position_y / 600) * 100 }}%;
                                width: {{ ($room->width / 1000) * 100 }}%;
                                height: {{ ($room->height / 600) * 100 }}%;
                            "
                        >


                            <div class="room-content">

                                <div class="room-number">

                                    {{ $room->room_number }}

                                </div>


                                @if($room->name)

                                    <div class="room-name">

                                        {{ $room->name }}

                                    </div>

                                @endif

                            </div>


                            <div class="resize-handle"></div>

                        </div>

                    @endforeach

                </div>

            </div>



            {{-- LEGEND --}}
            <div class="mt-5 flex flex-wrap items-center gap-5 text-sm text-gray-600">

                <div class="flex items-center gap-2">

                    <span
                        class="w-4 h-4 rounded border-2 border-indigo-500 bg-indigo-100"
                    ></span>

                    <span>
                        Ruangan
                    </span>

                </div>


                <div class="flex items-center gap-2">

                    <span
                        class="w-4 h-4 rounded bg-yellow-500"
                    ></span>

                    <span>
                        Resize
                    </span>

                </div>


                <span>
                    Total: {{ $floor->rooms->count() }} ruangan
                </span>

            </div>

        </div>



        {{-- DAFTAR RUANGAN --}}
        <div class="bg-white rounded-xl shadow-sm mt-6">


            <div class="px-6 py-5 border-b border-gray-200">

                <h2 class="text-xl font-bold text-gray-800">
                    Daftar Ruangan
                </h2>

            </div>


            <div class="p-6">


                @if($floor->rooms->count() > 0)

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                        @foreach($floor->rooms as $room)

                            <div
                                class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition"
                            >

                                <div class="flex items-start justify-between gap-3">


                                    <div>

                                        <p class="text-xs text-gray-500">
                                            Nomor Ruangan
                                        </p>

                                        <h3 class="font-bold text-lg text-gray-800">
                                            {{ $room->room_number }}
                                        </h3>


                                        @if($room->name)

                                            <p class="text-sm text-gray-600 mt-1">
                                                {{ $room->name }}
                                            </p>

                                        @endif

                                    </div>


                                    <div
                                        class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center"
                                    >
                                        🚪
                                    </div>

                                </div>


                                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center gap-2">


                                    <a
                                        href="{{ route('rooms.show', $room) }}"
                                        class="flex-1 text-center px-3 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-100"
                                    >
                                        Detail
                                    </a>


                                    <a
                                        href="{{ route('rooms.edit', $room) }}"
                                        class="inline-flex items-center rounded-lg bg-yellow-500 px-3 py-2 text-sm font-semibold text-white hover:bg-yellow-600"
                                    >
                                        Edit Ruangan
                                    </a>


                                    <form
                                        action="{{ route('rooms.destroy', $room) }}"
                                        method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus ruangan ini? Foto dan panorama ruangan juga akan dihapus.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700"
                                        >
                                            Hapus
                                        </button>
                                    </form>


                                </div>

                            </div>

                        @endforeach

                    </div>


                @else


                    <div class="py-14 text-center">

                        <div class="text-5xl mb-4">
                            🚪
                        </div>


                        <h3 class="text-lg font-bold text-gray-800">
                            Belum ada ruangan
                        </h3>


                        <p class="text-gray-500 mt-2 mb-6">
                            Tambahkan ruangan pertama untuk lantai ini.
                        </p>


                        <a
                            href="{{ route('rooms.create', ['floor_id' => $floor->id]) }}"
                            class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700"
                        >
                            + Tambah Ruangan
                        </a>

                    </div>


                @endif

            </div>

        </div>

    </main>



    {{-- JAVASCRIPT --}}
    @if ($floor->panorama)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                pannellum.viewer('floor-panorama-viewer', {
                    "type": "equirectangular",
                    "panorama": "{{ asset('storage/' . $floor->panorama) }}",
                    "autoLoad": true,
                    "compass": false
                });
            });
        </script>
    @endif

    <script>

        const CANVAS_WIDTH = 1000;
        const CANVAS_HEIGHT = 600;

        const canvas = document.getElementById('floor-map');

        const rooms = document.querySelectorAll('.room-item');

        const saveButton =
            document.getElementById('save-room-positions');

        const saveMessage =
            document.getElementById('save-room-message');


        let activeRoom = null;

        let dragOffsetX = 0;
        let dragOffsetY = 0;


        let resizingRoom = null;

        let resizeStartX = 0;
        let resizeStartY = 0;

        let resizeStartWidth = 0;
        let resizeStartHeight = 0;



        /*
        |--------------------------------------------------------------------------
        | CLAMP
        |--------------------------------------------------------------------------
        */

        function clamp(value, min, max)
        {
            return Math.max(
                min,
                Math.min(value, max)
            );
        }



        /*
        |--------------------------------------------------------------------------
        | UPDATE ROOM STYLE
        |--------------------------------------------------------------------------
        */

        function updateRoomStyle(room)
        {

            const x =
                parseFloat(room.dataset.x) || 0;

            const y =
                parseFloat(room.dataset.y) || 0;

            const width =
                parseFloat(room.dataset.width) || 120;

            const height =
                parseFloat(room.dataset.height) || 80;


            room.style.left =
                ((x / CANVAS_WIDTH) * 100) + '%';


            room.style.top =
                ((y / CANVAS_HEIGHT) * 100) + '%';


            room.style.width =
                ((width / CANVAS_WIDTH) * 100) + '%';


            room.style.height =
                ((height / CANVAS_HEIGHT) * 100) + '%';

        }



        /*
        |--------------------------------------------------------------------------
        | SELECT ROOM
        |--------------------------------------------------------------------------
        */

        rooms.forEach(room =>
        {

            room.addEventListener(
                'pointerdown',
                function(event)
                {

                    if (
                        event.target.classList.contains(
                            'resize-handle'
                        )
                    ) {
                        return;
                    }


                    activeRoom = room;

                    rooms.forEach(item =>
                    {
                        item.classList.remove(
                            'selected'
                        );
                    });


                    room.classList.add(
                        'selected'
                    );


                    const canvasRect =
                        canvas.getBoundingClientRect();


                    const scaleX =
                        CANVAS_WIDTH /
                        canvasRect.width;


                    const scaleY =
                        CANVAS_HEIGHT /
                        canvasRect.height;


                    const pointerX =
                        (event.clientX -
                        canvasRect.left) *
                        scaleX;


                    const pointerY =
                        (event.clientY -
                        canvasRect.top) *
                        scaleY;


                    dragOffsetX =
                        pointerX -
                        parseFloat(room.dataset.x);


                    dragOffsetY =
                        pointerY -
                        parseFloat(room.dataset.y);


                    room.setPointerCapture(
                        event.pointerId
                    );

                }
            );


            room.addEventListener(
                'pointermove',
                function(event)
                {

                    if (
                        activeRoom !== room ||
                        resizingRoom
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


                    const pointerX =
                        (event.clientX -
                        canvasRect.left) *
                        scaleX;


                    const pointerY =
                        (event.clientY -
                        canvasRect.top) *
                        scaleY;


                    const width =
                        parseFloat(
                            room.dataset.width
                        );


                    const height =
                        parseFloat(
                            room.dataset.height
                        );


                    let newX =
                        pointerX -
                        dragOffsetX;


                    let newY =
                        pointerY -
                        dragOffsetY;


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


                    room.dataset.x =
                        newX.toFixed(2);


                    room.dataset.y =
                        newY.toFixed(2);


                    updateRoomStyle(room);

                }
            );


            room.addEventListener(
                'pointerup',
                function(event)
                {

                    if (activeRoom === room)
                    {
                        activeRoom = null;

                        try {

                            room.releasePointerCapture(
                                event.pointerId
                            );

                        } catch (error) {}

                    }

                }
            );


            room.addEventListener(
                'pointercancel',
                function()
                {
                    activeRoom = null;
                }
            );



            /*
            |--------------------------------------------------------------------------
            | RESIZE
            |--------------------------------------------------------------------------
            */

            const handle =
                room.querySelector(
                    '.resize-handle'
                );


            handle.addEventListener(
                'pointerdown',
                function(event)
                {

                    event.stopPropagation();


                    resizingRoom = room;


                    rooms.forEach(item =>
                    {
                        item.classList.remove(
                            'selected'
                        );
                    });


                    room.classList.add(
                        'selected'
                    );


                    resizeStartX =
                        event.clientX;


                    resizeStartY =
                        event.clientY;


                    resizeStartWidth =
                        parseFloat(
                            room.dataset.width
                        );


                    resizeStartHeight =
                        parseFloat(
                            room.dataset.height
                        );


                    handle.setPointerCapture(
                        event.pointerId
                    );

                }
            );


            handle.addEventListener(
                'pointermove',
                function(event)
                {

                    if (
                        resizingRoom !== room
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
                        (event.clientX -
                        resizeStartX) *
                        scaleX;


                    const deltaY =
                        (event.clientY -
                        resizeStartY) *
                        scaleY;


                    const x =
                        parseFloat(
                            room.dataset.x
                        );


                    const y =
                        parseFloat(
                            room.dataset.y
                        );


                    let newWidth =
                        resizeStartWidth +
                        deltaX;


                    let newHeight =
                        resizeStartHeight +
                        deltaY;


                    newWidth =
                        clamp(
                            newWidth,
                            50,
                            CANVAS_WIDTH - x
                        );


                    newHeight =
                        clamp(
                            newHeight,
                            50,
                            CANVAS_HEIGHT - y
                        );


                    room.dataset.width =
                        newWidth.toFixed(2);


                    room.dataset.height =
                        newHeight.toFixed(2);


                    updateRoomStyle(room);

                }
            );


            handle.addEventListener(
                'pointerup',
                function(event)
                {

                    if (
                        resizingRoom === room
                    ) {

                        resizingRoom = null;


                        try {

                            handle.releasePointerCapture(
                                event.pointerId
                            );

                        } catch (error) {}

                    }

                }
            );


            handle.addEventListener(
                'pointercancel',
                function()
                {
                    resizingRoom = null;
                }
            );

        });



        /*
        |--------------------------------------------------------------------------
        | SAVE POSITION
        |--------------------------------------------------------------------------
        */

        saveButton.addEventListener(
            'click',
            async function()
            {

                const data = [];


                rooms.forEach(room =>
                {

                    data.push({

                        id:
                            parseInt(
                                room.dataset.id
                            ),

                        position_x:
                            parseFloat(
                                room.dataset.x
                            ),

                        position_y:
                            parseFloat(
                                room.dataset.y
                            ),

                        width:
                            parseFloat(
                                room.dataset.width
                            ),

                        height:
                            parseFloat(
                                room.dataset.height
                            ),

                    });

                });


                saveButton.disabled = true;

                saveButton.innerText =
                    'Menyimpan...';


                saveMessage.classList.add(
                    'hidden'
                );


                try {

                    const response =
                        await fetch(
                            "{{ route('floors.rooms.positions', $floor) }}",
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
                                        rooms: data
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


                    saveMessage.className =
                        'mb-5 rounded-lg px-4 py-3 text-sm bg-green-50 border border-green-200 text-green-800';


                    saveMessage.innerText =
                        result.message ||
                        'Posisi berhasil disimpan.';


                    saveMessage.classList.remove(
                        'hidden'
                    );

                }
                catch(error)
                {

                    console.error(error);


                    saveMessage.className =
                        'mb-5 rounded-lg px-4 py-3 text-sm bg-red-50 border border-red-200 text-red-800';


                    saveMessage.innerText =
                        error.message ||
                        'Terjadi kesalahan saat menyimpan posisi.';


                    saveMessage.classList.remove(
                        'hidden'
                    );

                }
                finally
                {

                    saveButton.disabled =
                        false;


                    saveButton.innerText =
                        '💾 Simpan Posisi Denah';

                }

            }
        );

    </script>
@if ($floor->panorama)

<script>
document.addEventListener('DOMContentLoaded', function () {

    pannellum.viewer('floor-panorama-viewer', {

        type: 'equirectangular',

        panorama: @json(
            asset('storage/' . $floor->panorama)
        ),

        autoLoad: true,

        showControls: true,

        compass: true,

        mouseZoom: true,

        draggable: true,

        hfov: 100,

        pitch: 0,

        yaw: 0

    });

});
</script>

@endif
</body>

</html>