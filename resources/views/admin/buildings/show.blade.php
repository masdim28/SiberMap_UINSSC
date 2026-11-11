<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $building->name }} - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'buildings'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
                    <div class="flex items-center justify-between gap-2 sm:gap-4">

                        <!-- Sisi Kiri: Menu & Judul -->
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <!-- Tombol Buka Menu Mobile -->
                            <button id="sidebar-open-btn" @click="sidebarOpen = true" type="button"
                                class="md:hidden shrink-0 inline-flex items-center justify-center p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition border border-white/20 focus:outline-none"
                                aria-label="Buka Menu" title="Buka Menu Navigasi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <div class="truncate">
                                <h1
                                    class="text-base sm:text-2xl font-bold tracking-tight text-white leading-tight truncate">
                                    {{ $building->name }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Lokasi: {{ $building->location->name }} @if($building->code) • Kode:
                                    {{ $building->code }} @endif
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Aksi -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <!-- Tombol Kembali -->
                            <a href="{{ route('locations.show', $building->location_id) }}"
                                class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                                title="Kembali ke Denah Kampus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                <span>Kembali</span>
                            </a>

                            <!-- Edit Gedung -->
                            <a href="{{ route('buildings.edit', $building) }}"
                                class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-white text-[#2D3B32] text-xs font-semibold rounded-xl hover:bg-[#E9F5EC] transition shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span class="hidden sm:inline">Edit</span>
                            </a>

                            <!-- Hapus Gedung -->
                            <form action="{{ route('buildings.destroy', $building) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus gedung ini? Semua lantai dan ruangan di dalam gedung ini juga akan terhapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-red-500/90 hover:bg-red-600 text-white text-xs font-semibold rounded-xl transition shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span class="hidden sm:inline">Hapus</span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1">

                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div
                        class="mb-6 bg-[#E9F5EC] border border-[#84A98C]/40 text-[#2D3B32] px-4 py-3 rounded-xl shadow-xs flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#52796F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- INFORMASI GEDUNG --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- FOTO UTAMA --}}
                    <div class="lg:col-span-1">
                        <div
                            class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden h-full flex flex-col">
                            @if($building->image)
                                <img src="{{ asset('storage/' . $building->image) }}" alt="{{ $building->name }}"
                                    class="w-full h-56 sm:h-64 object-cover">
                            @else
                                <div
                                    class="h-56 sm:h-64 bg-[#F8FAFC] flex flex-col items-center justify-center p-6 text-gray-400 my-auto">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center mb-2">
                                        <svg class="w-7 h-7 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <p class="text-xs font-medium">Belum ada foto gedung</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- DETAIL INFORMASI --}}
                    <div class="lg:col-span-2">
                        <div
                            class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 h-full flex flex-col justify-between">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                                    Informasi Gedung
                                </h2>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama
                                            Gedung</p>
                                        <p class="font-semibold text-gray-800 mt-1 text-sm">{{ $building->name }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode
                                            Gedung</p>
                                        <p class="font-semibold text-gray-800 mt-1 text-sm font-mono">
                                            {{ $building->code ?: '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Lokasi
                                            Kampus</p>
                                        <p class="font-semibold text-[#52796F] mt-1 text-sm">
                                            {{ $building->location->name }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jumlah
                                            Lantai</p>
                                        <p class="font-semibold text-gray-800 mt-1 text-sm">
                                            {{ $building->floors->count() }} lantai
                                        </p>
                                    </div>

                                    <div class="sm:col-span-2 pt-2 border-t border-gray-100">
                                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">
                                            Deskripsi</p>
                                        <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                                            {{ $building->description ?: 'Belum ada deskripsi untuk gedung ini.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DAFTAR LANTAI --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden">
                    <div
                        class="p-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">Lantai Gedung</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Kelola lantai dan denah ruangan di dalam gedung ini.
                            </p>
                        </div>

                        <a href="{{ route('floors.create', ['building_id' => $building->id]) }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#84A98C] text-white text-xs font-semibold rounded-xl hover:bg-[#52796F] transition shadow-xs shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Lantai</span>
                        </a>
                    </div>

                    <div class="p-5 sm:p-6">
                        @if($building->floors->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($building->floors->sortBy('floor_number') as $floor)
                                    <div
                                        class="border border-gray-200/80 rounded-2xl p-5 hover:shadow-md hover:border-gray-300 transition duration-200 bg-white flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center font-bold text-sm shrink-0 border border-[#84A98C]/30">
                                                    {{ $floor->floor_number }}
                                                </div>

                                                <div class="truncate">
                                                    <h3 class="font-bold text-gray-800 text-sm truncate">{{ $floor->name }}</h3>
                                                    <p class="text-xs text-gray-400">Lantai {{ $floor->floor_number }}</p>
                                                </div>
                                            </div>

                                            <div
                                                class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                                                <span class="text-gray-400 font-medium">Jumlah Ruangan</span>
                                                <span class="font-bold text-[#52796F]">{{ $floor->rooms->count() }}
                                                    Ruangan</span>
                                            </div>
                                        </div>

                                        {{-- TOMBOL AKSI LANTAI --}}
                                        <div class="mt-5 pt-3 border-t border-gray-100 flex items-center gap-2">
                                            <a href="{{ route('floors.show', $floor) }}"
                                                class="flex-1 text-center px-3 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition">
                                                Denah
                                            </a>

                                            <a href="{{ route('floors.edit', $floor) }}"
                                                class="flex-1 text-center px-3 py-2 bg-[#E9F5EC] text-[#52796F] rounded-lg text-xs font-semibold hover:bg-[#84A98C] hover:text-white transition">
                                                Edit
                                            </a>

                                            <form action="{{ route('floors.destroy', $floor) }}" method="POST" class="flex-1"
                                                onsubmit="return confirm('Yakin ingin menghapus lantai ini? Semua ruangan di dalamnya juga akan terhapus.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full px-3 py-2 bg-red-50 text-red-600 rounded-lg text-xs font-semibold hover:bg-red-600 hover:text-white transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            {{-- EMPTY STATE --}}
                            <div class="py-12 text-center max-w-sm mx-auto">
                                <div
                                    class="w-12 h-12 bg-[#E9F5EC] text-[#52796F] rounded-xl flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-[#2D3B32]">Belum Ada Lantai</h3>
                                <p class="text-xs text-gray-500 mt-1 mb-5">Tambahkan lantai pertama untuk mulai memetakan
                                    ruangan gedung ini.</p>

                                <a href="{{ route('floors.create', ['building_id' => $building->id]) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#84A98C] text-white text-xs font-semibold rounded-xl hover:bg-[#52796F] transition shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Tambah Lantai Pertama</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            </main>

        </div>

    </div>

</body>

</html>