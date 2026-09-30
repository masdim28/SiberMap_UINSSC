<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Gedung - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'buildings'])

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
                                    Tambah Gedung
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Tambahkan gedung baru ke lokasi kampus SiberMap
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ $selectedLocation ? route('locations.show', $selectedLocation) : route('locations.index') }}"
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

            <!-- Main Content -->
            <main class="max-w-5xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1">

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
                <form action="{{ route('buildings.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden">

                        {{-- INFORMASI DASAR --}}
                        <div class="p-5 sm:p-6 border-b border-gray-100">
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                Informasi Gedung
                            </h2>
                            <p class="text-xs text-gray-500 mt-1">
                                Masukkan informasi dasar gedung.
                            </p>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5">

                            {{-- LOKASI KAMPUS --}}
                            <div>
                                <label for="location_id" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Lokasi Kampus <span class="text-red-500">*</span>
                                </label>
                                <select name="location_id"
                                        id="location_id"
                                        class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                        required>
                                    <option value="">-- Pilih Lokasi Kampus --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}"
                                            {{ old('location_id', $selectedLocation?->id) == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- NAMA + KODE --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nama Gedung <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name') }}"
                                           placeholder="Contoh: Gedung Rektorat"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                           required>
                                </div>

                                <div>
                                    <label for="code" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Kode Gedung
                                    </label>
                                    <input type="text"
                                           name="code"
                                           id="code"
                                           value="{{ old('code') }}"
                                           placeholder="Contoh: RKT"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                </div>
                            </div>

                            {{-- DESKRIPSI --}}
                            <div>
                                <label for="description" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Deskripsi Gedung
                                </label>
                                <textarea name="description"
                                          id="description"
                                          rows="3"
                                          placeholder="Masukkan deskripsi gedung..."
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">{{ old('description') }}</textarea>
                            </div>

                            {{-- FOTO GEDUNG --}}
                            <div>
                                <label for="image" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Foto Gedung
                                </label>
                                <input type="file"
                                       name="image"
                                       id="image"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="w-full text-xs text-gray-500 border border-gray-200 rounded-xl p-2 bg-gray-50/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E9F5EC] file:text-[#52796F] hover:file:bg-[#84A98C] hover:file:text-white transition">
                                <p class="text-[11px] text-gray-400 mt-1">
                                    Format: JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                                </p>
                            </div>

                            {{-- PANORAMA --}}
                            <div>
                                <label for="panorama" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Panorama 360 Gedung <span class="font-normal text-gray-400">(Opsional)</span>
                                </label>
                                <input type="file"
                                       name="panorama"
                                       id="panorama"
                                       accept="image/jpeg,image/png,image/webp"
                                       class="w-full text-xs text-gray-500 border border-gray-200 rounded-xl p-2 bg-gray-50/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E9F5EC] file:text-[#52796F] hover:file:bg-[#84A98C] hover:file:text-white transition">
                                <p class="text-[11px] text-gray-400 mt-1">
                                    Upload gambar panorama/equirectangular jika tersedia. Maksimal 15 MB.
                                </p>
                            </div>

                        </div>

                        {{-- KOORDINAT --}}
                        <div class="p-5 sm:p-6 border-t border-b border-gray-100 bg-[#F8FAFC]">
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                Koordinat Gedung
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5 mb-4">
                                Koordinat bersifat opsional. Posisi utama gedung pada denah menggunakan posisi X dan Y.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="latitude" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Latitude
                                    </label>
                                    <input type="text"
                                           name="latitude"
                                           id="latitude"
                                           value="{{ old('latitude') }}"
                                           placeholder="-6.7320000"
                                           class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                </div>

                                <div>
                                    <label for="longitude" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Longitude
                                    </label>
                                    <input type="text"
                                           name="longitude"
                                           id="longitude"
                                           value="{{ old('longitude') }}"
                                           placeholder="108.5523000"
                                           class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                </div>
                            </div>
                        </div>

                        {{-- POSISI DENAH --}}
                        <div class="p-5 sm:p-6 border-b border-gray-100">
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                Posisi Gedung pada Denah
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5 mb-4">
                                Nilai ini menentukan posisi awal dan ukuran kotak gedung pada canvas denah kampus.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="position_x" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Posisi X
                                    </label>
                                    <input type="number"
                                           name="position_x"
                                           id="position_x"
                                           value="{{ old('position_x', 50) }}"
                                           min="0"
                                           step="1"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                </div>

                                <div>
                                    <label for="position_y" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Posisi Y
                                    </label>
                                    <input type="number"
                                           name="position_y"
                                           id="position_y"
                                           value="{{ old('position_y', 50) }}"
                                           min="0"
                                           step="1"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="width" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Lebar Gedung
                                    </label>
                                    <div class="relative flex items-center">
                                        <input type="number"
                                               name="width"
                                               id="width"
                                               value="{{ old('width', 150) }}"
                                               min="50"
                                               step="1"
                                               class="w-full text-xs sm:text-sm rounded-xl border-gray-300 pr-10 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                        <span class="absolute right-3 text-xs text-gray-400 font-medium">px</span>
                                    </div>
                                </div>

                                <div>
                                    <label for="height" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Tinggi Gedung
                                    </label>
                                    <div class="relative flex items-center">
                                        <input type="number"
                                               name="height"
                                               id="height"
                                               value="{{ old('height', 100) }}"
                                               min="50"
                                               step="1"
                                               class="w-full text-xs sm:text-sm rounded-xl border-gray-300 pr-10 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                        <span class="absolute right-3 text-xs text-gray-400 font-medium">px</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- STATUS --}}
                        <div class="p-5 sm:p-6 border-b border-gray-100">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox"
                                       name="status"
                                       value="1"
                                       {{ old('status', true) ? 'checked' : '' }}
                                       class="rounded-md border-gray-300 text-[#84A98C] focus:ring-[#84A98C] w-4 h-4">
                                <span class="text-xs sm:text-sm font-semibold text-[#2D3B32]">
                                    Set Gedung Aktif
                                </span>
                            </label>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="p-5 sm:p-6 flex items-center justify-end gap-2.5">
                            <a href="{{ $selectedLocation ? route('locations.show', $selectedLocation) : route('locations.index') }}"
                               class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-5 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                Simpan Gedung
                            </button>
                        </div>

                    </div>
                </form>

            </main>

        </div>

    </div>

</body>
</html>