<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lokasi Kampus - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen">

        <!-- Header -->
        <header class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-6 py-4">

                <div class="flex items-center justify-between">

                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">
                            Lokasi Kampus
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Kelola lokasi kampus SiberMap UINSSC
                        </p>
                    </div>

                    <a
    href="{{ route('locations.create') }}"
    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition"
>
    + Tambah Lokasi Kampus
</a>

                </div>

            </div>
        </header>


        <!-- Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif


            @if($locations->count() > 0)

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($locations as $location)

                        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

                            <div class="p-6">

                                <!-- Nama -->
                                <h2 class="text-xl font-bold text-gray-800">
                                    {{ $location->name }}
                                </h2>

                                <!-- Deskripsi -->
                                <p class="text-sm text-gray-500 mt-2">
                                    {{ $location->description ?? 'Tidak ada deskripsi.' }}
                                </p>


                                <!-- Koordinat -->
                                <div class="mt-5 space-y-2 text-sm">

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">
                                            Latitude
                                        </span>

                                        <span class="font-medium text-gray-700">
                                            {{ $location->latitude }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">
                                            Longitude
                                        </span>

                                        <span class="font-medium text-gray-700">
                                            {{ $location->longitude }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">
                                            Radius
                                        </span>

                                        <span class="font-medium text-gray-700">
                                            {{ $location->radius }} meter
                                        </span>
                                    </div>

                                </div>


                                <!-- Status -->
                                <div class="mt-4">

                                    @if($location->status)

                                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                            Aktif
                                        </span>

                                    @else

                                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                            Nonaktif
                                        </span>

                                    @endif

                                </div>


                                <!-- Actions -->
                                <div class="mt-6 flex gap-2">

                                    <a
                                        href="{{ route('locations.show', $location) }}"
                                        class="flex-1 text-center px-3 py-2 text-sm font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200"
                                    >
                                        Lihat
                                    </a>

                                    <a
                                        href="{{ route('locations.edit', $location) }}"
                                        class="flex-1 text-center px-3 py-2 text-sm font-semibold rounded-lg bg-indigo-100 text-indigo-700 hover:bg-indigo-200"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('locations.destroy', $location) }}"
                                        method="POST"
                                        class="flex-1"
                                        onsubmit="return confirm('Yakin ingin menghapus lokasi kampus ini? Semua gedung, lantai, dan ruangan di dalamnya juga akan terhapus.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="w-full px-3 py-2 text-sm font-semibold rounded-lg bg-red-100 text-red-700 hover:bg-red-200"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <!-- Empty State -->
                <div class="bg-white rounded-xl shadow-sm border p-12 text-center">

                    <div class="text-5xl mb-4">
                        🗺️
                    </div>

                    <h2 class="text-xl font-bold text-gray-800">
                        Belum Ada Lokasi Kampus
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Silakan tambahkan lokasi kampus pertama untuk mulai membangun SiberMap.
                    </p>

                    <a
                        href="{{ route('locations.create') }}"
                        class="inline-block mt-6 px-5 py-3 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700"
                    >
                        + Tambah Lokasi Kampus
                    </a>

                </div>

            @endif

        </main>

    </div>

</body>
</html>