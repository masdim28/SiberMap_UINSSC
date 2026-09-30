<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Detail Ruangan - {{ $room->room_number }} - SiberMap UINSSC</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- PANNELLUM 360 VIEWER --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css">
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'rooms'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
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
                                    Ruangan {{ $room->room_number }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    {{ $room->name ?: 'Tidak Ada Nama Khusus' }}
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Aksi & Kembali -->
                        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                            <a href="{{ route('rooms.edit', $room) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1.5 sm:py-2 bg-amber-500 text-white rounded-xl text-xs font-semibold hover:bg-amber-600 transition shadow-xs"
                               title="Edit Data Ruangan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span class="hidden sm:inline">Edit</span>
                            </a>

                            <form action="{{ route('rooms.destroy', $room) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus ruangan ini? Semua foto dan panorama ruangan juga akan dihapus secara permanen.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1.5 sm:py-2 bg-red-600 text-white rounded-xl text-xs font-semibold hover:bg-red-700 transition shadow-xs"
                                        title="Hapus Ruangan">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span class="hidden sm:inline">Hapus</span>
                                </button>
                            </form>

                            <a href="{{ route('floors.show', $room->floor_id) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Denah Lantai">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                <span>Denah</span>
                            </a>
                        </div>

                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1 space-y-6">

                {{-- NOTIFIKASI SUCCESS & ERROR --}}
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 rounded-2xl p-4 text-xs sm:text-sm flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                {{-- INFORMASI HIERARKI LOKASI --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                        Hirarki Lokasi
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-[#F8FAFC] rounded-xl p-3.5 border border-gray-100">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Lokasi Kampus</p>
                            <p class="text-xs sm:text-sm font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->floor->building->location->name }}
                            </p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3.5 border border-gray-100">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Gedung</p>
                            <p class="text-xs sm:text-sm font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->floor->building->name }}
                            </p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3.5 border border-gray-100">
                            <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Lantai</p>
                            <p class="text-xs sm:text-sm font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->floor->name }} (Lantai {{ $room->floor->floor_number }})
                            </p>
                        </div>
                    </div>
                </div>

                {{-- DETAIL INFORMASI RUANGAN --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-4">
                        Informasi Ruangan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div>
                            <p class="text-xs font-semibold text-gray-500">Nomor Ruangan</p>
                            <p class="text-sm sm:text-base font-bold text-[#2D3B32] mt-0.5">
                                {{ $room->room_number }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-500">Nama Ruangan</p>
                            <p class="text-sm sm:text-base font-bold text-[#2D3B32] mt-0.5 truncate">
                                {{ $room->name ?: '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-500">Kapasitas</p>
                            <p class="text-sm sm:text-base font-bold text-[#2D3B32] mt-0.5">
                                {{ $room->capacity ? $room->capacity . ' orang' : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-500">Status Ruangan</p>
                            <div class="mt-1">
                                @if($room->status)
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-[#E9F5EC] text-[#52796F]">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 pt-4 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-500">Deskripsi</p>
                            <p class="text-xs sm:text-sm text-gray-700 mt-1 leading-relaxed">
                                {{ $room->description ?: 'Belum ada deskripsi untuk ruangan ini.' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-500">Fasilitas</p>
                            <p class="text-xs sm:text-sm text-gray-700 mt-1 leading-relaxed">
                                {{ $room->facilities ?: 'Belum ada data fasilitas tersimpan.' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- POSISI PADA DENAH --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-bold text-[#2D3B32] mb-1">
                        Posisi & Dimensi Layout Denah
                    </h2>
                    <p class="text-xs text-gray-500 mb-4">
                        Nilai koordinat pixel interaktif pada kanvas denah lantai
                    </p>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="bg-[#F8FAFC] rounded-xl p-3 border border-gray-100 text-center">
                            <p class="text-[11px] font-semibold text-gray-400">Koordinat X</p>
                            <p class="text-sm font-mono font-bold text-[#2D3B32] mt-0.5">{{ $room->position_x }}</p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3 border border-gray-100 text-center">
                            <p class="text-[11px] font-semibold text-gray-400">Koordinat Y</p>
                            <p class="text-sm font-mono font-bold text-[#2D3B32] mt-0.5">{{ $room->position_y }}</p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3 border border-gray-100 text-center">
                            <p class="text-[11px] font-semibold text-gray-400">Lebar Kotak</p>
                            <p class="text-sm font-mono font-bold text-[#2D3B32] mt-0.5">{{ $room->width }}</p>
                        </div>

                        <div class="bg-[#F8FAFC] rounded-xl p-3 border border-gray-100 text-center">
                            <p class="text-[11px] font-semibold text-gray-400">Tinggi Kotak</p>
                            <p class="text-sm font-mono font-bold text-[#2D3B32] mt-0.5">{{ $room->height }}</p>
                        </div>
                    </div>
                </div>

                {{-- GALERI FOTO RUANGAN --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                Galeri Foto Ruangan
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Foto dokumentasi kondisi fisik atau pintu depan ruangan
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-400 font-mono">
                                {{ $room->images->count() }} Foto
                            </span>
                            <a href="{{ route('rooms.images.create', $room) }}"
                               class="inline-flex items-center gap-1 px-3 py-2 bg-[#84A98C] text-white rounded-xl text-xs font-bold hover:bg-[#52796F] transition shadow-xs">
                                <span>+ Tambah Foto</span>
                            </a>
                        </div>
                    </div>

                    @if($room->images->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($room->images as $image)
                                <div class="border border-gray-200/80 rounded-2xl overflow-hidden bg-white shadow-xs">
                                    <img src="{{ asset('storage/' . $image->image) }}"
                                         alt="{{ $image->caption ?: $room->room_number }}"
                                         class="w-full h-48 object-cover">

                                    <div class="p-3.5 flex items-center justify-between gap-2 border-t border-gray-100">
                                        <p class="text-xs text-gray-600 truncate">
                                            {{ $image->caption ?: 'Tanpa Keterangan' }}
                                        </p>

                                        <form action="{{ route('rooms.images.destroy', $image) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-xs text-red-600 hover:text-red-800 font-semibold px-2 py-1 rounded-lg hover:bg-red-50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border-2 border-dashed border-gray-200 bg-gray-50/50 p-8 text-center">
                            <div class="text-3xl mb-2">📷</div>
                            <p class="text-xs sm:text-sm font-semibold text-gray-700">Belum Ada Foto Ruangan</p>
                            <p class="text-xs text-gray-400 mt-1 mb-4">Tambahkan foto dokumentasi ruangan untuk melengkapi visualisasi.</p>
                            <a href="{{ route('rooms.images.create', $room) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                Upload Foto Sekarang
                            </a>
                        </div>
                    @endif
                </div>

                {{-- PANORAMA 360° RUANGAN --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                Panorama 360° Ruangan
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Tur virtual panorama interaktif bagian dalam ruangan
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-400 font-mono">
                                {{ $room->panoramas->count() }} Panorama
                            </span>
                            <a href="{{ route('rooms.panoramas.create', $room) }}"
                               class="inline-flex items-center gap-1 px-3 py-2 bg-[#84A98C] text-white rounded-xl text-xs font-bold hover:bg-[#52796F] transition shadow-xs">
                                <span>+ Tambah Panorama</span>
                            </a>
                        </div>
                    </div>

                    @if($room->panoramas->count())
                        <div class="space-y-6">
                            @foreach($room->panoramas as $panorama)
                                <div class="border border-gray-200/80 rounded-2xl overflow-hidden bg-white shadow-xs">
                                    <div class="p-4 border-b border-gray-100 flex items-center justify-between gap-2">
                                        <div>
                                            <h3 class="font-bold text-xs sm:text-sm text-[#2D3B32]">
                                                {{ $panorama->title ?: 'Panorama Ruangan' }}
                                            </h3>
                                            @if($panorama->description)
                                                <p class="text-[11px] text-gray-500 mt-0.5">{{ $panorama->description }}</p>
                                            @endif
                                        </div>

                                        <form action="{{ route('rooms.panoramas.destroy', $panorama) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus panorama ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-xs text-red-600 hover:text-red-800 font-semibold px-2 py-1 rounded-lg hover:bg-red-50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                    <div id="panorama-viewer-{{ $panorama->id }}"
                                         class="w-full bg-gray-900"
                                         style="height: 420px;"></div>

                                    <div class="p-3 bg-gray-50 text-center text-[11px] text-gray-400 border-t border-gray-100">
                                        Klik & geser mouse untuk memutar pandangan 360° · Scroll mouse untuk zoom
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border-2 border-dashed border-gray-200 bg-gray-50/50 p-8 text-center">
                            <div class="text-3xl mb-2">🌐</div>
                            <p class="text-xs sm:text-sm font-semibold text-gray-700">Belum Ada Panorama 360°</p>
                            <p class="text-xs text-gray-400 mt-1 mb-4">Tambahkan gambar equirectangular panorama 360° interior ruangan.</p>
                            <a href="{{ route('rooms.panoramas.create', $room) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                Upload Panorama Sekarang
                            </a>
                        </div>
                    @endif
                </div>

            </main>

        </div>

    </div>

    {{-- SCRIPT PANNELLUM VIEWER 360 --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @foreach($room->panoramas as $panorama)
                pannellum.viewer('panorama-viewer-{{ $panorama->id }}', {
                    type: 'equirectangular',
                    panorama: @json(asset('storage/' . $panorama->panorama)),
                    autoLoad: true,
                    showControls: true,
                    compass: true,
                    mouseZoom: true,
                    draggable: true,
                    hfov: 100
                });
            @endforeach
        });
    </script>

</body>

</html>