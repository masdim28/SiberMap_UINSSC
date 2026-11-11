<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Lantai - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                                    Tambah Lantai
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Tambahkan lantai baru ke dalam struktur gedung kampus
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ $selectedBuilding ? route('buildings.show', $selectedBuilding) : route('floors.index') }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali">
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
            <main class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1">

                {{-- ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 sm:p-5 mb-6 text-xs sm:text-sm">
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

                {{-- CARD FORM --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">

                    <form action="{{ route('floors.store') }}" method="POST">
                        @csrf

                        <div class="space-y-5">

                            {{-- GEDUNG --}}
                            <div>
                                <label for="building_id" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Pilih Gedung <span class="text-red-500">*</span>
                                </label>
                                <select name="building_id"
                                        id="building_id"
                                        required
                                        class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    <option value="">-- Pilih Gedung --</option>
                                    @foreach ($buildings as $building)
                                        <option value="{{ $building->id }}"
                                            {{ old('building_id', $selectedBuilding?->id) == $building->id ? 'selected' : '' }}>
                                            {{ $building->name }}
                                            @if($building->code) ({{ $building->code }}) @endif
                                            — {{ $building->location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('building_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- GRID NOMOR & NAMA LANTAI --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- NOMOR LANTAI --}}
                                <div>
                                    <label for="floor_number" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nomor Lantai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           name="floor_number"
                                           id="floor_number"
                                           value="{{ old('floor_number') }}"
                                           min="1"
                                           max="100"
                                           required
                                           placeholder="Contoh: 1"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    <p class="mt-1 text-[11px] text-gray-400">
                                        Gunakan angka 1 untuk lantai dasar/pertama, 2 untuk lantai kedua, dst.
                                    </p>
                                    @error('floor_number')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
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
                       value="{{ old('real_width_m') }}"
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
                       value="{{ old('real_height_m') }}"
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
                                {{-- NAMA LANTAI --}}
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nama Lantai <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name') }}"
                                           required
                                           placeholder="Contoh: Lantai 1"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- INFO BOX --}}
                            <div class="bg-[#E9F5EC] border border-[#84A98C]/30 rounded-xl p-4 flex gap-3 items-start">
                                <div class="w-8 h-8 rounded-lg bg-white/80 text-[#52796F] flex items-center justify-center shrink-0 shadow-xs">
                                    <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                </div>
                                <div class="text-xs text-[#2D3B32]">
                                    <p class="font-bold mb-0.5">Langkah Berikutnya</p>
                                    <p class="text-gray-600 leading-relaxed">
                                        Setelah lantai berhasil disimpan, Anda dapat mengunggah denah denah serta menambahkan ruangan-ruangan secara interaktif.
                                    </p>
                                </div>
                            </div>

                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-end gap-2.5">
                            <a href="{{ $selectedBuilding ? route('buildings.show', $selectedBuilding) : route('floors.index') }}"
                               class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-5 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                Simpan Lantai
                            </button>
                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

</body>

</html>