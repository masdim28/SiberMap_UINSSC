<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lokasi Kampus - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans">

    <div class="min-h-screen">

        <!-- Header (Sage Green Theme) -->
        <header class="bg-[#84A98C] text-white shadow-md">
            <div class="max-w-7xl mx-auto px-6 py-5">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <!-- Logo & Judul -->
                    <div class="flex items-center gap-4">
                        <!-- Logo UIN SSC -->
                        <img src="{{ asset('images/Logo UINSSC White.png') }}" alt="Logo UIN SSC" class="w-12 h-12 object-contain bg-white/10 p-1.5 rounded-xl border border-white/20">
                        
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-white">
                                Lokasi Kampus
                            </h1>
                            <p class="text-xs text-[#E9F5EC] mt-0.5">
                                Kelola lokasi kampus SiberMap UINSSC
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Navigasi / Aksi -->
                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#52796F] text-white rounded-xl text-sm font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-sm"
                        >
                            <span>←</span>
                            <span>Dashboard</span>
                        </a>

                        <a
                            href="{{ route('locations.create') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white text-[#2D3B32] text-sm font-semibold rounded-xl hover:bg-[#E9F5EC] transition shadow-sm"
                        >
                            <span>+</span>
                            <span>Tambah Lokasi</span>
                        </a>
                    </div>

                </div>

            </div>
        </header>


        <!-- Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-[#E9F5EC] border border-[#84A98C] text-[#2D3B32] px-4 py-3 rounded-xl shadow-sm flex items-center gap-2">
                    <span>✅</span>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif


            @if($locations->count() > 0)

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($locations as $location)

                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">

                            <div class="p-6">

                                <!-- Header Card: Nama & Status -->
                                <div class="flex items-start justify-between gap-2">
                                    <h2 class="text-xl font-bold text-[#2D3B32]">
                                        {{ $location->name }}
                                    </h2>

                                    <div>
                                        @if($location->status)
                                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-[#E9F5EC] text-[#52796F]">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-50 text-red-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Deskripsi -->
                                <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                                    {{ $location->description ?? 'Tidak ada deskripsi.' }}
                                </p>

                                <!-- Koordinat -->
                                <div class="mt-5 p-3 bg-[#F4F6F4] rounded-xl space-y-2 text-xs">

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Latitude</span>
                                        <span class="font-semibold text-gray-700">{{ $location->latitude }}</span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Longitude</span>
                                        <span class="font-semibold text-gray-700">{{ $location->longitude }}</span>
                                    </div>

                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Radius</span>
                                        <span class="font-semibold text-gray-700">{{ $location->radius }} meter</span>
                                    </div>

                                </div>

                                <!-- Actions -->
                                <div class="mt-6 flex gap-2">

                                    <a
                                        href="{{ route('locations.show', $location) }}"
                                        class="flex-1 text-center px-3 py-2 text-xs font-semibold rounded-xl bg-gray-100 text-gray-700 hover:bg-gray-200 transition"
                                    >
                                        Lihat
                                    </a>

                                    <a
                                        href="{{ route('locations.edit', $location) }}"
                                        class="flex-1 text-center px-3 py-2 text-xs font-semibold rounded-xl bg-[#E9F5EC] text-[#52796F] hover:bg-[#84A98C] hover:text-white transition"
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
                                            class="w-full px-3 py-2 text-xs font-semibold rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition"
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
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">

                    <div class="text-5xl mb-4">
                        🗺️
                    </div>

                    <h2 class="text-xl font-bold text-[#2D3B32]">
                        Belum Ada Lokasi Kampus
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">
                        Silakan tambahkan lokasi kampus pertama untuk mulai membangun peta SiberMap UINSSC.
                    </p>

                    <a
                        href="{{ route('locations.create') }}"
                        class="inline-block mt-6 px-5 py-2.5 bg-[#84A98C] text-white font-semibold rounded-xl hover:bg-[#52796F] transition shadow-sm text-sm"
                    >
                        + Tambah Lokasi Kampus
                    </a>

                </div>

            @endif

        </main>

    </div>

</body>
</html>