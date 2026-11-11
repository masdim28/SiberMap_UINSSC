<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        <button id="sidebar-open-btn" @click="sidebarOpen = true" type="button"
                            class="md:hidden inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white/20 hover:bg-white/30 text-white font-medium text-xs transition border border-white/20 shadow-sm focus:outline-none"
                            aria-label="Buka Peti Menu" title="Buka Peti Menu Navigasi">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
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
                        <a href="{{ url('/') }}" target="_blank"
                            class="hidden lg:inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs font-semibold border border-white/20 transition shadow-xs"
                            title="Buka Halaman Publik SiberMap di tab baru">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253" /></svg>
                            <span>Web Publik</span>
                        </a>

                        <!-- PROFILE ADMIN -->
                        <div
                            class="flex items-center gap-3 bg-[#52796F] px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full border border-white/20 shadow-sm">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-semibold text-white leading-tight">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-[11px] text-[#E9F5EC]">
                                    Administrator
                                </p>
                            </div>

                            <div
                                class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/20 flex items-center justify-center text-white font-bold border border-white/30 text-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT BODY -->
            <section class="p-4 sm:p-8 flex-1">

                <!-- WELCOME BANNER -->
                <div
                    class="bg-gradient-to-r from-[#84A98C] to-[#52796F] rounded-2xl p-6 mb-8 text-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-bold">
                            Selamat datang kembali, {{ auth()->user()->name }}
                        </h3>
                        <p class="text-xs sm:text-sm text-[#E9F5EC] mt-1 max-w-2xl leading-relaxed">
                            Kelola lokasi kampus, susun gedung dan lantai pada denah digital interaktif, atur ruangan,
                            serta kelola galeri foto dan panorama 360° secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('locations.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-[#2D3B32] font-semibold text-xs sm:text-sm rounded-xl hover:bg-[#E9F5EC] transition shadow-sm">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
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
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" /></svg>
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
                            <div class="w-12 h-12 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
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
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" /></svg>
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
                            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" /></svg>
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
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                            </div>
                        </div>
                    </div>

                </div>

                @php
                    $modernPalette = ['#52796F', '#2A9D8F', '#457B9D', '#F4A261', '#E76F51', '#9B5DE5', '#00BBF9', '#F15BB5'];
                @endphp

                <!-- =========================================================
                     VISUALISASI PIE / DOUGHNUT CHART PER LOKASI KAMPUS
                ========================================================= -->
                <div x-data="{
                    chartView: 'per_campus',
                    switchView(view) {
                        this.chartView = view;
                        this.$nextTick(() => {
                            window.dispatchEvent(new Event('resize'));
                        });
                    }
                }" class="bg-white rounded-3xl border border-gray-100 p-6 sm:p-8 shadow-sm mb-8">

                    <!-- SECTION HEADER & TAB CONTROLS -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-gray-100">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E9F5EC] text-[#52796F] text-xs font-semibold mb-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                                <span>Analitik & Visualisasi Kampus</span>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-[#2D3B32] tracking-tight flex items-center gap-2.5">
                                <span>Grafik Gedung & Ruangan per Lokasi Kampus</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                                Visualisasi pie chart interaktif untuk melihat komposisi gedung dan ruangan di setiap lokasi kampus SiberMap UINSSC.
                            </p>
                        </div>

                        <!-- TAB VIEW TOGGLE BUTTONS -->
                        <div class="inline-flex items-center bg-gray-100/80 p-1.5 rounded-2xl border border-gray-200/60 self-start md:self-auto shadow-xs">
                            <button type="button"
                                @click="switchView('per_campus')"
                                :class="chartView === 'per_campus' ? 'bg-white text-[#2D3B32] shadow-sm font-bold' : 'text-gray-500 hover:text-gray-800 font-medium'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all duration-200 flex items-center gap-2 focus:outline-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" /></svg>
                                <span>Per Lokasi Kampus</span>
                            </button>
                            <button type="button"
                                @click="switchView('overview')"
                                :class="chartView === 'overview' ? 'bg-white text-[#2D3B32] shadow-sm font-bold' : 'text-gray-500 hover:text-gray-800 font-medium'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all duration-200 flex items-center gap-2 focus:outline-none">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253" /></svg>
                                <span>Perbandingan Antar Kampus</span>
                            </button>
                        </div>
                    </div>

                    <!-- TAB 1: KARTU PIE CHART PER LOKASI KAMPUS -->
                    <div x-show="chartView === 'per_campus'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-6">

                        @if ($locationsStats->isEmpty())
                            <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                                <span class="flex justify-center mb-3 text-gray-300"><svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg></span>
                                <p class="text-sm font-bold text-gray-700">Belum Ada Lokasi Kampus</p>
                                <p class="text-xs text-gray-400 mt-1">Tambahkan lokasi kampus terlebih dahulu untuk melihat visualisasi data.</p>
                            </div>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                                @foreach ($locationsStats as $index => $loc)
                                    <div class="bg-gradient-to-b from-gray-50/70 via-white to-white rounded-2xl border border-gray-200/80 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                                        <!-- Card Header -->
                                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-gray-100">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="w-10 h-10 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform border border-emerald-100">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <h4 class="font-extrabold text-[#2D3B32] text-base leading-snug truncate" title="{{ $loc['name'] }}">
                                                        {{ $loc['name'] }}
                                                    </h4>
                                                    <p class="text-[11px] text-gray-400 font-medium">
                                                        Kawasan Kampus #{{ $loc['id'] }}
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-[11px] font-bold shrink-0">
                                                {{ $loc['buildings_count'] }} Gedung
                                            </span>
                                        </div>

                                        <!-- Pie/Donut Chart Container -->
                                        <div class="py-5 flex flex-col items-center justify-center relative">
                                            <div class="w-48 h-48 sm:w-52 sm:h-52 relative flex items-center justify-center">
                                                <canvas id="campusPieChart_{{ $loc['id'] }}"></canvas>
                                                <!-- Center Overlay Information -->
                                                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                                                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Terdata</span>
                                                    <span class="text-2xl font-black text-[#2D3B32] leading-none my-0.5">
                                                        {{ $loc['total_items'] }}
                                                    </span>
                                                    <span class="text-[10px] font-bold text-gray-500">Unit</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Legend Pills & Breakdown Details -->
                                        <div class="space-y-2.5 pt-4 border-t border-gray-100">
                                            <!-- Gedung Pill -->
                                            <div class="flex items-center justify-between text-xs bg-white px-3 py-2 rounded-xl border border-gray-200/60 shadow-2xs">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-3 h-3 rounded-full bg-[#52796F] shadow-xs"></span>
                                                    <span class="font-bold text-gray-700 flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" /></svg>
                                                        Jumlah Gedung</span>
                                                </div>
                                                <div class="font-extrabold text-[#2D3B32]">
                                                    {{ $loc['buildings_count'] }} <span class="text-[11px] font-semibold text-gray-400">({{ $loc['total_items'] > 0 ? round(($loc['buildings_count'] / $loc['total_items']) * 100) : 0 }}%)</span>
                                                </div>
                                            </div>

                                            <!-- Ruangan Pill -->
                                            <div class="flex items-center justify-between text-xs bg-white px-3 py-2 rounded-xl border border-gray-200/60 shadow-2xs">
                                                <div class="flex items-center gap-2">
                                                    <span class="w-3 h-3 rounded-full bg-[#F4A261] shadow-xs"></span>
                                                    <span class="font-bold text-gray-700 flex items-center gap-1.5">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                                                        Jumlah Ruangan</span>
                                                </div>
                                                <div class="font-extrabold text-[#2D3B32]">
                                                    {{ $loc['rooms_count'] }} <span class="text-[11px] font-semibold text-gray-400">({{ $loc['total_items'] > 0 ? round(($loc['rooms_count'] / $loc['total_items']) * 100) : 0 }}%)</span>
                                                </div>
                                            </div>

                                            <!-- Lantai Pill (Info Pelengkap) -->
                                            <div class="flex items-center justify-between text-xs bg-gray-50/80 px-3 py-1.5 rounded-xl text-gray-500">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm flex items-center gap-1 text-gray-500">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6.429 9.75 2.25 12l4.179 2.25m0-4.5 5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0 4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0-5.571 3-5.571-3" /></svg>
                                                    <span class="font-medium">Total Lantai Terkait</span>
                                                </div>
                                                <span class="font-bold text-gray-700">{{ $loc['floors_count'] }} Lantai</span>
                                            </div>
                                        </div>

                                        <!-- Card Footer Action -->
                                        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                                            <span class="text-[11px] text-gray-400">Peta & Navigasi</span>
                                            <a href="{{ route('locations.show', $loc['id']) }}"
                                               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#52796F] hover:text-[#2D3B32] transition group-hover:translate-x-0.5">
                                                <span>Buka Denah Kampus</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                    </div>

                    <!-- TAB 2: OVERVIEW PERBANDINGAN ANTAR KAMPUS -->
                    <div x-show="chartView === 'overview'"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         style="display: none;"
                         class="mt-6">

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

                            <!-- CHART 1: DISTRIBUSI JUMLAH GEDUNG PER KAMPUS -->
                            <div class="bg-gradient-to-b from-gray-50/70 to-white rounded-2xl border border-gray-200/80 p-6 sm:p-7 shadow-xs">
                                <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" /></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-extrabold text-[#2D3B32] text-base sm:text-lg">
                                                Distribusi Gedung Antar Kampus
                                            </h4>
                                            <p class="text-xs text-gray-500">Proporsi persebaran total {{ $buildingsCount }} gedung</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200/60">
                                        {{ $locationsCount }} Lokasi
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                                    <!-- Donut Canvas -->
                                    <div class="w-52 h-52 sm:w-60 sm:h-60 relative flex items-center justify-center shrink-0">
                                        <canvas id="overviewBuildingsChart"></canvas>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total</span>
                                            <span class="text-3xl font-black text-[#2D3B32] leading-none my-0.5">
                                                {{ $buildingsCount }}
                                            </span>
                                            <span class="text-[11px] font-bold text-gray-500">Gedung</span>
                                        </div>
                                    </div>

                                    <!-- Progress Legend List -->
                                    <div class="flex-1 w-full space-y-3">
                                        @foreach ($locationsStats as $idx => $loc)
                                            <div>
                                                <div class="flex items-center justify-between text-xs mb-1">
                                                    <span class="font-bold text-gray-700 flex items-center gap-2">
                                                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $modernPalette[$idx % count($modernPalette)] }};"></span>
                                                        {{ $loc['name'] }}
                                                    </span>
                                                    <span class="font-extrabold text-[#2D3B32]">
                                                        {{ $loc['buildings_count'] }} <span class="text-gray-400 font-normal">({{ $buildingsCount > 0 ? round(($loc['buildings_count'] / $buildingsCount) * 100) : 0 }}%)</span>
                                                    </span>
                                                </div>
                                                <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                                                    <div class="h-full rounded-full transition-all duration-500"
                                                         style="width: {{ $buildingsCount > 0 ? ($loc['buildings_count'] / $buildingsCount) * 100 : 0 }}%; background-color: {{ $modernPalette[$idx % count($modernPalette)] }};"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- CHART 2: DISTRIBUSI JUMLAH RUANGAN PER KAMPUS -->
                            <div class="bg-gradient-to-b from-gray-50/70 to-white rounded-2xl border border-gray-200/80 p-6 sm:p-7 shadow-xs">
                                <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                                        </div>
                                        <div>
                                            <h4 class="font-extrabold text-[#2D3B32] text-base sm:text-lg">
                                                Distribusi Ruangan Antar Kampus
                                            </h4>
                                            <p class="text-xs text-gray-500">Proporsi persebaran total {{ $roomsCount }} ruangan</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200/60">
                                        {{ $locationsCount }} Lokasi
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                                    <!-- Donut Canvas -->
                                    <div class="w-52 h-52 sm:w-60 sm:h-60 relative flex items-center justify-center shrink-0">
                                        <canvas id="overviewRoomsChart"></canvas>
                                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
                                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total</span>
                                            <span class="text-3xl font-black text-[#2D3B32] leading-none my-0.5">
                                                {{ $roomsCount }}
                                            </span>
                                            <span class="text-[11px] font-bold text-gray-500">Ruangan</span>
                                        </div>
                                    </div>

                                    <!-- Progress Legend List -->
                                    <div class="flex-1 w-full space-y-3">
                                        @foreach ($locationsStats as $idx => $loc)
                                            <div>
                                                <div class="flex items-center justify-between text-xs mb-1">
                                                    <span class="font-bold text-gray-700 flex items-center gap-2">
                                                        <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $modernPalette[$idx % count($modernPalette)] }};"></span>
                                                        {{ $loc['name'] }}
                                                    </span>
                                                    <span class="font-extrabold text-[#2D3B32]">
                                                        {{ $loc['rooms_count'] }} <span class="text-gray-400 font-normal">({{ $roomsCount > 0 ? round(($loc['rooms_count'] / $roomsCount) * 100) : 0 }}%)</span>
                                                    </span>
                                                </div>
                                                <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                                                    <div class="h-full rounded-full transition-all duration-500"
                                                         style="width: {{ $roomsCount > 0 ? ($loc['rooms_count'] / $roomsCount) * 100 : 0 }}%; background-color: {{ $modernPalette[$idx % count($modernPalette)] }};"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- HIGHLIGHT INSIGHT BOX -->
                        <div class="mt-6 p-4 sm:p-5 bg-gradient-to-r from-[#F4F6F4] via-emerald-50/50 to-teal-50/40 rounded-2xl border border-gray-200/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white text-[#52796F] flex items-center justify-center shrink-0 shadow-2xs border border-gray-200/60">
                                    <svg class="w-5 h-5 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="font-bold text-[#2D3B32] text-sm block">Wawasan Data Kampus</span>
                                    <p class="text-gray-600 mt-0.5 leading-relaxed">
                                        Kampus dengan jumlah gedung terbanyak adalah 
                                        <strong>{{ $locationsStats->sortByDesc('buildings_count')->first()['name'] ?? '-' }}</strong> ({{ $locationsStats->max('buildings_count') }} gedung), 
                                        sedangkan ruangan terbanyak berada di 
                                        <strong>{{ $locationsStats->sortByDesc('rooms_count')->first()['name'] ?? '-' }}</strong> ({{ $locationsStats->max('rooms_count') }} ruangan).
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('locations.index') }}" class="px-3.5 py-2 bg-white text-[#52796F] font-bold rounded-xl border border-gray-200 shadow-2xs hover:bg-[#E9F5EC] transition shrink-0">
                                Kelola Kawasan Kampus →
                            </a>
                        </div>

                    </div>

                </div>

                <!-- TUTORIAL ADMIN (3 STEP MENU) -->
                <div x-data="{
                    activeTab: 'tambah-lokasi',
                    steps: {
                        'tambah-lokasi': 1,
                        'gedung-navigasi-outdoor': 1,
                        'lantai-ruangan-navigasi-indoor': 1
                    },
                    lightboxOpen: false,
                    lightboxImg: '',
                    lightboxTitle: '',
                    openLightbox(imgUrl, title) {
                        this.lightboxImg = imgUrl;
                        this.lightboxTitle = title;
                        this.lightboxOpen = true;
                    }
                }" class="mt-8 bg-white rounded-3xl border border-gray-100 p-6 sm:p-8 shadow-sm">

                    <!-- SECTION HEADER -->
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-gray-100">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E9F5EC] text-[#52796F] text-xs font-semibold mb-2">
                                <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <span>Panduan Praktis Administrator</span>
                            </div>
                            <h3 class="text-xl sm:text-2xl font-extrabold text-[#2D3B32] tracking-tight flex items-center gap-2.5">
                                <span>Tutorial Admin SiberMap</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-2xl leading-relaxed">
                                Panduan langkah demi langkah untuk mengelola data lokasi kampus, denah lantai gedung, serta konfigurasi titik dan jalur navigasi interaktif.
                            </p>
                        </div>

                        <!-- TOTAL STEP BADGE -->
                        <div class="flex items-center gap-2 self-start md:self-auto bg-gray-50 px-4 py-2 rounded-2xl border border-gray-200/70 text-xs font-semibold text-gray-600">
                            <span class="w-2 h-2 rounded-full bg-[#52796F] animate-pulse"></span>
                            <span>3 Alur Pengelolaan Utama</span>
                        </div>
                    </div>

                    <!-- 3 STEP MENU TABS -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 my-6">
                        @foreach ($tutorials as $key => $tut)
                            <button type="button"
                                @click="activeTab = '{{ $key }}'"
                                :class="activeTab === '{{ $key }}'
                                    ? 'bg-[#52796F] text-white shadow-md shadow-[#52796F]/20 border-[#52796F]'
                                    : 'bg-gray-50/80 hover:bg-gray-100/80 text-gray-700 border-gray-200/80'"
                                class="flex items-center gap-3.5 p-4 rounded-2xl border text-left transition-all duration-200 group relative overflow-hidden focus:outline-none">
                                
                                <div :class="activeTab === '{{ $key }}' ? 'bg-white/20 text-white' : 'bg-white text-[#52796F] border border-gray-200/60 shadow-xs'"
                                     class="w-12 h-12 rounded-xl flex items-center justify-center text-2xl shrink-0 transition-transform group-hover:scale-105">
                                    {{ $tut['icon'] }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md"
                                              :class="activeTab === '{{ $key }}' ? 'bg-white/20 text-white' : 'bg-gray-200/70 text-gray-600'">
                                            {{ $tut['badge'] }}
                                        </span>
                                        @if($tut['images_count'] > 0)
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full"
                                                  :class="activeTab === '{{ $key }}' ? 'bg-emerald-400/30 text-white' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/60'">
                                                {{ $tut['images_count'] }} Foto
                                            </span>
                                        @else
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full"
                                                  :class="activeTab === '{{ $key }}' ? 'bg-white/20 text-white' : 'bg-amber-50 text-amber-700 border border-amber-200/60'">
                                                Siap Diisi
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="font-bold text-sm mt-1 leading-snug truncate"
                                        :class="activeTab === '{{ $key }}' ? 'text-white' : 'text-[#2D3B32]'">
                                        {{ $tut['title'] }}
                                    </h4>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <!-- TAB CONTENT PANELS -->
                    @foreach ($tutorials as $key => $tut)
                        <div x-show="activeTab === '{{ $key }}'"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             style="{{ $key !== 'tambah-lokasi' ? 'display: none;' : '' }}">

                            <!-- TOP SUMMARY & ACTION SHORTCUT -->
                            <div class="bg-gradient-to-r from-[#F4F6F4] to-gray-50 rounded-2xl p-5 sm:p-6 mb-6 border border-gray-200/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex items-start sm:items-center gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-white text-[#52796F] flex items-center justify-center text-xl shadow-xs border border-gray-100 shrink-0">
                                        {{ $tut['icon'] }}
                                    </div>
                                    <div>
                                        <h4 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                            {{ $tut['title'] }}
                                        </h4>
                                        <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                                            {{ $tut['subtitle'] }}
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ $tut['action_url'] }}"
                                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#3E4E43] text-white font-semibold text-xs sm:text-sm transition shadow-sm shrink-0">
                                    <span>{{ $tut['action_label'] }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            </div>

                            @if ($tut['images_count'] > 0)
                                <!-- INTERACTIVE STEP-BY-STEP IMAGE VIEWER -->
                                <div class="space-y-6">

                                    <!-- STEP PROGRESS BAR / BUTTONS -->
                                    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-thin">
                                        @foreach ($tut['images'] as $imgIndex => $img)
                                            <button type="button"
                                                @click="steps['{{ $key }}'] = {{ $img['step_number'] }}"
                                                :class="steps['{{ $key }}'] === {{ $img['step_number'] }}
                                                    ? 'bg-[#2D3B32] text-white shadow-sm border-[#2D3B32]'
                                                    : 'bg-white hover:bg-gray-100 text-gray-600 border-gray-200'"
                                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border text-xs font-bold transition whitespace-nowrap focus:outline-none">
                                                <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px]"
                                                      :class="steps['{{ $key }}'] === {{ $img['step_number'] }} ? 'bg-white text-[#2D3B32]' : 'bg-gray-100 text-gray-700'">
                                                    {{ $img['step_number'] }}
                                                </span>
                                                <span>{{ $img['info']['title'] ?? 'Langkah ' . $img['step_number'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>

                                    <!-- CURRENT ACTIVE STEP DISPLAY (IMAGES & DETAILS) -->
                                    @foreach ($tut['images'] as $imgIndex => $img)
                                        <div x-show="steps['{{ $key }}'] === {{ $img['step_number'] }}"
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 scale-[0.99]"
                                             x-transition:enter-end="opacity-100 scale-100"
                                             class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
                                             style="{{ $img['step_number'] !== 1 ? 'display: none;' : '' }}">

                                            <!-- IMAGE VIEWER FRAME (8 COLS) -->
                                            <div class="lg:col-span-8 bg-gray-900/5 rounded-2xl p-2.5 sm:p-3 border border-gray-200/80 shadow-xs relative group">
                                                <div class="relative overflow-hidden rounded-xl bg-white border border-gray-200/60 shadow-sm cursor-pointer"
                                                     @click="openLightbox('{{ $img['url'] }}', '{{ addslashes($tut['title'] . ' - ' . ($img['info']['title'] ?? 'Langkah ' . $img['step_number'])) }}')">
                                                    
                                                    <!-- Screenshot Image -->
                                                    <img src="{{ $img['url'] }}"
                                                         alt="{{ $img['info']['title'] ?? 'Langkah ' . $img['step_number'] }}"
                                                         loading="lazy"
                                                         class="w-full h-auto max-h-[500px] object-contain rounded-lg transition-transform duration-300 group-hover:scale-[1.01]">

                                                    <!-- Hover Zoom Overlay Hint -->
                                                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center gap-2 text-white">
                                                        <span class="p-3 rounded-full bg-black/60 backdrop-blur-xs text-sm font-semibold flex items-center gap-2">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                                            </svg>
                                                            <span>Klik untuk Memperbesar Gambar (Full Screen)</span>
                                                        </span>
                                                    </div>

                                                    <!-- Floating Step Pill -->
                                                    <div class="absolute top-3 left-3 bg-[#2D3B32]/90 backdrop-blur-xs text-white text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm border border-white/20">
                                                        Langkah {{ $img['step_number'] }} dari {{ $tut['images_count'] }}
                                                    </div>
                                                </div>

                                                <!-- Hint Text -->
                                                <p class="text-[11px] text-gray-400 mt-2 text-center flex items-center justify-center gap-1.5">
                                                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                    </svg>
                                                    <span>Klik gambar di atas untuk membuka tampilan resolusi penuh dengan mode lightbox.</span>
                                                </p>
                                            </div>

                                            <!-- STEP EXPLANATION & CONTROLS (4 COLS) -->
                                            <div class="lg:col-span-4 flex flex-col justify-between gap-5 bg-[#F9FAF9] p-5 sm:p-6 rounded-2xl border border-gray-200/70">
                                                <div>
                                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-[#52796F]/10 text-[#52796F] text-xs font-bold uppercase tracking-wider mb-2">
                                                        <span>Langkah {{ $img['step_number'] }}</span>
                                                    </div>

                                                    <h5 class="text-lg font-bold text-[#2D3B32] leading-snug">
                                                        {{ $img['info']['title'] ?? 'Langkah ' . $img['step_number'] }}
                                                    </h5>

                                                    <div class="text-xs sm:text-sm text-gray-600 mt-3 leading-relaxed space-y-2">
                                                        <p class="whitespace-pre-line">{{ $img['info']['desc'] ?? 'Ikuti petunjuk pada tangkapan layar di samping.' }}</p>
                                                    </div>

                                                    @if(isset($img['info']['tips']))
                                                        <div class="mt-4 p-3.5 bg-amber-50/80 rounded-xl border border-amber-200/60 text-xs text-amber-900 flex items-start gap-2.5">
                                                            <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                            </svg>
                                                            <div class="leading-relaxed">
                                                                <span class="font-bold text-amber-950">Tips Praktis:</span>
                                                                {{ $img['info']['tips'] }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- PREV / NEXT STEP BUTTONS -->
                                                <div class="pt-4 border-t border-gray-200 flex items-center justify-between gap-3">
                                                    <button type="button"
                                                        @click="steps['{{ $key }}'] = Math.max(1, steps['{{ $key }}'] - 1)"
                                                        :disabled="steps['{{ $key }}'] <= 1"
                                                        :class="steps['{{ $key }}'] <= 1 ? 'opacity-40 cursor-not-allowed bg-gray-100 text-gray-400' : 'bg-white hover:bg-gray-100 text-gray-700 shadow-xs border-gray-200'"
                                                        class="flex-1 py-2 px-3 rounded-xl border font-bold text-xs transition flex items-center justify-center gap-1.5 focus:outline-none">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                                        </svg>
                                                        <span>Sebelumnya</span>
                                                    </button>

                                                    <button type="button"
                                                        @click="steps['{{ $key }}'] = Math.min({{ $tut['images_count'] }}, steps['{{ $key }}'] + 1)"
                                                        :disabled="steps['{{ $key }}'] >= {{ $tut['images_count'] }}"
                                                        :class="steps['{{ $key }}'] >= {{ $tut['images_count'] }} ? 'opacity-40 cursor-not-allowed bg-gray-100 text-gray-400' : 'bg-[#52796F] hover:bg-[#3E4E43] text-white shadow-xs'"
                                                        class="flex-1 py-2 px-3 rounded-xl font-bold text-xs transition flex items-center justify-center gap-1.5 focus:outline-none">
                                                        <span>Selanjutnya</span>
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                    @endforeach

                                    <!-- THUMBNAILS STRIP -->
                                    <div class="pt-4 border-t border-gray-100">
                                        <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">
                                            Daftar Tangkapan Layar Tahapan
                                        </p>
                                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                                            @foreach ($tut['images'] as $img)
                                                <button type="button"
                                                    @click="steps['{{ $key }}'] = {{ $img['step_number'] }}"
                                                    :class="steps['{{ $key }}'] === {{ $img['step_number'] }}
                                                        ? 'ring-2 ring-[#52796F] border-transparent shadow-md'
                                                        : 'border-gray-200 opacity-70 hover:opacity-100'"
                                                    class="relative rounded-xl overflow-hidden border bg-gray-100 aspect-video transition group focus:outline-none">
                                                    <img src="{{ $img['url'] }}"
                                                         alt="Thumb {{ $img['step_number'] }}"
                                                         class="w-full h-full object-cover">
                                                    <span class="absolute bottom-1 right-1 bg-black/70 text-white text-[10px] font-bold px-1.5 py-0.5 rounded">
                                                        #{{ $img['step_number'] }}
                                                    </span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            @else
                                <!-- GRACEFUL EMPTY STATE (SIAP DIISI FOTO OLEH USER) -->
                                <div class="space-y-6">
                                    
                                    <!-- NOTICE FOLDER INFO BOX -->
                                    <div class="bg-gradient-to-r from-emerald-50 via-[#E9F5EC] to-teal-50 rounded-2xl p-6 border border-emerald-200/70 text-emerald-900 shadow-xs">
                                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                            <div class="flex items-start gap-3.5">
                                                <div class="w-12 h-12 rounded-xl bg-white text-emerald-700 flex items-center justify-center shadow-xs shrink-0 border border-emerald-100">
                                                    <svg class="w-6 h-6 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h5 class="font-bold text-base text-emerald-950">
                                                        Folder Tutorial Telah Siap Ditambahkan Foto
                                                    </h5>
                                                    <p class="text-xs sm:text-sm text-emerald-800 mt-1 leading-relaxed">
                                                        Silakan letakkan file tangkapan layar panduan ke dalam folder:
                                                        <code class="px-2 py-0.5 rounded bg-white font-mono text-emerald-900 font-semibold border border-emerald-200">public/{{ $tut['folder'] }}</code>
                                                    </p>
                                                    <p class="text-[11px] text-emerald-700 mt-1 flex items-center gap-1">
                                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                        </svg>
                                                        <span>Beri nama file secara berurutan seperti <span class="font-bold font-mono">1.png</span>, <span class="font-bold font-mono">2.png</span>, <span class="font-bold font-mono">3.png</span>, dst. Foto akan otomatis terdeteksi dan langsung tampil di sini!</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <a href="{{ $tut['action_url'] }}"
                                               class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#52796F] hover:bg-[#3E4E43] text-white font-semibold text-xs rounded-xl shadow-xs transition shrink-0">
                                                <span>{{ $tut['action_label'] }}</span>
                                                <span>→</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- ROADMAP PREVIEW CARDS (ALUR LANGKAH KERJA) -->
                                    <div>
                                        <h5 class="text-sm font-bold text-[#2D3B32] uppercase tracking-wider mb-3 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                            <span>Ringkasan Alur Kerja {{ $tut['title'] }}</span>
                                        </h5>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            @foreach ($tut['steps_info'] as $stepIdx => $stInfo)
                                                <div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-xs hover:border-[#52796F]/50 transition-colors">
                                                    <div class="flex items-center justify-between mb-3">
                                                        <span class="w-8 h-8 rounded-xl bg-[#E9F5EC] text-[#52796F] font-extrabold text-xs flex items-center justify-center">
                                                            {{ $stepIdx }}
                                                        </span>
                                                        <span class="text-[11px] font-semibold text-gray-400">
                                                            Tahap {{ $stepIdx }}
                                                        </span>
                                                    </div>
                                                    <h6 class="font-bold text-sm text-[#2D3B32] mb-1.5">
                                                        {{ $stInfo['title'] }}
                                                    </h6>
                                                    <p class="text-xs text-gray-600 leading-relaxed">
                                                        {{ $stInfo['desc'] }}
                                                    </p>
                                                    @if(isset($stInfo['tips']))
                                                        <div class="mt-3 pt-3 border-t border-gray-100 text-[11px] text-amber-800 flex items-start gap-1.5">
                                                            <svg class="w-3.5 h-3.5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                            </svg>
                                                            <span class="leading-snug">{{ $stInfo['tips'] }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            @endif

                        </div>
                    @endforeach

                    <!-- FULLSCREEN LIGHTBOX MODAL -->
                    <div x-show="lightboxOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         @keydown.escape.window="lightboxOpen = false"
                         class="fixed inset-0 z-50 bg-black/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
                         style="display: none;">

                        <div class="relative max-w-6xl w-full max-h-[92vh] flex flex-col bg-gray-950 rounded-2xl overflow-hidden shadow-2xl border border-white/10"
                             @click.away="lightboxOpen = false">

                            <!-- MODAL TOP BAR -->
                            <div class="px-5 py-3.5 bg-gray-900/90 border-b border-white/10 flex items-center justify-between text-white">
                                <div class="flex items-center gap-2.5 truncate">
                                    <svg class="w-5 h-5 text-gray-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                    </svg>
                                    <h4 class="font-bold text-sm sm:text-base truncate" x-text="lightboxTitle"></h4>
                                </div>
                                <button type="button"
                                        @click="lightboxOpen = false"
                                        class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition text-sm flex items-center gap-1.5 focus:outline-none"
                                        title="Tutup (Esc)">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    <span class="text-xs font-semibold hidden sm:inline">Tutup</span>
                                </button>
                            </div>

                            <!-- MODAL IMAGE VIEWPORT -->
                            <div class="p-3 sm:p-5 overflow-auto flex items-center justify-center bg-black/40 flex-1">
                                <img :src="lightboxImg"
                                     :alt="lightboxTitle"
                                     class="max-w-full max-h-[75vh] object-contain rounded-lg shadow-lg">
                            </div>

                            <!-- MODAL FOOTER HINT -->
                            <div class="px-5 py-2.5 bg-gray-900/80 border-t border-white/10 text-center text-[11px] text-gray-400">
                                Tekan tombol <kbd class="px-1.5 py-0.5 rounded bg-gray-800 text-gray-200 border border-gray-700 font-mono">Esc</kbd> atau klik di luar gambar untuk menutup tampilan pembesar.
                            </div>
                        </div>
                    </div>

                </div>

            </section>

        </main>

    </div>

    <!-- SCRIPT INITIALIZE CHART.JS UNTUK STATISTIK KAMPUS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') {
                console.warn('Chart.js library is not loaded');
                return;
            }

            const locationsData = @json($locationsStats);
            const modernPalette = ['#52796F', '#2A9D8F', '#457B9D', '#F4A261', '#E76F51', '#9B5DE5', '#00BBF9', '#F15BB5'];

            // 1. INISIALISASI PIE / DOUGHNUT CHART PER LOKASI KAMPUS
            locationsData.forEach(function (loc) {
                const canvas = document.getElementById('campusPieChart_' + loc.id);
                if (!canvas) return;

                const hasData = (loc.buildings_count > 0 || loc.rooms_count > 0);
                const chartData = hasData ? [loc.buildings_count, loc.rooms_count] : [1];
                const chartColors = hasData ? ['#52796F', '#F4A261'] : ['#E2E8F0'];
                const hoverColors = hasData ? ['#3E5C54', '#E08A46'] : ['#CBD5E1'];

                new Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: hasData ? ['Gedung', 'Ruangan'] : ['Belum Ada Data'],
                        datasets: [{
                            data: chartData,
                            backgroundColor: chartColors,
                            hoverBackgroundColor: hoverColors,
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            borderRadius: hasData ? 6 : 0,
                            spacing: hasData ? 3 : 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                enabled: hasData,
                                backgroundColor: '#1E293B',
                                titleColor: '#F8FAFC',
                                bodyColor: '#E2E8F0',
                                padding: 10,
                                cornerRadius: 8,
                                displayColors: true,
                                callbacks: {
                                    label: function (ctx) {
                                        const val = ctx.raw || 0;
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                        return ` ${ctx.label}: ${val} unit (${pct}%)`;
                                    }
                                }
                            }
                        },
                        animation: {
                            duration: 1000,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            });

            // 2. INISIALISASI OVERVIEW CHART: DISTRIBUSI GEDUNG PER KAMPUS
            const overviewBuildingsCanvas = document.getElementById('overviewBuildingsChart');
            if (overviewBuildingsCanvas && locationsData.length > 0) {
                new Chart(overviewBuildingsCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: locationsData.map(l => l.name),
                        datasets: [{
                            data: locationsData.map(l => l.buildings_count),
                            backgroundColor: locationsData.map((_, i) => modernPalette[i % modernPalette.length]),
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            borderRadius: 6,
                            spacing: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1E293B',
                                titleColor: '#F8FAFC',
                                bodyColor: '#E2E8F0',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function (ctx) {
                                        const val = ctx.raw || 0;
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                        return ` ${ctx.label}: ${val} Gedung (${pct}%)`;
                                    }
                                }
                            }
                        },
                        animation: { duration: 1100, easing: 'easeOutQuart' }
                    }
                });
            }

            // 3. INISIALISASI OVERVIEW CHART: DISTRIBUSI RUANGAN PER KAMPUS
            const overviewRoomsCanvas = document.getElementById('overviewRoomsChart');
            if (overviewRoomsCanvas && locationsData.length > 0) {
                new Chart(overviewRoomsCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: locationsData.map(l => l.name),
                        datasets: [{
                            data: locationsData.map(l => l.rooms_count),
                            backgroundColor: locationsData.map((_, i) => modernPalette[i % modernPalette.length]),
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            borderRadius: 6,
                            spacing: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1E293B',
                                titleColor: '#F8FAFC',
                                bodyColor: '#E2E8F0',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: function (ctx) {
                                        const val = ctx.raw || 0;
                                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                        return ` ${ctx.label}: ${val} Ruangan (${pct}%)`;
                                    }
                                }
                            }
                        },
                        animation: { duration: 1100, easing: 'easeOutQuart' }
                    }
                });
            }
        });
    </script>
</body>

</html>