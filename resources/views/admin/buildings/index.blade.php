<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Gedung - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        <!-- SIDEBAR PETI TERPUSAT -->
        @include('admin.partials.sidebar', ['active' => 'buildings'])

        <!-- MAIN CONTENT WRAPPER -->
        <main class="flex-1 flex flex-col min-w-0">

            <!-- TOPBAR -->
            <header class="bg-[#84A98C] text-white shadow-md sticky top-0 z-30">
                <div class="px-4 sm:px-8 py-4 sm:py-5 flex items-center justify-between gap-4">

                    <div class="flex items-center gap-3">
                        <!-- TOMBOL BUKA PETI SIDEBAR (MOBILE ONLY) -->
                        <button id="sidebar-open-btn"
                                @click="sidebarOpen = true"
                                type="button"
                                class="md:hidden inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/20 hover:bg-white/30 text-white font-medium text-xs transition border border-white/20 shadow-sm focus:outline-none"
                                aria-label="Buka Peti Menu">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight leading-tight">
                                Daftar Seluruh Gedung
                            </h2>
                            <p class="text-xs text-[#E9F5EC] mt-0.5 hidden sm:block">
                                Semua gedung dikelompokkan berdasarkan lokasi kampus
                            </p>
                        </div>
                    </div>

                    <!-- PROFILE ADMIN -->
                    <div class="flex items-center gap-3 bg-[#52796F] px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full border border-white/20 shadow-sm">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-white leading-tight">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-[11px] text-[#E9F5EC]">
                                Administrator
                            </p>
                        </div>
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/20 flex items-center justify-center text-white font-bold border border-white/30 text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT BODY -->
            <section class="p-4 sm:p-8 flex-1">

                <!-- BREADCRUMB -->
                <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-[#52796F] transition">Dashboard</a>
                    <span>/</span>
                    <span class="text-[#2D3B32] font-semibold">Gedung</span>
                </nav>

                <!-- HEADER + SEARCH + TOMBOL TAMBAH -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-[#2D3B32] flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span>Semua Gedung</span>
                            <span class="text-sm font-normal text-gray-400 ml-1">({{ $totalBuildings }} total)</span>
                        </h3>
                    </div>

                    <div class="flex items-center gap-3 flex-wrap">
                        <!-- FORM PENCARIAN -->
                        <form method="GET" action="{{ route('buildings.index') }}" class="flex items-center gap-2">
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
                                    </svg>
                                </span>
                                <input type="text"
                                       id="search-input"
                                       name="search"
                                       value="{{ $search }}"
                                       placeholder="Cari nama, kode, deskripsi..."
                                       class="pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-[#84A98C] focus:border-transparent transition w-60 shadow-sm">
                            </div>
                            <button type="submit"
                                    class="px-4 py-2 bg-[#52796F] hover:bg-[#2D3B32] text-white text-sm font-semibold rounded-xl transition shadow-sm">
                                Cari
                            </button>
                            @if($search)
                                <a href="{{ route('buildings.index') }}"
                                   class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-xl transition">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <!-- TOMBOL TAMBAH GEDUNG -->
                        <a href="{{ route('buildings.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-[#2D3B32] hover:bg-[#52796F] text-white text-sm font-semibold rounded-xl transition shadow-sm">
                            <span>+</span>
                            <span>Tambah Gedung</span>
                        </a>
                    </div>
                </div>

                <!-- FLASH MESSAGE -->
                @if(session('success'))
                    <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-xl px-5 py-4 text-sm font-medium shadow-sm">
                        <span class="text-lg">✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- HASIL PENCARIAN INFO -->
                @if($search)
                    <div class="mb-4 text-sm text-gray-500">
                        Menampilkan hasil pencarian untuk: <strong class="text-[#2D3B32]">"{{ $search }}"</strong>
                    </div>
                @endif

                <!-- DAFTAR GEDUNG PER LOKASI -->
                @php
                    $hasAnyBuilding = $locations->flatMap->buildings->count() > 0;
                @endphp

                @if(!$hasAnyBuilding)
                    <!-- EMPTY STATE -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-16 text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gray-50 flex items-center justify-center text-gray-400">
                            <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        @if($search)
                            <h4 class="text-lg font-bold text-gray-700 mb-2">Gedung tidak ditemukan</h4>
                            <p class="text-sm text-gray-500 mb-4">Tidak ada gedung yang cocok dengan kata kunci <strong>"{{ $search }}"</strong>.</p>
                            <a href="{{ route('buildings.index') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-[#52796F] text-white text-sm font-semibold rounded-xl hover:bg-[#2D3B32] transition">
                                Tampilkan semua gedung
                            </a>
                        @else
                            <h4 class="text-lg font-bold text-gray-700 mb-2">Belum ada gedung</h4>
                            <p class="text-sm text-gray-500 mb-4">Mulai dengan menambahkan gedung baru ke dalam sistem.</p>
                            <a href="{{ route('buildings.create') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#52796F] text-white text-sm font-semibold rounded-xl hover:bg-[#2D3B32] transition shadow-sm">
                                <span>+</span>
                                <span>Tambah Gedung Pertama</span>
                            </a>
                        @endif
                    </div>
                @else
                    <!-- LOOP PER LOKASI -->
                    @foreach($locations as $location)
                        @if($location->buildings->count() > 0)
                            <div class="mb-10">
                                <!-- HEADER LOKASI -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-[#E9F5EC] flex items-center justify-center text-[#52796F] flex-shrink-0">
                                            <svg class="w-5 h-5 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-[#2D3B32] text-base leading-tight">
                                                {{ $location->name }}
                                            </h4>
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                {{ $location->buildings->count() }} gedung
                                                @if($location->description)
                                                    · {{ Str::limit($location->description, 60) }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <a href="{{ route('locations.show', $location) }}"
                                       class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#52796F] hover:text-[#2D3B32] transition border border-[#84A98C]/40 hover:border-[#52796F] px-3 py-1.5 rounded-lg">
                                        <span>Buka Denah</span>
                                        <span>→</span>
                                    </a>
                                </div>

                                <!-- GARIS PEMISAH -->
                                <div class="h-px bg-gradient-to-r from-[#84A98C]/40 to-transparent mb-4"></div>

                                <!-- GRID GEDUNG -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                    @foreach($location->buildings as $building)
                                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:border-[#84A98C] transition flex flex-col group overflow-hidden">

                                            <!-- GAMBAR GEDUNG -->
                                            @if($building->image)
                                                <div class="h-40 overflow-hidden">
                                                    <img src="{{ Storage::url($building->image) }}"
                                                         alt="{{ $building->name }}"
                                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                                </div>
                                            @else
                                                <div class="h-40 bg-gradient-to-br from-[#E9F5EC] to-[#CAD2C5] flex items-center justify-center">
                                                    <svg class="w-12 h-12 text-[#52796F] opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                    </svg>
                                                </div>
                                            @endif

                                            <!-- INFO GEDUNG -->
                                            <div class="p-4 flex-1 flex flex-col">
                                                <div class="flex items-start justify-between gap-2 mb-1">
                                                    <h5 class="font-bold text-sm text-[#2D3B32] leading-snug group-hover:text-[#52796F] transition line-clamp-2">
                                                        {{ $building->name }}
                                                    </h5>
                                                    @if($building->code)
                                                        <span class="flex-shrink-0 text-[10px] bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded font-mono font-semibold">
                                                            {{ $building->code }}
                                                        </span>
                                                    @endif
                                                </div>

                                                @if($building->description)
                                                    <p class="text-xs text-gray-500 line-clamp-2 mb-3 leading-relaxed">
                                                        {{ $building->description }}
                                                    </p>
                                                @endif

                                                <!-- STATUS INFO -->
                                                <div class="flex items-center gap-2 flex-wrap mb-3 mt-auto pt-2">
                                                    <span class="text-[10px] px-2 py-0.5 rounded-full font-semibold {{ $building->status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                        {{ $building->status ? 'Aktif' : 'Nonaktif' }}
                                                    </span>
                                                </div>

                                                <!-- ACTIONS -->
                                                <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                                                    <a href="{{ route('buildings.show', $building) }}"
                                                       class="flex-1 text-center text-xs font-semibold text-[#52796F] hover:text-white hover:bg-[#52796F] border border-[#84A98C]/40 hover:border-[#52796F] py-1.5 rounded-lg transition">
                                                        Detail
                                                    </a>
                                                    <a href="{{ route('buildings.edit', $building) }}"
                                                       class="flex-1 text-center text-xs font-semibold text-blue-600 hover:text-white hover:bg-blue-600 border border-blue-200 hover:border-blue-600 py-1.5 rounded-lg transition">
                                                        Edit
                                                    </a>
                                                    <form method="POST"
                                                          action="{{ route('buildings.destroy', $building) }}"
                                                          onsubmit="return confirm('Hapus gedung ini? Semua data lantai dan ruangan akan ikut terhapus.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="text-xs font-semibold text-red-500 hover:text-white hover:bg-red-500 border border-red-200 hover:border-red-500 py-1.5 px-3 rounded-lg transition">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endif

            </section>

        </main>

    </div>

</body>
</html>
