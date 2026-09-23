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
        Detail Ruangan - {{ $room->room_number }}
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- PANNELLUM 360 VIEWER --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"
    >

    <script
        src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"
    ></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>

                <a
                    href="{{ route('floors.show', $room->floor_id) }}"
                    class="text-sm text-indigo-600 hover:text-indigo-800"
                >
                    ← Kembali ke Denah Lantai
                </a>

                <h1 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ $room->room_number }}
                </h1>

                <p class="text-gray-500 mt-1">
                    {{ $room->name ?: 'Ruangan' }}
                </p>

            </div>

            <div class="flex items-center gap-3">

                <a
                    href="{{ route('rooms.edit', $room) }}"
                    class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700"
                >
                    Edit Ruangan
                </a>

                <form
                    action="{{ route('rooms.destroy', $room) }}"
                    method="POST"
                    class="inline"
                    onsubmit="return confirm('Yakin ingin menghapus ruangan ini? Semua foto dan panorama ruangan juga akan dihapus dan tidak dapat dikembalikan.')"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700"
                    >
                        Hapus Ruangan
                    </button>
                </form>

            </div>

        </div>


        {{-- INFORMASI LOKASI --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Lokasi Ruangan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div>
                    <p class="text-sm text-gray-500">
                        Lokasi Kampus
                    </p>

                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $room->floor->building->location->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Gedung
                    </p>

                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $room->floor->building->name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Lantai
                    </p>

                    <p class="font-semibold text-gray-800 mt-1">
                        {{ $room->floor->name }}
                    </p>
                </div>

            </div>

        </div>


        {{-- INFORMASI RUANGAN --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Informasi Ruangan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NOMOR --}}
                <div>

                    <p class="text-sm text-gray-500">
                        Nomor Ruangan
                    </p>

                    <p class="text-lg font-semibold text-gray-800 mt-1">
                        {{ $room->room_number }}
                    </p>

                </div>


                {{-- NAMA --}}
                <div>

                    <p class="text-sm text-gray-500">
                        Nama Ruangan
                    </p>

                    <p class="text-lg font-semibold text-gray-800 mt-1">
                        {{ $room->name ?: '-' }}
                    </p>

                </div>


                {{-- KAPASITAS --}}
                <div>

                    <p class="text-sm text-gray-500">
                        Kapasitas
                    </p>

                    <p class="text-lg font-semibold text-gray-800 mt-1">

                        @if($room->capacity)
                            {{ $room->capacity }} orang
                        @else
                            -
                        @endif

                    </p>

                </div>


                {{-- STATUS --}}
                <div>

                    <p class="text-sm text-gray-500">
                        Status
                    </p>

                    <div class="mt-1">

                        @if($room->status)

                            <span
                                class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700"
                            >
                                Aktif
                            </span>

                        @else

                            <span
                                class="inline-flex px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700"
                            >
                                Tidak Aktif
                            </span>

                        @endif

                    </div>

                </div>

            </div>


            {{-- DESKRIPSI --}}
            <div class="mt-6">

                <p class="text-sm text-gray-500">
                    Deskripsi
                </p>

                <div class="mt-2 text-gray-700 leading-relaxed">

                    @if($room->description)

                        {{ $room->description }}

                    @else

                        <span class="text-gray-400">
                            Belum ada deskripsi.
                        </span>

                    @endif

                </div>

            </div>


            {{-- FASILITAS --}}
            <div class="mt-6">

                <p class="text-sm text-gray-500">
                    Fasilitas
                </p>

                <div class="mt-2 text-gray-700 leading-relaxed">

                    @if($room->facilities)

                        {{ $room->facilities }}

                    @else

                        <span class="text-gray-400">
                            Belum ada data fasilitas.
                        </span>

                    @endif

                </div>

            </div>

        </div>


        {{-- POSISI DENAH --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Posisi pada Denah
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <div class="bg-gray-50 rounded-lg p-4">

                    <p class="text-sm text-gray-500">
                        Posisi X
                    </p>

                    <p class="text-lg font-bold text-gray-800">
                        {{ $room->position_x }}
                    </p>

                </div>

                <div class="bg-gray-50 rounded-lg p-4">

                    <p class="text-sm text-gray-500">
                        Posisi Y
                    </p>

                    <p class="text-lg font-bold text-gray-800">
                        {{ $room->position_y }}
                    </p>

                </div>

                <div class="bg-gray-50 rounded-lg p-4">

                    <p class="text-sm text-gray-500">
                        Lebar
                    </p>

                    <p class="text-lg font-bold text-gray-800">
                        {{ $room->width }}
                    </p>

                </div>

                <div class="bg-gray-50 rounded-lg p-4">

                    <p class="text-sm text-gray-500">
                        Tinggi
                    </p>

                    <p class="text-lg font-bold text-gray-800">
                        {{ $room->height }}
                    </p>

                </div>

            </div>

        </div>


        {{-- FOTO --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">

                <div>

                    <h2 class="text-xl font-bold text-gray-800">
                        Foto Ruangan
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Foto tampak depan atau pintu ruangan.
                    </p>

                </div>


                <div class="flex items-center gap-3">

                    <span class="text-sm text-gray-400">
                        {{ $room->images->count() }} foto
                    </span>

                    <a
                        href="{{ route('rooms.images.create', $room) }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700"
                    >
                        + Tambah Foto
                    </a>

                </div>

            </div>


            @if($room->images->count())

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    @foreach($room->images as $image)

                        <div class="border border-gray-200 rounded-xl overflow-hidden">

                            <img
                                src="{{ asset('storage/' . $image->image) }}"
                                alt="{{ $image->caption ?: $room->room_number }}"
                                class="w-full h-52 object-cover"
                            >


                            <div class="p-3">

                                @if($image->caption)

                                    <p class="text-sm text-gray-700 mb-3">
                                        {{ $image->caption }}
                                    </p>

                                @endif


                                <form
                                    action="{{ route('rooms.images.destroy', $image) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus foto ini?')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-sm text-red-600 hover:text-red-800 font-semibold"
                                    >
                                        Hapus Foto
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="border-2 border-dashed border-gray-300 rounded-xl p-10 text-center">

                    <div class="text-4xl mb-3">
                        📷
                    </div>

                    <p class="font-semibold text-gray-700">
                        Belum ada foto ruangan
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Foto dapat ditambahkan setelah fitur media dibuat.
                    </p>

                </div>

            @endif

        </div>


        {{-- PANORAMA --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

            {{-- HEADER --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-5">

                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        Panorama 360°
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Panorama interaktif ruangan.
                    </p>
                </div>

                <div class="flex items-center gap-3">

                    <span class="text-sm text-gray-400">
                        {{ $room->panoramas->count() }} panorama
                    </span>

                    <a
                        href="{{ route('rooms.panoramas.create', $room) }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700"
                    >
                        + Tambah Panorama
                    </a>

                </div>

            </div>


            {{-- LIST PANORAMA --}}
            @if($room->panoramas->count())

                <div class="space-y-6">

                    @foreach($room->panoramas as $panorama)

                        <div class="border border-gray-200 rounded-xl overflow-hidden">

                            {{-- JUDUL --}}
                            <div class="p-5 pb-3">

                                <h3 class="font-semibold text-gray-800">
                                    {{ $panorama->title ?: 'Panorama Ruangan' }}
                                </h3>

                                @if($panorama->description)

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $panorama->description }}
                                    </p>

                                @endif

                            </div>


                            {{-- VIEWER 360 --}}
                            <div
                                id="panorama-viewer-{{ $panorama->id }}"
                                style="
                                    width: 100%;
                                    height: 500px;
                                    background: #111827;
                                "
                            >
                            </div>


                            {{-- FOOTER --}}
                            <div class="p-4 flex items-center justify-between">

                                <p class="text-sm text-gray-500">
                                    🖱️ Geser gambar untuk melihat panorama 360°.
                                </p>

                                <form
                                    action="{{ route('rooms.panoramas.destroy', $panorama) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus panorama ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="text-sm text-red-600 hover:text-red-800 font-semibold"
                                    >
                                        Hapus Panorama
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="border-2 border-dashed border-gray-300 rounded-xl p-10 text-center">

                    <div class="text-4xl mb-3">
                        🌐
                    </div>

                    <p class="font-semibold text-gray-700">
                        Belum ada panorama 360°
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Tambahkan foto panorama 360° ruangan.
                    </p>

                </div>

            @endif

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            @foreach($room->panoramas as $panorama)

                const viewer{{ $panorama->id }} = pannellum.viewer(
                    'panorama-viewer-{{ $panorama->id }}',
                    {
                        type: 'equirectangular',

                        panorama: @json(
                            asset('storage/' . $panorama->panorama)
                        ),

                        autoLoad: true,

                        showControls: true,

                        compass: true,

                        mouseZoom: true,

                        draggable: true,

                        hfov: 100
                    }
                );

            @endforeach

        });
    </script>

</body>
</html>