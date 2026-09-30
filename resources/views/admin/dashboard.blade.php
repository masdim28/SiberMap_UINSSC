<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SiberMap UINSSC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        <!-- SIDEBAR PETI TERPUSAT -->
        @include('admin.partials.sidebar', ['active' => 'dashboard'])

        <!-- MAIN CONTENT WRAPPER -->
        <main class="flex-1 flex flex-col min-w-0">

            <!-- TOPBAR (Sage Green Header dengan Tombol Peti Mobile) -->
            <header class="bg-[#84A98C] text-white shadow-md sticky top-0 z-30">
                <div class="px-4 sm:px-8 py-4 sm:py-5 flex items-center justify-between gap-4">
                    
                    <div class="flex items-center gap-3">
                        <!-- TOMBOL BUKA PETI SIDEBAR (MOBILE ONLY) -->
                        <button id="sidebar-open-btn"
                                @click="sidebarOpen = true"
                                type="button"
                                class="md:hidden inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/20 hover:bg-white/30 text-white font-medium text-xs transition border border-white/20 shadow-sm focus:outline-none"
                                aria-label="Buka Peti Menu"
                                title="Buka Peti Menu Navigasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <span class="font-bold hidden xs:inline">Peti Menu</span>
                        </button>

                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold tracking-tight leading-tight">
                                Dashboard Admin
                            </h2>
                            <p class="text-xs text-[#E9F5EC] mt-0.5 hidden sm:block">
                                Kelola data pemetaan dan denah SiberMap UINSSC
                            </p>
                        </div>
                    </div>

                    <!-- PROFILE & ACTIONS HEADER -->
                    <div class="flex items-center gap-2 sm:gap-4">
                        
                        <!-- Shortcut Lihat Web Publik -->
                        <a href="{{ url('/') }}"
                           target="_blank"
                           class="hidden lg:inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold border border-white/20 transition shadow-xs"
                           title="Buka Halaman Publik SiberMap di tab baru">
                            <span>🌐</span>
                            <span>Web Publik</span>
                        </a>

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
                </div>
            </header>

            <!-- CONTENT BODY -->
            <section class="p-4 sm:p-8 flex-1">

                <!-- WELCOME BANNER -->
                <div class="bg-gradient-to-r from-[#84A98C] to-[#52796F] rounded-2xl p-6 mb-8 text-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold">
                            Selamat datang kembali, {{ auth()->user()->name }} 👋
                        </h3>
                        <p class="text-xs sm:text-sm text-[#E9F5EC] mt-1 max-w-2xl leading-relaxed">
                            Kelola lokasi kampus, susun gedung dan lantai pada denah digital interaktif, atur ruangan, serta kelola galeri foto dan panorama 360° secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('locations.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-[#2D3B32] font-semibold text-xs sm:text-sm rounded-xl hover:bg-[#E9F5EC] transition shadow-sm">
                            <span>📍</span>
                            <span>Lihat Semua Lokasi</span>
                        </a>
                        <a href="{{ route('locations.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#2D3B32] text-white font-semibold text-xs sm:text-sm rounded-xl hover:bg-[#3E4E43] transition shadow-sm border border-white/10">
                            <span>+</span>
                            <span>Tambah Lokasi Baru</span>
                        </a>
                    </div>
                </div>

                <!-- SECTION TITLE & TOTAL STATISTIK -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base sm:text-lg font-bold text-[#2D3B32] flex items-center gap-2">
                        <span>📈</span>
                        <span>Total Statistik Kampus & Denah</span>
                    </h3>
                </div>

                <!-- STATISTICS GRID (SEMUA JUMLAH DINAMIS) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">

                    <!-- 1. TOTAL LOKASI KAMPUS -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Lokasi Kampus
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    {{ $locationsCount }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center text-2xl">
                                📍
                            </div>
                        </div>
                    </div>

                    <!-- 2. TOTAL GEDUNG -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Total Gedung
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    {{ $buildingsCount }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">
                                🏢
                            </div>
                        </div>
                    </div>

                    <!-- 3. TOTAL LANTAI -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Total Lantai
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    {{ $floorsCount }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl">
                                🏬
                            </div>
                        </div>
                    </div>

                    <!-- 4. TOTAL RUANGAN -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Total Ruangan
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    {{ $roomsCount }}
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                                🚪
                            </div>
                        </div>
                    </div>

                </div>

            </section>

        </main>

    </div>

</body>
</html>