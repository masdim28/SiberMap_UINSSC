<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Lokasi Kampus - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- LEAFLET --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'locations'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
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
                                    Tambah Lokasi Kampus
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Tambahkan lokasi titik kampus baru beserta radius geofencing
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ route('locations.index') }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Daftar Lokasi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                <span>Kembali</span>
                            </a>
                        </div>

                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1">

                {{-- ERROR VALIDASI --}}
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 sm:p-5 mb-6 text-xs sm:text-sm">
                        <p class="font-bold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Terdapat kesalahan pada pengisian form:</span>
                        </p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM --}}
                <form action="{{ route('locations.store') }}" method="POST">
                    @csrf

                    {{-- INFORMASI DASAR --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                            Informasi Lokasi
                        </h2>

                        <div class="space-y-4">
                            {{-- NAMA --}}
                            <div>
                                <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Nama Lokasi Kampus <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                       placeholder="Contoh: Kampus Utama UINSSC">
                            </div>

                            {{-- DESKRIPSI --}}
                            <div>
                                <label for="description" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Deskripsi Lokasi
                                </label>
                                <textarea id="description"
                                          name="description"
                                          rows="3"
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                          placeholder="Masukkan deskripsi ringkas lokasi kampus...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- PETA --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                    Pilih Titik Lokasi Kampus
                                </h2>
                                <p class="text-xs text-gray-500">
                                    Cari lokasi atau klik pada peta untuk menentukan titik koordinat kampus. Geser penanda untuk menyesuaikan dengan presisi.
                                </p>
                            </div>
                        </div>

                        {{-- PENCARIAN LOKASI --}}
                        <div class="relative mb-3.5">
                            <div class="flex flex-col sm:flex-row gap-2">
                                <div class="relative flex-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                    </div>
                                    <input type="text"
                                           id="location-search-input"
                                           class="w-full pl-9 pr-8 py-2.5 text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                           placeholder="Ketik nama lokasi, gedung, atau alamat kampus (misal: UIN Siber Syekh Nurjati Cirebon)..."
                                           autocomplete="off">
                                    <button type="button"
                                            id="btn-clear-search"
                                            class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none"
                                            title="Hapus pencarian">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            id="btn-search-location"
                                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-[#84A98C] hover:bg-[#52796F] text-white rounded-xl text-xs font-semibold transition shadow-xs">
                                        <svg id="icon-search" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                        </svg>
                                        <svg id="icon-loading" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                        </svg>
                                        <span>Cari</span>
                                    </button>

                                    <button type="button"
                                            id="btn-current-location"
                                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition border border-gray-200"
                                            title="Gunakan lokasi perangkat saat ini">
                                        <svg class="w-4 h-4 text-[#52796F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="hidden sm:inline">Lokasi Saya</span>
                                    </button>
                                </div>
                            </div>

                            {{-- HASIL PENCARIAN DROPDOWN --}}
                            <div id="search-results-dropdown" class="hidden absolute left-0 right-0 top-full mt-1.5 z-30 bg-white border border-gray-200 rounded-xl shadow-xl overflow-hidden">
                                <div id="search-results-list" class="max-h-64 overflow-y-auto divide-y divide-gray-100 text-xs">
                                </div>
                            </div>
                        </div>

                        {{-- MAP --}}
                        <div id="map" class="w-full rounded-xl border border-gray-200 z-10" style="height: 380px;"></div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            {{-- LATITUDE --}}
                            <div>
                                <label for="latitude" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Latitude <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       step="any"
                                       id="latitude"
                                       name="latitude"
                                       value="{{ old('latitude') }}"
                                       required
                                       placeholder="Klik di peta atau cari lokasi..."
                                       class="w-full text-xs font-mono rounded-xl border-gray-300 bg-white text-gray-700 focus:border-[#84A98C] focus:ring-[#84A98C]">
                            </div>

                            {{-- LONGITUDE --}}
                            <div>
                                <label for="longitude" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Longitude <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       step="any"
                                       id="longitude"
                                       name="longitude"
                                       value="{{ old('longitude') }}"
                                       required
                                       placeholder="Klik di peta atau cari lokasi..."
                                       class="w-full text-xs font-mono rounded-xl border-gray-300 bg-white text-gray-700 focus:border-[#84A98C] focus:ring-[#84A98C]">
                            </div>
                        </div>
                    </div>

                    {{-- RADIUS --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                            Radius Wilayah Kampus
                        </h2>

                        <div class="max-w-md">
                            <label for="radius" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Radius Wilayah (Meter) <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   id="radius"
                                   name="radius"
                                   min="1"
                                   max="10000"
                                   value="{{ old('radius', 300) }}"
                                   required
                                   class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">

                            <p class="text-[11px] text-gray-500 mt-2 leading-relaxed">
                                Radius ini digunakan untuk mendeteksi geofencing apakah pengguna berada di dalam lingkungan kampus.
                            </p>
                        </div>
                    </div>

                    {{-- ORIENTASI KOMPAS DENAH (ARAH UTARA) --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] flex items-center gap-2">
                                    <svg class="w-5 h-5 text-[#52796F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                        <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                        <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                        <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                        <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                                    </svg>
                                    <span>Orientasi Kompas Denah (Arah Utara)</span>
                                </h2>
                                <p class="text-xs text-gray-500 mt-1">
                                    Tentukan arah mata angin Utara yang sebenarnya pada denah kampus ini (0° - 360°). Denah setiap lantai gedung akan otomatis menyesuaikan orientasi kompasnya sesuai rotasi gedung.
                                </p>
                            </div>
                            <span id="compass-badge-val" class="px-3 py-1 rounded-full text-xs font-bold bg-[#E9F5EC] text-[#52796F] border border-emerald-200 self-start sm:self-auto shrink-0">
                                {{ old('compass_bearing', 0) }}°
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                            {{-- Visual Interactive Dial --}}
                            <div class="md:col-span-5 flex flex-col items-center justify-center p-4 rounded-2xl bg-gradient-to-b from-gray-50 to-emerald-50/30 border border-gray-200/80">
                                <div class="relative w-44 h-44 select-none cursor-grab active:cursor-grabbing flex items-center justify-center" id="compass-dial-container" title="Putar atau klik untuk mengarahkan jarum Utara">
                                    <svg class="w-full h-full" viewBox="0 0 160 160">
                                        <circle cx="80" cy="80" r="74" fill="#ffffff" stroke="#cbd5e1" stroke-width="2" />
                                        <circle cx="80" cy="80" r="66" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1" />
                                        <text x="80" y="24" text-anchor="middle" font-size="12" font-weight="bold" fill="#ef4444">U</text>
                                        <text x="142" y="84" text-anchor="middle" font-size="11" font-weight="bold" fill="#475569">T</text>
                                        <text x="80" y="146" text-anchor="middle" font-size="11" font-weight="bold" fill="#475569">S</text>
                                        <text x="18" y="84" text-anchor="middle" font-size="11" font-weight="bold" fill="#475569">B</text>
                                        <line x1="80" y1="12" x2="80" y2="18" stroke="#ef4444" stroke-width="2" />
                                        <line x1="148" y1="80" x2="142" y2="80" stroke="#94a3b8" stroke-width="2" />
                                        <line x1="80" y1="148" x2="80" y2="142" stroke="#94a3b8" stroke-width="2" />
                                        <line x1="12" y1="80" x2="18" y2="80" stroke="#94a3b8" stroke-width="2" />
                                    </svg>

                                    <div id="compass-visual-needle" class="absolute inset-0 flex items-center justify-center pointer-events-none transition-transform duration-100" style="transform: rotate({{ old('compass_bearing', 0) }}deg);">
                                        <svg class="w-28 h-28 drop-shadow-md" viewBox="0 0 24 24" fill="none">
                                            <polygon points="12,2 8.5,12 12,9.5" fill="#ef4444" />
                                            <polygon points="12,2 15.5,12 12,9.5" fill="#dc2626" />
                                            <polygon points="12,22 8.5,12 12,14.5" fill="#94a3b8" />
                                            <polygon points="12,22 15.5,12 12,14.5" fill="#64748b" />
                                            <circle cx="12" cy="12" r="2.5" fill="#0f172a" stroke="#ffffff" stroke-width="1.2" />
                                        </svg>
                                    </div>
                                </div>
                                <span class="text-[11px] text-gray-400 mt-2 text-center">
                                    Putar / klik jarum kompas atau gunakan slider di samping
                                </span>
                            </div>

                            {{-- Numeric Input, Slider & Presets --}}
                            <div class="md:col-span-7 space-y-4">
                                <div>
                                    <label for="compass_bearing" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Sudut Derajat Arah Utara (0° - 360°)
                                    </label>
                                    <div class="relative max-w-xs">
                                        <input type="number"
                                               id="compass_bearing"
                                               name="compass_bearing"
                                               min="0"
                                               max="360"
                                               step="0.5"
                                               value="{{ old('compass_bearing', 0) }}"
                                               class="w-full pr-12 text-xs sm:text-sm font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                                            derajat (°)
                                        </span>
                                    </div>
                                </div>

                                {{-- Slider --}}
                                <div>
                                    <div class="flex items-center justify-between text-[11px] font-semibold text-gray-400 mb-1">
                                        <span>0° (Atas)</span>
                                        <span>90° (Kanan)</span>
                                        <span>180° (Bawah)</span>
                                        <span>270° (Kiri)</span>
                                        <span>360°</span>
                                    </div>
                                    <input type="range"
                                           id="compass_bearing_slider"
                                           min="0"
                                           max="360"
                                           step="1"
                                           value="{{ old('compass_bearing', 0) }}"
                                           class="w-full accent-[#52796F] cursor-pointer">
                                </div>

                                {{-- Preset Buttons --}}
                                <div>
                                    <p class="text-xs font-semibold text-gray-600 mb-2">Preset Cepat:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" onclick="setCompassBearing(0)" class="compass-preset-btn px-2.5 py-1.5 rounded-lg text-xs font-medium bg-gray-100 hover:bg-[#E9F5EC] hover:text-[#52796F] text-gray-700 border border-gray-200 transition">
                                            0° (Utara Atas)
                                        </button>
                                        <button type="button" onclick="setCompassBearing(90)" class="compass-preset-btn px-2.5 py-1.5 rounded-lg text-xs font-medium bg-gray-100 hover:bg-[#E9F5EC] hover:text-[#52796F] text-gray-700 border border-gray-200 transition">
                                            90° (Utara Kanan / Timur)
                                        </button>
                                        <button type="button" onclick="setCompassBearing(180)" class="compass-preset-btn px-2.5 py-1.5 rounded-lg text-xs font-medium bg-gray-100 hover:bg-[#E9F5EC] hover:text-[#52796F] text-gray-700 border border-gray-200 transition">
                                            180° (Utara Bawah / Selatan)
                                        </button>
                                        <button type="button" onclick="setCompassBearing(270)" class="compass-preset-btn px-2.5 py-1.5 rounded-lg text-xs font-medium bg-gray-100 hover:bg-[#E9F5EC] hover:text-[#52796F] text-gray-700 border border-gray-200 transition">
                                            270° (Utara Kiri / Barat)
                                        </button>
                                    </div>
                                </div>

                                <div class="p-3 bg-emerald-50/70 border border-emerald-200/70 rounded-xl text-[11px] text-emerald-900 leading-relaxed flex items-start gap-2">
                                    <svg class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>
                                        <strong>Sinkronisasi Otomatis ke Lantai:</strong> Setiap lantai gedung di kampus ini akan otomatis mengkalkulasi arah Utaranya sendiri berdasarkan rumus: <code>(Arah Kampus − Rotasi Gedung)</code> sehingga denah indoor selalu akurat terhadap medan nyata.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   {{ old('status', true) ? 'checked' : '' }}
                                   class="rounded-md border-gray-300 text-[#84A98C] focus:ring-[#84A98C] w-4 h-4">
                            <span class="text-xs sm:text-sm font-semibold text-[#2D3B32]">
                                Set sebagai Lokasi Kampus Aktif
                            </span>
                        </label>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ route('locations.index') }}"
                           class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-5 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                            Simpan Lokasi Kampus
                        </button>
                    </div>

                </form>

            </main>

        </div>

    </div>

    {{-- LEAFLET SCRIPT --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const radiusInput = document.getElementById('radius');

        const searchInput = document.getElementById('location-search-input');
        const btnSearch = document.getElementById('btn-search-location');
        const btnClear = document.getElementById('btn-clear-search');
        const btnCurrentLocation = document.getElementById('btn-current-location');
        const searchResultsDropdown = document.getElementById('search-results-dropdown');
        const searchResultsList = document.getElementById('search-results-list');
        const iconSearch = document.getElementById('icon-search');
        const iconLoading = document.getElementById('icon-loading');

        const initialLatitude = parseFloat(latitudeInput.value) || -6.7320;
        const initialLongitude = parseFloat(longitudeInput.value) || 108.5523;
        const initialZoom = latitudeInput.value ? 16 : 14;

        const map = L.map('map').setView([initialLatitude, initialLongitude], initialZoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;
        let radiusCircle = null;

        function setMarkerAndCircle(lat, lng, labelText = null) {
            const radius = parseFloat(radiusInput.value) || 300;

            if (marker !== null) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function(e) {
                    const pos = e.target.getLatLng();
                    updateCoordinates(pos.lat, pos.lng, 'Lokasi Kampus');
                });
            }

            if (radiusCircle !== null) {
                radiusCircle.setLatLng([lat, lng]);
                radiusCircle.setRadius(radius);
            } else {
                radiusCircle = L.circle([lat, lng], {
                    radius: radius,
                    color: '#52796F',
                    fillColor: '#84A98C',
                    fillOpacity: 0.25
                }).addTo(map);
            }

            const title = labelText || 'Titik Lokasi Kampus';
            marker.bindPopup(`
                <div class="text-xs">
                    <strong class="text-gray-900">${title}</strong>
                    <div class="text-gray-500 mt-1 font-mono text-[11px]">
                        Lat: ${lat.toFixed(7)}<br>
                        Lng: ${lng.toFixed(7)}
                    </div>
                    <div class="text-[10px] text-emerald-600 mt-1">
                        (Geser marker untuk menyesuaikan titik)
                    </div>
                </div>
            `).openPopup();
        }

        function updateCoordinates(lat, lng, labelText = null) {
            latitudeInput.value = parseFloat(lat).toFixed(7);
            longitudeInput.value = parseFloat(lng).toFixed(7);
            setMarkerAndCircle(lat, lng, labelText);
        }

        if (latitudeInput.value && longitudeInput.value) {
            const lat = parseFloat(latitudeInput.value);
            const lng = parseFloat(longitudeInput.value);
            updateCoordinates(lat, lng, 'Titik Lokasi');
        }

        map.on('click', function(e) {
            updateCoordinates(e.latlng.lat, e.latlng.lng, 'Titik Lokasi Baru');
        });

        radiusInput.addEventListener('input', function() {
            if (radiusCircle) {
                const radius = parseFloat(this.value) || 0;
                radiusCircle.setRadius(radius);
            }
        });

        function updateFromInput() {
            const lat = parseFloat(latitudeInput.value);
            const lng = parseFloat(longitudeInput.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                setMarkerAndCircle(lat, lng, 'Titik Lokasi');
                map.setView([lat, lng], Math.max(map.getZoom(), 15));
            }
        }
        latitudeInput.addEventListener('change', updateFromInput);
        longitudeInput.addEventListener('change', updateFromInput);

        // Pencarian Lokasi
        function performSearch() {
            const query = searchInput.value.trim();
            if (!query) {
                searchInput.focus();
                return;
            }

            setLoading(true);
            searchResultsDropdown.classList.remove('hidden');
            searchResultsList.innerHTML = `
                <div class="p-3 text-center text-gray-500 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 animate-spin text-[#84A98C]" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span>Mencari lokasi "${escapeHtml(query)}"...</span>
                </div>
            `;

            const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=6&addressdetails=1`;

            fetch(url, {
                headers: {
                    'Accept-Language': 'id, en'
                }
            })
            .then(res => res.json())
            .then(data => {
                setLoading(false);
                if (!data || data.length === 0) {
                    searchResultsList.innerHTML = `
                        <div class="p-3 text-center text-gray-500">
                            Lokasi tidak ditemukan. Coba gunakan nama tempat atau kata kunci lain.
                        </div>
                    `;
                    return;
                }

                searchResultsList.innerHTML = '';
                data.forEach(item => {
                    const lat = parseFloat(item.lat);
                    const lon = parseFloat(item.lon);
                    const name = item.name || item.display_name.split(',')[0];
                    const address = item.display_name;

                    const itemEl = document.createElement('div');
                    itemEl.className = 'p-3 hover:bg-emerald-50 cursor-pointer transition text-left';
                    itemEl.innerHTML = `
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#52796F] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div class="min-w-0 flex-1">
                                <div class="font-semibold text-gray-900 truncate">${escapeHtml(name)}</div>
                                <div class="text-[11px] text-gray-500 line-clamp-2 mt-0.5">${escapeHtml(address)}</div>
                                <div class="text-[10px] text-[#52796F] font-mono mt-1 font-medium">Koordinat: ${lat.toFixed(6)}, ${lon.toFixed(6)}</div>
                            </div>
                        </div>
                    `;

                    itemEl.addEventListener('click', () => {
                        updateCoordinates(lat, lon, name);
                        map.setView([lat, lon], 17);
                        searchInput.value = name;
                        btnClear.classList.remove('hidden');
                        searchResultsDropdown.classList.add('hidden');
                    });

                    searchResultsList.appendChild(itemEl);
                });
            })
            .catch(err => {
                setLoading(false);
                searchResultsList.innerHTML = `
                    <div class="p-3 text-center text-red-500">
                        Terjadi kesalahan koneksi saat mencari lokasi. Silakan coba lagi.
                    </div>
                `;
            });
        }

        function setLoading(isLoading) {
            if (isLoading) {
                iconSearch.classList.add('hidden');
                iconLoading.classList.remove('hidden');
                btnSearch.disabled = true;
            } else {
                iconSearch.classList.remove('hidden');
                iconLoading.classList.add('hidden');
                btnSearch.disabled = false;
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text.replace(/&/g, "&amp;")
                       .replace(/</g, "&lt;")
                       .replace(/>/g, "&gt;")
                       .replace(/"/g, "&quot;")
                       .replace(/'/g, "&#039;");
        }

        btnSearch.addEventListener('click', performSearch);
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                performSearch();
            }
        });

        searchInput.addEventListener('input', function() {
            if (this.value.length > 0) {
                btnClear.classList.remove('hidden');
            } else {
                btnClear.classList.add('hidden');
                searchResultsDropdown.classList.add('hidden');
            }
        });

        btnClear.addEventListener('click', function() {
            searchInput.value = '';
            btnClear.classList.add('hidden');
            searchResultsDropdown.classList.add('hidden');
            searchInput.focus();
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResultsDropdown.contains(e.target) && !btnSearch.contains(e.target)) {
                searchResultsDropdown.classList.add('hidden');
            }
        });

        // Deteksi Lokasi Perangkat
        btnCurrentLocation.addEventListener('click', function() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung deteksi lokasi (Geolocation).');
                return;
            }

            btnCurrentLocation.classList.add('opacity-50');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    btnCurrentLocation.classList.remove('opacity-50');
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    updateCoordinates(lat, lng, 'Lokasi Perangkat Anda');
                    map.setView([lat, lng], 17);
                },
                function(error) {
                    btnCurrentLocation.classList.remove('opacity-50');
                    let msg = 'Gagal mendeteksi lokasi.';
                    if (error.code === error.PERMISSION_DENIED) {
                        msg = 'Izin akses lokasi ditolak oleh browser.';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        msg = 'Informasi lokasi tidak tersedia.';
                    } else if (error.code === error.TIMEOUT) {
                        msg = 'Waktu permintaan lokasi habis.';
                    }
                    alert(msg);
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        });

        // Interactive Compass Dial Logic
        const compassInput = document.getElementById('compass_bearing');
        const compassSlider = document.getElementById('compass_bearing_slider');
        const compassNeedle = document.getElementById('compass-visual-needle');
        const compassBadge = document.getElementById('compass-badge-val');
        const compassContainer = document.getElementById('compass-dial-container');

        window.setCompassBearing = function(deg) {
            deg = Math.round((((parseFloat(deg) || 0) % 360) + 360) % 360 * 10) / 10;
            if (compassInput) compassInput.value = deg;
            if (compassSlider) compassSlider.value = Math.round(deg);
            if (compassNeedle) compassNeedle.style.transform = `rotate(${deg}deg)`;
            if (compassBadge) compassBadge.textContent = `${deg}°`;
        };

        if (compassInput) {
            compassInput.addEventListener('input', function() {
                setCompassBearing(this.value);
            });
        }

        if (compassSlider) {
            compassSlider.addEventListener('input', function() {
                setCompassBearing(this.value);
            });
        }

        if (compassContainer) {
            let isDraggingDial = false;

            function updateAngleFromEvent(e) {
                const rect = compassContainer.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                const dx = clientX - centerX;
                const dy = clientY - centerY;
                let angle = Math.atan2(dx, -dy) * (180 / Math.PI);
                if (angle < 0) angle += 360;
                setCompassBearing(angle);
            }

            compassContainer.addEventListener('mousedown', function(e) {
                isDraggingDial = true;
                updateAngleFromEvent(e);
            });

            window.addEventListener('mousemove', function(e) {
                if (isDraggingDial) {
                    updateAngleFromEvent(e);
                }
            });

            window.addEventListener('mouseup', function() {
                isDraggingDial = false;
            });

            compassContainer.addEventListener('touchstart', function(e) {
                isDraggingDial = true;
                updateAngleFromEvent(e);
            }, { passive: true });

            window.addEventListener('touchmove', function(e) {
                if (isDraggingDial) {
                    updateAngleFromEvent(e);
                }
            }, { passive: true });

            window.addEventListener('touchend', function() {
                isDraggingDial = false;
            });
        }
    </script>

</body>

</html>