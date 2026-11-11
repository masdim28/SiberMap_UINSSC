<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Lantai - {{ $floor->name }} - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'floors'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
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
                                    Edit {{ $floor->name }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Gedung: {{ $floor->building->name }}
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ route('buildings.show', $floor->building) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Gedung">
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
            <main class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1 space-y-6">

                {{-- ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 sm:p-5 text-xs sm:text-sm">
                        <p class="font-bold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Terdapat kesalahan pada pengisian form:</span>
                        </p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM EDIT LANTAI --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                        Informasi Lantai
                    </h2>

                    <form action="{{ route('floors.update', $floor) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">

                            {{-- GEDUNG --}}
                            <div>
                                <label for="building_id" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Gedung <span class="text-red-500">*</span>
                                </label>
                                <select id="building_id"
                                        name="building_id"
                                        required
                                        class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @foreach ($buildings as $building)
                                        <option value="{{ $building->id }}"
                                            {{ old('building_id', $floor->building_id) == $building->id ? 'selected' : '' }}>
                                            {{ $building->name }}
                                            @if ($building->location)
                                                — {{ $building->location->name }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('building_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NOMOR & NAMA LANTAI --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- NOMOR LANTAI --}}
                                <div>
                                    <label for="floor_number" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nomor Lantai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           id="floor_number"
                                           name="floor_number"
                                           min="1"
                                           max="100"
                                           required
                                           value="{{ old('floor_number', $floor->floor_number) }}"
                                           placeholder="Contoh: 1"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @error('floor_number')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- NAMA LANTAI --}}
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nama Lantai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           required
                                           value="{{ old('name', $floor->name) }}"
                                           placeholder="Contoh: Lantai 1 / Ground Floor"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            {{-- UKURAN REFERENSI LANTAI --}}
<div class="mt-1">
    <div class="mb-2">
        <label class="block text-xs font-semibold text-gray-700">
            Ukuran Referensi Lantai
            <span class="text-gray-400 font-normal">(opsional)</span>
        </label>

        <p class="mt-1 text-[11px] text-gray-400 leading-relaxed">
            Digunakan sebagai acuan skala untuk menghitung jarak jalur navigasi
            pada denah dalam satuan meter.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- LEBAR --}}
        <div>
            <label for="real_width_m"
                   class="block text-xs font-semibold text-gray-700 mb-1.5">
                Lebar / Panjang Horizontal
            </label>

            <div class="relative">
                <input type="number"
                       name="real_width_m"
                       id="real_width_m"
                       value="{{ old('real_width_m', $floor->real_width_m) }}"
                       min="0.01"
                       max="10000"
                       step="0.01"
                       placeholder="Contoh: 30"
                       class="w-full pr-14 text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">

                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">
                    meter
                </span>
            </div>

            @error('real_width_m')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- TINGGI --}}
        <div>
            <label for="real_height_m"
                   class="block text-xs font-semibold text-gray-700 mb-1.5">
                Tinggi / Panjang Vertikal
            </label>

            <div class="relative">
                <input type="number"
                       name="real_height_m"
                       id="real_height_m"
                       value="{{ old('real_height_m', $floor->real_height_m) }}"
                       min="0.01"
                       max="10000"
                       step="0.01"
                       placeholder="Contoh: 20"
                       class="w-full pr-14 text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">

                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">
                    meter
                </span>
            </div>

            @error('real_height_m')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

                            {{-- ORIENTASI KOMPAS LANTAI (ARAH UTARA) --}}
                            <div class="mt-4 pt-4 border-t border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-semibold text-gray-700">
                                        Orientasi Kompas Lantai (Arah Utara)
                                    </label>
                                    @php
                                        $autoBearing = round($floor->effective_compass_bearing, 1);
                                    @endphp
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Otomatis saat ini: {{ $autoBearing }}°
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-400 leading-relaxed mb-3">
                                    Secara default, arah kompas lantai ini dihitung <strong>otomatis</strong> dari orientasi kampus ({{ round($floor->building->location->compass_bearing ?? 0) }}°) dikurangi rotasi gedung ({{ round($floor->building->rotation ?? 0) }}°). Kosongkan jika ingin tetap otomatis, atau tentukan derajat khusus jika denah lantai memiliki arah berbeda.
                                </p>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                                    <div>
                                        <div class="relative">
                                            <input type="number"
                                                   name="compass_bearing"
                                                   id="compass_bearing"
                                                   value="{{ old('compass_bearing', $floor->compass_bearing) }}"
                                                   min="0"
                                                   max="360"
                                                   step="0.5"
                                                   placeholder="Otomatis ({{ $autoBearing }}°)"
                                                   class="w-full pr-14 text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">
                                                derajat (°)
                                            </span>
                                        </div>
                                        @error('compass_bearing')
                                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" onclick="document.getElementById('compass_bearing').value = '';" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition border border-gray-200">
                                            ↺ Set Otomatis
                                        </button>
                                        <span class="text-[11px] text-gray-500">
                                            {{ $floor->compass_bearing !== null ? 'Menggunakan nilai manual' : 'Menggunakan perhitungan otomatis' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="text-xs font-bold text-amber-900 flex items-center gap-1.5 mb-1">
                                            <svg class="w-4 h-4 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                            </svg>
                                            <span>Batas Bentuk Denah Lantai (Floor Outline / Contour)</span>
                                        </div>
                                        <p class="text-[11px] text-amber-800 leading-relaxed">
                                            Bentuk garis batas denah lantai dapat disesuaikan dengan lekukan denah asli (Persegi, Bentuk L, Bentuk U, atau kustom titik sudut) langsung pada kanvas denah.
                                        </p>
                                    </div>
                                    <a href="{{ route('floors.show', $floor) }}"
                                       class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                                        <span>Buka Editor Denah</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>

                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-end gap-2.5">
                            <a href="{{ route('buildings.show', $floor->building) }}"
                               class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-5 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>

            </main>

        </div>

    </div>

</body>

</html>
