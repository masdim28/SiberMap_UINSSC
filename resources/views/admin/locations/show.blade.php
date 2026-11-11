<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $location->name }} - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        /* AREA DENAH & CANVAS */
        #campus-map-outer {
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            background: #f8fafc;
            position: relative;
            touch-action: none;
            cursor: grab;
            border: 2px solid #cbd5e1;
        }

        #campus-map-outer:active {
            cursor: grabbing;
        }

        #campus-map-inner {
            transform-origin: 0 0;
            will-change: transform;
            width: 1000px;
            height: 600px;
        }

        #campus-map-wrapper {
            width: 1000px;
            height: 600px;
            overflow: visible;
            background: transparent;
            border-radius: 0;
            padding: 0;
        }

        #campus-map {
            position: relative;
            width: 1000px;
            height: 600px;
            min-width: 1000px;
            min-height: 600px;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            background-image:
                linear-gradient(#e5e7eb 1px, transparent 1px),
                linear-gradient(90deg, #e5e7eb 1px, transparent 1px);
            background-size: 40px 40px;
            user-select: none;
        }

        /* FLOATING ZOOM CONTROLS */
        #campus-map-zoom-controls {
            position: absolute;
            bottom: 12px;
            right: 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            z-index: 200;
        }

        .campus-zoom-btn {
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

        .campus-zoom-btn:hover {
            background: #F3F4F6;
        }

        .campus-zoom-btn:active {
            background: #E5E7EB;
        }

        #campus-map-zoom-label {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 700;
            color: #52796F;
            text-align: center;
            padding: 3px 0;
        }

        /* Mobile touch hint */
        #campus-map-touch-hint {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(255, 255, 255, 0.90);
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 10px;
            color: #6B7280;
            z-index: 200;
            pointer-events: none;
            display: none;
        }

        @media (max-width: 768px) {
            #campus-map-touch-hint {
                display: block;
            }
        }

        /* GEDUNG ON MAP */
        .building-item {
            position: absolute;
            background: transparent;
            color: white;
            border: none;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            cursor: move;
            z-index: 20;
            padding: 4px;
            transform-origin: center center;
            user-select: none;
            container-type: inline-size;
            overflow: visible;
        }

        .building-shape-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
            overflow: visible;
            filter: drop-shadow(0 4px 7px rgba(0, 0, 0, 0.2));
        }

        .building-shape-poly {
            fill: #4f46e5;
            stroke: #3730a3;
            stroke-width: 3;
            stroke-linejoin: round;
            transition: fill 0.15s, stroke 0.15s, stroke-width 0.15s;
        }

        .building-item.selected .building-shape-poly {
            stroke: #f59e0b;
            stroke-width: 4.5;
            fill: #4338ca;
            filter: drop-shadow(0 0 6px rgba(245, 158, 11, 0.5));
        }

        .building-item.is-shaping {
            z-index: 45;
        }

        .building-item.is-shaping .building-shape-poly {
            stroke: #10b981;
            stroke-width: 3.5;
            stroke-dasharray: 6 3;
            fill: #3b82f6;
        }

        .building-item .building-name {
            position: relative;
            z-index: 5;
            pointer-events: none;
            display: block;
            width: calc(100% - 8px);
            text-align: center;
            font-size: clamp(8px, 1.4cqw, 13px);
            line-height: 1.25;
            word-break: break-word;
            overflow-wrap: anywhere;
            hyphens: auto;
            /* Pill label agar selalu terbaca */
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            border-radius: 5px;
            padding: 2px 5px;
            text-shadow: 0 1px 2px rgba(0,0,0,0.7), 0 0 6px rgba(0,0,0,0.4);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.25);
        }

        /* Tooltip nama gedung saat hover (untuk gedung yang sangat kecil) */
        .building-item:hover .building-name-tooltip {
            opacity: 1;
            transform: translateX(-50%) translateY(-4px);
        }

        .building-name-tooltip {
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%) translateY(0);
            background: rgba(15, 23, 42, 0.93);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 9px;
            border-radius: 7px;
            white-space: nowrap;
            pointer-events: none;
            z-index: 200;
            opacity: 0;
            transition: opacity 0.15s, transform 0.15s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.35);
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .building-name-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: rgba(15, 23, 42, 0.93);
        }

        /* VERTEX HANDLES UNTUK BENTUK MANUAL GEDUNG */
        .building-vertex-handle {
            position: absolute;
            width: 14px;
            height: 14px;
            background: #10b981;
            border: 2px solid white;
            border-radius: 50%;
            cursor: crosshair;
            z-index: 60;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
            transform: translate(-50%, -50%);
            touch-action: none;
            transition: background-color 0.12s, transform 0.12s;
        }

        .building-vertex-handle:hover,
        .building-vertex-handle.active {
            background: #047857;
            transform: translate(-50%, -50%) scale(1.35);
            border-color: #fef08a;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.45), 0 2px 6px rgba(0, 0, 0, 0.4);
        }

        .building-item.editing-shape {
            z-index: 45;
        }

        .building-item.editing-shape .building-shape-poly {
            stroke: #10b981;
            stroke-width: 3.5;
            stroke-dasharray: 6 3;
            fill: #3b82f6;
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
            transform-origin: center center;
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

        /* ROTATION CONTROLS */
        .rotate-handle {
            position: absolute;
            top: -24px;
            left: 50%;
            transform: translateX(-50%);
            width: 18px;
            height: 18px;
            background: #3b82f6;
            border: 2px solid #ffffff;
            border-radius: 50%;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            cursor: grab;
            z-index: 35;
            display: flex;
            align-items: center;
            justify-content: center;
            touch-action: none;
            user-select: none;
            opacity: 0.7;
            transition: opacity 0.15s, transform 0.15s;
        }

        .rotate-handle::after {
            content: '';
            position: absolute;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 8px;
            background: inherit;
            pointer-events: none;
        }

        .rotate-handle::before {
            content: '↻';
            font-size: 11px;
            line-height: 1;
            color: #ffffff;
            font-weight: 800;
            pointer-events: none;
        }

        .rotate-handle:hover,
        .building-item:hover .rotate-handle,
        .building-item.selected .rotate-handle,
        .campus-area-item:hover .rotate-handle,
        .campus-area-item.selected .rotate-handle {
            opacity: 1;
        }

        .rotate-handle:active {
            cursor: grabbing;
            transform: translateX(-50%) scale(1.15);
        }

        .campus-area-item .rotate-handle {
            background: #f59e0b;
        }

        .campus-area-item .rotate-handle::after {
            background: #f59e0b;
        }

        .rotation-badge {
            position: absolute;
            bottom: -22px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.85);
            color: #f8fafc;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 5px;
            pointer-events: none;
            white-space: nowrap;
            letter-spacing: 0.02em;
            opacity: 0;
            transition: opacity 0.15s;
            z-index: 36;
        }

        .building-item:hover .rotation-badge,
        .building-item.selected .rotation-badge,
        .building-item.is-rotating .rotation-badge,
        .campus-area-item:hover .rotation-badge,
        .campus-area-item.selected .rotation-badge,
        .campus-area-item.is-rotating .rotation-badge {
            opacity: 1;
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
            width: 1000px;
            height: 600px;
            z-index: 40;
            pointer-events: none;
        }

        .navigation-paths {
            position: absolute;
            inset: 0;
            width: 1000px;
            height: 600px;
            overflow: visible;
            pointer-events: none;
            z-index: 1;
        }

        .navigation-path-group {
            pointer-events: stroke;
            cursor: pointer;
        }

        .navigation-path-hit {
            stroke: transparent;
            stroke-width: 22;
            stroke-linecap: round;
            fill: none;
            pointer-events: stroke;
            cursor: pointer;
        }

        .navigation-path {
            stroke: #2563eb;
            stroke-width: 4;
            stroke-linecap: round;
            opacity: 0.85;
            pointer-events: stroke;
            cursor: pointer;
            transition: stroke 0.15s ease, stroke-width 0.15s ease;
        }

        .navigation-path:hover,
        .navigation-path-group:hover .navigation-path {
            stroke-width: 7;
            opacity: 1;
        }

        .navigation-path.selected,
        .navigation-path-group.selected .navigation-path {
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
            box-shadow: 0 3px 8px rgba(0, 0, 0, .35);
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

        .navigation-point.type-campus_entrance {
            background: #16a34a;
        }

        .navigation-point.type-campus_exit {
            background: #dc2626;
        }

        .navigation-point.type-junction {
            background: #f59e0b;
        }

        .navigation-point.type-building_entrance {
            background: #2563eb;
        }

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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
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

        /* TOOLBAR NAVIGASI & RESPONSIVE CONTROLS */
        .navigation-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .nav-tool-btn,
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
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
            white-space: nowrap;
        }

        .nav-tool-btn:hover,
        .navigation-toolbar button:hover {
            background: #f8fafc;
            border-color: #9ca3af;
        }

        .nav-tool-btn.active,
        .navigation-toolbar button.active {
            background: #52796F !important;
            color: white !important;
            border-color: #52796F !important;
            box-shadow: 0 2px 6px rgba(82, 121, 111, 0.3) !important;
        }

        #building-entrance-select {
            padding: 6px 10px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: white;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            max-width: 170px;
        }

        #building-entrance-select:focus {
            outline: none;
            border-color: #52796F;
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

        .navigation-legend-dot.green {
            background: #16a34a;
        }

        .navigation-legend-dot.red {
            background: #dc2626;
        }

        .navigation-legend-dot.yellow {
            background: #f59e0b;
        }

        .navigation-legend-dot.blue {
            background: #2563eb;
        }

        #save-message {
            display: none;
        }

        #save-message.show {
            display: block;
        }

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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                <span>Kembali</span>
                            </a>

                            <a href="{{ route('locations.edit', $location) }}"
                                class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-4 py-1.5 sm:py-2 bg-white text-[#2D3B32] text-xs font-semibold rounded-xl hover:bg-[#E9F5EC] transition shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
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
                    <div
                        class="mb-6 bg-[#E9F5EC] border border-[#84A98C]/40 text-[#2D3B32] px-4 py-3 rounded-xl shadow-xs flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#52796F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                                <p class="text-xs text-gray-500 mt-0.5">Informasi dasar & koordinat GIS lokasi kampus
                                </p>
                            </div>

                            @if($location->status)
                                <span
                                    class="px-3 py-1 text-xs font-semibold rounded-full bg-[#E9F5EC] text-[#52796F] border border-[#84A98C]/30">
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="px-3 py-1 text-xs font-semibold rounded-full bg-red-50 text-red-600 border border-red-200">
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
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Radius Wilayah
                                </p>
                                <p class="text-gray-800 font-semibold mt-1 text-sm">
                                    {{ number_format($location->radius) }} meter
                                </p>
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
                                <div
                                    class="w-10 h-10 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center">
                                    <svg class="w-5 h-5 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-3">
                                <div>
                                    <p class="text-xs text-gray-500">Lantai</p>
                                    <p class="text-xl font-bold text-gray-800">
                                        {{ $location->buildings->sum(fn($b) => $b->floors->count()) }}
                                    </p>
                                </div>
                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-3">
                                <div>
                                    <p class="text-xs text-gray-500">Ruangan</p>
                                    <p class="text-xl font-bold text-gray-800">
                                        {{ $location->buildings->sum(fn($b) => $b->floors->sum(fn($f) => $f->rooms->count())) }}
                                    </p>
                                </div>
                                <div
                                    class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DENAH KAMPUS & NAVIGASI SYSTEM --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden mb-8">

                    {{-- HEADER & TOOLBAR DENAH (RESPONSIF LAPTOP, TABLET, HP) --}}
                    <div class="p-3 sm:p-5 md:p-6 border-b border-gray-100 space-y-3 sm:space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-[#2D3B32]">Denah & Navigasi Kampus
                                    Interaktif</h2>
                                <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">
                                    Kelola tata letak gedung, area kampus, dan plotting rute navigasi pedestrian.
                                </p>
                            </div>

                            {{-- Segmented Mode Switcher (Sangat responsif di HP, Tab, Laptop) --}}
                            <div
                                class="inline-flex p-1 bg-gray-100/90 rounded-xl border border-gray-200/80 self-start sm:self-auto shrink-0 shadow-2xs">
                                <button type="button" id="tab-btn-layout" onclick="switchMapToolbarTab('layout')"
                                    class="tab-mode-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition active bg-white text-[#2D3B32] shadow-xs flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span>Tata Letak</span>
                                </button>
                                <button type="button" id="tab-btn-nav" onclick="switchMapToolbarTab('nav')"
                                    class="tab-mode-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition text-gray-600 hover:text-gray-900 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <circle cx="12" cy="12" r="10" stroke-width="1.8"/>
                                        <polygon points="12,4 14.5,12 12,10 9.5,12" fill="currentColor"/>
                                    </svg>
                                    <span>Navigasi & Rute</span>
                                </button>
                            </div>
                        </div>

                        {{-- TAB 1: TATA LETAK (GEDUNG & AREA KAMPUS) --}}
                        <div id="toolbar-panel-layout" class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                {{-- Tambah Gedung --}}
                                <a href="{{ route('buildings.create', ['location_id' => $location->id]) }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-[#52796F] text-white font-semibold rounded-xl hover:bg-[#3E4E43] transition text-xs shadow-xs">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Tambah Gedung</span>
                                </a>

                                {{-- Compact Inline Area Creator --}}
                                <div
                                    class="inline-flex items-center rounded-xl border border-gray-300 overflow-hidden bg-white shadow-2xs">
                                    <select id="campus-area-type"
                                        class="px-2.5 py-2 text-xs font-semibold bg-white border-none focus:ring-0 text-gray-700 cursor-pointer">
                                        <option value="parking">Parkiran</option>
                                        <option value="garden">Taman</option>
                                        <option value="field">Lapangan</option>
                                        <option value="open_area">Area Terbuka</option>
                                        <option value="other">Area Lainnya</option>
                                    </select>
                                    <button type="button" id="add-campus-area"
                                        class="px-3 py-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold text-xs transition border-l border-amber-600/30">
                                        + Tambah Area
                                    </button>
                                </div>

                                {{-- Simpan Area --}}
                                <button type="button" id="save-campus-areas"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 text-white font-semibold rounded-xl hover:bg-emerald-700 transition text-xs shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    <span>Simpan Area</span>
                                </button>

                                {{-- Bentuk Manual Gedung --}}
                                <button type="button" id="toggle-building-shape-btn"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition text-xs shadow-xs"
                                    title="Ubah bentuk fisik gedung secara manual (L-Shape, U-Shape, Poligon Bebas)">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                    </svg>
                                    <span>Bentuk Gedung</span>
                                </button>

                                {{-- Simpan Layout Gedung --}}
                                <button type="button" id="save-positions"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-[#84A98C] text-white font-semibold rounded-xl hover:bg-[#52796F] transition text-xs shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    <span>Simpan Layout Gedung</span>
                                </button>

                                {{-- Atur Arah Kompas Kampus --}}
                                <button type="button" id="toggle-compass-panel-btn"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-700 hover:bg-slate-800 text-white font-semibold rounded-xl transition text-xs shadow-xs"
                                    title="Atur arah mata angin Utara yang sebenarnya untuk denah kampus ini">
                                    <svg class="w-3.5 h-3.5 text-rose-400" viewBox="0 0 24 24" fill="none">
                                        <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                        <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                        <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                        <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                        <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                                    </svg>
                                    <span>Kompas Utara:</span>
                                    <span id="toolbar-compass-badge" class="font-bold font-mono text-emerald-300">{{ round($location->compass_bearing ?? 0) }}°</span>
                                </button>
                            </div>

                            {{-- TOOL PANEL: BENTUK MANUAL GEDUNG --}}
                            <div id="building-shape-tool-panel" class="hidden p-3 sm:p-4 bg-indigo-50/90 border border-indigo-200/90 rounded-xl space-y-3 transition shadow-xs">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 border-b border-indigo-200/70 pb-2.5">
                                    <div class="flex items-start gap-2 min-w-0">
                                        <svg class="w-5 h-5 text-indigo-700 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                        </svg>
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm font-bold text-indigo-950 leading-snug">
                                                Bentuk Manual Gedung:
                                            </p>
                                            <p class="text-xs sm:text-sm font-extrabold text-indigo-700 leading-snug break-words" id="shaping-building-name">Pilih Gedung</p>
                                            <p class="text-[11px] text-indigo-700 mt-1">
                                                Pilih bentuk dasar (preset) atau geser titik sudut bulat hijau pada denah sesuai kondisi asli gedung.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 self-start sm:self-auto shrink-0">
                                        <button type="button" id="close-shape-editor-btn"
                                            class="px-3 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-300 rounded-lg text-xs font-bold shadow-2xs transition">
                                            ✓ Selesai Bentuk
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-bold text-indigo-900 mr-1">Preset Bentuk:</span>
                                    <button type="button" class="building-preset-btn px-2.5 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-xs font-semibold shadow-2xs transition" data-preset="rect">
                                        Persegi
                                    </button>
                                    <button type="button" class="building-preset-btn px-2.5 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-xs font-semibold shadow-2xs transition" data-preset="l-shape-r">
                                        Bentuk L (Kanan)
                                    </button>
                                    <button type="button" class="building-preset-btn px-2.5 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-xs font-semibold shadow-2xs transition" data-preset="l-shape-l">
                                        Bentuk L (Kiri)
                                    </button>
                                    <button type="button" class="building-preset-btn px-2.5 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-xs font-semibold shadow-2xs transition" data-preset="u-shape">
                                        Bentuk U
                                    </button>
                                    <button type="button" class="building-preset-btn px-2.5 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-xs font-semibold shadow-2xs transition" data-preset="t-shape">
                                        Bentuk T
                                    </button>
                                    <button type="button" class="building-preset-btn px-2.5 py-1.5 bg-white hover:bg-indigo-100 text-indigo-900 border border-indigo-200 rounded-lg text-xs font-semibold shadow-2xs transition" data-preset="h-shape">
                                        Bentuk H
                                    </button>

                                    <span class="mx-1 text-indigo-300 hidden sm:inline">|</span>

                                    <button type="button" id="add-building-vertex-btn"
                                        class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold shadow-2xs transition flex items-center gap-1"
                                        title="Tambah titik sudut baru untuk membuat sudut bangunan baru">
                                        + Tambah Sudut
                                    </button>
                                    <button type="button" id="remove-building-vertex-btn"
                                        class="px-2.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-semibold shadow-2xs transition flex items-center gap-1"
                                        title="Hapus titik sudut yang sedang dipilih">
                                        − Hapus Sudut
                                    </button>
                                    <button type="button" id="reset-building-shape-btn"
                                        class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-semibold shadow-2xs transition">
                                        ↺ Reset Persegi
                                    </button>
                                </div>
                            </div>

                            {{-- TOOL PANEL: ORIENTASI KOMPAS (ARAH UTARA) --}}
                            <div id="compass-tool-panel" class="hidden p-4 bg-slate-900 text-white rounded-2xl space-y-4 transition shadow-lg border border-slate-700">
                                <div class="flex items-center justify-between border-b border-slate-700/80 pb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-rose-500/20 text-rose-400 flex items-center justify-center">
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                                                <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                                <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                                <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                                <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                                <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-white">Atur Arah Kompas (Arah Mata Angin Utara)</h4>
                                            <p class="text-[11px] text-slate-400">Putar jarum atau geser slider agar sesuai orientasi medan kampus nyata.</p>
                                        </div>
                                    </div>
                                    <button type="button" id="close-compass-panel-btn" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition text-xs">
                                        ✕ Tutup
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                                    {{-- Visual Dial --}}
                                    <div class="md:col-span-5 flex flex-col items-center justify-center p-3 rounded-xl bg-slate-800/80 border border-slate-700">
                                        <div class="relative w-36 h-36 select-none cursor-grab active:cursor-grabbing flex items-center justify-center" id="editor-compass-dial" title="Tarik atau klik untuk mengarahkan jarum Utara">
                                            <svg class="w-full h-full" viewBox="0 0 160 160">
                                                <circle cx="80" cy="80" r="74" fill="#1e293b" stroke="#475569" stroke-width="2" />
                                                <circle cx="80" cy="80" r="66" fill="#0f172a" stroke="#334155" stroke-width="1" />
                                                <text x="80" y="24" text-anchor="middle" font-size="13" font-weight="bold" fill="#ef4444">U</text>
                                                <text x="142" y="84" text-anchor="middle" font-size="11" font-weight="bold" fill="#94a3b8">T</text>
                                                <text x="80" y="146" text-anchor="middle" font-size="11" font-weight="bold" fill="#94a3b8">S</text>
                                                <text x="18" y="84" text-anchor="middle" font-size="11" font-weight="bold" fill="#94a3b8">B</text>
                                                <line x1="80" y1="12" x2="80" y2="18" stroke="#ef4444" stroke-width="2" />
                                                <line x1="148" y1="80" x2="142" y2="80" stroke="#64748b" stroke-width="2" />
                                                <line x1="80" y1="148" x2="80" y2="142" stroke="#64748b" stroke-width="2" />
                                                <line x1="12" y1="80" x2="18" y2="80" stroke="#64748b" stroke-width="2" />
                                            </svg>
                                            <div id="editor-compass-needle" class="absolute inset-0 flex items-center justify-center pointer-events-none transition-transform duration-100" style="transform: rotate({{ $location->compass_bearing ?? 0 }}deg);">
                                                <svg class="w-24 h-24 drop-shadow-md" viewBox="0 0 24 24" fill="none">
                                                    <polygon points="12,2 8.5,12 12,9.5" fill="#ef4444" />
                                                    <polygon points="12,2 15.5,12 12,9.5" fill="#dc2626" />
                                                    <polygon points="12,22 8.5,12 12,14.5" fill="#94a3b8" />
                                                    <polygon points="12,22 15.5,12 12,14.5" fill="#64748b" />
                                                    <circle cx="12" cy="12" r="2.5" fill="#0f172a" stroke="#ffffff" stroke-width="1.2" />
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="text-[10px] text-slate-400 mt-2 text-center">Klik / geser jarum putar</span>
                                    </div>

                                    {{-- Controls --}}
                                    <div class="md:col-span-7 space-y-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1">
                                                <label class="block text-xs font-semibold text-slate-300 mb-1">Sudut Derajat (0° - 360°)</label>
                                                <input type="number" id="editor-compass-input" min="0" max="360" step="0.5" value="{{ $location->compass_bearing ?? 0 }}" class="w-full text-xs font-mono font-bold bg-slate-800 border border-slate-700 text-white rounded-xl px-3 py-2 focus:ring-rose-500 focus:border-rose-500">
                                            </div>
                                            <div class="pt-5">
                                                <button type="button" id="save-compass-btn" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5 shrink-0">
                                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                                    </svg>
                                                    <span>Simpan Kompas</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div>
                                            <input type="range" id="editor-compass-slider" min="0" max="360" step="1" value="{{ $location->compass_bearing ?? 0 }}" class="w-full accent-rose-500 cursor-pointer">
                                        </div>

                                        <div class="flex flex-wrap gap-1.5">
                                            <button type="button" onclick="setEditorCompassBearing(0)" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded text-[11px] font-medium border border-slate-700">0° (Utara Atas)</button>
                                            <button type="button" onclick="setEditorCompassBearing(90)" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded text-[11px] font-medium border border-slate-700">90° (Kanan / Timur)</button>
                                            <button type="button" onclick="setEditorCompassBearing(180)" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded text-[11px] font-medium border border-slate-700">180° (Bawah / Selatan)</button>
                                            <button type="button" onclick="setEditorCompassBearing(270)" class="px-2 py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded text-[11px] font-medium border border-slate-700">270° (Kiri / Barat)</button>
                                        </div>

                                        <div class="text-[11px] text-emerald-400 bg-emerald-950/40 border border-emerald-800/50 p-2 rounded-lg">
                                            ✓ Denah lantai setiap gedung otomatis tersinkronisasi mengikuti rumus: <strong>(Arah Kampus − Rotasi Gedung)</strong>.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TAB 2: NAVIGASI & RUTE --}}
                        <div id="toolbar-panel-nav" class="hidden space-y-3">
                            <div class="flex flex-wrap items-center gap-2 navigation-toolbar">
                                <button type="button" id="add-campus-entrance" class="nav-tool-btn flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                                    <span>Pintu Masuk</span>
                                </button>
                                <button type="button" id="add-campus-exit" class="nav-tool-btn flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
                                    <span>Pintu Keluar</span>
                                </button>
                                <button type="button" id="add-junction" class="nav-tool-btn flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"></span>
                                    <span>Persimpangan</span>
                                </button>

                                {{-- Compact Building Entrance Picker --}}
                                <div
                                    class="inline-flex items-center rounded-xl border border-gray-300 overflow-hidden bg-white shadow-2xs">
                                    <select id="building-entrance-select"
                                        class="px-2.5 py-1.5 text-xs font-semibold bg-white border-none focus:ring-0 text-gray-700 max-w-[150px] sm:max-w-[180px] cursor-pointer truncate">
                                        <option value="">-- Pilih Gedung --</option>
                                        @foreach($location->buildings as $building)
                                            <option value="{{ $building->id }}">{{ $building->name }}</option>
                                        @endforeach
                                    </select>
                                    <select id="building-entrance-door-type"
                                        class="px-2 py-1.5 text-xs font-semibold bg-gray-50 border-none border-l border-gray-200 focus:ring-0 text-gray-700 cursor-pointer">
                                        <option value="Pintu Utama">Pintu Utama</option>
                                        <option value="Pintu Samping Kanan">Pintu Samping Kanan</option>
                                        <option value="Pintu Samping Kiri">Pintu Samping Kiri</option>
                                        <option value="Pintu Belakang">Pintu Belakang</option>
                                        <option value="Pintu Masuk">Pintu Masuk</option>
                                    </select>
                                    <button type="button" id="add-building-entrance"
                                        class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition border-l border-blue-700/30 flex items-center gap-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-blue-300 inline-block"></span>
                                        <span>Pintu Masuk Gedung</span>
                                    </button>
                                </div>

                                <button type="button" id="connect-navigation" class="nav-tool-btn flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                    </svg>
                                    <span>Buat Jalur</span>
                                </button>

                                {{-- Simpan Posisi Titik Navigasi --}}
                                <button type="button" id="save-navigation-positions"
                                    class="nav-tool-btn !bg-emerald-600 !text-white !border-emerald-600 hover:!bg-emerald-700 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                    </svg>
                                    <span>Simpan Titik Navigasi</span>
                                </button>
                            </div>

                            {{-- Legend Dots --}}
                            <div class="navigation-legend pt-1">
                                <div class="navigation-legend-item"><span class="navigation-legend-dot green"></span>
                                    Masuk</div>
                                <div class="navigation-legend-item"><span class="navigation-legend-dot red"></span>
                                    Keluar</div>
                                <div class="navigation-legend-item"><span class="navigation-legend-dot yellow"></span>
                                    Simpang</div>
                                <div class="navigation-legend-item"><span class="navigation-legend-dot blue"></span>
                                    Pintu Gedung</div>
                            </div>
                        </div>

                        {{-- CONTEXTUAL SELECTION BAR (Muncul Dinamis Saat Elemen Terpilih) --}}
                        <div id="selection-action-bar" style="display:none;"
                            class="items-center justify-between p-2.5 sm:p-3 bg-red-50/90 border border-red-200/80 rounded-xl transition shadow-xs">
                            <div class="flex items-center gap-2 min-w-0 pr-2">
                                <span id="selection-icon" class="text-base sm:text-lg shrink-0 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p id="selection-title" class="text-xs font-bold text-gray-800 truncate">Elemen
                                        Terpilih</p>
                                    <p id="selection-subtitle"
                                        class="text-[11px] text-gray-500 truncate hidden sm:block">Klik tombol hapus
                                        untuk menghapus elemen ini dari denah.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                                <button type="button" id="selection-shape-btn" style="display:none;"
                                    class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition shadow-2xs flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                                    </svg>
                                    <span>Bentuk Gedung</span>
                                </button>
                                <button type="button" id="selection-gps-btn" style="display:none;"
                                    class="px-2.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition shadow-2xs flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>GPS</span>
                                </button>
                                <button type="button" id="smart-delete-btn"
                                    class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold transition shadow-2xs flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                                <button type="button" id="cancel-selection-btn"
                                    class="px-2 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-xs font-semibold transition"
                                    title="Batal Pilih">
                                    ✕
                                </button>
                            </div>
                        </div>

                        {{-- HIDDEN LEGACY ACTION BUTTONS UNTUK KOMPATIBILITAS JS --}}
                        <div class="hidden" style="display:none !important;">
                            <button type="button" id="delete-campus-area"></button>
                            <button type="button" id="delete-navigation-point"></button>
                            <button type="button" id="delete-navigation-path"></button>
                            <button type="button" id="open-coordinate-map-btn"></button>
                        </div>

                        {{-- INFO BAR --}}
                        <div id="navigation-info" class="navigation-info text-xs">
                            Pilih modul di atas untuk menambah titik, menghubungkan jalur, atau klik elemen denah untuk
                            memilih dan menghapus.
                        </div>

                        {{-- NOTIFIKASI SAVE --}}
                        <div id="save-message" class="mt-2 px-4 py-3 rounded-xl text-xs font-semibold"></div>
                    </div>

                    {{-- CANVAS AREA (PAN-ZOOM RESPONSIVE) --}}
                    <div class="p-4 sm:p-6">
                        <div id="campus-map-outer" class="relative">
                            {{-- FLOATING COMPASS INDICATOR ON CANVAS --}}
                            <div id="canvas-floating-compass"
                                 class="absolute top-4 right-4 z-20 bg-white/95 backdrop-blur-xs p-2 rounded-2xl shadow-md border border-gray-200 cursor-pointer hover:bg-white hover:scale-105 transition group"
                                 title="Arah Utara Kampus: {{ round($location->compass_bearing ?? 0) }}°. Klik untuk mengatur arah kompas.">
                                <div class="w-10 h-10 relative flex items-center justify-center">
                                    <svg class="w-full h-full" viewBox="0 0 48 48">
                                        <circle cx="24" cy="24" r="22" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5" />
                                        <text x="24" y="9" text-anchor="middle" font-size="7" font-weight="bold" fill="#ef4444">U</text>
                                    </svg>
                                    <div id="canvas-floating-needle" class="absolute inset-0 flex items-center justify-center pointer-events-none transition-transform duration-200" style="transform: rotate({{ $location->compass_bearing ?? 0 }}deg);">
                                        <svg class="w-7 h-7 drop-shadow-xs" viewBox="0 0 24 24" fill="none">
                                            <polygon points="12,2 8.5,12 12,9.5" fill="#ef4444" />
                                            <polygon points="12,2 15.5,12 12,9.5" fill="#dc2626" />
                                            <polygon points="12,22 8.5,12 12,14.5" fill="#94a3b8" />
                                            <polygon points="12,22 15.5,12 12,14.5" fill="#64748b" />
                                            <circle cx="12" cy="12" r="2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="text-[9px] font-bold text-center text-gray-700 font-mono mt-0.5" id="canvas-floating-deg">
                                    {{ round($location->compass_bearing ?? 0) }}°
                                </div>
                            </div>

                            <div id="campus-map-inner">
                                <div id="campus-map-wrapper">
                                    <div id="campus-map">

                                        {{-- MAP LABEL --}}
                                        <div class="map-label">
                                            <div
                                                class="bg-white px-3 py-1.5 rounded-lg shadow-sm border border-gray-200">
                                                <p class="text-[10px] text-gray-400 font-semibold uppercase">Denah
                                                    Lokasi</p>
                                                <p class="font-bold text-xs text-gray-800">{{ $location->name }}</p>
                                            </div>
                                        </div>

                                        {{-- CAMPUS AREAS --}}
                                        @foreach($location->campusAreas as $area)
                                            <div class="campus-area-item" data-id="{{ $area->id }}"
                                                data-type="{{ $area->type }}" data-name="{{ $area->name }}"
                                                data-x="{{ $area->position_x }}" data-y="{{ $area->position_y }}"
                                                data-width="{{ $area->width }}" data-height="{{ $area->height }}"
                                                data-rotation="{{ $area->rotation ?? 0 }}" style="
                                                                left: {{ ($area->position_x / 1000) * 100 }}%;
                                                                top: {{ ($area->position_y / 600) * 100 }}%;
                                                                width: {{ ($area->width / 1000) * 100 }}%;
                                                                height: {{ ($area->height / 600) * 100 }}%;
                                                                transform: rotate({{ $area->rotation ?? 0 }}deg);
                                                                transform-origin: center center;
                                                            " title="{{ $area->name }}">
                                                <div>
                                                    <span class="campus-area-type">
                                                        @if($area->type === 'parking')
                                                            <span class="font-bold font-mono text-blue-700 bg-white/80 rounded px-1 text-[10px]">P</span>
                                                        @elseif($area->type === 'garden')
                                                            <svg class="w-3.5 h-3.5 inline text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                                                        @elseif($area->type === 'field')
                                                            <svg class="w-3.5 h-3.5 inline text-emerald-800" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>
                                                        @elseif($area->type === 'open_area')
                                                            <svg class="w-3.5 h-3.5 inline text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="4" y="4" width="16" height="16" stroke-width="2" rx="2"/></svg>
                                                        @else
                                                            <svg class="w-3.5 h-3.5 inline text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                        @endif
                                                    </span>

                                                    <span class="campus-area-name">
                                                        {{ $area->name }}
                                                    </span>
                                                </div>

                                                <span class="campus-area-resize-handle"></span>
                                                <span class="rotate-handle"
                                                    title="Tarik untuk memutar sudut (klik 2x untuk reset ke 0°)"></span>
                                                <span class="rotation-badge">{{ round($area->rotation ?? 0) }}°</span>
                                            </div>
                                        @endforeach

                                        {{-- NAVIGATION LAYER (SVG PATHS & POINTS) --}}
                                        <div class="navigation-layer">
                                            <svg id="navigation-paths" class="navigation-paths" viewBox="0 0 1000 600"
                                                preserveAspectRatio="none">
                                                @foreach($location->navigationPaths as $path)
                                                    @if($path->fromPoint && $path->toPoint)
                                                        <g class="navigation-path-group" data-id="{{ $path->id }}">
                                                            <line class="navigation-path-hit" data-id="{{ $path->id }}"
                                                                data-from="{{ $path->from_point_id }}"
                                                                data-to="{{ $path->to_point_id }}"
                                                                x1="{{ $path->fromPoint->position_x }}"
                                                                y1="{{ $path->fromPoint->position_y }}"
                                                                x2="{{ $path->toPoint->position_x }}"
                                                                y2="{{ $path->toPoint->position_y }}" />
                                                            <line class="navigation-path" data-id="{{ $path->id }}"
                                                                data-from="{{ $path->from_point_id }}"
                                                                data-to="{{ $path->to_point_id }}"
                                                                x1="{{ $path->fromPoint->position_x }}"
                                                                y1="{{ $path->fromPoint->position_y }}"
                                                                x2="{{ $path->toPoint->position_x }}"
                                                                y2="{{ $path->toPoint->position_y }}" />
                                                        </g>
                                                    @endif
                                                @endforeach
                                            </svg>

                                            @foreach($location->navigationPoints as $point)
                                                <div class="navigation-point type-{{ $point->type }}"
                                                    data-id="{{ $point->id }}" data-type="{{ $point->type }}"
                                                    data-building-id="{{ $point->building_id ?? '' }}"
                                                    data-name="{{ $point->name }}"
                                                    data-panorama="{{ $point->panorama ?? '' }}"
                                                    data-latitude="{{ $point->latitude ?? '' }}"
                                                    data-longitude="{{ $point->longitude ?? '' }}"
                                                    data-x="{{ $point->position_x }}" data-y="{{ $point->position_y }}"
                                                    style="
                                                                    left: {{ ($point->position_x / 1000) * 100 }}%;
                                                                    top: {{ ($point->position_y / 600) * 100 }}%;
                                                                " title="{{ $point->name }}">
                                                    @if($point->type === 'campus_entrance')
                                                        ↪
                                                    @elseif($point->type === 'campus_exit')
                                                        ↩
                                                    @elseif($point->type === 'junction')
                                                        +
                                                    @elseif($point->type === 'building_entrance')
                                                        <svg class="w-3.5 h-3.5 mx-auto inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" /></svg>
                                                    @endif

                                                    <span class="navigation-point-label">
                                                        {{ $point->name }}
                                                    </span>

                                                    <button type="button" class="navigation-point-gps-button" onclick="
                                                                        event.stopPropagation();
                                                                        openCoordinateMap({{ $point->id }});
                                                                    " title="Atur koordinat GPS">
                                                        <svg class="w-3 h-3 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                    </button>

                                                    @if($point->type !== 'building_entrance')
                                                        <button type="button" class="navigation-point-panorama-button" onclick="
                                                                            event.stopPropagation();
                                                                            openNavigationPanoramaModal({{ $point->id }});
                                                                        " title="Kelola panorama">
                                                            <span class="text-[9px] font-bold text-purple-700">360°</span>
                                                        </button>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- GEDUNG ON CANVAS --}}
                                        @foreach($location->buildings as $building)
                                            <div class="building-item" data-id="{{ $building->id }}"
                                                data-x="{{ $building->position_x }}" data-y="{{ $building->position_y }}"
                                                data-width="{{ $building->width }}" data-height="{{ $building->height }}"
                                                data-rotation="{{ $building->rotation ?? 0 }}"
                                                data-boundary="{{ json_encode($building->boundary ?? null) }}"
                                                data-name="{{ $building->name }}" style="
                                                                left: {{ ($building->position_x / 1000) * 100 }}%;
                                                                top: {{ ($building->position_y / 600) * 100 }}%;
                                                                width: {{ ($building->width / 1000) * 100 }}%;
                                                                height: {{ ($building->height / 600) * 100 }}%;
                                                                transform: rotate({{ $building->rotation ?? 0 }}deg);
                                                                transform-origin: center center;
                                                            ">
                                                <svg class="building-shape-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                                                    <polygon class="building-shape-poly" points="0,0 100,0 100,100 0,100" />
                                                </svg>
                                                <span class="building-name">{{ $building->name }}</span>
                                                <span class="building-name-tooltip">{{ $building->name }}</span>
                                                <span class="resize-handle" title="Tarik untuk mengubah ukuran"></span>
                                                <span class="rotate-handle"
                                                    title="Tarik untuk memutar sudut (klik 2x untuk reset ke 0°)"></span>
                                                <span class="rotation-badge">{{ round($building->rotation ?? 0) }}°</span>
                                            </div>
                                        @endforeach

                                        {{-- EMPTY STATE --}}
                                        @if($location->buildings->count() === 0)
                                            <div class="absolute inset-0 flex items-center justify-center" id="empty-denah">
                                                <div
                                                    class="text-center p-6 bg-white/80 backdrop-blur-xs rounded-2xl border border-gray-200">
                                                    <div class="w-14 h-14 mx-auto mb-2 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                        </svg>
                                                    </div>
                                                    <h3 class="text-base font-bold text-gray-700">Belum Ada Gedung</h3>
                                                    <p class="text-xs text-gray-500 mt-1">Tambahkan gedung untuk mulai
                                                        memplot layout denah kampus.</p>
                                                </div>
                                            </div>
                                        @endif

                                    </div>{{-- end #campus-map --}}
                                </div>{{-- end #campus-map-wrapper --}}
                            </div>{{-- end #campus-map-inner --}}

                            {{-- FLOATING ZOOM CONTROLS --}}
                            <div id="campus-map-zoom-controls">
                                <button class="campus-zoom-btn" id="campus-zoom-in" title="Zoom In">+</button>
                                <div class="campus-zoom-btn" id="campus-map-zoom-label" style="font-size:10px;">100%
                                </div>
                                <button class="campus-zoom-btn" id="campus-zoom-out" title="Zoom Out">&#8722;</button>
                                <button class="campus-zoom-btn" id="campus-zoom-reset" title="Reset"
                                    style="font-size:13px;">&#8962;</button>
                            </div>

                            {{-- TOUCH HINT --}}
                            <div id="campus-map-touch-hint">Cubit untuk zoom · Geser untuk pan</div>
                        </div>{{-- end #campus-map-outer --}}

                        {{-- PETUNJUK USE --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-[#E9F5EC] border border-[#84A98C]/30 rounded-xl p-3.5">
                                <p class="font-semibold text-xs text-[#2D3B32] flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
                                    </svg>
                                    <span>Geser Posisi</span>
                                </p>
                                <p class="text-[11px] text-[#52796F] mt-0.5">Klik & tahan gedung/titik navigasi untuk
                                    menggeser koordinatnya.</p>
                            </div>

                            <div class="bg-amber-50 border border-amber-200/60 rounded-xl p-3.5">
                                <p class="font-semibold text-xs text-amber-800 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-amber-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                    <span>Dimensi Gedung</span>
                                </p>
                                <p class="text-[11px] text-amber-700 mt-0.5">Tarik titik kuning di pojok bawah gedung
                                    untuk mengubah ukuran.</p>
                            </div>

                            <div class="bg-blue-50 border border-blue-200/60 rounded-xl p-3.5">
                                <p class="font-semibold text-xs text-blue-800 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                    </svg>
                                    <span>Hubungkan Jalur</span>
                                </p>
                                <p class="text-[11px] text-blue-700 mt-0.5">Klik modul 'Buat Jalur', lalu klik titik
                                    asal dan titik tujuan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DAFTAR GEDUNG TABLE/LIST --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70">
                    <div
                        class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-[#2D3B32]">Daftar Gedung</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Gedung-gedung terdaftar pada wilayah kampus ini.</p>
                        </div>
                        <a href="{{ route('buildings.create', ['location_id' => $location->id]) }}"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-[#52796F] text-white font-semibold rounded-xl hover:bg-[#3E4E43] transition text-xs shadow-xs shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Gedung</span>
                        </a>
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
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $building->floors->count() }} lantai
                                            terdaftar</p>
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
                            <p class="text-xs text-gray-500 mb-3">Belum ada gedung yang terdaftar pada lokasi ini.</p>
                            <a href="{{ route('buildings.create', ['location_id' => $location->id]) }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#52796F] text-white font-semibold rounded-xl hover:bg-[#3E4E43] transition text-xs shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Tambah Gedung</span>
                            </a>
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
                        <label for="navigation-panorama-file" class="navigation-panorama-file-label flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pilih Panorama 360°</span>
                        </label>
                        <input type="file" id="navigation-panorama-file" name="panorama" accept=".jpg,.jpeg,.png,.webp">
                        <small>
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 20 MB.
                        </small>
                    </div>

                    <div id="navigation-panorama-preview" class="navigation-panorama-preview"></div>

                    <div class="navigation-panorama-actions">
                        <button type="submit" class="btn btn-primary" id="navigation-panorama-upload-button">
                            Upload Panorama
                        </button>
                        <button type="button" class="btn btn-danger flex items-center gap-1.5" id="navigation-panorama-delete-button"
                            onclick="deleteNavigationPanorama()" style="display:none;">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Panorama</span>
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
                    <h3 class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Tentukan Koordinat Titik Navigasi</span>
                    </h3>
                    <p class="navigation-panorama-subtitle">Klik lokasi sebenarnya pada peta untuk menentukan latitude
                        dan longitude titik navigasi.</p>
                </div>
                <button type="button" class="navigation-panorama-close" onclick="closeCoordinateMap()">
                    ×
                </button>
            </div>

            <div class="navigation-panorama-body">
                <div id="coordinate-map"
                    style="width: 100%; height: 450px; border-radius: 12px; overflow: hidden; z-index: 1;"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Latitude</label>
                        <input type="text" id="coordinate-latitude"
                            class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none"
                            readonly>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Longitude</label>
                        <input type="text" id="coordinate-longitude"
                            class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-sm font-mono focus:outline-none"
                            readonly>
                    </div>
                </div>

                <div class="navigation-panorama-actions mt-6">
                    <button type="button"
                        class="px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-xl text-xs hover:bg-gray-300 transition"
                        onclick="closeCoordinateMap()">
                        Batal
                    </button>
                    <button type="button"
                        class="px-4 py-2 bg-[#52796F] text-white font-semibold rounded-xl text-xs hover:bg-[#3E4E43] transition flex items-center gap-1.5"
                        onclick="saveSelectedPointCoordinate()">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        <span>Simpan Koordinat</span>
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

        let rotatingBuilding = null;

        function clamp(value, min, max) {
            return Math.max(min, Math.min(value, max));
        }

        function formatNavigationDistance(distance) {
            if (distance < 1000) {
                return Math.round(distance) + ' meter';
            }
            return (distance / 1000).toFixed(2) + ' km';
        }

        let selectedBuilding = null;
        let editingShapeBuilding = null;
        let selectedVertexIndex = 0;

        function getBuildingBoundaryPoints(building) {
            try {
                if (building.dataset.boundary) {
                    const parsed = typeof building.dataset.boundary === 'string'
                        ? JSON.parse(building.dataset.boundary)
                        : building.dataset.boundary;
                    if (Array.isArray(parsed) && parsed.length >= 3) {
                        return parsed.map(pt => ({
                            x: Math.round(Number(pt.x) || 0),
                            y: Math.round(Number(pt.y) || 0)
                        }));
                    }
                }
            } catch (err) {
                console.warn('Error parsing building boundary:', err);
            }
            return [
                { x: 0, y: 0 },
                { x: 100, y: 0 },
                { x: 100, y: 100 },
                { x: 0, y: 100 }
            ];
        }

        function setBuildingBoundaryPoints(building, points) {
            building.dataset.boundary = JSON.stringify(points);
            updateBuildingStyle(building);
        }

        function updateBuildingStyle(building) {
            const x = parseFloat(building.dataset.x) || 0;
            const y = parseFloat(building.dataset.y) || 0;
            const width = parseFloat(building.dataset.width) || 150;
            const height = parseFloat(building.dataset.height) || 100;
            const rotation = parseFloat(building.dataset.rotation) || 0;

            building.style.left = ((x / CANVAS_WIDTH) * 100) + '%';
            building.style.top = ((y / CANVAS_HEIGHT) * 100) + '%';
            building.style.width = ((width / CANVAS_WIDTH) * 100) + '%';
            building.style.height = ((height / CANVAS_HEIGHT) * 100) + '%';
            building.style.transform = `rotate(${rotation}deg)`;
            building.style.transformOrigin = 'center center';

            const badge = building.querySelector('.rotation-badge');
            if (badge) {
                badge.textContent = Math.round(rotation) + '°';
            }

            const poly = building.querySelector('.building-shape-poly');
            if (poly) {
                const points = getBuildingBoundaryPoints(building);
                poly.setAttribute('points', points.map(pt => `${pt.x},${pt.y}`).join(' '));
            }

            if (editingShapeBuilding === building) {
                renderBuildingVertexHandles(building);
            }
        }

        function openBuildingShapeEditor(building) {
            if (!building) return;
            if (editingShapeBuilding && editingShapeBuilding !== building) {
                closeBuildingShapeEditor();
            }

            editingShapeBuilding = building;
            selectedBuilding = building;
            selectedVertexIndex = 0;

            buildings.forEach(item => {
                item.classList.remove('selected', 'editing-shape');
            });
            building.classList.add('selected', 'editing-shape');

            const panel = document.getElementById('building-shape-tool-panel');
            if (panel) {
                panel.classList.remove('hidden');
            }

            const nameSpan = document.getElementById('shaping-building-name');
            if (nameSpan) {
                nameSpan.textContent = building.dataset.name || 'Gedung';
            }

            renderBuildingVertexHandles(building);

            if (typeof updateContextualBar === 'function') {
                updateContextualBar();
            }

            setNavigationInfo && setNavigationInfo(`Mengatur bentuk "${building.dataset.name || 'Gedung'}". Geser titik sudut atau pilih preset bentuk.`);
        }

        function closeBuildingShapeEditor() {
            if (editingShapeBuilding) {
                editingShapeBuilding.classList.remove('editing-shape');
                editingShapeBuilding.querySelectorAll('.building-vertex-handle').forEach(h => h.remove());
                editingShapeBuilding = null;
            }

            const panel = document.getElementById('building-shape-tool-panel');
            if (panel) {
                panel.classList.add('hidden');
            }

            if (typeof updateContextualBar === 'function') {
                updateContextualBar();
            }
        }

        function renderBuildingVertexHandles(building) {
            building.querySelectorAll('.building-vertex-handle').forEach(h => h.remove());
            const points = getBuildingBoundaryPoints(building);

            points.forEach((pt, index) => {
                const handle = document.createElement('span');
                handle.className = 'building-vertex-handle' + (index === selectedVertexIndex ? ' active' : '');
                handle.style.left = pt.x + '%';
                handle.style.top = pt.y + '%';
                handle.dataset.index = index;
                handle.title = `Sudut ${index + 1} (${pt.x}%, ${pt.y}%) - Tarik untuk mengubah bentuk`;

                handle.addEventListener('pointerdown', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    selectedVertexIndex = index;

                    // Hanya update visual active state — JANGAN panggil renderBuildingVertexHandles di sini!
                    // Memanggil render akan menghapus elemen ini dari DOM SEBELUM setPointerCapture,
                    // sehingga pointer capture gagal dan handle tidak bisa digeser.
                    building.querySelectorAll('.building-vertex-handle').forEach((h, i) => {
                        h.classList.toggle('active', i === index);
                    });

                    const startClientX = event.clientX;
                    const startClientY = event.clientY;
                    const startPtX = pt.x;
                    const startPtY = pt.y;

                    // Ambil rotasi gedung saat pointerdown (tidak berubah selama drag)
                    const rotDeg = parseFloat(building.dataset.rotation) || 0;
                    const rotRad = rotDeg * (Math.PI / 180);
                    const cos = Math.cos(-rotRad);
                    const sin = Math.sin(-rotRad);

                    // Handle harus masih di DOM agar setPointerCapture berhasil
                    handle.setPointerCapture(event.pointerId);

                    function onPointerMove(moveEvent) {
                        // Ambil bRect segar setiap move agar akurat saat canvas di-zoom/pan
                        const freshBRect = building.getBoundingClientRect();

                        const deltaScreenX = moveEvent.clientX - startClientX;
                        const deltaScreenY = moveEvent.clientY - startClientY;

                        // Un-rotate delta ke local coordinate space gedung
                        const localDeltaX = deltaScreenX * cos - deltaScreenY * sin;
                        const localDeltaY = deltaScreenX * sin + deltaScreenY * cos;

                        // Konversi ke persentase relatif ukuran rendered gedung (segar)
                        const pctX = (localDeltaX / (freshBRect.width || 1)) * 100;
                        const pctY = (localDeltaY / (freshBRect.height || 1)) * 100;

                        let newX = startPtX + pctX;
                        let newY = startPtY + pctY;

                        newX = Math.round(Math.max(0, Math.min(100, newX)));
                        newY = Math.round(Math.max(0, Math.min(100, newY)));

                        const currentPoints = getBuildingBoundaryPoints(building);
                        currentPoints[index] = { x: newX, y: newY };
                        building.dataset.boundary = JSON.stringify(currentPoints);

                        const poly = building.querySelector('.building-shape-poly');
                        if (poly) {
                            poly.setAttribute('points', currentPoints.map(p => `${p.x},${p.y}`).join(' '));
                        }

                        // Update handle yang sedang di-drag saja (tanpa rebuild semua)
                        handle.style.left = newX + '%';
                        handle.style.top = newY + '%';
                        handle.title = `Sudut ${index + 1} (${newX}%, ${newY}%)`;
                    }

                    function onPointerUp() {
                        handle.removeEventListener('pointermove', onPointerMove);
                        handle.removeEventListener('pointerup', onPointerUp);
                        handle.removeEventListener('pointercancel', onPointerUp);
                        // Re-render semua handle HANYA setelah drag selesai
                        renderBuildingVertexHandles(building);
                    }

                    handle.addEventListener('pointermove', onPointerMove);
                    handle.addEventListener('pointerup', onPointerUp);
                    handle.addEventListener('pointercancel', onPointerUp);
                });

                building.appendChild(handle);
            });
        }

        // Shape Presets Mapping
        const BUILDING_SHAPE_PRESETS = {
            'rect': [
                { x: 0, y: 0 }, { x: 100, y: 0 }, { x: 100, y: 100 }, { x: 0, y: 100 }
            ],
            'l-shape-r': [
                { x: 0, y: 0 }, { x: 45, y: 0 }, { x: 45, y: 55 }, { x: 100, y: 55 }, { x: 100, y: 100 }, { x: 0, y: 100 }
            ],
            'l-shape-l': [
                { x: 0, y: 55 }, { x: 55, y: 55 }, { x: 55, y: 0 }, { x: 100, y: 0 }, { x: 100, y: 100 }, { x: 0, y: 100 }
            ],
            'u-shape': [
                { x: 0, y: 0 }, { x: 30, y: 0 }, { x: 30, y: 65 }, { x: 70, y: 65 }, { x: 70, y: 0 }, { x: 100, y: 0 }, { x: 100, y: 100 }, { x: 0, y: 100 }
            ],
            't-shape': [
                { x: 0, y: 0 }, { x: 100, y: 0 }, { x: 100, y: 40 }, { x: 65, y: 40 }, { x: 65, y: 100 }, { x: 35, y: 100 }, { x: 35, y: 40 }, { x: 0, y: 40 }
            ],
            'h-shape': [
                { x: 0, y: 0 }, { x: 30, y: 0 }, { x: 30, y: 35 }, { x: 70, y: 35 }, { x: 70, y: 0 }, { x: 100, y: 0 }, { x: 100, y: 100 }, { x: 70, y: 100 }, { x: 70, y: 65 }, { x: 30, y: 65 }, { x: 30, y: 100 }, { x: 0, y: 100 }
            ]
        };

        // Attach Shape Editor Buttons
        document.querySelectorAll('.building-preset-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const target = editingShapeBuilding || selectedBuilding;
                if (!target) {
                    alert('Pilih gedung terlebih dahulu di denah.');
                    return;
                }
                const presetKey = this.dataset.preset;
                const points = BUILDING_SHAPE_PRESETS[presetKey];
                if (points) {
                    setBuildingBoundaryPoints(target, points);
                    selectedVertexIndex = 0;
                    if (!editingShapeBuilding) {
                        openBuildingShapeEditor(target);
                    } else {
                        renderBuildingVertexHandles(target);
                    }
                }
            });
        });

        document.getElementById('add-building-vertex-btn')?.addEventListener('click', function () {
            const target = editingShapeBuilding || selectedBuilding;
            if (!target) {
                alert('Pilih gedung terlebih dahulu di denah.');
                return;
            }
            const points = getBuildingBoundaryPoints(target);
            const idx = selectedVertexIndex >= 0 && selectedVertexIndex < points.length ? selectedVertexIndex : points.length - 1;
            const nextIdx = (idx + 1) % points.length;
            const p1 = points[idx];
            const p2 = points[nextIdx];
            const mid = {
                x: Math.round((p1.x + p2.x) / 2),
                y: Math.round((p1.y + p2.y) / 2)
            };
            points.splice(idx + 1, 0, mid);
            selectedVertexIndex = idx + 1;
            setBuildingBoundaryPoints(target, points);
            if (!editingShapeBuilding) openBuildingShapeEditor(target);
            else renderBuildingVertexHandles(target);
        });

        document.getElementById('remove-building-vertex-btn')?.addEventListener('click', function () {
            const target = editingShapeBuilding || selectedBuilding;
            if (!target) return;
            const points = getBuildingBoundaryPoints(target);
            if (points.length <= 3) {
                alert('Gedung minimal memiliki 3 sudut titik.');
                return;
            }
            const idx = selectedVertexIndex >= 0 && selectedVertexIndex < points.length ? selectedVertexIndex : points.length - 1;
            points.splice(idx, 1);
            selectedVertexIndex = Math.max(0, idx - 1);
            setBuildingBoundaryPoints(target, points);
            renderBuildingVertexHandles(target);
        });

        document.getElementById('reset-building-shape-btn')?.addEventListener('click', function () {
            const target = editingShapeBuilding || selectedBuilding;
            if (!target) return;
            setBuildingBoundaryPoints(target, BUILDING_SHAPE_PRESETS['rect']);
            selectedVertexIndex = 0;
            renderBuildingVertexHandles(target);
        });

        document.getElementById('close-shape-editor-btn')?.addEventListener('click', function () {
            closeBuildingShapeEditor();
        });

        document.getElementById('toggle-building-shape-btn')?.addEventListener('click', function () {
            const target = selectedBuilding || (buildings.length > 0 ? buildings[0] : null);
            if (!target) {
                alert('Belum ada gedung pada denah ini.');
                return;
            }
            if (editingShapeBuilding) {
                closeBuildingShapeEditor();
            } else {
                openBuildingShapeEditor(target);
            }
        });

        /* =========================================================
           KOMPAS DENAH KAMPUS (ORIENTASI UTARA)
           ========================================================= */
        const compassPanel = document.getElementById('compass-tool-panel');
        const toggleCompassBtn = document.getElementById('toggle-compass-panel-btn');
        const closeCompassBtn = document.getElementById('close-compass-panel-btn');
        const editorCompassInput = document.getElementById('editor-compass-input');
        const editorCompassSlider = document.getElementById('editor-compass-slider');
        const editorCompassNeedle = document.getElementById('editor-compass-needle');
        const editorCompassDial = document.getElementById('editor-compass-dial');
        const saveCompassBtn = document.getElementById('save-compass-btn');
        const toolbarCompassBadge = document.getElementById('toolbar-compass-badge');
        const canvasFloatingCompass = document.getElementById('canvas-floating-compass');
        const canvasFloatingNeedle = document.getElementById('canvas-floating-needle');
        const canvasFloatingDeg = document.getElementById('canvas-floating-deg');

        let currentCampusBearing = parseFloat("{{ $location->compass_bearing ?? 0 }}") || 0;

        window.setEditorCompassBearing = function (deg) {
            deg = Math.round((((parseFloat(deg) || 0) % 360) + 360) % 360 * 10) / 10;
            currentCampusBearing = deg;
            if (editorCompassInput) editorCompassInput.value = deg;
            if (editorCompassSlider) editorCompassSlider.value = Math.round(deg);
            if (editorCompassNeedle) editorCompassNeedle.style.transform = `rotate(${deg}deg)`;
            if (toolbarCompassBadge) toolbarCompassBadge.textContent = `${deg}°`;
            if (canvasFloatingNeedle) canvasFloatingNeedle.style.transform = `rotate(${deg}deg)`;
            if (canvasFloatingDeg) canvasFloatingDeg.textContent = `${deg}°`;
            if (canvasFloatingCompass) canvasFloatingCompass.title = `Arah Utara Kampus: ${deg}°. Klik untuk mengatur arah kompas.`;
        };

        if (toggleCompassBtn) {
            toggleCompassBtn.addEventListener('click', function () {
                if (compassPanel) compassPanel.classList.toggle('hidden');
            });
        }

        if (closeCompassBtn) {
            closeCompassBtn.addEventListener('click', function () {
                if (compassPanel) compassPanel.classList.add('hidden');
            });
        }

        if (canvasFloatingCompass) {
            canvasFloatingCompass.addEventListener('click', function () {
                if (compassPanel) {
                    compassPanel.classList.remove('hidden');
                    compassPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        }

        if (editorCompassInput) {
            editorCompassInput.addEventListener('input', function () {
                setEditorCompassBearing(this.value);
            });
        }

        if (editorCompassSlider) {
            editorCompassSlider.addEventListener('input', function () {
                setEditorCompassBearing(this.value);
            });
        }

        if (editorCompassDial) {
            let isDraggingEditorDial = false;

            function updateAngleFromDialEvent(e) {
                const rect = editorCompassDial.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                const dx = clientX - centerX;
                const dy = clientY - centerY;
                let angle = Math.atan2(dx, -dy) * (180 / Math.PI);
                if (angle < 0) angle += 360;
                setEditorCompassBearing(angle);
            }

            editorCompassDial.addEventListener('mousedown', function (e) {
                isDraggingEditorDial = true;
                updateAngleFromDialEvent(e);
            });

            window.addEventListener('mousemove', function (e) {
                if (isDraggingEditorDial) {
                    updateAngleFromDialEvent(e);
                }
            });

            window.addEventListener('mouseup', function () {
                isDraggingEditorDial = false;
            });

            editorCompassDial.addEventListener('touchstart', function (e) {
                isDraggingEditorDial = true;
                updateAngleFromDialEvent(e);
            }, { passive: true });

            window.addEventListener('touchmove', function (e) {
                if (isDraggingEditorDial) {
                    updateAngleFromDialEvent(e);
                }
            }, { passive: true });

            window.addEventListener('touchend', function () {
                isDraggingEditorDial = false;
            });
        }

        if (saveCompassBtn) {
            saveCompassBtn.addEventListener('click', async function () {
                const prevText = saveCompassBtn.innerHTML;
                saveCompassBtn.disabled = true;
                saveCompassBtn.innerHTML = '<span>⏳ Menyimpan...</span>';

                try {
                    const response = await fetch("{{ route('locations.compass.update', $location) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            compass_bearing: currentCampusBearing
                        })
                    });

                    const result = await response.json();
                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Gagal menyimpan arah kompas.');
                    }

                    saveCompassBtn.innerHTML = '<span>✓ Tersimpan!</span>';
                    setTimeout(() => {
                        saveCompassBtn.disabled = false;
                        saveCompassBtn.innerHTML = prevText;
                    }, 1800);
                } catch (err) {
                    alert('Gagal menyimpan kompas: ' + err.message);
                    saveCompassBtn.disabled = false;
                    saveCompassBtn.innerHTML = prevText;
                }
            });
        }

        buildings.forEach(function (building) {
            updateBuildingStyle(building);

            building.addEventListener('pointerdown', function (event) {
                if (
                    event.target.classList.contains('resize-handle') ||
                    event.target.closest('.rotate-handle') ||
                    event.target.classList.contains('building-vertex-handle')
                ) {
                    return;
                }
                event.preventDefault();

                buildings.forEach(item => item.classList.remove('selected'));
                building.classList.add('selected');
                selectedBuilding = building;

                if (typeof updateContextualBar === 'function') {
                    updateContextualBar();
                }

                if (editingShapeBuilding && editingShapeBuilding !== building) {
                    openBuildingShapeEditor(building);
                }

                const canvasRect = canvas.getBoundingClientRect();
                const buildingRect = building.getBoundingClientRect();

                const scaleX = CANVAS_WIDTH / canvasRect.width;
                const scaleY = CANVAS_HEIGHT / canvasRect.height;

                dragOffsetX = (event.clientX - buildingRect.left) * scaleX;
                dragOffsetY = (event.clientY - buildingRect.top) * scaleY;

                activeBuilding = building;
                building.setPointerCapture(event.pointerId);
            });

            building.addEventListener('dblclick', function (event) {
                if (event.target.closest('.rotate-handle') || event.target.classList.contains('resize-handle')) return;
                event.stopPropagation();
                openBuildingShapeEditor(building);
            });

            building.addEventListener('pointermove', function (event) {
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

            building.addEventListener('pointerup', function () {
                if (activeBuilding === building) activeBuilding = null;
            });

            building.addEventListener('pointercancel', function () {
                activeBuilding = null;
            });

            const resizeHandle = building.querySelector('.resize-handle');
            if (resizeHandle) {
                resizeHandle.addEventListener('pointerdown', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    buildings.forEach(item => item.classList.remove('selected'));
                    building.classList.add('selected');
                    selectedBuilding = building;

                    resizingBuilding = building;
                    resizeStartX = event.clientX;
                    resizeStartY = event.clientY;
                    resizeStartWidth = parseFloat(building.dataset.width) || 150;
                    resizeStartHeight = parseFloat(building.dataset.height) || 100;

                    resizeHandle.setPointerCapture(event.pointerId);
                });

                resizeHandle.addEventListener('pointermove', function (event) {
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

                resizeHandle.addEventListener('pointerup', function () {
                    if (resizingBuilding === building) resizingBuilding = null;
                });

                resizeHandle.addEventListener('pointercancel', function () {
                    resizingBuilding = null;
                });
            }

            const rotateHandle = building.querySelector('.rotate-handle');
            if (rotateHandle) {
                rotateHandle.addEventListener('pointerdown', function (event) {
                    event.preventDefault();
                    event.stopPropagation();

                    buildings.forEach(item => item.classList.remove('selected'));
                    building.classList.add('selected');
                    building.classList.add('is-rotating');
                    selectedBuilding = building;

                    rotatingBuilding = building;
                    rotateHandle.setPointerCapture(event.pointerId);
                });

                rotateHandle.addEventListener('pointermove', function (event) {
                    if (rotatingBuilding !== building) return;

                    const rect = building.getBoundingClientRect();
                    const centerX = rect.left + rect.width / 2;
                    const centerY = rect.top + rect.height / 2;

                    const radians = Math.atan2(event.clientY - centerY, event.clientX - centerX);
                    let deg = radians * (180 / Math.PI) + 90;
                    deg = Math.round(deg);

                    while (deg > 180) deg -= 360;
                    while (deg <= -180) deg += 360;

                    if (Math.abs(deg) <= 3) deg = 0;
                    if (event.shiftKey) {
                        deg = Math.round(deg / 15) * 15;
                    }

                    building.dataset.rotation = deg;
                    updateBuildingStyle(building);
                });

                rotateHandle.addEventListener('pointerup', function () {
                    if (rotatingBuilding === building) {
                        building.classList.remove('is-rotating');
                        rotatingBuilding = null;
                    }
                });

                rotateHandle.addEventListener('pointercancel', function () {
                    building.classList.remove('is-rotating');
                    rotatingBuilding = null;
                });

                rotateHandle.addEventListener('dblclick', function (event) {
                    event.stopPropagation();
                    building.dataset.rotation = 0;
                    updateBuildingStyle(building);
                });
            }
        });

        if (saveButton) {
            saveButton.addEventListener('click', async function () {
                saveButton.disabled = true;
                saveButton.innerText = 'Menyimpan...';

                const data = [];
                buildings.forEach(function (building) {
                    let boundaryData = null;
                    try {
                        if (building.dataset.boundary) {
                            boundaryData = typeof building.dataset.boundary === 'string'
                                ? JSON.parse(building.dataset.boundary)
                                : building.dataset.boundary;
                        }
                    } catch (e) {
                        console.warn(e);
                    }

                    data.push({
                        id: parseInt(building.dataset.id),
                        position_x: parseFloat(building.dataset.x) || 0,
                        position_y: parseFloat(building.dataset.y) || 0,
                        width: parseFloat(building.dataset.width) || 150,
                        height: parseFloat(building.dataset.height) || 100,
                        rotation: parseFloat(building.dataset.rotation) || 0,
                        boundary: boundaryData,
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
                    saveMessage.innerText = '✓ Posisi, bentuk, dan ukuran gedung berhasil disimpan.';
                } catch (error) {
                    console.error(error);
                    saveMessage.className = 'mt-2 px-4 py-3 rounded-xl text-xs font-semibold bg-red-50 border border-red-200 text-red-600 show';
                    saveMessage.innerText = '✕ Gagal menyimpan posisi gedung: ' + error.message;
                }

                saveButton.disabled = false;
                saveButton.innerHTML = '<svg class="w-3.5 h-3.5 text-white inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>Simpan Layout Gedung';

                setTimeout(function () {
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

            document.querySelectorAll('.navigation-path, .navigation-path-hit').forEach(path => {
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

        /* SWITCH TOOLBAR TAB (TATA LETAK VS NAVIGASI) */
        function switchMapToolbarTab(tab) {
            const layoutPanel = document.getElementById('toolbar-panel-layout');
            const navPanel = document.getElementById('toolbar-panel-nav');
            const layoutBtn = document.getElementById('tab-btn-layout');
            const navBtn = document.getElementById('tab-btn-nav');

            if (tab === 'layout') {
                layoutPanel?.classList.remove('hidden');
                navPanel?.classList.add('hidden');
                layoutBtn?.classList.add('bg-white', 'text-[#2D3B32]', 'shadow-xs');
                layoutBtn?.classList.remove('text-gray-600');
                navBtn?.classList.remove('bg-white', 'text-[#2D3B32]', 'shadow-xs');
                navBtn?.classList.add('text-gray-600');
            } else {
                layoutPanel?.classList.add('hidden');
                navPanel?.classList.remove('hidden');
                navBtn?.classList.add('bg-white', 'text-[#2D3B32]', 'shadow-xs');
                navBtn?.classList.remove('text-gray-600');
                layoutBtn?.classList.remove('bg-white', 'text-[#2D3B32]', 'shadow-xs');
                layoutBtn?.classList.add('text-gray-600');
            }
        }

        /* DYNAMIC CONTEXTUAL SELECTION BAR */
        function updateContextualBar() {
            const bar = document.getElementById('selection-action-bar');
            const icon = document.getElementById('selection-icon');
            const title = document.getElementById('selection-title');
            const subtitle = document.getElementById('selection-subtitle');
            const gpsBtn = document.getElementById('selection-gps-btn');
            const shapeBtn = document.getElementById('selection-shape-btn');
            const deleteBtn = document.getElementById('smart-delete-btn');
            if (!bar) return;

            if (selectedBuilding) {
                bar.style.display = 'flex';
                if (icon) icon.innerHTML = '<svg class="w-4 h-4 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>';
                if (title) title.textContent = `Gedung: ${selectedBuilding.dataset.name || 'Gedung'}`;
                if (subtitle) subtitle.textContent = 'Klik tombol "Bentuk Gedung" untuk mengubah bentuk poligon atau memilih preset.';
                if (shapeBtn) {
                    shapeBtn.style.display = 'inline-flex';
                    shapeBtn.onclick = () => openBuildingShapeEditor(selectedBuilding);
                }
                if (gpsBtn) gpsBtn.style.display = 'none';
                if (deleteBtn) deleteBtn.style.display = 'none';
            } else if (selectedNavigationPoint) {
                bar.style.display = 'flex';
                if (icon) icon.innerHTML = '<svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>';
                const name = selectedNavigationPoint.querySelector('.navigation-point-label')?.textContent?.trim() || 'Titik Navigasi';
                if (title) title.textContent = name;
                if (subtitle) subtitle.textContent = 'Klik tombol hapus untuk menghapus titik ini dari denah.';
                if (shapeBtn) shapeBtn.style.display = 'none';
                if (deleteBtn) deleteBtn.style.display = 'inline-flex';
                if (gpsBtn) {
                    gpsBtn.style.display = 'inline-flex';
                    gpsBtn.onclick = () => openCoordinateMap(selectedNavigationPoint.dataset.id);
                }
            } else if (selectedNavigationPath) {
                bar.style.display = 'flex';
                if (icon) icon.innerHTML = '<svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>';
                if (title) title.textContent = 'Jalur Navigasi Terpilih';
                if (subtitle) subtitle.textContent = 'Klik tombol hapus untuk menghapus jalur ini dari denah.';
                if (shapeBtn) shapeBtn.style.display = 'none';
                if (deleteBtn) deleteBtn.style.display = 'inline-flex';
                if (gpsBtn) gpsBtn.style.display = 'none';
            } else if (typeof selectedCampusArea !== 'undefined' && selectedCampusArea) {
                bar.style.display = 'flex';
                if (icon) icon.innerHTML = '<svg class="w-4 h-4 text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>';
                if (title) title.textContent = selectedCampusArea.dataset.name ? `Area: ${selectedCampusArea.dataset.name}` : 'Area Kampus Terpilih';
                if (subtitle) subtitle.textContent = 'Klik tombol hapus untuk menghapus area ini.';
                if (shapeBtn) shapeBtn.style.display = 'none';
                if (deleteBtn) deleteBtn.style.display = 'inline-flex';
                if (gpsBtn) gpsBtn.style.display = 'none';
            } else {
                bar.style.display = 'none';
                if (shapeBtn) shapeBtn.style.display = 'none';
            }
        }

        document.getElementById('smart-delete-btn')?.addEventListener('click', function () {
            if (selectedNavigationPoint) {
                document.getElementById('delete-navigation-point')?.click();
            } else if (selectedNavigationPath) {
                document.getElementById('delete-navigation-path')?.click();
            } else if (typeof selectedCampusArea !== 'undefined' && selectedCampusArea) {
                document.getElementById('delete-campus-area')?.click();
            }
        });

        document.getElementById('cancel-selection-btn')?.addEventListener('click', function () {
            clearSelections();
            if (typeof clearCampusAreaSelection === 'function') {
                clearCampusAreaSelection();
            }
            if (typeof closeBuildingShapeEditor === 'function') {
                closeBuildingShapeEditor();
            }
            updateContextualBar();
            setNavigationInfo('Pilihan dibatalkan.');
        });

        function clearSelections() {
            document.querySelectorAll('.navigation-point.selected, .navigation-path.selected, .navigation-path-group.selected').forEach(item => {
                item.classList.remove('selected');
            });
            if (selectedBuilding && !editingShapeBuilding) {
                selectedBuilding.classList.remove('selected');
                selectedBuilding = null;
            }
            selectedNavigationPoint = null;
            selectedNavigationPath = null;
            if (typeof updateContextualBar === 'function') {
                updateContextualBar();
            }
        }

        function selectNavigationPath(pathElement) {
            if (navigationMode === 'connect') return;

            clearSelections();

            const pathId = pathElement.dataset.id;
            const group = pathElement.closest('.navigation-path-group');
            if (group) {
                group.classList.add('selected');
            }
            document.querySelectorAll(`.navigation-path[data-id="${pathId}"]`).forEach(el => {
                el.classList.add('selected');
            });

            selectedNavigationPath = pathElement.classList.contains('navigation-path') ?
                pathElement :
                (pathElement.querySelector?.('.navigation-path') || pathElement);

            setNavigationInfo('Jalur dipilih (warna merah). Klik "Hapus" pada bilah aksi untuk menghapus.');
            if (typeof updateContextualBar === 'function') {
                updateContextualBar();
            }
        }

        function attachNavigationPathEvents(element) {
            element.addEventListener('click', function (event) {
                event.stopPropagation();
                selectNavigationPath(this);
            });
            element.addEventListener('pointerdown', function (event) {
                event.stopPropagation();
            });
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

        /* CLICK CANVAS (TAMBAH TITIK ATAU DESELECT)
         * Koordinat klik dikonversi langsung menggunakan canvas bounding rect (0-1000, 0-600)
         * sehingga titik selalu presisi tepat di kursor pengguna baik saat zoom maupun pan.
         */
        const campusMapOuter = document.getElementById('campus-map-outer');
        if (campusMapOuter) {
            campusMapOuter.addEventListener('click', async function (event) {
                if (window.campusMapWasPanning) {
                    window.campusMapWasPanning = false;
                    return;
                }

                // Abaikan klik pada elemen interaktif di atas canvas
                if (
                    event.target.closest('.building-item') ||
                    event.target.closest('.navigation-point') ||
                    event.target.closest('.campus-area-item') ||
                    event.target.closest('.campus-zoom-btn') ||
                    event.target.closest('#campus-map-zoom-controls') ||
                    event.target.closest('#campus-map-touch-hint') ||
                    event.target.closest('.navigation-path') ||
                    event.target.closest('.navigation-path-hit') ||
                    event.target.closest('.navigation-path-group') ||
                    event.target.closest('.resize-handle') ||
                    event.target.closest('.campus-area-resize-handle')
                ) return;

                if (!navigationMode) {
                    clearSelections();
                    setNavigationInfo('Pilih salah satu modul di atas untuk menambah titik, menghubungkan jalur, atau memilih elemen.');
                    return;
                }

                if (navigationMode === 'connect') return;

                // Konversi koordinat klik langsung berdasarkan canvas bounding box
                const canvasRect = canvas.getBoundingClientRect();

                // Pastikan klik berada di dalam batas kanvas
                if (
                    event.clientX < canvasRect.left ||
                    event.clientX > canvasRect.right ||
                    event.clientY < canvasRect.top ||
                    event.clientY > canvasRect.bottom
                ) {
                    return;
                }

                const positionX = clamp(
                    ((event.clientX - canvasRect.left) / canvasRect.width) * CANVAS_WIDTH,
                    0,
                    CANVAS_WIDTH
                );
                const positionY = clamp(
                    ((event.clientY - canvasRect.top) / canvasRect.height) * CANVAS_HEIGHT,
                    0,
                    CANVAS_HEIGHT
                );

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
                    const doorType = document.getElementById('building-entrance-door-type')?.value || 'Pintu Masuk';
                    const name = `${doorType} ${selectedName}`;

                    createNavigationPoint(
                        'building_entrance',
                        name,
                        positionX,
                        positionY,
                        selectedBuildingForEntrance
                    );

                    navigationMode = null;
                    clearNavigationButtonActive();
                    setNavigationInfo(`"${name}" berhasil ditempatkan.`);
                }
            });
        }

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
                                const group = document.createElementNS('http://www.w3.org/2000/svg', 'g');
                                group.setAttribute('class', 'navigation-path-group');
                                group.setAttribute('data-id', data.data.id);

                                const hitLine = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                                hitLine.setAttribute('class', 'navigation-path-hit');
                                hitLine.setAttribute('data-id', data.data.id);
                                hitLine.setAttribute('data-from', data.data.from_point_id);
                                hitLine.setAttribute('data-to', data.data.to_point_id);
                                hitLine.setAttribute('x1', firstPathPoint.dataset.x);
                                hitLine.setAttribute('y1', firstPathPoint.dataset.y);
                                hitLine.setAttribute('x2', secondPathPoint.dataset.x);
                                hitLine.setAttribute('y2', secondPathPoint.dataset.y);

                                const newLine = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                                newLine.setAttribute('class', 'navigation-path');
                                newLine.setAttribute('data-id', data.data.id);
                                newLine.setAttribute('data-from', data.data.from_point_id);
                                newLine.setAttribute('data-to', data.data.to_point_id);
                                newLine.setAttribute('x1', firstPathPoint.dataset.x);
                                newLine.setAttribute('y1', firstPathPoint.dataset.y);
                                newLine.setAttribute('x2', secondPathPoint.dataset.x);
                                newLine.setAttribute('y2', secondPathPoint.dataset.y);

                                group.appendChild(hitLine);
                                group.appendChild(newLine);
                                svgPaths.appendChild(group);

                                attachNavigationPathEvents(group);
                                attachNavigationPathEvents(hitLine);
                                attachNavigationPathEvents(newLine);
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
                if (typeof updateContextualBar === 'function') {
                    updateContextualBar();
                }
            });

            /* DRAGGING POINTS */
            point.addEventListener('pointerdown', function (event) {
                if (event.target.closest('.navigation-point-panorama-button') || event.target.closest('.navigation-point-gps-button')) return;
                if (navigationMode === 'connect') return;
                event.stopPropagation();

                draggingNavigationPoint = point;
                const canvasRect = canvas.getBoundingClientRect();
                const currentX = parseFloat(point.dataset.x) || 0;
                const currentY = parseFloat(point.dataset.y) || 0;

                const mouseX = ((event.clientX - canvasRect.left) / canvasRect.width) * CANVAS_WIDTH;
                const mouseY = ((event.clientY - canvasRect.top) / canvasRect.height) * CANVAS_HEIGHT;

                navigationDragOffsetX = currentX - mouseX;
                navigationDragOffsetY = currentY - mouseY;

                point.setPointerCapture(event.pointerId);
            });

            point.addEventListener('pointermove', function (event) {
                if (!draggingNavigationPoint || draggingNavigationPoint !== point) return;

                const canvasRect = canvas.getBoundingClientRect();

                let x = (((event.clientX - canvasRect.left) / canvasRect.width) * CANVAS_WIDTH) + navigationDragOffsetX;
                let y = (((event.clientY - canvasRect.top) / canvasRect.height) * CANVAS_HEIGHT) + navigationDragOffsetY;

                x = clamp(x, 0, CANVAS_WIDTH);
                y = clamp(y, 0, CANVAS_HEIGHT);

                point.dataset.x = x.toFixed(2);
                point.dataset.y = y.toFixed(2);

                updateNavigationPointStyle(point);
                updateNavigationPaths();
            });

            point.addEventListener('pointerup', function (event) {
                if (draggingNavigationPoint === point) {
                    draggingNavigationPoint = null;
                    try { point.releasePointerCapture(event.pointerId); } catch (_) { }
                }
            });

            point.addEventListener('pointercancel', function () {
                draggingNavigationPoint = null;
            });
        });

        /* EVENT LISTENER KHUSUS UNTUK TOMBOL PANORAMA 360° */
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
        document.querySelectorAll('.navigation-path-group, .navigation-path, .navigation-path-hit').forEach(el => {
            attachNavigationPathEvents(el);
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
                const deleteUrl = "{{ route('navigation-points.destroy', ':id') }}".replace(':id', pointId);
                const response = await fetch(deleteUrl, {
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
                const deletePathUrl = "{{ route('navigation-paths.destroy', ':id') }}".replace(':id', pathId);
                const response = await fetch(deletePathUrl, {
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

            if (pointElement.dataset.type === 'building_entrance') {
                alert('Panorama 360° dinonaktifkan untuk titik pintu masuk gedung.');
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
            if (type === 'campus_entrance') return 'Pintu Masuk Kampus';
            if (type === 'campus_exit') return 'Pintu Keluar Kampus';
            if (type === 'building_entrance') return 'Pintu Masuk Gedung';
            if (type === 'junction') return 'Persimpangan';
            return 'Titik Navigasi';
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
                    status.innerHTML = `✓ Panorama sudah tersedia.`;
                    if (deleteButton) deleteButton.style.display = 'inline-flex';
                } else {
                    status.className = 'navigation-panorama-status empty';
                    status.innerHTML = `Panorama belum tersedia.`;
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
                const uploadPanoramaUrl = "{{ route('navigation-points.panorama.update', ':id') }}".replace(':id', selectedNavigationPointId);
                const response = await fetch(uploadPanoramaUrl, {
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
                const deletePanoramaUrl = "{{ route('navigation-points.panorama.destroy', ':id') }}".replace(':id', selectedNavigationPointId);
                const response = await fetch(deletePanoramaUrl, {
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
        let rotatingCampusArea = null;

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

        function getCampusAreaIcon(type) {
            switch (type) {
                case 'parking':
                    return '<span class="font-bold font-mono text-blue-700 bg-white/80 rounded px-1 text-[10px]">P</span>';

                case 'garden':
                    return '<svg class="w-3.5 h-3.5 inline text-emerald-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>';

                case 'field':
                    return '<svg class="w-3.5 h-3.5 inline text-emerald-800" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>';

                case 'open_area':
                    return '<svg class="w-3.5 h-3.5 inline text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><rect x="4" y="4" width="16" height="16" stroke-width="2" rx="2"/></svg>';

                default:
                    return '<svg class="w-3.5 h-3.5 inline text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>';
            }
        }


        /* ---------------------------------------------------------
           UPDATE STYLE
        --------------------------------------------------------- */

        function updateCampusAreaStyle(area) {
            const x = parseFloat(area.dataset.x) || 0;
            const y = parseFloat(area.dataset.y) || 0;
            const width = parseFloat(area.dataset.width) || 200;
            const height = parseFloat(area.dataset.height) || 100;
            const rotation = parseFloat(area.dataset.rotation) || 0;

            area.style.left =
                ((x / CAMPUS_AREA_CANVAS_WIDTH) * 100) + '%';

            area.style.top =
                ((y / CAMPUS_AREA_CANVAS_HEIGHT) * 100) + '%';

            area.style.width =
                ((width / CAMPUS_AREA_CANVAS_WIDTH) * 100) + '%';

            area.style.height =
                ((height / CAMPUS_AREA_CANVAS_HEIGHT) * 100) + '%';

            area.style.transform =
                `rotate(${rotation}deg)`;

            area.style.transformOrigin =
                'center center';

            const badge = area.querySelector('.rotation-badge');
            if (badge) {
                badge.textContent = Math.round(rotation) + '°';
            }
        }


        /* ---------------------------------------------------------
           CLEAR SELECTION
        --------------------------------------------------------- */

        function clearCampusAreaSelection() {
            document
                .querySelectorAll('.campus-area-item.selected')
                .forEach(area => {
                    area.classList.remove('selected');
                });

            selectedCampusArea = null;

            if (typeof updateContextualBar === 'function') {
                updateContextualBar();
            }
        }


        /* ---------------------------------------------------------
           SELECT AREA
        --------------------------------------------------------- */

        function selectCampusArea(area) {
            clearCampusAreaSelection();

            area.classList.add('selected');

            selectedCampusArea = area;

            if (typeof updateContextualBar === 'function') {
                updateContextualBar();
            }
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

        function createCampusAreaElement(area) {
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

            element.dataset.rotation =
                area.rotation ?? 0;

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
        <span class="rotate-handle" title="Tarik untuk memutar sudut (klik 2x untuk reset ke 0°)"></span>
        <span class="rotation-badge">${Math.round(area.rotation || 0)}°</span>
    `;

            campusMap.appendChild(element);

            updateCampusAreaStyle(element);

            initializeCampusAreaEvents(element);
        }


        /* ---------------------------------------------------------
           ESCAPE HTML
        --------------------------------------------------------- */

        function escapeCampusAreaHtml(text) {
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

        function initializeCampusAreaEvents(area) {
            if (area.dataset.initialized === 'true') {
                return;
            }

            area.dataset.initialized = 'true';


            /* ---------------------------------------------
               CLICK
            --------------------------------------------- */

            area.addEventListener('click', function (event) {

                event.stopPropagation();

                selectCampusArea(area);
            });


            /* ---------------------------------------------
               POINTER DOWN
            --------------------------------------------- */

            area.addEventListener('pointerdown', function (event) {

                /*
                 * Jika klik resize handle,
                 * jangan menjalankan drag.
                 */

                if (
                    event.target.closest(
                        '.campus-area-resize-handle'
                    ) ||
                    event.target.closest(
                        '.rotate-handle'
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

            area.addEventListener('pointermove', function (event) {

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

            area.addEventListener('pointerup', function () {

                if (draggingCampusArea === area) {
                    draggingCampusArea = null;
                }

                if (resizingCampusArea === area) {
                    resizingCampusArea = null;
                }
            });


            area.addEventListener('pointercancel', function () {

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
                    function (event) {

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
                    function (event) {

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
                    function () {

                        if (resizingCampusArea === area) {
                            resizingCampusArea = null;
                        }
                    }
                );


                resizeHandle.addEventListener(
                    'pointercancel',
                    function () {

                        resizingCampusArea = null;
                    }
                );
            }


            /* ---------------------------------------------
               ROTATE HANDLE
            --------------------------------------------- */

            const rotateHandle =
                area.querySelector('.rotate-handle');

            if (rotateHandle) {

                rotateHandle.addEventListener(
                    'pointerdown',
                    function (event) {
                        event.preventDefault();
                        event.stopPropagation();

                        selectCampusArea(area);
                        area.classList.add('is-rotating');

                        rotatingCampusArea = area;
                        rotateHandle.setPointerCapture(
                            event.pointerId
                        );
                    }
                );

                rotateHandle.addEventListener(
                    'pointermove',
                    function (event) {
                        if (rotatingCampusArea !== area) {
                            return;
                        }

                        const rect =
                            area.getBoundingClientRect();

                        const centerX =
                            rect.left + rect.width / 2;

                        const centerY =
                            rect.top + rect.height / 2;

                        const radians =
                            Math.atan2(
                                event.clientY - centerY,
                                event.clientX - centerX
                            );

                        let deg =
                            radians * (180 / Math.PI) + 90;

                        deg = Math.round(deg);

                        while (deg > 180) deg -= 360;
                        while (deg <= -180) deg += 360;

                        if (Math.abs(deg) <= 3) deg = 0;

                        if (event.shiftKey) {
                            deg = Math.round(deg / 15) * 15;
                        }

                        area.dataset.rotation = deg;

                        updateCampusAreaStyle(area);
                    }
                );

                rotateHandle.addEventListener(
                    'pointerup',
                    function () {
                        if (rotatingCampusArea === area) {
                            area.classList.remove('is-rotating');
                            rotatingCampusArea = null;
                        }
                    }
                );

                rotateHandle.addEventListener(
                    'pointercancel',
                    function () {
                        area.classList.remove('is-rotating');
                        rotatingCampusArea = null;
                    }
                );

                rotateHandle.addEventListener(
                    'dblclick',
                    function (event) {
                        event.stopPropagation();
                        area.dataset.rotation = 0;
                        updateCampusAreaStyle(area);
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
                async function () {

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

                            rotation:
                                parseFloat(area.dataset.rotation)
                                || 0,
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
                async function () {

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

                        const deleteAreaUrl = "{{ route('locations.campus-areas.destroy', ['location' => $location->id, 'campusArea' => ':id']) }}".replace(':id', areaId);
                        const response =
                            await fetch(
                                deleteAreaUrl,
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

        // ===== PAN-ZOOM ENGINE FOR CAMPUS MAP =====
        // Expose state globally so navigation click handler can convert coordinates
        window.campusMapPanZoom = { scale: 1, panX: 0, panY: 0 };
        (function initCampusMapPanZoom() {
            const outer = document.getElementById('campus-map-outer');
            const inner = document.getElementById('campus-map-inner');
            const zoomLabel = document.getElementById('campus-map-zoom-label');
            const zoomInBtn = document.getElementById('campus-zoom-in');
            const zoomOutBtn = document.getElementById('campus-zoom-out');
            const resetBtn = document.getElementById('campus-zoom-reset');

            if (!outer || !inner) return;

            let scale = 1, panX = 0, panY = 0;
            let isPanning = false;
            let panStartX = 0, panStartY = 0;
            let lastPinchDist = null;
            let activeTouches = [];
            const MIN_SCALE = 0.25, MAX_SCALE = 4;

            function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

            function applyTransform() {
                inner.style.transform = `translate(${panX}px, ${panY}px) scale(${scale})`;
                if (zoomLabel) zoomLabel.textContent = Math.round(scale * 100) + '%';
                // Sync to global state so navigation click handler can read it
                window.campusMapPanZoom.scale = scale;
                window.campusMapPanZoom.panX = panX;
                window.campusMapPanZoom.panY = panY;
            }

            function clampPan() {
                const ow = outer.clientWidth, oh = outer.clientHeight;
                const iw = 1000 * scale, ih = 600 * scale;
                panX = iw <= ow ? (ow - iw) / 2 : clamp(panX, ow - iw, 0);
                panY = ih <= oh ? (oh - ih) / 2 : clamp(panY, oh - ih, 0);
            }

            function setOuterHeight() {
                const fitScale = Math.min(outer.clientWidth / 1000, 1);
                outer.style.height = Math.round(600 * fitScale) + 'px';
            }

            function resetView() {
                const fitScale = Math.min(outer.clientWidth / 1000, 1);
                scale = fitScale; panX = 0; panY = 0;
                clampPan(); applyTransform();
            }

            setOuterHeight();
            resetView();
            window.addEventListener('resize', () => { setOuterHeight(); resetView(); });

            const interactiveSelector = '.building-item, .campus-area-item, .navigation-point, .resize-handle, .campus-area-resize-handle, .rotate-handle, .building-vertex-handle, button, .navigation-path, .navigation-path-hit, .navigation-path-group, line, svg#navigation-paths';

            // Mouse wheel zoom
            outer.addEventListener('wheel', function (e) {
                if (e.target.closest('button, #campus-map-zoom-controls')) return;
                e.preventDefault();
                const rect = outer.getBoundingClientRect();
                const mx = e.clientX - rect.left, my = e.clientY - rect.top;
                const delta = e.deltaY < 0 ? 1.12 : 0.9;
                const ns = clamp(scale * delta, MIN_SCALE, MAX_SCALE);
                const r = ns / scale;
                panX = mx - r * (mx - panX);
                panY = my - r * (my - panY);
                scale = ns; clampPan(); applyTransform();
            }, { passive: false });

            let panDist = 0;

            // Mouse pan
            outer.addEventListener('pointerdown', function (e) {
                if (e.target.closest(interactiveSelector)) return;
                if (e.pointerType === 'touch') return;
                isPanning = true;
                panDist = 0;
                panStartX = e.clientX - panX;
                panStartY = e.clientY - panY;
                outer.setPointerCapture(e.pointerId);
            });
            outer.addEventListener('pointermove', function (e) {
                if (!isPanning || e.pointerType === 'touch') return;
                panDist += Math.abs(e.movementX || 0) + Math.abs(e.movementY || 0);
                panX = e.clientX - panStartX;
                panY = e.clientY - panStartY;
                clampPan(); applyTransform();
            });
            outer.addEventListener('pointerup', function (e) {
                if (e.pointerType === 'touch') return;
                isPanning = false;
                try { outer.releasePointerCapture(e.pointerId); } catch (_) { }
                if (panDist > 5) {
                    window.campusMapWasPanning = true;
                    setTimeout(() => { window.campusMapWasPanning = false; }, 100);
                }
            });

            // Touch pan & pinch-zoom
            let touchMoved = false;
            outer.addEventListener('touchstart', function (e) {
                touchMoved = false;
                activeTouches = Array.from(e.touches);
                if (activeTouches.length === 1) {
                    if (e.target.closest(interactiveSelector)) return;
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
                touchMoved = true;
                activeTouches = Array.from(e.touches);
                if (activeTouches.length === 1) {
                    if (e.target.closest(interactiveSelector)) return;
                    e.preventDefault();
                    panX = activeTouches[0].clientX - panStartX;
                    panY = activeTouches[0].clientY - panStartY;
                    clampPan(); applyTransform();
                } else if (activeTouches.length >= 2) {
                    e.preventDefault();
                    const dx = activeTouches[0].clientX - activeTouches[1].clientX;
                    const dy = activeTouches[0].clientY - activeTouches[1].clientY;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (lastPinchDist !== null) {
                        const pinchScale = dist / lastPinchDist;
                        const rect = outer.getBoundingClientRect();
                        const midX = (activeTouches[0].clientX + activeTouches[1].clientX) / 2 - rect.left;
                        const midY = (activeTouches[0].clientY + activeTouches[1].clientY) / 2 - rect.top;
                        const ns = clamp(scale * pinchScale, MIN_SCALE, MAX_SCALE);
                        const r = ns / scale;
                        panX = midX - r * (midX - panX);
                        panY = midY - r * (midY - panY);
                        scale = ns; clampPan(); applyTransform();
                    }
                    lastPinchDist = dist;
                }
            }, { passive: false });

            outer.addEventListener('touchend', function (e) {
                activeTouches = Array.from(e.touches);
                if (activeTouches.length < 2) lastPinchDist = null;
                if (touchMoved) {
                    window.campusMapWasPanning = true;
                    setTimeout(() => { window.campusMapWasPanning = false; }, 100);
                }
            });

            // Zoom buttons
            function zoomAt(factor) {
                const cx = outer.clientWidth / 2, cy = outer.clientHeight / 2;
                const ns = clamp(scale * factor, MIN_SCALE, MAX_SCALE);
                const r = ns / scale;
                panX = cx - r * (cx - panX);
                panY = cy - r * (cy - panY);
                scale = ns; clampPan(); applyTransform();
            }

            zoomInBtn && zoomInBtn.addEventListener('click', () => zoomAt(1.25));
            zoomOutBtn && zoomOutBtn.addEventListener('click', () => zoomAt(0.8));
            resetBtn && resetBtn.addEventListener('click', resetView);
        })();
    </script>

</body>

</html>