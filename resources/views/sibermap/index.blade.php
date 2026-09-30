<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>SiberMap UINSSC</title>

    <!-- Pannellum 360° Viewer -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"
    />
    <script
        src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js">
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
            background: #f4f7f6;
            color: #17211d;
        }

        button,
        input,
        select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 1000;

            width: 100%;

            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;

            box-shadow:
                0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .topbar-inner {
            width: min(1200px, calc(100% - 32px));
            min-height: 72px;

            margin: 0 auto;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;

            cursor: pointer;
            user-select: none;
        }

        .brand-icon {
            width: 42px;
            height: 42px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #0f766e;
            color: #ffffff;

            font-size: 21px;
            font-weight: 800;
        }

        .brand-text strong {
            display: block;

            color: #0f766e;

            font-size: 18px;
            line-height: 1.1;
        }

        .brand-text span {
            display: block;

            margin-top: 3px;

            color: #6b7280;

            font-size: 12px;
        }

        .search-area {
            position: relative;

            width: min(520px, 52vw);
        }

        .search-box {
            width: 100%;

            display: flex;
            align-items: center;

            background: #f8fafc;

            border: 1px solid #dbe3df;

            border-radius: 12px;

            overflow: hidden;
        }

        .search-icon {
            width: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #6b7280;
            font-size: 18px;
        }

        #search-input {
            flex: 1;

            min-width: 0;

            height: 46px;

            padding: 0 12px 0 0;

            border: none;
            outline: none;

            background: transparent;

            color: #17211d;
        }

        .search-results {
            position: absolute;

            top: calc(100% + 8px);
            left: 0;
            right: 0;

            z-index: 2000;

            max-height: 520px;

            overflow-y: auto;

            background: #ffffff;

            border: 1px solid #e5e7eb;
            border-radius: 14px;

            box-shadow:
                0 18px 45px rgba(0, 0, 0, 0.14);

            display: none;
        }

        .search-results.active {
            display: block;
        }

        .search-empty {
            padding: 22px;

            text-align: center;

            color: #6b7280;

            font-size: 14px;
        }

        .search-result {
            padding: 16px;

            border-bottom: 1px solid #eef2f0;
        }

        .search-result:last-child {
            border-bottom: none;
        }

        .search-result:hover {
            background: #f8fafc;
        }

        .search-result-type {
            display: inline-block;

            margin-bottom: 6px;

            padding: 4px 8px;

            border-radius: 999px;

            background: #e6fffa;
            color: #0f766e;

            font-size: 10px;
            font-weight: 800;

            letter-spacing: .04em;
        }

        .search-result-name {
            font-weight: 800;

            color: #111827;

            font-size: 16px;
        }

        .search-result-info {
            margin-top: 5px;

            color: #6b7280;

            font-size: 13px;
            line-height: 1.5;
        }

        .search-result-actions {
            display: flex;
            flex-wrap: wrap;

            gap: 8px;

            margin-top: 12px;
        }

        .btn {
            border: none;

            border-radius: 9px;

            padding: 9px 13px;

            font-size: 13px;
            font-weight: 700;

            transition:
                transform .15s ease,
                background .15s ease,
                box-shadow .15s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: #0f766e;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #115e59;
        }

        .btn-secondary {
            background: #e6fffa;
            color: #0f766e;
        }

        .btn-secondary:hover {
            background: #ccfbf1;
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-dark {
            background: #1f2937;
            color: #ffffff;
        }

        .btn-light {
            background: #f3f4f6;
            color: #374151;
        }

        /* =========================================================
           MAIN
        ========================================================= */

        .main {
            width: min(1200px, calc(100% - 32px));

            margin: 0 auto;

            padding: 30px 0 60px;
        }

        .page-title {
            margin-bottom: 24px;
        }

        .page-title h1 {
            margin: 0;

            color: #12372f;

            font-size: clamp(28px, 4vw, 42px);

            line-height: 1.15;
        }

        .page-title p {
            margin: 9px 0 0;

            color: #6b7280;

            line-height: 1.6;
        }

        /* =========================================================
           VIEW SYSTEM
        ========================================================= */

        .view {
            display: none;
        }

        .view.active {
            display: block;
        }

        /* =========================================================
           LOCATION CARDS
        ========================================================= */

        .location-grid {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 18px;
        }

        .location-card {
            position: relative;

            min-height: 190px;

            padding: 22px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 18px;

            box-shadow:
                0 8px 25px rgba(15, 118, 110, 0.05);

            transition:
                transform .18s ease,
                box-shadow .18s ease,
                border-color .18s ease;

            cursor: pointer;
        }

        .location-card:hover {
            transform: translateY(-4px);

            border-color: #99d8cf;

            box-shadow:
                0 16px 32px rgba(15, 118, 110, 0.10);
        }

        .location-number {
            width: 44px;
            height: 44px;

            margin-bottom: 16px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: #e6fffa;
            color: #0f766e;

            font-weight: 900;
        }

        .location-card h3 {
            margin: 0;

            color: #17211d;

            font-size: 19px;
        }

        .location-card p {
            margin: 8px 0 0;

            color: #6b7280;

            font-size: 13px;
            line-height: 1.5;
        }

        .location-card-footer {
            margin-top: 18px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            color: #0f766e;

            font-size: 13px;
            font-weight: 800;
        }

        /* =========================================================
           BREADCRUMB
        ========================================================= */

        .breadcrumb {
            display: flex;
            flex-wrap: wrap;

            align-items: center;

            gap: 7px;

            margin-bottom: 20px;

            color: #6b7280;

            font-size: 13px;
        }

        .breadcrumb button {
            border: none;
            padding: 0;

            background: transparent;

            color: #0f766e;

            font-weight: 700;
        }

        .breadcrumb-separator {
            color: #9ca3af;
        }

        /* =========================================================
           PAGE HEADER
        ========================================================= */

        .section-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;

            gap: 18px;

            margin-bottom: 18px;
        }

        .section-header h2 {
            margin: 0;

            color: #12372f;

            font-size: 25px;
        }

        .section-header p {
            margin: 6px 0 0;

            color: #6b7280;

            line-height: 1.5;
        }

        .section-header-actions {
            display: flex;
            flex-wrap: wrap;

            gap: 8px;
        }

        /* =========================================================
           CAMPUS MAP
        ========================================================= */

        .map-card {
            padding: 18px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 18px;

            box-shadow:
                0 8px 28px rgba(0, 0, 0, .05);
        }

        .map-toolbar {
            display: flex;
            flex-wrap: wrap;

            align-items: center;

            gap: 8px;

            margin-bottom: 14px;
        }

        .map-toolbar-info {
            margin-left: auto;

            color: #6b7280;

            font-size: 12px;
        }

        .campus-map-wrapper {
            width: 100%;

            overflow: hidden;

            border: 1px solid #d8e1dd;

            border-radius: 14px;

            background: #eef7f4;
        }

        .campus-map {
            position: relative;

            width: 100%;

            aspect-ratio: 1000 / 600;

            overflow: hidden;

            background-color: #eef7f4;

            background-image:
                linear-gradient(
                    rgba(15, 118, 110, .09) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(15, 118, 110, .09) 1px,
                    transparent 1px
                );

            background-size: 25px 25px;
        }

        .campus-map.empty {
            display: flex;
            align-items: center;
            justify-content: center;

            min-height: 350px;

            color: #6b7280;
        }

        /* =========================================================
           BUILDINGS
        ========================================================= */

        .public-building {
            position: absolute;

            display: flex;
            align-items: center;
            justify-content: center;

            min-width: 25px;
            min-height: 25px;

            padding: 4px;

            border: 2px solid #0f766e;

            border-radius: 7px;

            background: rgba(255, 255, 255, .92);

            color: #115e59;

            font-size: 11px;
            font-weight: 800;

            text-align: center;

            cursor: pointer;

            box-shadow:
                0 4px 10px rgba(0, 0, 0, .12);

            transition:
                background .15s ease,
                transform .15s ease,
                border-color .15s ease;
        }

        .public-building:hover {
            z-index: 20;

            background: #ccfbf1;

            border-color: #0f766e;

            transform: scale(1.025);
        }

        .public-building.selected {
            z-index: 30;

            background: #0f766e;

            color: #ffffff;

            border-color: #064e3b;

            box-shadow:
                0 0 0 4px rgba(15, 118, 110, .2);
        }

        /* =========================================================
           NAVIGATION POINTS
        ========================================================= */

        .navigation-layer {
            position: absolute;

            inset: 0;

            pointer-events: none;
        }

        .navigation-paths {
            position: absolute;

            inset: 0;

            width: 100%;
            height: 100%;

            overflow: visible;

            pointer-events: none;
        }

        .navigation-path {
            stroke: #0f766e;

            stroke-width: 6;

            stroke-linecap: round;

            opacity: .7;
        }

        .navigation-point {
            position: absolute;

            width: 30px;
            height: 30px;

            transform: translate(-50%, -50%);

            display: flex;
            align-items: center;
            justify-content: center;

            border: 3px solid #ffffff;

            border-radius: 50%;

            color: #ffffff;

            font-size: 13px;
            font-weight: 900;

            box-shadow:
                0 4px 10px rgba(0, 0, 0, .22);

            pointer-events: auto;

            cursor: pointer;

            z-index: 40;
        }

        .navigation-point:hover {
            transform:
                translate(-50%, -50%)
                scale(1.12);
        }

        .navigation-point.type-campus_entrance {
            background: #16a34a;
        }

        .navigation-point.type-campus_exit {
            background: #dc2626;
        }

        .navigation-point.type-building_entrance {
            background: #2563eb;
        }

        .navigation-point.type-junction {
            background: #eab308;

            color: #111827;
        }

        .navigation-point-label {
            position: absolute;

            top: 34px;
            left: 50%;

            transform: translateX(-50%);

            width: max-content;
            max-width: 150px;

            padding: 4px 7px;

            border-radius: 6px;

            background: rgba(17, 24, 39, .88);

            color: #ffffff;

            font-size: 10px;
            font-weight: 700;

            white-space: nowrap;

            pointer-events: none;
        }

        /* =========================================================
           LEGEND
        ========================================================= */

        .legend {
            display: flex;
            flex-wrap: wrap;

            gap: 14px;

            margin-top: 14px;

            color: #4b5563;

            font-size: 12px;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;

            gap: 6px;
        }

        .legend-dot {
            width: 12px;
            height: 12px;

            border-radius: 50%;
        }

        .legend-green {
            background: #16a34a;
        }

        .legend-red {
            background: #dc2626;
        }

        .legend-blue {
            background: #2563eb;
        }

        .legend-yellow {
            background: #eab308;
        }

        /* =========================================================
           DETAIL PANEL
        ========================================================= */

        .detail-grid {
            display: grid;

            grid-template-columns:
                minmax(0, 1.1fr)
                minmax(280px, .9fr);

            gap: 18px;
        }

        .panel {
            padding: 20px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 18px;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, .04);
        }

        .panel h3 {
            margin: 0 0 14px;

            color: #12372f;

            font-size: 19px;
        }

        .building-image {
            width: 100%;

            aspect-ratio: 16 / 9;

            object-fit: cover;

            border-radius: 12px;

            background: #f3f4f6;
        }

        .no-image {
            width: 100%;

            aspect-ratio: 16 / 9;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: #f3f4f6;

            color: #9ca3af;

            font-size: 13px;
        }

        .detail-list {
            display: grid;

            gap: 10px;
        }

        .detail-row {
            padding: 12px 14px;

            border-radius: 10px;

            background: #f8fafc;
        }

        .detail-row span {
            display: block;

            color: #6b7280;

            font-size: 11px;
        }

        .detail-row strong {
            display: block;

            margin-top: 3px;

            color: #17211d;

            font-size: 14px;
        }

        /* =========================================================
           FLOOR CARDS
        ========================================================= */

        .floor-grid {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 14px;
        }

        .floor-card {
            padding: 18px;

            border: 1px solid #e5e7eb;

            border-radius: 14px;

            background: #ffffff;

            cursor: pointer;

            transition:
                transform .15s ease,
                border-color .15s ease,
                box-shadow .15s ease;
        }

        .floor-card:hover {
            transform: translateY(-2px);

            border-color: #8acdc3;

            box-shadow:
                0 10px 22px rgba(0, 0, 0, .06);
        }

        .floor-number {
            display: inline-flex;

            width: 38px;
            height: 38px;

            align-items: center;
            justify-content: center;

            margin-bottom: 12px;

            border-radius: 10px;

            background: #e6fffa;

            color: #0f766e;

            font-weight: 900;
        }

        .floor-card h4 {
            margin: 0;

            color: #17211d;

            font-size: 16px;
        }

        .floor-card p {
            margin: 5px 0 0;

            color: #6b7280;

            font-size: 12px;
        }

        /* =========================================================
           FLOOR MAP & ROOM
        ========================================================= */

        .floor-map-wrapper {
            width: 100%;

            overflow: hidden;

            border: 1px solid #d8e1dd;

            border-radius: 14px;

            background: #f1f8f5;
        }

        .floor-map {
            position: relative;

            width: 100%;

            aspect-ratio: 1000 / 600;

            overflow: hidden;

            background-color: #f1f8f5;

            background-image:
                linear-gradient(
                    rgba(15, 118, 110, .09) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(15, 118, 110, .09) 1px,
                    transparent 1px
                );

            background-size: 25px 25px;
        }

        .public-room {
            position: absolute;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            padding: 4px;

            border: 2px solid #0f766e;

            border-radius: 6px;

            background: rgba(255, 255, 255, .9);

            color: #115e59;

            font-size: 10px;
            font-weight: 800;

            text-align: center;

            cursor: pointer;

            transition:
                background .15s ease,
                transform .15s ease;
        }

        .public-room:hover {
            z-index: 20;

            background: #ccfbf1;

            transform: scale(1.02);
        }

        .public-room.target {
            z-index: 30;

            background: #0f766e;

            color: #ffffff;

            border-color: #064e3b;

            box-shadow:
                0 0 0 4px rgba(15, 118, 110, .2);
        }

        .room-number {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .room-name {
            font-size: 12px;
            font-weight: 600;
        }

        /* =========================================================
           ROOM DETAIL
        ========================================================= */

        .room-title {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;

            gap: 16px;

            margin-bottom: 18px;
        }

        .room-title h2 {
            margin: 0;

            color: #12372f;

            font-size: 27px;
        }

        .room-title p {
            margin: 6px 0 0;

            color: #6b7280;
        }

        .room-detail-grid {
            display: grid;

            grid-template-columns:
                minmax(0, 1.2fr)
                minmax(280px, .8fr);

            gap: 18px;
        }

        .room-main-image {
            width: 100%;

            aspect-ratio: 16 / 9;

            object-fit: cover;

            border-radius: 14px;

            background: #f3f4f6;
        }

        .room-description {
            margin-top: 18px;

            color: #4b5563;

            line-height: 1.7;
        }

        .room-media-grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 10px;

            margin-top: 18px;
        }

        .room-media-item {
            overflow: hidden;

            border-radius: 10px;

            background: #f3f4f6;
        }

        .room-media-item img {
            display: block;

            width: 100%;
            height: 140px;

            object-fit: cover;
        }

        /* =========================================================
           NAVIGATION PANEL
        ========================================================= */

        .navigation-panel {
            padding: 22px;

            border-radius: 18px;

            background:
                linear-gradient(
                    135deg,
                    #ecfdf5,
                    #f0fdfa
                );

            border: 1px solid #a7f3d0;
        }

        .navigation-panel h3 {
            margin: 0;

            color: #065f46;

            font-size: 20px;
        }

        .navigation-panel p {
            margin: 8px 0 0;

            color: #4b5563;

            line-height: 1.6;
        }

        .navigation-actions {
            display: flex;
            flex-wrap: wrap;

            gap: 9px;

            margin-top: 16px;
        }

        /* =========================================================
           START LOCATION FORM
        ========================================================= */

        .start-form {
            margin-top: 18px;

            padding: 20px;

            background: #ffffff;

            border: 1px solid #d9e5e1;

            border-radius: 16px;
        }

        .start-form h3 {
            margin: 0;

            color: #12372f;
        }

        .start-form > p {
            margin: 7px 0 18px;

            color: #6b7280;

            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;

            margin-bottom: 6px;

            color: #374151;

            font-size: 13px;
            font-weight: 800;
        }

        .form-control {
            width: 100%;

            min-height: 44px;

            padding: 9px 12px;

            border: 1px solid #d1d5db;

            border-radius: 9px;

            background: #ffffff;

            color: #17211d;

            outline: none;
        }

        .form-control:focus {
            border-color: #0f766e;

            box-shadow:
                0 0 0 3px rgba(15, 118, 110, .12);
        }

        .form-control:disabled {
            background: #f3f4f6;

            color: #9ca3af;
        }

        /* =========================================================
           NAVIGATION INSTRUCTIONS
        ========================================================= */

        .instruction-list {
            margin: 18px 0 0;

            padding: 0;

            list-style: none;

            counter-reset: instruction;
        }

        .instruction-list li {
            position: relative;

            display: flex;

            gap: 12px;

            padding: 12px 0;

            border-bottom: 1px solid #e5e7eb;

            color: #374151;

            line-height: 1.55;

            counter-increment: instruction;
        }

        .instruction-list li::before {
            content: counter(instruction);

            flex: 0 0 28px;

            width: 28px;
            height: 28px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #e6fffa;

            color: #0f766e;

            font-size: 12px;
            font-weight: 900;
        }

        /* =========================================================
           MODAL
        ========================================================= */

        .modal {
            position: fixed;

            inset: 0;

            z-index: 5000;

            display: none;

            align-items: center;
            justify-content: center;

            padding: 20px;

            background: rgba(15, 23, 42, .65);
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            position: relative;

            width: min(1050px, 100%);

            max-height: 92vh;

            overflow-y: auto;

            padding: 24px;

            border-radius: 18px;

            background: #ffffff;

            box-shadow:
                0 30px 80px rgba(0, 0, 0, .25);
        }

        .modal-close {
            position: absolute;

            top: 15px;
            right: 15px;

            width: 38px;
            height: 38px;

            border: none;

            border-radius: 50%;

            background: #f3f4f6;

            color: #374151;

            font-size: 18px;
        }

        .modal-header {
            padding-right: 48px;

            margin-bottom: 18px;
        }

        .modal-header h2 {
            margin: 0;

            color: #12372f;
        }

        .modal-header p {
            margin: 6px 0 0;

            color: #6b7280;
        }

        /* =========================================================
           PANORAMA / POINT PREVIEW
        ========================================================= */

        .point-preview {
            width: 100%;

            min-height: 400px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            border-radius: 14px;

            background: #111827;

            color: #d1d5db;

            text-align: center;
        }

        .point-preview img {
            display: block;

            width: 100%;
            max-height: 650px;

            object-fit: contain;
        }

        .point-preview-placeholder {
            padding: 30px;

            line-height: 1.6;
        }

        /* =========================================================
           PANNELLUM 360 VIEWER
        ========================================================= */

        #point-preview-content {
            width: 100%;
        }

        #pannellum-viewer {
            width: 100%;
            height: 600px;
            min-height: 400px;
            border-radius: 12px;
            overflow: hidden;
            background: #111827;
        }

        .pnlm-container {
            border-radius: 12px;
        }

        @media (max-width: 768px) {
            #pannellum-viewer {
                height: 450px;
            }
        }

        /* =========================================================
           STATUS
        ========================================================= */

        .status-box {
            margin-bottom: 16px;

            padding: 14px 16px;

            border-radius: 12px;

            font-size: 13px;
            line-height: 1.5;
        }

        .status-info {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .status-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .status-warning {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .status-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 950px) {
            .location-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .floor-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .detail-grid,
            .room-detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .topbar-inner {
                padding: 12px 0;

                flex-direction: column;

                align-items: stretch;
            }

            .search-area {
                width: 100%;
            }

            .location-grid {
                grid-template-columns: 1fr;
            }

            .floor-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
            }

            .map-toolbar-info {
                width: 100%;
                margin-left: 0;
            }

            .main {
                width: min(100% - 20px, 1200px);

                padding-top: 20px;
            }

            .campus-map {
                min-height: 320px;
            }

            .navigation-point {
                width: 25px;
                height: 25px;

                font-size: 11px;
            }

            .navigation-point-label {
                display: none;
            }

            .room-media-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- =========================================================
         HEADER
    ========================================================== -->

    <header class="topbar">
        <div class="topbar-inner">

            <div
                class="brand"
                onclick="showLocations()"
            >
                <div class="brand-icon">
                    🗺️
                </div>

                <div class="brand-text">
                    <strong>SiberMap</strong>
                    <span>UIN Syekh Nurjati Cirebon</span>
                </div>
            </div>

            <div class="search-area">

                <div class="search-box">

                    <div class="search-icon">
                        🔎
                    </div>

                    <input
                        type="text"
                        id="search-input"
                        placeholder="Cari gedung atau ruangan..."
                        autocomplete="off"
                    >

                </div>

                <div
                    id="search-results"
                    class="search-results"
                ></div>

            </div>

        </div>
    </header>


    <!-- =========================================================
         MAIN
    ========================================================== -->

    <main class="main">

        <!-- =====================================================
             VIEW 1
             DAFTAR LOKASI KAMPUS
        ====================================================== -->

        <section
            id="locations-view"
            class="view active"
        >

            <div class="page-title">

                <h1>
                    Peta Kampus UINSSC
                </h1>

                <p>
                    Pilih lokasi kampus untuk melihat denah,
                    gedung, lantai, dan ruangan.
                </p>

            </div>

            <div
                id="location-grid"
                class="location-grid"
            ></div>

        </section>


        <!-- =====================================================
             VIEW 2
             DENAH LOKASI KAMPUS
        ====================================================== -->

        <section
            id="campus-view"
            class="view"
        >

            <div
                id="campus-breadcrumb"
                class="breadcrumb"
            ></div>

            <div class="section-header">

                <div>

                    <h2 id="campus-title">
                        Denah Lokasi Kampus
                    </h2>

                    <p id="campus-description"></p>

                </div>

                <div class="section-header-actions">

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="showLocations()"
                    >
                        ← Semua Lokasi
                    </button>

                </div>

            </div>


            <div
                id="campus-status"
                style="display:none;"
            ></div>


            <div class="map-card">

                <div class="map-toolbar">

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="showLocations()"
                    >
                        🏠 Lokasi Kampus
                    </button>

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="resetCampusSelection()"
                    >
                        ↺ Reset
                    </button>

                    <div class="map-toolbar-info">
                        Klik gedung atau titik pada denah.
                    </div>

                </div>


                <div class="campus-map-wrapper">

                    <div
                        id="campus-map"
                        class="campus-map"
                    ></div>

                </div>


                <div class="legend">

                    <div class="legend-item">
                        <span class="legend-dot legend-green"></span>
                        Pintu Masuk Kampus
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot legend-red"></span>
                        Pintu Keluar Kampus
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot legend-blue"></span>
                        Pintu Masuk Gedung
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot legend-yellow"></span>
                        Titik / Persimpangan
                    </div>

                </div>

            </div>

        </section>


        <!-- =====================================================
             VIEW 3
             DETAIL GEDUNG
        ====================================================== -->

        <section
            id="building-view"
            class="view"
        >

            <div
                id="building-breadcrumb"
                class="breadcrumb"
            ></div>

            <div class="section-header">

                <div>

                    <h2 id="building-title">
                        Detail Gedung
                    </h2>

                    <p id="building-subtitle"></p>

                </div>

                <div class="section-header-actions">

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="backToCampus()"
                    >
                        ← Kembali ke Denah Kampus
                    </button>

                </div>

            </div>


            <div
                id="building-content"
                class="detail-grid"
            ></div>

        </section>


        <!-- =====================================================
             VIEW 4
             DENAH LANTAI
        ====================================================== -->

        <section
            id="floor-view"
            class="view"
        >

            <div
                id="floor-breadcrumb"
                class="breadcrumb"
            ></div>

            <div class="section-header">

                <div>

                    <h2 id="floor-title">
                        Denah Lantai
                    </h2>

                    <p id="floor-subtitle"></p>

                </div>

                <div class="section-header-actions">

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="backToBuilding()"
                    >
                        ← Kembali ke Gedung
                    </button>

                </div>

            </div>


            <div class="map-card">

                <div class="map-toolbar">

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="backToBuilding()"
                    >
                        🏢 Detail Gedung
                    </button>

                    <div id="floor-toolbar-actions"></div>

                    <div class="map-toolbar-info">
                        Klik ruangan untuk melihat detail.
                    </div>

                </div>

                <div class="floor-map-wrapper">

                    <div
                        id="floor-map"
                        class="floor-map"
                    ></div>

                </div>

            </div>

        </section>


        <!-- =====================================================
             VIEW 5
             DETAIL RUANGAN
        ====================================================== -->

        <section
            id="room-view"
            class="view"
        >

            <div
                id="room-breadcrumb"
                class="breadcrumb"
            ></div>

            <div class="room-title">

                <div>

                    <h2 id="room-title">
                        Detail Ruangan
                    </h2>

                    <p id="room-subtitle"></p>

                </div>

                <div>

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="backToFloor()"
                    >
                        ← Kembali ke Denah Lantai
                    </button>

                </div>

            </div>


            <div
                id="room-content"
                class="room-detail-grid"
            ></div>

        </section>


        <!-- =====================================================
             VIEW 6
             NAVIGASI
        ====================================================== -->

        <section
            id="navigation-view"
            class="view"
        >

            <div class="section-header">

                <div>

                    <h2>
                        🧭 Navigasi SiberMap
                    </h2>

                    <p>
                        Sistem membantu menentukan posisi kampus
                        dan memberikan alur menuju tujuan.
                    </p>

                </div>

                <div>

                    <button
                        type="button"
                        class="btn btn-light"
                        onclick="returnFromNavigation()"
                    >
                        ← Kembali
                    </button>

                </div>

            </div>


            <div id="navigation-content"></div>

        </section>

    </main>


    <!-- =========================================================
         PANORAMA / POINT PREVIEW MODAL
    ========================================================== -->

    <div
        id="point-modal"
        class="modal"
    >

        <div class="modal-content">

            <button
                type="button"
                class="modal-close"
                onclick="closePointModal()"
            >
                ×
            </button>

            <div class="modal-header">

                <h2 id="point-modal-title">
                    Preview Titik
                </h2>

                <p id="point-modal-description"></p>

            </div>

            <div
                id="point-preview-content"
                class="point-preview"
            ></div>

        </div>

    </div>


    <!-- =========================================================
         ROOM DETAIL MODAL
    ========================================================== -->

    <div
        id="room-modal"
        class="modal"
    >

        <div class="modal-content">

            <button
                type="button"
                class="modal-close"
                onclick="closeRoomModal()"
            >
                ×
            </button>

            <div id="room-modal-content"></div>

        </div>

    </div>


    <script>
        /*
        |--------------------------------------------------------------------------
        | DATA DARI LARAVEL
        |--------------------------------------------------------------------------
        |
        | Data lokasi dikirim dari Controller ke JavaScript.
        |
        */

        const campusData = @json($locations);


        /*
        |--------------------------------------------------------------------------
        | ROUTES
        |--------------------------------------------------------------------------
        */

        const SEARCH_URL = @json(route('sibermap.search'));
        const NAVIGATE_URL = @json(route('sibermap.navigate'));
        const PREVIEW_URL = @json(route('sibermap.preview'));


        /*
        |--------------------------------------------------------------------------
        | STATE
        |--------------------------------------------------------------------------
        */

        let currentLocation = null;
        let currentBuilding = null;
        let currentFloor = null;
        let currentRoom = null;
        let pannellumViewer = null;

        let searchTarget = null;

        let selectedTarget = null;
        let selectedStartLocation = null;

        let currentNavigationCampus = null;

        /*
        |--------------------------------------------------------------------------
        | DOM
        |--------------------------------------------------------------------------
        */

        const searchInput =
            document.getElementById('search-input');

        const searchResults =
            document.getElementById('search-results');

        const locationGrid =
            document.getElementById('location-grid');

        const campusMap =
            document.getElementById('campus-map');

        const floorMap =
            document.getElementById('floor-map');


        /*
        |--------------------------------------------------------------------------
        | HELPERS
        |--------------------------------------------------------------------------
        */

        function escapeHtml(value)
        {
            if (value === null || value === undefined) {
                return '';
            }

            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }


        function escapeAttribute(value)
        {
            return escapeHtml(value);
        }


        function getBuildingFloors(building)
        {
            if (!building || !Array.isArray(building.floors)) {
                return [];
            }

            return building.floors;
        }


        function getFloorRooms(floor)
        {
            if (!floor || !Array.isArray(floor.rooms)) {
                return [];
            }

            return floor.rooms;
        }


        function findLocationById(id)
        {
            return campusData.find(function (location) {
                return Number(location.id) === Number(id);
            });
        }


        function findBuildingById(location, id)
        {
            if (!location || !Array.isArray(location.buildings)) {
                return null;
            }

            return location.buildings.find(function (building) {
                return Number(building.id) === Number(id);
            }) || null;
        }


        function findFloorById(building, id)
        {
            const floors = getBuildingFloors(building);

            return floors.find(function (floor) {
                return Number(floor.id) === Number(id);
            }) || null;
        }


        function findRoomById(floor, id)
        {
            const rooms = getFloorRooms(floor);

            return rooms.find(function (room) {
                return Number(room.id) === Number(id);
            }) || null;
        }


        function imageUrl(path)
        {
            if (!path) {
                return null;
            }

            if (
                String(path).startsWith('http://') ||
                String(path).startsWith('https://') ||
                String(path).startsWith('/')
            ) {
                return path;
            }

            return '/storage/' + String(path).replace(/^\/+/, '');
        }


        function formatFacilities(value)
        {
            if (!value) {
                return 'Tidak ada data fasilitas.';
            }

            if (Array.isArray(value)) {
                return value.join(', ');
            }

            return String(value);
        }


        /*
        |--------------------------------------------------------------------------
        | VIEW MANAGEMENT
        |--------------------------------------------------------------------------
        */

        function hideAllViews()
        {
            document
                .querySelectorAll('.view')
                .forEach(function (view) {
                    view.classList.remove('active');
                });
        }


        function showView(id)
        {
            hideAllViews();

            const view =
                document.getElementById(id);

            if (view) {
                view.classList.add('active');
            }

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }


        /*
        |--------------------------------------------------------------------------
        | HALAMAN AWAL - LOKASI KAMPUS
        |--------------------------------------------------------------------------
        */

        function renderLocations()
        {
            if (!locationGrid) {
                return;
            }

            if (!Array.isArray(campusData) || campusData.length === 0) {

                locationGrid.innerHTML = `
                    <div class="panel">
                        <h3>Belum ada lokasi kampus</h3>
                        <p>
                            Data lokasi kampus belum tersedia.
                        </p>
                    </div>
                `;

                return;
            }


            locationGrid.innerHTML =
                campusData
                    .map(function (location, index) {

                        const buildingCount =
                            Array.isArray(location.buildings)
                                ? location.buildings.length
                                : 0;

                        return `
                            <article
                                class="location-card"
                                onclick="openLocation(${Number(location.id)})"
                            >

                                <div class="location-number">
                                    ${index + 1}
                                </div>

                                <h3>
                                    ${escapeHtml(location.name)}
                                </h3>

                                <p>
                                    ${escapeHtml(
                                        location.description ||
                                        'Lokasi kampus UINSSC'
                                    )}
                                </p>

                                <div class="location-card-footer">

                                    <span>
                                        🏢 ${buildingCount} Gedung
                                    </span>

                                    <span>
                                        Lihat Denah →
                                    </span>

                                </div>

                            </article>
                        `;
                    })
                    .join('');
        }


        function showLocations()
        {
            currentLocation = null;
            currentBuilding = null;
            currentFloor = null;
            currentRoom = null;

            renderLocations();

            showView('locations-view');

            closeSearchResults();
        }


        /*
        |--------------------------------------------------------------------------
        | DENAH LOKASI KAMPUS
        |--------------------------------------------------------------------------
        */

        function openLocation(locationId)
        {
            const location =
                findLocationById(locationId);

            if (!location) {
                return;
            }

            currentLocation = location;
            currentBuilding = null;
            currentFloor = null;
            currentRoom = null;

            renderCampusView();

            showView('campus-view');

            closeSearchResults();
        }


        function renderCampusView()
        {
            if (!currentLocation) {
                return;
            }


            document.getElementById('campus-title')
                .textContent =
                    currentLocation.name || 'Denah Lokasi Kampus';


            document.getElementById('campus-description')
                .textContent =
                    currentLocation.description ||
                    'Klik gedung atau titik navigasi pada denah kampus.';


            document.getElementById('campus-breadcrumb')
                .innerHTML = `
                    <button
                        type="button"
                        onclick="showLocations()"
                    >
                        Semua Lokasi
                    </button>

                    <span class="breadcrumb-separator">
                        /
                    </span>

                    <span>
                        ${escapeHtml(currentLocation.name)}
                    </span>
                `;


            renderCampusMap();
        }


        function renderCampusMap()
        {
            if (!campusMap || !currentLocation) {
                return;
            }


            const buildings =
                Array.isArray(currentLocation.buildings)
                    ? currentLocation.buildings
                    : [];


            const navigationPoints =
                Array.isArray(currentLocation.navigation_points)
                    ? currentLocation.navigation_points
                    : [];


            const navigationPaths =
                Array.isArray(currentLocation.navigation_paths)
                    ? currentLocation.navigation_paths
                    : [];


            if (
                buildings.length === 0 &&
                navigationPoints.length === 0
            ) {

                campusMap.classList.add('empty');

                campusMap.innerHTML = `
                    <div>
                        Denah kampus belum memiliki objek.
                    </div>
                `;

                return;
            }


            campusMap.classList.remove('empty');


            let html = '';


            /*
            |--------------------------------------------------------------------------
            | BUILDINGS
            |--------------------------------------------------------------------------
            */

            buildings.forEach(function (building) {

                const x =
                    Number(building.position_x || 0);

                const y =
                    Number(building.position_y || 0);

                const width =
                    Number(building.width || 120);

                const height =
                    Number(building.height || 80);


                html += `
                    <div
                        class="public-building"
                        data-building-id="${Number(building.id)}"
                        style="
                            left: ${(x / 1000) * 100}%;
                            top: ${(y / 600) * 100}%;
                            width: ${(width / 1000) * 100}%;
                            height: ${(height / 600) * 100}%;
                        "
                        onclick="event.stopPropagation(); openBuilding(${Number(building.id)})"
                        title="${escapeAttribute(building.name)}"
                    >
                        ${escapeHtml(building.name)}
                    </div>
                `;
            });


            /*
            |--------------------------------------------------------------------------
            | SVG PATH
            |--------------------------------------------------------------------------
            */

            if (navigationPaths.length > 0) {

                html += `
                    <div class="navigation-layer">

                        <svg
                            class="navigation-paths"
                            viewBox="0 0 1000 600"
                            preserveAspectRatio="none"
                        >
                `;


                navigationPaths.forEach(function (path) {

                    const from =
                        findNavigationPoint(
                            navigationPoints,
                            path.from_point_id
                        );

                    const to =
                        findNavigationPoint(
                            navigationPoints,
                            path.to_point_id
                        );


                    if (!from || !to) {
                        return;
                    }


                    html += `
                        <line
                            class="navigation-path"
                            x1="${Number(from.position_x || 0)}"
                            y1="${Number(from.position_y || 0)}"
                            x2="${Number(to.position_x || 0)}"
                            y2="${Number(to.position_y || 0)}"
                        />
                    `;
                });


                html += `
                        </svg>
                    </div>
                `;
            }


            /*
            |--------------------------------------------------------------------------
            | NAVIGATION POINTS
            |--------------------------------------------------------------------------
            */

            navigationPoints.forEach(function (point) {

                const x =
                    Number(point.position_x || 0);

                const y =
                    Number(point.position_y || 0);


                const icon =
                    getNavigationPointIcon(point.type);


                html += `
                    <div
                        class="
                            navigation-point
                            type-${escapeAttribute(point.type)}
                        "
                        style="
                            left: ${(x / 1000) * 100}%;
                            top: ${(y / 600) * 100}%;
                        "
                        title="${escapeAttribute(point.name)}"
                        onclick="event.stopPropagation(); openNavigationPoint(${Number(point.id)})"
                    >

                        ${icon}

                        <span class="navigation-point-label">
                            ${escapeHtml(point.name)}
                        </span>

                    </div>
                `;
            });


            campusMap.innerHTML = html;
        }


        function findNavigationPoint(points, id)
        {
            return points.find(function (point) {
                return Number(point.id) === Number(id);
            }) || null;
        }


        function getNavigationPointIcon(type)
        {
            if (type === 'campus_entrance') {
                return '↪';
            }

            if (type === 'campus_exit') {
                return '↩';
            }

            if (type === 'building_entrance') {
                return '🚪';
            }

            if (type === 'junction') {
                return '+';
            }

            return '•';
        }


        function resetCampusSelection()
        {
            document
                .querySelectorAll('.public-building')
                .forEach(function (item) {
                    item.classList.remove('selected');
                });
        }


        /*
        |--------------------------------------------------------------------------
        | TITIK NAVIGASI / PREVIEW PANORAMA
        |--------------------------------------------------------------------------
        */

        function openNavigationPoint(pointId)
        {
            if (!currentLocation) {
                return;
            }


            const points =
                Array.isArray(currentLocation.navigation_points)
                    ? currentLocation.navigation_points
                    : [];


            const point =
                points.find(function (item) {
                    return Number(item.id) === Number(pointId);
                });


            if (!point) {
                return;
            }

            const panorama =
                point.panorama ||
                point.image ||
                point.photo ||
                null;

            if (panorama) {
                openMediaPreview(imageUrl(panorama), point.name || 'Preview Titik');
            } else {
                document.getElementById('point-modal-title').textContent = point.name || 'Preview Titik';
                document.getElementById('point-modal-description').textContent = getNavigationPointTypeName(point.type);

                const container = document.getElementById('point-preview-content');
                container.innerHTML = `
                    <div class="point-preview-placeholder">
                        <div style="font-size:42px;margin-bottom:12px;">📍</div>
                        <strong>${escapeHtml(point.name)}</strong>
                        <p>${escapeHtml(getNavigationPointTypeName(point.type))}</p>
                        <p>Panorama titik ini belum tersedia.</p>
                    </div>
                `;

                document.getElementById('point-modal').classList.add('active');
            }
        }


        function getNavigationPointTypeName(type)
        {
            if (type === 'campus_entrance') {
                return 'Pintu Masuk Kampus';
            }

            if (type === 'campus_exit') {
                return 'Pintu Keluar Kampus';
            }

            if (type === 'building_entrance') {
                return 'Pintu Masuk Gedung';
            }

            if (type === 'junction') {
                return 'Titik / Persimpangan';
            }

            return 'Titik Navigasi';
        }


        function closePointModal()
        {
            if (pannellumViewer) {

                try {
                    pannellumViewer.destroy();
                } catch (error) {
                    console.warn(
                        'Gagal menghancurkan Pannellum:',
                        error
                    );
                }

                pannellumViewer = null;
            }


            const container =
                document.getElementById(
                    'point-preview-content'
                );


            if (container) {
                container.innerHTML = '';
            }


            document
                .getElementById('point-modal')
                .classList.remove('active');
        }


        /*
        |--------------------------------------------------------------------------
        | DETAIL GEDUNG
        |--------------------------------------------------------------------------
        */

        function openBuilding(buildingId)
        {
            if (!currentLocation) {
                return;
            }


            const building =
                findBuildingById(
                    currentLocation,
                    buildingId
                );


            if (!building) {
                return;
            }


            currentBuilding = building;
            currentFloor = null;
            currentRoom = null;


            renderBuildingView();

            showView('building-view');

            closeSearchResults();
        }


        function renderBuildingView()
        {
            if (!currentLocation || !currentBuilding) {
                return;
            }


            document.getElementById('building-title')
                .textContent =
                    currentBuilding.name ||
                    'Detail Gedung';


            document.getElementById('building-subtitle')
                .textContent =
                    currentBuilding.code
                        ? 'Kode: ' + currentBuilding.code
                        : 'Informasi gedung';


            document.getElementById('building-breadcrumb')
                .innerHTML = `
                    <button
                        type="button"
                        onclick="showLocations()"
                    >
                        Semua Lokasi
                    </button>

                    <span class="breadcrumb-separator">/</span>

                    <button
                        type="button"
                        onclick="backToCampus()"
                    >
                        ${escapeHtml(currentLocation.name)}
                    </button>

                    <span class="breadcrumb-separator">/</span>

                    <span>
                        ${escapeHtml(currentBuilding.name)}
                    </span>
                `;


            const floors =
                getBuildingFloors(currentBuilding);


            const image =
                imageUrl(currentBuilding.image);


            const panorama =
                imageUrl(currentBuilding.panorama);


            let imageHtml = `
                <div class="no-image">
                    Foto gedung belum tersedia.
                </div>
            `;


            if (image) {

                imageHtml = `
                    <img
                        class="building-image"
                        src="${escapeAttribute(image)}"
                        alt="${escapeAttribute(currentBuilding.name)}"
                    >
                `;
            }


            let floorHtml = '';


            if (floors.length === 0) {

                floorHtml = `
                    <div class="panel">

                        <h3>
                            Belum ada lantai
                        </h3>

                        <p>
                            Data lantai gedung ini belum tersedia.
                        </p>

                    </div>
                `;

            } else {

                floorHtml = `
                    <div class="floor-grid">

                        ${floors.map(function (floor) {

                            const roomCount =
                                getFloorRooms(floor).length;


                            return `
                                <div
                                    class="floor-card"
                                    onclick="openFloor(${Number(floor.id)})"
                                >

                                    <div class="floor-number">
                                        ${escapeHtml(
                                            floor.floor_number ??
                                            ''
                                        )}
                                    </div>

                                    <h4>
                                        ${escapeHtml(
                                            floor.name ||
                                            'Lantai ' +
                                            (floor.floor_number ?? '')
                                        )}
                                    </h4>

                                    <p>
                                        ${roomCount} ruangan
                                    </p>

                                </div>
                            `;

                        }).join('')}

                    </div>
                `;
            }


            let panoramaButton = '';


            if (panorama) {

                panoramaButton = `
                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="openMediaPreview(
                            '${escapeAttribute(panorama)}',
                            '${escapeAttribute(currentBuilding.name)}'
                        )"
                    >
                        🌀 Lihat Panorama 360° Gedung
                    </button>
                `;
            }


            document.getElementById('building-content')
                .innerHTML = `

                    <div class="panel">

                        ${imageHtml}

                        <div style="margin-top:16px;">

                            <h3>
                                ${escapeHtml(
                                    currentBuilding.name
                                )}
                            </h3>

                            <p style="color:#6b7280;line-height:1.6;">
                                ${escapeHtml(
                                    currentBuilding.description ||
                                    'Tidak ada deskripsi gedung.'
                                )}
                            </p>

                            <div
                                style="
                                    display:flex;
                                    flex-wrap:wrap;
                                    gap:8px;
                                    margin-top:14px;
                                "
                            >

                                ${panoramaButton}

                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    onclick="startNavigationFromBuilding()"
                                >
                                    🧭 Berarah ke Gedung
                                </button>

                            </div>

                        </div>

                    </div>


                    <div class="panel">

                        <h3>
                            Lantai Gedung
                        </h3>

                        ${floorHtml}

                    </div>
                `;
        }


        function backToCampus()
        {
            if (!currentLocation) {
                showLocations();
                return;
            }

            renderCampusView();

            showView('campus-view');
        }


        /*
        |--------------------------------------------------------------------------
        | DETAIL LANTAI
        |--------------------------------------------------------------------------
        */

        function openFloor(floorId)
        {
            if (!currentBuilding) {
                return;
            }


            const floor =
                findFloorById(
                    currentBuilding,
                    floorId
                );


            if (!floor) {
                return;
            }


            currentFloor = floor;
            currentRoom = null;


            renderFloorView();

            showView('floor-view');

            closeSearchResults();
        }


        function renderFloorView()
        {
            if (
                !currentLocation ||
                !currentBuilding ||
                !currentFloor
            ) {
                return;
            }


            const rooms =
                getFloorRooms(currentFloor);


            document.getElementById('floor-title')
                .textContent =
                    currentFloor.name ||
                    'Lantai ' +
                    (currentFloor.floor_number ?? '');


            document.getElementById('floor-subtitle')
                .textContent =
                    currentBuilding.name +
                    ' • ' +
                    currentLocation.name;


            document.getElementById('floor-breadcrumb')
                .innerHTML = `

                    <button
                        type="button"
                        onclick="showLocations()"
                    >
                        Semua Lokasi
                    </button>

                    <span class="breadcrumb-separator">
                        /
                    </span>

                    <button
                        type="button"
                        onclick="backToCampus()"
                    >
                        ${escapeHtml(
                            currentLocation.name
                        )}
                    </button>

                    <span class="breadcrumb-separator">
                        /
                    </span>

                    <button
                        type="button"
                        onclick="backToBuilding()"
                    >
                        ${escapeHtml(
                            currentBuilding.name
                        )}
                    </button>

                    <span class="breadcrumb-separator">
                        /
                    </span>

                    <span>
                        ${escapeHtml(
                            currentFloor.name ||
                            'Lantai ' +
                            (currentFloor.floor_number ?? '')
                        )}
                    </span>

                `;


            const floorPanorama = imageUrl(currentFloor.panorama);
            const floorToolbarActions = document.getElementById('floor-toolbar-actions');

            if (floorPanorama) {
                floorToolbarActions.innerHTML = `
                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="openMediaPreview(
                            '${escapeAttribute(floorPanorama)}',
                            '${escapeAttribute(
                                currentFloor.name ||
                                'Panorama Lantai'
                            )}'
                        )"
                    >
                        🌀 Lihat Panorama 360° Lantai
                    </button>
                `;
            } else {
                floorToolbarActions.innerHTML = '';
            }

            renderFloorMap(rooms);
        }


        function renderFloorMap(rooms)
        {
            if (!floorMap) {
                return;
            }


            if (rooms.length === 0) {

                floorMap.innerHTML = `
                    <div
                        style="
                            position:absolute;
                            inset:0;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:#6b7280;
                        "
                    >
                        Belum ada ruangan pada lantai ini.
                    </div>
                `;

                return;
            }


            floorMap.innerHTML =
                rooms
                    .map(function (room) {

                        const x =
                            Number(room.position_x || 0);

                        const y =
                            Number(room.position_y || 0);

                        const width =
                            Number(room.width || 100);

                        const height =
                            Number(room.height || 70);


                        return `
                            <div
                                id="public-room-${Number(room.id)}"
                                class="public-room"
                                style="
                                    left: ${(x / 1000) * 100}%;
                                    top: ${(y / 600) * 100}%;
                                    width: ${(width / 1000) * 100}%;
                                    height: ${(height / 600) * 100}%;
                                "
                                onclick="openRoom(${Number(room.id)})"
                                title="${escapeAttribute(
                                    room.name ||
                                    room.room_number ||
                                    ''
                                )}"
                            >

                                <div class="room-number">
                                    ${escapeHtml(room.room_number || '-')}
                                </div>
                                <div class="room-name">
                                    ${escapeHtml(room.name || 'Ruangan')}
                                </div>

                            </div>
                        `;

                    })
                    .join('');
        }


        function backToBuilding()
        {
            if (!currentBuilding) {
                showLocations();
                return;
            }

            renderBuildingView();

            showView('building-view');
        }


        /*
        |--------------------------------------------------------------------------
        | DETAIL RUANGAN
        |--------------------------------------------------------------------------
        */

        function openRoom(roomId)
        {
            if (!currentFloor) {
                return;
            }


            const room =
                findRoomById(
                    currentFloor,
                    roomId
                );


            if (!room) {
                return;
            }


            currentRoom = room;


            renderRoomView();

            showView('room-view');

            closeSearchResults();
        }

function renderRoomView()
        {
            if (
                !currentLocation ||
                !currentBuilding ||
                !currentFloor ||
                !currentRoom
            ) {
                return;
            }

            const room = currentRoom;

            const title =
                room.name ||
                room.room_number ||
                'Ruangan';

            document.getElementById('room-title').textContent = title;

            document.getElementById('room-subtitle').textContent =
                currentBuilding.name +
                ' • ' +
                (
                    currentFloor.name ||
                    'Lantai ' + (currentFloor.floor_number ?? '')
                );

            document.getElementById('room-breadcrumb').innerHTML = `
                <button type="button" onclick="showLocations()">Semua Lokasi</button>
                <span class="breadcrumb-separator">/</span>
                <button type="button" onclick="backToCampus()">${escapeHtml(currentLocation.name)}</button>
                <span class="breadcrumb-separator">/</span>
                <button type="button" onclick="backToBuilding()">${escapeHtml(currentBuilding.name)}</button>
                <span class="breadcrumb-separator">/</span>
                <button type="button" onclick="backToFloor()">${escapeHtml(currentFloor.name || 'Lantai ' + (currentFloor.floor_number ?? ''))}</button>
                <span class="breadcrumb-separator">/</span>
                <span>${escapeHtml(title)}</span>
            `;

            /*
            |--------------------------------------------------------------------------
            | 1. AMBIL DATA RELASI SESUAI STRUKTUR ADMIN (images & panoramas)
            |--------------------------------------------------------------------------
            */
            const imagesList = Array.isArray(room.images) ? room.images :
                               (Array.isArray(room.room_images) ? room.room_images :
                               (Array.isArray(room.roomImages) ? room.roomImages : []));

            const panoramasList = Array.isArray(room.panoramas) ? room.panoramas :
                                  (Array.isArray(room.room_panoramas) ? room.room_panoramas :
                                  (Array.isArray(room.roomPanoramas) ? room.roomPanoramas : []));

            /*
            |--------------------------------------------------------------------------
            | 2. FOTO TAMPAK DEPAN PINTU (MENGGUNAKAN FOTO PERTAMA DARI GALERI)
            |--------------------------------------------------------------------------
            */
            let mainImage = room.image || room.photo || null;
            let usedFirstImageAsMain = false;

            if (!mainImage && imagesList.length > 0) {
                mainImage = imagesList[0].image || imagesList[0].path || null;
                usedFirstImageAsMain = true;
            }

            const mainImageUrl = imageUrl(mainImage);

            let mainImageHtml = `
                <div class="no-image">
                    Foto depan ruangan belum tersedia.
                </div>
            `;

            if (mainImageUrl) {
                mainImageHtml = `
                    <div style="position: relative;">
                        <img
                            class="room-main-image"
                            src="${escapeAttribute(mainImageUrl)}"
                            alt="${escapeAttribute(title)}"
                        >
                        <span style="position: absolute; bottom: 10px; left: 10px; background: rgba(0,0,0,0.65); color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: bold;">
                            📷 Tampak Depan Pintu
                        </span>
                    </div>
                `;
            }

            // Foto Galeri Tambahan (jika ada lebih dari 1 foto), TANPA teks caption tulisan "tul"
            let mediaHtml = '';
            const extraImages = usedFirstImageAsMain ? imagesList.slice(1) : imagesList;

            if (extraImages.length > 0) {
                mediaHtml = `
                    <div class="room-media-grid" style="margin-top: 14px;">
                        ${extraImages.map(function (media) {
                            const url = imageUrl(media.image || media.path);
                            if (!url) return '';

                            return `
                                <div class="room-media-item">
                                    <img
                                        src="${escapeAttribute(url)}"
                                        alt="${escapeAttribute(title)}"
                                    >
                                </div>
                            `;
                        }).join('')}
                    </div>
                `;
            }

            /*
            |--------------------------------------------------------------------------
            | 3. PANORAMA 360° DALAM RUANGAN (MENGGUNAKAN HASMANY PANORAMAS ADMIN)
            |--------------------------------------------------------------------------
            */
            let panoramaUrl = null;

            if (panoramasList.length > 0) {
                panoramaUrl = imageUrl(panoramasList[0].panorama || panoramasList[0].path);
            } else if (room.panorama) {
                panoramaUrl = imageUrl(room.panorama);
            }

            let panoramaCardHtml = '';
            let roomPanoramaBtn = '';

            if (panoramaUrl) {
                panoramaCardHtml = `
                    <div style="margin-top: 18px; padding: 16px; background: #e6fffa; border: 1px solid #99d8cf; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                        <div>
                            <strong style="color: #0f766e; display: block; font-size: 14px;">🌀 Panorama 360° Dalam Ruangan</strong>
                            <span style="color: #4b5563; font-size: 12px;">Lihat tampilan visual interaktif bagian dalam ruangan ini.</span>
                        </div>
                        <button
                            type="button"
                            class="btn btn-primary"
                            onclick="openMediaPreview(
                                '${escapeAttribute(panoramaUrl)}',
                                '${escapeAttribute(title + ' (Dalam Ruangan)')}'
                            )"
                        >
                            Buka 360°
                        </button>
                    </div>
                `;

                roomPanoramaBtn = `
                    <button
                        type="button"
                        class="btn btn-secondary"
                        onclick="openMediaPreview(
                            '${escapeAttribute(panoramaUrl)}',
                            '${escapeAttribute(title + ' (Dalam Ruangan)')}'
                        )"
                    >
                        🌀 Panorama 360°
                    </button>
                `;
            }

            /*
            |--------------------------------------------------------------------------
            | 4. DESKRIPSI RUANGAN (Sembunyikan jika bernilai "tul" atau default)
            |--------------------------------------------------------------------------
            */
            let descriptionHtml = '';
            if (room.description && room.description.trim().toLowerCase() !== 'tul' && room.description.trim() !== '') {
                descriptionHtml = `
                    <div class="room-description" style="margin-top: 16px;">
                        ${escapeHtml(room.description)}
                    </div>
                `;
            }

            document.getElementById('room-content').innerHTML = `
                <div class="panel">
                    <h3>Foto & Visual Ruangan</h3>
                    
                    ${mainImageHtml}

                    ${panoramaCardHtml}

                    ${mediaHtml}

                    ${descriptionHtml}
                </div>

                <div>
                    <div class="panel">
                        <h3>Informasi Ruangan</h3>

                        <div class="detail-list">
                            <div class="detail-row">
                                <span>Nomor Ruangan</span>
                                <strong>${escapeHtml(room.room_number || '-')}</strong>
                            </div>

                            <div class="detail-row">
                                <span>Nama Ruangan</span>
                                <strong>${escapeHtml(room.name || '-')}</strong>
                            </div>

                            <div class="detail-row">
                                <span>Lokasi</span>
                                <strong>${escapeHtml(currentLocation.name)}</strong>
                            </div>

                            <div class="detail-row">
                                <span>Gedung</span>
                                <strong>${escapeHtml(currentBuilding.name)}</strong>
                            </div>

                            <div class="detail-row">
                                <span>Lantai</span>
                                <strong>${escapeHtml(currentFloor.name || 'Lantai ' + (currentFloor.floor_number ?? ''))}</strong>
                            </div>

                            <div class="detail-row">
                                <span>Kapasitas</span>
                                <strong>${room.capacity ? escapeHtml(room.capacity) + ' orang' : '-'}</strong>
                            </div>

                            <div class="detail-row">
                                <span>Fasilitas</span>
                                <strong>${escapeHtml(formatFacilities(room.facilities))}</strong>
                            </div>
                        </div>

                        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:16px;">
                            <button
                                type="button"
                                class="btn btn-light"
                                onclick="backToFloor()"
                            >
                                ← Denah Lantai
                            </button>

                            ${roomPanoramaBtn}

                            <button
                                type="button"
                                class="btn btn-primary"
                                onclick="startNavigationFromRoom()"
                            >
                                🧭 Berarah ke Sini
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }
        

        function backToFloor()
        {
            if (!currentFloor) {
                showLocations();
                return;
            }

            renderFloorView();

            showView('floor-view');
        }


        /*
        |--------------------------------------------------------------------------
        | MEDIA PREVIEW (PANNELLUM 360°)
        |--------------------------------------------------------------------------
        */

        function openMediaPreview(url, title)
        {
            const modal =
                document.getElementById('point-modal');

            const titleElement =
                document.getElementById('point-modal-title');

            const descriptionElement =
                document.getElementById('point-modal-description');

            const container =
                document.getElementById('point-preview-content');


            if (!url) {

                container.innerHTML = `
                    <div class="point-preview-placeholder">

                        <div
                            style="
                                font-size:42px;
                                margin-bottom:12px;
                            "
                        >
                            🌀
                        </div>

                        <strong>
                            Panorama tidak tersedia
                        </strong>

                        <p>
                            File panorama belum tersedia.
                        </p>

                    </div>
                `;

                modal.classList.add('active');

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | HANCURKAN VIEWER SEBELUMNYA
            |--------------------------------------------------------------------------
            */

            if (pannellumViewer) {

                try {
                    pannellumViewer.destroy();
                } catch (error) {
                    console.warn(
                        'Gagal menghancurkan viewer sebelumnya:',
                        error
                    );
                }

                pannellumViewer = null;
            }


            /*
            |--------------------------------------------------------------------------
            | JUDUL MODAL
            |--------------------------------------------------------------------------
            */

            titleElement.textContent =
                title || 'Panorama 360°';

            descriptionElement.textContent =
                'Geser untuk melihat sekeliling';


            /*
            |--------------------------------------------------------------------------
            | BUAT CONTAINER PANNELLUM
            |--------------------------------------------------------------------------
            */

            container.innerHTML = `
                <div id="pannellum-viewer"></div>
            `;


            modal.classList.add('active');


            /*
            |--------------------------------------------------------------------------
            | INISIALISASI PANNELLUM
            |--------------------------------------------------------------------------
            */

            setTimeout(function () {

                const viewerElement =
                    document.getElementById(
                        'pannellum-viewer'
                    );


                if (!viewerElement) {
                    return;
                }


                try {

                    pannellumViewer =
                        pannellum.viewer(
                            'pannellum-viewer',
                            {
                                type: 'equirectangular',

                                panorama: url,

                                autoLoad: true,

                                showControls: true,

                                showFullscreenCtrl: true,

                                showZoomCtrl: true,

                                mouseZoom: true,

                                draggable: true,

                                compass: true,

                                hfov: 100,

                                minHfov: 40,

                                maxHfov: 120,

                                pitch: 0,

                                yaw: 0
                            }
                        );

                } catch (error) {

                    console.error(
                        'Pannellum gagal dimuat:',
                        error
                    );


                    container.innerHTML = `
                        <div class="point-preview-placeholder">

                            <div
                                style="
                                    font-size:42px;
                                    margin-bottom:12px;
                                "
                            >
                                ⚠️
                            </div>

                            <strong>
                                Panorama gagal dimuat
                            </strong>

                            <p>
                                Periksa kembali file panorama.
                            </p>

                        </div>
                    `;
                }

            }, 100);
        }


        /*
        |--------------------------------------------------------------------------
        | ROOM MODAL
        |--------------------------------------------------------------------------
        */

        function closeRoomModal()
        {
            document
                .getElementById('room-modal')
                .classList.remove('active');
        }


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        let searchTimer = null;


        searchInput.addEventListener(
            'input',
            function () {

                const keyword =
                    this.value.trim();


                clearTimeout(searchTimer);


                if (keyword.length < 2) {

                    closeSearchResults();

                    return;
                }


                searchTimer =
                    setTimeout(function () {

                        performSearch(keyword);

                    }, 250);
            }
        );


        async function performSearch(keyword)
        {
            try {

                searchResults.classList.add('active');


                searchResults.innerHTML = `
                    <div class="search-empty">
                        Mencari...
                    </div>
                `;


                const response =
                    await fetch(
                        SEARCH_URL +
                        '?q=' +
                        encodeURIComponent(keyword),
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {
                    throw new Error(
                        data.message ||
                        'Pencarian gagal.'
                    );
                }


                renderSearchResults(
                    Array.isArray(data.data)
                        ? data.data
                        : []
                );

            } catch (error) {

                console.error(error);


                searchResults.innerHTML = `
                    <div class="search-empty">
                        ${escapeHtml(
                            error.message ||
                            'Pencarian gagal.'
                        )}
                    </div>
                `;
            }
        }


        function renderSearchResults(results)
        {
            if (!results.length) {

                searchResults.innerHTML = `
                    <div class="search-empty">
                        Data gedung atau ruangan tidak ditemukan.
                    </div>
                `;

                return;
            }


            searchResults.innerHTML =
                results.map(function (item) {

                    const isRoom =
                        item.type === 'room';


                    const typeName =
                        isRoom
                            ? 'RUANGAN'
                            : 'GEDUNG';


                    let information = '';


                    if (isRoom) {

                        information = [
                            item.location_name,
                            item.building_name,
                            item.floor_name
                        ]
                            .filter(Boolean)
                            .map(escapeHtml)
                            .join(' • ');

                    } else {

                        information =
                            escapeHtml(
                                item.location_name || ''
                            );
                    }


                    return `
                        <div class="search-result">

                            <div class="search-result-type">
                                ${typeName}
                            </div>

                            <div class="search-result-name">
                                ${escapeHtml(
                                    item.name || ''
                                )}
                            </div>

                            <div class="search-result-info">
                                ${information}
                            </div>

                            <div class="search-result-actions">

                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    onclick="
                                        previewSearchTarget(
                                            '${escapeAttribute(item.type)}',
                                            ${Number(item.id)}
                                        )
                                    "
                                >
                                    👁 Preview Denah
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    onclick="
                                        startNavigation(
                                            '${escapeAttribute(item.type)}',
                                            ${Number(item.id)}
                                        )
                                    "
                                >
                                    🧭 Berarah ke Sini
                                </button>

                            </div>

                        </div>
                    `;

                }).join('');
        }


        function closeSearchResults()
        {
            searchResults.classList.remove('active');
        }


        document.addEventListener(
            'click',
            function (event) {

                if (
                    !event.target.closest('.search-area')
                ) {
                    closeSearchResults();
                }

            }
        );


        /*
        |--------------------------------------------------------------------------
        | PREVIEW HASIL PENCARIAN
        |--------------------------------------------------------------------------
        |
        | Tidak meminta GPS.
        |
        */

        async function previewSearchTarget(type, id)
        {
            try {

                closeSearchResults();


                const response =
                    await fetch(
                        PREVIEW_URL +
                        '?type=' +
                        encodeURIComponent(type) +
                        '&id=' +
                        encodeURIComponent(id),
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'Preview tidak dapat dibuka.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | ROOM
                |--------------------------------------------------------------------------
                */

                if (type === 'room') {

                    openPreviewRoomResult(data);

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | BUILDING
                |--------------------------------------------------------------------------
                */

                openPreviewBuildingResult(data);

            } catch (error) {

                console.error(error);

                alert(
                    error.message ||
                    'Preview gagal dibuka.'
                );
            }
        }


        function openPreviewBuildingResult(data)
        {
            const locationId =
                data.location?.id;


            const buildingId =
                data.building?.id;


            const location =
                findLocationById(locationId);


            if (!location) {
                return;
            }


            currentLocation = location;


            const building =
                findBuildingById(
                    location,
                    buildingId
                );


            if (!building) {

                openLocation(locationId);

                return;
            }


            currentBuilding = building;


            renderBuildingView();

            showView('building-view');
        }


        function openPreviewRoomResult(data)
        {
            const locationId =
                data.location?.id;


            const buildingId =
                data.building?.id;


            const floorId =
                data.floor?.id;


            const roomId =
                data.room?.id;


            const location =
                findLocationById(locationId);


            if (!location) {
                return;
            }


            const building =
                findBuildingById(
                    location,
                    buildingId
                );


            if (!building) {
                openLocation(locationId);
                return;
            }


            const floor =
                findFloorById(
                    building,
                    floorId
                );


            if (!floor) {
                openBuilding(buildingId);
                return;
            }


            const room =
                findRoomById(
                    floor,
                    roomId
                );


            currentLocation = location;
            currentBuilding = building;
            currentFloor = floor;
            currentRoom = room;


            /*
            |--------------------------------------------------------------------------
            | Jika room tidak ditemukan pada campusData,
            | gunakan data API sebagai fallback.
            |--------------------------------------------------------------------------
            */

            if (!currentRoom && data.room) {

                currentRoom = {
                    ...data.room
                };
            }


            renderFloorView();

            showView('floor-view');


            setTimeout(function () {

                highlightRoom(
                    roomId
                );

            }, 100);
        }


        function highlightRoom(roomId)
        {
            document
                .querySelectorAll('.public-room')
                .forEach(function (roomElement) {

                    roomElement.classList.remove('target');

                });


            const target =
                document.getElementById(
                    'public-room-' +
                    Number(roomId)
                );


            if (!target) {
                return;
            }


            target.classList.add('target');


            target.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
                inline: 'center'
            });
        }


        /*
        |--------------------------------------------------------------------------
        | NAVIGATION
        |--------------------------------------------------------------------------
        */

        async function startNavigation(type, id)
        {
            try {

                closeSearchResults();


                const response =
                    await fetch(
                        NAVIGATE_URL +
                        '?type=' +
                        encodeURIComponent(type) +
                        '&id=' +
                        encodeURIComponent(id),
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        'Target navigasi tidak ditemukan.'
                    );
                }


                selectedTarget = data;


                window.siberMapTarget =
                    data;


                localStorage.setItem(
                    'sibermap_target',
                    JSON.stringify(data)
                );


                showView('navigation-view');


                showNavigationLoading();


                requestUserLocation(data);

            } catch (error) {

                console.error(error);

                showView('navigation-view');

                document.getElementById(
                    'navigation-content'
                ).innerHTML = `

                    <div class="status-box status-error">

                        ${escapeHtml(
                            error.message ||
                            'Terjadi kesalahan saat menyiapkan navigasi.'
                        )}

                    </div>

                `;
            }
        }


        function startNavigationFromRoom()
        {
            if (!currentRoom) {
                return;
            }

            startNavigation(
                'room',
                currentRoom.id
            );
        }


        function startNavigationFromBuilding()
        {
            if (!currentBuilding) {
                return;
            }

            startNavigation(
                'building',
                currentBuilding.id
            );
        }


        function showNavigationLoading()
        {
            document.getElementById(
                'navigation-content'
            ).innerHTML = `

                <div class="status-box status-info">

                    📍 Meminta izin lokasi perangkat...

                    <br>

                    SiberMap menggunakan GPS untuk
                    memeriksa lokasi kampus.

                </div>

            `;
        }


        /*
        |--------------------------------------------------------------------------
        | GPS
        |--------------------------------------------------------------------------
        */

        function requestUserLocation(target)
        {
            if (!navigator.geolocation) {

                showNavigationError(
                    'Browser ini tidak mendukung GPS.'
                );

                return;
            }


            navigator.geolocation.getCurrentPosition(

                function (position) {

                    const latitude =
                        position.coords.latitude;


                    const longitude =
                        position.coords.longitude;


                    determineUserCampus(
                        latitude,
                        longitude,
                        target
                    );

                },

                function (error) {

                    let message =
                        'Lokasi perangkat tidak dapat diperoleh.';


                    if (error.code === 1) {

                        message =
                            'Izin lokasi ditolak. Silakan izinkan akses lokasi pada browser.';

                    } else if (error.code === 2) {

                        message =
                            'Lokasi perangkat tidak tersedia.';

                    } else if (error.code === 3) {

                        message =
                            'Permintaan lokasi terlalu lama.';
                    }


                    showNavigationError(message);

                },

                {
                    enableHighAccuracy: true,

                    timeout: 15000,

                    maximumAge: 30000
                }
            );
        }


        function determineUserCampus(
            latitude,
            longitude,
            target
        )
        {
            let nearestCampus = null;

            let nearestDistance = Infinity;


            campusData.forEach(function (campus) {

                if (
                    campus.latitude === null ||
                    campus.longitude === null
                ) {
                    return;
                }


                const distance =
                    calculateDistanceMeters(
                        latitude,
                        longitude,
                        Number(campus.latitude),
                        Number(campus.longitude)
                    );


                if (distance < nearestDistance) {

                    nearestDistance =
                        distance;

                    nearestCampus =
                        campus;
                }

            });


            if (!nearestCampus) {

                showNavigationError(
                    'Data koordinat kampus belum tersedia.'
                );

                return;
            }


            currentNavigationCampus =
                nearestCampus;


            const targetLocationId =
                Number(
                    target.location?.id
                );


            const targetCampus =
                findLocationById(
                    targetLocationId
                );


            if (!targetCampus) {

                showNavigationError(
                    'Lokasi kampus tujuan tidak ditemukan.'
                );

                return;
            }


            const targetDistance =
                calculateDistanceMeters(
                    latitude,
                    longitude,
                    Number(targetCampus.latitude),
                    Number(targetCampus.longitude)
                );


            const targetRadius =
                Number(
                    targetCampus.radius || 0
                );


            const isInsideTargetCampus =
                targetDistance <= targetRadius;


            if (isInsideTargetCampus) {

                showInsideTargetCampus(
                    targetCampus,
                    target
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | User berada di kampus lain
            |--------------------------------------------------------------------------
            */

            const insideAnotherCampus =
                nearestDistance <=
                Number(nearestCampus.radius || 0);


            if (insideAnotherCampus) {

                showDifferentCampus(
                    target,
                    nearestCampus
                );

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | User di luar semua kampus
            |--------------------------------------------------------------------------
            */

            showOutsideCampus(
                target,
                targetCampus
            );
        }


        function calculateDistanceMeters(
            lat1,
            lon1,
            lat2,
            lon2
        )
        {
            const earthRadius = 6371000;


            const dLat =
                toRadians(lat2 - lat1);


            const dLon =
                toRadians(lon2 - lon1);


            const a =
                Math.sin(dLat / 2) *
                Math.sin(dLat / 2) +

                Math.cos(toRadians(lat1)) *
                Math.cos(toRadians(lat2)) *
                Math.sin(dLon / 2) *
                Math.sin(dLon / 2);


            const c =
                2 *
                Math.atan2(
                    Math.sqrt(a),
                    Math.sqrt(1 - a)
                );


            return earthRadius * c;
        }


        function toRadians(value)
        {
            return value *
                Math.PI /
                180;
        }


        /*
        |--------------------------------------------------------------------------
        | USER SUDAH DI KAMPUS TUJUAN
        |--------------------------------------------------------------------------
        */

        function showInsideTargetCampus(
            campus,
            target
        )
        {
            currentNavigationCampus =
                campus;


            const targetBuildingId =
                target.building?.id || '';


            const buildings =
                Array.isArray(campus.buildings)
                    ? campus.buildings
                    : [];


            document.getElementById(
                'navigation-content'
            ).innerHTML = `

                <div class="navigation-panel">

                    <h3>
                        ✅ Anda berada di
                        ${escapeHtml(campus.name)}
                    </h3>

                    <p>
                        GPS berhasil mendeteksi bahwa
                        Anda berada di wilayah kampus tujuan.
                    </p>


                    <div class="start-form">

                        <h3>
                            Tentukan posisi awal Anda
                        </h3>

                        <p>
                            GPS digunakan untuk mengetahui
                            wilayah kampus. Karena GPS tidak
                            dapat menentukan ruangan indoor
                            secara akurat, silakan pilih
                            posisi Anda secara manual.
                        </p>


                        <div class="form-group">

                            <label>
                                Lokasi Kampus
                            </label>

                            <select
                                id="start-campus"
                                class="form-control"
                                disabled
                            >

                                <option
                                    value="${Number(campus.id)}"
                                >
                                    ${escapeHtml(campus.name)}
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label>
                                Gedung Anda Sekarang
                            </label>

                            <select
                                id="start-building"
                                class="form-control"
                            >

                                <option value="">
                                    -- Pilih Gedung --
                                </option>

                                ${buildings.map(function (building) {

                                    return `
                                        <option
                                            value="${Number(building.id)}"
                                            ${
                                                Number(building.id) ===
                                                Number(targetBuildingId)
                                                    ? ''
                                                    : ''
                                            }
                                        >
                                            ${escapeHtml(
                                                building.name
                                            )}
                                        </option>
                                    `;

                                }).join('')}

                            </select>

                        </div>


                        <div class="form-group">

                            <label>
                                Lantai Anda Sekarang
                            </label>

                            <select
                                id="start-floor"
                                class="form-control"
                                disabled
                            >

                                <option value="">
                                    -- Pilih Gedung Dahulu --
                                </option>

                            </select>

                        </div>


                        <div class="form-group">

                            <label>
                                Ruangan Anda Sekarang
                            </label>

                            <select
                                id="start-room"
                                class="form-control"
                                disabled
                            >

                                <option value="">
                                    -- Pilih Lantai Dahulu --
                                </option>

                            </select>

                        </div>


                        <button
                            type="button"
                            class="btn btn-primary"
                            onclick="continueInternalNavigation()"
                        >
                            Lanjutkan Navigasi →
                        </button>

                    </div>

                </div>

            `;


            setupStartLocationForm(
                campus
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FORM POSISI AWAL
        |--------------------------------------------------------------------------
        */

        function setupStartLocationForm(campus)
        {
            const buildingSelect =
                document.getElementById(
                    'start-building'
                );


            const floorSelect =
                document.getElementById(
                    'start-floor'
                );


            const roomSelect =
                document.getElementById(
                    'start-room'
                );


            if (!buildingSelect) {
                return;
            }


            buildingSelect.addEventListener(
                'change',
                function () {

                    const buildingId =
                        Number(this.value);


                    floorSelect.innerHTML = `
                        <option value="">
                            -- Pilih Lantai --
                        </option>
                    `;


                    roomSelect.innerHTML = `
                        <option value="">
                            -- Pilih Lantai Dahulu --
                        </option>
                    `;


                    roomSelect.disabled = true;


                    if (!buildingId) {

                        floorSelect.disabled = true;

                        return;
                    }


                    const building =
                        findBuildingById(
                            campus,
                            buildingId
                        );


                    if (!building) {
                        return;
                    }


                    const floors =
                        getBuildingFloors(
                            building
                        );


                    floors.forEach(
                        function (floor) {

                            floorSelect.innerHTML += `
                                <option
                                    value="${Number(floor.id)}"
                                >
                                    ${escapeHtml(
                                        floor.name ||
                                        'Lantai ' +
                                        (
                                            floor.floor_number ??
                                            ''
                                        )
                                    )}
                                </option>
                            `;
                        }
                    );


                    floorSelect.disabled =
                        floors.length === 0;
                }
            );


            floorSelect.addEventListener(
                'change',
                function () {

                    const buildingId =
                        Number(
                            buildingSelect.value
                        );


                    const floorId =
                        Number(
                            this.value
                        );


                    roomSelect.innerHTML = `
                        <option value="">
                            -- Pilih Ruangan --
                        </option>
                    `;


                    roomSelect.disabled = true;


                    if (
                        !buildingId ||
                        !floorId
                    ) {
                        return;
                    }


                    const building =
                        findBuildingById(
                            campus,
                            buildingId
                        );


                    const floor =
                        findFloorById(
                            building,
                            floorId
                        );


                    if (!floor) {
                        return;
                    }


                    const rooms =
                        getFloorRooms(
                            floor
                        );


                    rooms.forEach(
                        function (room) {

                            roomSelect.innerHTML += `
                                <option
                                    value="${Number(room.id)}"
                                >
                                    ${escapeHtml(
                                        room.name ||
                                        room.room_number ||
                                        'Ruangan'
                                    )}
                                </option>
                            `;
                        }
                    );


                    roomSelect.disabled =
                        rooms.length === 0;
                }
            );
        }


        /*
        |--------------------------------------------------------------------------
        | LANJUT INTERNAL NAVIGATION
        |--------------------------------------------------------------------------
        */

        function continueInternalNavigation()
        {
            if (!currentNavigationCampus) {
                return;
            }


            const buildingId =
                Number(
                    document.getElementById(
                        'start-building'
                    ).value
                );


            const floorId =
                Number(
                    document.getElementById(
                        'start-floor'
                    ).value
                );


            const roomId =
                Number(
                    document.getElementById(
                        'start-room'
                    ).value
                );


            if (!buildingId) {

                alert(
                    'Silakan pilih gedung Anda sekarang.'
                );

                return;
            }


            if (!floorId) {

                alert(
                    'Silakan pilih lantai Anda sekarang.'
                );

                return;
            }


            if (!roomId) {

                alert(
                    'Silakan pilih ruangan Anda sekarang.'
                );

                return;
            }


            selectedStartLocation = {

                location_id:
                    Number(
                        currentNavigationCampus.id
                    ),

                location_name:
                    currentNavigationCampus.name,

                building_id:
                    buildingId,

                floor_id:
                    floorId,

                room_id:
                    roomId
            };


            localStorage.setItem(
                'sibermap_start_location',
                JSON.stringify(
                    selectedStartLocation
                )
            );


            determineNavigationScenario();
        }


        /*
        |--------------------------------------------------------------------------
        | SKENARIO NAVIGASI
        |--------------------------------------------------------------------------
        */

        function determineNavigationScenario()
        {
            if (
                !selectedStartLocation ||
                !selectedTarget
            ) {
                return;
            }


            const targetLocationId =
                Number(
                    selectedTarget.location?.id
                );


            const startLocationId =
                Number(
                    selectedStartLocation.location_id
                );


            if (
                targetLocationId !==
                startLocationId
            ) {

                showDifferentCampus(
                    selectedTarget,
                    currentNavigationCampus
                );

                return;
            }


            const startBuildingId =
                Number(
                    selectedStartLocation.building_id
                );


            const targetBuildingId =
                Number(
                    selectedTarget.building?.id
                );


            if (
                startBuildingId ===
                targetBuildingId
            ) {

                showSameBuildingNavigation();

                return;
            }


            showDifferentBuildingNavigation();
        }


        /*
        |--------------------------------------------------------------------------
        | SAME BUILDING
        |--------------------------------------------------------------------------
        */

        function showSameBuildingNavigation()
        {
            const startFloorId =
                Number(
                    selectedStartLocation.floor_id
                );


            const targetFloorId =
                Number(
                    selectedTarget.floor?.id
                );


            const sameFloor =
                startFloorId ===
                targetFloorId;


            const targetName =
                selectedTarget.target?.name ||
                selectedTarget.room?.name ||
                selectedTarget.building?.name ||
                'Tujuan';


            let instructions = [];


            if (selectedTarget.type === 'building') {

                instructions = [
                    'Keluar dari ruangan Anda.',
                    'Ikuti akses utama gedung menuju area gedung tujuan.',
                    'Anda sudah berada di gedung tujuan.'
                ];

            } else if (sameFloor) {

                instructions = [
                    'Keluar dari ruangan Anda.',
                    'Tetap berada di lantai yang sama.',
                    'Buka denah lantai untuk melihat posisi tujuan.',
                    'Ikuti posisi ruangan menuju ' +
                    targetName + '.'
                ];

            } else {

                instructions = [
                    'Keluar dari ruangan Anda.',
                    'Menuju akses tangga atau lift gedung.',
                    'Naik atau turun menuju lantai tujuan.',
                    'Buka denah lantai tujuan.',
                    'Ikuti posisi ruangan menuju ' +
                    targetName + '.'
                ];
            }


            showNavigationInstructionPage(
                'same-building',
                '🏢 Tujuan Berada di Gedung yang Sama',
                'SiberMap memberikan petunjuk berdasarkan hubungan gedung, lantai, dan ruangan.',
                instructions
            );
        }


        /*
        |--------------------------------------------------------------------------
        | DIFFERENT BUILDING
        |--------------------------------------------------------------------------
        */

        function showDifferentBuildingNavigation()
        {
            const targetBuildingName =
                selectedTarget.building?.name ||
                'Gedung Tujuan';


            const instructions = [
                'Keluar dari ruangan Anda.',
                'Menuju pintu keluar Gedung Anda.',
                'Ikuti jalur navigasi SiberMap pada denah kampus.',
                'Ikuti titik belok atau persimpangan menuju ' +
                targetBuildingName + '.',
                'Masuk melalui pintu masuk gedung tujuan.',
                'Lanjutkan menuju lantai dan ruangan tujuan.'
            ];


            showNavigationInstructionPage(
                'different-building',
                '🏢 Tujuan Berada di Gedung Lain',
                'Jalur antar-gedung menggunakan titik navigasi SiberMap.',
                instructions
            );
        }


        function showNavigationInstructionPage(
            type,
            title,
            description,
            instructions
        )
        {
            document.getElementById(
                'navigation-content'
            ).innerHTML = `

                <div class="navigation-panel">

                    <h3>
                        ${escapeHtml(title)}
                    </h3>

                    <p>
                        ${escapeHtml(description)}
                    </p>


                    <ol class="instruction-list">

                        ${instructions.map(function (item) {

                            return `
                                <li>
                                    ${escapeHtml(item)}
                                </li>
                            `;

                        }).join('')}

                    </ol>


                    <div
                        class="navigation-actions"
                    >

                        ${
                            selectedTarget.type === 'room'
                                ? `
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        onclick="previewTargetFromNavigation()"
                                    >
                                        👁 Lihat Denah Tujuan
                                    </button>
                                `
                                : ''
                        }


                        <button
                            type="button"
                            class="btn btn-primary"
                            onclick="openTargetFromNavigation()"
                        >
                            📍 Buka Tujuan
                        </button>


                        ${
                            type === 'different-building'
                                ? `
                                    <button
                                        type="button"
                                        class="btn btn-dark"
                                        onclick="showCampusNavigationMap()"
                                    >
                                        🗺️ Lihat Jalur Kampus
                                    </button>
                                `
                                : ''
                        }

                    </div>

                </div>

            `;
        }


        /*
        |--------------------------------------------------------------------------
        | BEDA KAMPUS
        |--------------------------------------------------------------------------
        */

        function showDifferentCampus(
            target,
            currentCampus
        )
        {
            const targetLocation =
                target.location;


            if (!targetLocation) {
                return;
            }


            const destination =
                Number(targetLocation.latitude) +
                ',' +
                Number(targetLocation.longitude);


            const googleMapsUrl =
                'https://www.google.com/maps/dir/?api=1' +
                '&destination=' +
                encodeURIComponent(destination);


            document.getElementById(
                'navigation-content'
            ).innerHTML = `

                <div class="navigation-panel">

                    <h3>
                        🗺️ Tujuan Berada di Kampus Lain
                    </h3>

                    <p>
                        Anda terdeteksi berada di:
                        <strong>
                            ${escapeHtml(
                                currentCampus?.name ||
                                'kampus lain'
                            )}
                        </strong>
                    </p>

                    <p>
                        Tujuan Anda:
                        <strong>
                            ${escapeHtml(
                                targetLocation.name
                            )}
                        </strong>
                    </p>


                    <div class="status-box status-warning">

                        Google Maps digunakan hanya untuk
                        perjalanan antar-lokasi kampus.

                        <br><br>

                        Setelah sampai di kampus tujuan,
                        kembali ke SiberMap lalu pilih
                        <strong>
                            "Saya Sudah Sampai"
                        </strong>
                        untuk melanjutkan navigasi internal.

                    </div>


                    <div class="navigation-actions">

                        <a
                            href="${escapeAttribute(
                                googleMapsUrl
                            )}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary"
                            style="
                                text-decoration:none;
                                display:inline-flex;
                                align-items:center;
                            "
                        >
                            🗺️ Navigasi ke Kampus Tujuan
                        </a>


                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="verifyArrivalAtTargetCampus()"
                        >
                            ✅ Saya Sudah Sampai
                        </button>

                    </div>

                </div>

            `;
        }


        /*
        |--------------------------------------------------------------------------
        | LUAR SEMUA KAMPUS
        |--------------------------------------------------------------------------
        */

        function showOutsideCampus(
            target,
            targetCampus
        )
        {
            const destination =
                Number(targetCampus.latitude) +
                ',' +
                Number(targetCampus.longitude);


            const googleMapsUrl =
                'https://www.google.com/maps/dir/?api=1' +
                '&destination=' +
                encodeURIComponent(destination);


            document.getElementById(
                'navigation-content'
            ).innerHTML = `

                <div class="navigation-panel">

                    <h3>
                        📍 Anda Berada di Luar Wilayah Kampus
                    </h3>

                    <p>
                        Tujuan berada di:
                        <strong>
                            ${escapeHtml(
                                targetCampus.name
                            )}
                        </strong>
                    </p>


                    <div class="status-box status-info">

                        Gunakan Google Maps untuk menuju
                        wilayah kampus tujuan.

                        <br><br>

                        Setelah sampai, kembali ke SiberMap
                        untuk melanjutkan navigasi internal.

                    </div>


                    <div class="navigation-actions">

                        <a
                            href="${escapeAttribute(
                                googleMapsUrl
                            )}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary"
                            style="
                                text-decoration:none;
                                display:inline-flex;
                                align-items:center;
                            "
                        >
                            🗺️ Navigasi ke Kampus Tujuan
                        </a>


                        <button
                            type="button"
                            class="btn btn-secondary"
                            onclick="verifyArrivalAtTargetCampus()"
                        >
                            ✅ Saya Sudah Sampai
                        </button>

                    </div>

                </div>

            `;
        }


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI SUDAH SAMPAI
        |--------------------------------------------------------------------------
        */

        function verifyArrivalAtTargetCampus()
        {
            let target =
                selectedTarget;


            if (!target) {

                const saved =
                    localStorage.getItem(
                        'sibermap_target'
                    );


                if (saved) {

                    try {

                        target =
                            JSON.parse(saved);

                    } catch (error) {

                        console.error(error);
                    }
                }
            }


            if (!target) {

                alert(
                    'Data tujuan tidak ditemukan.'
                );

                return;
            }

            const targetLocationId = Number(target.location?.id);
            const targetCampus = findLocationById(targetLocationId);

            if (targetCampus) {

                showInsideTargetCampus(
                    targetCampus,
                    target
                );

            } else {

                alert('Lokasi kampus tujuan tidak ditemukan.');
            }
        }


        function previewTargetFromNavigation()
        {
            if (!selectedTarget) {
                return;
            }

            previewSearchTarget(
                selectedTarget.type,
                selectedTarget.target?.id || selectedTarget.room?.id || selectedTarget.building?.id
            );
        }


        function openTargetFromNavigation()
        {
            if (!selectedTarget) {
                return;
            }

            if (selectedTarget.type === 'room') {
                openPreviewRoomResult(selectedTarget);
            } else {
                openPreviewBuildingResult(selectedTarget);
            }
        }


        function showCampusNavigationMap()
        {
            if (!selectedTarget || !selectedTarget.location) {
                return;
            }

            openLocation(selectedTarget.location.id);
        }


        function showNavigationError(message)
        {
            document.getElementById('navigation-content').innerHTML = `
                <div class="status-box status-error">
                    ${escapeHtml(message)}
                </div>
            `;
        }


        function returnFromNavigation()
        {
            if (currentFloor) {
                showView('floor-view');
            } else if (currentBuilding) {
                showView('building-view');
            } else if (currentLocation) {
                showView('campus-view');
            } else {
                showLocations();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | INIT
        |--------------------------------------------------------------------------
        */

        document.addEventListener('DOMContentLoaded', function () {
            renderLocations();
        });
    </script>
</body>
</html>