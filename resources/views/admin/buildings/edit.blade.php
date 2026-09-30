<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Gedung - {{ $building->name }} - SiberMap UINSSC</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'buildings'])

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
                                    Edit {{ $building->name }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Perbarui data informasi, foto, dan panorama gedung
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ route('buildings.show', $building) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Detail Gedung">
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
                <form action="{{ route('buildings.update', $building) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- INFORMASI GEDUNG --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                            Informasi Gedung
                        </h2>

                        <div class="space-y-4">
                            {{-- LOKASI KAMPUS --}}
                            <div>
                                <label for="location_id" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Lokasi Kampus <span class="text-red-500">*</span>
                                </label>
                                <select id="location_id"
                                        name="location_id"
                                        required
                                        class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}"
                                            {{ old('location_id', $building->location_id) == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- NAMA + KODE GEDUNG --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nama Gedung <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ old('name', $building->name) }}"
                                           required
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                           placeholder="Contoh: Gedung Rektorat">
                                </div>

                                <div>
                                    <label for="code" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Kode Gedung
                                    </label>
                                    <input type="text"
                                           id="code"
                                           name="code"
                                           value="{{ old('code', $building->code) }}"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                           placeholder="Contoh: RKT">
                                </div>
                            </div>

                            {{-- DESKRIPSI GEDUNG --}}
                            <div>
                                <label for="description" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Deskripsi Gedung
                                </label>
                                <textarea id="description"
                                          name="description"
                                          rows="4"
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                          placeholder="Masukkan deskripsi gedung...">{{ old('description', $building->description) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- KOORDINAT --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-1">
                            Koordinat Gedung
                        </h2>
                        <p class="text-xs text-gray-500 mb-4">
                            Koordinat geografis opsional untuk penentuan titik lokasi fisik gedung.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Latitude
                                </label>
                                <input type="number"
                                       step="any"
                                       id="latitude"
                                       name="latitude"
                                       value="{{ old('latitude', $building->latitude) }}"
                                       class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                       placeholder="-6.7320000">
                            </div>

                            <div>
                                <label for="longitude" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Longitude
                                </label>
                                <input type="number"
                                       step="any"
                                       id="longitude"
                                       name="longitude"
                                       value="{{ old('longitude', $building->longitude) }}"
                                       class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition"
                                       placeholder="108.5523000">
                            </div>
                        </div>
                    </div>

                    {{-- FOTO GEDUNG --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-1">
                            Foto Gedung
                        </h2>
                        <p class="text-xs text-gray-500 mb-4">
                            Upload foto baru jika ingin memperbarui tampilan depan gedung.
                        </p>

                        @if($building->image)
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-600 mb-2">Foto Saat Ini</p>
                                <div class="overflow-hidden rounded-xl border border-gray-200 max-w-sm bg-gray-50">
                                    <img src="{{ asset('storage/' . $building->image) }}"
                                         alt="{{ $building->name }}"
                                         class="w-full h-48 object-cover">
                                </div>
                            </div>
                        @endif

                        <div>
                            <label for="image" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Ganti Foto Gedung
                            </label>
                            <input type="file"
                                   id="image"
                                   name="image"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="w-full text-xs text-gray-500 border border-gray-200 rounded-xl p-2 bg-gray-50/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E9F5EC] file:text-[#52796F] hover:file:bg-[#84A98C] hover:file:text-white transition">
                            <p class="text-[11px] text-gray-400 mt-1">
                                JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                            </p>
                        </div>
                    </div>

                    {{-- PANORAMA GEDUNG --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-1">
                            Panorama 360° Gedung
                        </h2>
                        <p class="text-xs text-gray-500 mb-4">
                            Upload gambar panorama equirectangular jika tersedia.
                        </p>

                        @if($building->panorama)
                            <div class="mb-4">
                                <p class="text-xs font-semibold text-gray-600 mb-2">Panorama Saat Ini</p>
                                <div class="overflow-hidden rounded-xl border border-gray-200 max-w-md bg-gray-50">
                                    <img src="{{ asset('storage/' . $building->panorama) }}"
                                         alt="Panorama {{ $building->name }}"
                                         class="w-full h-40 object-cover">
                                </div>
                            </div>
                        @endif

                        <div>
                            <label for="panorama" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Ganti Gambar Panorama 360°
                            </label>
                            <input type="file"
                                   id="panorama"
                                   name="panorama"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="w-full text-xs text-gray-500 border border-gray-200 rounded-xl p-2 bg-gray-50/50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#E9F5EC] file:text-[#52796F] hover:file:bg-[#84A98C] hover:file:text-white transition">
                            <p class="text-[11px] text-gray-400 mt-1">
                                JPG, JPEG, PNG, WEBP. Maksimal 20 MB.
                            </p>
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6 mb-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox"
                                   name="status"
                                   value="1"
                                   {{ old('status', $building->status) ? 'checked' : '' }}
                                   class="rounded-md border-gray-300 text-[#84A98C] focus:ring-[#84A98C] w-4 h-4">
                            <span class="text-xs sm:text-sm font-semibold text-[#2D3B32]">
                                Set Gedung Aktif
                            </span>
                        </label>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="flex items-center justify-end gap-2.5">
                        <a href="{{ route('buildings.show', $building) }}"
                           class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                            Batal
                        </a>

                        <button type="submit"
                                class="px-5 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </main>

        </div>

    </div>

</body>
</html>