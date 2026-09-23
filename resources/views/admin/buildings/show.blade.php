<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        {{ $building->name }} - SiberMap UINSSC
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"
    >

    <script
        src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"
    ></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex items-center justify-between gap-4">

                <div>
                    <a
                        href="{{ route('locations.show', $building->location_id) }}"
                        class="text-sm text-indigo-600 hover:text-indigo-800"
                    >
                        ← Kembali ke Denah Kampus
                    </a>

                    <h1 class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $building->name }}
                    </h1>

                    @if($building->code)
                        <p class="text-sm text-gray-500 mt-1">
                            Kode Gedung: {{ $building->code }}
                        </p>
                    @endif

                </div>

                {{-- TOMBOL AKSI EDIT & HAPUS GEDUNG --}}
                <div class="flex flex-wrap gap-3">

                    <a
                        href="{{ route('buildings.edit', $building) }}"
                        class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition"
                    >
                        Edit Gedung
                    </a>

                    <form
                        action="{{ route('buildings.destroy', $building) }}"
                        method="POST"
                        onsubmit="return confirm(
                            'Yakin ingin menghapus gedung ini? Semua lantai dan ruangan di dalam gedung ini juga akan terhapus.'
                        )"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex items-center px-5 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition"
                        >
                            Hapus Gedung
                        </button>

                    </form>

                </div>

            </div>

        </div>
    </header>


    {{-- CONTENT --}}
    <main class="max-w-7xl mx-auto px-6 py-8">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))

            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-5 py-4 text-green-800">
                {{ session('success') }}
            </div>

        @endif


        {{-- INFORMASI GEDUNG --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

            {{-- FOTO --}}
            <div class="lg:col-span-1">

                <div class="bg-white rounded-xl shadow-sm overflow-hidden">

                    @if($building->image)

                        <img
                            src="{{ asset('storage/' . $building->image) }}"
                            alt="{{ $building->name }}"
                            class="w-full h-64 object-cover"
                        >

                    @else

                        <div class="h-64 bg-gray-100 flex items-center justify-center">

                            <div class="text-center text-gray-400">

                                <div class="text-5xl mb-3">
                                    🏢
                                </div>

                                <p>
                                    Belum ada foto gedung
                                </p>

                            </div>

                        </div>

                    @endif

                </div>

            </div>


            {{-- INFORMASI --}}
            <div class="lg:col-span-2">

                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h2 class="text-lg font-bold text-gray-800 mb-5">
                        Informasi Gedung
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <p class="text-sm text-gray-500">
                                Nama Gedung
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $building->name }}
                            </p>
                        </div>


                        <div>
                            <p class="text-sm text-gray-500">
                                Kode Gedung
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $building->code ?: '-' }}
                            </p>
                        </div>


                        <div>
                            <p class="text-sm text-gray-500">
                                Lokasi Kampus
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $building->location->name }}
                            </p>
                        </div>


                        <div>
                            <p class="text-sm text-gray-500">
                                Jumlah Lantai
                            </p>

                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $building->floors->count() }} lantai
                            </p>
                        </div>


                        <div class="md:col-span-2">

                            <p class="text-sm text-gray-500">
                                Deskripsi
                            </p>

                            <p class="text-gray-700 mt-1">
                                {{ $building->description ?: 'Belum ada deskripsi.' }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Foto Gedung --}}
        <div class="mb-8 rounded-xl bg-white p-6 shadow-sm">

            <h3 class="mb-4 text-lg font-semibold text-gray-800">
                Foto Gedung
            </h3>

            @if ($building->image)

                <div class="overflow-hidden rounded-xl bg-gray-100">

                    <img
                        src="{{ asset('storage/' . $building->image) }}"
                        alt="Foto {{ $building->name }}"
                        class="max-h-[500px] w-full object-contain"
                    >

                </div>

                <p class="mt-3 text-sm text-gray-500">
                    Foto tampak depan {{ $building->name }}.
                </p>

            @else

                <div class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-10 text-center">

                    <div class="mb-3 text-4xl">
                        📷
                    </div>

                    <p class="font-medium text-gray-700">
                        Foto gedung belum tersedia
                    </p>

                    <a
                        href="{{ route('buildings.edit', $building) }}"
                        class="mt-4 inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                    >
                        Tambah Foto
                    </a>

                </div>

            @endif

        </div>


        {{-- Panorama 360° Gedung --}}
        <div class="mb-8 rounded-xl bg-white p-6 shadow-sm">

            <div class="mb-4 flex items-center justify-between">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Panorama 360° Gedung
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Panorama dari area depan atau sekitar gedung.
                    </p>
                </div>

                @if ($building->panorama)
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                        Tersedia
                    </span>
                @else
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                        Belum tersedia
                    </span>
                @endif

            </div>


            @if ($building->panorama)

                <div
                    id="building-panorama-viewer"
                    class="overflow-hidden rounded-xl bg-gray-900"
                    style="width: 100%; height: 500px;"
                ></div>

                <div class="mt-3 text-center text-sm text-gray-500">
                    Geser panorama untuk melihat area sekitar gedung · Scroll untuk zoom
                </div>

                <div class="mt-4 flex justify-end">

                    <form
                        action="{{ route('buildings.panorama.destroy', $building) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus panorama 360° gedung ini?')"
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

            @else

                <div class="rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-10 text-center">

                    <div class="mb-3 text-4xl">
                        🌐
                    </div>

                    <p class="font-medium text-gray-700">
                        Panorama 360° belum tersedia
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Upload panorama melalui Edit Gedung.
                    </p>

                    <a
                        href="{{ route('buildings.edit', $building) }}"
                        class="mt-4 inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700"
                    >
                        Tambah Panorama
                    </a>

                </div>

            @endif

        </div>


        {{-- DAFTAR LANTAI --}}
        <div class="bg-white rounded-xl shadow-sm">

            <div class="px-6 py-5 border-b border-gray-200">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <h2 class="text-xl font-bold text-gray-800">
                            Lantai Gedung
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Kelola lantai dan denah ruangan di dalam gedung.
                        </p>

                    </div>


                    <a
                        href="{{ route('floors.create', ['building_id' => $building->id]) }}"
                        class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white text-sm font-bold rounded-lg shadow-sm hover:bg-indigo-700 transition"
                    >
                        + Tambah Lantai
                    </a>

                </div>

            </div>


            {{-- LIST LANTAI --}}
            <div class="p-6">

                @if($building->floors->count() > 0)

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                        @foreach($building->floors->sortBy('floor_number') as $floor)

                            <div class="border border-gray-200 rounded-xl p-5 hover:shadow-md transition">

                                <div class="flex items-start justify-between">

                                    <div>

                                        <div class="flex items-center gap-3">

                                            <div class="w-12 h-12 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold">
                                                {{ $floor->floor_number }}
                                            </div>

                                            <div>

                                                <h3 class="font-bold text-gray-800">
                                                    {{ $floor->name }}
                                                </h3>

                                                <p class="text-sm text-gray-500">
                                                    Lantai {{ $floor->floor_number }}
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <div class="mt-5 pt-4 border-t border-gray-100">

                                    <div class="flex items-center justify-between text-sm">

                                        <span class="text-gray-500">
                                            Jumlah Ruangan
                                        </span>

                                        <span class="font-bold text-gray-800">
                                            {{ $floor->rooms->count() }}
                                        </span>

                                    </div>

                                </div>


                                {{-- TOMBOL AKSI LANTAI --}}
                                <div class="mt-4 flex flex-wrap gap-2">

                                    <a
                                        href="{{ route('floors.show', $floor) }}"
                                        class="flex-1 text-center px-3 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-semibold hover:bg-indigo-100"
                                    >
                                        Buka Denah
                                    </a>

                                    <a
                                        href="{{ route('floors.edit', $floor) }}"
                                        class="inline-flex items-center rounded-lg bg-yellow-500 px-3 py-2 text-sm font-semibold text-white hover:bg-yellow-600"
                                    >
                                        Edit Lantai
                                    </a>

                                    <form
                                        action="{{ route('floors.destroy', $floor) }}"
                                        method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus lantai ini? Semua ruangan, foto, dan panorama di lantai ini juga akan dihapus dan tidak dapat dikembalikan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-lg bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700"
                                        >
                                            Hapus Lantai
                                        </button>
                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    {{-- EMPTY STATE --}}

                    <div class="py-16 text-center">

                        <div class="text-6xl mb-4">
                            🏢
                        </div>

                        <h3 class="text-lg font-bold text-gray-800">
                            Belum ada lantai
                        </h3>

                        <p class="text-gray-500 mt-2 mb-6">
                            Tambahkan lantai pertama untuk gedung ini.
                        </p>

                        <a
                            href="{{ route('floors.create', ['building_id' => $building->id]) }}"
                            class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700"
                        >
                            + Tambah Lantai
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </main>

    @if ($building->panorama)

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        pannellum.viewer('building-panorama-viewer', {

            type: 'equirectangular',

            panorama: @json(
                asset('storage/' . $building->panorama)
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