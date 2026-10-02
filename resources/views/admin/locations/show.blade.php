<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $location->name }} - SiberMap UINSSC</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        /* AREA DENAH & CANVAS */
        #campus-map-wrapper {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            background: #f3f4f6;
            border-radius: 12px;
            padding: 16px;
        }

        #campus-map {
            position: relative;
            width: 100%;
            aspect-ratio: 1000 / 600;
            min-width: 700px;
            background-color: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
            background-image:
                linear-gradient(#e5e7eb 1px, transparent 1px),
                linear-gradient(90deg, #e5e7eb 1px, transparent 1px);
            background-size: 40px 40px;
            user-select: none;
        }

        /* GEDUNG ON MAP */
        .building-item {
            position: absolute;
            background: #4f46e5;
            color: white;
            border: 3px solid #3730a3;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            cursor: move;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
            transition: box-shadow 0.15s, border-color 0.15s;
            z-index: 20;
            padding: 4px;
        }

        .building-item.selected {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.3), 0 8px 15px rgba(0, 0, 0, 0.2);
            z-index: 30;
        }

        /* CAMPUS AREA ON MAP */
        .campus-area-item {
            position: absolute;
            background: rgba(245, 158, 11, 0.18);
            color: #92400e;
            border: 3px dashed #f59e0b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            cursor: move;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
            transition: box-shadow 0.15s, border-color 0.15s;
            z-index: 10;
            padding: 4px;
        }

        .campus-area-item.selected {
            border-color: #dc2626;
            background: rgba(245, 158, 11, 0.28);
            box-shadow:
                0 0 0 3px rgba(220, 38, 38, 0.18),
                0 6px 12px rgba(0, 0, 0, 0.15);
            z-index: 15;
        }

        .campus-area-resize-handle {
            position: absolute;
            width: 14px;
            height: 14px;
            right: -7px;
            bottom: -7px;
            background: #f59e0b;
            border: 2px solid white;
            border-radius: 50%;
            cursor: nwse-resize;
        }

        .campus-area-type {
            display: block;
            font-size: 18px;
            line-height: 1;
            margin-bottom: 3px;
        }

        .campus-area-name {
            display: block;
            font-size: 12px;
            font-weight: 700;
        }

        .resize-handle {
            position: absolute;
            width: 14px;
            height: 14px;
            right: -7px;
            bottom: -7px;
            background: #f59e0b;
            border: 2px solid white;
            border-radius: 50%;
            cursor: nwse-resize;
        }

        .map-label {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 50;
            pointer-events: none;
        }

        /* NAVIGATION LAYER & POINTS */
        .navigation-layer {
            position: absolute;
            inset: 0;
            z-index: 40;
            pointer-events: none;
        }

        .navigation-paths {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
            z-index: 1;
        }

        .navigation-path {
            stroke: #2563eb;
            stroke-width: 4;
            stroke-linecap: round;
            opacity: 0.8;
            pointer-events: stroke;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .navigation-path:hover {
            stroke-width: 7;
            opacity: 1;
        }

        .navigation-path.selected {
            stroke: #dc2626 !important;
            stroke-width: 7 !important;
            opacity: 1;
        }

        .navigation-point {
            position: absolute;
            width: 28px;
            height: 28px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 3px 8px rgba(0,0,0,.35);
            cursor: grab;
            pointer-events: auto;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: 700;
            user-select: none;
            transition: transform 0.15s ease;
        }

        .navigation-point:active {
            cursor: grabbing;
        }

        .navigation-point.selected {
            outline: 3px solid #111827;
            outline-offset: 3px;
            transform: translate(-50%, -50%) scale(1.2);
            z-index: 100;
        }

        .navigation-point.type-campus_entrance { background: #16a34a; }
        .navigation-point.type-campus_exit { background: #dc2626; }
        .navigation-point.type-junction { background: #f59e0b; }
        .navigation-point.type-building_entrance { background: #2563eb; }

        .navigation-point-label {
            position: absolute;
            top: 32px;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
            background: rgba(17, 24, 39, .9);
            color: white;
            padding: 3px 7px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
            pointer-events: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        /* BUTTONS ON POINT */
        .navigation-point-panorama-button {
            position: absolute;
            right: -9px;
            top: -9px;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 2px solid #ffffff;
            border-radius: 50%;
            background: #111827;
            color: #ffffff;
            font-size: 11px;
            cursor: pointer;
            z-index: 5;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .25);
        }

        .navigation-point-panorama-button:hover {
            background: #0f766e;
            transform: scale(1.1);
        }

        .navigation-point-gps-button {
            position: absolute;
            left: -9px;
            top: -9px;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border: 2px solid #ffffff;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            font-size: 11px;
            cursor: pointer;
            z-index: 5;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .25);
        }

        .navigation-point-gps-button:hover {
            background: #1d4ed8;
            transform: scale(1.1);
        }

        /* TOOLBAR NAVIGASI */
        .navigation-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .navigation-toolbar button {
            border: 1px solid #d1d5db;
            background: white;
            padding: 6px 12px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            transition: all 0.15s ease;
        }

        .navigation-toolbar button:hover {
            background: #f3f4f6;
        }

        .navigation-toolbar button.active {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }

        #building-entrance-select {
            padding: 6px 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: white;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            min-width: 160px;
        }

        #building-entrance-select:focus {
            outline: none;
            border-color: #2563eb;
        }

        #delete-navigation-point {
            background: #ef4444;
            color: white;
            border-color: #ef4444;
        }

        #delete-navigation-point:hover {
            background: #dc2626;
        }

        #delete-navigation-path {
            background: #b91c1c;
            color: white;
            border-color: #b91c1c;
        }

        #delete-navigation-path:hover {
            background: #991b1b;
        }

        .navigation-info {
            padding: 8px 12px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            font-size: 12px;
            font-weight: 500;
        }

        .navigation-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 11px;
            color: #4b5563;
        }

        .navigation-legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .navigation-legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .navigation-legend-dot.green { background: #16a34a; }
        .navigation-legend-dot.red { background: #dc2626; }
        .navigation-legend-dot.yellow { background: #f59e0b; }
        .navigation-legend-dot.blue { background: #2563eb; }

        #save-message { display: none; }
        #save-message.show { display: block; }

        /* =========================================================
           MODAL PANORAMA & KOORDINAT GPS
        ========================================================= */
        .navigation-panorama-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, .65);
        }

        .navigation-panorama-modal.active {
            display: flex;
        }

        .navigation-panorama-modal-content {
            width: 100%;
            max-width: 650px;
            max-height: 90vh;
            overflow-y: auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .25);
        }

        .navigation-panorama-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        .navigation-panorama-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #111827;
        }

        .navigation-panorama-subtitle {
            margin: 5px 0 0;
            color: #6b7280;
            font-size: 13px;
        }

        .navigation-panorama-close {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 50%;
            background: #f3f4f6;
            color: #374151;
            font-size: 24px;
            cursor: pointer;
        }

        .navigation-panorama-close:hover {
            background: #e5e7eb;
        }

        .navigation-panorama-body {
            padding: 24px;
        }

        .navigation-panorama-info {
            display: grid;
            gap: 10px;
            margin-bottom: 18px;
            padding: 15px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
        }

        .navigation-panorama-info-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .navigation-panorama-info-label {
            color: #6b7280;
            font-size: 13px;
        }

        .navigation-panorama-info-value {
            color: #111827;
            font-size: 13px;
            font-weight: 700;
            text-align: right;
        }

        .navigation-panorama-status {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
        }

        .navigation-panorama-status.available {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .navigation-panorama-status.empty {
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fde68a;
        }

        .navigation-panorama-upload {
            margin-bottom: 18px;
        }

        .navigation-panorama-file-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border-radius: 9px;
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            color: #374151;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .navigation-panorama-file-label:hover {
            background: #e5e7eb;
        }

        #navigation-panorama-file {
            display: none;
        }

        .navigation-panorama-upload small {
            display: block;
            margin-top: 8px;
            color: #6b7280;
            font-size: 12px;
        }

        .navigation-panorama-preview {
            display: none;
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 10px;
            background: #111827;
            color: #ffffff;
            text-align: center;
        }

        .navigation-panorama-preview.active {
            display: block;
        }

        .navigation-panorama-preview img {
            display: block;
            width: 100%;
            max-height: 260px;
            object-fit: contain;
            border-radius: 8px;
        }

        .navigation-panorama-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }

        @media (max-width: 640px) {
            .navigation-panorama-modal {
                padding: 10px;
            }

            .navigation-panorama-body {
                padding: 18px;
            }

            .navigation-panorama-actions {
                justify-style: stretch;
            }

            .navigation-panorama-actions button {
                width: 100%;
            }
        }
    </style>
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'locations'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
                    <div class="flex items-center justify-between gap-2 sm:gap-4">

                        <!-- Sisi Kiri: Menu & Judul -->
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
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
                                    {{ $location->name }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    Denah Digital Kampus SiberMap UINSSC
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Aksi -->
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ route('locations.index') }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Daftar Lokasi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                <span>Kembali</span>
                            </a>

                            <a href="{{ route('locations.edit', $location) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-4 py-1.5 sm:py-2 bg-white text-[#2D3B32] text-xs font-semibold rounded-xl hover:bg-[#E9F5EC] transition shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span class="hidden sm:inline">Edit Lokasi</span>
                                <span class="sm:hidden">Edit</span>
                            </a>
                        </div>

                    </div>
                </div>
            </header>

            {{-- MAIN CONTENT --}}
            <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1">

                @if(session('success'))
                    <div class="mb-6 bg-[#E9F5EC] border border-[#84A98C]/40 text-[#2D3B32] px-4 py-3 rounded-xl shadow-xs flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#52796F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                {{-- INFORMASI & STATISTIK --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

                    {{-- INFORMASI LOKASI --}}
                    <div class="lg:col-span-2 bg-white rounded-2xl shadow-xs border border-gray-200/70 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-lg font-bold text-[#2D3B32]">Informasi Lokasi Kampus</h2>
                                <p class="text-xs text-gray-500 mt-0.5">Informasi dasar & koordinat GIS lokasi kampus</p>
                            </div>

                            @if($location->status)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-[#E9F5EC] text-[#52796F] border border-[#84A98C]/30">
                                    Aktif
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-50 text-red-600 border border-red-200">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Lokasi</p>
                                <p class="text-gray-800 font-semibold mt-1 text-sm">{{ $location->name }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Radius Wilayah</p>
                                <p class="text-gray-800 font-semibold mt-1 text-sm">{{ number_format($location->radius) }} meter</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Latitude</p>
                                <p class="text-gray-800 font-mono mt-1 text-sm">{{ $location->latitude }}</p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Longitude</p>
                                <p class="text-gray-800 font-mono mt-1 text-sm">{{ $location->longitude }}</p>
                            </div>
                        </div>

                        @if($location->description)
                            <div class="mt-6 pt-6 border-t border-gray-100">
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</p>
                                <p class="text-xs text-gray-600 mt-2 leading-relaxed">{{ $location->description }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- STATISTIK --}}
                    <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-6">
                        <h2 class="text-lg font-bold text-[#2D3B32]">Statistik</h2>
                        <p class="text-xs text-gray-500 mt-0.5 mb-6">Data akumulasi objek pada lokasi ini</p>

                        <div class="space-y-4 divide-y divide-gray-100">
                            <div class="flex items-center justify-between pt-2">
                                <div>
                                    <p class="text-xs text-gray-500">Gedung</p>
                                    <p class="text-xl font-bold text-gray-800">{{ $location->buildings->count() }}</p>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center">
                                    <span class="text-lg">🏢</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-3">
                                <div>
                                    <p class="text-xs text-gray-500">Lantai</p>
                                    <p class="text-xl font-bold text-gray-800">
                                        {{ $location->buildings->sum(fn($b) => $b->floors->count()) }}
                                    </p>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <span class="text-lg">🏬</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-3">
                                <div>
                                    <p class="text-xs text-gray-500">Ruangan</p>
                                    <p class="text-xl font-bold text-gray-800">
                                        {{ $location->buildings->sum(fn($b) => $b->floors->sum(fn($f) => $f->rooms->count())) }}
                                    </p>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                    <span class="text-lg">🚪</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DENAH KAMPUS & NAVIGASI SYSTEM --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden mb-8">

                    {{-- HEADER & TOOLBAR DENAH --}}
                    <div class="p-6 border-b border-gray-100 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-bold text-[#2D3B32]">Denah & Navigasi Kampus Interaktif</h2>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    Kelola tata letak gedung dan plotting rute navigasi jalur pedestrian kampus.
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('buildings.create', ['location_id' => $location->id]) }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#52796F] text-white font-semibold rounded-xl hover:bg-[#3E4E43] transition text-xs shadow-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    <span>Tambah Gedung</span>
                                </a>

                                <button
                                    type="button"
                                    id="add-campus-area"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-amber-500 text-white font-semibold rounded-xl hover:bg-amber-600 transition text-xs shadow-xs"
                                >
                                    🌳 Tambah Area
                                </button>

                                <button
                                    type="button"
                                    id="save-campus-areas"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-600 text-white font-semibold rounded-xl hover:bg-emerald-700 transition text-xs shadow-xs"
                                >
                                    💾 Simpan Area
                                </button>

                                <button
                                    type="button"
                                    id="delete-campus-area"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition text-xs shadow-xs"
                                >
                                    🗑️ Hapus Area
                                </button>

                                <button type="button"
                                        id="save-positions"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#84A98C] text-white font-semibold rounded-xl hover:bg-[#52796F] transition text-xs shadow-xs">
                                    💾 Simpan Layout Gedung
                                </button>
                            </div>
                        </div>

                        {{-- PILIHAN JENIS AREA --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="text-xs font-semibold text-gray-600">
                                Jenis Area:
                            </label>

                            <select
                                id="campus-area-type"
                                class="px-3 py-2 border border-gray-300 rounded-xl text-xs font-semibold bg-white"
                            >
                                <option value="parking">🅿️ Parkiran</option>
                                <option value="garden">🌳 Taman</option>
                                <option value="field">⚽ Lapangan</option>
                                <option value="open_area">⬜ Area Terbuka</option>
                                <option value="other">📍 Area Lainnya</option>
                            </select>

                            <span class="text-[11px] text-gray-500">
                                Pilih jenis lalu klik "Tambah Area".
                            </span>
                        </div>

                        {{-- NAVIGATION TOOLBAR --}}
                        <div class="pt-3 border-t border-gray-100 space-y-3">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                                <div class="navigation-toolbar">
                                    <button type="button" id="add-campus-entrance">🟢 Pintu Masuk</button>
                                    <button type="button" id="add-campus-exit">🔴 Pintu Keluar</button>
                                    <button type="button" id="add-junction">🟡 Persimpangan</button>

                                    <div class="inline-flex items-center gap-2">
                                        <select id="building-entrance-select">
                                            <option value="">-- Pilih Gedung --</option>
                                            @foreach($location->buildings as $building)
                                                <option value="{{ $building->id }}">
                                                    {{ $building->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="button" id="add-building-entrance">
                                            🔵 Pintu Masuk Gedung
                                        </button>
                                    </div>

                                    <button type="button" id="connect-navigation">🔗 Buat Jalur</button>

                                    <button
                                        type="button"
                                        id="open-coordinate-map-btn"
                                        class="toolbar-btn"
                                        onclick="openCoordinateMap(selectedNavigationPoint?.dataset?.id)"
                                    >
                                        📍 Atur Koordinat GPS
                                    </button>

                                    <button type="button" id="save-navigation-positions" class="!bg-emerald-600 !text-white !border-emerald-600 hover:!bg-emerald-700">
                                        💾 Simpan Titik Navigasi
                                    </button>
                                    <button type="button" id="delete-navigation-point">
                                        🗑️ Hapus Titik
                                    </button>
                                    <button type="button" id="delete-navigation-path">
                                        🗑️ Hapus Jalur
                                    </button>
                                </div>

                                <div class="navigation-legend shrink-0">
                                    <div class="navigation-legend-item">
                                        <span class="navigation-legend-dot green"></span> Masuk
                                    </div>
                                    <div class="navigation-legend-item">
                                        <span class="navigation-legend-dot red"></span> Keluar
                                    </div>
                                    <div class="navigation-legend-item">
                                        <span class="navigation-legend-dot yellow"></span> Simpang
                                    </div>
                                    <div class="navigation-legend-item">
                                        <span class="navigation-legend-dot blue"></span> Pintu Gedung
                                    </div>
                                </div>
                            </div>

                            <div id="navigation-info" class="navigation-info">
                                Pilih salah satu modul di atas untuk menambah titik, menghubungkan jalur, atau memilih elemen untuk dihapus.
                            </div>
                        </div>

                        {{-- NOTIFIKASI SAVE --}}
                        <div id="save-message" class="mt-2 px-4 py-3 rounded-xl text-xs font-semibold"></div>
                    </div>

                    {{-- CANVAS AREA --}}
                    <div class="p-4 sm:p-6">
                        <div id="campus-map-wrapper">
                            <div id="campus-map">

                                {{-- MAP LABEL --}}
                                <div class="map-label">
                                    <div class="bg-white px-3 py-1.5 rounded-lg shadow-sm border border-gray-200">
                                        <p class="text-[10px] text-gray-400 font-semibold uppercase">Denah Lokasi</p>
                                        <p class="font-bold text-xs text-gray-800">{{ $location->name }}</p>
                                    </div>
                                </div>

                                {{-- CAMPUS AREAS --}}
                                @foreach($location->campusAreas as $area)
                                    <div
                                        class="campus-area-item"
                                        data-id="{{ $area->id }}"
                                        data-type="{{ $area->type }}"
                                        data-name="{{ $area->name }}"
                                        data-x="{{ $area->position_x }}"
                                        data-y="{{ $area->position_y }}"
                                        data-width="{{ $area->width }}"
                                        data-height="{{ $area->height }}"
                                        style="
                                            left: {{ ($area->position_x / 1000) * 100 }}%;
                                            top: {{ ($area->position_y / 600) * 100 }}%;
                                            width: {{ ($area->width / 1000) * 100 }}%;
                                            height: {{ ($area->height / 600) * 100 }}%;
                                        "
                                        title="{{ $area->name }}"
                                    >
                                        <div>
                                            <span class="campus-area-type">
                                                @if($area->type === 'parking')
                                                    🅿️
                                                @elseif($area->type === 'garden')
                                                    🌳
                                                @elseif($area->type === 'field')
                                                    ⚽
                                                @elseif($area->type === 'open_area')
                                                    ⬜
                                                @else
                                                    📍
                                                @endif
                                            </span>

                                            <span class="campus-area-name">
                                                {{ $area->name }}
                                            </span>
                                        </div>

                                        <span class="campus-area-resize-handle"></span>
                                    </div>
                                @endforeach

                                {{-- NAVIGATION LAYER (SVG PATHS & POINTS) --}}
                                <div class="navigation-layer">
                                    <svg id="navigation-paths"
                                         class="navigation-paths"
                                         viewBox="0 0 1000 600"
                                         preserveAspectRatio="none">
                                        @foreach($location->navigationPaths as $path)
                                            <line class="navigation-path"
                                                  data-id="{{ $path->id }}"
                                                  data-from="{{ $path->from_point_id }}"
                                                  data-to="{{ $path->to_point_id }}"
                                                  x1="{{ $path->fromPoint->position_x }}"
                                                  y1="{{ $path->fromPoint->position_y }}"
                                                  x2="{{ $path->toPoint->position_x }}"
                                                  y2="{{ $path->toPoint->position_y }}" />
                                        @endforeach
                                    </svg>

                                    @foreach($location->navigationPoints as $point)
                                        <div
                                            class="navigation-point type-{{ $point->type }}"
                                            data-id="{{ $point->id }}"
                                            data-type="{{ $point->type }}"
                                            data-building-id="{{ $point->building_id ?? '' }}"
                                            data-name="{{ $point->name }}"
                                            data-panorama="{{ $point->panorama ?? '' }}"
                                            data-latitude="{{ $point->latitude ?? '' }}"
                                            data-longitude="{{ $point->longitude ?? '' }}"
                                            data-x="{{ $point->position_x }}"
                                            data-y="{{ $point->position_y }}"
                                            style="
                                                left: {{ ($point->position_x / 1000) * 100 }}%;
                                                top: {{ ($point->position_y / 600) * 100 }}%;
                                            "
                                            title="{{ $point->name }}"
                                        >
                                            @if($point->type === 'campus_entrance')
                                                ↪
                                            @elseif($point->type === 'campus_exit')
                                                ↩
                                            @elseif($point->type === 'junction')
                                                +
                                            @elseif($point->type === 'building_entrance')
                                                🚪
                                            @endif

                                            <span class="navigation-point-label">
                                                {{ $point->name }}
                                            </span>

                                            <button
                                                type="button"
                                                class="navigation-point-gps-button"
                                                onclick="
                                                    event.stopPropagation();
                                                    openCoordinateMap({{ $point->id }});
                                                "
                                                title="Atur koordinat GPS"
                                            >
                                                📍
                                            </button>

                                            <button
                                                type="button"
                                                class="navigation-point-panorama-button"
                                                onclick="
                                                    event.stopPropagation();
                                                    openNavigationPanoramaModal({{ $point->id }});
                                                "
                                                title="Kelola panorama"
                                            >
                                                🌀
                                            </button>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- GEDUNG ON CANVAS --}}
                                @foreach($location->buildings as $building)
                                    <div class="building-item"
                                         data-id="{{ $building->id }}"
                                         data-x="{{ $building->position_x }}"
                                         data-y="{{ $building->position_y }}"
                                         data-width="{{ $building->width }}"
                                         data-height="{{ $building->height }}"
                                         style="left: {{ ($building->position_x / 1000) * 100 }}%; top: {{ ($building->position_y / 600) * 100 }}%; width: {{ ($building->width / 1000) * 100 }}%; height: {{ ($building->height / 600) * 100 }}%;">
                                        <span class="building-name">{{ $building->name }}</span>
                                        <span class="resize-handle"></span>
                                    </div>
                                @endforeach

                                {{-- EMPTY STATE --}}
                                @if($location->buildings->count() === 0)
                                    <div class="absolute inset-0 flex items-center justify-center" id="empty-denah">
                                        <div class="text-center p-6 bg-white/80 backdrop-blur-xs rounded-2xl border border-gray-200">
                                            <div class="text-4xl mb-2">🏢</div>
                                            <h3 class="text-base font-bold text-gray-700">Belum Ada Gedung</h3>
                                            <p class="text-xs text-gray-500 mt-1">Tambahkan gedung untuk mulai memplot layout denah kampus.</p>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                        {{-- PETUNJUK USE --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-[#E9F5EC] border border-[#84A98C]/30 rounded-xl p-3.5">
                                <p class="font-semibold text-xs text-[#2D3B32]">🖱️ Geser Posisi</p>
                                <p class="text-[11px] text-[#52796F] mt-0.5">Klik & tahan gedung/titik navigasi untuk menggeser koordinatnya.</p>
                            </div>

                            <div class="bg-amber-50 border border-amber-200/60 rounded-xl p-3.5">
                                <p class="font-semibold text-xs text-amber-800">↔️ Dimensi Gedung</p>
                                <p class="text-[11px] text-amber-700 mt-0.5">Tarik titik kuning di pojok bawah gedung untuk mengubah ukuran.</p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200/60 rounded-xl p-3.5">
                                <p class="font-semibold text-xs text-blue-800">🔗 Hubungkan Jalur</p>
                                <p class="text-[11px] text-blue-700 mt-0.5">Klik modul 'Buat Jalur', lalu klik titik asal dan titik tujuan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR GEDUNG TABLE/LIST --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-[#2D3B32]">Daftar Gedung</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Gedung-gedung terdaftar pada wilayah kampus ini.</p>
                    </div>

                    @if($location->buildings->count() > 0)
                        <div class="divide-y divide-gray-100">
                            @foreach($location->buildings as $building)
                                <div class="p-5 sm:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <h3 class="font-bold text-gray-800 text-sm sm:text-base">{{ $building->name }}</h3>
                                        @if($building->code)
                                            <p class="text-xs text-gray-500 mt-0.5">Kode: {{ $building->code }}</p>
                                        @endif
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $building->floors->count() }} lantai terdaftar</p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('buildings.show', $building) }}"
                                           class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 transition">
                                            Lihat Detail
                                        </a>

                                        <a href="{{ route('buildings.edit', $building) }}"
                                           class="px-3 py-1.5 bg-[#E9F5EC] text-[#52796F] rounded-lg text-xs font-semibold hover:bg-[#84A98C] hover:text-white transition">
                                            Edit Gedung
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-8 text-center">
                            <p class="text-xs text-gray-500">Belum ada gedung yang terdaftar pada lokasi ini.</p>
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>

    <!-- =========================================================
        MODAL PANORAMA TITIK NAVIGASI
    ========================================================= -->
    <div id="navigation-panorama-modal" class="navigation-panorama-modal">
        <div class="navigation-panorama-modal-content">
            <div class="navigation-panorama-header">
                <div>
                    <h3 id="navigation-panorama-title">
                        Panorama Titik Navigasi
                    </h3>
                    <p id="navigation-panorama-type" class="navigation-panorama-subtitle">
                        Titik Navigasi
                    </p>
                </div>
                <button type="button" class="navigation-panorama-close" onclick="closeNavigationPanoramaModal()">
                    ×
                </button>
            </div>

            <div class="navigation-panorama-body">
                <div id="navigation-panorama-info" class="navigation-panorama-info"></div>

                <div id="navigation-panorama-status" class="navigation-panorama-status"></div>

                <form id="navigation-panorama-form" enctype="multipart/form-data">
                    @csrf

                    <div class="navigation-panorama-upload">
                        <label for="navigation-panorama-file" class="navigation-panorama-file-label">
                            📷 Pilih Panorama 360°
                        </label>
                        <input type="file" id="navigation-panorama-file" name="panorama" accept=".jpg,.jpeg,.png,.webp">
                        <small>
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 20 MB.
                        </small>
                    </div>

                    <div id="navigation-panorama-preview" class="navigation-panorama-preview"></div>

                    <div class="navigation-panorama-actions">
                        <button type="submit" class="btn btn-primary" id="navigation-panorama-upload-button">
                            ⬆ Upload Panorama
                        </button>
                        <button type="button" class="btn btn-danger" id="navigation-panorama-delete-button" onclick="deleteNavigationPanorama()" style="display:none;">
                            🗑 Hapus Panorama
                        </button>
                        <button type="button" class="btn btn-light" onclick="closeNavigationPanoramaModal()">
                            Tutup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================
        MODAL KOORDINAT GPS (LEAFLET MAP)
    ========================================================= -->
    <div id="coordinate-map-modal" class="navigation-panorama-modal">
        <div class="navigation-panorama-modal-content" style="max-width: 900px;">
            <div class="navigation-panorama-header">
                <div>
                    <h3>📍 Tentukan Koordinat Titik Navigasi</h3>
                    <p class="navigation-panorama-subtitle">Klik lokasi sebenarnya pada peta untuk menentukan latitude dan longitude titik navigasi.</p>
                </div>
                <button type="button" class="navigation-panorama-close" onclick="closeCoordinateMap()">
                    ×
                </button>
            </div>

            <div class="navigation-panorama-body">
                <div id="coordinate-map" style="width: 100%; height: 450px; border-radius: 12px; overflow: hidden; z-index: 1;"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Latitude</label>
                        <input type="text" id="coordinate-latitude" class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none" readonly>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Longitude</label>
                        <input type="text" id="coordinate-longitude" class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none" readonly>
                    </div>
                </div>

                <div class="navigation-panorama-actions mt-6">
                    <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs hover:bg-gray-300 transition" onclick="closeCoordinateMap()">
                        Batal
                    </button>
                    <button type="button" class="px-4 py-2 bg-[#52796F] text-white font-semibold rounded-xl text-xs hover:bg-[#3E4E43] transition" onclick="saveSelectedPointCoordinate()">
                        💾 Simpan Koordinat
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- JAVASCRIPT DENAH & NAVIGATION SYSTEM --}}
    <script>
        /* =========================================================
            GLOBAL CONSTANTS & DENAH GEDUNG SYSTEM
         ========================================================= */
        const CANVAS_WIDTH = 1000;
        const CANVAS_HEIGHT = 600;

        const canvas = document.getElementById('campus-map');
        const buildings = document.querySelectorAll('.building-item');
        const saveButton = document.getElementById('save-positions');
        const saveMessage = document.getElementById('save-message');

        let activeBuilding = null;
        let dragOffsetX = 0;
        let dragOffsetY = 0;

        let resizingBuilding = null;
        let resizeStartX = 0;
        let resizeStartY = 0;
        let resizeStartWidth = 0;
        let resizeStartHeight = 0;

        function clamp(value, min, max) {
            return Math.max(min, Math.min(value, max));
        }

        function formatNavigationDistance(distance) {
            if (distance < 1000) {
                return Math.round(distance) + ' meter';
            }
            return (distance / 1000).toFixed(2) + ' km';
        }

        function updateBuildingStyle(building) {
            const x = parseFloat(building.dataset.x) || 0;
            const y = parseFloat(building.dataset.y) || 0;
            const width = parseFloat(building.dataset.width) || 150;
            const height = parseFloat(building.dataset.height) || 100;

            building.style.left = ((x / CANVAS_WIDTH) * 100) + '%';
            building.style.top = ((y / CANVAS_HEIGHT) * 100) + '%';
            building.style.width = ((width / CANVAS_WIDTH) * 100) + '%';
            building.style.height = ((height / CANVAS_HEIGHT) * 100) + '%';
        }

        buildings.forEach(function(building) {
            building.addEventListener('pointerdown', function(event) {
                if (event.target.classList.contains('resize-handle')) return;
                event.preventDefault();

                buildings.forEach(item => item.classList.remove('selected'));
                building.classList.add('selected');

                const canvasRect = canvas.getBoundingClientRect();
                const buildingRect = building.getBoundingClientRect();

                const scaleX = CANVAS_WIDTH / canvasRect.width;
                const scaleY = CANVAS_HEIGHT / canvasRect.height;

                dragOffsetX = (event.clientX - buildingRect.left) * scaleX;
                dragOffsetY = (event.clientY - buildingRect.top) * scaleY;

                activeBuilding = building;
                building.setPointerCapture(event.pointerId);
            });

            building.addEventListener('pointermove', function(event) {
                if (activeBuilding !== building) return;

                const canvasRect = canvas.getBoundingClientRect();
                const scaleX = CANVAS_WIDTH / canvasRect.width;
                const scaleY = CANVAS_HEIGHT / canvasRect.height;

                let newX = (event.clientX - canvasRect.left) * scaleX - dragOffsetX;
                let newY = (event.clientY - canvasRect.top) * scaleY - dragOffsetY;

                const width = parseFloat(building.dataset.width) || 150;
                const height = parseFloat(building.dataset.height) || 100;

                newX = clamp(newX, 0, CANVAS_WIDTH - width);
                newY = clamp(newY, 0, CANVAS_HEIGHT - height);

                building.dataset.x = newX.toFixed(2);
                building.dataset.y = newY.toFixed(2);

                updateBuildingStyle(building);
            });

            building.addEventListener('pointerup', function() {
                if (activeBuilding === building) activeBuilding = null;
            });

            building.addEventListener('pointercancel', function() {
                activeBuilding = null;
            });

            const resizeHandle = building.querySelector('.resize-handle');
            if (resizeHandle) {
                resizeHandle.addEventListener('pointerdown', function(event) {
                    event.preventDefault();
                    event.stopPropagation();

                    buildings.forEach(item => item.classList.remove('selected'));
                    building.classList.add('selected');

                    resizingBuilding = building;
                    resizeStartX = event.clientX;
                    resizeStartY = event.clientY;
                    resizeStartWidth = parseFloat(building.dataset.width) || 150;
                    resizeStartHeight = parseFloat(building.dataset.height) || 100;

                    resizeHandle.setPointerCapture(event.pointerId);
                });

                resizeHandle.addEventListener('pointermove', function(event) {
                    if (resizingBuilding !== building) return;

                    const canvasRect = canvas.getBoundingClientRect();
                    const scaleX = CANVAS_WIDTH / canvasRect.width;
                    const scaleY = CANVAS_HEIGHT / canvasRect.height;

                    const deltaX = (event.clientX - resizeStartX) * scaleX;
                    const deltaY = (event.clientY - resizeStartY) * scaleY;

                    let newWidth = Math.max(50, resizeStartWidth + deltaX);
                    let newHeight = Math.max(50, resizeStartHeight + deltaY);

                    const x = parseFloat(building.dataset.x) || 0;
                    const y = parseFloat(building.dataset.y) || 0;

                    newWidth = Math.min(newWidth, CANVAS_WIDTH - x);
                    newHeight = Math.min(newHeight, CANVAS_HEIGHT - y);

                    building.dataset.width = newWidth.toFixed(2);
                    building.dataset.height = newHeight.toFixed(2);

                    updateBuildingStyle(building);
                });

                resizeHandle.addEventListener('pointerup', function() {
                    if (resizingBuilding === building) resizingBuilding = null;
                });

                resizeHandle.addEventListener('pointercancel', function() {
                    resizingBuilding = null;
                });
            }
        });

        if (saveButton) {
            saveButton.addEventListener('click', async function() {
                saveButton.disabled = true;
                saveButton.innerText = 'Menyimpan...';

                const data = [];
                buildings.forEach(function(building) {
                    data.push({
                        id: parseInt(building.dataset.id),
                        position_x: parseFloat(building.dataset.x) || 0,
                        position_y: parseFloat(building.dataset.y) || 0,
                        width: parseFloat(building.dataset.width) || 150,
                        height: parseFloat(building.dataset.height) || 100,
                    });
                });

                try {
                    const response = await fetch("{{ route('locations.buildings.positions', $location) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: JSON.stringify({ buildings: data }),
                    });

                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Gagal menyimpan posisi.');

                    saveMessage.className = 'mt-2 px-4 py-3 rounded-xl text-xs font-semibold bg-[#E9F5EC] border border-[#84A98C]/40 text-[#2D3B32] show';
                    saveMessage.innerText = '✓ Posisi dan ukuran gedung berhasil disimpan.';
                } catch (error) {
                    console.error(error);
                    saveMessage.className = 'mt-2 px-4 py-3 rounded-xl text-xs font-semibold bg-red-50 border border-red-200 text-red-600 show';
                    saveMessage.innerText = '✕ Gagal menyimpan posisi gedung: ' + error.message;
                }

                saveButton.disabled = false;
                saveButton.innerText = '💾 Simpan Layout Gedung';

                setTimeout(function() {
                    saveMessage.classList.remove('show');
                }, 4000);
            });
        }

        /* =========================================================
            NAVIGATION SYSTEM
         ========================================================= */
        const navigationCanvas = document.getElementById('campus-map');
        const addCampusEntranceButton = document.getElementById('add-campus-entrance');
        const addCampusExitButton = document.getElementById('add-campus-exit');
        const addJunctionButton = document.getElementById('add-junction');
        const buildingEntranceSelect = document.getElementById('building-entrance-select');
        const addBuildingEntranceButton = document.getElementById('add-building-entrance');
        const connectNavigationButton = document.getElementById('connect-navigation');
        const saveNavigationPositionsButton = document.getElementById('save-navigation-positions');
        const deleteNavigationPointButton = document.getElementById('delete-navigation-point');
        const deleteNavigationPathButton = document.getElementById('delete-navigation-path');
        const navigationInfo = document.getElementById('navigation-info');

        let navigationMode = null;
        let selectedBuildingForEntrance = null;
        let selectedNavigationPoint = null;
        let selectedNavigationPath = null;
        let draggingNavigationPoint = null;
        let navigationDragOffsetX = 0;
        let navigationDragOffsetY = 0;
        let firstPathPoint = null;

        function updateNavigationPointStyle(point) {
            const x = parseFloat(point.dataset.x) || 0;
            const y = parseFloat(point.dataset.y) || 0;
            point.style.left = ((x / CANVAS_WIDTH) * 100) + '%';
            point.style.top = ((y / CANVAS_HEIGHT) * 100) + '%';
        }

        function updateNavigationPaths() {
            const points = {};
            document.querySelectorAll('.navigation-point').forEach(point => {
                points[point.dataset.id] = {
                    x: parseFloat(point.dataset.x),
                    y: parseFloat(point.dataset.y)
                };
            });

            document.querySelectorAll('.navigation-path').forEach(path => {
                const from = points[path.dataset.from];
                const to = points[path.dataset.to];
                if (!from || !to) return;

                path.setAttribute('x1', from.x);
                path.setAttribute('y1', from.y);
                path.setAttribute('x2', to.x);
                path.setAttribute('y2', to.y);
            });
        }

        function setNavigationInfo(message) {
            if (navigationInfo) navigationInfo.textContent = message;
        }

        function clearNavigationButtonActive() {
            document.querySelectorAll('.navigation-toolbar button').forEach(button => {
                button.classList.remove('active');
            });
        }

        function clearSelections() {
            document.querySelectorAll('.navigation-point.selected, .navigation-path.selected').forEach(item => {
                item.classList.remove('selected');
            });
            selectedNavigationPoint = null;
            selectedNavigationPath = null;
        }

        function setNavigationMode(mode, button) {
            navigationMode = mode;
            clearNavigationButtonActive();
            clearSelections();

            if (button) button.classList.add('active');

            if (mode === 'campus_entrance') {
                setNavigationInfo('Klik pada denah untuk menempatkan Pintu Masuk Kampus.');
            } else if (mode === 'campus_exit') {
                setNavigationInfo('Klik pada denah untuk menempatkan Pintu Keluar Kampus.');
            } else if (mode === 'junction') {
                setNavigationInfo('Klik pada denah untuk menempatkan Persimpangan Jalur.');
            } else if (mode === 'building_entrance') {
                const selectedName = buildingEntranceSelect.options[buildingEntranceSelect.selectedIndex]?.text || '';
                setNavigationInfo(`Klik posisi pintu masuk untuk "${selectedName}" pada denah.`);
            } else if (mode === 'connect') {
                setNavigationInfo('Klik titik pertama lalu klik titik kedua untuk menghubungkan jalur.');
            } else {
                setNavigationInfo('Pilih salah satu modul di atas.');
            }
        }

        /* PILIH GEDUNG UNTUK PINTU MASUK */
        buildingEntranceSelect?.addEventListener('change', function () {
            selectedBuildingForEntrance = this.value ? parseInt(this.value) : null;

            if (selectedBuildingForEntrance) {
                const selectedName = this.options[this.selectedIndex].text;
                setNavigationInfo(`Gedung "${selectedName}" dipilih. Klik "Pintu Masuk Gedung", lalu klik posisi pintunya pada denah.`);
            } else {
                setNavigationInfo('Silakan pilih gedung terlebih dahulu.');
            }
        });

        /* MODUL TOMBOL NAVIGASI */
        if (addCampusEntranceButton) addCampusEntranceButton.addEventListener('click', () => setNavigationMode('campus_entrance', addCampusEntranceButton));
        if (addCampusExitButton) addCampusExitButton.addEventListener('click', () => setNavigationMode('campus_exit', addCampusExitButton));
        if (addJunctionButton) addJunctionButton.addEventListener('click', () => setNavigationMode('junction', addJunctionButton));

        if (addBuildingEntranceButton) {
            addBuildingEntranceButton.addEventListener('click', function () {
                if (!selectedBuildingForEntrance) {
                    alert('Silakan pilih gedung terlebih dahulu.');
                    return;
                }

                setNavigationMode('building_entrance', addBuildingEntranceButton);
            });
        }

        if (connectNavigationButton) {
            connectNavigationButton.addEventListener('click', () => {
                firstPathPoint = null;
                setNavigationMode('connect', connectNavigationButton);
            });
        }

        /* FUNGSI HELPER SIMPAN TITIK KE API */
        async function createNavigationPoint(type, name, x, y, buildingId = null) {
            try {
                const response = await fetch(
                    "{{ route('locations.navigation-points.store', $location) }}",
                    {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            name: name,
                            type: type,
                            position_x: x,
                            position_y: y,
                            building_id: buildingId,
                            status: true
                        })
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal menambahkan titik navigasi.');
                }

                window.location.reload();

            } catch (error) {
                console.error(error);
                alert(error.message || 'Terjadi kesalahan.');
            }
        }

        /* CLICK CANVAS (TAMBAH TITIK ATAU DESELECT) */
        navigationCanvas.addEventListener('click', async function (event) {
            if (event.target.closest('.building-item') || event.target.closest('.navigation-point') || event.target.closest('.navigation-path') || event.target.closest('.campus-area-item')) return;

            if (!navigationMode) {
                clearSelections();
                setNavigationInfo('Pilih salah satu modul di atas untuk menambah titik, menghubungkan jalur, atau memilih elemen.');
                return;
            }

            if (navigationMode === 'connect') return;

            const rect = navigationCanvas.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width) * CANVAS_WIDTH;
            const y = ((event.clientY - rect.top) / rect.height) * CANVAS_HEIGHT;

            const positionX = clamp(x, 0, CANVAS_WIDTH);
            const positionY = clamp(y, 0, CANVAS_HEIGHT);

            if (navigationMode === 'campus_entrance') {
                createNavigationPoint('campus_entrance', 'Pintu Masuk Kampus', positionX, positionY);
            } else if (navigationMode === 'campus_exit') {
                createNavigationPoint('campus_exit', 'Pintu Keluar Kampus', positionX, positionY);
            } else if (navigationMode === 'junction') {
                createNavigationPoint('junction', 'Persimpangan', positionX, positionY);
            } else if (navigationMode === 'building_entrance') {
                if (!selectedBuildingForEntrance) {
                    alert('Silakan pilih gedung terlebih dahulu.');
                    return;
                }

                const selectedName = buildingEntranceSelect.options[buildingEntranceSelect.selectedIndex].text.trim();
                const name = `Pintu Masuk ${selectedName}`;

                createNavigationPoint(
                    'building_entrance',
                    name,
                    positionX,
                    positionY,
                    selectedBuildingForEntrance
                );

                navigationMode = null;
                clearNavigationButtonActive();
                setNavigationInfo(`Pintu masuk "${selectedName}" berhasil ditempatkan.`);
            }
        });

        /* NAVIGATION POINT EVENT LISTENERS */
        document.querySelectorAll('.navigation-point').forEach(point => {
            point.addEventListener('click', async function (event) {
                if (event.target.closest('.navigation-point-panorama-button') || event.target.closest('.navigation-point-gps-button')) {
                    return;
                }

                event.stopPropagation();

                if (navigationMode === 'connect') {
                    if (!firstPathPoint) {
                        firstPathPoint = point;
                        point.classList.add('selected');
                        setNavigationInfo('Titik asal dipilih. Klik titik tujuan.');
                        return;
                    }

                    const secondPathPoint = point;
                    if (secondPathPoint.dataset.id === firstPathPoint.dataset.id) {
                        setNavigationInfo('Titik tujuan harus berbeda dari titik asal.');
                        return;
                    }

                    fetch(
                        "{{ route('locations.navigation-points.path.store', $location) }}",
                        {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                from_point_id: firstPathPoint.dataset.id,
                                to_point_id: secondPathPoint.dataset.id
                            })
                        }
                    )
                    .then(response => response.json())
                    .then(data => {
                        if (!data.data) {
                            alert(data.message || 'Gagal membuat jalur.');
                            return;
                        }

                        const distance = Number(data.data.distance);

                        alert(
                            'Jalur berhasil dibuat.\n' +
                            'Jarak: ' + formatNavigationDistance(distance)
                        );

                        // Garis SVG baru
                        const svgPaths = document.getElementById('navigation-paths');
                        if (svgPaths) {
                            const newLine = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                            newLine.setAttribute('class', 'navigation-path');
                            newLine.setAttribute('data-id', data.data.id);
                            newLine.setAttribute('data-from', data.data.from_point_id);
                            newLine.setAttribute('data-to', data.data.to_point_id);
                            newLine.setAttribute('x1', firstPathPoint.dataset.x);
                            newLine.setAttribute('y1', firstPathPoint.dataset.y);
                            newLine.setAttribute('x2', secondPathPoint.dataset.x);
                            newLine.setAttribute('y2', secondPathPoint.dataset.y);

                            newLine.addEventListener('click', function (e) {
                                e.stopPropagation();
                                if (navigationMode === 'connect') return;
                                clearSelections();
                                this.classList.add('selected');
                                selectedNavigationPath = this;
                                setNavigationInfo('Jalur dipilih. Klik "Hapus Jalur" untuk menghapus.');
                            });

                            svgPaths.appendChild(newLine);
                        }

                        // Reset alur pemilihan path
                        clearSelections();
                        firstPathPoint = null;
                        navigationMode = null;
                        clearNavigationButtonActive();
                        setNavigationInfo('Jalur berhasil dibuat.');
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Terjadi kesalahan saat membuat jalur.');
                    });

                    return;
                }

                clearSelections();
                selectedNavigationPoint = point;
                point.classList.add('selected');

                const pointName = point.querySelector('.navigation-point-label')?.textContent?.trim() || 'Titik navigasi';
                setNavigationInfo(`Titik "${pointName}" dipilih. Klik "Hapus Titik" untuk menghapus.`);
            });

            /* DRAGGING POINTS */
            point.addEventListener('pointerdown', function (event) {
                if (event.target.closest('.navigation-point-panorama-button') || event.target.closest('.navigation-point-gps-button')) return;
                if (navigationMode === 'connect') return;
                event.stopPropagation();

                draggingNavigationPoint = point;
                const rect = navigationCanvas.getBoundingClientRect();
                const currentX = parseFloat(point.dataset.x) || 0;
                const currentY = parseFloat(point.dataset.y) || 0;

                const mouseX = ((event.clientX - rect.left) / rect.width) * CANVAS_WIDTH;
                const mouseY = ((event.clientY - rect.top) / rect.height) * CANVAS_HEIGHT;

                navigationDragOffsetX = currentX - mouseX;
                navigationDragOffsetY = currentY - mouseY;

                point.setPointerCapture(event.pointerId);
            });

            point.addEventListener('pointermove', function (event) {
                if (!draggingNavigationPoint || draggingNavigationPoint !== point) return;

                const rect = navigationCanvas.getBoundingClientRect();
                let x = ((event.clientX - rect.left) / rect.width) * CANVAS_WIDTH;
                let y = ((event.clientY - rect.top) / rect.height) * CANVAS_HEIGHT;

                x += navigationDragOffsetX;
                y += navigationDragOffsetY;

                x = clamp(x, 0, CANVAS_WIDTH);
                y = clamp(y, 0, CANVAS_HEIGHT);

                point.dataset.x = x.toFixed(2);
                point.dataset.y = y.toFixed(2);

                updateNavigationPointStyle(point);
                updateNavigationPaths();
            });

            point.addEventListener('pointerup', function () {
                draggingNavigationPoint = null;
            });
        });

        /* EVENT LISTENER KHUSUS UNTUK TOMBOL PANORAMA 🌀 */
        document.querySelectorAll('.navigation-point-panorama-button').forEach(btn => {
            btn.addEventListener('click', function (event) {
                event.stopPropagation();
                event.preventDefault();
                const pointElem = this.closest('.navigation-point');
                if (pointElem) {
                    const pointId = pointElem.dataset.id;
                    openNavigationPanoramaModal(pointId);
                }
            });
        });

        /* NAVIGATION PATH EVENT LISTENERS (SELEKSI JALUR) */
        document.querySelectorAll('.navigation-path').forEach(path => {
            path.addEventListener('click', function (event) {
                event.stopPropagation();
                if (navigationMode === 'connect') return;

                clearSelections();
                this.classList.add('selected');
                selectedNavigationPath = this;

                setNavigationInfo('Jalur dipilih. Klik "Hapus Jalur" untuk menghapus.');
            });
        });

        /* SIMPAN POSISI TITIK NAVIGASI */
        if (saveNavigationPositionsButton) {
            saveNavigationPositionsButton.addEventListener('click', async function () {
                const points = Array.from(document.querySelectorAll('.navigation-point')).map(point => ({
                    id: parseInt(point.dataset.id),
                    position_x: parseFloat(point.dataset.x),
                    position_y: parseFloat(point.dataset.y)
                }));

                if (points.length === 0) {
                    alert('Belum ada titik navigasi terdaftar.');
                    return;
                }

                try {
                    const response = await fetch("{{ route('locations.navigation-points.positions', $location) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ points: points })
                    });

                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Gagal menyimpan posisi titik.');

                    setNavigationInfo(result.message || 'Posisi titik navigasi berhasil disimpan.');
                    alert('Posisi titik navigasi berhasil disimpan.');
                } catch (error) {
                    console.error(error);
                    alert(error.message || 'Gagal menyimpan posisi titik.');
                }
            });
        }

        /* HAPUS TITIK NAVIGASI */
        deleteNavigationPointButton?.addEventListener('click', async function () {
            if (!selectedNavigationPoint) {
                alert('Silakan pilih titik navigasi terlebih dahulu pada denah.');
                return;
            }

            const pointId = selectedNavigationPoint.dataset.id;
            const pointName = selectedNavigationPoint.querySelector('.navigation-point-label')?.textContent?.trim() || 'Titik navigasi';

            const confirmed = confirm(`Yakin ingin menghapus "${pointName}"?\n\nJalur yang terhubung dengan titik ini juga akan ikut terhapus.`);
            if (!confirmed) return;

            try {
                const response = await fetch(`{{ url('/admin/navigation-points') }}/${pointId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Gagal menghapus titik navigasi.');

                alert(result.message || 'Titik berhasil dihapus.');
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert(error.message || 'Terjadi kesalahan saat menghapus titik navigasi.');
            }
        });

        /* HAPUS JALUR NAVIGASI */
        deleteNavigationPathButton?.addEventListener('click', async function () {
            if (!selectedNavigationPath) {
                alert('Silakan pilih jalur navigasi terlebih dahulu pada denah.');
                return;
            }

            const pathId = selectedNavigationPath.dataset.id;
            const confirmed = confirm('Yakin ingin menghapus jalur navigasi ini?');
            if (!confirmed) return;

            try {
                const response = await fetch(`{{ url('/admin/navigation-paths') }}/${pathId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Gagal menghapus jalur navigasi.');

                alert(result.message || 'Jalur berhasil dihapus.');
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert(error.message || 'Terjadi kesalahan saat menghapus jalur navigasi.');
            }
        });

        /* =========================================================
            PANORAMA TITIK NAVIGASI - ADMIN
         ========================================================= */
        let selectedNavigationPointId = null;
        let selectedNavigationPointNav = null;

        function openNavigationPanoramaModal(pointId) {
            const pointElement = document.querySelector(`.navigation-point[data-id="${pointId}"]`);

            if (!pointElement) {
                alert('Titik navigasi tidak ditemukan.');
                return;
            }

            selectedNavigationPointId = Number(pointId);

            selectedNavigationPointNav = {
                id: Number(pointId),
                name: pointElement.dataset.name || pointElement.title || 'Titik Navigasi',
                type: pointElement.dataset.type || '',
                buildingId: pointElement.dataset.buildingId || '',
                panorama: pointElement.dataset.panorama || ''
            };

            const modalTitle = document.getElementById('navigation-panorama-title');
            const modalType = document.getElementById('navigation-panorama-type');

            if (modalTitle) modalTitle.textContent = selectedNavigationPointNav.name;
            if (modalType) modalType.textContent = getAdminNavigationPointTypeName(selectedNavigationPointNav.type);

            renderNavigationPanoramaInfo();

            const modalElem = document.getElementById('navigation-panorama-modal');
            if (modalElem) {
                modalElem.classList.add('active');
            }
        }

        function getAdminNavigationPointTypeName(type) {
            if (type === 'campus_entrance') return '🟢 Pintu Masuk Kampus';
            if (type === 'campus_exit') return '🔴 Pintu Keluar Kampus';
            if (type === 'building_entrance') return '🔵 Pintu Masuk Gedung';
            if (type === 'junction') return '🟡 Persimpangan';
            return '📍 Titik Navigasi';
        }

        function renderNavigationPanoramaInfo() {
            if (!selectedNavigationPointNav) return;

            const info = document.getElementById('navigation-panorama-info');
            const status = document.getElementById('navigation-panorama-status');
            const deleteButton = document.getElementById('navigation-panorama-delete-button');
            const panorama = selectedNavigationPointNav.panorama;

            if (info) {
                info.innerHTML = `
                    <div class="navigation-panorama-info-row">
                        <span class="navigation-panorama-info-label">Nama</span>
                        <span class="navigation-panorama-info-value">
                            ${escapeHtmlAdmin(selectedNavigationPointNav.name)}
                        </span>
                    </div>

                    <div class="navigation-panorama-info-row">
                        <span class="navigation-panorama-info-label">Jenis</span>
                        <span class="navigation-panorama-info-value">
                            ${escapeHtmlAdmin(getAdminNavigationPointTypeName(selectedNavigationPointNav.type))}
                        </span>
                    </div>
                `;
            }

            if (status) {
                if (panorama) {
                    status.className = 'navigation-panorama-status available';
                    status.innerHTML = `🟢 Panorama sudah tersedia.`;
                    if (deleteButton) deleteButton.style.display = 'inline-flex';
                } else {
                    status.className = 'navigation-panorama-status empty';
                    status.innerHTML = `🟡 Panorama belum tersedia.`;
                    if (deleteButton) deleteButton.style.display = 'none';
                }
            }
        }

        document.getElementById('navigation-panorama-file')?.addEventListener('change', function () {
            const file = this.files[0];
            const preview = document.getElementById('navigation-panorama-preview');

            if (!preview) return;

            if (!file) {
                preview.innerHTML = '';
                preview.classList.remove('active');
                return;
            }

            const objectUrl = URL.createObjectURL(file);

            preview.innerHTML = `
                <img src="${objectUrl}" alt="Preview panorama">
                <div style="margin-top:8px; font-size:12px;">
                    ${escapeHtmlAdmin(file.name)}
                </div>
            `;

            preview.classList.add('active');
        });

        document.getElementById('navigation-panorama-form')?.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (!selectedNavigationPointId) {
                alert('Pilih titik navigasi terlebih dahulu.');
                return;
            }

            const fileInput = document.getElementById('navigation-panorama-file');
            const file = fileInput ? fileInput.files[0] : null;

            if (!file) {
                alert('Silakan pilih file panorama terlebih dahulu.');
                return;
            }

            const formData = new FormData();
            formData.append('panorama', file);

            const tokenElem = document.querySelector('#navigation-panorama-form input[name="_token"]') || document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenElem ? (tokenElem.value || tokenElem.getAttribute('content')) : '';
            const uploadButton = document.getElementById('navigation-panorama-upload-button');

            if (uploadButton) {
                uploadButton.disabled = true;
                uploadButton.textContent = '⏳ Mengupload...';
            }

            try {
                const response = await fetch(`/admin/navigation-points/${selectedNavigationPointId}/panorama`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Upload panorama gagal.');
                }

                selectedNavigationPointNav.panorama = data.data.panorama;
                updateNavigationPointPanorama(selectedNavigationPointId, data.data.panorama);
                renderNavigationPanoramaInfo();

                if (fileInput) fileInput.value = '';
                const preview = document.getElementById('navigation-panorama-preview');
                if (preview) {
                    preview.classList.remove('active');
                    preview.innerHTML = '';
                }

                alert(data.message || 'Panorama berhasil diupload.');

            } catch (error) {
                console.error(error);
                alert(error.message || 'Terjadi kesalahan saat upload panorama.');
            } finally {
                if (uploadButton) {
                    uploadButton.disabled = false;
                    uploadButton.textContent = '⬆ Upload Panorama';
                }
            }
        });

        function updateNavigationPointPanorama(pointId, panorama) {
            const pointElement = document.querySelector(`.navigation-point[data-id="${pointId}"]`);
            if (!pointElement) return;

            pointElement.dataset.panorama = panorama;
            pointElement.classList.add('has-panorama');
        }

        async function deleteNavigationPanorama() {
            if (!selectedNavigationPointId) return;

            const confirmed = confirm('Hapus panorama dari titik navigasi ini?');
            if (!confirmed) return;

            const tokenElem = document.querySelector('#navigation-panorama-form input[name="_token"]') || document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenElem ? (tokenElem.value || tokenElem.getAttribute('content')) : '';

            try {
                const response = await fetch(`/admin/navigation-points/${selectedNavigationPointId}/panorama`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Panorama gagal dihapus.');
                }

                selectedNavigationPointNav.panorama = '';
                updateNavigationPointPanorama(selectedNavigationPointId, '');
                renderNavigationPanoramaInfo();

                alert(data.message || 'Panorama berhasil dihapus.');

            } catch (error) {
                console.error(error);
                alert(error.message || 'Terjadi kesalahan saat menghapus panorama.');
            }
        }

        function closeNavigationPanoramaModal() {
            const modalElem = document.getElementById('navigation-panorama-modal');
            if (modalElem) modalElem.classList.remove('active');

            selectedNavigationPointId = null;
            selectedNavigationPointNav = null;

            const fileInput = document.getElementById('navigation-panorama-file');
            if (fileInput) fileInput.value = '';

            const preview = document.getElementById('navigation-panorama-preview');
            if (preview) {
                preview.innerHTML = '';
                preview.classList.remove('active');
            }
        }

        /* =========================================================
            KOORDINAT GPS NAVIGATION POINT (LEAFLET MAP)
         ========================================================= */
        let coordinateMap = null;
        let coordinateMarker = null;
        let selectedNavigationPointForCoordinate = null;

        function openCoordinateMap(pointId = null) {
            const modal = document.getElementById('coordinate-map-modal');

            if (!modal) {
                console.error('Modal coordinate-map-modal tidak ditemukan.');
                return;
            }

            if (!pointId && selectedNavigationPoint) {
                pointId = selectedNavigationPoint.dataset.id;
            }

            selectedNavigationPointForCoordinate = pointId ? Number(pointId) : null;

            modal.classList.add('active');

            document.getElementById('coordinate-latitude').value = '';
            document.getElementById('coordinate-longitude').value = '';

            if (!coordinateMap) {
                coordinateMap = L.map('coordinate-map').setView(
                    [
                        {{ $location->latitude ?? -6.7321 }},
                        {{ $location->longitude ?? 108.5521 }}
                    ],
                    18
                );

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 22,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(coordinateMap);

                coordinateMap.on('click', function (event) {
                    setCoordinateMarker(event.latlng.lat, event.latlng.lng);
                });
            } else {
                coordinateMap.setView(
                    [
                        {{ $location->latitude ?? -6.7321 }},
                        {{ $location->longitude ?? 108.5521 }}
                    ],
                    18
                );
                if (coordinateMarker) {
                    coordinateMap.removeLayer(coordinateMarker);
                    coordinateMarker = null;
                }
            }

            setTimeout(function () {
                coordinateMap.invalidateSize();
            }, 200);

            if (pointId) {
                const pointElement = document.querySelector(`.navigation-point[data-id="${pointId}"]`);

                if (pointElement) {
                    const latitude = pointElement.dataset.latitude;
                    const longitude = pointElement.dataset.longitude;

                    if (latitude && longitude && !isNaN(parseFloat(latitude)) && !isNaN(parseFloat(longitude))) {
                        setCoordinateMarker(parseFloat(latitude), parseFloat(longitude));
                        coordinateMap.setView([parseFloat(latitude), parseFloat(longitude)], 20);
                    }
                }
            }
        }

        function setCoordinateMarker(latitude, longitude) {
            if (!coordinateMap) return;

            if (coordinateMarker) {
                coordinateMap.removeLayer(coordinateMarker);
            }

            coordinateMarker = L.marker([latitude, longitude], { draggable: true }).addTo(coordinateMap);

            document.getElementById('coordinate-latitude').value = Number(latitude).toFixed(7);
            document.getElementById('coordinate-longitude').value = Number(longitude).toFixed(7);

            coordinateMarker.on('dragend', function (event) {
                const position = event.target.getLatLng();
                document.getElementById('coordinate-latitude').value = position.lat.toFixed(7);
                document.getElementById('coordinate-longitude').value = position.lng.toFixed(7);
            });
        }

        function closeCoordinateMap() {
            const modal = document.getElementById('coordinate-map-modal');
            if (modal) {
                modal.classList.remove('active');
            }
            selectedNavigationPointForCoordinate = null;
        }

        function saveSelectedPointCoordinate() {
            const pointId = selectedNavigationPointForCoordinate;

            const latitude =
                document.getElementById('coordinate-latitude').value;

            const longitude =
                document.getElementById('coordinate-longitude').value;

            if (!pointId) {
                alert('Pilih titik navigasi terlebih dahulu.');
                return;
            }

            if (!latitude || !longitude) {
                alert('Silakan klik lokasi titik pada peta terlebih dahulu.');
                return;
            }

            const url =
                "{{ route(
                    'locations.navigation-points.coordinates.update',
                    [
                        'location' => $location->id,
                        'navigationPoint' => '__POINT__'
                    ]
                ) }}"
                .replace('__POINT__', pointId);

            fetch(url, {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN':
                        document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                },

                body: JSON.stringify({
                    latitude: latitude,
                    longitude: longitude
                })
            })

            .then(async response => {
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message ||
                        'Gagal menyimpan koordinat.'
                    );
                }

                return data;
            })

            .then(data => {
                const pointElement =
                    document.querySelector(
                        `.navigation-point[data-id="${pointId}"]`
                    );

                if (pointElement) {
                    pointElement.dataset.latitude =
                        data.data.latitude;

                    pointElement.dataset.longitude =
                        data.data.longitude;

                    pointElement.classList.add(
                        'has-coordinates'
                    );
                }

                alert(
                    data.message ||
                    'Koordinat berhasil disimpan.'
                );

                closeCoordinateMap();
            })

            .catch(error => {
                console.error(error);

                alert(
                    error.message ||
                    'Gagal menyimpan koordinat.'
                );
            });
        }

        function escapeHtmlAdmin(value) {
            if (value === null || value === undefined) return '';

            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Inisialisasi awal koordinat garis SVG jalur
        updateNavigationPaths(); 
        /* =========================================================
   CAMPUS AREA SYSTEM
   Parkiran / Taman / Lapangan / Area Terbuka
   ========================================================= */

const CAMPUS_AREA_CANVAS_WIDTH = 1000;
const CAMPUS_AREA_CANVAS_HEIGHT = 600;

let selectedCampusArea = null;
let draggingCampusArea = null;
let resizingCampusArea = null;

let campusAreaDragOffsetX = 0;
let campusAreaDragOffsetY = 0;

let campusAreaResizeStartX = 0;
let campusAreaResizeStartY = 0;
let campusAreaResizeStartWidth = 0;
let campusAreaResizeStartHeight = 0;


/* ---------------------------------------------------------
   ELEMENT
--------------------------------------------------------- */

const campusMap = document.getElementById('campus-map');

const addCampusAreaButton =
    document.getElementById('add-campus-area');

const saveCampusAreasButton =
    document.getElementById('save-campus-areas');

const deleteCampusAreaButton =
    document.getElementById('delete-campus-area');

const campusAreaTypeSelect =
    document.getElementById('campus-area-type');


/* ---------------------------------------------------------
   ICON
--------------------------------------------------------- */

function getCampusAreaIcon(type)
{
    switch (type) {
        case 'parking':
            return '🅿️';

        case 'garden':
            return '🌳';

        case 'field':
            return '⚽';

        case 'open_area':
            return '⬜';

        default:
            return '📍';
    }
}


/* ---------------------------------------------------------
   UPDATE STYLE
--------------------------------------------------------- */

function updateCampusAreaStyle(area)
{
    const x = parseFloat(area.dataset.x) || 0;
    const y = parseFloat(area.dataset.y) || 0;
    const width = parseFloat(area.dataset.width) || 200;
    const height = parseFloat(area.dataset.height) || 100;

    area.style.left =
        ((x / CAMPUS_AREA_CANVAS_WIDTH) * 100) + '%';

    area.style.top =
        ((y / CAMPUS_AREA_CANVAS_HEIGHT) * 100) + '%';

    area.style.width =
        ((width / CAMPUS_AREA_CANVAS_WIDTH) * 100) + '%';

    area.style.height =
        ((height / CAMPUS_AREA_CANVAS_HEIGHT) * 100) + '%';
}


/* ---------------------------------------------------------
   CLEAR SELECTION
--------------------------------------------------------- */

function clearCampusAreaSelection()
{
    document
        .querySelectorAll('.campus-area-item.selected')
        .forEach(area => {
            area.classList.remove('selected');
        });

    selectedCampusArea = null;
}


/* ---------------------------------------------------------
   SELECT AREA
--------------------------------------------------------- */

function selectCampusArea(area)
{
    clearCampusAreaSelection();

    area.classList.add('selected');

    selectedCampusArea = area;
}


/* ---------------------------------------------------------
   CREATE AREA
--------------------------------------------------------- */

if (addCampusAreaButton) {

    addCampusAreaButton.addEventListener('click', async function () {

        const type =
            campusAreaTypeSelect?.value || 'parking';

        const typeName =
            campusAreaTypeSelect?.options[
                campusAreaTypeSelect.selectedIndex
            ]?.text || 'Area Kampus';

        const name =
            prompt(
                `Masukkan nama untuk ${typeName}:`,
                type === 'parking'
                    ? 'Parkiran'
                    : type === 'garden'
                        ? 'Taman'
                        : type === 'field'
                            ? 'Lapangan'
                            : 'Area Kampus'
            );

        if (!name || !name.trim()) {
            return;
        }

        /*
         * Posisi awal area.
         * Kita tempatkan di tengah canvas.
         */
        const positionX = 350;
        const positionY = 200;

        const width = 250;
        const height = 120;

        try {

            const response = await fetch(
                "{{ route('locations.campus-areas.store', $location) }}",
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',

                        'X-CSRF-TOKEN':
                            document
                                .querySelector(
                                    'meta[name="csrf-token"]'
                                )
                                .getAttribute('content'),
                    },

                    body: JSON.stringify({
                        name: name.trim(),
                        type: type,

                        position_x: positionX,
                        position_y: positionY,

                        width: width,
                        height: height,

                        status: true
                    })
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message ||
                    'Gagal membuat area kampus.'
                );
            }

            const area = result.data;

            createCampusAreaElement(area);

            alert(
                `Area "${area.name}" berhasil dibuat.`
            );

        } catch (error) {

            console.error(error);

            alert(
                error.message ||
                'Terjadi kesalahan saat membuat area.'
            );
        }
    });
}


/* ---------------------------------------------------------
   CREATE HTML ELEMENT
--------------------------------------------------------- */

function createCampusAreaElement(area)
{
    if (!campusMap) return;

    const element =
        document.createElement('div');

    element.className =
        'campus-area-item';

    element.dataset.id =
        area.id;

    element.dataset.type =
        area.type;

    element.dataset.name =
        area.name;

    element.dataset.x =
        area.position_x;

    element.dataset.y =
        area.position_y;

    element.dataset.width =
        area.width;

    element.dataset.height =
        area.height;

    element.title =
        area.name;

    element.innerHTML = `
        <div>
            <span class="campus-area-type">
                ${getCampusAreaIcon(area.type)}
            </span>

            <span class="campus-area-name">
                ${escapeCampusAreaHtml(area.name)}
            </span>
        </div>

        <span class="campus-area-resize-handle"></span>
    `;

    campusMap.appendChild(element);

    updateCampusAreaStyle(element);

    initializeCampusAreaEvents(element);
}


/* ---------------------------------------------------------
   ESCAPE HTML
--------------------------------------------------------- */

function escapeCampusAreaHtml(text)
{
    const div =
        document.createElement('div');

    div.textContent = text;

    return div.innerHTML;
}


/* ---------------------------------------------------------
   INITIALIZE EXISTING AREAS
--------------------------------------------------------- */

document
    .querySelectorAll('.campus-area-item')
    .forEach(area => {

        updateCampusAreaStyle(area);

        initializeCampusAreaEvents(area);
    });


/* ---------------------------------------------------------
   AREA EVENTS
--------------------------------------------------------- */

function initializeCampusAreaEvents(area)
{
    if (area.dataset.initialized === 'true') {
        return;
    }

    area.dataset.initialized = 'true';


    /* ---------------------------------------------
       CLICK
    --------------------------------------------- */

    area.addEventListener('click', function(event) {

        event.stopPropagation();

        selectCampusArea(area);
    });


    /* ---------------------------------------------
       POINTER DOWN
    --------------------------------------------- */

    area.addEventListener('pointerdown', function(event) {

        /*
         * Jika klik resize handle,
         * jangan menjalankan drag.
         */

        if (
            event.target.closest(
                '.campus-area-resize-handle'
            )
        ) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        selectCampusArea(area);

        draggingCampusArea = area;

        const rect =
            campusMap.getBoundingClientRect();

        const scaleX =
            CAMPUS_AREA_CANVAS_WIDTH /
            rect.width;

        const scaleY =
            CAMPUS_AREA_CANVAS_HEIGHT /
            rect.height;

        const areaX =
            parseFloat(area.dataset.x) || 0;

        const areaY =
            parseFloat(area.dataset.y) || 0;

        campusAreaDragOffsetX =
            ((event.clientX - rect.left) * scaleX)
            - areaX;

        campusAreaDragOffsetY =
            ((event.clientY - rect.top) * scaleY)
            - areaY;

        area.setPointerCapture(event.pointerId);
    });


    /* ---------------------------------------------
       POINTER MOVE
    --------------------------------------------- */

    area.addEventListener('pointermove', function(event) {

        if (draggingCampusArea !== area) {
            return;
        }

        const rect =
            campusMap.getBoundingClientRect();

        const scaleX =
            CAMPUS_AREA_CANVAS_WIDTH /
            rect.width;

        const scaleY =
            CAMPUS_AREA_CANVAS_HEIGHT /
            rect.height;

        let x =
            ((event.clientX - rect.left) * scaleX)
            - campusAreaDragOffsetX;

        let y =
            ((event.clientY - rect.top) * scaleY)
            - campusAreaDragOffsetY;

        const width =
            parseFloat(area.dataset.width) || 200;

        const height =
            parseFloat(area.dataset.height) || 100;

        /*
         * Jangan keluar dari canvas.
         */

        x = Math.max(
            0,
            Math.min(
                x,
                CAMPUS_AREA_CANVAS_WIDTH - width
            )
        );

        y = Math.max(
            0,
            Math.min(
                y,
                CAMPUS_AREA_CANVAS_HEIGHT - height
            )
        );

        area.dataset.x =
            x.toFixed(2);

        area.dataset.y =
            y.toFixed(2);

        updateCampusAreaStyle(area);
    });


    /* ---------------------------------------------
       POINTER UP
    --------------------------------------------- */

    area.addEventListener('pointerup', function() {

        if (draggingCampusArea === area) {
            draggingCampusArea = null;
        }

        if (resizingCampusArea === area) {
            resizingCampusArea = null;
        }
    });


    area.addEventListener('pointercancel', function() {

        if (draggingCampusArea === area) {
            draggingCampusArea = null;
        }

        if (resizingCampusArea === area) {
            resizingCampusArea = null;
        }
    });


    /* ---------------------------------------------
       RESIZE HANDLE
    --------------------------------------------- */

    const resizeHandle =
        area.querySelector(
            '.campus-area-resize-handle'
        );

    if (resizeHandle) {

        resizeHandle.addEventListener(
            'pointerdown',
            function(event) {

                event.preventDefault();
                event.stopPropagation();

                selectCampusArea(area);

                resizingCampusArea = area;

                campusAreaResizeStartX =
                    event.clientX;

                campusAreaResizeStartY =
                    event.clientY;

                campusAreaResizeStartWidth =
                    parseFloat(area.dataset.width)
                    || 200;

                campusAreaResizeStartHeight =
                    parseFloat(area.dataset.height)
                    || 100;

                resizeHandle.setPointerCapture(
                    event.pointerId
                );
            }
        );


        resizeHandle.addEventListener(
            'pointermove',
            function(event) {

                if (resizingCampusArea !== area) {
                    return;
                }

                const rect =
                    campusMap.getBoundingClientRect();

                const scaleX =
                    CAMPUS_AREA_CANVAS_WIDTH /
                    rect.width;

                const scaleY =
                    CAMPUS_AREA_CANVAS_HEIGHT /
                    rect.height;

                const deltaX =
                    (event.clientX -
                        campusAreaResizeStartX)
                    * scaleX;

                const deltaY =
                    (event.clientY -
                        campusAreaResizeStartY)
                    * scaleY;

                const x =
                    parseFloat(area.dataset.x)
                    || 0;

                const y =
                    parseFloat(area.dataset.y)
                    || 0;

                let newWidth =
                    campusAreaResizeStartWidth +
                    deltaX;

                let newHeight =
                    campusAreaResizeStartHeight +
                    deltaY;

                /*
                 * Ukuran minimum.
                 */

                newWidth =
                    Math.max(50, newWidth);

                newHeight =
                    Math.max(50, newHeight);

                /*
                 * Jangan keluar canvas.
                 */

                newWidth =
                    Math.min(
                        newWidth,
                        CAMPUS_AREA_CANVAS_WIDTH - x
                    );

                newHeight =
                    Math.min(
                        newHeight,
                        CAMPUS_AREA_CANVAS_HEIGHT - y
                    );

                area.dataset.width =
                    newWidth.toFixed(2);

                area.dataset.height =
                    newHeight.toFixed(2);

                updateCampusAreaStyle(area);
            }
        );


        resizeHandle.addEventListener(
            'pointerup',
            function() {

                if (resizingCampusArea === area) {
                    resizingCampusArea = null;
                }
            }
        );


        resizeHandle.addEventListener(
            'pointercancel',
            function() {

                resizingCampusArea = null;
            }
        );
    }
}


/* ---------------------------------------------------------
   SAVE AREA POSITIONS
--------------------------------------------------------- */

if (saveCampusAreasButton) {

    saveCampusAreasButton.addEventListener(
        'click',
        async function() {

            const areas =
                Array.from(
                    document.querySelectorAll(
                        '.campus-area-item'
                    )
                ).map(area => ({
                    id: parseInt(area.dataset.id),

                    position_x:
                        parseFloat(area.dataset.x) || 0,

                    position_y:
                        parseFloat(area.dataset.y) || 0,

                    width:
                        parseFloat(area.dataset.width)
                        || 200,

                    height:
                        parseFloat(area.dataset.height)
                        || 100,
                }));


            if (areas.length === 0) {

                alert(
                    'Belum ada area kampus.'
                );

                return;
            }


            saveCampusAreasButton.disabled = true;

            const originalText =
                saveCampusAreasButton.innerText;

            saveCampusAreasButton.innerText =
                '⏳ Menyimpan...';


            try {

                const response =
                    await fetch(
                        "{{ route('locations.campus-areas.positions', $location) }}",
                        {
                            method: 'POST',

                            headers: {
                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute(
                                            'content'
                                        ),
                            },

                            body: JSON.stringify({
                                areas: areas
                            })
                        }
                    );


                const result =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Gagal menyimpan area.'
                    );
                }


                alert(
                    result.message ||
                    'Posisi dan ukuran area berhasil disimpan.'
                );

            } catch (error) {

                console.error(error);

                alert(
                    error.message ||
                    'Terjadi kesalahan saat menyimpan area.'
                );

            } finally {

                saveCampusAreasButton.disabled =
                    false;

                saveCampusAreasButton.innerText =
                    originalText;
            }
        }
    );
}


/* ---------------------------------------------------------
   DELETE AREA
--------------------------------------------------------- */

if (deleteCampusAreaButton) {

    deleteCampusAreaButton.addEventListener(
        'click',
        async function() {

            if (!selectedCampusArea) {

                alert(
                    'Silakan pilih area yang ingin dihapus.'
                );

                return;
            }


            const areaId =
                selectedCampusArea.dataset.id;

            const areaName =
                selectedCampusArea.dataset.name
                || 'Area kampus';


            const confirmed =
                confirm(
                    `Yakin ingin menghapus "${areaName}"?`
                );


            if (!confirmed) {
                return;
            }


            try {

                const response =
                    await fetch(
                        `/admin/locations/{{ $location->id }}/campus-areas/${areaId}`,
                        {
                            method: 'DELETE',

                            headers: {
                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute(
                                            'content'
                                        ),

                                'Accept':
                                    'application/json'
                            }
                        }
                    );


                const result =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Gagal menghapus area.'
                    );
                }


                selectedCampusArea.remove();

                selectedCampusArea = null;


                alert(
                    result.message ||
                    'Area berhasil dihapus.'
                );

            } catch (error) {

                console.error(error);

                alert(
                    error.message ||
                    'Terjadi kesalahan saat menghapus area.'
                );
            }
        }
    );
}
    </script>

</body>
</html>