<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Lokasi Kampus - SiberMap UINSSC</title>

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
                           @foreach($items as $item)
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
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-1">
                            Pilih Titik Lokasi Kampus
                        </h2>
                        <p class="text-xs text-gray-500 mb-4">
                            Klik pada peta untuk menentukan pusat titik lokasi kampus.
                        </p>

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
                                       readonly
                                       placeholder="Klik di peta..."
                                       class="w-full text-xs font-mono rounded-xl border-gray-200 bg-gray-50 text-gray-700 focus:border-[#84A98C] focus:ring-[#84A98C]">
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
                                       readonly
                                       placeholder="Klik di peta..."
                                       class="w-full text-xs font-mono rounded-xl border-gray-200 bg-gray-50 text-gray-700 focus:border-[#84A98C] focus:ring-[#84A98C]">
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

        const initialLatitude = parseFloat(latitudeInput.value) || -6.7320;
        const initialLongitude = parseFloat(longitudeInput.value) || 108.5523;
        const initialZoom = 14;

        const map = L.map('map').setView([initialLatitude, initialLongitude], initialZoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;
        let radiusCircle = null;

        if (latitudeInput.value && longitudeInput.value) {
            const lat = parseFloat(latitudeInput.value);
            const lng = parseFloat(longitudeInput.value);
            updateMapPosition(lat, lng);
        }

        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            latitudeInput.value = lat.toFixed(7);
            longitudeInput.value = lng.toFixed(7);

            updateMapPosition(lat, lng);
        });

        radiusInput.addEventListener('input', function() {
            if (radiusCircle) {
                const radius = parseFloat(this.value) || 0;
                radiusCircle.setRadius(radius);
            }
        });

        function updateMapPosition(lat, lng) {
            const radius = parseFloat(radiusInput.value) || 300;

            if (marker !== null) {
                map.removeLayer(marker);
            }
            if (radiusCircle !== null) {
                map.removeLayer(radiusCircle);
            }

            marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup(`<b>Lokasi Kampus</b><br>Lat: ${lat.toFixed(7)}<br>Lng: ${lng.toFixed(7)}`).openPopup();

            radiusCircle = L.circle([lat, lng], {
                radius: radius,
                color: '#52796F',
                fillColor: '#84A98C',
                fillOpacity: 0.25
            }).addTo(map);
        }
    </script>

</body>

</html>