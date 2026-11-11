<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Ruangan - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
                                    Tambah Ruangan
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Tambahkan data ruangan baru ke dalam denah lantai gedung
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ $selectedFloor ? route('floors.show', $selectedFloor) : route('rooms.index') }}"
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

                    <form action="{{ route('rooms.store') }}" method="POST">
                        @csrf

                        <div class="space-y-5">

                            {{-- INFORMASI LANTAI --}}
                            <div>
                                <label for="floor_id" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Pilih Lantai Gedung <span class="text-red-500">*</span>
                                </label>
                                <select name="floor_id"
                                        id="floor_id"
                                        required
                                        class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    <option value="">-- Pilih Lantai --</option>
                                    @foreach ($floors as $floor)
                                        <option value="{{ $floor->id }}"
                                            {{ old('floor_id', $selectedFloor?->id) == $floor->id ? 'selected' : '' }}>
                                            {{ $floor->building->name }}
                                            @if($floor->building->code) ({{ $floor->building->code }}) @endif
                                            — {{ $floor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('floor_id')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NOMOR & NAMA RUANGAN --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- NOMOR RUANGAN --}}
                                <div>
                                    <label for="room_number" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nomor Ruangan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="room_number"
                                           id="room_number"
                                           value="{{ old('room_number') }}"
                                           required
                                           placeholder="Contoh: 101"
                                           class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">
                                    <p class="mt-1 text-[11px] text-gray-400">
                                        Masukkan kode/nomor acuan resmi ruangan.
                                    </p>
                                    @error('room_number')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- NAMA RUANGAN --}}
                                <div>
                                    <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                        Nama Ruangan
                                    </label>
                                    <input type="text"
                                           name="name"
                                           id="name"
                                           value="{{ old('name') }}"
                                           placeholder="Contoh: Ruang Rapat Dekanat"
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
                                       name="capacity"
                                       id="capacity"
                                       value="{{ old('capacity') }}"
                                       min="0"
                                       placeholder="Contoh: 40"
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
                                <textarea name="description"
                                          id="description"
                                          rows="3"
                                          placeholder="Masukkan deskripsi peruntukan atau catatan ruangan..."
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- FASILITAS --}}
                            <div>
                                <label for="facilities" class="block text-xs font-semibold text-gray-700 mb-1.5">
                                    Fasilitas Ruangan
                                </label>
                                <textarea name="facilities"
                                          id="facilities"
                                          rows="2"
                                          placeholder="Contoh: AC, Proyektor, Sound System, Wi-Fi"
                                          class="w-full text-xs sm:text-sm rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C] transition">{{ old('facilities') }}</textarea>
                                @error('facilities')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <hr class="border-gray-100 my-2">

                            {{-- POSISI AWAL DENAH --}}
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-[#2D3B32] mb-3">
                                    Posisi Awal Pada Layout Denah
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="position_x" class="block text-[11px] font-medium text-gray-500 mb-1">
                                            Posisi Koordinat X (Sumbu Horizontal)
                                        </label>
                                        <input type="number"
                                               name="position_x"
                                               id="position_x"
                                               value="{{ old('position_x', 50) }}"
                                               min="0"
                                               step="0.01"
                                               class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C]">
                                    </div>

                                    <div>
                                        <label for="position_y" class="block text-[11px] font-medium text-gray-500 mb-1">
                                            Posisi Koordinat Y (Sumbu Vertikal)
                                        </label>
                                        <input type="number"
                                               name="position_y"
                                               id="position_y"
                                               value="{{ old('position_y', 50) }}"
                                               min="0"
                                               step="0.01"
                                               class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C]">
                                    </div>
                                </div>
                            </div>

                            {{-- UKURAN AWAL DENAH --}}
                            <div>
                                <h3 class="text-xs sm:text-sm font-bold text-[#2D3B32] mb-3">
                                    Dimensi Ukuran Kotak Pada Denah
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="width" class="block text-[11px] font-medium text-gray-500 mb-1">
                                            Lebar Kotak (Width)
                                        </label>
                                        <input type="number"
                                               name="width"
                                               id="width"
                                               value="{{ old('width', 120) }}"
                                               min="50"
                                               step="0.01"
                                               class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C]">
                                    </div>

                                    <div>
                                        <label for="height" class="block text-[11px] font-medium text-gray-500 mb-1">
                                            Tinggi Kotak (Height)
                                        </label>
                                        <input type="number"
                                               name="height"
                                               id="height"
                                               value="{{ old('height', 80) }}"
                                               min="50"
                                               step="0.01"
                                               class="w-full text-xs font-mono rounded-xl border-gray-300 focus:border-[#84A98C] focus:ring-[#84A98C]">
                                    </div>
                                </div>
                            </div>

                            {{-- STATUS --}}
                            <div class="pt-2">
                                <label class="flex items-center gap-3 cursor-pointer">
                                    <input type="checkbox"
                                           name="status"
                                           value="1"
                                           {{ old('status', true) ? 'checked' : '' }}
                                           class="rounded-md border-gray-300 text-[#84A98C] focus:ring-[#84A98C] w-4 h-4">
                                    <span class="text-xs sm:text-sm font-semibold text-[#2D3B32]">
                                        Set sebagai Ruangan Aktif
                                    </span>
                                </label>
                            </div>

                            {{-- INFO BOX --}}
                            <div class="bg-[#E9F5EC] border border-[#84A98C]/30 rounded-xl p-4 flex gap-3 items-start">
                                <div class="w-8 h-8 rounded-lg bg-white/80 text-[#52796F] flex items-center justify-center shrink-0 shadow-xs">
                                    <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                </div>
                                <div class="text-xs text-[#2D3B32]">
                                    <p class="font-bold mb-0.5">Pengaturan Layout Denah Interaktif</p>
                                    <p class="text-gray-600 leading-relaxed">
                                        Posisi X, Y serta ukuran di atas merupakan nilai awal. Setelah disimpan, Anda dapat menggeser posisi maupun mengubah ukuran ruangan secara langsung pada peta denah interaktif.
                                    </p>
                                </div>
                            </div>

                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="mt-6 pt-5 border-t border-gray-100 flex items-center justify-end gap-2.5">
                            <a href="{{ $selectedFloor ? route('floors.show', $selectedFloor) : route('rooms.index') }}"
                               class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                Batal
                            </a>

                            <button type="submit"
                                    class="px-5 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                Simpan Ruangan
                            </button>
                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

</body>

</html>