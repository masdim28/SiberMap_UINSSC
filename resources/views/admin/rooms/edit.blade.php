<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Ruangan - {{ $room->room_number }} - SiberMap UINSSC</title>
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
        @include('admin.partials.sidebar', ['active' => 'rooms'])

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
                                    Edit Ruangan {{ $room->room_number }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Perbarui detail informasi, kapasitas, dan fasilitas ruangan
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ route('rooms.show', $room) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Detail Ruangan">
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

                {{-- INFORMASI LOKASI RUANGAN (READ-ONLY) --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                        Lokasi Ruangan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-[#F8FAFC] rounded-xl p-3.5 border border-gray-100">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Lokasi Kampus</p>
                            <p class="text-xs sm:text-sm font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->floor->building->location->name ?? '-' }}
                            </p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3.5 border border-gray-100">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Gedung</p>
                            <p class="text-xs sm:text-sm font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->floor->building->name ?? '-' }}
                            </p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3.5 border border-gray-100">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Lantai</p>
                            <p class="text-xs sm:text-sm font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->floor->name ?? 'Lantai ' . $room->floor->floor_number }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- FORM EDIT RUANGAN --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                        Informasi Ruangan
                    </h2>

                    <form action="{{ route('rooms.update', $room) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">

                            {{-- NOMOR & NAMA RUANGAN --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- NOMOR RUANGAN --}}
                                <div>
                                    <label for="room_number" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nomor Ruangan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="room_number"
                                           name="room_number"
                                           value="{{ old('room_number', $room->room_number) }}"
                                           required
                                           maxlength="100"
                                           placeholder="Contoh: 101"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @error('room_number')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- NAMA RUANGAN --}}
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nama Ruangan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ old('name', $room->name) }}"
                                           required
                                           maxlength="255"
                                           placeholder="Contoh: Ruang Administrasi Dekanat"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    @error('name')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- KAPASITAS --}}
                            <div>
                                <label for="capacity" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Kapasitas Orang
                                </label>
                                <input type="number"
                                       id="capacity"
                                       name="capacity"
                                       value="{{ old('capacity', $room->capacity) }}"
                                       min="0"
                                       max="100000"
                                       placeholder="Contoh: 30"
                                       class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                @error('capacity')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- DESKRIPSI --}}
                            <div>
                                <label for="description" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Deskripsi Ruangan
                                </label>
                                <textarea id="description"
                                          name="description"
                                          rows="4"
                                          placeholder="Masukkan deskripsi peruntukan ruangan..."
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">{{ old('description', $room->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FASILITAS --}}
                            <div>
                                <label for="facilities" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Fasilitas Ruangan
                                </label>
                                <textarea id="facilities"
                                          name="facilities"
                                          rows="3"
                                          placeholder="Contoh: Meja, Kursi, AC, Proyektor"
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">{{ old('facilities', $room->facilities) }}</textarea>
                                <p class="mt-1 text-[11px] text-gray-400">
                                    Gunakan tanda koma (,) untuk memisahkan daftar fasilitas.
                                </p>
                                @error('facilities')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- STATUS --}}
                            <div>
                                <label for="status" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Status Ruangan
                                </label>
                                <select id="status"
                                        name="status"
                                        class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    <option value="1" {{ old('status', $room->status) ? 'selected' : '' }}>
                                        Aktif
                                    </option>
                                    <option value="0" {{ !old('status', $room->status) ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-end gap-2.5">
                            <a href="{{ route('rooms.show', $room) }}"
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