@php
    $previousFloor = $previousFloor ?? (\App\Models\Floor::where('building_id', $floor->building_id)
        ->where('id', '!=', $floor->id)
        ->where(function ($query) use ($floor) {
            $query->where('floor_number', '<', $floor->floor_number)
                ->orWhere(function ($sub) use ($floor) {
                    $sub->where('floor_number', $floor->floor_number)
                        ->where('id', '<', $floor->id);
                });
        })
        ->orderByDesc('floor_number')
        ->orderByDesc('id')
        ->first() ?? \App\Models\Floor::where('building_id', $floor->building_id)->where('id', '<', $floor->id)->orderByDesc('id')->first());

    $otherFloors = $otherFloors ?? \App\Models\Floor::where('building_id', $floor->building_id)
        ->where('id', '!=', $floor->id)
        ->orderBy('floor_number')
        ->orderBy('id')
        ->get(['id', 'building_id', 'floor_number', 'name', 'boundary']);

    $previousFloorData = $previousFloor ? [
        'id' => $previousFloor->id,
        'name' => $previousFloor->name,
        'floor_number' => $previousFloor->floor_number,
        'boundary' => $previousFloor->boundary,
    ] : null;

    $otherFloorsData = $otherFloors ? $otherFloors->map(function ($f) {
        return [
            'id' => $f->id,
            'name' => $f->name,
            'floor_number' => $f->floor_number,
            'boundary' => $f->boundary,
        ];
    })->values()->all() : [];
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $floor->name }} - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Pannellum CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css">
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>

    <style>
        /* ===== INDOOR NAVIGATION PATH ===== */

        .indoor-navigation-path-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 25;
            pointer-events: none;
        }

        .indoor-navigation-path {
            stroke: #2563EB;
            stroke-width: 5;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.88;
            vector-effect: non-scaling-stroke;
            transition: stroke 0.15s ease, stroke-width 0.15s ease;
        }

        .indoor-navigation-path.selected {
            stroke: #DC2626;
            stroke-width: 7;
        }

        .indoor-navigation-path.changing {
            stroke: #2563EB;
            stroke-width: 6;
            stroke-dasharray: 8 4;
            animation: pathDashAnim 0.6s linear infinite;
        }

        @keyframes pathDashAnim {
            to {
                stroke-dashoffset: -12;
            }
        }

        /* BADGE LABEL INFORMASI JARAK NAVIGASI */
        .path-distance-badge {
            pointer-events: none;
            user-select: none;
        }

        .path-badge-bg {
            fill: #0F172A;
            fill-opacity: 0.88;
            stroke: #FFFFFF;
            stroke-width: 1.5;
            transition: fill 0.15s ease, stroke 0.15s ease;
        }

        .path-badge-text {
            fill: #FFFFFF;
            font-size: 10px;
            font-weight: 700;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            pointer-events: none;
        }

        .path-distance-badge.active-change .path-badge-bg {
            fill: #1D4ED8;
            fill-opacity: 0.98;
            stroke: #93C5FD;
            stroke-width: 2;
            filter: drop-shadow(0 2px 6px rgba(37, 99, 235, 0.45));
        }

        .path-distance-badge.active-change .path-badge-text {
            fill: #FFFFFF;
            font-weight: 900;
        }

        /* ===== INDOOR NAVIGATION POINT & TOOLBAR ===== */

        .indoor-tool-btn {
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            user-select: none;
        }

        .indoor-tool-btn.active {
            background: #FFFFFF !important;
            border-color: #2563EB !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22), 0 4px 12px rgba(37, 99, 235, 0.12) !important;
        }

        .indoor-tool-btn.active .tool-active-badge {
            display: flex !important;
        }

        .indoor-tool-btn.active span.text-slate-800 {
            color: #1D4ED8 !important;
        }

        #create-indoor-path.active {
            background: #2563EB !important;
            color: #FFFFFF !important;
            border-color: #1D4ED8 !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3) !important;
        }

        .indoor-navigation-point {
            position: absolute;
            width: 24px;
            height: 24px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 7px rgba(0, 0, 0, .25);
            z-index: 35;

            cursor: grab;

            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            color: white;
            user-select: none;
            touch-action: none;
        }

        .indoor-navigation-point:active {
            cursor: grabbing;
        }

        .indoor-navigation-point.selected {
            outline: 3px solid rgba(37, 99, 235, .45);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.25), 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .indoor-navigation-point.type-building_entrance {
            background: #0D9488;
        }

        .indoor-navigation-point.type-room_door {
            background: #16A34A;
        }

        .indoor-navigation-point.type-path {
            background: #2563EB;
        }

        .indoor-navigation-point.type-junction {
            background: #EAB308;
            color: #422006;
        }

        .indoor-navigation-point.type-stair {
            background: #EA580C;
        }

        .indoor-navigation-point.type-lift {
            background: #7C3AED;
        }

        /* GAMBAR EKSTERNAL DEKORATIF MENEMPEL PADA TITIK */
        .indoor-point-external-graphic {
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%);
            width: 44px;
            height: 35px;
            background: #FFFFFF;
            border-radius: 7px;
            border: 1.5px solid #CBD5E1;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.16), 0 1px 3px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5px;
            pointer-events: none;
            z-index: 40;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .indoor-point-external-graphic::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 5px 5px 0 5px;
            border-style: solid;
            border-color: #CBD5E1 transparent transparent transparent;
        }

        .indoor-point-external-graphic.pos-below {
            bottom: auto;
            top: calc(100% + 6px);
        }

        .indoor-point-external-graphic.pos-below::after {
            top: auto;
            bottom: 100%;
            border-width: 0 5px 5px 5px;
            border-color: transparent transparent #CBD5E1 transparent;
        }

        .indoor-navigation-point:hover .indoor-point-external-graphic,
        .indoor-navigation-point.selected .indoor-point-external-graphic {
            transform: translateX(-50%) scale(1.12);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
            border-color: #2563EB;
        }

        .indoor-navigation-point.selected .indoor-point-external-graphic::after {
            border-color: #2563EB transparent transparent transparent;
        }

        .indoor-navigation-point.selected .indoor-point-external-graphic.pos-below::after {
            border-color: transparent transparent #2563EB transparent;
        }

        /* Sembunyikan gambar eksternal jika ditoggle off */
        .hide-point-graphics .indoor-point-external-graphic {
            display: none !important;
        }

        .indoor-navigation-label {
            position: absolute;
            left: 50%;
            top: 28px;
            transform: translateX(-50%);
            white-space: nowrap;
            background: rgba(255, 255, 255, .95);
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: 700;
            color: #334155;
            pointer-events: none;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            z-index: 38;
        }

        .indoor-navigation-point.graphic-below .indoor-navigation-label {
            top: auto;
            bottom: calc(100% + 6px);
        }

        /* ===== FLOOR BOUNDARY STYLING ===== */
        #admin-floor-boundary-svg {
            position: absolute;
            inset: 0;
            width: 1000px;
            height: 600px;
            pointer-events: none;
            z-index: 0;
        }

        .boundary-vertex-handle {
            position: absolute;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #f59e0b;
            border: 3px solid #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
            cursor: grab;
            transform: translate(-50%, -50%);
            z-index: 45;
            transition: transform 0.12s, background-color 0.15s;
        }

        .boundary-vertex-handle:hover {
            transform: translate(-50%, -50%) scale(1.35);
            background: #d97706;
        }

        .boundary-vertex-handle:active {
            cursor: grabbing;
            background: #b45309;
        }

        .boundary-edge-distance-badge {
            position: absolute;
            transform: translate(-50%, -50%);
            background: #0f172a;
            color: #38bdf8;
            border: 1.5px solid #ffffff;
            border-radius: 9999px;
            padding: 1px 7px;
            font-size: 10px;
            font-weight: 800;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
            pointer-events: none;
            user-select: none;
            z-index: 44;
            white-space: nowrap;
        }

        /* ===== PAN-ZOOM OUTER WRAPPER ===== */
        #floor-map-outer {
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            background: #F8FAFC;
            position: relative;
            touch-action: none;
            cursor: grab;
            border: 2px solid #CBD5E1;
        }

        #floor-map-outer:active {
            cursor: grabbing;
        }

        /* Inner transform target */
        #floor-map-inner {
            transform-origin: 0 0;
            will-change: transform;
        }

        #floor-map-wrapper {
            width: 100%;
            overflow: visible;
        }

        #floor-map {
            position: relative;
            width: 1000px;
            height: 600px;
            min-width: 1000px;
            background-color: #F8FAFC;
            background-image:
                linear-gradient(#E2E8F0 1px, transparent 1px),
                linear-gradient(90deg, #E2E8F0 1px, transparent 1px);
            background-size: 25px 25px;
            overflow: hidden;
            user-select: none;
        }

        /* ===== FLOATING ZOOM CONTROLS ===== */
        #floor-map-zoom-controls {
            position: absolute;
            bottom: 12px;
            right: 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            z-index: 50;
        }

        .floor-zoom-btn {
            width: 36px;
            height: 36px;
            background: white;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            font-weight: 700;
            color: #374151;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
            transition: background 0.15s;
            touch-action: manipulation;
        }

        .floor-zoom-btn:hover {
            background: #F3F4F6;
        }

        .floor-zoom-btn:active {
            background: #E5E7EB;
        }

        #floor-map-zoom-label {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            color: #52796F;
            text-align: center;
            padding: 3px 0;
        }

        /* Mobile touch hint */
        #floor-map-touch-hint {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(255, 255, 255, 0.90);
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 10px;
            color: #6B7280;
            z-index: 50;
            pointer-events: none;
            display: none;
        }

        @media (max-width: 768px) {
            #floor-map-touch-hint {
                display: block;
            }
        }

        /* ROOM ITEM */
        .room-item {
            position: absolute;
            min-width: 50px;
            min-height: 50px;
            background: #E9F5EC;
            border: 2px solid #84A98C;
            border-radius: 8px;
            cursor: move;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 8px;
            box-sizing: border-box;
            transition: box-shadow 0.15s, background-color 0.15s;
            touch-action: none;
            z-index: 10;
        }

        .room-item:hover {
            background: #D8EADF;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            z-index: 15;
        }

        .room-item.selected {
            border-color: #2D3B32;
            background: #C4E2CE;
            box-shadow: 0 0 0 3px rgba(132, 169, 140, 0.35);
            z-index: 25;
        }

        /* Panorama available indicator on junction navigation points */
        .indoor-point-pano-indicator {
            position: absolute;
            top: -9px;
            right: -9px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #7c3aed;
            color: #ffffff;
            border: 1.5px solid #ffffff;
            box-shadow: 0 2px 5px rgba(124, 58, 237, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            pointer-events: none;
            z-index: 40;
        }

        /* Modal Panorama Titik Navigasi Denah Lantai */
        .navigation-panorama-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(4px);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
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
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
        }

        .navigation-panorama-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .navigation-panorama-header h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .navigation-panorama-subtitle {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        .navigation-panorama-close {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navigation-panorama-close:hover {
            background: #e2e8f0;
        }

        .navigation-panorama-body {
            padding: 24px;
        }

        .navigation-panorama-status {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12px;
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
            margin-bottom: 16px;
        }

        .navigation-panorama-upload label {
            display: block;
            font-weight: 700;
            font-size: 13px;
            color: #334155;
            margin-bottom: 6px;
        }

        .navigation-panorama-upload input[type="file"] {
            width: 100%;
            padding: 8px 12px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            font-size: 12px;
            background: #f8fafc;
        }

        .navigation-panorama-upload small {
            display: block;
            margin-top: 4px;
            color: #94a3b8;
            font-size: 11px;
        }

        .navigation-panorama-preview {
            margin-bottom: 16px;
            display: none;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            max-height: 200px;
        }

        .navigation-panorama-preview.active {
            display: block;
        }

        .navigation-panorama-preview img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .navigation-panorama-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Junction point - cursor pointer (clickable for panorama modal) */
        .indoor-navigation-point.type-junction {
            cursor: pointer;
        }

        /* ===== INDOOR POINT PANORAMA MODAL ===== */
        #indoor-point-panorama-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        #indoor-point-panorama-modal.active {
            display: flex;
        }

        .ipm-box {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
        }

        .ipm-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
            color: #fff;
        }

        .ipm-title {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .ipm-close {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ipm-close:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        .ipm-body {
            padding: 20px;
        }

        .ipm-preview {
            margin-bottom: 14px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            max-height: 180px;
            display: none;
        }

        .ipm-preview.active {
            display: block;
        }

        .ipm-preview img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .ipm-status {
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .ipm-status.has-panorama {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .ipm-status.no-panorama {
            background: #fef3c7;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .ipm-upload label {
            display: block;
            font-weight: 700;
            font-size: 12px;
            color: #334155;
            margin-bottom: 5px;
        }

        .ipm-upload input[type=file] {
            width: 100%;
            padding: 7px 10px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            font-size: 11px;
            background: #f8fafc;
        }

        .ipm-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .room-content {
            pointer-events: none;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2px 4px;
            box-sizing: border-box;
            overflow: hidden;
        }

        .room-number {
            font-size: 13px;
            font-weight: 800;
            color: #2D3B32;
            line-height: 1.2;
            transition: font-size 0.05s ease;
        }

        .room-name {
            margin-top: 1px;
            font-size: 11px;
            color: #52796F;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.25;
            max-width: 100%;
            transition: font-size 0.05s ease;
        }

        /* RESIZE HANDLE */
        .resize-handle {
            position: absolute;
            right: -1px;
            bottom: -1px;
            width: 14px;
            height: 14px;
            background: #F59E0B;
            border: 2px solid white;
            border-radius: 3px;
            cursor: nwse-resize;
            z-index: 30;
            touch-action: none;
        }

        /* MAP LABEL */
        .map-title {
            position: absolute;
            left: 20px;
            top: 15px;
            color: #64748B;
            font-size: 13px;
            font-weight: 600;
            pointer-events: none;
        }
    </style>
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'floors'])

        <div class="flex-1 flex flex-col min-w-0">

            <!-- Header (Sage Green Theme) -->
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
                    <div class="flex items-center justify-between gap-2 sm:gap-4">

                        <!-- Sisi Kiri: Menu & Judul -->
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <button id="sidebar-open-btn" @click="sidebarOpen = true" type="button"
                                class="md:hidden shrink-0 inline-flex items-center justify-center p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition border border-white/20 focus:outline-none"
                                aria-label="Buka Menu" title="Buka Menu Navigasi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <div class="truncate">
                                <h1
                                    class="text-base sm:text-2xl font-bold tracking-tight text-white leading-tight truncate">
                                    {{ $floor->name }}
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate hidden sm:block">
                                    {{ $floor->building->name }} @if($floor->building->code)
                                    ({{ $floor->building->code }}) @endif
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Tombol Aksi & Kembali -->
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('rooms.create', ['floor_id' => $floor->id]) }}"
                                class="inline-flex items-center gap-1 sm:gap-1.5 px-3 sm:px-3.5 py-1.5 sm:py-2 bg-white text-[#52796F] rounded-xl text-xs font-bold hover:bg-[#E9F5EC] transition shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <span class="hidden sm:inline">Tambah Ruangan</span>
                                <span class="sm:hidden">Ruangan</span>
                            </a>

                            <a href="{{ route('buildings.show', $floor->building_id) }}"
                                class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                                title="Kembali ke Gedung">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                <span>Gedung</span>
                            </a>
                        </div>

                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1 space-y-6">

                {{-- NOTIFIKASI --}}
                @if(session('success'))
                    <div
                        class="bg-green-50 border border-green-200 text-green-800 rounded-2xl p-4 text-xs sm:text-sm flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 shrink-0 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 text-xs sm:text-sm">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- RINGKASAN INFORMASI --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-white rounded-2xl p-4 border border-gray-200/70 shadow-xs">
                        <p class="text-xs text-gray-500 font-medium">Gedung</p>
                        <p class="text-sm sm:text-base font-bold text-[#2D3B32] mt-0.5 truncate">
                            {{ $floor->building->name }}
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-4 border border-gray-200/70 shadow-xs">
                        <p class="text-xs text-gray-500 font-medium">Lantai</p>
                        <p class="text-sm sm:text-base font-bold text-[#2D3B32] mt-0.5 truncate">
                            {{ $floor->name }} (Lantai {{ $floor->floor_number }})
                        </p>
                    </div>

                    <div class="bg-white rounded-2xl p-4 border border-gray-200/70 shadow-xs">
                        <p class="text-xs text-gray-500 font-medium">Jumlah Ruangan</p>
                        <p class="text-sm sm:text-base font-bold text-[#2D3B32] mt-0.5">
                            {{ $floor->rooms->count() }} Ruangan
                        </p>
                    </div>
                </div>

                {{-- DENAH INTERAKTIF --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                                Denah {{ $floor->name }}
                            </h2>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Geser posisi kotak ruangan atau tarik handle kuning di sudut bawah untuk mengubah ukuran
                                layout.
                            </p>
                        </div>
                        <button type="button" id="save-room-positions"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-bold hover:bg-[#52796F] transition shadow-xs shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            <span>Simpan Posisi Denah</span>
                        </button>
                    </div>

                    {{-- SAVE MESSAGE --}}
                    <div id="save-room-message" class="hidden mb-4 rounded-xl px-4 py-3 text-xs sm:text-sm"></div>

                    {{-- TOOLBAR NAVIGASI INDOOR DENGAN PEMILIHAN GAMBAR & TITIK --}}
                    <div class="mb-5 rounded-2xl border border-slate-200/90 bg-white shadow-xs overflow-hidden">
                        {{-- TOOLBAR TOP HEADER --}}
                        <div
                            class="px-4 py-3 bg-gradient-to-r from-slate-50 via-[#F5FAF7] to-slate-50 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5">
                                <div
                                    class="w-8 h-8 rounded-lg bg-[#52796F]/10 text-[#52796F] flex items-center justify-center font-bold text-base shadow-2xs">
                                    <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3
                                        class="text-xs sm:text-sm font-bold text-[#2D3B32] flex items-center gap-2 flex-wrap">
                                        Pemilihan Titik & Objek Gambar Denah
                                        <span
                                            class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#52796F]/10 text-[#52796F]">
                                            {{ $floor->floorNavigationPoints->count() }} Titik Terpasang
                                        </span>
                                        @if($floor->real_width_m && $floor->real_height_m)
                                            <span
                                                class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 inline-flex items-center gap-1"
                                                title="Skala referensi pengukuran jarak nyata">
                                                <svg class="w-3 h-3 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                                </svg>
                                                <span>Skala: {{ $floor->real_width_m }}m × {{ $floor->real_height_m }}m</span>
                                            </span>
                                        @endif
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 inline-flex items-center gap-1"
                                              title="Orientasi arah Utara denah lantai (Otomatis: Arah Kampus {{ round($floor->building->location->compass_bearing ?? 0) }}° − Rotasi Gedung {{ round($floor->building->rotation ?? 0) }}°)">
                                            <svg class="w-3 h-3 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <circle cx="12" cy="12" r="10" stroke-width="1.8"/>
                                                <polygon points="12,4 14.5,12 12,10 9.5,12" fill="currentColor"/>
                                            </svg>
                                            <span>Arah Utara: {{ round($floor->effective_compass_bearing, 1) }}°</span>
                                            @if($floor->compass_bearing !== null)
                                                <span class="text-[9px] text-rose-500 font-bold">(Manual)</span>
                                            @else
                                                <span class="text-[9px] text-emerald-600 font-bold">(Otomatis)</span>
                                            @endif
                                        </span>
                                    </h3>
                                    <p class="text-[11px] text-slate-500">
                                        Pilih objek bergambar atau titik jalur, lalu klik denah untuk menempatkan titik
                                        navigasi & pengukuran jarak.
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                {{-- TOGGLE GAMBAR EKSTERNAL --}}
                                <button type="button" id="toggle-point-graphics"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition shadow-2xs"
                                    title="Tampilkan atau sembunyikan gambar eksternal di denah">
                                    <span id="toggle-graphics-icon">
                                        <svg class="w-3.5 h-3.5 text-slate-600 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </span>
                                    <span id="toggle-graphics-text">Gambar: Tampil</span>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 space-y-3.5">
                            {{-- SECTION: KARTU PEMILIHAN POINT BERGAMBAR --}}
                            <div>
                                <div
                                    class="text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                                    <span>Pilih Jenis Titik / Objek:</span>
                                    <span class="text-slate-400 font-normal lowercase">(klik tombol di bawah untuk
                                        memilih alat)</span>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5">
                                    {{-- 1. PINTU RUANGAN (KAYU) --}}
                                    <button type="button"
                                        class="indoor-tool-btn group relative flex flex-col items-center justify-center p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-emerald-50/70 hover:border-emerald-300 transition text-center"
                                        data-type="room_door">
                                        <div
                                            class="w-11 h-8 mb-1.5 flex items-center justify-center rounded-lg bg-white border border-amber-200 shadow-2xs group-hover:scale-105 transition">
                                            {{-- Mini Wooden Door SVG --}}
                                            <svg viewBox="0 0 48 38" class="w-7 h-5" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="5" y="2" width="38" height="34" rx="2" fill="#451A03" />
                                                <rect x="8" y="4" width="32" height="30" rx="1" fill="#92400E" />
                                                <rect x="12" y="7" width="24" height="11" rx="1" fill="#78350F"
                                                    stroke="#D97706" stroke-width="0.8" />
                                                <rect x="12" y="20" width="24" height="11" rx="1" fill="#78350F"
                                                    stroke="#D97706" stroke-width="0.8" />
                                                <circle cx="35" cy="19" r="1.5" fill="#FDE047" />
                                            </svg>
                                        </div>
                                        <span class="text-xs font-bold text-slate-800 leading-tight">Pintu
                                            Ruangan</span>
                                        <span class="text-[10px] text-slate-500 font-medium">Pintu Kayu</span>
                                        <span
                                            class="tool-active-badge hidden absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-emerald-600 text-white text-[10px] items-center justify-center shadow-xs">✓</span>
                                    </button>

                                    {{-- 2. PINTU MASUK GEDUNG (KACA) --}}
                                    <button type="button"
                                        class="indoor-tool-btn group relative flex flex-col items-center justify-center p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-teal-50/70 hover:border-teal-300 transition text-center"
                                        data-type="building_entrance">
                                        <div
                                            class="w-11 h-8 mb-1.5 flex items-center justify-center rounded-lg bg-white border border-teal-200 shadow-2xs group-hover:scale-105 transition">
                                            {{-- Mini Glass Door SVG --}}
                                            <svg viewBox="0 0 48 38" class="w-7 h-5" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="2" y="2" width="44" height="34" rx="2" fill="#1E293B" />
                                                <rect x="4" y="4" width="19" height="30" rx="1" fill="#7DD3FC"
                                                    opacity="0.85" stroke="#0284C7" stroke-width="0.75" />
                                                <rect x="25" y="4" width="19" height="30" rx="1" fill="#7DD3FC"
                                                    opacity="0.85" stroke="#0284C7" stroke-width="0.75" />
                                                <path d="M6 6 L16 6 L10 32 L4 32 Z" fill="#FFFFFF" opacity="0.4" />
                                                <line x1="24" y1="3" x2="24" y2="35" stroke="#0F172A"
                                                    stroke-width="1.5" />
                                                <rect x="20.5" y="14" width="1.8" height="12" rx="0.9" fill="#F8FAFC" />
                                                <rect x="25.7" y="14" width="1.8" height="12" rx="0.9" fill="#F8FAFC" />
                                            </svg>
                                        </div>
                                        <span class="text-xs font-bold text-slate-800 leading-tight">Pintu Masuk</span>
                                        <span class="text-[10px] text-slate-500 font-medium">Pintu Kaca Gedung</span>
                                        <span
                                            class="tool-active-badge hidden absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-teal-600 text-white text-[10px] items-center justify-center shadow-xs">✓</span>
                                    </button>

                                    {{-- 3. TANGGA GEDUNG --}}
                                    <button type="button"
                                        class="indoor-tool-btn group relative flex flex-col items-center justify-center p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-orange-50/70 hover:border-orange-300 transition text-center"
                                        data-type="stair">
                                        <div
                                            class="w-11 h-8 mb-1.5 flex items-center justify-center rounded-lg bg-white border border-orange-200 shadow-2xs group-hover:scale-105 transition">
                                            {{-- Mini Stair SVG --}}
                                            <svg viewBox="0 0 48 38" class="w-7 h-5" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="2" y="2" width="44" height="34" rx="2" fill="#F8FAFC"
                                                    stroke="#CBD5E1" />
                                                <path
                                                    d="M6 32 L6 26 L12 26 L12 20 L18 20 L18 14 L24 14 L24 8 L32 8 L32 32 Z"
                                                    fill="#64748B" />
                                                <line x1="6" y1="26" x2="12" y2="26" stroke="#F59E0B"
                                                    stroke-width="2" />
                                                <line x1="12" y1="20" x2="18" y2="20" stroke="#F59E0B"
                                                    stroke-width="2" />
                                                <line x1="18" y1="14" x2="24" y2="14" stroke="#F59E0B"
                                                    stroke-width="2" />
                                                <path d="M8 22 L26 4 L36 4" fill="none" stroke="#EA580C"
                                                    stroke-width="2" stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="text-xs font-bold text-slate-800 leading-tight">Tangga
                                            Gedung</span>
                                        <span class="text-[10px] text-slate-500 font-medium">Tangga Beton</span>
                                        <span
                                            class="tool-active-badge hidden absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-orange-600 text-white text-[10px] items-center justify-center shadow-xs">✓</span>
                                    </button>

                                    {{-- 4. LIFT GEDUNG --}}
                                    <button type="button"
                                        class="indoor-tool-btn group relative flex flex-col items-center justify-center p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-purple-50/70 hover:border-purple-300 transition text-center"
                                        data-type="lift">
                                        <div
                                            class="w-11 h-8 mb-1.5 flex items-center justify-center rounded-lg bg-white border border-purple-200 shadow-2xs group-hover:scale-105 transition">
                                            {{-- Mini Lift SVG --}}
                                            <svg viewBox="0 0 48 38" class="w-7 h-5" xmlns="http://www.w3.org/2000/svg">
                                                <rect x="3" y="2" width="42" height="34" rx="2" fill="#334155" />
                                                <rect x="7" y="4" width="34" height="6" rx="1.5" fill="#0F172A" />
                                                <text x="14" y="9.2" fill="#22C55E" font-size="5" font-weight="900"
                                                    font-family="monospace">L</text>
                                                <path d="M33 9 L35 6 L37 9 Z" fill="#22C55E" />
                                                <rect x="7" y="11" width="16" height="23" fill="#CBD5E1" />
                                                <rect x="25" y="11" width="16" height="23" fill="#CBD5E1" />
                                                <line x1="24" y1="11" x2="24" y2="34" stroke="#475569"
                                                    stroke-width="1.8" />
                                            </svg>
                                        </div>
                                        <span class="text-xs font-bold text-slate-800 leading-tight">Lift Gedung</span>
                                        <span class="text-[10px] text-slate-500 font-medium">Elevator Lantai</span>
                                        <span
                                            class="tool-active-badge hidden absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-purple-600 text-white text-[10px] items-center justify-center shadow-xs">✓</span>
                                    </button>

                                    {{-- 5. TITIK JALUR --}}
                                    <button type="button"
                                        class="indoor-tool-btn group relative flex flex-col items-center justify-center p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-blue-50/70 hover:border-blue-300 transition text-center"
                                        data-type="path">
                                        <div
                                            class="w-11 h-8 mb-1.5 flex items-center justify-center rounded-lg bg-white border border-blue-200 shadow-2xs group-hover:scale-105 transition">
                                            <div
                                                class="w-4 h-4 rounded-full bg-blue-600 border-2 border-white shadow-xs">
                                            </div>
                                        </div>
                                        <span class="text-xs font-bold text-slate-800 leading-tight">Titik Jalur</span>
                                        <span class="text-[10px] text-slate-500 font-medium">Koridor Jalan</span>
                                        <span
                                            class="tool-active-badge hidden absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-blue-600 text-white text-[10px] items-center justify-center shadow-xs">✓</span>
                                    </button>

                                    {{-- 6. PERSIMPANGAN --}}
                                    <button type="button"
                                        class="indoor-tool-btn group relative flex flex-col items-center justify-center p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-amber-50/70 hover:border-amber-300 transition text-center"
                                        data-type="junction">
                                        <div
                                            class="w-11 h-8 mb-1.5 flex items-center justify-center rounded-lg bg-white border border-amber-200 shadow-2xs group-hover:scale-105 transition">
                                            <div
                                                class="w-4 h-4 rounded-full bg-amber-500 border-2 border-white shadow-xs flex items-center justify-center text-[8px] text-amber-950 font-bold">
                                                ✦</div>
                                        </div>
                                        <span class="text-xs font-bold text-slate-800 leading-tight">Persimpangan</span>
                                        <span class="text-[10px] text-slate-500 font-medium">Simpang 3 / 4</span>
                                        <span
                                            class="tool-active-badge hidden absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-amber-600 text-white text-[10px] items-center justify-center shadow-xs">✓</span>
                                    </button>
                                </div>
                            </div>

                            {{-- DROPDOWN PEMILIHAN RUANGAN (MUNCUL JIKA MEMILIH PINTU RUANGAN) --}}
                            <div id="indoor-room-selector-container"
                                class="hidden p-3 rounded-xl bg-emerald-50/80 border border-emerald-200 transition-all">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                    <label for="indoor-room-selector"
                                        class="text-xs font-bold text-emerald-900 flex items-center gap-1.5 shrink-0">
                                        <svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
                                        <span>Pilih Ruangan untuk Pintu:</span>
                                    </label>
                                    <div class="flex-1">
                                        <select id="indoor-room-selector" class="w-full px-3 py-2 rounded-lg text-xs font-semibold
                                                       bg-white text-gray-800 border border-emerald-300 shadow-2xs
                                                       focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                            <option value="">-- Pilih Ruangan Tujuan --</option>
                                            @foreach($floor->rooms as $room)
                                                @if(!$floor->floorNavigationPoints->where('type', 'room_door')->where('room_id', $room->id)->count())
                                                    <option value="{{ $room->id }}">
                                                        {{ $room->room_number }}
                                                        @if($room->name)
                                                            - {{ $room->name }}
                                                        @endif
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="text-[11px] text-emerald-700 font-medium">
                                        Lalu klik posisi pintu pada denah.
                                    </div>
                                </div>
                            </div>

                            {{-- DROPDOWN PEMILIHAN PINTU MASUK GEDUNG OUTDOOR (MUNCUL JIKA MEMILIH PINTU MASUK) --}}
                            <div id="indoor-entrance-selector-container"
                                class="hidden p-3 rounded-xl bg-teal-50/80 border border-teal-200 transition-all">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                                    <label for="indoor-entrance-selector"
                                        class="text-xs font-bold text-teal-900 flex items-center gap-1.5 shrink-0">
                                        <svg class="w-4 h-4 text-teal-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <span>Hubungkan ke Pintu Gedung di Peta Kampus:</span>
                                    </label>
                                    <div class="flex-1">
                                        <select id="indoor-entrance-selector" class="w-full px-3 py-2 rounded-lg text-xs font-semibold
                                                       bg-white text-gray-800 border border-teal-300 shadow-2xs
                                                       focus:outline-none focus:ring-2 focus:ring-teal-500">
                                            <option value="">-- Hubungkan dengan Pintu Gedung Luar (Opsional) --
                                            </option>
                                            @if($floor->building && $floor->building->navigationPoints)
                                                @foreach($floor->building->navigationPoints->where('type', 'building_entrance') as $outdoorPoint)
                                                    <option value="{{ $outdoorPoint->id }}"
                                                        data-name="{{ $outdoorPoint->name }}">
                                                        {{ $outdoorPoint->name ?: ('Pintu Gedung #' . $outdoorPoint->id) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="text-[11px] text-teal-700 font-medium">
                                        Lalu klik posisi pintu masuk pada denah lantai.
                                    </div>
                                </div>
                            </div>

                            {{-- SECTION: AKSI JALUR & SIMPAN TITIK --}}
                            <div
                                class="flex flex-wrap items-center justify-between gap-2.5 pt-3 border-t border-slate-100">
                                <div class="flex flex-wrap items-center gap-2">
                                    {{-- BUAT JALUR --}}
                                    <button type="button" id="create-indoor-path"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold
                                                   bg-blue-50 text-blue-700 border border-blue-200
                                                   hover:bg-blue-100 hover:border-blue-300 transition flex items-center gap-1.5 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                        </svg>
                                        <span>Mode Buat Jalur</span>
                                    </button>

                                    {{-- HAPUS TITIK --}}
                                    <button type="button" id="delete-indoor-point"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold
                                                   bg-red-50 text-red-700 border border-red-200
                                                   hover:bg-red-100 hover:border-red-300 transition flex items-center gap-1.5 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>Hapus Titik Terpilih</span>
                                    </button>


                                    {{-- BATAS BENTUK LANTAI --}}
                                    <button type="button" id="toggle-boundary-tool"
                                        class="px-3.5 py-2 rounded-xl text-xs font-bold
                                                   bg-amber-50 text-amber-800 border border-amber-300
                                                   hover:bg-amber-100 hover:border-amber-400 transition flex items-center gap-1.5 shadow-2xs"
                                        title="Atur garis batas / kontur bentuk lantai">
                                        <svg class="w-3.5 h-3.5 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                        </svg>
                                        <span>Batas Bentuk Lantai</span>
                                    </button>
                                </div>

                                {{-- SIMPAN TITIK --}}
                                <button type="button" id="save-indoor-points" class="px-4 py-2 rounded-xl text-xs font-bold
                                               bg-[#52796F] text-white hover:bg-[#3E4E43]
                                               transition flex items-center gap-2 shadow-sm">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    <span>Simpan Titik Navigasi</span>
                                </button>
                            </div>

                            {{-- PANEL KUSTOMISASI BATAS DENAH LANTAI --}}
                            <div id="boundary-tool-panel"
                                class="hidden p-3.5 rounded-xl bg-amber-50/90 border border-amber-300 mt-2.5 space-y-2.5 transition-all">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="text-xs font-bold text-amber-950 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                        </svg>
                                        <span>Kustomisasi Bentuk &amp; Garis Batas Denah Lantai (Floor Outline / Contour)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" id="save-floor-boundary"
                                            class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#52796F] text-white hover:bg-[#3E4E43] shadow-xs flex items-center gap-1.5 transition">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                            </svg>
                                            <span>Simpan Batas Lantai</span>
                                        </button>
                                        <button type="button" id="reset-floor-boundary"
                                            class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-slate-700 border border-slate-300 hover:bg-slate-100 transition">
                                            ↺ Reset
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <span class="text-[11px] font-bold text-slate-700">Pilih Preset Bentuk:</span>
                                    <button type="button"
                                        class="boundary-preset-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 shadow-2xs transition"
                                        data-preset="rect">
                                        Kotak Penuh
                                    </button>
                                    <button type="button"
                                        class="boundary-preset-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 shadow-2xs transition"
                                        data-preset="l-shape">
                                        Bentuk L
                                    </button>
                                    <button type="button"
                                        class="boundary-preset-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 shadow-2xs transition"
                                        data-preset="u-shape">
                                        Bentuk U
                                    </button>
                                    <button type="button"
                                        class="boundary-preset-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 shadow-2xs transition"
                                        data-preset="t-shape">
                                        Bentuk T
                                    </button>
                                    <button type="button"
                                        class="boundary-preset-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 shadow-2xs transition"
                                        data-preset="autofit">
                                        Otomatis Ikuti Ruangan
                                    </button>

                                    @if(isset($previousFloor) && $previousFloor)
                                        <button type="button"
                                            class="boundary-preset-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 shadow-2xs transition flex items-center gap-1.5"
                                            data-preset="prev-floor"
                                            title="Salin bentuk batas dari lantai sebelumnya: {{ $previousFloor->name }} (Lantai {{ $previousFloor->floor_number }}){{ !empty($previousFloor->boundary) ? ' [Batas Tersedia]' : '' }}">
                                            <svg class="w-3.5 h-3.5 text-amber-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <span>Bentuk Lantai Sebelumnya ({{ $previousFloor->name }})</span>
                                            @if(!empty($previousFloor->boundary))
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block" title="Batas bentuk tersimpan"></span>
                                            @endif
                                        </button>
                                    @else
                                        <button type="button"
                                            disabled
                                            class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 border border-slate-200 text-slate-400 cursor-not-allowed shadow-2xs flex items-center gap-1.5 opacity-60"
                                            title="Tidak ada lantai sebelumnya di gedung ini">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <span>Bentuk Lantai Sebelumnya</span>
                                        </button>
                                    @endif

                                    @if(isset($otherFloors) && $otherFloors->isNotEmpty())
                                        <div class="inline-flex items-center gap-1.5 pl-1.5 border-l border-amber-300/80">
                                            <label for="select-copy-floor-boundary" class="text-[11px] font-bold text-slate-700 whitespace-nowrap">Lantai Lain:</label>
                                            <select id="select-copy-floor-boundary"
                                                class="text-xs bg-white border border-amber-300 text-amber-900 rounded-lg px-2 py-1 hover:border-amber-400 focus:ring-1 focus:ring-amber-500 focus:outline-hidden transition shadow-2xs cursor-pointer">
                                                <option value="">-- Pilih Lantai --</option>
                                                @foreach($otherFloors as $oFloor)
                                                    <option value="{{ $oFloor->id }}">
                                                        {{ $oFloor->name }} (Lantai {{ $oFloor->floor_number }}){{ !empty($oFloor->boundary) ? ' ✓' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                </div>

                                <div
                                    class="flex flex-wrap items-center justify-between text-[11px] text-amber-900 pt-2 border-t border-amber-200/70 gap-2">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-amber-700 shrink-0 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                        </svg>
                                        <span>Geser titik sudut lingkaran oranye pada denah untuk mengubah bentuk garis batas denah lantai gedung.</span>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" id="add-boundary-vertex"
                                            class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-xs font-bold text-amber-900 hover:bg-amber-100 shadow-2xs transition">+
                                            Tambah Sudut</button>
                                        <button type="button" id="remove-boundary-vertex"
                                            class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-xs font-bold text-red-600 hover:bg-red-50 shadow-2xs transition">-
                                            Hapus Sudut</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- STATUS BAR --}}
                        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200/80 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <div id="indoor-tool-status" class="text-xs text-slate-600 font-medium">
                                Pilih jenis objek/titik di atas, lalu klik pada denah untuk meletakkan titik.
                            </div>
                        </div>
                    </div>

                    {{-- MAP CANVAS WRAPPER (PAN-ZOOM RESPONSIVE) --}}
                    <div id="floor-map-outer">
                        <div id="floor-map-inner">
                            <div id="floor-map-wrapper">
                                <div id="floor-map">
                                    <div class="map-title">Denah Layout Interaktif</div>

                                    {{-- SVG & HANDLES BATAS LANTAI --}}
                                    <svg id="admin-floor-boundary-svg" viewBox="0 0 1000 600"
                                        preserveAspectRatio="none">
                                        <polygon id="admin-boundary-polygon" points="" fill="#ffffff"
                                            fill-opacity="0.15" stroke="#0f766e" stroke-width="5"
                                            stroke-linejoin="round" stroke-linecap="round" />
                                        <polygon id="admin-boundary-inner" points="" fill="none" stroke="#10b981"
                                            stroke-width="2" stroke-dasharray="10 5" stroke-linejoin="round"
                                            stroke-linecap="round" />
                                    </svg>
                                    <div id="admin-boundary-handles-container"></div>

                                    @foreach($floor->rooms as $room)
                                        <div class="room-item" data-id="{{ $room->id }}" data-x="{{ $room->position_x }}"
                                            data-y="{{ $room->position_y }}" data-width="{{ $room->width }}"
                                            data-height="{{ $room->height }}" style="
                                                    left: {{ ($room->position_x / 1000) * 100 }}%;
                                                    top: {{ ($room->position_y / 600) * 100 }}%;
                                                    width: {{ ($room->width / 1000) * 100 }}%;
                                                    height: {{ ($room->height / 600) * 100 }}%;
                                                 ">
                                            <div class="room-content">
                                                <div class="room-number">{{ $room->room_number }}</div>
                                                @if($room->name)
                                                    <div class="room-name">{{ $room->name }}</div>
                                                @endif
                                            </div>
                                            <div class="resize-handle"></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- FLOATING COMPASS ON FLOOR EDITOR --}}
                        <div class="absolute top-4 right-4 z-20 bg-white/95 backdrop-blur-xs p-2 rounded-2xl shadow-md border border-gray-200"
                             title="Arah Utara Denah Lantai: {{ round($floor->effective_compass_bearing, 1) }}° (Otomatis dari Kampus {{ round($floor->building->location->compass_bearing ?? 0) }}° − Rotasi Gedung {{ round($floor->building->rotation ?? 0) }}°)">
                            <div class="w-10 h-10 relative flex items-center justify-center">
                                <svg class="w-full h-full" viewBox="0 0 48 48">
                                    <circle cx="24" cy="24" r="22" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5" />
                                    <text x="24" y="9" text-anchor="middle" font-size="7" font-weight="bold" fill="#ef4444">U</text>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none" style="transform: rotate({{ $floor->effective_compass_bearing }}deg);">
                                    <svg class="w-7 h-7 drop-shadow-xs" viewBox="0 0 24 24" fill="none">
                                        <polygon points="12,2 8.5,12 12,9.5" fill="#ef4444" />
                                        <polygon points="12,2 15.5,12 12,9.5" fill="#dc2626" />
                                        <polygon points="12,22 8.5,12 12,14.5" fill="#94a3b8" />
                                        <polygon points="12,22 15.5,12 12,14.5" fill="#64748b" />
                                        <circle cx="12" cy="12" r="2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                                    </svg>
                                </div>
                            </div>
                            <div class="text-[9px] font-bold text-center text-gray-700 font-mono mt-0.5">
                                {{ round($floor->effective_compass_bearing, 1) }}°
                            </div>
                        </div>

                        {{-- FLOATING ZOOM CONTROLS --}}
                        <div id="floor-map-zoom-controls">
                            <button class="floor-zoom-btn" id="floor-zoom-in" title="Zoom In">+</button>
                            <div class="floor-zoom-btn" id="floor-map-zoom-label" style="font-size:10px;">100%</div>
                            <button class="floor-zoom-btn" id="floor-zoom-out" title="Zoom Out">−</button>
                            <button class="floor-zoom-btn" id="floor-zoom-reset" title="Reset"
                                style="font-size:13px;">⌂</button>
                        </div>

                        {{-- TOUCH HINT --}}
                        <div id="floor-map-touch-hint">✌️ Cubit untuk zoom · Geser untuk pan</div>
                    </div>

                    {{-- LEGEND --}}
                    <div
                        class="mt-4 flex flex-wrap items-center gap-4 text-xs text-gray-600 pt-3 border-t border-gray-100">
                        <div class="flex items-center gap-2">
                            <span class="w-3.5 h-3.5 rounded border-2 border-[#84A98C] bg-[#E9F5EC]"></span>
                            <span>Ruangan</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3.5 h-3.5 rounded bg-amber-500"></span>
                            <span>Handle Resize Ukuran</span>
                        </div>
                        <span class="ml-auto font-medium text-gray-500">Total: {{ $floor->rooms->count() }}
                            Ruangan</span>
                    </div>
                </div>

                {{-- DAFTAR RUANGAN --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-4 mb-5 pb-3 border-b border-gray-100">
                        <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">
                            Daftar Ruangan
                        </h2>
                        <span class="text-xs text-gray-400 font-mono">
                            {{ $floor->rooms->count() }} Data
                        </span>
                    </div>

                    @if($floor->rooms->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($floor->rooms as $room)
                                <div
                                    class="border border-gray-200/80 rounded-2xl p-4 hover:border-[#84A98C] hover:shadow-xs transition bg-white flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <div>
                                                <p class="text-[10px] uppercase font-bold tracking-wider text-gray-400">Nomor
                                                    Ruangan</p>
                                                <h3 class="font-bold text-base text-[#2D3B32]">
                                                    {{ $room->room_number }}
                                                </h3>
                                            </div>
                                            <div
                                                class="w-9 h-9 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        </div>

                                        @if($room->name)
                                            <p class="text-xs text-gray-600 line-clamp-2 mb-3">
                                                {{ $room->name }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="pt-3 border-t border-gray-100 flex items-center gap-1.5 mt-2">
                                        <a href="{{ route('rooms.show', $room) }}"
                                            class="flex-1 text-center py-1.5 bg-[#E9F5EC] text-[#52796F] rounded-lg text-xs font-semibold hover:bg-[#84A98C] hover:text-white transition">
                                            Detail
                                        </a>

                                        <a href="{{ route('rooms.edit', $room) }}"
                                            class="px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200/60 rounded-lg text-xs font-semibold hover:bg-amber-100 transition">
                                            Edit
                                        </a>

                                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-2.5 py-1.5 bg-red-50 text-red-600 border border-red-200/60 rounded-lg text-xs font-semibold hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center">
                            <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800">Belum Ada Ruangan</h3>
                            <p class="text-xs text-gray-500 mt-1 mb-5">Tambahkan data ruangan pertama untuk dimasukkan ke
                                denah lantai ini.</p>
                            <a href="{{ route('rooms.create', ['floor_id' => $floor->id]) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#84A98C] text-white rounded-xl text-xs font-semibold hover:bg-[#52796F] transition shadow-xs">
                                + Tambah Ruangan Baru
                            </a>
                        </div>
                    @endif
                </div>

            </main>

        </div>

    </div>


    <script>
        const CANVAS_WIDTH = 1000;
        const CANVAS_HEIGHT = 600;

        const canvas = document.getElementById('floor-map');
        const rooms = document.querySelectorAll('.room-item');
        const saveButton = document.getElementById('save-room-positions');
        const saveMessage = document.getElementById('save-room-message');

        // =========================================================
        // INDOOR NAVIGATION POINTS
        // =========================================================

        const indoorToolButtons = document.querySelectorAll('.indoor-tool-btn');
        const indoorToolStatus = document.getElementById('indoor-tool-status');
        const saveIndoorPointsButton = document.getElementById('save-indoor-points');
        const deleteIndoorPointButton = document.getElementById('delete-indoor-point');
        const indoorRoomSelector = document.getElementById('indoor-room-selector');

        let activeIndoorTool = null;
        let selectedIndoorPoint = null;
        let pathCreationMode = false;
        let pathStartPoint = null;

        const indoorPointData = [
            @foreach($floor->floorNavigationPoints as $point)
                {
                    id: {{ $point->id }},
                    temp_id: null,
                    name: @json($point->name),
                    type: @json($point->type),
                    position_x: {{ $point->position_x }},
                    position_y: {{ $point->position_y }},
                    connector_key: @json($point->connector_key),
                    room_id: {{ $point->room_id ?? 'null' }},
                    outdoor_point_id: {{ $point->outdoor_point_id ?? 'null' }},
                    panorama: @json($point->panorama),
                },
            @endforeach
        ];

        const indoorRooms = @json($floor->rooms->map(fn($room) => ['id' => $room->id, 'room_number' => $room->room_number, 'name' => $room->name])->values());

        const floorRealWidth = {{ (float) ($floor->real_width_m ?: 0) }};
        const floorRealHeight = {{ (float) ($floor->real_height_m ?: 0) }};
        const scaleX_m = floorRealWidth > 0 ? (floorRealWidth / CANVAS_WIDTH) : 0.05;
        const scaleY_m = floorRealHeight > 0 ? (floorRealHeight / CANVAS_HEIGHT) : 0.05;

        function calculatePathDistance(p1, p2) {
            if (!p1 || !p2) return 0;
            const dx = (Number(p2.position_x) - Number(p1.position_x)) * scaleX_m;
            const dy = (Number(p2.position_y) - Number(p1.position_y)) * scaleY_m;
            return Math.sqrt(dx * dx + dy * dy);
        }

        const indoorPathData = [
            @foreach($floor->floorNavigationPaths as $path)
                {
                    id: {{ $path->id }},
                    from_point_id: {{ $path->from_point_id }},
                    to_point_id: {{ $path->to_point_id }},
                    distance: {{ (float) $path->distance }},
                    initial_distance: {{ (float) $path->distance }},
                },
            @endforeach
        ];

        function getIndoorPointIcon(type) {
            switch (type) {
                case 'building_entrance':
                    return '<svg class="w-3.5 h-3.5 mx-auto inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>';

                case 'room_door':
                    return '<svg class="w-3.5 h-3.5 mx-auto inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" /></svg>';

                case 'path':
                    return '•';

                case 'junction':
                    return '✦';

                case 'stair':
                    return '<svg class="w-3.5 h-3.5 mx-auto inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19h4v-4h4v-4h4V7h4" /></svg>';

                case 'lift':
                    return '<svg class="w-3.5 h-3.5 mx-auto inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>';

                default:
                    return '•';
            }
        }

        function getIndoorPointDefaultName(type) {
            switch (type) {
                case 'building_entrance':
                    return 'Pintu Masuk Gedung';

                case 'room_door':
                    return 'Pintu Ruangan';

                case 'path':
                    return 'Titik Jalur';

                case 'junction':
                    return 'Persimpangan';

                case 'stair':
                    return 'Tangga';

                case 'lift':
                    return 'Lift';

                default:
                    return 'Titik Navigasi';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | GAMBAR EKSTERNAL UNTUK TITIK DENAH (PINTU KACA, PINTU KAYU, TANGGA, LIFT)
        |--------------------------------------------------------------------------
        */
        function getIndoorPointExternalGraphic(type) {
            switch (type) {
                case 'building_entrance':
                    return `<svg viewBox="0 0 48 38" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="glassGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#BAE6FD" stop-opacity="0.95"/>
                                <stop offset="50%" stop-color="#7DD3FC" stop-opacity="0.8"/>
                                <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.9"/>
                            </linearGradient>
                            <linearGradient id="metalFrame" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#334155"/>
                                <stop offset="100%" stop-color="#0F172A"/>
                            </linearGradient>
                        </defs>
                        <rect x="2" y="2" width="44" height="34" rx="2" fill="url(#metalFrame)"/>
                        <rect x="4" y="4" width="19" height="30" rx="1" fill="url(#glassGrad)" stroke="#0284C7" stroke-width="0.75"/>
                        <rect x="25" y="4" width="19" height="30" rx="1" fill="url(#glassGrad)" stroke="#0284C7" stroke-width="0.75"/>
                        <path d="M6 6 L18 6 L10 32 L4 32 Z" fill="#FFFFFF" opacity="0.4"/>
                        <path d="M27 6 L39 6 L31 32 L25 32 Z" fill="#FFFFFF" opacity="0.4"/>
                        <line x1="24" y1="3" x2="24" y2="35" stroke="#0F172A" stroke-width="1.5"/>
                        <rect x="20.5" y="14" width="1.8" height="12" rx="0.9" fill="#F8FAFC" stroke="#64748B" stroke-width="0.5"/>
                        <rect x="25.7" y="14" width="1.8" height="12" rx="0.9" fill="#F8FAFC" stroke="#64748B" stroke-width="0.5"/>
                        <rect x="18" y="2" width="12" height="2" rx="1" fill="#0284C7"/>
                    </svg>`;

                case 'room_door':
                    return `<svg viewBox="0 0 48 38" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="woodPanel" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#B45309"/>
                                <stop offset="50%" stop-color="#92400E"/>
                                <stop offset="100%" stop-color="#78350F"/>
                            </linearGradient>
                            <linearGradient id="woodFrame" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#451A03"/>
                                <stop offset="100%" stop-color="#2D1102"/>
                            </linearGradient>
                        </defs>
                        <rect x="5" y="2" width="38" height="34" rx="2" fill="url(#woodFrame)"/>
                        <rect x="8" y="4" width="32" height="30" rx="1" fill="url(#woodPanel)"/>
                        <rect x="12" y="7" width="24" height="11" rx="1" fill="#78350F" stroke="#D97706" stroke-width="0.8"/>
                        <rect x="13.5" y="8.5" width="21" height="8" rx="0.5" fill="#92400E"/>
                        <rect x="12" y="20" width="24" height="11" rx="1" fill="#78350F" stroke="#D97706" stroke-width="0.8"/>
                        <rect x="13.5" y="21.5" width="21" height="8" rx="0.5" fill="#92400E"/>
                        <rect x="34" y="17" width="3" height="6" rx="1" fill="#FDE047" stroke="#CA8A04" stroke-width="0.5"/>
                        <circle cx="35.5" cy="18.5" r="1.2" fill="#EAB308"/>
                        <line x1="33" y1="18.5" x2="35.5" y2="18.5" stroke="#EAB308" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>`;

                case 'stair':
                    return `<svg viewBox="0 0 48 38" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="stairConcrete" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#94A3B8"/>
                                <stop offset="100%" stop-color="#475569"/>
                            </linearGradient>
                        </defs>
                        <rect x="2" y="2" width="44" height="34" rx="3" fill="#F8FAFC" stroke="#CBD5E1" stroke-width="1"/>
                        <path d="M6 32 L6 26 L12 26 L12 20 L18 20 L18 14 L24 14 L24 8 L32 8 L32 32 Z" fill="url(#stairConcrete)"/>
                        <line x1="6" y1="26" x2="12" y2="26" stroke="#E2E8F0" stroke-width="2"/>
                        <line x1="12" y1="20" x2="18" y2="20" stroke="#E2E8F0" stroke-width="2"/>
                        <line x1="18" y1="14" x2="24" y2="14" stroke="#E2E8F0" stroke-width="2"/>
                        <line x1="24" y1="8" x2="32" y2="8" stroke="#E2E8F0" stroke-width="2"/>
                        <line x1="6" y1="26" x2="8" y2="26" stroke="#F59E0B" stroke-width="2.5"/>
                        <line x1="12" y1="20" x2="14" y2="20" stroke="#F59E0B" stroke-width="2.5"/>
                        <line x1="18" y1="14" x2="20" y2="14" stroke="#F59E0B" stroke-width="2.5"/>
                        <line x1="24" y1="8" x2="26" y2="8" stroke="#F59E0B" stroke-width="2.5"/>
                        <path d="M8 22 L26 4 L38 4" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round"/>
                        <line x1="9" y1="23" x2="9" y2="26" stroke="#9A3412" stroke-width="1.2"/>
                        <line x1="15" y1="17" x2="15" y2="20" stroke="#9A3412" stroke-width="1.2"/>
                        <line x1="21" y1="11" x2="21" y2="14" stroke="#9A3412" stroke-width="1.2"/>
                        <line x1="30" y1="4" x2="30" y2="8" stroke="#9A3412" stroke-width="1.2"/>
                        <path d="M38 28 L38 18 M35 21 L38 18 L41 21" fill="none" stroke="#EA580C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>`;

                case 'lift':
                    return `<svg viewBox="0 0 48 38" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="liftSteel" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#E2E8F0"/>
                                <stop offset="40%" stop-color="#CBD5E1"/>
                                <stop offset="100%" stop-color="#94A3B8"/>
                            </linearGradient>
                        </defs>
                        <rect x="3" y="2" width="42" height="34" rx="2" fill="#334155" stroke="#1E293B" stroke-width="1"/>
                        <rect x="7" y="4" width="34" height="6" rx="1.5" fill="#0F172A"/>
                        <text x="14" y="9.2" fill="#22C55E" font-size="5" font-weight="900" font-family="monospace">L</text>
                        <path d="M32 9 L34 6 L36 9 Z" fill="#22C55E"/>
                        <path d="M32 9.5 L34 11.5 L36 9.5 Z" fill="#475569"/>
                        <rect x="7" y="11" width="16" height="23" fill="url(#liftSteel)"/>
                        <rect x="25" y="11" width="16" height="23" fill="url(#liftSteel)"/>
                        <line x1="12" y1="12" x2="12" y2="33" stroke="#FFFFFF" stroke-width="1" opacity="0.6"/>
                        <line x1="30" y1="12" x2="30" y2="33" stroke="#FFFFFF" stroke-width="1" opacity="0.6"/>
                        <line x1="24" y1="11" x2="24" y2="34" stroke="#475569" stroke-width="1.8"/>
                        <rect x="42" y="18" width="2" height="6" rx="0.8" fill="#F8FAFC"/>
                        <circle cx="43" cy="20" r="0.6" fill="#7C3AED"/>
                    </svg>`;

                default:
                    return '';
            }
        }

        function renderIndoorPoint(point) {

            const selector = point.id
                ? `.indoor-navigation-point[data-id="${point.id}"]`
                : `.indoor-navigation-point[data-temp-id="${point.temp_id}"]`;

            const oldPoint = canvas.querySelector(selector);

            if (oldPoint) {
                oldPoint.remove();
            }

            const element = document.createElement('div');

            element.className =
                `indoor-navigation-point type-${point.type}`;

            element.dataset.id = point.id ?? '';
            element.dataset.tempId = point.temp_id ?? '';
            element.dataset.type = point.type;
            element.dataset.x = Number(point.position_x).toFixed(2);
            element.dataset.y = Number(point.position_y).toFixed(2);
            element.dataset.name = point.name || '';
            element.dataset.connectorKey =
                point.connector_key || '';
            element.dataset.roomId =
                point.room_id ?? '';
            element.dataset.outdoorPointId =
                point.outdoor_point_id ?? '';
            element.dataset.panorama =
                point.panorama ?? '';

            element.style.left =
                ((Number(point.position_x) / CANVAS_WIDTH) * 100) + '%';

            element.style.top =
                ((Number(point.position_y) / CANVAS_HEIGHT) * 100) + '%';

            const graphicHtml = getIndoorPointExternalGraphic(point.type);
            const isNearTop = Number(point.position_y) < 55;
            if (isNearTop) {
                element.classList.add('graphic-below');
            }

            element.innerHTML = `
                ${graphicHtml ? `<div class="indoor-point-external-graphic ${isNearTop ? 'pos-below' : ''}" title="${point.name || getIndoorPointDefaultName(point.type)}">${graphicHtml}</div>` : ''}
                <span class="point-icon-inner">${getIndoorPointIcon(point.type)}</span>
                <div class="indoor-navigation-label">
                    ${point.name || getIndoorPointDefaultName(point.type)}
                </div>
                ${(point.type === 'junction' && point.panorama) ? '<span class="indoor-point-pano-indicator" title="Ada Panorama 360°"><span class="text-[9px] font-bold text-purple-600 bg-white rounded-full px-1 shadow-2xs">360°</span></span>' : ''}
            `;

            let draggingPoint = false;
            let dragOffsetX = 0;
            let dragOffsetY = 0;
            let pointerDownPos = { x: 0, y: 0 };
            let hasDragged = false;

            /*
            |--------------------------------------------------------------------------
            | KLIK / MULAI GESER
            |--------------------------------------------------------------------------
            */

            element.addEventListener(
                'pointerdown',
                function (event) {

                    event.stopPropagation();
                    pointerDownPos = { x: event.clientX, y: event.clientY };
                    hasDragged = false;

                    /*
                    |--------------------------------------------------------------------------
                    | MODE BUAT JALUR
                    |--------------------------------------------------------------------------
                    */

                    if (pathCreationMode) {

                        if (!point.id) {
                            alert(
                                'Simpan titik terlebih dahulu sebelum membuat jalur.'
                            );

                            return;
                        }

                        if (!pathStartPoint) {

                            pathStartPoint = point;

                            element.classList.add('selected');

                            indoorToolStatus.textContent =
                                `Titik awal: ${point.name}. Sekarang klik titik tujuan.`;

                            return;
                        }

                        if (
                            Number(pathStartPoint.id) ===
                            Number(point.id)
                        ) {

                            alert(
                                'Titik awal dan titik tujuan tidak boleh sama.'
                            );

                            return;
                        }

                        createIndoorPath(
                            pathStartPoint,
                            point
                        );

                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | PILIH TITIK
                    |--------------------------------------------------------------------------
                    */

                    document
                        .querySelectorAll(
                            '.indoor-navigation-point'
                        )
                        .forEach(item => {
                            item.classList.remove('selected');
                        });

                    element.classList.add('selected');

                    selectedIndoorPoint = element;

                    if (point.type === 'junction') {
                        const hasPano = !!(element.dataset.panorama);
                        indoorToolStatus.innerHTML = `Titik terpilih: <b>${point.name || 'Persimpangan'}</b> (Persimpangan). ${hasPano ? '<span class="text-emerald-700 font-bold">✓ Panorama Tersedia</span>' : '<span class="text-amber-700 font-bold">! Belum Ada Panorama</span>'} <button type="button" class="ml-2 px-2.5 py-1 rounded-lg bg-purple-600 text-white text-xs font-bold hover:bg-purple-700 shadow-xs inline-flex items-center gap-1" onclick="openIndoorPointPanoramaModal(${point.id ? point.id : 'null'}, '${point.temp_id ?? ''}')">Kelola Panorama 360°</button>`;
                    } else {
                        indoorToolStatus.textContent = `Titik terpilih: ${point.name || getIndoorPointDefaultName(point.type)}.`;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | MULAI DRAG
                    |--------------------------------------------------------------------------
                    */

                    const canvasRect =
                        canvas.getBoundingClientRect();

                    const scaleX =
                        CANVAS_WIDTH / canvasRect.width;

                    const scaleY =
                        CANVAS_HEIGHT / canvasRect.height;

                    const pointerX =
                        (event.clientX - canvasRect.left)
                        * scaleX;

                    const pointerY =
                        (event.clientY - canvasRect.top)
                        * scaleY;

                    dragOffsetX =
                        pointerX -
                        Number(element.dataset.x);

                    dragOffsetY =
                        pointerY -
                        Number(element.dataset.y);

                    draggingPoint = true;

                    element.setPointerCapture(
                        event.pointerId
                    );
                }
            );

            /*
            |--------------------------------------------------------------------------
            | SAAT TITIK DIGESER
            |--------------------------------------------------------------------------
            */

            element.addEventListener(
                'pointermove',
                function (event) {

                    if (Math.hypot(event.clientX - pointerDownPos.x, event.clientY - pointerDownPos.y) > 4) {
                        hasDragged = true;
                    }

                    if (!draggingPoint) {
                        return;
                    }

                    const canvasRect =
                        canvas.getBoundingClientRect();

                    const scaleX =
                        CANVAS_WIDTH / canvasRect.width;

                    const scaleY =
                        CANVAS_HEIGHT / canvasRect.height;

                    const pointerX =
                        (event.clientX - canvasRect.left)
                        * scaleX;

                    const pointerY =
                        (event.clientY - canvasRect.top)
                        * scaleY;

                    const newX = clamp(
                        pointerX - dragOffsetX,
                        0,
                        CANVAS_WIDTH
                    );

                    const newY = clamp(
                        pointerY - dragOffsetY,
                        0,
                        CANVAS_HEIGHT
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | Update tampilan
                    |--------------------------------------------------------------------------
                    */

                    element.dataset.x =
                        newX.toFixed(2);

                    element.dataset.y =
                        newY.toFixed(2);

                    element.style.left =
                        ((newX / CANVAS_WIDTH) * 100) + '%';

                    element.style.top =
                        ((newY / CANVAS_HEIGHT) * 100) + '%';

                    const isNearTop = newY < 55;
                    const graphicEl = element.querySelector('.indoor-point-external-graphic');
                    if (graphicEl) {
                        if (isNearTop) {
                            graphicEl.classList.add('pos-below');
                            element.classList.add('graphic-below');
                        } else {
                            graphicEl.classList.remove('pos-below');
                            element.classList.remove('graphic-below');
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Update data JS
                    |--------------------------------------------------------------------------
                    */

                    const dataPoint =
                        indoorPointData.find(item => {

                            if (
                                point.id &&
                                Number(item.id) === Number(point.id)
                            ) {
                                return true;
                            }

                            if (
                                point.temp_id &&
                                item.temp_id === point.temp_id
                            ) {
                                return true;
                            }

                            return false;
                        });

                    if (dataPoint) {

                        dataPoint.position_x =
                            Number(newX.toFixed(2));

                        dataPoint.position_y =
                            Number(newY.toFixed(2));
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Update jalur secara visual & kalkulasi jarak dinamis
                    |--------------------------------------------------------------------------
                    */

                    renderAllIndoorPaths(point.id || point.temp_id);

                    const connectedPaths = indoorPathData.filter(p => {
                        return (point.id && (Number(p.from_point_id) === Number(point.id) || Number(p.to_point_id) === Number(point.id))) ||
                            (point.temp_id && (p.from_point_id === point.temp_id || p.to_point_id === point.temp_id));
                    });

                    if (connectedPaths.length > 0) {
                        const distSummary = connectedPaths.map(p => {
                            const isFrom = point.id ? (Number(p.from_point_id) === Number(point.id)) : (p.from_point_id === point.temp_id);
                            const otherId = isFrom ? p.to_point_id : p.from_point_id;
                            const otherPt = indoorPointData.find(pt => (pt.id && Number(pt.id) === Number(otherId)) || (pt.temp_id && pt.temp_id === otherId));
                            const otherName = otherPt ? (otherPt.name || getIndoorPointDefaultName(otherPt.type)) : 'Titik';
                            const initDist = p.initial_distance !== undefined ? p.initial_distance : p.distance;
                            const delta = p.distance - initDist;
                            const sign = delta >= 0 ? '+' : '';
                            return `ke "${otherName}": ${p.distance.toFixed(2)} m (${sign}${delta.toFixed(2)} m)`;
                        }).join(' | ');

                        indoorToolStatus.textContent = `Menggeser "${point.name || 'Titik'}": Jarak ${distSummary}`;
                    }
                }
            );

            /*
            |--------------------------------------------------------------------------
            | SELESAI GESER
            |--------------------------------------------------------------------------
            */

            element.addEventListener(
                'pointerup',
                function (event) {

                    /* Klik bersih pada titik persimpangan → buka modal panorama */
                    if (!hasDragged && !pathCreationMode && point.type === 'junction') {
                        openIndoorPointPanoramaModal(point.id ? point.id : null, point.temp_id ?? '');
                    }

                    if (!draggingPoint) {
                        return;
                    }

                    draggingPoint = false;

                    try {
                        element.releasePointerCapture(
                            event.pointerId
                        );
                    } catch (e) { }

                    const connectedPaths = indoorPathData.filter(p => {
                        return (point.id && (Number(p.from_point_id) === Number(point.id) || Number(p.to_point_id) === Number(point.id))) ||
                            (point.temp_id && (p.from_point_id === point.temp_id || p.to_point_id === point.temp_id));
                    });

                    if (connectedPaths.length > 0) {
                        const distSummary = connectedPaths.map(p => {
                            const isFrom = point.id ? (Number(p.from_point_id) === Number(point.id)) : (p.from_point_id === point.temp_id);
                            const otherId = isFrom ? p.to_point_id : p.from_point_id;
                            const otherPt = indoorPointData.find(pt => (pt.id && Number(pt.id) === Number(otherId)) || (pt.temp_id && pt.temp_id === otherId));
                            const otherName = otherPt ? (otherPt.name || getIndoorPointDefaultName(otherPt.type)) : 'Titik';
                            const initDist = p.initial_distance !== undefined ? p.initial_distance : p.distance;
                            const delta = p.distance - initDist;
                            const sign = delta >= 0 ? '+' : '';
                            return `ke "${otherName}" jadi <b>${p.distance.toFixed(2)} m</b> (${sign}${delta.toFixed(2)} m)`;
                        }).join(' • ');

                        indoorToolStatus.innerHTML = `<span class="font-bold text-blue-700">Jarak navigasi berubah:</span> ${distSummary}. <span class="font-semibold text-emerald-700">Klik "Simpan Titik Navigasi" untuk menyimpan perubahan jarak ini.</span>`;
                    } else {
                        indoorToolStatus.textContent =
                            `Posisi "${point.name || 'Titik navigasi'}" berubah. Klik "Simpan Titik Navigasi" untuk menyimpan.`;
                    }

                    renderAllIndoorPaths();
                }
            );

            element.addEventListener(
                'pointercancel',
                function () {
                    draggingPoint = false;
                    renderAllIndoorPaths();
                }
            );



            canvas.appendChild(element);
        }

        function renderAllIndoorPoints() {

            canvas
                .querySelectorAll('.indoor-navigation-point')
                .forEach(point => point.remove());

            indoorPointData.forEach(point => {
                renderIndoorPoint(point);
            });
        }

        function renderAllIndoorPaths(activeMovingPointId = null) {

            const oldLayer = canvas.querySelector(
                '.indoor-navigation-path-layer'
            );

            if (oldLayer) {
                oldLayer.remove();
            }

            const svg = document.createElementNS(
                'http://www.w3.org/2000/svg',
                'svg'
            );

            svg.classList.add(
                'indoor-navigation-path-layer'
            );

            svg.setAttribute(
                'viewBox',
                '0 0 1000 600'
            );

            svg.setAttribute(
                'preserveAspectRatio',
                'none'
            );

            indoorPathData.forEach(path => {

                const fromPoint = indoorPointData.find(
                    point =>
                        (point.id && Number(point.id) === Number(path.from_point_id)) ||
                        (point.temp_id && point.temp_id === path.from_point_id)
                );

                const toPoint = indoorPointData.find(
                    point =>
                        (point.id && Number(point.id) === Number(path.to_point_id)) ||
                        (point.temp_id && point.temp_id === path.to_point_id)
                );

                if (!fromPoint || !toPoint) {
                    return;
                }

                // Kalkulasi jarak dinamis berdasarkan koordinat titik terbaru
                const currentDist = calculatePathDistance(fromPoint, toPoint);
                path.distance = currentDist;
                if (path.initial_distance === undefined) {
                    path.initial_distance = currentDist;
                }

                const isMovingThis = activeMovingPointId && (
                    (fromPoint.id && Number(fromPoint.id) === Number(activeMovingPointId)) ||
                    (toPoint.id && Number(toPoint.id) === Number(activeMovingPointId)) ||
                    fromPoint.temp_id === activeMovingPointId ||
                    toPoint.temp_id === activeMovingPointId
                );

                const line = document.createElementNS(
                    'http://www.w3.org/2000/svg',
                    'line'
                );

                line.classList.add(
                    'indoor-navigation-path'
                );

                if (isMovingThis) {
                    line.classList.add('changing');
                }

                line.dataset.id = path.id;

                line.setAttribute(
                    'x1',
                    Number(fromPoint.position_x)
                );

                line.setAttribute(
                    'y1',
                    Number(fromPoint.position_y)
                );

                line.setAttribute(
                    'x2',
                    Number(toPoint.position_x)
                );

                line.setAttribute(
                    'y2',
                    Number(toPoint.position_y)
                );

                svg.appendChild(line);

                // BADGE LABEL INFORMASI JARAK PADA JALUR
                const midX = (Number(fromPoint.position_x) + Number(toPoint.position_x)) / 2;
                const midY = (Number(fromPoint.position_y) + Number(toPoint.position_y)) / 2;

                const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
                g.classList.add('path-distance-badge');
                if (isMovingThis) {
                    g.classList.add('active-change');
                }

                let deltaStr = '';
                if (isMovingThis && path.initial_distance !== undefined) {
                    const delta = currentDist - path.initial_distance;
                    if (Math.abs(delta) >= 0.05) {
                        deltaStr = ` (${delta >= 0 ? '+' : ''}${delta.toFixed(2)}m)`;
                    }
                }

                const labelStr = `${currentDist.toFixed(2)} m${deltaStr}`;
                const badgeWidth = Math.max(50, labelStr.length * 6.5 + 14);
                const badgeHeight = 18;

                const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                rect.setAttribute('x', midX - badgeWidth / 2);
                rect.setAttribute('y', midY - badgeHeight / 2);
                rect.setAttribute('width', badgeWidth);
                rect.setAttribute('height', badgeHeight);
                rect.setAttribute('rx', '9');
                rect.classList.add('path-badge-bg');

                const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                text.setAttribute('x', midX);
                text.setAttribute('y', midY + 3.5);
                text.setAttribute('text-anchor', 'middle');
                text.classList.add('path-badge-text');
                text.textContent = labelStr;

                g.appendChild(rect);
                g.appendChild(text);
                svg.appendChild(g);
            });

            canvas.appendChild(svg);
        }

        async function createIndoorPath(
            fromPoint,
            toPoint
        ) {

            try {

                indoorToolStatus.textContent =
                    'Menyimpan jalur...';

                const response = await fetch(
                    "{{ route('floors.navigation-paths.store', $floor) }}",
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
                                    .getAttribute('content')
                        },

                        body: JSON.stringify({
                            from_point_id: fromPoint.id,
                            to_point_id: toPoint.id
                        })
                    }
                );

                const result =
                    await response.json();

                console.log(
                    'HASIL JALUR:',
                    result
                );

                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Gagal membuat jalur.'
                    );
                }

                indoorPathData.push(
                    result.data
                );

                renderAllIndoorPaths();

                /*
                |--------------------------------------------------------------------------
                | Reset pemilihan
                |--------------------------------------------------------------------------
                */

                document
                    .querySelectorAll('.indoor-navigation-point')
                    .forEach(point => {
                        point.classList.remove('selected');
                    });

                pathStartPoint = null;

                indoorToolStatus.textContent =
                    `Jalur berhasil dibuat: ${fromPoint.name} → ${toPoint.name} (${Number(result.data.distance).toFixed(2)} meter).`;

            } catch (error) {

                console.error(
                    'ERROR MEMBUAT JALUR:',
                    error
                );

                alert(
                    error.message ||
                    'Terjadi kesalahan saat membuat jalur.'
                );
            }
        }

        renderAllIndoorPaths();
        renderAllIndoorPoints();


        // =========================================================
        // PILIH TOOL
        // =========================================================

        indoorToolButtons.forEach(button => {

            button.addEventListener('click', function () {

                /*
                |--------------------------------------------------------------------------
                | MATIKAN MODE JALUR
                |--------------------------------------------------------------------------
                */

                pathCreationMode = false;
                pathStartPoint = null;

                document
                    .querySelectorAll('.indoor-navigation-point')
                    .forEach(point => {
                        point.classList.remove('selected');
                    });

                /*
                |--------------------------------------------------------------------------
                | RESET BUTTON
                |--------------------------------------------------------------------------
                */

                indoorToolButtons.forEach(item => {
                    item.classList.remove('active');
                });

                this.classList.add('active');

                activeIndoorTool = this.dataset.type;

                /*
                |--------------------------------------------------------------------------
                | DROPDOWN RUANGAN
                |--------------------------------------------------------------------------
                */
                const roomContainer = document.getElementById('indoor-room-selector-container');

                if (activeIndoorTool === 'room_door') {

                    if (roomContainer) roomContainer.classList.remove('hidden');
                    indoorRoomSelector.classList.remove('hidden');

                    indoorToolStatus.textContent =
                        'Pilih ruangan terlebih dahulu pada panel di atas, kemudian klik posisi pintunya di denah.';

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | DROPDOWN PINTU MASUK GEDUNG (BUILDING ENTRANCE)
                |--------------------------------------------------------------------------
                */

                const entranceContainer = document.getElementById('indoor-entrance-selector-container');

                if (activeIndoorTool === 'building_entrance') {
                    if (entranceContainer) entranceContainer.classList.remove('hidden');
                } else {
                    if (entranceContainer) entranceContainer.classList.add('hidden');
                }

                /*
                |--------------------------------------------------------------------------
                | TOOL SELAIN PINTU RUANGAN
                |--------------------------------------------------------------------------
                */

                if (roomContainer) roomContainer.classList.add('hidden');
                indoorRoomSelector.classList.add('hidden');
                indoorRoomSelector.value = '';

                indoorToolStatus.textContent =
                    `Mode ${getIndoorPointDefaultName(activeIndoorTool)} aktif. Klik pada denah untuk membuat titik.`;
            });

        });

        const createIndoorPathButton =
            document.getElementById('create-indoor-path');

        createIndoorPathButton.addEventListener(
            'click',
            function () {

                pathCreationMode = true;
                pathStartPoint = null;

                indoorToolButtons.forEach(button => {
                    button.classList.remove('active');
                });

                const roomContainer = document.getElementById('indoor-room-selector-container');
                if (roomContainer) roomContainer.classList.add('hidden');

                this.classList.add('active');

                document
                    .querySelectorAll('.indoor-navigation-point')
                    .forEach(point => {
                        point.classList.remove('selected');
                    });

                indoorToolStatus.textContent =
                    'Mode buat jalur aktif. Klik titik awal, lalu klik titik tujuan.';
            }
        );

        /*
        |--------------------------------------------------------------------------
        | TOGGLE TAMPILAN GAMBAR EKSTERNAL PADA DENAH
        |--------------------------------------------------------------------------
        */
        const togglePointGraphicsBtn = document.getElementById('toggle-point-graphics');
        let pointGraphicsVisible = true;
        if (togglePointGraphicsBtn) {
            togglePointGraphicsBtn.addEventListener('click', function () {
                pointGraphicsVisible = !pointGraphicsVisible;
                canvas.classList.toggle('hide-point-graphics', !pointGraphicsVisible);
                const icon = document.getElementById('toggle-graphics-icon');
                const text = document.getElementById('toggle-graphics-text');
                if (pointGraphicsVisible) {
                    if (icon) icon.innerHTML = '<svg class="w-3.5 h-3.5 text-slate-600 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>';
                    if (text) text.textContent = 'Gambar: Tampil';
                    this.classList.remove('bg-slate-100', 'text-slate-400');
                } else {
                    if (icon) icon.innerHTML = '<svg class="w-3.5 h-3.5 text-slate-400 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" /></svg>';
                    if (text) text.textContent = 'Gambar: Sembunyi';
                    this.classList.add('bg-slate-100', 'text-slate-400');
                }
            });
        }

        // =========================================================
        // KLIK / POINTER PADA DENAH UNTUK MEMBUAT TITIK
        // =========================================================

        canvas.addEventListener(
            'pointerdown',
            function (event) {

                if (!activeIndoorTool) {
                    return;
                }

                if (event.target.closest('.room-item')) {
                    return;
                }

                if (
                    event.target.closest(
                        '.indoor-navigation-point'
                    )
                ) {
                    return;
                }

                event.preventDefault();
                event.stopPropagation();

                const rect =
                    canvas.getBoundingClientRect();

                const scaleX =
                    CANVAS_WIDTH / rect.width;

                const scaleY =
                    CANVAS_HEIGHT / rect.height;

                const positionX = clamp(
                    (event.clientX - rect.left) * scaleX,
                    0,
                    CANVAS_WIDTH
                );

                const positionY = clamp(
                    (event.clientY - rect.top) * scaleY,
                    0,
                    CANVAS_HEIGHT
                );

                /*
                |--------------------------------------------------------------------------
                | ROOM DOOR
                |--------------------------------------------------------------------------
                */
                let roomId = null;
                if (activeIndoorTool === 'room_door') {

                    roomId = indoorRoomSelector.value
                        ? Number(indoorRoomSelector.value)
                        : null;

                    if (!roomId) {

                        alert(
                            'Pilih ruangan terlebih dahulu.'
                        );

                        indoorToolStatus.textContent =
                            'Silakan pilih ruangan sebelum menentukan posisi pintu.';

                        return;
                    }
                }

                let connectorKey = null;

                if (
                    activeIndoorTool === 'stair' ||
                    activeIndoorTool === 'lift'
                ) {

                    connectorKey = prompt(
                        'Connector Key untuk titik ini:',
                        activeIndoorTool === 'stair'
                            ? 'tangga_a'
                            : 'lift_a'
                    );

                    if (connectorKey === null) {
                        return;
                    }

                    connectorKey =
                        connectorKey.trim() || null;
                }

                let defaultName =
                    getIndoorPointDefaultName(activeIndoorTool);

                if (activeIndoorTool === 'room_door') {

                    const selectedRoom =
                        indoorRooms.find(
                            room => Number(room.id) === Number(roomId)
                        );

                    if (selectedRoom) {

                        defaultName =
                            `Pintu ${selectedRoom.room_number}`;

                        if (selectedRoom.name) {
                            defaultName +=
                                ` - ${selectedRoom.name}`;
                        }
                    }
                }

                let name = prompt(
                    'Nama titik navigasi:',
                    defaultName
                );

                if (name === null) {
                    return;
                }

                name = name.trim();

                if (!name) {

                    alert(
                        'Nama titik wajib diisi.'
                    );

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | TITIK BARU SEMENTARA
                |--------------------------------------------------------------------------
                */

                const tempId =
                    'new_' +
                    Date.now() +
                    '_' +
                    Math.random()
                        .toString(36)
                        .slice(2, 8);

                const newPoint = {

                    id: null,

                    temp_id: tempId,

                    name: name,

                    type: activeIndoorTool,

                    position_x:
                        Number(
                            positionX.toFixed(2)
                        ),

                    position_y:
                        Number(
                            positionY.toFixed(2)
                        ),

                    connector_key:
                        connectorKey,

                    room_id:
                        roomId,

                    outdoor_point_id: (() => {
                        if (activeIndoorTool === 'building_entrance') {
                            const sel = document.getElementById('indoor-entrance-selector');
                            return sel && sel.value ? Number(sel.value) : null;
                        }
                        return null;
                    })(),

                    panorama: null
                };

                /*
                |--------------------------------------------------------------------------
                | SIMPAN SEMENTARA DI JAVASCRIPT
                |--------------------------------------------------------------------------
                */

                indoorPointData.push(
                    newPoint
                );

                /*
                |--------------------------------------------------------------------------
                | TAMPILKAN DI DENAH
                |--------------------------------------------------------------------------
                */

                renderIndoorPoint(
                    newPoint
                );

                /*
                |--------------------------------------------------------------------------
                | HAPUS RUANGAN DARI DROPDOWN
                |--------------------------------------------------------------------------
                */
                if (
                    activeIndoorTool === 'room_door' &&
                    roomId
                ) {

                    const option =
                        indoorRoomSelector.querySelector(
                            `option[value="${roomId}"]`
                        );

                    if (option) {
                        option.remove();
                    }

                    indoorRoomSelector.value = '';

                    indoorToolStatus.textContent =
                        `Pintu "${name}" dibuat. Klik "Simpan Titik" untuk menyimpan.`;
                } else {
                    indoorToolStatus.textContent =
                        `Titik "${name}" baru dibuat. Belum disimpan ke database. Klik "Simpan Titik".`;
                }
            }
        );

        // =========================================================
        // HAPUS TITIK
        // =========================================================

        deleteIndoorPointButton.addEventListener(
            'click',
            async function () {

                if (!selectedIndoorPoint) {
                    alert('Pilih titik navigasi terlebih dahulu.');
                    return;
                }

                const pointId =
                    selectedIndoorPoint.dataset.id;

                const pointName =
                    selectedIndoorPoint.dataset.name;

                if (
                    !confirm(
                        `Yakin ingin menghapus titik "${pointName}"?`
                    )
                ) {
                    return;
                }

                try {

                    const response = await fetch(
                        `/SiberMapadmin/floors/{{ $floor->id }}/navigation-points/${pointId}`,
                        {
                            method: 'DELETE',

                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN':
                                    document
                                        .querySelector(
                                            'meta[name="csrf-token"]'
                                        )
                                        .getAttribute('content')
                            }
                        }
                    );

                    const result =
                        await response.json();

                    if (!response.ok) {
                        throw new Error(
                            result.message ||
                            'Gagal menghapus titik.'
                        );
                    }

                    selectedIndoorPoint.remove();

                    const index =
                        indoorPointData.findIndex(
                            item =>
                                Number(item.id) === Number(pointId)
                        );

                    if (index !== -1) {
                        indoorPointData.splice(index, 1);
                    }

                    selectedIndoorPoint = null;

                    indoorToolStatus.textContent =
                        'Titik navigasi berhasil dihapus.';

                } catch (error) {

                    console.error(error);

                    alert(
                        error.message ||
                        'Gagal menghapus titik.'
                    );
                }
            }
        );


        // =========================================================
        // SIMPAN POSISI TITIK
        // =========================================================

        saveIndoorPointsButton.addEventListener(
            'click',
            async function () {

                const points = [];

                canvas
                    .querySelectorAll(
                        '.indoor-navigation-point'
                    )
                    .forEach(point => {

                        points.push({

                            id:
                                point.dataset.id
                                    ? parseInt(
                                        point.dataset.id
                                    )
                                    : null,

                            temp_id:
                                point.dataset.tempId ||
                                null,

                            name:
                                point.dataset.name ||
                                null,

                            type:
                                point.dataset.type ||
                                null,

                            room_id:
                                point.dataset.roomId
                                    ? parseInt(
                                        point.dataset.roomId
                                    )
                                    : null,

                            connector_key:
                                point.dataset.connectorKey ||
                                null,

                            outdoor_point_id:
                                point.dataset.outdoorPointId
                                    ? parseInt(point.dataset.outdoorPointId)
                                    : null,

                            position_x:
                                parseFloat(
                                    point.dataset.x
                                ),

                            position_y:
                                parseFloat(
                                    point.dataset.y
                                ),

                            status: true
                        });
                    });

                if (points.length === 0) {

                    alert(
                        'Belum ada titik navigasi.'
                    );

                    return;
                }

                saveIndoorPointsButton.disabled =
                    true;

                const originalText =
                    saveIndoorPointsButton.innerText;

                saveIndoorPointsButton.innerText =
                    'Menyimpan...';

                try {

                    const response =
                        await fetch(
                            "{{ route('floors.navigation-points.positions', $floor) }}",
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
                                            )
                                },

                                body: JSON.stringify({
                                    points: points
                                })
                            }
                        );

                    const result =
                        await response.json();

                    if (!response.ok) {

                        throw new Error(
                            result.message ||
                            'Gagal menyimpan titik.'
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE ID TITIK BARU
                    |--------------------------------------------------------------------------
                    */

                    if (
                        Array.isArray(
                            result.created
                        )
                    ) {

                        result.created.forEach(
                            created => {

                                const localPoint =
                                    indoorPointData.find(
                                        point =>
                                            point.temp_id ===
                                            created.temp_id
                                    );

                                if (!localPoint) {
                                    return;
                                }

                                localPoint.id =
                                    created.id;

                                delete localPoint.temp_id;

                                const element =
                                    canvas.querySelector(
                                        `.indoor-navigation-point[data-temp-id="${created.temp_id}"]`
                                    );

                                if (element) {

                                    element.dataset.id =
                                        created.id;

                                    element.dataset.tempId =
                                        '';
                                }
                            }
                        );
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE JARAK JALUR & RESET INITIAL DISTANCE
                    |--------------------------------------------------------------------------
                    */
                    if (Array.isArray(result.updated_paths)) {
                        result.updated_paths.forEach(up => {
                            const localPath = indoorPathData.find(p => Number(p.id) === Number(up.id));
                            if (localPath) {
                                localPath.distance = Number(up.distance);
                                localPath.initial_distance = Number(up.distance);
                            }
                        });
                    } else {
                        indoorPathData.forEach(p => {
                            p.initial_distance = p.distance;
                        });
                    }

                    renderAllIndoorPaths();

                    indoorToolStatus.innerHTML = `✓ <span class="font-bold text-emerald-700">${result.message || 'Semua titik navigasi & jarak jalur berhasil disimpan ke database.'}</span>`;

                } catch (error) {

                    console.error(error);

                    alert(
                        error.message ||
                        'Gagal menyimpan titik navigasi.'
                    );

                } finally {

                    saveIndoorPointsButton.disabled =
                        false;

                    saveIndoorPointsButton.innerText =
                        originalText;
                }
            }
        );

        let activeRoom = null;
        let dragOffsetX = 0;
        let dragOffsetY = 0;

        let resizingRoom = null;
        let resizeStartX = 0;
        let resizeStartY = 0;
        let resizeStartWidth = 0;
        let resizeStartHeight = 0;

        function clamp(value, min, max) {
            return Math.max(min, Math.min(value, max));
        }

        function updateRoomStyle(room) {
            const x = parseFloat(room.dataset.x) || 0;
            const y = parseFloat(room.dataset.y) || 0;
            const width = parseFloat(room.dataset.width) || 120;
            const height = parseFloat(room.dataset.height) || 80;

            room.style.left = ((x / CANVAS_WIDTH) * 100) + '%';
            room.style.top = ((y / CANVAS_HEIGHT) * 100) + '%';
            room.style.width = ((width / CANVAS_WIDTH) * 100) + '%';
            room.style.height = ((height / CANVAS_HEIGHT) * 100) + '%';

            // Menyesuaikan ukuran font nama & nomor ruangan dengan ukuran kotaknya
            const numEl = room.querySelector('.room-number');
            const nameEl = room.querySelector('.room-name');
            const metric = Math.min(width, height * 1.4);

            if (numEl) {
                const numSize = clamp(Math.round(9 + (metric / 100) * 4.5), 10, 24);
                numEl.style.fontSize = numSize + 'px';
                numEl.style.lineHeight = '1.2';
            }

            if (nameEl) {
                const nameSize = clamp(Math.round(8 + (metric / 100) * 3), 9, 16);
                nameEl.style.fontSize = nameSize + 'px';
                nameEl.style.lineHeight = '1.25';
                if (height >= 75) {
                    nameEl.style.whiteSpace = 'normal';
                    nameEl.style.display = '-webkit-box';
                    nameEl.style.webkitLineClamp = '2';
                    nameEl.style.webkitBoxOrient = 'vertical';
                    nameEl.style.overflow = 'hidden';
                } else {
                    nameEl.style.whiteSpace = 'nowrap';
                    nameEl.style.overflow = 'hidden';
                    nameEl.style.textOverflow = 'ellipsis';
                    nameEl.style.display = 'block';
                }
            }
        }

        // Terapkan penyesuaian font ke seluruh kotak ruangan saat pertama kali dimuat
        rooms.forEach(updateRoomStyle);

        rooms.forEach(room => {
            room.addEventListener('pointerdown', function (event) {
                if (event.target.classList.contains('resize-handle')) return;

                activeRoom = room;
                rooms.forEach(item => item.classList.remove('selected'));
                room.classList.add('selected');

                const canvasRect = canvas.getBoundingClientRect();
                const scaleX = CANVAS_WIDTH / canvasRect.width;
                const scaleY = CANVAS_HEIGHT / canvasRect.height;

                const pointerX = (event.clientX - canvasRect.left) * scaleX;
                const pointerY = (event.clientY - canvasRect.top) * scaleY;

                dragOffsetX = pointerX - parseFloat(room.dataset.x);
                dragOffsetY = pointerY - parseFloat(room.dataset.y);

                room.setPointerCapture(event.pointerId);
            });

            room.addEventListener('pointermove', function (event) {
                if (activeRoom !== room || resizingRoom) return;

                const canvasRect = canvas.getBoundingClientRect();
                const scaleX = CANVAS_WIDTH / canvasRect.width;
                const scaleY = CANVAS_HEIGHT / canvasRect.height;

                const pointerX = (event.clientX - canvasRect.left) * scaleX;
                const pointerY = (event.clientY - canvasRect.top) * scaleY;

                const width = parseFloat(room.dataset.width);
                const height = parseFloat(room.dataset.height);

                let newX = clamp(pointerX - dragOffsetX, 0, CANVAS_WIDTH - width);
                let newY = clamp(pointerY - dragOffsetY, 0, CANVAS_HEIGHT - height);

                room.dataset.x = newX.toFixed(2);
                room.dataset.y = newY.toFixed(2);

                updateRoomStyle(room);
            });

            room.addEventListener('pointerup', function (event) {
                if (activeRoom === room) {
                    activeRoom = null;
                    try { room.releasePointerCapture(event.pointerId); } catch (e) { }
                }
            });

            room.addEventListener('pointercancel', function () {
                activeRoom = null;
            });

            // RESIZE HANDLE
            const handle = room.querySelector('.resize-handle');
            if (handle) {
                handle.addEventListener('pointerdown', function (event) {
                    event.stopPropagation();
                    resizingRoom = room;
                    rooms.forEach(item => item.classList.remove('selected'));
                    room.classList.add('selected');

                    resizeStartX = event.clientX;
                    resizeStartY = event.clientY;
                    resizeStartWidth = parseFloat(room.dataset.width);
                    resizeStartHeight = parseFloat(room.dataset.height);

                    handle.setPointerCapture(event.pointerId);
                });

                handle.addEventListener('pointermove', function (event) {
                    if (resizingRoom !== room) return;

                    const canvasRect = canvas.getBoundingClientRect();
                    const scaleX = CANVAS_WIDTH / canvasRect.width;
                    const scaleY = CANVAS_HEIGHT / canvasRect.height;

                    const deltaX = (event.clientX - resizeStartX) * scaleX;
                    const deltaY = (event.clientY - resizeStartY) * scaleY;

                    const x = parseFloat(room.dataset.x);
                    const y = parseFloat(room.dataset.y);

                    let newWidth = clamp(resizeStartWidth + deltaX, 50, CANVAS_WIDTH - x);
                    let newHeight = clamp(resizeStartHeight + deltaY, 50, CANVAS_HEIGHT - y);

                    room.dataset.width = newWidth.toFixed(2);
                    room.dataset.height = newHeight.toFixed(2);

                    updateRoomStyle(room);
                });

                handle.addEventListener('pointerup', function (event) {
                    if (resizingRoom === room) {
                        resizingRoom = null;
                        try { handle.releasePointerCapture(event.pointerId); } catch (e) { }
                    }
                });

                handle.addEventListener('pointercancel', function () {
                    resizingRoom = null;
                });
            }
        });

        // ===== PAN-ZOOM ENGINE FOR FLOOR MAP =====
        (function initFloorMapPanZoom() {
            const outer = document.getElementById('floor-map-outer');
            const inner = document.getElementById('floor-map-inner');
            const zoomLabel = document.getElementById('floor-map-zoom-label');
            const zoomInBtn = document.getElementById('floor-zoom-in');
            const zoomOutBtn = document.getElementById('floor-zoom-out');
            const resetBtn = document.getElementById('floor-zoom-reset');

            if (!outer || !inner) return;

            let scale = 1, panX = 0, panY = 0;
            let isPanning = false;
            let panStartX = 0, panStartY = 0;
            let lastPanX = 0, lastPanY = 0;
            let lastPinchDist = null;
            let activeTouches = [];
            const MIN_SCALE = 0.3, MAX_SCALE = 3.5;

            function applyTransform() {
                inner.style.transform = `translate(${panX}px, ${panY}px) scale(${scale})`;
                if (zoomLabel) zoomLabel.textContent = Math.round(scale * 100) + '%';
            }

            function clampPan() {
                const outerW = outer.clientWidth;
                const outerH = outer.clientHeight;
                const innerW = 1000 * scale;
                const innerH = 600 * scale;
                if (innerW <= outerW) { panX = (outerW - innerW) / 2; }
                else { panX = clamp(panX, outerW - innerW, 0); }
                if (innerH <= outerH) { panY = (outerH - innerH) / 2; }
                else { panY = clamp(panY, outerH - innerH, 0); }
            }

            function resetView() {
                const outerW = outer.clientWidth;
                const fitScale = Math.min(outerW / 1000, 1);
                scale = fitScale;
                panX = 0; panY = 0;
                clampPan();
                applyTransform();
            }

            // Set initial height for outer to match scaled map
            function setOuterHeight() {
                const outerW = outer.clientWidth;
                const fitScale = Math.min(outerW / 1000, 1);
                outer.style.height = Math.round(600 * fitScale) + 'px';
            }

            setOuterHeight();
            resetView();
            window.addEventListener('resize', () => { setOuterHeight(); resetView(); });

            // Mouse wheel zoom
            outer.addEventListener('wheel', function (e) {
                if (e.target.closest('.room-item')) return;
                e.preventDefault();
                const rect = outer.getBoundingClientRect();
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;
                const delta = e.deltaY < 0 ? 1.1 : 0.9;
                const newScale = clamp(scale * delta, MIN_SCALE, MAX_SCALE);
                const ratio = newScale / scale;
                panX = mouseX - ratio * (mouseX - panX);
                panY = mouseY - ratio * (mouseY - panY);
                scale = newScale;
                clampPan();
                applyTransform();
            }, { passive: false });

            // Mouse pan (only when no room or point is active)
            outer.addEventListener('pointerdown', function (e) {
                if (e.target.closest('.room-item') || e.target.closest('.resize-handle') || e.target.closest('.indoor-navigation-point') || e.target.closest('.boundary-vertex-handle')) return;
                if (e.pointerType === 'touch') return; // handled by touch events
                isPanning = true;
                panStartX = e.clientX - panX;
                panStartY = e.clientY - panY;
                outer.setPointerCapture(e.pointerId);
            });

            outer.addEventListener('pointermove', function (e) {
                if (!isPanning || e.pointerType === 'touch') return;
                panX = e.clientX - panStartX;
                panY = e.clientY - panStartY;
                clampPan();
                applyTransform();
            });

            outer.addEventListener('pointerup', function (e) {
                if (e.pointerType === 'touch') return;
                isPanning = false;
                try { outer.releasePointerCapture(e.pointerId); } catch (_) { }
            });

            // Touch pan & pinch-zoom
            outer.addEventListener('touchstart', function (e) {
                activeTouches = Array.from(e.touches);
                if (activeTouches.length === 1) {
                    // Check if touch is on a room item or point — if so, do NOT pan
                    if (e.target.closest('.room-item') || e.target.closest('.resize-handle') || e.target.closest('.indoor-navigation-point') || e.target.closest('.boundary-vertex-handle')) return;
                    panStartX = activeTouches[0].clientX - panX;
                    panStartY = activeTouches[0].clientY - panY;
                    lastPinchDist = null;
                } else if (activeTouches.length >= 2) {
                    const dx = activeTouches[0].clientX - activeTouches[1].clientX;
                    const dy = activeTouches[0].clientY - activeTouches[1].clientY;
                    lastPinchDist = Math.sqrt(dx * dx + dy * dy);
                }
            }, { passive: true });

            outer.addEventListener('touchmove', function (e) {
                activeTouches = Array.from(e.touches);
                if (activeTouches.length === 1) {
                    if (e.target.closest('.room-item') || e.target.closest('.resize-handle')) return;
                    e.preventDefault();
                    panX = activeTouches[0].clientX - panStartX;
                    panY = activeTouches[0].clientY - panStartY;
                    clampPan();
                    applyTransform();
                } else if (activeTouches.length >= 2) {
                    e.preventDefault();
                    const dx = activeTouches[0].clientX - activeTouches[1].clientX;
                    const dy = activeTouches[0].clientY - activeTouches[1].clientY;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (lastPinchDist !== null) {
                        const pinchScale = dist / lastPinchDist;
                        const midX = (activeTouches[0].clientX + activeTouches[1].clientX) / 2 - outer.getBoundingClientRect().left;
                        const midY = (activeTouches[0].clientY + activeTouches[1].clientY) / 2 - outer.getBoundingClientRect().top;
                        const newScale = clamp(scale * pinchScale, MIN_SCALE, MAX_SCALE);
                        const ratio = newScale / scale;
                        panX = midX - ratio * (midX - panX);
                        panY = midY - ratio * (midY - panY);
                        scale = newScale;
                        clampPan();
                        applyTransform();
                    }
                    lastPinchDist = dist;
                }
            }, { passive: false });

            outer.addEventListener('touchend', function (e) {
                activeTouches = Array.from(e.touches);
                if (activeTouches.length < 2) lastPinchDist = null;
            });

            // Zoom buttons
            zoomInBtn && zoomInBtn.addEventListener('click', function () {
                const cx = outer.clientWidth / 2;
                const cy = outer.clientHeight / 2;
                const newScale = clamp(scale * 1.25, MIN_SCALE, MAX_SCALE);
                const ratio = newScale / scale;
                panX = cx - ratio * (cx - panX);
                panY = cy - ratio * (cy - panY);
                scale = newScale;
                clampPan();
                applyTransform();
            });

            zoomOutBtn && zoomOutBtn.addEventListener('click', function () {
                const cx = outer.clientWidth / 2;
                const cy = outer.clientHeight / 2;
                const newScale = clamp(scale * 0.8, MIN_SCALE, MAX_SCALE);
                const ratio = newScale / scale;
                panX = cx - ratio * (cx - panX);
                panY = cy - ratio * (cy - panY);
                scale = newScale;
                clampPan();
                applyTransform();
            });

            resetBtn && resetBtn.addEventListener('click', resetView);
        })();

        // SIMPAN POSISI DENAH AJAX
        saveButton.addEventListener('click', async function () {
            const data = [];
            rooms.forEach(room => {
                data.push({
                    id: parseInt(room.dataset.id),
                    position_x: parseFloat(room.dataset.x),
                    position_y: parseFloat(room.dataset.y),
                    width: parseFloat(room.dataset.width),
                    height: parseFloat(room.dataset.height),
                });
            });

            saveButton.disabled = true;
            saveButton.innerText = 'Menyimpan...';
            saveMessage.classList.add('hidden');

            try {
                const response = await fetch("{{ route('floors.rooms.positions', $floor) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ rooms: data })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal menyimpan posisi.');
                }

                saveMessage.className = 'mb-4 rounded-xl px-4 py-3 text-xs sm:text-sm bg-green-50 border border-green-200 text-green-800';
                saveMessage.innerText = result.message || 'Posisi denah berhasil disimpan.';
                saveMessage.classList.remove('hidden');
            } catch (error) {
                console.error(error);
                saveMessage.className = 'mb-4 rounded-xl px-4 py-3 text-xs sm:text-sm bg-red-50 border border-red-200 text-red-800';
                saveMessage.innerText = error.message || 'Terjadi kesalahan saat menyimpan posisi.';
                saveMessage.classList.remove('hidden');
            } finally {
                saveButton.disabled = false;
                saveButton.innerText = 'Simpan Posisi Denah';
            }
        });

        // =========================================================
        // KUSTOMISASI BATAS BENTUK DENAH LANTAI (FLOOR BOUNDARY)
        // =========================================================
        (function initFloorBoundaryEditor() {
            const toggleBtn = document.getElementById('toggle-boundary-tool');
            const panel = document.getElementById('boundary-tool-panel');
            const saveBtn = document.getElementById('save-floor-boundary');
            const resetBtn = document.getElementById('reset-floor-boundary');
            const addVertexBtn = document.getElementById('add-boundary-vertex');
            const removeVertexBtn = document.getElementById('remove-boundary-vertex');
            const presetBtns = document.querySelectorAll('.boundary-preset-btn');
            const polyEl = document.getElementById('admin-boundary-polygon');
            const innerPolyEl = document.getElementById('admin-boundary-inner');
            const handlesContainer = document.getElementById('admin-boundary-handles-container');

            if (!toggleBtn || !panel || !polyEl) return;

            let isBoundaryActive = false;
            let currentPoints = [];

            const previousFloorData = @json($previousFloorData);
            const otherFloorsData = @json($otherFloorsData);

            function parseBoundaryPoints(boundaryRaw) {
                if (!boundaryRaw) return null;
                let pts = null;
                if (Array.isArray(boundaryRaw)) {
                    pts = boundaryRaw;
                } else if (typeof boundaryRaw === 'object' && Array.isArray(boundaryRaw.points)) {
                    pts = boundaryRaw.points;
                } else if (typeof boundaryRaw === 'string') {
                    try {
                        const parsed = JSON.parse(boundaryRaw);
                        return parseBoundaryPoints(parsed);
                    } catch (_) {
                        return null;
                    }
                }
                if (pts && pts.length >= 3) {
                    return pts.map(p => ({
                        x: Math.round(Number(p.x) || 0),
                        y: Math.round(Number(p.y) || 0)
                    }));
                }
                return null;
            }

            const rawSavedBoundary = @json($floor->boundary);
            if (rawSavedBoundary) {
                if (Array.isArray(rawSavedBoundary)) {
                    currentPoints = rawSavedBoundary;
                } else if (Array.isArray(rawSavedBoundary.points)) {
                    currentPoints = rawSavedBoundary.points;
                }
            }

            function getAutofitPoints() {
                const roomEls = document.querySelectorAll('.room-item');
                if (roomEls.length > 0) {
                    let minX = 1000, minY = 600, maxX = 0, maxY = 0;
                    roomEls.forEach(el => {
                        const rx = parseFloat(el.dataset.x) || 0;
                        const ry = parseFloat(el.dataset.y) || 0;
                        const rw = parseFloat(el.dataset.width) || 100;
                        const rh = parseFloat(el.dataset.height) || 70;
                        if (rx < minX) minX = rx;
                        if (ry < minY) minY = ry;
                        if (rx + rw > maxX) maxX = rx + rw;
                        if (ry + rh > maxY) maxY = ry + rh;
                    });
                    const pad = 35;
                    return [
                        { x: Math.max(20, Math.round(minX - pad)), y: Math.max(20, Math.round(minY - pad)) },
                        { x: Math.min(980, Math.round(maxX + pad)), y: Math.max(20, Math.round(minY - pad)) },
                        { x: Math.min(980, Math.round(maxX + pad)), y: Math.min(580, Math.round(maxY + pad)) },
                        { x: Math.max(20, Math.round(minX - pad)), y: Math.min(580, Math.round(maxY + pad)) }
                    ];
                }
                return [
                    { x: 30, y: 30 },
                    { x: 970, y: 30 },
                    { x: 970, y: 570 },
                    { x: 30, y: 570 }
                ];
            }

            if (!currentPoints || currentPoints.length < 3) {
                currentPoints = getAutofitPoints();
            }

            function renderBoundary() {
                const pointsStr = currentPoints.map(p => `${Math.round(p.x)},${Math.round(p.y)}`).join(' ');
                polyEl.setAttribute('points', pointsStr);
                if (innerPolyEl) innerPolyEl.setAttribute('points', pointsStr);

                handlesContainer.innerHTML = '';

                // Render ukuran jarak antar titik sudut batas lantai (mengambil dari data skala nyata denah)
                currentPoints.forEach((p, idx) => {
                    const nextIdx = (idx + 1) % currentPoints.length;
                    const nextP = currentPoints[nextIdx];

                    const dx = (nextP.x - p.x) * scaleX_m;
                    const dy = (nextP.y - p.y) * scaleY_m;
                    const distMeters = Math.sqrt(dx * dx + dy * dy);

                    const midX = (p.x + nextP.x) / 2;
                    const midY = (p.y + nextP.y) / 2;

                    const badge = document.createElement('div');
                    badge.className = 'boundary-edge-distance-badge';
                    badge.id = `boundary-badge-${idx}`;
                    badge.style.left = `${(midX / 1000) * 100}%`;
                    badge.style.top = `${(midY / 600) * 100}%`;
                    badge.innerHTML = `<span>${distMeters.toFixed(1)} m</span>`;
                    badge.title = `Jarak sisi ${idx + 1} ke ${nextIdx + 1}: ${distMeters.toFixed(2)} meter`;
                    handlesContainer.appendChild(badge);
                });

                if (!isBoundaryActive) return;

                function updateEdgeDistanceBadges() {
                    currentPoints.forEach((p, idx) => {
                        const nextIdx = (idx + 1) % currentPoints.length;
                        const nextP = currentPoints[nextIdx];
                        const dx = (nextP.x - p.x) * scaleX_m;
                        const dy = (nextP.y - p.y) * scaleY_m;
                        const distMeters = Math.sqrt(dx * dx + dy * dy);

                        const midX = (p.x + nextP.x) / 2;
                        const midY = (p.y + nextP.y) / 2;

                        const badge = handlesContainer.querySelector(`#boundary-badge-${idx}`);
                        if (badge) {
                            badge.style.left = `${(midX / 1000) * 100}%`;
                            badge.style.top = `${(midY / 600) * 100}%`;
                            badge.innerHTML = `<span>${distMeters.toFixed(1)} m</span>`;
                            badge.title = `Jarak sisi ${idx + 1} ke ${nextIdx + 1}: ${distMeters.toFixed(2)} meter`;
                        }
                    });
                }

                currentPoints.forEach((p, idx) => {
                    const handle = document.createElement('div');
                    handle.className = 'boundary-vertex-handle';
                    handle.style.left = `${(p.x / 1000) * 100}%`;
                    handle.style.top = `${(p.y / 600) * 100}%`;
                    handle.title = `Titik Sudut ${idx + 1} (${Math.round(p.x)}, ${Math.round(p.y)}) - Geser untuk mengubah bentuk`;

                    let isDragging = false;

                    handle.addEventListener('pointerdown', function (e) {
                        e.stopPropagation();
                        e.preventDefault();
                        isDragging = true;
                        handle.setPointerCapture(e.pointerId);
                    });

                    handle.addEventListener('pointermove', function (e) {
                        if (!isDragging) return;
                        e.stopPropagation();
                        e.preventDefault();

                        const canvasRect = canvas.getBoundingClientRect();
                        const scaleX = 1000 / canvasRect.width;
                        const scaleY = 600 / canvasRect.height;

                        let newX = clamp((e.clientX - canvasRect.left) * scaleX, 10, 990);
                        let newY = clamp((e.clientY - canvasRect.top) * scaleY, 10, 590);

                        currentPoints[idx] = { x: Math.round(newX), y: Math.round(newY) };
                        handle.style.left = `${(newX / 1000) * 100}%`;
                        handle.style.top = `${(newY / 600) * 100}%`;

                        const updatedPointsStr = currentPoints.map(pt => `${Math.round(pt.x)},${Math.round(pt.y)}`).join(' ');
                        polyEl.setAttribute('points', updatedPointsStr);
                        if (innerPolyEl) innerPolyEl.setAttribute('points', updatedPointsStr);

                        updateEdgeDistanceBadges();
                    });

                    function endDrag(e) {
                        if (isDragging) {
                            isDragging = false;
                            try { handle.releasePointerCapture(e.pointerId); } catch (_) { }
                            renderBoundary();
                        }
                    }

                    handle.addEventListener('pointerup', endDrag);
                    handle.addEventListener('pointercancel', endDrag);

                    handlesContainer.appendChild(handle);
                });
            }

            renderBoundary();

            // Toggle tool
            toggleBtn.addEventListener('click', function () {
                isBoundaryActive = !isBoundaryActive;
                if (isBoundaryActive) {
                    panel.classList.remove('hidden');
                    toggleBtn.classList.remove('bg-amber-50', 'text-amber-800');
                    toggleBtn.classList.add('bg-amber-500', 'text-white');
                } else {
                    panel.classList.add('hidden');
                    toggleBtn.classList.remove('bg-amber-500', 'text-white');
                    toggleBtn.classList.add('bg-amber-50', 'text-amber-800');
                }
                renderBoundary();
            });

            // Presets
            presetBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const preset = btn.dataset.preset;
                    if (preset === 'rect') {
                        currentPoints = [
                            { x: 40, y: 30 },
                            { x: 960, y: 30 },
                            { x: 960, y: 570 },
                            { x: 40, y: 570 }
                        ];
                    } else if (preset === 'l-shape') {
                        currentPoints = [
                            { x: 40, y: 30 },
                            { x: 520, y: 30 },
                            { x: 520, y: 320 },
                            { x: 960, y: 320 },
                            { x: 960, y: 570 },
                            { x: 40, y: 570 }
                        ];
                    } else if (preset === 'u-shape') {
                        currentPoints = [
                            { x: 40, y: 30 },
                            { x: 330, y: 30 },
                            { x: 330, y: 330 },
                            { x: 670, y: 330 },
                            { x: 670, y: 30 },
                            { x: 960, y: 30 },
                            { x: 960, y: 570 },
                            { x: 40, y: 570 }
                        ];
                    } else if (preset === 't-shape') {
                        currentPoints = [
                            { x: 280, y: 30 },
                            { x: 720, y: 30 },
                            { x: 720, y: 260 },
                            { x: 960, y: 260 },
                            { x: 960, y: 570 },
                            { x: 720, y: 570 },
                            { x: 280, y: 570 },
                            { x: 40, y: 570 },
                            { x: 40, y: 260 },
                            { x: 280, y: 260 }
                        ];
                    } else if (preset === 'autofit') {
                        currentPoints = getAutofitPoints();
                    } else if (preset === 'prev-floor') {
                        if (!previousFloorData) {
                            alert('Tidak ditemukan data lantai sebelumnya pada gedung ini.');
                            return;
                        }
                        const prevPoints = parseBoundaryPoints(previousFloorData.boundary);
                        if (!prevPoints || prevPoints.length < 3) {
                            alert(`Lantai sebelumnya (${previousFloorData.name}) belum memiliki batas bentuk khusus yang tersimpan.`);
                            return;
                        }
                        currentPoints = prevPoints.map(p => ({ x: p.x, y: p.y }));
                        const statusEl = document.getElementById('indoor-tool-status');
                        if (statusEl) {
                            statusEl.textContent = `Bentuk batas berhasil disalin dari lantai sebelumnya (${previousFloorData.name}). Klik "Simpan Batas Lantai" untuk menyimpan perubahan.`;
                        }
                    }
                    renderBoundary();
                });
            });

            // Salin batas bentuk dari pilihan lantai lain
            const copyFloorSelect = document.getElementById('select-copy-floor-boundary');
            if (copyFloorSelect) {
                copyFloorSelect.addEventListener('change', function () {
                    const selectedId = this.value;
                    if (!selectedId) return;
                    const targetFloor = otherFloorsData.find(f => String(f.id) === String(selectedId));
                    if (!targetFloor) return;
                    const targetPoints = parseBoundaryPoints(targetFloor.boundary);
                    if (!targetPoints || targetPoints.length < 3) {
                        alert(`Lantai "${targetFloor.name}" belum memiliki batas bentuk tersimpan.`);
                        this.value = '';
                        return;
                    }
                    currentPoints = targetPoints.map(p => ({ x: p.x, y: p.y }));
                    renderBoundary();
                    const statusEl = document.getElementById('indoor-tool-status');
                    if (statusEl) {
                        statusEl.textContent = `Bentuk batas berhasil disalin dari "${targetFloor.name}". Klik "Simpan Batas Lantai" untuk menyimpan perubahan.`;
                    }
                    this.value = '';
                });
            }

            // Add vertex
            addVertexBtn.addEventListener('click', function () {
                if (currentPoints.length < 3) return;
                const p1 = currentPoints[currentPoints.length - 1];
                const p2 = currentPoints[0];
                const newPoint = {
                    x: Math.round((p1.x + p2.x) / 2),
                    y: Math.round((p1.y + p2.y) / 2)
                };
                currentPoints.push(newPoint);
                renderBoundary();
            });

            // Remove vertex
            removeVertexBtn.addEventListener('click', function () {
                if (currentPoints.length <= 3) {
                    alert('Minimal batas harus memiliki 3 titik sudut.');
                    return;
                }
                currentPoints.pop();
                renderBoundary();
            });

            // Reset
            resetBtn.addEventListener('click', function () {
                if (confirm('Kembalikan bentuk batas lantai ke default?')) {
                    currentPoints = getAutofitPoints();
                    renderBoundary();
                }
            });

            // Save boundary via AJAX
            saveBtn.addEventListener('click', async function () {
                saveBtn.disabled = true;
                const originalText = saveBtn.innerHTML;
                saveBtn.innerHTML = '<span>⏳</span> Menyimpan...';

                try {
                    const response = await fetch("{{ route('floors.boundary.update', $floor) }}", {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            boundary: {
                                type: 'custom',
                                points: currentPoints
                            }
                        })
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menyimpan batas bentuk lantai.');
                    }

                    alert('Batas bentuk denah lantai berhasil disimpan!');
                } catch (err) {
                    alert(err.message || 'Terjadi kesalahan saat menyimpan batas.');
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }
            });
        })();
    </script>

    {{-- MODAL: PANORAMA 360° UNTUK TITIK PERSIMPANGAN / PINTU MASUK --}}
    <div id="indoor-point-panorama-modal" role="dialog" aria-modal="true">
        <div class="ipm-box">
            <div class="ipm-header">
                <h3 class="ipm-title flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>Panorama 360° Titik Navigasi</span>
                </h3>
                <button type="button" class="ipm-close" onclick="closeIndoorPointPanoramaModal()">×</button>
            </div>
            <div class="ipm-body">
                <div id="ipm-status" class="ipm-status no-panorama">Belum ada panorama untuk titik ini.</div>
                <div id="ipm-preview" class="ipm-preview">
                    <img id="ipm-preview-img" src="" alt="Preview Panorama">
                </div>
                <form id="ipm-upload-form" class="ipm-upload" onsubmit="submitIndoorPointPanorama(event)">
                    <label for="ipm-file-input">Upload / Ganti Foto Panorama 360°:</label>
                    <input type="file" id="ipm-file-input" accept="image/*" required>
                    <small class="block mt-1 text-xs text-slate-400">Format: JPG/PNG/WEBP. Disarankan foto
                        ekuirektangular 360°.</small>
                    <div class="ipm-actions">
                        <button type="submit" id="ipm-submit-btn"
                            class="px-4 py-2 rounded-xl text-xs font-bold bg-[#52796F] text-white hover:bg-[#3E4E43] transition flex items-center gap-1.5 shadow-sm">
                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            <span>Simpan Panorama</span>
                        </button>
                        <button type="button" id="ipm-delete-btn"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 transition hidden flex items-center gap-1.5"
                            onclick="deleteIndoorPointPanorama()">
                            <svg class="w-3.5 h-3.5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Panorama</span>
                        </button>
                        <button type="button"
                            class="px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition"
                            onclick="closeIndoorPointPanoramaModal()">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let _ipmCurrentPointId = null;
        let _ipmCurrentTempId = null;

        function openIndoorPointPanoramaModal(pointId, tempId) {
            _ipmCurrentPointId = pointId;
            _ipmCurrentTempId = tempId;
            const modal = document.getElementById('indoor-point-panorama-modal');
            const status = document.getElementById('ipm-status');
            const preview = document.getElementById('ipm-preview');
            const previewImg = document.getElementById('ipm-preview-img');
            const deleteBtn = document.getElementById('ipm-delete-btn');
            const fileInput = document.getElementById('ipm-file-input');
            fileInput.value = '';
            let panoramaPath = null;
            const canvas = document.getElementById('floor-map');
            if (pointId) {
                const ptEl = canvas ? canvas.querySelector(`.indoor-navigation-point[data-id="${pointId}"]`) : null;
                panoramaPath = ptEl ? ptEl.dataset.panorama : null;
            } else if (tempId) {
                const ptEl = canvas ? canvas.querySelector(`.indoor-navigation-point[data-temp-id="${tempId}"]`) : null;
                panoramaPath = ptEl ? ptEl.dataset.panorama : null;
            }
            if (panoramaPath) {
                const url = panoramaPath.startsWith('http') ? panoramaPath : '/storage/' + panoramaPath;
                previewImg.src = url;
                preview.classList.add('active');
                status.className = 'ipm-status has-panorama';
                status.textContent = '✅ Panorama tersedia. Upload baru untuk mengganti.';
                deleteBtn.classList.remove('hidden');
            } else {
                previewImg.src = '';
                preview.classList.remove('active');
                status.className = 'ipm-status no-panorama';
                status.textContent = '⚠️ Belum ada panorama. Upload foto 360° untuk titik ini.';
                deleteBtn.classList.add('hidden');
            }
            if (!pointId) {
                status.textContent = '⚠️ Simpan titik navigasi terlebih dahulu sebelum mengupload panorama.';
                document.getElementById('ipm-submit-btn').disabled = true;
            } else {
                document.getElementById('ipm-submit-btn').disabled = false;
            }
            modal.classList.add('active');
        }

        function closeIndoorPointPanoramaModal() {
            document.getElementById('indoor-point-panorama-modal').classList.remove('active');
            _ipmCurrentPointId = null;
            _ipmCurrentTempId = null;
        }

        async function submitIndoorPointPanorama(event) {
            event.preventDefault();
            if (!_ipmCurrentPointId) { alert('Simpan titik navigasi terlebih dahulu.'); return; }
            const fileInput = document.getElementById('ipm-file-input');
            if (!fileInput.files || !fileInput.files[0]) { alert('Pilih file panorama terlebih dahulu.'); return; }
            const submitBtn = document.getElementById('ipm-submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = '⏳ Mengupload...';
            const formData = new FormData();
            formData.append('panorama', fileInput.files[0]);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            formData.append('_method', 'PUT');
            try {
                const url = `{{ route('floors.navigation-points.panorama.update', ['floor' => $floor->id, 'floorNavigationPoint' => '__ID__']) }}`.replace('__ID__', _ipmCurrentPointId);
                const res = await fetch(url, { method: 'POST', body: formData });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal mengupload panorama.');
                const canvas = document.getElementById('floor-map');
                const ptEl = canvas ? canvas.querySelector(`.indoor-navigation-point[data-id="${_ipmCurrentPointId}"]`) : null;
                if (ptEl) {
                    ptEl.dataset.panorama = data.panorama || '';
                    let pInd = ptEl.querySelector('.indoor-point-pano-indicator');
                    if (!pInd && (ptEl.dataset.type === 'junction' || !ptEl.dataset.type)) {
                        pInd = document.createElement('span');
                        pInd.className = 'indoor-point-pano-indicator';
                        pInd.title = 'Ada Panorama 360°';
                        pInd.innerHTML = '<span class="text-[9px] font-bold text-purple-600 bg-white rounded-full px-1 shadow-2xs">360°</span>';
                        ptEl.appendChild(pInd);
                    }
                }
                const ptObj = indoorPointData.find(p => p.id && Number(p.id) === Number(_ipmCurrentPointId));
                if (ptObj) ptObj.panorama = data.panorama || null;
                alert('Panorama berhasil disimpan!');
                closeIndoorPointPanoramaModal();
            } catch (err) {
                alert(err.message || 'Terjadi kesalahan saat mengupload panorama.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg><span>Simpan Panorama</span>';
            }
        }

        async function deleteIndoorPointPanorama() {
            if (!_ipmCurrentPointId) return;
            if (!confirm('Hapus panorama untuk titik ini?')) return;
            const deleteBtn = document.getElementById('ipm-delete-btn');
            deleteBtn.disabled = true;
            try {
                const url = `{{ route('floors.navigation-points.panorama.destroy', ['floor' => $floor->id, 'floorNavigationPoint' => '__ID__']) }}`.replace('__ID__', _ipmCurrentPointId);
                const res = await fetch(url, { method: 'DELETE', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menghapus panorama.');
                const canvas = document.getElementById('floor-map');
                const ptEl = canvas ? canvas.querySelector(`.indoor-navigation-point[data-id="${_ipmCurrentPointId}"]`) : null;
                if (ptEl) {
                    ptEl.dataset.panorama = '';
                    const pInd = ptEl.querySelector('.indoor-point-pano-indicator');
                    if (pInd) {
                        pInd.remove();
                    }
                }
                const ptObj = indoorPointData.find(p => p.id && Number(p.id) === Number(_ipmCurrentPointId));
                if (ptObj) ptObj.panorama = null;
                alert('Panorama berhasil dihapus.');
                closeIndoorPointPanoramaModal();
            } catch (err) {
                alert(err.message || 'Terjadi kesalahan saat menghapus panorama.');
            } finally {
                deleteBtn.disabled = false;
            }
        }

        document.getElementById('indoor-point-panorama-modal').addEventListener('click', function (e) {
            if (e.target === this) closeIndoorPointPanoramaModal();
        });
    </script>

</body>

</html>