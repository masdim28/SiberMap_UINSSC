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

            border-radius: 99px;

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
           CAMPUS AREAS
        ========================================================= */

        .public-campus-area {
            position: absolute;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            min-width: 30px;
            min-height: 25px;

            padding: 5px 7px;

            border: 2px dashed #f59e0b;
            border-radius: 99px;

            background: rgba(245, 158, 11, .18);

            color: #92400e;

            font-size: 10px;
            font-weight: 800;

            text-align: center;

            pointer-events: none;

            z-index: 5;

            box-shadow:
                0 3px 8px rgba(0, 0, 0, .08);
        }

        .public-campus-area-icon {
            display: block;

            font-size: 18px;
            line-height: 1;

            margin-bottom: 3px;
        }

        .public-campus-area-name {
            display: block;

            line-height: 1.2;

            max-width: 100%;

            overflow: hidden;
            text-overflow: ellipsis;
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
            stroke: #94a3b8;

            stroke-width: 4;

            stroke-linecap: round;

            opacity: .6;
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

        .navigation-floor-map {
            position: relative;
            width: 100%;
            aspect-ratio: 1000 / 600;
            overflow: hidden;

            border: 1px solid #d8e1dd;
            border-radius: 14px;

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

        /* =========================================================
           MANUAL START LOCATION
        ========================================================= */

        .manual-navigation-form {
            display: grid;
            gap: 16px;
        }

        .manual-navigation-title {
            font-size: 18px;
            font-weight: 800;
            color: #12372f;
        }

        .manual-navigation-field {
            display: grid;
            gap: 7px;
        }

        .manual-navigation-field label {
            color: #374151;
            font-size: 13px;
            font-weight: 800;
        }

        .optional-label {
            color: #9ca3af;
            font-size: 11px;
            font-weight: 600;
        }

        .navigation-select {
            width: 100%;
            min-height: 44px;

            padding: 0 12px;

            border: 1px solid #d1d5db;
            border-radius: 10px;

            background: #ffffff;
            color: #17211d;

            outline: none;

            font-size: 13px;
        }

        .navigation-select:focus {
            border-color: #0f766e;

            box-shadow:
                0 0 0 3px rgba(15, 118, 110, .10);
        }

        .navigation-select:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }


        /* =========================================================
           START TYPE BUTTON
        ========================================================= */

        .start-type-buttons {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 10px;
        }

        .start-type-button {
            min-height: 48px;

            padding: 10px 14px;

            border: 1px solid #d1d5db;
            border-radius: 10px;

            background: #ffffff;
            color: #374151;

            font-size: 13px;
            font-weight: 800;

            transition:
                background .15s ease,
                border-color .15s ease,
                color .15s ease;
        }

        .start-type-button:hover {
            border-color: #0f766e;
        }

        .start-type-button.active {
            background: #e6fffa;
            border-color: #0f766e;
            color: #0f766e;
        }


        /* =========================================================
           START POSITION SECTION
        ========================================================= */

        .start-position-section {
            display: grid;
            gap: 14px;

            padding: 16px;

            border: 1px solid #e5e7eb;
            border-radius: 12px;

            background: #f8fafc;
        }

        .start-area-info {
            padding: 10px 12px;

            border-radius: 8px;

            background: #fffbeb;

            color: #92400e;

            font-size: 12px;
            line-height: 1.5;
        }


        /* =========================================================
           START CAMPUS MAP
        ========================================================= */

        .start-campus-map-container {
            display: grid;
            gap: 10px;
        }

        .start-campus-map-title {
            color: #12372f;

            font-size: 14px;
            font-weight: 800;
        }

        .start-campus-map {
            position: relative;

            width: 100%;

            aspect-ratio: 1000 / 600;

            overflow: hidden;

            border: 1px solid #d8e1dd;
            border-radius: 12px;

            background: #eef7f4;

            background-image:
                linear-gradient(
                    rgba(15, 118, 110, .08) 1px,
                    transparent 1px
                ),
                linear-gradient(
                    90deg,
                    rgba(15, 118, 110, .08) 1px,
                    transparent 1px
                );

            background-size: 25px 25px;
        }

        .start-campus-map-empty {
            position: absolute;

            inset: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #6b7280;

            font-size: 13px;
        }


        /* =========================================================
           START MAP OBJECTS
        ========================================================= */

        .start-map-building {
            position: absolute;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 4px;

            border: 2px solid #0f766e;
            border-radius: 7px;

            background: rgba(255,255,255,.9);

            color: #115e59;

            font-size: 10px;
            font-weight: 800;

            text-align: center;

            pointer-events: none;
            z-index: 20;
        }

        .start-map-area {
            position: absolute;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 4px;

            border: 2px dashed #f59e0b;
            border-radius: 8px;

            background: rgba(245,158,11,.18);

            color: #92400e;

            font-size: 10px;
            font-weight: 800;

            text-align: center;

            pointer-events: none;
            z-index: 30;
        }

        .start-map-point {
            position: absolute;

            width: 22px;
            height: 22px;

            transform: translate(-50%, -50%);

            display: flex;
            align-items: center;
            justify-content: center;

            border: 2px solid #ffffff;
            border-radius: 50%;

            background: #2563eb;
            color: #ffffff;

            font-size: 10px;

            box-shadow:
                0 3px 8px rgba(0,0,0,.2);

            z-index: 50;
            pointer-events: auto !important;
            cursor: pointer;
        }

        .start-map-user-marker {
            position: absolute;
            z-index: 100;
            transform: translate(-50%, -100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            pointer-events: none;
            animation: startUserMarkerPop .2s ease-out;
        }

        .start-map-user-marker-pin {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid #ffffff;
            border-radius: 50%;
            background: #dc2626;
            color: #ffffff;
            font-size: 17px;
            box-shadow: 0 4px 12px rgba(0,0,0,.25);
        }

        .start-map-user-marker-label {
            margin-top: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            background: #12372f;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0,0,0,.18);
        }

        @keyframes startUserMarkerPop {
            from {
                opacity: 0;
                transform: translate(-50%, -100%) scale(.7);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -100%) scale(1);
            }
        }

        /* =========================================================
           GPS STATUS STYLE
        ========================================================= */

        .start-gps-status {
            margin-top: 6px;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 11px;
            line-height: 1.5;
        }

        .start-gps-status-loading {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .start-gps-status-success {
            background: #ecfdf5;
            color: #047857;
        }

        .start-gps-status-warning {
            background: #fffbeb;
            color: #92400e;
        }

        /* =========================================================
           JALUR NAVIGASI PADA DENAH POSISI AWAL
        ========================================================= */

        .start-map-navigation-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 40;
            pointer-events: none;
        }

        .start-map-navigation-path {
            stroke: #2563eb;
            stroke-width: 6;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.85;
            vector-effect: non-scaling-stroke;
        }

        .start-map-point {
            z-index: 50;
        }

        .start-map-area {
            z-index: 30;
        }

        .start-map-building {
            z-index: 20;
        }

        .start-map-user-marker {
            z-index: 100;
        }

        @keyframes navDash {
            to {
                stroke-dashoffset: -20;
            }
        }

        .nav-path-active {
            stroke-dasharray: 8 6;
            animation: navDash 1s linear infinite;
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
                    🗺️️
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

                <div class="section-header-actions" id="building-header-actions">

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

                <div class="section-header-actions" id="floor-header-actions">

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

                <div id="room-header-actions" style="display: flex; gap: 8px;">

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
        */

        const campusData = @json($locations);

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI DATA AREA KAMPUS
        |--------------------------------------------------------------------------
        */

        if (Array.isArray(campusData)) {
            campusData.forEach(function (location) {
                location.campusAreas =
                    Array.isArray(location.campusAreas)
                        ? location.campusAreas
                        : (Array.isArray(location.campus_areas)
                            ? location.campus_areas
                            : []);
            });
        }


        /*
        |--------------------------------------------------------------------------
        | ROUTES
        |--------------------------------------------------------------------------
        */

        const SEARCH_URL = @json(route('sibermap.search'));
        const NAVIGATE_URL = @json(route('sibermap.navigate'));
        const PREVIEW_URL = @json(route('sibermap.preview'));
        const INTERNAL_PATH_URL = @json(route('sibermap.internal-path'));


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


        function formatNavigationDistance(meters)
        {
            if (!meters || isNaN(meters)) {
                return '–';
            }

            if (meters >= 1000) {
                return (meters / 1000).toFixed(2) + ' km';
            }

            return Math.round(meters) + ' m';
        }


        /* Helper format nama lantai konsisten "Lantai X" */
        function formatFloorDisplayName(floor) {
            if (!floor) return '';
            const num = floor.floor_number ?? floor.number ?? null;
            if (num !== null && num !== undefined && num !== '') {
                return 'Lantai ' + num;
            }
            return floor.name || 'Lantai';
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

            const campusAreas =
                Array.isArray(
                    currentLocation.campus_areas
                )
                    ? currentLocation.campus_areas
                    : (
                        Array.isArray(
                            currentLocation.campusAreas
                        )
                            ? currentLocation.campusAreas
                            : []
                    );


            const navigationPoints =
                Array.isArray(
                    currentLocation.navigation_points
                )
                    ? currentLocation.navigation_points
                    : (
                        Array.isArray(
                            currentLocation.navigationPoints
                        )
                            ? currentLocation.navigationPoints
                            : []
                    );

            const navigationPaths =
                Array.isArray(currentLocation.navigation_paths)
                    ? currentLocation.navigation_paths
                    : [];


            if (
                buildings.length === 0 &&
                campusAreas.length === 0 &&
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
            | CAMPUS AREAS
            |--------------------------------------------------------------------------
            */

            campusAreas.forEach(function (area) {

                const x =
                    Number(area.position_x || 0);

                const y =
                    Number(area.position_y || 0);

                const width =
                    Number(area.width || 200);

                const height =
                    Number(area.height || 100);

                let icon = '📍';

                if (area.type === 'parking') {
                    icon = '🅿️';
                } else if (area.type === 'garden') {
                    icon = '🌳';
                } else if (area.type === 'field') {
                    icon = '⚽';
                } else if (area.type === 'open_area') {
                    icon = '⬜';
                }

                html += `
                    <div
                        class="public-campus-area"
                        style="
                            left: ${(x / 1000) * 100}%;
                            top: ${(y / 600) * 100}%;
                            width: ${(width / 1000) * 100}%;
                            height: ${(height / 600) * 100}%;
                        "
                        title="${escapeAttribute(area.name)}"
                    >
                        <span class="public-campus-area-icon">
                            ${icon}
                        </span>

                        <span class="public-campus-area-name">
                            ${escapeHtml(area.name)}
                        </span>
                    </div>
                `;
            });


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
            let points = [];

            if (currentLocation) {
                points = Array.isArray(currentLocation.navigation_points)
                    ? currentLocation.navigation_points
                    : (Array.isArray(currentLocation.navigationPoints) ? currentLocation.navigationPoints : []);
            }

            if (points.length === 0 && currentNavigationCampus) {
                points = Array.isArray(currentNavigationCampus.navigation_points)
                    ? currentNavigationCampus.navigation_points
                    : (Array.isArray(currentNavigationCampus.navigationPoints) ? currentNavigationCampus.navigationPoints : []);
            }

            const point = points.find(function (item) {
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


            const headerActions = document.getElementById('building-header-actions');
            if (headerActions) {
                const navBackBtn = selectedTarget ? `
                    <button type="button" class="btn btn-primary" onclick="showView('navigation-view')">
                        🧭 Kembali ke Navigasi
                    </button>
                ` : '';

                headerActions.innerHTML = `
                    ${navBackBtn}
                    <button type="button" class="btn btn-light" onclick="backToCampus()">
                        ← Kembali ke Denah Kampus
                    </button>
                `;
            }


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
                                            formatFloorDisplayName(floor)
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
                .textContent = formatFloorDisplayName(currentFloor);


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
                            formatFloorDisplayName(currentFloor)
                        )}
                    </span>

                `;


            const headerActions = document.getElementById('floor-header-actions');
            if (headerActions) {
                const navBackBtn = selectedTarget ? `
                    <button type="button" class="btn btn-primary" onclick="showView('navigation-view')">
                        🧭 Kembali ke Navigasi
                    </button>
                ` : '';

                headerActions.innerHTML = `
                    ${navBackBtn}
                    <button type="button" class="btn btn-light" onclick="backToBuilding()">
                        ← Kembali ke Gedung
                    </button>
                `;
            }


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
                                formatFloorDisplayName(currentFloor)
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
                                    room.room_number ||
                                    room.name ||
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
                room.room_number ||
                room.name ||
                'Ruangan';

            document.getElementById('room-title').textContent = title;

            document.getElementById('room-subtitle').textContent =
                currentBuilding.name +
                ' • ' +
                formatFloorDisplayName(currentFloor);

            document.getElementById('room-breadcrumb').innerHTML = `
                <button type="button" onclick="showLocations()">Semua Lokasi</button>
                <span class="breadcrumb-separator">/</span>
                <button type="button" onclick="backToCampus()">${escapeHtml(currentLocation.name)}</button>
                <span class="breadcrumb-separator">/</span>
                <button type="button" onclick="backToBuilding()">${escapeHtml(currentBuilding.name)}</button>
                <span class="breadcrumb-separator">/</span>
                <button type="button" onclick="backToFloor()">${escapeHtml(formatFloorDisplayName(currentFloor))}</button>
                <span class="breadcrumb-separator">/</span>
                <span>${escapeHtml(title)}</span>
            `;

            const headerActions = document.getElementById('room-header-actions');
            if (headerActions) {
                const navBackBtn = selectedTarget ? `
                    <button type="button" class="btn btn-primary" onclick="showView('navigation-view')">
                        🧭 Kembali ke Navigasi
                    </button>
                ` : '';

                headerActions.innerHTML = `
                    ${navBackBtn}
                    <button type="button" class="btn btn-light" onclick="backToFloor()">
                        ← Kembali ke Denah Lantai
                    </button>
                `;
            }

            const imagesList = Array.isArray(room.images) ? room.images :
                               (Array.isArray(room.room_images) ? room.room_images :
                               (Array.isArray(room.roomImages) ? room.roomImages : []));

            const panoramasList = Array.isArray(room.panoramas) ? room.panoramas :
                                  (Array.isArray(room.room_panoramas) ? room.room_panoramas :
                                  (Array.isArray(room.roomPanoramas) ? room.roomPanoramas : []));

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
                                <strong>${escapeHtml(formatFloorDisplayName(currentFloor))}</strong>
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


            titleElement.textContent =
                title || 'Panorama 360°';

            descriptionElement.textContent =
                'Geser untuk melihat sekeliling';


            container.innerHTML = `
                <div id="pannellum-viewer"></div>
            `;


            modal.classList.add('active');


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
                                ⚠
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

                        const floorDisplay = item.floor_number ? 'Lantai ' + item.floor_number : (item.floor_name || 'Lantai tidak diketahui');

                        information = [
                            item.location_name,
                            item.building_name,
                            '🏢 ' + floorDisplay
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
                                    item.room_number || item.name || ''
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


                if (type === 'room') {

                    openPreviewRoomResult(data);

                    return;
                }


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


                   <div class="manual-navigation-form">

    <div class="manual-navigation-title">
        📍 Anda sekarang berada di mana?
    </div>

    <!-- LOKASI KAMPUS -->

    <div class="manual-navigation-field">

        <label for="start-location">
            Lokasi Kampus
        </label>

        <select
            id="start-location"
            class="navigation-select"
        >
            <option value="">
                -- Pilih Lokasi Kampus --
            </option>
        </select>

    </div>


    <!-- JENIS POSISI -->

    <div class="manual-navigation-field">

        <label>
            Jenis Posisi
        </label>

        <div class="start-type-buttons">

            <button
                type="button"
                class="start-type-button active"
                id="start-type-building"
                data-start-type="building"
            >
                🏢 Dalam Gedung
            </button>

            <button
                type="button"
                class="start-type-button"
                id="start-type-area"
                data-start-type="area"
            >
                📍 Area Kampus / Titik
            </button>

        </div>

    </div>


    <!-- POSISI DALAM GEDUNG -->

    <div
        id="start-building-section"
        class="start-position-section"
    >

        <div class="manual-navigation-field">

            <label for="start-building">
                Gedung
            </label>

            <select
                id="start-building"
                class="navigation-select"
            >

                <option value="">
                    -- Pilih Gedung --
                </option>

            </select>

        </div>


        <div class="manual-navigation-field">

            <label for="start-floor">
                Lantai
            </label>

            <select
                id="start-floor"
                class="navigation-select"
                disabled
            >

                <option value="">
                    -- Pilih Lantai --
                </option>

            </select>

        </div>


        <div class="manual-navigation-field">

            <label for="start-room">
                Ruangan
                <span class="optional-label">
                    (opsional)
                </span>
            </label>

            <select
                id="start-room"
                class="navigation-select"
                disabled
            >

                <option value="">
                    -- Tidak memilih ruangan --
                </option>

            </select>

        </div>

    </div>


    <!-- AREA KAMPUS / TITIK -->

    <div
        id="start-area-section"
        class="start-position-section"
        style="display: none;"
    >

        <div class="manual-navigation-field">

            <label for="start-area">
                Area / Titik
            </label>

            <select
                id="start-area"
                class="navigation-select"
            >

                <option value="">
                    -- Pilih Area / Titik --
                </option>

            </select>

        </div>

        <div class="start-area-info">
            Pilih parkiran, taman, lapangan, pintu masuk,
            pintu keluar, atau titik persimpangan tempat
            Anda berada.
        </div>

    </div>


    <!-- DENAH KAMPUS -->

    <div
        id="start-campus-map-container"
        class="start-campus-map-container"
    >

        <div class="start-campus-map-title">
            🗺 Denah Lokasi Kampus
        </div>

        <div
            id="start-campus-map"
            class="start-campus-map"
        >
            <div class="start-campus-map-empty">
                Pilih lokasi kampus terlebih dahulu.
            </div>
        </div>

    </div>


    <!-- LANJUT NAVIGASI -->

    <button
        type="button"
        class="navigation-button manual-navigation-button btn btn-primary"
        id="continue-internal-navigation"
        onclick="continueInternalNavigation()"
        disabled
    >
        🧭 Lanjutkan Navigasi
    </button>

</div>
            `;


            setupStartLocationForm(
                campus
            );
        }

/* =========================================================
   FORM POSISI AWAL PENGGUNA
   ========================================================= */

function setupStartLocationForm(campus)
{
    currentNavigationCampus = campus;

    const locationSelect =
        document.getElementById('start-location');

    const buildingSelect =
        document.getElementById('start-building');

    const floorSelect =
        document.getElementById('start-floor');

    const roomSelect =
        document.getElementById('start-room');

    const areaSelect =
        document.getElementById('start-area');

    const buildingSection =
        document.getElementById('start-building-section');

    const areaSection =
        document.getElementById('start-area-section');

    const buildingTypeButton =
        document.getElementById('start-type-building');

    const areaTypeButton =
        document.getElementById('start-type-area');

    const continueButton =
        document.getElementById(
            'continue-internal-navigation'
        );

    if (
        !locationSelect ||
        !buildingSelect ||
        !floorSelect ||
        !roomSelect ||
        !areaSelect ||
        !continueButton
    ) {
        return;
    }


    /*
    |--------------------------------------------------------------------------
    | DETEKSI LOKASI KAMPUS OTOMATIS DARI GPS
    |--------------------------------------------------------------------------
    */
    function detectCampusFromGPS()
    {
        const locationSelect =
            document.getElementById(
                'start-location'
            );

        if (!locationSelect) {
            return;
        }

        if (!navigator.geolocation) {
            showGPSCampusStatus(
                '⚠️ Browser tidak mendukung GPS. Silakan pilih lokasi kampus manual.',
                'warning'
            );
            return;
        }

        showGPSCampusStatus(
            '📡 Mendeteksi lokasi kampus dari GPS...',
            'loading'
        );

        navigator.geolocation.getCurrentPosition(
            function(position)
            {
                const latitude =
                    Number(
                        position.coords.latitude
                    );

                const longitude =
                    Number(
                        position.coords.longitude
                    );

                const accuracy =
                    Number(
                        position.coords.accuracy || 0
                    );

                let nearestCampus = null;
                let nearestDistance = Infinity;

                campusData.forEach(
                    function(campus)
                    {
                        const campusLatitude =
                            Number(
                                campus.latitude
                            );

                        const campusLongitude =
                            Number(
                                campus.longitude
                            );

                        if (
                            !Number.isFinite(
                                campusLatitude
                            ) ||
                            !Number.isFinite(
                                campusLongitude
                            )
                        ) {
                            return;
                        }

                        const distance =
                            calculateDistanceMeters(
                                latitude,
                                longitude,
                                campusLatitude,
                                campusLongitude
                            );

                        if (
                            distance <
                            nearestDistance
                        ) {
                            nearestDistance =
                                distance;
                            nearestCampus =
                                campus;
                        }
                    }
                );

                if (!nearestCampus) {
                    showGPSCampusStatus(
                        '⚠️ Koordinat kampus belum tersedia. Silakan pilih lokasi secara manual.',
                        'warning'
                    );
                    return;
                }

                const campusRadius =
                    Number(
                        nearestCampus.radius || 0
                    );

                if (
                    campusRadius > 0 &&
                    nearestDistance <= campusRadius
                ) {
                    currentNavigationCampus =
                        nearestCampus;

                    locationSelect.value =
                        String(
                            nearestCampus.id
                        );

                    locationSelect.dispatchEvent(
                        new Event('change')
                    );

                    showGPSCampusStatus(
                        '📍 Lokasi kampus terdeteksi otomatis: ' +
                        nearestCampus.name +
                        ' • Akurasi GPS ±' +
                        Math.round(accuracy) +
                        ' meter',
                        'success'
                    );
                    return;
                }

                showGPSCampusStatus(
                    '⚠️ GPS mendeteksi lokasi sekitar ' +
                    nearestCampus.name +
                    ', tetapi Anda berada di luar radius kampus. Silakan pilih kampus secara manual.',
                    'warning'
                );
            },
            function(error)
            {
                console.warn(
                    'GPS error:',
                    error
                );

                let message =
                    '⚠️ Lokasi GPS tidak dapat digunakan. Silakan pilih lokasi kampus secara manual.';

                if (
                    error.code ===
                    error.PERMISSION_DENIED
                ) {
                    message =
                        '⚠️ Izin lokasi ditolak. Silakan izinkan lokasi atau pilih kampus secara manual.';
                }

                if (
                    error.code ===
                    error.POSITION_UNAVAILABLE
                ) {
                    message =
                        '⚠️ Lokasi GPS tidak tersedia. Silakan pilih kampus secara manual.';
                }

                if (
                    error.code ===
                    error.TIMEOUT
                ) {
                    message =
                        '⚠️ Waktu pencarian GPS habis. Silakan pilih kampus secara manual.';
                }

                showGPSCampusStatus(
                    message,
                    'warning'
                );
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 30000
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS GPS
    |--------------------------------------------------------------------------
    */
    function showGPSCampusStatus(
        message,
        type = 'info'
    )
    {
        const locationSelect =
            document.getElementById(
                'start-location'
            );

        if (!locationSelect) {
            return;
        }

        let status =
            document.getElementById(
                'start-gps-status'
            );

        if (!status) {
            status =
                document.createElement(
                    'div'
                );
            status.id =
                'start-gps-status';

            locationSelect.parentNode.appendChild(
                status
            );
        }

        status.textContent =
            message;

        status.className =
            'start-gps-status ' +
            'start-gps-status-' +
            type;
    }


    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    function setContinueButton()
    {
        const selectedType =
            document.querySelector(
                '.start-type-button.active'
            )?.dataset.startType || 'building';

        let canContinue = false;

        if (selectedType === 'building') {

            canContinue =
                Number(buildingSelect.value) > 0 &&
                Number(floorSelect.value) > 0;

        } else {

            canContinue =
                areaSelect.value !== '' || window.selectedMapStartPosition !== null;
        }

        continueButton.disabled = !canContinue;
    }


    function resetBuildingForm()
    {
        buildingSelect.innerHTML = `
            <option value="">
                -- Pilih Gedung --
            </option>
        `;

        floorSelect.innerHTML = `
            <option value="">
                -- Pilih Lantai --
            </option>
        `;

        roomSelect.innerHTML = `
            <option value="">
                -- Tidak memilih ruangan --
            </option>
        `;

        floorSelect.disabled = true;
        roomSelect.disabled = true;
    }


    function resetAreaForm()
    {
        areaSelect.innerHTML = `
            <option value="">
                -- Pilih Area / Titik --
            </option>
        `;
    }


    /*
    |--------------------------------------------------------------------------
    | ISI DROPDOWN LOKASI KAMPUS
    |--------------------------------------------------------------------------
    */

    locationSelect.innerHTML = `
        <option value="">
            -- Pilih Lokasi Kampus --
        </option>
    `;

    campusData.forEach(function(location) {

        const option =
            document.createElement('option');

        option.value = location.id;
        option.textContent = location.name;

        locationSelect.appendChild(option);
    });

/*
|--------------------------------------------------------------------------
| RENDER DENAH + PILIH POSISI USER
|--------------------------------------------------------------------------
*/

function renderStartCampusMap()
{
    const map =
        document.getElementById(
            'start-campus-map'
        );

    if (!map) {
        return;
    }

    map.innerHTML = '';


    if (!currentNavigationCampus) {

        map.innerHTML = `
            <div class="start-campus-map-empty">
                Pilih lokasi kampus terlebih dahulu.
            </div>
        `;

        return;
    }


    const buildings =
        Array.isArray(
            currentNavigationCampus.buildings
        )
            ? currentNavigationCampus.buildings
            : [];


    const campusAreas =
        Array.isArray(
            currentNavigationCampus.campus_areas
        )
            ? currentNavigationCampus.campus_areas
            : (
                Array.isArray(
                    currentNavigationCampus.campusAreas
                )
                    ? currentNavigationCampus.campusAreas
                    : []
            );


    const navigationPoints =
        Array.isArray(
            currentNavigationCampus.navigation_points
        )
            ? currentNavigationCampus.navigation_points
            : (
                Array.isArray(
                    currentNavigationCampus.navigationPoints
                )
                    ? currentNavigationCampus.navigationPoints
                    : []
            );


    /*
    |--------------------------------------------------------------------------
    | GEDUNG
    |--------------------------------------------------------------------------
    */

    buildings.forEach(function(building) {

        const element =
            document.createElement('div');

        const x =
            Number(building.position_x) || 0;

        const y =
            Number(building.position_y) || 0;

        const width =
            Number(building.width) || 150;

        const height =
            Number(building.height) || 100;


        element.className =
            'start-map-building';


        element.style.left =
            `${(x / 1000) * 100}%`;

        element.style.top =
            `${(y / 600) * 100}%`;

        element.style.width =
            `${(width / 1000) * 100}%`;

        element.style.height =
            `${(height / 600) * 100}%`;


        element.textContent =
            `🏢 ${building.name || 'Gedung'}`;


        element.title =
            'Klik untuk memilih posisi di gedung ini';


        element.style.pointerEvents =
            'auto';

        element.style.cursor =
            'pointer';


        element.addEventListener(
            'click',
            function(event)
            {
                event.stopPropagation();


                buildingTypeButton?.classList.add(
                    'active'
                );

                areaTypeButton?.classList.remove(
                    'active'
                );


                buildingSection.style.display =
                    'grid';

                areaSection.style.display =
                    'none';


                buildingSelect.value =
                    String(building.id);


                buildingSelect.dispatchEvent(
                    new Event('change')
                );


                window.selectedMapStartPosition = {
                    type: 'building',
                    building_id: building.id,
                    position_x: x,
                    position_y: y
                };


                setTimeout(function() {

                    floorSelect.focus();

                }, 50);
            }
        );


        map.appendChild(element);
    });


    /*
    |--------------------------------------------------------------------------
    | AREA KAMPUS
    |--------------------------------------------------------------------------
    */

    campusAreas.forEach(function(area) {

        const element =
            document.createElement('div');

        const x =
            Number(area.position_x) || 0;

        const y =
            Number(area.position_y) || 0;

        const width =
            Number(area.width) || 200;

        const height =
            Number(area.height) || 100;


        element.className =
            'start-map-area';


        element.style.left =
            `${(x / 1000) * 100}%`;

        element.style.top =
            `${(y / 600) * 100}%`;

        element.style.width =
            `${(width / 1000) * 100}%`;

        element.style.height =
            `${(height / 600) * 100}%`;


        let icon = '📍';

        if (area.type === 'parking') {
            icon = '🅿️';
        }
        else if (area.type === 'garden') {
            icon = '🌳';
        }
        else if (area.type === 'field') {
            icon = '⚽';
        }
        else if (area.type === 'open_area') {
            icon = '⬜';
        }


        element.textContent =
            `${icon} ${area.name || 'Area'}`;


        element.title =
            'Klik untuk memilih area ini';


        element.style.pointerEvents =
            'auto';

        element.style.cursor =
            'pointer';


        element.addEventListener(
            'click',
            function(event)
            {
                event.stopPropagation();


                areaTypeButton?.classList.add(
                    'active'
                );

                buildingTypeButton?.classList.remove(
                    'active'
                );


                buildingSection.style.display =
                    'none';

                areaSection.style.display =
                    'grid';


                areaSelect.value =
                    `area:${area.id}`;


                window.selectedMapStartPosition = {
                    type: 'area',
                    campus_area_id: area.id,
                    position_x: x,
                    position_y: y
                };


                setContinueButton();
            }
        );


        map.appendChild(element);
    });


    /*
    |--------------------------------------------------------------------------
    | TITIK NAVIGASI
    |--------------------------------------------------------------------------
    */

    navigationPoints.forEach(function(point) {

        const element =
            document.createElement('div');

        const x =
            Number(point.position_x) || 0;

        const y =
            Number(point.position_y) || 0;


        element.className =
            'start-map-point';


        element.style.left =
            `${(x / 1000) * 100}%`;

        element.style.top =
            `${(y / 600) * 100}%`;


        let icon = '📍';

        if (
            point.type ===
            'campus_entrance'
        ) {
            icon = '🚪';
        }
        else if (
            point.type ===
            'campus_exit'
        ) {
            icon = '🚶';
        }
        else if (
            point.type ===
            'building_entrance'
        ) {
            icon = '🏢';
        }
        else if (
            point.type ===
            'junction'
        ) {
            icon = '↪';
        }


        element.textContent =
            icon;


        element.title =
            point.name ||
            'Titik Navigasi';


        element.dataset.pointId =
            point.id;


        element.style.pointerEvents =
            'auto';

        element.style.cursor =
            'pointer';


        element.addEventListener(
            'click',
            function(event)
            {
                event.stopPropagation();

                areaTypeButton?.classList.add(
                    'active'
                );

                buildingTypeButton?.classList.remove(
                    'active'
                );


                buildingSection.style.display =
                    'none';

                areaSection.style.display =
                    'grid';


                areaSelect.value =
                    `point:${point.id}`;


                window.selectedMapStartPosition = {
                    type: 'navigation_point',
                    navigation_point_id: point.id,
                    building_id: point.building_id || null,
                    position_x: x,
                    position_y: y
                };


                setContinueButton();
            }
        );


        map.appendChild(element);
    });


    if (
        buildings.length === 0 &&
        campusAreas.length === 0 &&
        navigationPoints.length === 0
    ) {

        map.innerHTML = `
            <div class="start-campus-map-empty">
                Belum ada objek pada denah lokasi kampus.
            </div>
        `;
    }

    renderStartNavigationPaths(
        map,
        currentNavigationCampus
    );
}

    /*
    |--------------------------------------------------------------------------
    | RENDER JALUR NAVIGASI SIBERMAP PADA POSISI AWAL
    |--------------------------------------------------------------------------
    */
    function renderStartNavigationPaths(mapElement, campus)
    {
        if (!mapElement || !campus) {
            return;
        }

        const navigationPoints =
            Array.isArray(campus.navigation_points)
                ? campus.navigation_points
                : (
                    Array.isArray(campus.navigationPoints)
                        ? campus.navigationPoints
                        : []
                );

        const navigationPaths =
            Array.isArray(campus.navigation_paths)
                ? campus.navigation_paths
                : (
                    Array.isArray(campus.navigationPaths)
                        ? campus.navigationPaths
                        : []
                );

        if (
            navigationPoints.length === 0 ||
            navigationPaths.length === 0
        ) {
            return;
        }

        const oldLayer =
            mapElement.querySelector(
                '.start-map-navigation-layer'
            );

        if (oldLayer) {
            oldLayer.remove();
        }

        const svg =
            document.createElementNS(
                'http://www.w3.org/2000/svg',
                'svg'
            );

        svg.classList.add(
            'start-map-navigation-layer'
        );

        svg.setAttribute(
            'viewBox',
            '0 0 1000 600'
        );

        svg.setAttribute(
            'preserveAspectRatio',
            'none'
        );

        navigationPaths.forEach(function (path) {

            const fromPoint =
                navigationPoints.find(function (point) {
                    return Number(point.id) ===
                        Number(path.from_point_id);
                });

            const toPoint =
                navigationPoints.find(function (point) {
                    return Number(point.id) ===
                        Number(path.to_point_id);
                });

            if (!fromPoint || !toPoint) {
                return;
            }

            const line =
                document.createElementNS(
                    'http://www.w3.org/2000/svg',
                    'line'
                );

            line.classList.add(
                'start-map-navigation-path'
            );

            line.setAttribute(
                'x1',
                Number(fromPoint.position_x || 0)
            );

            line.setAttribute(
                'y1',
                Number(fromPoint.position_y || 0)
            );

            line.setAttribute(
                'x2',
                Number(toPoint.position_x || 0)
            );

            line.setAttribute(
                'y2',
                Number(toPoint.position_y || 0)
            );

            svg.appendChild(line);
        });

        mapElement.appendChild(svg);
    }


    function populateBuildings()
    {
        resetBuildingForm();

        const buildings =
            Array.isArray(
                currentNavigationCampus?.buildings
            )
                ? currentNavigationCampus.buildings
                : [];


        buildings.forEach(function(building) {

            const option =
                document.createElement('option');

            option.value =
                building.id;

            option.textContent =
                building.name || 'Gedung';

            buildingSelect.appendChild(option);
        });
    }


    function populateAreasAndPoints()
    {
        resetAreaForm();

        const campusAreas =
            Array.isArray(
                currentNavigationCampus?.campus_areas
            )
                ? currentNavigationCampus.campus_areas
                : (
                    Array.isArray(
                        currentNavigationCampus?.campusAreas
                    )
                        ? currentNavigationCampus.campusAreas
                        : []
                );


        const navigationPoints =
            Array.isArray(
                currentNavigationCampus?.navigation_points
            )
                ? currentNavigationCampus.navigation_points
                : (
                    Array.isArray(
                        currentNavigationCampus?.navigationPoints
                    )
                        ? currentNavigationCampus.navigationPoints
                        : []
                );


        if (campusAreas.length > 0) {

            const areaGroup =
                document.createElement('optgroup');

            areaGroup.label =
                'Area Kampus';


            campusAreas.forEach(function(area) {

                const option =
                    document.createElement('option');

                option.value =
                    `area:${area.id}`;

                let icon = '📍';

                if (area.type === 'parking') {
                    icon = '🅿️';
                } else if (area.type === 'garden') {
                    icon = '🌳';
                } else if (area.type === 'field') {
                    icon = '⚽';
                } else if (area.type === 'open_area') {
                    icon = '⬜';
                }

                option.textContent =
                    `${icon} ${area.name || 'Area'}`;

                areaGroup.appendChild(option);
            });


            areaSelect.appendChild(areaGroup);
        }


        if (navigationPoints.length > 0) {

            const pointGroup =
                document.createElement('optgroup');

            pointGroup.label =
                'Titik Navigasi';


            navigationPoints.forEach(function(point) {

                const option =
                    document.createElement('option');

                option.value =
                    `point:${point.id}`;


                let icon = '📍';

                if (
                    point.type ===
                    'campus_entrance'
                ) {
                    icon = '🚪';
                } else if (
                    point.type ===
                    'campus_exit'
                ) {
                    icon = '🚶';
                } else if (
                    point.type ===
                    'building_entrance'
                ) {
                    icon = '🏢';
                } else if (
                    point.type ===
                    'junction'
                ) {
                    icon = '↪';
                }


                option.textContent =
                    `${icon} ${point.name || 'Titik Navigasi'}`;


                pointGroup.appendChild(option);
            });


            areaSelect.appendChild(pointGroup);
        }


        if (
            campusAreas.length === 0 &&
            navigationPoints.length === 0
        ) {

            const option =
                document.createElement('option');

            option.value = '';

            option.textContent =
                '-- Belum ada area/titik --';

            areaSelect.appendChild(option);
        }
    }


    locationSelect.addEventListener(
        'change',
        function()
        {
            const locationId =
                Number(this.value);


            if (!locationId) {

                currentNavigationCampus = null;

                resetBuildingForm();
                resetAreaForm();

                continueButton.disabled = true;

                renderStartCampusMap();

                return;
            }


            const selectedCampus =
                campusData.find(
                    function(location)
                    {
                        return Number(location.id) ===
                            locationId;
                    }
                );


            if (!selectedCampus) {
                return;
            }


            currentNavigationCampus =
                selectedCampus;


            populateBuildings();

            populateAreasAndPoints();

            renderStartCampusMap();


            buildingTypeButton?.classList.add(
                'active'
            );

            areaTypeButton?.classList.remove(
                'active'
            );

            buildingSection.style.display =
                'grid';

            areaSection.style.display =
                'none';


            continueButton.disabled =
                true;
        }
    );


    buildingTypeButton?.addEventListener(
        'click',
        function()
        {
            buildingTypeButton.classList.add(
                'active'
            );

            areaTypeButton.classList.remove(
                'active'
            );


            buildingSection.style.display =
                'grid';

            areaSection.style.display =
                'none';


            setContinueButton();
        }
    );


    areaTypeButton?.addEventListener(
        'click',
        function()
        {
            areaTypeButton.classList.add(
                'active'
            );

            buildingTypeButton.classList.remove(
                'active'
            );


            buildingSection.style.display =
                'none';

            areaSection.style.display =
                'grid';


            setContinueButton();
        }
    );


    buildingSelect.addEventListener(
        'change',
        function()
        {
            const buildingId =
                Number(this.value);


            floorSelect.innerHTML = `
                <option value="">
                    -- Pilih Lantai --
                </option>
            `;

            roomSelect.innerHTML = `
                <option value="">
                    -- Tidak memilih ruangan --
                </option>
            `;


            floorSelect.disabled =
                true;

            roomSelect.disabled =
                true;


            if (!buildingId) {

                setContinueButton();

                return;
            }


            const building =
                currentNavigationCampus.buildings.find(
                    function(item)
                    {
                        return Number(item.id) ===
                            buildingId;
                    }
                );


            if (!building) {

                setContinueButton();

                return;
            }


            const floors =
                Array.isArray(building.floors)
                    ? building.floors
                    : [];


            floors.forEach(function(floor) {

                const option =
                    document.createElement('option');

                option.value =
                    floor.id;

                option.textContent =
                    formatFloorDisplayName(floor);

                floorSelect.appendChild(option);
            });


            floorSelect.disabled =
                floors.length === 0;


            setContinueButton();
        }
    );


    floorSelect.addEventListener(
        'change',
        function()
        {
            const buildingId =
                Number(buildingSelect.value);

            const floorId =
                Number(this.value);


            roomSelect.innerHTML = `
                <option value="">
                    -- Tidak memilih ruangan --
                </option>
            `;


            roomSelect.disabled =
                true;


            if (!buildingId || !floorId) {

                setContinueButton();

                return;
            }


            const building =
                currentNavigationCampus.buildings.find(
                    function(item)
                    {
                        return Number(item.id) ===
                            buildingId;
                    }
                );


            if (!building) {

                setContinueButton();

                return;
            }


            const floor =
                building.floors.find(
                    function(item)
                    {
                        return Number(item.id) ===
                            floorId;
                    }
                );


            if (!floor) {

                setContinueButton();

                return;
            }


            const rooms =
                Array.isArray(floor.rooms)
                    ? floor.rooms
                    : [];


            rooms.forEach(function(room) {

                const option =
                    document.createElement('option');

                option.value =
                    room.id;

                option.textContent =
                    room.room_number ||
                    room.name ||
                    'Ruangan';

                roomSelect.appendChild(option);
            });


            roomSelect.disabled =
                rooms.length === 0;


            setContinueButton();
        }
    );


    roomSelect.addEventListener(
        'change',
        function()
        {
            setContinueButton();
        }
    );


    areaSelect.addEventListener(
        'change',
        function()
        {
            const val = this.value;
            if (val.startsWith('area:')) {
                const areaId = Number(val.replace('area:', ''));
                window.selectedMapStartPosition = {
                    type: 'area',
                    campus_area_id: areaId
                };
            } else if (val.startsWith('point:')) {
                const pointId = Number(val.replace('point:', ''));
                window.selectedMapStartPosition = {
                    type: 'navigation_point',
                    navigation_point_id: pointId
                };
            }
            setContinueButton();
        }
    );


    resetBuildingForm();

    resetAreaForm();

    continueButton.disabled =
        true;

    renderStartCampusMap();

    detectCampusFromGPS();
}


/* =========================================================
   LANJUT INTERNAL NAVIGATION
   ========================================================= */

function continueInternalNavigation()
{
    console.log('=== LANJUTKAN NAVIGASI ===');

    if (!currentNavigationCampus) {
        console.warn('currentNavigationCampus belum tersedia.');
        alert('Silakan pilih lokasi kampus terlebih dahulu.');
        return;
    }

    const mapStart =
        window.selectedMapStartPosition || null;

    console.log('Posisi dari denah:', mapStart);

    const buildingElement =
        document.getElementById('start-building');

    const floorElement =
        document.getElementById('start-floor');

    const roomElement =
        document.getElementById('start-room');


    const buildingId =
        buildingElement && buildingElement.value
            ? Number(buildingElement.value)
            : null;


    const floorId =
        floorElement && floorElement.value
            ? Number(floorElement.value)
            : null;


    const roomId =
        roomElement && roomElement.value
            ? Number(roomElement.value)
            : null;


    console.log('Building:', buildingId);
    console.log('Floor:', floorId);
    console.log('Room:', roomId);

    let startType = null;


    if (mapStart && mapStart.type) {

        startType = mapStart.type;

    } else if (buildingId) {

        startType = 'building';

    } else {

        alert(
            'Silakan pilih posisi awal Anda pada denah kampus.'
        );

        return;
    }

    if (startType === 'building') {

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

    }


    if (startType === 'area') {

        if (
            !mapStart ||
            !mapStart.campus_area_id
        ) {

            alert(
                'Silakan pilih area kampus pada denah.'
            );

            return;
        }

    }


    if (startType === 'navigation_point') {

        if (
            !mapStart ||
            !mapStart.navigation_point_id
        ) {

            alert(
                'Silakan pilih titik navigasi pada denah.'
            );

            return;
        }

    }

    selectedStartLocation = {

        location_id:
            Number(
                currentNavigationCampus.id
            ),

        location_name:
            currentNavigationCampus.name,

        start_type:
            startType,

        building_id:
            mapStart?.building_id
                ? Number(mapStart.building_id)
                : buildingId,

        floor_id:
            floorId || null,

        room_id:
            roomId || null,

        campus_area_id:
            mapStart?.campus_area_id
                ? Number(mapStart.campus_area_id)
                : null,

        navigation_point_id:
            mapStart?.navigation_point_id
                ? Number(mapStart.navigation_point_id)
                : null,

        position_x:
            mapStart?.position_x ?? null,

        position_y:
            mapStart?.position_y ?? null
    };


    console.log(
        'selectedStartLocation:',
        selectedStartLocation
    );

    localStorage.setItem(
        'sibermap_start_location',
        JSON.stringify(
            selectedStartLocation
        )
    );

    determineNavigationScenario();
}


/* =========================================================
   SKENARIO NAVIGASI
   ========================================================= */

function determineNavigationScenario()
{
    console.log('=== MENENTUKAN SKENARIO NAVIGASI ===');

    console.log(
        'Start:',
        selectedStartLocation
    );

    console.log(
        'Target:',
        selectedTarget
    );


    if (
        !selectedStartLocation ||
        !selectedTarget
    ) {

        console.warn(
            'Start atau target belum tersedia.'
        );

        alert(
            'Data posisi awal atau tujuan belum lengkap.'
        );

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

        console.log(
            'Skenario: BEDA KAMPUS'
        );

        showDifferentCampus(
            selectedTarget,
            currentNavigationCampus
        );

        return;
    }

    const startBuildingId =
        selectedStartLocation.building_id
            ? Number(
                selectedStartLocation.building_id
            )
            : null;

    const targetBuildingId =
        selectedTarget.building?.id
            ? Number(
                selectedTarget.building.id
            )
            : null;

    if (
        selectedStartLocation.start_type ===
        'navigation_point' &&
        startBuildingId &&
        targetBuildingId &&
        startBuildingId === targetBuildingId
    ) {

        console.log(
            'Skenario: TITIK NAVIGASI → GEDUNG YANG SAMA'
        );

        showSameBuildingNavigation();

        return;
    }

    if (
        selectedStartLocation.start_type ===
        'building' &&
        startBuildingId &&
        targetBuildingId &&
        startBuildingId === targetBuildingId
    ) {

        console.log(
            'Skenario: GEDUNG YANG SAMA'
        );

        showSameBuildingNavigation();

        return;
    }

    console.log(
        'Skenario: JALUR INTERNAL KAMPUS'
    );

    showDifferentBuildingNavigation();
}


/* =========================================================
   SHOW DIFFERENT BUILDING NAVIGATION (BEDA GEDUNG)
   ========================================================= */

async function showDifferentBuildingNavigation()
{
    if (!selectedStartLocation || !selectedTarget) {
        alert('Data posisi awal atau tujuan belum lengkap.');
        return;
    }

    const locationId = Number(selectedStartLocation.location_id);
    const startType = selectedStartLocation.start_type || 'building';
    const startBuildingId = selectedStartLocation.building_id ? Number(selectedStartLocation.building_id) : null;
    const startCampusAreaId = selectedStartLocation.campus_area_id ? Number(selectedStartLocation.campus_area_id) : null;
    const startNavigationPointId = selectedStartLocation.navigation_point_id ? Number(selectedStartLocation.navigation_point_id) : null;
    const targetBuildingId = selectedTarget.building?.id ? Number(selectedTarget.building.id) : null;
    const targetBuildingName = selectedTarget.building?.name || 'Gedung Tujuan';

    if (!locationId || !targetBuildingId) {
        alert('Data lokasi atau gedung tujuan tidak lengkap.');
        return;
    }

    const navigationContent = document.getElementById('navigation-content');

    if (navigationContent) {
        navigationContent.innerHTML = `
            <div class="navigation-panel">
                <div style="text-align:center; padding:30px 10px;">
                    <div style="font-size:40px; margin-bottom:12px;">🧭</div>
                    <h3>Menghitung Jalur...</h3>
                    <p>SiberMap sedang mencari jalur terdekat menuju ${escapeHtml(targetBuildingName)}.</p>
                </div>
            </div>
        `;
    }

    const params = new URLSearchParams();
    params.set('location_id', locationId);
    params.set('start_type', startType);
    if (startBuildingId) params.set('start_building_id', startBuildingId);
    if (startCampusAreaId) params.set('start_campus_area_id', startCampusAreaId);
    if (startNavigationPointId) params.set('start_navigation_point_id', startNavigationPointId);
    params.set('target_building_id', targetBuildingId);

    const url = INTERNAL_PATH_URL + '?' + params.toString();

    try {
        const response = await fetch(url, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Gagal menghitung jalur navigasi.');
        }

        selectedTarget.internalPath = Array.isArray(data.path) ? data.path : [];
        selectedTarget.internalPathDistance = Number(data.total_distance || 0);

        // --- FORMAT SPESIFIK RUANGAN & LANTAI ---
        const targetRoomName = selectedTarget.room 
            ? (selectedTarget.room.room_number || selectedTarget.room.name || 'ruangan tujuan')
            : null;

        const targetFloorName = selectedTarget.floor 
            ? formatFloorDisplayName(selectedTarget.floor)
            : null;

        let lastStepInstruction = 'Masuk ke dalam gedung ' + targetBuildingName + '.';

        if (targetFloorName && targetRoomName) {
            lastStepInstruction = 'Lanjutkan menuju ' + targetFloorName + ' lalu cari ruangan ' + targetRoomName + ' di ' + targetBuildingName + '.';
        } else if (targetFloorName) {
            lastStepInstruction = 'Lanjutkan menuju ' + targetFloorName + ' di ' + targetBuildingName + '.';
        } else if (targetRoomName) {
            lastStepInstruction = 'Masuk gedung dan temukan ruangan ' + targetRoomName + ' di ' + targetBuildingName + '.';
        }

        const instructions = [
            'Tinggalkan posisi awal Anda.',
            'Menuju jalur navigasi kampus.',
            'Ikuti jalur SiberMap menuju gedung tujuan.',
            'Ikuti titik belok atau persimpangan yang ditampilkan.',
            'Masuk melalui pintu masuk gedung ' + targetBuildingName + '.',
            lastStepInstruction
        ];

        showNavigationInstructionPage(
            'different-building',
            '🧭 Jalur Menuju Gedung Tujuan',
            'Jalur internal kampus berhasil dihitung.',
            instructions,
            data.path || [],
            data.total_distance || 0
        );

    } catch (error) {
        console.error('Internal path error:', error);
        if (navigationContent) {
            navigationContent.innerHTML = `
                <div class="navigation-panel">
                    <div class="status-box status-warning">
                        <strong>⚠️ Jalur belum tersedia</strong><br><br>
                        ${escapeHtml(error.message || 'Jalur belum dapat dihitung.')}
                    </div>
                    <div class="navigation-actions" style="margin-top:16px;">
                        <button type="button" class="btn btn-secondary" onclick="showDifferentBuildingNavigation()">
                            🔄 Coba Lagi
                        </button>
                    </div>
                </div>
            `;
        }
    }
}


/* =========================================================
   SHOW SAME BUILDING NAVIGATION (GEDUNG SAMA)
   ========================================================= */

function showSameBuildingNavigation()
{
    if (!selectedStartLocation || !selectedTarget) {
        showNavigationError('Data posisi awal atau tujuan belum lengkap.');
        return;
    }

    const startBuildingId = Number(selectedStartLocation.building_id);
    const targetBuildingId = Number(selectedTarget.building?.id);

    const startBuilding = findBuildingById(currentNavigationCampus, startBuildingId);
    const targetBuilding = findBuildingById(currentNavigationCampus, targetBuildingId);

    if (!startBuilding || !targetBuilding) {
        showNavigationError('Gedung awal atau tujuan tidak ditemukan.');
        return;
    }

    if (selectedTarget.type === 'building' || !selectedTarget.floor) {
        const buildingName = targetBuilding.name || 'Gedung tujuan';
        const instructions = [
            'Anda sudah berada di gedung yang sama.',
            'Ikuti akses utama menuju area gedung tujuan.',
            'Anda sudah berada di gedung ' + buildingName + '.'
        ];
        showNavigationInstructionPage(
            'same-building',
            '🏢 Gedung Tujuan',
            'Posisi awal dan tujuan berada pada gedung yang sama.',
            instructions
        );
        return;
    }

    const startFloorId = Number(selectedStartLocation.floor_id);
    const targetFloorId = Number(selectedTarget.floor?.id);

    const startFloor = findFloorById(startBuilding, startFloorId);
    const targetFloor = findFloorById(targetBuilding, targetFloorId);

    if (!startFloor || !targetFloor) {
        showNavigationError('Lantai awal atau tujuan tidak ditemukan.');
        return;
    }

    const startRoomId = selectedStartLocation.room_id ? Number(selectedStartLocation.room_id) : null;
    const targetRoomId = selectedTarget.room?.id ? Number(selectedTarget.room.id) : null;

    const startRoom = startRoomId ? findRoomById(startFloor, startRoomId) : null;
    const targetRoom = targetRoomId ? findRoomById(targetFloor, targetRoomId) : null;

    const sameFloor = startFloorId === targetFloorId;

    const startRoomName = startRoom ? (startRoom.room_number || startRoom.name) : 'posisi awal';
    const targetRoomName = targetRoom ? (targetRoom.room_number || targetRoom.name) : 'ruangan tujuan';

    // Format nama lantai menggunakan helper
    const startFloorName = formatFloorDisplayName(startFloor);
    const targetFloorName = formatFloorDisplayName(targetFloor);

    /* --- LOGIKA DINAMIS NAIK / TURUN LANTAI --- */
    const startNum = Number(startFloor.floor_number ?? 0);
    const targetNum = Number(targetFloor.floor_number ?? 0);

    let directionAction = 'Gunakan tangga atau lift menuju ' + targetFloorName + '.';
    if (targetNum > startNum) {
        directionAction = 'Naik ke ' + targetFloorName + ' menggunakan tangga atau lift.';
    } else if (targetNum < startNum) {
        directionAction = 'Turun ke ' + targetFloorName + ' menggunakan tangga atau lift.';
    }

    let instructions = [];

    if (sameFloor) {
        instructions = [
            startRoom ? 'Keluar dari ' + startRoomName + '.' : 'Posisi awal berada di ' + startFloorName + '.',
            'Ruangan tujuan berada di lantai yang sama (' + startFloorName + ').',
            'Ikuti denah lantai interaktif di bawah menuju ' + targetRoomName + '.'
        ];
    } else {
        instructions = [
            startRoom ? 'Keluar dari ' + startRoomName + ' di ' + startFloorName + '.' : 'Posisi Anda sekarang berada di ' + startFloorName + '.',
            'Cari tangga atau lift terdekat di gedung ' + startBuilding.name + '.',
            directionAction,
            'Setelah sampai di ' + targetFloorName + ', ikuti denah untuk menemukan ' + targetRoomName + '.'
        ];
    }

    const navigationContent = document.getElementById('navigation-content');
    if (!navigationContent) return;

    navigationContent.innerHTML = `
        <div class="navigation-panel">
            <h3>
                ${sameFloor ? '🏢 Tujuan di Lantai yang Sama' : '🏢 Tujuan di Lantai Berbeda'}
            </h3>

            <p>
                ${
                    sameFloor
                        ? 'Anda dan ruangan tujuan berada di ' + escapeHtml(startFloorName) + ' gedung ' + escapeHtml(startBuilding.name) + '.'
                        : 'Anda berada di gedung ' + escapeHtml(startBuilding.name) + ', berlanjut dari ' + escapeHtml(startFloorName) + ' menuju ' + escapeHtml(targetFloorName) + '.'
                }
            </p>

            <ol class="instruction-list">
                ${instructions.map(item => `<li>${escapeHtml(item)}</li>`).join('')}
            </ol>

            ${
                sameFloor
                    ? `
                        <div class="navigation-floor-section" style="margin-top:24px;">
                            <h4 style="margin:0 0 10px; color:#12372f;">
                                🗺️ Denah Lantai (${escapeHtml(startFloorName)})
                            </h4>
                            <div id="navigation-floor-current"></div>
                        </div>
                    `
                    : `
                        <div class="navigation-floor-section" style="margin-top:24px;">
                            <h4 style="margin:0 0 10px; color:#12372f;">
                                📍 Denah Lantai Asal (${escapeHtml(startFloorName)})
                            </h4>
                            <div id="navigation-floor-start"></div>

                            <h4 style="margin:24px 0 10px; color:#12372f;">
                                🎯 Denah Lantai Tujuan (${escapeHtml(targetFloorName)})
                            </h4>
                            <div id="navigation-floor-target"></div>
                        </div>
                    `
            }

            <div class="navigation-actions" style="margin-top:20px;">
                ${
                    targetRoom
                        ? `
                            <button type="button" class="btn btn-primary" onclick="openTargetFromNavigation()">
                                🎯 Buka Detail Ruangan Tujuan
                            </button>
                        `
                        : ''
                }
                <button type="button" class="btn btn-light" onclick="returnFromNavigation()">
                    ← Kembali
                </button>
            </div>
        </div>
    `;

    if (sameFloor) {
        renderNavigationFloorMap('navigation-floor-current', startFloor, startRoomId, targetRoomId);
    } else {
        renderNavigationFloorMap('navigation-floor-start', startFloor, startRoomId, null);
        renderNavigationFloorMap('navigation-floor-target', targetFloor, null, targetRoomId);
    }
}


/* =========================================================
   RENDER NAVIGATION FLOOR MAP
   ========================================================= */

function renderNavigationFloorMap(
    containerId,
    floor,
    startRoomId = null,
    targetRoomId = null
)
{
    const container =
        document.getElementById(
            containerId
        );


    if (!container || !floor) {
        return;
    }


    const rooms =
        getFloorRooms(floor);


    if (
        !Array.isArray(rooms) ||
        rooms.length === 0
    ) {

        container.innerHTML = `

            <div class="status-box status-warning">

                Belum ada ruangan pada denah
                ${
                    escapeHtml(
                        formatFloorDisplayName(floor)
                    )
                }.

            </div>

        `;

        return;
    }

    const map =
        document.createElement('div');


    map.className =
        'floor-map navigation-floor-map';

    rooms.forEach(
        function(room)
        {
            const x =
                Number(
                    room.position_x || 0
                );


            const y =
                Number(
                    room.position_y || 0
                );


            const width =
                Number(
                    room.width || 100
                );


            const height =
                Number(
                    room.height || 70
                );


            const roomId =
                Number(room.id);


            const isStart =
                startRoomId &&
                roomId ===
                Number(startRoomId);


            const isTarget =
                targetRoomId &&
                roomId ===
                Number(targetRoomId);


            const roomElement =
                document.createElement('div');


            roomElement.className =
                'public-room';


            if (isTarget) {

                roomElement.classList.add(
                    'target'
                );
            }


            if (isStart) {

                roomElement.style.background =
                    '#dbeafe';

                roomElement.style.borderColor =
                    '#2563eb';

                roomElement.style.color =
                    '#1d4ed8';

                roomElement.style.boxShadow =
                    '0 0 0 4px rgba(37,99,235,.20)';
            }


            roomElement.style.left =
                ((x / 1000) * 100) + '%';


            roomElement.style.top =
                ((y / 600) * 100) + '%';


            roomElement.style.width =
                ((width / 1000) * 100) + '%';


            roomElement.style.height =
                ((height / 600) * 100) + '%';


            roomElement.innerHTML = `

                <div class="room-number">
                    ${escapeHtml(
                        room.room_number || '-'
                    )}
                </div>

                <div class="room-name">
                    ${escapeHtml(
                        room.name ||
                        'Ruangan'
                    )}
                </div>

                ${
                    isStart
                        ? `
                            <div
                                style="
                                    margin-top:3px;
                                    font-size:9px;
                                    color:#2563eb;
                                    font-weight:900;
                                "
                            >
                                📍 AWAL
                            </div>
                        `
                        : ''
                }

                ${
                    isTarget
                        ? `
                            <div
                                style="
                                    margin-top:3px;
                                    font-size:9px;
                                    color:#ffffff;
                                    font-weight:900;
                                "
                            >
                                🎯 TUJUAN
                            </div>
                        `
                        : ''
                }

            `;

            roomElement.addEventListener(
                'click',
                function()
                {
                    currentLocation =
                        currentNavigationCampus;


                    currentBuilding =
                        findBuildingById(
                            currentNavigationCampus,
                            selectedTarget.building?.id ||
                            selectedStartLocation.building_id
                        );


                    currentFloor =
                        floor;


                    currentRoom =
                        room;


                    renderRoomView();

                    showView(
                        'room-view'
                    );
                }
            );


            map.appendChild(
                roomElement
            );
        }
    );

    if (startRoomId) {

        const startRoom =
            rooms.find(
                function(room)
                {
                    return Number(room.id) ===
                        Number(startRoomId);
                }
            );


        if (startRoom) {

            const startLabel =
                document.createElement('div');


            startLabel.style.cssText = `
                position:absolute;
                top:10px;
                left:10px;
                z-index:100;
                padding:7px 10px;
                border-radius:8px;
                background:#2563eb;
                color:#ffffff;
                font-size:11px;
                font-weight:800;
                box-shadow:0 3px 10px rgba(0,0,0,.18);
            `;


            startLabel.innerHTML =
                '📍 Posisi awal: ' +
                escapeHtml(
                    startRoom.room_number ||
                    startRoom.name ||
                    'Ruangan'
                );


            map.appendChild(
                startLabel
            );
        }
    }

    if (targetRoomId) {

        const targetRoom =
            rooms.find(
                function(room)
                {
                    return Number(room.id) ===
                        Number(targetRoomId);
                }
            );


        if (targetRoom) {

            const targetLabel =
                document.createElement('div');


            targetLabel.style.cssText = `
                position:absolute;
                top:10px;
                right:10px;
                z-index:100;
                padding:7px 10px;
                border-radius:8px;
                background:#0f766e;
                color:#ffffff;
                font-size:11px;
                font-weight:800;
                box-shadow:0 3px 10px rgba(0,0,0,.18);
            `;


            targetLabel.innerHTML =
                '🎯 Tujuan: ' +
                escapeHtml(
                    targetRoom.room_number ||
                    targetRoom.name ||
                    'Ruangan'
                );


            map.appendChild(
                targetLabel
            );
        }
    }


    container.innerHTML = '';

    container.appendChild(
        map
    );
}


/* =========================================================
   INSTRUCTION PAGE (TEKS PETUNJUK + MAP TERHUBUNG)
   ========================================================= */

function showNavigationInstructionPage(
    type,
    title,
    description,
    instructions,
    path = [],
    totalDistance = 0
) {
    document.getElementById('navigation-content').innerHTML = `
        <div class="navigation-panel">

            <h3>${escapeHtml(title)}</h3>

            <p>${escapeHtml(description)}</p>

            <ol class="instruction-list">
                ${instructions.map(function (item) {
                    return `
                        <li>
                            ${escapeHtml(item)}
                        </li>
                    `;
                }).join('')}
            </ol>

            ${
                type === 'different-building' && Array.isArray(path) && path.length > 0
                    ? `
                        <div
                            class="status-box"
                            style="
                                margin-top: 20px;
                                text-align: left;
                            "
                        >
                            <strong>🧭 Detail Ringkasan Jalur</strong>
                            <br><br>

                            <div>
                                Jarak Total: 
                                <strong>
                                    ${formatNavigationDistance(Number(totalDistance))}
                                </strong>
                            </div>

                            <br>

                            <div>Titik-titik Persimpangan:</div>

                            <ol
                                style="
                                    margin-top: 10px;
                                    padding-left: 20px;
                                "
                            >
                                ${path.map(function (point) {
                                    return `
                                        <li style="margin-bottom: 6px;">
                                            ${escapeHtml(point.name || 'Titik navigasi')}
                                        </li>
                                    `;
                                }).join('')}
                            </ol>
                        </div>

                        <!-- DENAH DAN GARIS NAVIGASI DITAMPILKAN DI SINI -->
                        <div style="margin-top: 24px;">
                            <h4 style="margin-bottom: 10px; color: #12372f;">🗺 Denah Jalur Navigasi</h4>
                            <div class="campus-map-wrapper">
                                <div id="nav-instruction-map" class="campus-map"></div>
                            </div>
                        </div>
                    `
                    : ''
            }

            <div class="navigation-actions" style="margin-top: 20px;">

                ${
                    selectedTarget?.type === 'room'
                        ? `
                            <button
                                type="button"
                                class="btn btn-secondary"
                                onclick="previewTargetFromNavigation()"
                            >
                                👁 Lihat Denah Ruangan Tujuan
                            </button>
                        `
                        : ''
                }

                <button
                    type="button"
                    class="btn btn-primary"
                    onclick="openTargetFromNavigation()"
                >
                    📍 Buka Lokasi Tujuan
                </button>

            </div>

        </div>
    `;

    if (type === 'different-building' && Array.isArray(path) && path.length > 0) {
        setTimeout(function () {
            renderNavInstructionMap('nav-instruction-map', path);
        }, 100);
    }
}


/* =========================================================
   RENDER MAP PADA INSTRUCTION PAGE (INTERAKTIF & JALUR LENGKAP)
   ========================================================= */

function renderNavInstructionMap(containerId, path)
{
    const mapElement = document.getElementById(containerId);
    if (!mapElement || !currentNavigationCampus) return;

    const buildings = Array.isArray(currentNavigationCampus.buildings) ? currentNavigationCampus.buildings : [];
    const campusAreas = Array.isArray(currentNavigationCampus.campus_areas) ? currentNavigationCampus.campus_areas : (Array.isArray(currentNavigationCampus.campusAreas) ? currentNavigationCampus.campusAreas : []);
    const navigationPoints = Array.isArray(currentNavigationCampus.navigation_points) ? currentNavigationCampus.navigation_points : (Array.isArray(currentNavigationCampus.navigationPoints) ? currentNavigationCampus.navigationPoints : []);
    const navigationPaths = Array.isArray(currentNavigationCampus.navigation_paths) ? currentNavigationCampus.navigation_paths : (Array.isArray(currentNavigationCampus.navigationPaths) ? currentNavigationCampus.navigationPaths : []);

    let html = '';

    campusAreas.forEach(function (area) {
        const x = Number(area.position_x || 0);
        const y = Number(area.position_y || 0);
        const width = Number(area.width || 200);
        const height = Number(area.height || 100);
        html += `
            <div class="public-campus-area" style="left:${(x/1000)*100}%; top:${(y/600)*100}%; width:${(width/1000)*100}%; height:${(height/600)*100}%;">
                <span class="public-campus-area-name">${escapeHtml(area.name)}</span>
            </div>
        `;
    });

    buildings.forEach(function (building) {
        const x = Number(building.position_x || 0);
        const y = Number(building.position_y || 0);
        const width = Number(building.width || 120);
        const height = Number(building.height || 80);
        const isTarget = selectedTarget?.building?.id === building.id;
        html += `
            <div class="public-building ${isTarget ? 'selected' : ''}" style="left:${(x/1000)*100}%; top:${(y/600)*100}%; width:${(width/1000)*100}%; height:${(height/600)*100}%;">
                ${escapeHtml(building.name)}
            </div>
        `;
    });

    navigationPoints.forEach(function (point) {
        const x = Number(point.position_x || 0);
        const y = Number(point.position_y || 0);
        const icon = getNavigationPointIcon(point.type);
        html += `
            <div 
                class="navigation-point type-${escapeAttribute(point.type)}" 
                style="left:${(x/1000)*100}%; top:${(y/600)*100}%; pointer-events: auto; cursor: pointer;"
                title="${escapeAttribute(point.name || 'Titik Navigasi')}"
                onclick="event.stopPropagation(); openNavigationPoint(${Number(point.id)})"
            >
                ${icon}
                <span class="navigation-point-label">${escapeHtml(point.name)}</span>
            </div>
        `;
    });

    mapElement.innerHTML = html;

    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', '0 0 1000 600');
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.style.cssText = 'position:absolute; inset:0; width:100%; height:100%; pointer-events:none; z-index:35;';

    navigationPaths.forEach(function (p) {
        const fromPoint = navigationPoints.find(item => Number(item.id) === Number(p.from_point_id));
        const toPoint = navigationPoints.find(item => Number(item.id) === Number(p.to_point_id));

        if (fromPoint && toPoint) {
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', Number(fromPoint.position_x));
            line.setAttribute('y1', Number(fromPoint.position_y));
            line.setAttribute('x2', Number(toPoint.position_x));
            line.setAttribute('y2', Number(toPoint.position_y));
            line.setAttribute('stroke', '#cbd5e1');
            line.setAttribute('stroke-width', '4');
            line.setAttribute('stroke-linecap', 'round');
            line.setAttribute('opacity', '0.6');
            svg.appendChild(line);
        }
    });

    if (Array.isArray(path) && path.length > 1) {
        for (let i = 0; i < path.length - 1; i++) {
            const from = path[i];
            const to = path[i + 1];
            const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
            line.setAttribute('x1', Number(from.position_x));
            line.setAttribute('y1', Number(from.position_y));
            line.setAttribute('x2', Number(to.position_x));
            line.setAttribute('y2', Number(to.position_y));
            line.setAttribute('stroke', '#2563eb');
            line.setAttribute('stroke-width', '8');
            line.setAttribute('stroke-linecap', 'round');
            line.setAttribute('stroke-linejoin', 'round');
            line.setAttribute('class', 'nav-path-active');
            line.setAttribute('opacity', '0.95');
            svg.appendChild(line);
        }
    }

    mapElement.appendChild(svg);
}


/* =========================================================
   BEDA KAMPUS
   ========================================================= */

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


/* =========================================================
   LUAR SEMUA KAMPUS
   ========================================================= */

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


/* =========================================================
   VERIFIKASI SUDAH SAMPAI
   ========================================================= */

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


    const locationId = Number(selectedTarget.location.id);


    openLocation(locationId);


    setTimeout(function () {
        drawInternalNavigationPath(selectedTarget.internalPath || []);
    }, 300);
}

function drawInternalNavigationPath(path)
{
    if (
        !Array.isArray(path) ||
        path.length === 0
    ) {
        console.warn(
            'Tidak ada jalur internal untuk ditampilkan.'
        );

        return;
    }

    const mapElement =
        document.getElementById(
            'campus-map'
        );


    if (!mapElement) {

        console.warn(
            'Elemen campus-map tidak ditemukan.'
        );

        return;

    }


    const oldRoute =
        mapElement.querySelector(
            '.sibermap-route-overlay'
        );


    if (oldRoute) {
        oldRoute.remove();
    }


    const svg =
        document.createElementNS(
            'http://www.w3.org/2000/svg',
            'svg'
        );


    svg.classList.add(
        'sibermap-route-overlay'
    );


    svg.setAttribute(
        'viewBox',
        '0 0 1000 600'
    );


    svg.setAttribute(
        'preserveAspectRatio',
        'none'
    );


    svg.style.position =
        'absolute';

    svg.style.left =
        '0';

    svg.style.top =
        '0';

    svg.style.width =
        '100%';

    svg.style.height =
        '100%';

    svg.style.pointerEvents =
        'none';

    svg.style.zIndex =
        '50';


    for (
        let index = 0;
        index < path.length - 1;
        index++
    ) {

        const from =
            path[index];

        const to =
            path[index + 1];


        const line =
            document.createElementNS(
                'http://www.w3.org/2000/svg',
                'line'
            );


        line.setAttribute(
            'x1',
            Number(from.position_x)
        );

        line.setAttribute(
            'y1',
            Number(from.position_y)
        );

        line.setAttribute(
            'x2',
            Number(to.position_x)
        );

        line.setAttribute(
            'y2',
            Number(to.position_y)
        );


        line.setAttribute(
            'stroke',
            '#2563eb'
        );

        line.setAttribute(
            'stroke-width',
            '8'
        );

        line.setAttribute(
            'stroke-linecap',
            'round'
        );

        line.setAttribute(
            'stroke-linejoin',
            'round'
        );

        line.setAttribute(
            'opacity',
            '0.85'
        );


        svg.appendChild(
            line
        );

    }


    mapElement.appendChild(
        svg
    );


    path.forEach(function (point) {

        const pointElement =
            document.querySelector(
                `.navigation-point[data-id="${point.id}"]`
            );


        if (pointElement) {

            pointElement.classList.add(
                'sibermap-route-point'
            );

        }

    });


    mapElement.scrollIntoView({
        behavior: 'smooth',
        block: 'center'
    });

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


/* =========================================================
   INIT
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {
    renderLocations();
});
</script>
</body>
</html>