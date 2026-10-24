<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi Kampus - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'locations'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
                    <div class="flex items-center justify-between gap-2 sm:gap-4">

                        <!-- Sisi Kiri: Menu & Judul -->
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <!-- Tombol Buka Menu Mobile -->
                            <button id="sidebar-open-btn"
                                    @click="sidebarOpen = true"
                                    type="button"
                                    class="md:hidden shrink-0 inline-flex items-center justify-center p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition border border-white/20 focus:outline-none"
                                    aria-label="Buka Menu"
                                    title="Buka Menu Navigasi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <div class="truncate">
                                <h1 class="text-base sm:text-2xl font-bold tracking-tight text-white leading-tight truncate">
                                    Lokasi Kampus
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Kelola daftar titik lokasi kampus SiberMap UINSSC
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Aksi (Kembali & Tambah Lokasi) -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <!-- Tombol Kembali -->
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Dashboard">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                <span>Kembali</span>
                            </a>

                            <!-- Tombol Tambah Lokasi -->
                            <a href="{{ route('locations.create') }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-4 py-1.5 sm:py-2 bg-white text-[#2D3B32] text-xs font-semibold rounded-xl hover:bg-[#E9F5EC] transition shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span class="hidden sm:inline">Tambah Lokasi</span>
                                <span class="sm:hidden">Tambah</span>
                            </a>
                        </div>

                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full">

                <!-- Success Message Alert -->
                @if(session('success'))
                    <div class="mb-6 bg-[#E9F5EC] border border-[#84A98C]/40 text-[#2D3B32] px-4 py-3 rounded-xl shadow-xs flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#52796F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if($locations->count() > 0)

                    <!-- Grid Card Lokasi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        @foreach($locations as $location)

                            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden hover:shadow-md hover:border-gray-300 transition duration-200 flex flex-col justify-between">

                                <div class="p-5 sm:p-6">

                                    <!-- Header Card: Nama & Badge Status -->
                                    <div class="flex items-start justify-between gap-3">
                                        <h2 class="text-lg font-bold text-[#2D3B32] leading-snug">
                                            {{ $location->name }}
                                        </h2>

                                        <div class="shrink-0">
                                            @if($location->status)
                                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-[#E9F5EC] text-[#52796F] border border-[#84A98C]/30">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-red-50 text-red-600 border border-red-200">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Deskripsi -->
                                    <p class="text-xs text-gray-500 mt-2 line-clamp-2 leading-relaxed">
                                        {{ $location->description ?? 'Tidak ada deskripsi tersedia.' }}
                                    </p>

                                    <!-- Detail Koordinat -->
                                    <div class="mt-4 p-3.5 bg-[#F8FAFC] border border-gray-100 rounded-xl space-y-2 text-xs">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-400 font-medium">Latitude</span>
                                            <span class="font-mono font-semibold text-gray-700">{{ $location->latitude }}</span>
                                        </div>

                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-400 font-medium">Longitude</span>
                                            <span class="font-mono font-semibold text-gray-700">{{ $location->longitude }}</span>
                                        </div>

                                        <div class="flex justify-between items-center pt-1 border-t border-gray-200/60">
                                            <span class="text-gray-400 font-medium">Radius</span>
                                            <span class="font-semibold text-[#52796F]">{{ $location->radius }} meter</span>
                                        </div>
                                    </div>

                                </div>

                                <!-- Action Buttons Foot -->
                                <div class="px-5 sm:px-6 pb-5 pt-0 mt-auto">
                                    <div class="flex items-center gap-2 pt-3 border-t border-gray-100">

                                        <a href="{{ route('locations.show', $location) }}"
                                           class="flex-1 text-center px-3 py-2 text-xs font-semibold rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                            Lihat
                                        </a>

                                        <a href="{{ route('locations.edit', $location) }}"
                                           class="flex-1 text-center px-3 py-2 text-xs font-semibold rounded-lg bg-[#E9F5EC] text-[#52796F] hover:bg-[#84A98C] hover:text-white transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('locations.destroy', $location) }}"
                                              method="POST"
                                              class="flex-1"
                                              onsubmit="return confirm('Yakin ingin menghapus lokasi kampus ini? Semua gedung, lantai, dan ruangan di dalamnya juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="w-full px-3 py-2 text-xs font-semibold rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition">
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
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-12 text-center max-w-lg mx-auto my-8">
                        <div class="w-16 h-16 bg-[#E9F5EC] text-[#52796F] rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>

                        <h2 class="text-lg font-bold text-[#2D3B32]">
                            Belum Ada Lokasi Kampus
                        </h2>

                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                            Silakan tambahkan lokasi kampus pertama untuk mulai membangun pemetaan wilayah SiberMap UINSSC.
                        </p>

                        <a href="{{ route('locations.create') }}"
                           class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 bg-[#84A98C] text-white font-semibold rounded-xl hover:bg-[#52796F] transition shadow-xs text-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Tambah Lokasi Kampus</span>
                        </a>
                    </div>

                @endif

            </main>

        </div>

    </div>

</body>
</html>