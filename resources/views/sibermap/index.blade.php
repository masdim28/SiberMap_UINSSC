<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SiberMap UINSSC - Peta & Navigasi Kampus</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Pannellum 360° Viewer -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css" />
    <script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js">
    </script>

    <!-- Theme Initialization Script (Mode Cerah & Malam) -->
    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('sibermap-theme');
                if (savedTheme === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else if (savedTheme === 'light') {
                    document.documentElement.setAttribute('data-theme', 'light');
                } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                }
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <style>
        /* =========================================================
           RESET & GLOBAL DESIGN TOKENS
        ========================================================= */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --brand-primary: #047857;
            --brand-primary-dark: #064e3b;
            --brand-primary-light: #10b981;
            --brand-accent: #f59e0b;
            --brand-accent-dark: #d97706;
            --brand-accent-light: #fde68a;
            --surface-bg: #f8fafc;
            --surface-card: rgba(255, 255, 255, 0.95);
            --surface-border: rgba(226, 232, 240, 0.85);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --text-sub: #475569;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --shadow-subtle: 0 4px 14px rgba(0, 0, 0, 0.04);
            --shadow-card: 0 10px 25px -5px rgba(6, 78, 59, 0.06), 0 4px 12px rgba(0, 0, 0, 0.03);
            --shadow-card-hover: 0 20px 35px -10px rgba(6, 78, 59, 0.14), 0 8px 16px -4px rgba(245, 158, 11, 0.08);
            --shadow-glow: 0 0 20px rgba(5, 150, 105, 0.25);
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Plus Jakarta Sans', Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background:
                radial-gradient(1200px circle at 0% 0%, rgba(16, 185, 129, 0.08) 0%, transparent 60%),
                radial-gradient(1000px circle at 100% 100%, rgba(245, 158, 11, 0.07) 0%, transparent 50%),
                radial-gradient(800px circle at 50% 50%, rgba(6, 78, 59, 0.03) 0%, transparent 60%),
                var(--surface-bg);
            color: var(--text-main);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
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
           TOPBAR MODERN (GRADASI HIJAU SAGE - GOLD UINSSC)
        ========================================================= */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.96) 0%, rgba(4, 120, 87, 0.94) 55%, rgba(180, 83, 9, 0.94) 100%);
            border-bottom: 2px solid rgba(251, 191, 36, 0.4);
            box-shadow: 0 4px 25px rgba(6, 78, 59, 0.22);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .topbar-inner {
            width: 100%;
            max-width: 100%;
            min-height: 72px;
            padding: 10px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            cursor: pointer;
            user-select: none;
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            flex-shrink: 0;
        }

        .brand:hover {
            transform: translateY(-1px);
        }

        .brand-logo-container {
            position: relative;
            width: 48px;
            height: 48px;
            padding: 5px;
            border-radius: 14px;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.85) 0%, rgba(255, 255, 255, 0.15) 45%, rgba(203, 213, 225, 0.4) 60%, rgba(255, 255, 255, 0.75) 100%),
                linear-gradient(145deg, #ffffff 0%, #e2e8f0 20%, #cbd5e1 45%, #94a3b8 55%, #e2e8f0 78%, #ffffff 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 4px 10px rgba(0, 0, 0, 0.3),
                0 8px 18px rgba(0, 0, 0, 0.22),
                inset 0 2px 2px rgba(255, 255, 255, 1),
                inset 0 -3px 4px rgba(71, 85, 105, 0.5),
                inset 2px 0 3px rgba(255, 255, 255, 0.8),
                inset -2px 0 3px rgba(100, 116, 139, 0.45);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
            flex-shrink: 0;
        }

        .brand-logo-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 48%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.7) 0%, rgba(255, 255, 255, 0.05) 100%);
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            pointer-events: none;
        }

        .brand:hover .brand-logo-container {
            transform: translateY(-1px) scale(1.05);
            border-color: #ffffff;
            box-shadow:
                0 6px 14px rgba(0, 0, 0, 0.35),
                0 12px 24px rgba(0, 0, 0, 0.28),
                inset 0 2px 3px rgba(255, 255, 255, 1),
                inset 0 -3px 5px rgba(51, 65, 85, 0.6),
                inset 2px 0 3px rgba(255, 255, 255, 0.9),
                inset -2px 0 3px rgba(71, 85, 105, 0.5);
        }

        .brand-logo-img {
            position: relative;
            z-index: 1;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 2px 3px rgba(0, 0, 0, 0.25));
        }

        .brand-text strong {
            display: block;
            color: #ffffff;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.22);
        }

        .brand-text span {
            display: block;
            margin-top: 3px;
            color: var(--brand-accent-light);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* Search Area */
        .search-area {
            position: relative;
            width: min(520px, 46vw);
            flex: 0 1 520px;
        }

        .search-box {
            width: 100%;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(251, 191, 36, 0.55);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .search-box:focus-within {
            background: #ffffff;
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.28), 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .search-icon {
            width: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #047857;
            font-size: 17px;
        }

        #search-input {
            flex: 1;
            min-width: 0;
            height: 44px;
            padding: 0 14px 0 0;
            border: none;
            outline: none;
            background: transparent;
            color: #064e3b;
            font-weight: 600;
            font-size: 14px;
        }

        #search-input::placeholder {
            color: #059669;
            opacity: 0.75;
            font-weight: 500;
        }

        .search-results {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            z-index: 2000;
            max-height: 480px;
            overflow-y: auto;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.16);
            display: none;
        }

        .search-results.active {
            display: block;
            animation: searchFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* =========================================================
           TOPBAR ACTIONS & THEME TOGGLE (POJOK KANAN ATAS)
        ========================================================= */
        .topbar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        .theme-toggle-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 15px;
            border-radius: 999px;
            border: 1px solid rgba(251, 191, 36, 0.55);
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
            white-space: nowrap;
        }

        .theme-toggle-btn:hover {
            background: rgba(255, 255, 255, 0.32);
            border-color: #f59e0b;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.35);
        }

        .theme-toggle-icon {
            font-size: 14px;
            line-height: 1;
            display: inline-block;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .theme-toggle-btn:hover .theme-toggle-icon {
            transform: scale(1.22) rotate(15deg);
        }

        [data-theme="dark"] .theme-toggle-btn {
            background: rgba(15, 23, 42, 0.75);
            border-color: rgba(251, 191, 36, 0.65);
            color: #fde68a;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        [data-theme="dark"] .theme-toggle-btn:hover {
            background: rgba(30, 41, 59, 0.95);
            border-color: #f59e0b;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
        }

        /* =========================================================
           DARK MODE STYLES (MODE MALAM)
        ========================================================= */
        [data-theme="dark"] {
            --brand-primary: #10b981;
            --brand-primary-dark: #059669;
            --brand-primary-light: #34d399;
            --brand-accent: #fbbf24;
            --brand-accent-dark: #f59e0b;
            --brand-accent-light: #fef08a;
            --surface-bg: #090d16;
            --surface-card: rgba(15, 23, 42, 0.94);
            --surface-border: rgba(51, 65, 85, 0.65);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-sub: #cbd5e1;
            --shadow-subtle: 0 4px 14px rgba(0, 0, 0, 0.45);
            --shadow-card: 0 10px 25px -5px rgba(0, 0, 0, 0.55), 0 4px 12px rgba(0, 0, 0, 0.35);
            --shadow-card-hover: 0 20px 35px -10px rgba(0, 0, 0, 0.75), 0 8px 16px -4px rgba(245, 158, 11, 0.2);
        }

        [data-theme="dark"] body {
            background:
                radial-gradient(1200px circle at 0% 0%, rgba(16, 185, 129, 0.12) 0%, transparent 60%),
                radial-gradient(1000px circle at 100% 100%, rgba(245, 158, 11, 0.08) 0%, transparent 50%),
                radial-gradient(800px circle at 50% 50%, rgba(6, 78, 59, 0.15) 0%, transparent 60%),
                #090d16;
            color: #f8fafc;
        }

        /* Topbar & Search in Dark Mode */
        [data-theme="dark"] .topbar {
            background: linear-gradient(135deg, rgba(2, 44, 34, 0.98) 0%, rgba(6, 78, 59, 0.96) 55%, rgba(69, 26, 3, 0.96) 100%);
            border-bottom: 2px solid rgba(245, 158, 11, 0.3);
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.4);
        }

        [data-theme="dark"] .search-box {
            background: rgba(15, 23, 42, 0.88);
            border-color: rgba(245, 158, 11, 0.4);
        }

        [data-theme="dark"] .search-box:focus-within {
            background: rgba(15, 23, 42, 0.98);
            border-color: #fbbf24;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.25), 0 8px 20px rgba(0, 0, 0, 0.5);
        }

        [data-theme="dark"] #search-input {
            color: #f8fafc;
        }

        [data-theme="dark"] #search-input::placeholder {
            color: #6ee7b7;
            opacity: 0.85;
        }

        [data-theme="dark"] .search-icon {
            color: #34d399;
        }

        [data-theme="dark"] .search-results {
            background: rgba(15, 23, 42, 0.98);
            border-color: #334155;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        }

        [data-theme="dark"] .search-result-item:hover {
            background: rgba(30, 41, 59, 0.85);
        }

        [data-theme="dark"] .search-result-name {
            color: #f8fafc;
        }

        [data-theme="dark"] .search-result-meta {
            color: #94a3b8;
        }

        [data-theme="dark"] .search-empty,
        [data-theme="dark"] .search-loading {
            color: #94a3b8;
        }

        /* Hero & Section Header */
        [data-theme="dark"] .hero-badge {
            background: rgba(16, 185, 129, 0.16);
            border-color: rgba(52, 211, 153, 0.35);
            color: #6ee7b7;
        }

        [data-theme="dark"] .hero-title,
        [data-theme="dark"] .section-header h2,
        [data-theme="dark"] #campus-title,
        [data-theme="dark"] #building-title,
        [data-theme="dark"] #floor-title,
        [data-theme="dark"] #room-title {
            color: #f8fafc;
        }

        [data-theme="dark"] .section-header p {
            color: #94a3b8;
        }

        /* Buttons */
        [data-theme="dark"] .btn-light {
            background: rgba(30, 41, 59, 0.85);
            color: #e2e8f0;
            border-color: #334155;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        [data-theme="dark"] .btn-light:hover {
            background: rgba(51, 65, 85, 0.9);
            color: #ffffff;
            border-color: #475569;
        }

        /* Breadcrumbs */
        [data-theme="dark"] .breadcrumb {
            background: rgba(15, 23, 42, 0.85);
            border-color: rgba(51, 65, 85, 0.7);
            color: #94a3b8;
        }

        [data-theme="dark"] .breadcrumb button {
            color: #34d399;
        }

        [data-theme="dark"] .breadcrumb button:hover {
            background: rgba(6, 78, 59, 0.35);
        }

        [data-theme="dark"] .breadcrumb-separator {
            color: #64748b;
        }

        /* Cards & Grids */
        [data-theme="dark"] .location-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.95) 0%, rgba(10, 16, 30, 0.98) 100%);
            border-color: rgba(51, 65, 85, 0.7);
            box-shadow: 0 10px 30px -8px rgba(0, 0, 0, 0.45);
        }

        [data-theme="dark"] .location-card::after {
            background: radial-gradient(circle, rgba(16, 185, 129, 0.18) 0%, transparent 70%);
        }

        [data-theme="dark"] .location-card:hover {
            border-color: rgba(52, 211, 153, 0.45);
            box-shadow: 0 22px 42px -10px rgba(0, 0, 0, 0.6), 0 0 20px rgba(16, 185, 129, 0.15);
        }

        [data-theme="dark"] .location-icon-box {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.55) 0%, rgba(4, 120, 87, 0.4) 100%);
            border-color: rgba(52, 211, 153, 0.35);
            color: #34d399;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35), inset 0 1px 1px rgba(52, 211, 153, 0.3);
        }

        [data-theme="dark"] .location-badge-pill {
            background: rgba(6, 78, 59, 0.35);
            border-color: rgba(52, 211, 153, 0.3);
            color: #6ee7b7;
        }

        [data-theme="dark"] .location-title-text {
            color: #f8fafc;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
        }

        [data-theme="dark"] .location-card:hover .location-title-text {
            color: #6ee7b7;
        }

        [data-theme="dark"] .location-desc {
            color: #94a3b8;
        }

        [data-theme="dark"] .location-card-footer {
            border-top-color: rgba(51, 65, 85, 0.65);
        }

        [data-theme="dark"] .location-stat {
            color: #cbd5e1;
        }

        [data-theme="dark"] .location-stat-info strong {
            color: #f1f5f9;
        }

        [data-theme="dark"] .location-action-btn {
            color: #34d399;
        }

        [data-theme="dark"] .location-card:hover .location-action-btn {
            color: #fbbf24;
        }

        /* Map Card & Toolbar */
        [data-theme="dark"] .map-card {
            background: rgba(15, 23, 42, 0.92);
            border-color: rgba(51, 65, 85, 0.65);
        }

        [data-theme="dark"] .map-toolbar {
            background: rgba(15, 23, 42, 0.85);
            border-color: #334155;
        }

        [data-theme="dark"] .map-toolbar-info {
            color: #94a3b8;
        }

        [data-theme="dark"] .legend {
            background: rgba(15, 23, 42, 0.88);
            border-color: #334155;
            color: #cbd5e1;
        }

        /* Map Canvas */
        [data-theme="dark"] .campus-map-wrapper,
        [data-theme="dark"] .floor-map-wrapper,
        [data-theme="dark"] .start-campus-map-wrapper {
            background: #090d16;
            border-color: #1e293b;
        }

        [data-theme="dark"] .campus-map,
        [data-theme="dark"] .floor-map,
        [data-theme="dark"] .start-campus-map,
        [data-theme="dark"] .navigation-floor-map {
            background-color: #090d16;
            background-image:
                linear-gradient(rgba(16, 185, 129, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(16, 185, 129, 0.08) 1px, transparent 1px);
        }

        [data-theme="dark"] .map-floating-controls {
            background: rgba(15, 23, 42, 0.9);
            border-color: #334155;
        }

        [data-theme="dark"] .map-ctrl-btn {
            color: #e2e8f0;
        }

        [data-theme="dark"] .map-ctrl-btn:hover {
            background: rgba(51, 65, 85, 0.65);
        }

        [data-theme="dark"] .map-zoom-level {
            color: #94a3b8;
        }

        /* Floor Cards & Switcher */
        [data-theme="dark"] .floor-card {
            background: rgba(15, 23, 42, 0.9);
            border-color: #334155;
        }

        [data-theme="dark"] .floor-number {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.45) 0%, rgba(4, 120, 87, 0.55) 100%);
            border-color: rgba(52, 211, 153, 0.3);
            color: #34d399;
        }

        [data-theme="dark"] .floor-switcher-bar {
            background: rgba(15, 23, 42, 0.9);
            border-color: #334155;
        }

        [data-theme="dark"] .floor-tab-btn {
            background: rgba(30, 41, 59, 0.85);
            border-color: #334155;
            color: #cbd5e1;
        }

        [data-theme="dark"] .floor-tab-btn:hover {
            background: rgba(6, 78, 59, 0.45);
            color: #34d399;
            border-color: #059669;
        }

        [data-theme="dark"] .floor-tab-btn.active {
            background: #059669;
            color: #ffffff;
            border-color: #059669;
        }

        /* Rooms on Canvas & Detail */
        [data-theme="dark"] .public-room {
            background: rgba(15, 23, 42, 0.94);
            border-color: #14b8a6;
            color: #5eead4;
        }

        [data-theme="dark"] .public-room:hover {
            background: rgba(19, 78, 74, 0.9);
            border-color: #2dd4bf;
        }

        [data-theme="dark"] .room-description {
            color: #cbd5e1;
        }

        /* Navigation & Instructions */
        [data-theme="dark"] .navigation-panel {
            background: linear-gradient(135deg, rgba(6, 78, 59, 0.28) 0%, rgba(15, 23, 42, 0.9) 100%);
            border-color: rgba(5, 150, 105, 0.4);
            color: #f1f5f9;
        }

        [data-theme="dark"] .navigation-panel h3 {
            color: #6ee7b7;
        }

        [data-theme="dark"] .navigation-panel p {
            color: #cbd5e1;
        }

        [data-theme="dark"] .start-form {
            background: rgba(15, 23, 42, 0.9);
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .route-step-card,
        [data-theme="dark"] .transit-switch-card,
        [data-theme="dark"] .inter-building-journey-header {
            background: rgba(15, 23, 42, 0.92) !important;
            border-color: rgba(51, 65, 85, 0.65) !important;
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .route-step-card strong,
        [data-theme="dark"] .transit-switch-title {
            color: #f8fafc !important;
        }

        [data-theme="dark"] .route-step-card p,
        [data-theme="dark"] .transit-switch-desc {
            color: #94a3b8 !important;
        }

        /* =========================================================
           DARK MODE: NAVIGASI PANEL (STATUS BOX, FORM, STEPPER)
        ========================================================= */

        /* Status Boxes */
        [data-theme="dark"] .status-box {
            color: #f1f5f9;
        }

        [data-theme="dark"] .status-info {
            background: rgba(30, 64, 175, 0.25);
            color: #bfdbfe;
            border-color: rgba(59, 130, 246, 0.4);
        }

        [data-theme="dark"] .status-success {
            background: rgba(6, 78, 59, 0.35);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, 0.4);
        }

        [data-theme="dark"] .status-warning {
            background: rgba(120, 53, 15, 0.35);
            color: #fde68a;
            border-color: rgba(245, 158, 11, 0.4);
        }

        [data-theme="dark"] .status-error {
            background: rgba(127, 29, 29, 0.35);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.4);
        }

        /* Cross Campus Journey Panel */
        [data-theme="dark"] .cross-campus-journey-panel {
            background: rgba(15, 23, 42, 0.92);
            border-color: rgba(51, 65, 85, 0.65);
            color: #f1f5f9;
        }

        [data-theme="dark"] .cross-campus-journey-panel h3 {
            color: #6ee7b7 !important;
        }

        [data-theme="dark"] .cross-campus-journey-panel p {
            color: #cbd5e1 !important;
        }

        /* Journey Stepper Bar */
        [data-theme="dark"] .journey-stepper-bar {
            background: rgba(15, 23, 42, 0.7);
            border-color: rgba(51, 65, 85, 0.65);
        }

        [data-theme="dark"] .journey-step-cell {
            color: #94a3b8;
        }

        [data-theme="dark"] .journey-step-cell.completed {
            background: rgba(7, 89, 133, 0.35);
            color: #7dd3fc;
        }

        /* Floor Stepper (Indoor Multi-Floor) */
        [data-theme="dark"] .floor-step-item {
            background: rgba(30, 41, 59, 0.9);
            border-color: rgba(51, 65, 85, 0.65);
            color: #cbd5e1;
        }

        [data-theme="dark"] .floor-step-item:hover {
            border-color: #10b981;
        }

        [data-theme="dark"] .floor-step-item.completed {
            background: rgba(6, 78, 59, 0.35);
            border-color: rgba(16, 185, 129, 0.5);
            color: #6ee7b7;
        }

        [data-theme="dark"] .step-circle {
            background: rgba(51, 65, 85, 0.8);
            color: #cbd5e1;
        }

        /* Stage Instruction Card */
        [data-theme="dark"] .stage-instruction-card {
            background: rgba(15, 23, 42, 0.92);
            border-color: rgba(51, 65, 85, 0.65);
            color: #f1f5f9;
        }

        [data-theme="dark"] .instruction-main-text {
            color: #e2e8f0;
        }

        [data-theme="dark"] .instruction-tag {
            background: rgba(7, 89, 133, 0.4);
            color: #7dd3fc;
        }

        [data-theme="dark"] .instruction-tag.stair-direct {
            background: rgba(120, 53, 15, 0.45);
            color: #fde68a;
            border-color: rgba(245, 158, 11, 0.45);
        }

        [data-theme="dark"] .instruction-callout-direct {
            background: rgba(120, 53, 15, 0.3);
            border-color: rgba(245, 158, 11, 0.4);
            color: #fde68a;
        }

        /* Outdoor Segments Card */
        [data-theme="dark"] .outdoor-segments-card {
            background: rgba(15, 23, 42, 0.92);
            border-color: rgba(51, 65, 85, 0.65);
            color: #f1f5f9;
        }

        [data-theme="dark"] .outdoor-segments-header {
            border-bottom-color: rgba(51, 65, 85, 0.6);
        }

        [data-theme="dark"] .outdoor-segments-title {
            color: #6ee7b7;
        }

        [data-theme="dark"] .outdoor-segments-total-badge {
            background: rgba(6, 78, 59, 0.4);
            color: #6ee7b7;
            border-color: rgba(16, 185, 129, 0.45);
        }

        [data-theme="dark"] .outdoor-segment-item {
            background: rgba(30, 41, 59, 0.7);
            border-color: rgba(51, 65, 85, 0.5);
        }

        [data-theme="dark"] .outdoor-segment-item:hover {
            background: rgba(6, 78, 59, 0.3);
            border-color: rgba(16, 185, 129, 0.4);
        }

        [data-theme="dark"] .outdoor-segment-endpoints {
            color: #e2e8f0;
        }

        [data-theme="dark"] .outdoor-segment-dist {
            background: rgba(7, 89, 133, 0.4);
            color: #7dd3fc;
            border-color: rgba(56, 189, 248, 0.35);
        }

        /* Manual Navigation Form */
        [data-theme="dark"] .manual-navigation-title {
            color: #6ee7b7;
        }

        [data-theme="dark"] .manual-navigation-field label {
            color: #cbd5e1;
        }

        [data-theme="dark"] .navigation-select {
            background: rgba(15, 23, 42, 0.9);
            border-color: rgba(51, 65, 85, 0.8);
            color: #f1f5f9;
        }

        [data-theme="dark"] .navigation-select:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.25);
        }

        [data-theme="dark"] .navigation-select option {
            background: #0f172a;
            color: #f1f5f9;
        }

        /* Start type buttons */
        [data-theme="dark"] .start-type-button {
            background: rgba(30, 41, 59, 0.85);
            border-color: rgba(51, 65, 85, 0.65);
            color: #cbd5e1;
        }

        [data-theme="dark"] .start-type-button.active {
            background: rgba(6, 78, 59, 0.55);
            border-color: #059669;
            color: #6ee7b7;
        }

        /* btn-secondary dark */
        [data-theme="dark"] .btn-secondary {
            background: rgba(6, 78, 59, 0.35);
            color: #6ee7b7;
            border-color: rgba(5, 150, 105, 0.4);
        }

        [data-theme="dark"] .btn-secondary:hover {
            background: rgba(6, 78, 59, 0.55);
            border-color: #059669;
            color: #a7f3d0;
        }

        /* Map toolbar text hardcoded colors in dark */
        [data-theme="dark"] .map-toolbar span[style*="color:#064e3b"],
        [data-theme="dark"] .map-toolbar span[style*="color: #064e3b"] {
            color: #6ee7b7 !important;
        }

        /* Hardcoded inline-style overrides for nav headings */
        [data-theme="dark"] h3[style*="color:#064e3b"],
        [data-theme="dark"] h3[style*="color: #064e3b"] {
            color: #6ee7b7 !important;
        }

        [data-theme="dark"] p[style*="color:#475569"],
        [data-theme="dark"] p[style*="color: #475569"],
        [data-theme="dark"] p[style*="color:#64748b"],
        [data-theme="dark"] p[style*="color: #64748b"] {
            color: #94a3b8 !important;
        }

        /* Transition switch cards using-stair / using-mixed in dark */
        [data-theme="dark"] .transit-switch-card.using-stair {
            background: rgba(120, 53, 15, 0.3) !important;
            border-color: rgba(245, 158, 11, 0.4) !important;
        }

        [data-theme="dark"] .transit-switch-card.using-mixed {
            background: rgba(76, 29, 149, 0.3) !important;
            border-color: rgba(196, 181, 253, 0.4) !important;
        }

        [data-theme="dark"] .transit-switch-card.using-stair .transit-switch-title {
            color: #fde68a !important;
        }

        [data-theme="dark"] .transit-switch-card.using-stair .transit-switch-desc {
            color: #fcd34d !important;
        }

        [data-theme="dark"] .transit-switch-card.using-mixed .transit-switch-title {
            color: #e9d5ff !important;
        }

        /* Panel & Detail Row (Room / Building / Floor Info) */
        [data-theme="dark"] .panel {
            color: #f1f5f9;
        }

        [data-theme="dark"] .panel h3 {
            color: #6ee7b7 !important;
        }

        [data-theme="dark"] .detail-row {
            background: rgba(30, 41, 59, 0.85) !important;
            border-color: rgba(51, 65, 85, 0.6) !important;
        }

        [data-theme="dark"] .detail-row span {
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .detail-row strong {
            color: #f1f5f9 !important;
        }

        [data-theme="dark"] .no-image {
            background: rgba(15, 23, 42, 0.7) !important;
            color: #64748b !important;
        }

        [data-theme="dark"] .building-image {
            background: rgba(15, 23, 42, 0.7) !important;
        }

        [data-theme="dark"] #room-detail-panel h2,
        [data-theme="dark"] #room-detail-panel .panel-title,
        [data-theme="dark"] #room-info-title {
            color: #6ee7b7 !important;
        }

        /* Modals */
        [data-theme="dark"] .modal-content,
        [data-theme="dark"] .tutorial-modal {
            background: #0f172a;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .modal-close,
        [data-theme="dark"] .tutorial-close-btn {
            background: #1e293b;
            border-color: #334155;
            color: #94a3b8;
        }

        [data-theme="dark"] .modal-close:hover,
        [data-theme="dark"] .tutorial-close-btn:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        [data-theme="dark"] .tutorial-modal-header {
            background: linear-gradient(135deg, #090d16 0%, #0f172a 100%);
            border-color: #334155;
        }

        [data-theme="dark"] .tutorial-header-text h3 {
            color: #f8fafc;
        }

        [data-theme="dark"] .tutorial-header-text p {
            color: #94a3b8;
        }

        [data-theme="dark"] .tutorial-nav-tabs {
            background: #090d16;
            border-color: #1e293b;
        }

        [data-theme="dark"] .tutorial-tab-pill {
            background: #1e293b;
            border-color: #334155;
            color: #cbd5e1;
        }

        [data-theme="dark"] .tutorial-step-card {
            background: rgba(15, 23, 42, 0.88);
            border-color: rgba(51, 65, 85, 0.75);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.45);
        }

        [data-theme="dark"] .tutorial-step-title {
            color: #f8fafc;
        }

        [data-theme="dark"] .tutorial-step-desc {
            color: #94a3b8;
        }

        [data-theme="dark"] .tutorial-modal-footer {
            background: #090d16;
            border-color: #1e293b;
        }

        /* Footer */
        [data-theme="dark"] .site-footer {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.9) 0%, rgba(9, 13, 22, 0.98) 100%);
            border-color: rgba(51, 65, 85, 0.6);
        }

        [data-theme="dark"] .site-footer-brand-text {
            color: #34d399;
        }

        [data-theme="dark"] .site-footer-copyright {
            color: #94a3b8;
        }

        [data-theme="dark"] .site-footer-copyright strong {
            color: #f1f5f9;
        }

        @keyframes searchFadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .search-empty {
            padding: 24px;
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
        }

        .search-result {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s ease;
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
            padding: 4px 10px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #047857;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .search-result-type.search-result-type-area {
            background: #fef3c7;
            color: #b45309;
        }

        .search-result-name {
            font-weight: 800;
            color: var(--text-main);
            font-size: 16px;
        }

        .search-result-info {
            margin-top: 4px;
            color: var(--text-muted);
            font-size: 13px;
            line-height: 1.5;
        }

        .search-result-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        /* =========================================================
           BUTTONS MODERN
        ========================================================= */
        .btn {
            border: none;
            border-radius: 999px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
            text-decoration: none;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.09);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #047857 0%, #064e3b 100%);
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4);
        }

        .btn-secondary {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid rgba(5, 150, 105, 0.2);
        }

        .btn-secondary:hover {
            background: #d1fae5;
            border-color: #059669;
        }

        .btn-danger {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-dark {
            background: #0f172a;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
        }

        .btn-light {
            background: #ffffff;
            color: #334155;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .btn-light:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        /* =========================================================
           MAIN CONTAINER & HERO SECTION
        ========================================================= */
        .main {
            flex: 1 0 auto;
            width: min(1240px, calc(100% - 32px));
            margin: 0 auto;
            padding: 28px 0 60px;
        }

        /* =========================================================
           FOOTER HAK CIPTA WEB (PUSTIKOM UINSSC)
        ========================================================= */
        .site-footer {
            margin-top: auto;
            width: 100%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.8) 0%, rgba(241, 245, 249, 0.95) 100%);
            border-top: 1px solid var(--surface-border);
            padding: 22px 0;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.02);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            position: relative;
            z-index: 100;
        }

        .site-footer-inner {
            width: min(1240px, calc(100% - 32px));
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .site-footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .site-footer-logo {
            width: 28px;
            height: 28px;
            object-fit: contain;
        }

        .site-footer-brand-text {
            font-size: 13px;
            font-weight: 700;
            color: var(--brand-primary-dark);
            letter-spacing: -0.01em;
        }

        .site-footer-copyright {
            margin: 0;
            font-size: 12.5px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .site-footer-copyright strong {
            color: var(--text-main);
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .site-footer {
                padding: 18px 0;
            }

            .site-footer-inner {
                width: calc(100% - 20px);
                flex-direction: column;
                justify-content: center;
                text-align: center;
                gap: 8px;
            }

            .site-footer-copyright {
                font-size: 11.5px;
            }
        }

        .hero-section {
            margin-bottom: 28px;
            animation: viewFadeIn 0.3s ease-out;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(5, 150, 105, 0.1);
            border: 1px solid rgba(5, 150, 105, 0.25);
            color: #047857;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 8px #10b981;
            animation: pulseDot 2s infinite;
        }

        /* =========================================================
           GLOBAL LOADING & SPLASH SCREEN WITH PULSING BADGE
        ========================================================= */
        #global-loader,
        #splash-screen {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: radial-gradient(ellipse at center, rgba(13, 33, 55, 0.95) 0%, rgba(6, 18, 32, 0.97) 60%, rgba(3, 12, 23, 0.99) 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.5s ease;
        }

        #global-loader.loader-hidden,
        #splash-screen.splash-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;
            max-width: 90vw;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #global-loader.loader-hidden .loader-content,
        #splash-screen.splash-hidden .loader-content {
            transform: scale(0.92);
        }

        .loader-logo-wrap,
        .splash-logo-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            width: 220px;
            height: 220px;
        }

        /* Ring denyut luar memancar */
        .loader-ring,
        .splash-ring {
            position: absolute;
            border-radius: 50%;
            border: 2px solid rgba(16, 185, 129, 0.55);
            animation: loaderRingPulse 2s ease-out infinite;
        }

        .loader-ring:nth-child(1),
        .splash-ring:nth-child(1) {
            width: 170px;
            height: 170px;
            animation-delay: 0s;
        }

        .loader-ring:nth-child(2),
        .splash-ring:nth-child(2) {
            width: 220px;
            height: 220px;
            border-color: rgba(16, 185, 129, 0.35);
            animation-delay: 0.45s;
        }

        .loader-ring:nth-child(3),
        .splash-ring:nth-child(3) {
            width: 270px;
            height: 270px;
            border-color: rgba(16, 185, 129, 0.18);
            animation-delay: 0.9s;
        }

        @keyframes loaderRingPulse {
            0% {
                transform: scale(0.8);
                opacity: 0.95;
            }
            100% {
                transform: scale(1.35);
                opacity: 0;
            }
        }

        /* Logo badge berdenyut */
        .loader-logo-img,
        .splash-logo-img {
            width: 140px;
            height: 140px;
            object-fit: contain;
            position: relative;
            z-index: 2;
            animation: loaderLogoPulse 1.8s ease-in-out infinite;
            filter: drop-shadow(0 0 28px rgba(16, 185, 129, 0.55)) drop-shadow(0 0 60px rgba(16, 185, 129, 0.25));
        }

        @keyframes loaderLogoPulse {
            0%, 100% {
                transform: scale(1);
                filter: drop-shadow(0 0 24px rgba(16, 185, 129, 0.5)) drop-shadow(0 0 60px rgba(16, 185, 129, 0.2));
            }
            50% {
                transform: scale(1.08);
                filter: drop-shadow(0 0 42px rgba(16, 185, 129, 0.8)) drop-shadow(0 0 85px rgba(16, 185, 129, 0.4));
            }
        }

        .loader-title,
        .splash-title {
            font-family: inherit;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #ffffff;
            margin: 0 0 6px;
            text-align: center;
        }

        .loader-title span,
        .splash-title span {
            background: linear-gradient(90deg, #10b981, #34d399, #6ee7b7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .loader-sub,
        .splash-sub {
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.3px;
            color: rgba(226, 232, 240, 0.8);
            margin: 0 0 24px;
            max-width: 360px;
            line-height: 1.5;
            text-align: center;
        }

        .loader-dots,
        .splash-dots {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .loader-dot,
        .splash-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            animation: loaderDotBounce 1.2s ease-in-out infinite;
        }

        .loader-dot:nth-child(2),
        .splash-dot:nth-child(2) { animation-delay: 0.15s; }
        .loader-dot:nth-child(3),
        .splash-dot:nth-child(3) { animation-delay: 0.30s; }

        @keyframes loaderDotBounce {
            0%, 80%, 100% {
                transform: scale(1);
                opacity: 0.45;
            }
            40% {
                transform: scale(1.4);
                opacity: 1;
            }
        }

        /* Inline pulse loader for panels */
        .inline-pulse-loader {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 38px 20px;
            text-align: center;
        }

        .inline-pulse-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 140px;
            height: 140px;
            margin-bottom: 16px;
        }

        .inline-pulse-ring {
            position: absolute;
            border-radius: 50%;
            border: 2px solid rgba(16, 185, 129, 0.4);
            animation: loaderRingPulse 2s ease-out infinite;
            width: 130px;
            height: 130px;
        }

        .inline-pulse-img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            animation: loaderLogoPulse 1.8s ease-in-out infinite;
            filter: drop-shadow(0 0 20px rgba(16, 185, 129, 0.5));
        }

        @keyframes pulseDot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(0.85);
            }
        }

        .hero-title {
            margin: 0;
            color: #064e3b;
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
        }

        .text-gradient {
            background: linear-gradient(135deg, #047857 0%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            margin: 10px 0 0;
            color: var(--text-muted);
            font-size: clamp(14px, 1.8vw, 16px);
            line-height: 1.6;
            max-width: 720px;
        }

        .page-title {
            margin-bottom: 24px;
        }

        .page-title h1 {
            margin: 0;
            color: #064e3b;
            font-size: clamp(26px, 4vw, 40px);
            font-weight: 800;
            line-height: 1.15;
        }

        .page-title p {
            margin: 9px 0 0;
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.6;
        }

        /* =========================================================
           VIEW SYSTEM
        ========================================================= */
        .view {
            display: none;
            opacity: 0;
        }

        .view.active {
            display: block;
            opacity: 1;
            animation: viewFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes viewFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================================================
           LOCATION CARDS (PILIHAN LOKASI MODERN)
        ========================================================= */
        .location-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .location-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 235px;
            padding: 26px;
            background: linear-gradient(145deg, #ffffff 0%, #fbfdfc 100%);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 22px;
            box-shadow: 0 10px 28px -8px rgba(15, 23, 42, 0.06), 0 4px 12px rgba(5, 150, 105, 0.04);
            transition: all 0.32s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            overflow: hidden;
        }

        .location-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #059669 0%, #10b981 50%, #f59e0b 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .location-card::after {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, transparent 70%);
            pointer-events: none;
            opacity: 0.6;
            transition: all 0.35s ease;
        }

        .location-card:hover {
            transform: translateY(-7px);
            border-color: rgba(16, 185, 129, 0.45);
            box-shadow: 0 22px 38px -12px rgba(5, 150, 105, 0.18), 0 8px 16px -6px rgba(0, 0, 0, 0.05);
        }

        .location-card:hover::before {
            opacity: 1;
        }

        .location-card:hover::after {
            transform: scale(1.3);
            opacity: 0.9;
        }

        .location-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .location-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 50%, #a7f3d0 100%);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #047857;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.9);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .location-card:hover .location-icon-box {
            transform: scale(1.08) rotate(-2deg);
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.22);
            color: #065f46;
        }

        .location-card-icon {
            width: 24px;
            height: 24px;
        }

        .location-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(4, 120, 87, 0.08);
            border: 1px solid rgba(5, 150, 105, 0.18);
            color: #047857;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .location-badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 8px #10b981;
            animation: pulseDot 2s infinite;
        }

        .location-title-wrap {
            margin-bottom: 8px;
        }

        .location-title {
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .location-title-text {
            color: #064e3b;
            font-size: 21px;
            font-weight: 850;
            letter-spacing: -0.025em;
            line-height: 1.28;
            transition: color 0.25s ease, transform 0.25s ease;
        }

        .location-card:hover .location-title-text {
            color: #047857;
            transform: translateX(2px);
        }

        .location-title-accent {
            height: 3px;
            width: 32px;
            background: linear-gradient(90deg, #059669 0%, #f59e0b 100%);
            border-radius: 3px;
            transition: width 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .location-card:hover .location-title-accent {
            width: 58px;
        }

        .location-desc {
            margin: 0 0 18px 0;
            color: #64748b;
            font-size: 13.5px;
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .location-card-footer {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(226, 232, 240, 0.85);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .location-stat {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        .location-stat-info strong {
            color: #0f172a;
            font-weight: 800;
        }

        .location-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #047857;
            font-size: 13px;
            font-weight: 750;
            transition: all 0.25s ease;
        }

        .location-card:hover .location-action-btn {
            color: #d97706;
            transform: translateX(4px);
        }

        /* =========================================================
           BREADCRUMB MODERN (PILL STYLE)
        ========================================================= */
        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-bottom: 20px;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 999px;
            width: fit-content;
            max-width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .breadcrumb button {
            border: none;
            padding: 4px 8px;
            border-radius: 6px;
            background: transparent;
            color: #047857;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s;
        }

        .breadcrumb button:hover {
            background: #ecfdf5;
        }

        .breadcrumb-separator {
            color: #cbd5e1;
            font-weight: 400;
            margin: 0 2px;
        }

        /* =========================================================
           SECTION HEADER
        ========================================================= */
        .section-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 20px;
        }

        .section-header h2 {
            margin: 0;
            color: #064e3b;
            font-size: clamp(22px, 3vw, 28px);
            font-weight: 800;
            line-height: 1.2;
        }

        .section-header p {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
        }

        .section-header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* =========================================================
           MAP CARD & VIEWPORTS (CAMPUS & FLOOR MAPS)
        ========================================================= */
        .map-card {
            padding: 20px;
            background: var(--surface-card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-card);
        }

        .map-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .map-toolbar-info {
            margin-left: auto;
            color: var(--text-muted);
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Interactive Map Viewport Containers with Touch/Pan/Zoom */
        .campus-map-wrapper,
        .floor-map-wrapper,
        .start-campus-map-wrapper {
            position: relative;
            width: 100%;
            height: clamp(380px, 60vh, 620px);
            overflow: hidden;
            border: 1px solid #cfe3da;
            border-radius: var(--radius-lg);
            background: #eef7f4;
            touch-action: none;
            user-select: none;
            -webkit-user-select: none;
            cursor: grab;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .campus-map-wrapper:active,
        .floor-map-wrapper:active,
        .start-campus-map-wrapper:active {
            cursor: grabbing;
        }

        /* Fullscreen Viewport Mode */
        .campus-map-wrapper.is-fullscreen,
        .floor-map-wrapper.is-fullscreen,
        .start-campus-map-wrapper.is-fullscreen {
            position: fixed !important;
            inset: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            max-height: 100vh !important;
            z-index: 99999 !important;
            border-radius: 0 !important;
            border: none !important;
        }

        /* Virtual Map Canvas (Strict 1000x600 Coordinate Plane) */
        .campus-map,
        .floor-map,
        .start-campus-map,
        .navigation-floor-map {
            position: absolute;
            width: 1000px;
            height: 600px;
            left: 0;
            top: 0;
            transform-origin: 500px 300px;
            will-change: transform;
            background-color: #eef7f4;
            background-image:
                linear-gradient(rgba(15, 118, 110, 0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15, 118, 110, 0.08) 1px, transparent 1px);
            background-size: 25px 25px;
            overflow: visible;
        }

        .campus-map.empty,
        .floor-map.empty,
        .start-campus-map-empty {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 1000px;
            height: 600px;
            color: var(--text-muted);
            font-size: 15px;
            font-weight: 600;
        }

        /* Floating Pan-Zoom Toolbar */
        .map-floating-controls {
            position: absolute;
            top: 14px;
            right: 14px;
            z-index: 120;
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 6px;
            border-radius: 14px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .map-ctrl-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 10px;
            background: #ffffff;
            color: #064e3b;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.15s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .map-ctrl-btn:hover {
            background: #ecfdf5;
            color: #047857;
            transform: scale(1.06);
        }

        .map-ctrl-btn:active {
            transform: scale(0.95);
        }

        .map-ctrl-divider {
            width: 100%;
            height: 1px;
            background: #cbd5e1;
            margin: 2px 0;
            opacity: 0.7;
        }

        .map-compass-btn {
            position: relative;
            color: #064e3b;
        }

        .map-compass-icon {
            width: 18px;
            height: 18px;
            display: block;
            pointer-events: none;
            transition: transform 0.25s cubic-bezier(0.2, 0, 0, 1);
        }

        .map-ctrl-btn svg {
            pointer-events: none;
        }

        .map-zoom-level {
            font-size: 10px;
            font-weight: 800;
            color: #047857;
            text-align: center;
            padding: 4px 0 2px;
            user-select: none;
        }

        /* Mobile gesture hint badge */
        .map-gesture-hint {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 90;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.82);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            pointer-events: none;
            transition: opacity 0.5s ease;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }

        /* =========================================================
           BUILDINGS ON MAP (3D EXTRUDED ARCHITECTURAL BUILDINGS)
        ========================================================= */
        .public-building,
        .start-map-building {
            position: absolute;
            min-width: 36px;
            min-height: 30px;
            background: transparent;
            border: none;
            padding: 0;
            box-shadow: none;
            cursor: pointer;
            user-select: none;
            overflow: visible;
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Bayangan Tanah 3D (Ground Cast Shadow) */
        .building-shadow-3d {
            position: absolute;
            left: 2px;
            right: 2px;
            bottom: -3px;
            height: 100%;
            background: rgba(15, 23, 42, 0.18);
            filter: blur(3px);
            border-radius: 6px;
            pointer-events: none;
            z-index: 1;
        }

        /* Dinding Depan 3D (Facade Ekstrusi Tinggi Sesuai Jumlah Lantai) */
        .building-facade-3d {
            position: absolute;
            left: 3px;
            /* sama dengan inset roof agar rata */
            right: 3px;
            top: calc(100% - var(--extrusion-h, 12px));
            height: var(--extrusion-h, 12px);
            background: linear-gradient(180deg, #059669 0%, #064e3b 100%);
            border: 1.5px solid #047857;
            border-top: none;
            border-radius: 0 0 6px 6px;
            display: flex;
            flex-direction: column-reverse;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.25), 0 4px 10px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            z-index: 2;
            pointer-events: none;
        }

        .building-facade-floor {
            flex: 1;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6px;
            border-top: 1px solid rgba(255, 255, 255, 0.32);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(0, 0, 0, 0.16) 100%);
            box-sizing: border-box;
        }

        .building-facade-windows {
            display: flex;
            align-items: center;
            gap: 4px;
            flex: 1;
            overflow: hidden;
        }

        .b-win {
            width: 7px;
            height: 4px;
            background: #a7f3d0;
            border-radius: 1px;
            box-shadow: 0 0 2px rgba(167, 243, 208, 0.7);
            opacity: 0.85;
        }

        .building-floor-num {
            font-size: 8px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.75);
            margin-left: 4px;
            letter-spacing: -0.5px;
        }

        /* Atap Gedung 3D (Roof Plate Terangkat 3D ke Atas) */
        .building-roof-3d {
            position: absolute;
            left: 3px;
            /* jarak agar tidak menempel antar gedung */
            right: 3px;
            top: calc(-1 * var(--extrusion-h, 12px));
            width: calc(100% - 6px);
            height: 100%;
            z-index: 3;
            pointer-events: auto;
            /* overflow visible agar .building-name-overlay tidak ter-clip */
            overflow: visible;
        }

        .building-roof-plate {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
            border: 2px solid #059669;
            border-radius: 7px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px 6px;
            box-sizing: border-box;
            position: relative;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .building-roof-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            width: 100%;
            text-align: center;
            /* overflow visible agar tidak terpotong clip-path parent */
            overflow: visible;
        }

        /* Floating label nama gedung — di luar area clip-path, selalu terlihat */
        .building-name-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            z-index: 10;
            pointer-events: none;
            padding: 4px 6px;
            box-sizing: border-box;
        }

        /* Tooltip nama gedung saat hover */
        .public-building:hover .building-name-full-tooltip,
        .start-map-building:hover .building-name-full-tooltip {
            opacity: 1;
            transform: translateX(-50%) translateY(-4px);
        }

        .building-name-full-tooltip {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 50%;
            transform: translateX(-50%) translateY(0);
            background: rgba(6, 78, 59, 0.95);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 8px;
            white-space: nowrap;
            pointer-events: none;
            z-index: 300;
            opacity: 0;
            transition: opacity 0.15s, transform 0.15s;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .building-name-full-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: rgba(6, 78, 59, 0.95);
        }

        .building-roof-name {
            display: block;
            font-size: 10px;
            font-weight: 800;
            color: #064e3b;
            line-height: 1.25;
            max-width: 100%;
            word-break: break-word;
            overflow-wrap: anywhere;
            hyphens: auto;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.9);
            text-align: center;
        }

        .building-roof-badge {
            display: inline-flex;
            align-items: center;
            padding: 1px 6px;
            border-radius: 4px;
            background: #d1fae5;
            border: 1px solid #10b981;
            color: #047857;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.2px;
            line-height: 1.2;
            white-space: nowrap;
        }

        /* Hover Effect 3D */
        .public-building:hover,
        .start-map-building:hover {
            z-index: 45 !important;
        }

        .public-building:hover .building-roof-plate,
        .start-map-building:hover .building-roof-plate {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border-color: #047857;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(5, 150, 105, 0.35);
        }

        .public-building:hover .building-facade-3d,
        .start-map-building:hover .building-facade-3d {
            filter: brightness(1.1);
        }

        /* Hover Effect untuk Gedung Bentuk Kustom (SVG 3D) */
        .building-custom-3d-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
            z-index: 2;
        }

        .public-building:hover .building-custom-3d-svg .bld-roof-poly,
        .start-map-building:hover .building-custom-3d-svg .bld-roof-poly {
            fill: #ecfdf5 !important;
            filter: drop-shadow(0 2px 6px rgba(5, 150, 105, 0.35));
        }

        .public-building:hover .building-custom-3d-svg .bld-wall-poly,
        .start-map-building:hover .building-custom-3d-svg .bld-wall-poly {
            filter: brightness(1.12);
        }

        /* Selected State (Target Navigasi atau Posisi Terpilih) */
        .public-building.selected,
        .start-map-building.is-selected {
            z-index: 55 !important;
        }

        .public-building.selected .building-roof-plate,
        .start-map-building.is-selected .building-roof-plate {
            background: linear-gradient(135deg, #047857 0%, #064e3b 100%) !important;
            border-color: #f59e0b !important;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.45), 0 8px 24px rgba(4, 120, 87, 0.45) !important;
        }

        .public-building.selected .building-roof-name,
        .start-map-building.is-selected .building-roof-name,
        .public-building.selected .building-name-overlay .building-roof-name,
        .start-map-building.is-selected .building-name-overlay .building-roof-name {
            color: #ffffff !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5) !important;
        }

        .public-building.selected .building-roof-badge,
        .start-map-building.is-selected .building-roof-badge,
        .public-building.selected .building-name-overlay .building-roof-badge,
        .start-map-building.is-selected .building-name-overlay .building-roof-badge {
            background: #f59e0b !important;
            border-color: #d97706 !important;
            color: #78350f !important;
            font-weight: 900 !important;
        }

        .public-building.selected .building-facade-3d,
        .start-map-building.is-selected .building-facade-3d {
            background: linear-gradient(180deg, #d97706 0%, #92400e 100%) !important;
            border-color: #f59e0b !important;
        }

        .public-building.selected .b-win,
        .start-map-building.is-selected .b-win {
            background: #fde68a !important;
            box-shadow: 0 0 3px #fbbf24 !important;
        }

        /* Selected State untuk Gedung Bentuk Kustom (SVG 3D) */
        .public-building.selected .building-custom-3d-svg .bld-roof-poly,
        .start-map-building.is-selected .building-custom-3d-svg .bld-roof-poly {
            fill: #047857 !important;
            stroke: #f59e0b !important;
            stroke-width: 3.5px !important;
            filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.65)) !important;
        }

        .public-building.selected .building-custom-3d-svg .bld-wall-poly,
        .start-map-building.is-selected .building-custom-3d-svg .bld-wall-poly {
            fill: #b45309 !important;
            stroke: #78350f !important;
        }

        /* =========================================================
           CAMPUS AREAS (KOTAK / PERSEGI - PARKIRAN, TAMAN, DLL)
        ========================================================= */
        .public-campus-area,
        .start-map-area {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            min-height: 28px;
            padding: 6px 8px;
            border-radius: 6px !important;
            /* KOTAK / PERSEGI - BUKAN OVAL */
            font-size: 11px;
            font-weight: 800;
            text-align: center;
            pointer-events: auto;
            cursor: pointer;
            z-index: 5;
            box-sizing: border-box;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .public-campus-area:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.16);
            z-index: 12 !important;
        }

        .public-campus-area.target {
            border: 3px solid #047857 !important;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.4), 0 8px 25px rgba(4, 120, 87, 0.35) !important;
            animation: areaPulse 2s infinite ease-in-out;
            z-index: 20 !important;
        }

        @keyframes areaPulse {

            0%,
            100% {
                box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.4), 0 4px 15px rgba(4, 120, 87, 0.3);
            }

            50% {
                box-shadow: 0 0 0 7px rgba(16, 185, 129, 0.6), 0 8px 30px rgba(4, 120, 87, 0.5);
            }
        }

        /* Area Tipe: Parkiran (Kotak dengan garis marka bay parkir) */
        .public-campus-area.area-type-parking,
        .start-map-area.area-type-parking {
            background-color: #f1f5f9;
            background-image: repeating-linear-gradient(90deg, transparent, transparent 16px, rgba(148, 163, 184, 0.3) 16px, rgba(148, 163, 184, 0.3) 18px);
            border: 2px dashed #64748b;
            color: #1e293b;
        }

        /* Area Tipe: Taman (Kotak rumput hijau asri) */
        .public-campus-area.area-type-garden,
        .start-map-area.area-type-garden {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border: 2px solid #16a34a;
            color: #14532d;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.15);
        }

        /* Area Tipe: Lapangan */
        .public-campus-area.area-type-field,
        .start-map-area.area-type-field {
            background: linear-gradient(135deg, #ecfdf5 0%, #a7f3d0 100%);
            border: 2px solid #059669;
            color: #064e3b;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.15);
        }

        /* Area Tipe: Area Terbuka / Plaza */
        .public-campus-area.area-type-open_area,
        .start-map-area.area-type-open_area {
            background: #f8fafc;
            border: 2px dashed #94a3b8;
            color: #334155;
        }

        /* Area Tipe: Default / Lainnya */
        .public-campus-area.area-type-default,
        .start-map-area.area-type-default {
            background: rgba(254, 243, 199, 0.85);
            border: 2px dashed #f59e0b;
            color: #92400e;
        }

        .public-campus-area-icon {
            display: block;
            font-size: 16px;
            line-height: 1;
            margin-bottom: 2px;
        }

        .public-campus-area-name {
            display: block;
            line-height: 1.2;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* =========================================================
           NAVIGATION POINTS & PATHS
        ========================================================= */
        .navigation-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: visible;
            z-index: 20;
            /* Di atas gedung (10+floors max ~15), di bawah navigation points (40) */
        }

        .navigation-paths {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }

        /* CAMPUS ROAD NETWORK STYLING (JALUR NAVIGASI SEBAGAI JALAN) */
        .navigation-path {
            stroke: #94a3b8;
            stroke-width: 4;
            stroke-linecap: round;
            opacity: 0.65;
        }

        .campus-road-casing {
            stroke: #94a3b8;
            stroke-width: 14;
            stroke-linecap: round;
            stroke-linejoin: round;
            opacity: 0.85;
        }

        .campus-road-surface {
            stroke: #f8fafc;
            stroke-width: 10;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .campus-road-marking {
            stroke: #cbd5e1;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 4 6;
            opacity: 0.75;
        }

        .navigation-point {
            position: absolute;
            width: 28px;
            height: 28px;
            transform: translate(-50%, -50%);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2.5px solid #ffffff;
            border-radius: 50%;
            color: #ffffff;
            font-size: 13px;
            font-weight: 900;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            pointer-events: auto;
            cursor: pointer;
            z-index: 40;
            /* Di atas navigation-layer (20) dan gedung (max ~15) */
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .navigation-point:hover {
            transform: translate(-50%, -50%) scale(1.18);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.35);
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
            width: 22px;
            height: 22px;
            font-size: 11px;
            border-width: 2px;
        }

        .navigation-point.type-junction.has-360 {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
            color: #ffffff !important;
            width: 28px !important;
            height: 28px !important;
            font-size: 10px !important;
            font-weight: 900 !important;
            letter-spacing: -0.5px !important;
            border: 2px solid #ffffff !important;
            box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.45), 0 3px 10px rgba(0, 0, 0, 0.35) !important;
            animation: point360Pulse 2.5s infinite ease-in-out !important;
            z-index: 45 !important;
        }

        @keyframes point360Pulse {
            0%, 100% {
                box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.45), 0 3px 10px rgba(0, 0, 0, 0.35);
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                box-shadow: 0 0 0 5px rgba(56, 189, 248, 0.6), 0 4px 14px rgba(2, 132, 199, 0.5);
                transform: translate(-50%, -50%) scale(1.08);
            }
        }

        .navigation-point-label {
            position: absolute;
            top: 32px;
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            max-width: 140px;
            padding: 3px 7px;
            border-radius: 6px;
            background: rgba(15, 23, 42, 0.92);
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            pointer-events: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.15);
            z-index: 50;
        }

        /* HAPUS LABEL PERSIMPANGAN AGAR TIDAK MENUMPUK */
        .navigation-point.type-junction .navigation-point-label,
        .nav-route-marker.is-junction .nav-route-marker-label {
            display: none !important;
        }

        /* NAMA PINTU MASUK GEDUNG: HANYA MUNCUL SAAT TERSENTUH / HOVER / KLIK */
        .navigation-point.type-building_entrance .navigation-point-label,
        .navigation-point .interactive-label {
            opacity: 0;
            visibility: hidden;
            transform: translateX(-50%) translateY(4px);
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
            pointer-events: none;
            z-index: 60;
        }

        .navigation-point.type-building_entrance:hover .navigation-point-label,
        .navigation-point.type-building_entrance:focus .navigation-point-label,
        .navigation-point.type-building_entrance.is-active .navigation-point-label,
        .navigation-point:hover .interactive-label,
        .navigation-point.is-active .interactive-label {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }

        /* RESPONSIVE LABEL ADJUSTMENT ON MOBILE */
        @media (max-width: 768px) {
            .nav-route-marker.step .nav-route-marker-label {
                display: none !important;
            }

            .nav-route-marker.step.is-active .nav-route-marker-label,
            .nav-route-marker.step:hover .nav-route-marker-label {
                display: block !important;
                position: absolute;
                top: 28px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 70;
            }

            .navigation-point-label {
                max-width: 105px;
                font-size: 9px;
                padding: 2px 5px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }

        /* FLOOR POINT ARCHITECTURAL GRAPHIC BOXES (PINTU, TANGGA, LIFT) */
        .floor-point-container {
            position: absolute;
            transform: translate(-50%, -50%);
            z-index: 34;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
            user-select: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .floor-point-container:hover {
            transform: translate(-50%, -50%) scale(1.12);
            z-index: 45;
        }

        .floor-point-graphic {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.22);
            border-radius: 4px;
            background: #ffffff;
            overflow: visible;
        }

        .floor-point-graphic.box-building-entrance {
            border: 1.5px solid #0284c7;
            background: #f0f9ff;
        }

        .floor-point-graphic.box-room-door {
            border: 1.5px solid #b45309;
            background: #fffbeb;
        }

        .floor-point-graphic.box-stair {
            border: 1.5px solid #475569;
            background: #f8fafc;
        }

        .floor-point-graphic.box-lift {
            border: 1.5px solid #6d28d9;
            background: #f5f3ff;
        }

        .floor-svg-asset {
            width: 100%;
            height: 100%;
            display: block;
            border-radius: 3px;
        }

        .floor-point-badge {
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(15, 23, 42, 0.88);
            color: #ffffff;
            font-size: 8px;
            font-weight: 700;
            padding: 1px 4px;
            border-radius: 3px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.15s ease;
            z-index: 50;
        }

        .floor-point-container:hover .floor-point-badge,
        .floor-point-container.is-active .floor-point-badge {
            opacity: 1;
        }

        .floor-point-container.on-route {
            filter: drop-shadow(0 0 6px rgba(37, 99, 235, 0.75));
        }

        .floor-point-container.on-route .floor-point-graphic {
            outline: 2px solid #2563eb;
            outline-offset: 1px;
        }

        /* =========================================================
           LEGEND
        ========================================================= */
        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 16px;
            padding: 12px 18px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: var(--text-sub);
            font-size: 12.5px;
            font-weight: 600;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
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
           DETAIL GEDUNG
        ========================================================= */
        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
            gap: 20px;
        }

        .panel {
            padding: 22px;
            background: var(--surface-card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--surface-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-card);
        }

        .panel h3 {
            margin: 0 0 16px;
            color: #064e3b;
            font-size: 19px;
            font-weight: 800;
        }

        .building-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            background: #f1f5f9;
        }

        .no-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #f1f5f9;
            color: #94a3b8;
            font-size: 13px;
            font-weight: 600;
        }

        .detail-list {
            display: grid;
            gap: 10px;
        }

        .detail-row {
            padding: 12px 16px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
        }

        .detail-row span {
            display: block;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .detail-row strong {
            display: block;
            margin-top: 3px;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 700;
        }

        /* =========================================================
           FLOOR CARDS & FLOOR SWITCHER TABS
        ========================================================= */
        .floor-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .floor-card {
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .floor-card:hover {
            transform: translateY(-3px);
            border-color: #059669;
            box-shadow: 0 12px 24px -5px rgba(5, 150, 105, 0.15);
        }

        .floor-number {
            display: inline-flex;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1px solid rgba(5, 150, 105, 0.2);
            color: #047857;
            font-weight: 800;
            font-size: 16px;
        }

        .floor-card h4 {
            margin: 0;
            color: var(--text-main);
            font-size: 16px;
            font-weight: 800;
        }

        .floor-card p {
            margin: 5px 0 0;
            color: var(--text-muted);
            font-size: 12.5px;
        }

        .floor-switcher-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        .floor-tab-btn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 7px 15px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .floor-tab-btn:hover {
            border-color: #059669;
            color: #047857;
            background: #ecfdf5;
        }

        .floor-tab-btn.active {
            background: #047857;
            color: #ffffff;
            border-color: #047857;
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.25);
        }

        /* =========================================================
           ROOMS ON FLOOR MAP
        ========================================================= */
        .public-room {
            position: absolute;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4px 6px;
            border: 2px solid #0f766e;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            color: #115e59;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            user-select: none;
            overflow: hidden;
            z-index: 10;
        }

        .public-room:hover {
            z-index: 25;
            background: #ccfbf1;
            border-color: #0d9488;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 18px rgba(13, 148, 136, 0.25);
        }

        .public-room.target {
            z-index: 35;
            background: #0f766e;
            color: #ffffff;
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.35);
        }

        .room-number {
            font-size: 13px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 2px;
        }

        .room-name {
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
            opacity: 0.9;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        /* ===== FLOOR JUNCTION POINT (PERSIMPANGAN) ===== */
        .floor-junction-point {
            position: absolute;
            transform: translate(-50%, -50%);
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #f59e0b;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.45), 0 2px 6px rgba(0, 0, 0, 0.25);
            z-index: 38;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            cursor: default;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            pointer-events: auto;
        }

        .floor-junction-point:hover {
            transform: translate(-50%, -50%) scale(1.25);
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.5), 0 4px 10px rgba(0, 0, 0, 0.3);
            z-index: 45;
        }

        .floor-junction-point.has-panorama {
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.45), 0 3px 10px rgba(0, 0, 0, 0.35);
            font-size: 10px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: #ffffff;
            cursor: pointer;
            z-index: 40;
            animation: point360Pulse 2.5s infinite ease-in-out;
        }

        @keyframes junctionPulse {

            0%,
            100% {
                box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.4), 0 4px 10px rgba(99, 102, 241, 0.4);
            }

            50% {
                box-shadow: 0 0 0 6px rgba(139, 92, 246, 0.2), 0 4px 14px rgba(99, 102, 241, 0.6);
            }
        }

        .floor-junction-point.has-panorama:hover {
            transform: translate(-50%, -50%) scale(1.3) !important;
            box-shadow: 0 0 0 6px rgba(139, 92, 246, 0.5), 0 6px 16px rgba(0, 0, 0, 0.4) !important;
            z-index: 50 !important;
        }

        .floor-junction-point.on-route {
            box-shadow: 0 0 0 3px #ffffff, 0 0 0 6px #2563eb, 0 4px 12px rgba(37, 99, 235, 0.55) !important;
            transform: translate(-50%, -50%) scale(1.2);
            z-index: 44;
        }

        /* =========================================================
           ROOM DETAIL
        ========================================================= */
        .room-title {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .room-title h2 {
            margin: 0;
            color: #064e3b;
            font-size: clamp(24px, 3.5vw, 30px);
            font-weight: 800;
        }

        .room-title p {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .room-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(280px, 0.8fr);
            gap: 20px;
        }

        .room-main-image {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            background: #f1f5f9;
        }

        .room-description {
            margin-top: 18px;
            color: #334155;
            line-height: 1.7;
            font-size: 14px;
        }

        .room-media-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .room-media-item {
            overflow: hidden;
            border-radius: 12px;
            background: #f1f5f9;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .room-media-item img {
            display: block;
            width: 100%;
            height: 140px;
            object-fit: cover;
            transition: transform 0.2s;
        }

        .room-media-item:hover img {
            transform: scale(1.04);
        }

        /* =========================================================
           NAVIGATION PANEL & FORMS
        ========================================================= */
        .navigation-panel {
            padding: 24px;
            border-radius: 20px;
            background: linear-gradient(135deg, #ecfdf5 0%, #f0fdfa 100%);
            border: 1px solid #a7f3d0;
            box-shadow: var(--shadow-card);
        }

        .navigation-panel h3 {
            margin: 0;
            color: #065f46;
            font-size: 20px;
            font-weight: 800;
        }

        .navigation-panel p {
            margin: 8px 0 0;
            color: #334155;
            line-height: 1.6;
            font-size: 14px;
        }

        .navigation-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        .start-form {
            margin-top: 18px;
            padding: 22px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        }

        .start-form h3 {
            margin: 0;
            color: #064e3b;
            font-size: 18px;
            font-weight: 800;
        }

        .start-form>p {
            margin: 7px 0 18px;
            color: var(--text-muted);
            font-size: 13.5px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: var(--text-main);
            outline: none;
            transition: all 0.15s ease;
        }

        .form-control:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.18);
        }

        .form-control:disabled {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .instruction-list {
            margin: 18px 0 0;
            padding: 0;
            list-style: none;
            counter-reset: instruction;
        }

        .instruction-list li {
            position: relative;
            display: flex;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            line-height: 1.55;
            font-size: 13.5px;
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
            background: #ecfdf5;
            color: #047857;
            font-size: 12px;
            font-weight: 900;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.15);
        }

        /* Manual Navigation & Start Form */
        .manual-navigation-form {
            display: grid;
            gap: 16px;
        }

        .manual-navigation-title {
            font-size: 18px;
            font-weight: 800;
            color: #064e3b;
        }

        .manual-navigation-field {
            display: grid;
            gap: 7px;
        }

        .manual-navigation-field label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .optional-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
        }

        .navigation-select {
            width: 100%;
            min-height: 44px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: var(--text-main);
            outline: none;
            font-size: 13.5px;
            transition: all 0.15s ease;
        }

        .navigation-select:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
        }

        .start-type-buttons {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .start-type-button {
            min-height: 48px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
            transition: all 0.15s ease;
        }

        .start-type-button:hover {
            border-color: #059669;
        }

        .start-type-button.active {
            background: #ecfdf5;
            border-color: #059669;
            color: #047857;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.12);
        }

        .start-position-section {
            display: grid;
            gap: 14px;
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
        }

        .start-area-info {
            padding: 10px 14px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 12px;
            line-height: 1.5;
        }

        .start-campus-map-container {
            display: grid;
            gap: 10px;
        }

        .start-campus-map-title {
            color: #064e3b;
            font-size: 14px;
            font-weight: 800;
        }

        .start-map-area {
            pointer-events: auto !important;
            cursor: pointer;
        }

        .start-map-point {
            position: absolute;
            width: 26px;
            height: 26px;
            transform: translate(-50%, -50%);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            font-size: 12px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.22);
            z-index: 50;
            pointer-events: auto !important;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .start-map-point:hover {
            transform: translate(-50%, -50%) scale(1.25);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
            z-index: 55;
        }

        .start-map-point.type-junction {
            width: 18px;
            height: 18px;
            background: #10b981;
            border: 2.5px solid #ffffff;
            border-radius: 50%;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.45), 0 1px 3px rgba(0, 0, 0, 0.25);
            font-size: 0;
            color: transparent;
        }

        .start-map-point.type-junction:hover {
            transform: translate(-50%, -50%) scale(1.3);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.35), 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .start-map-point.is-selected {
            background: #ef4444 !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.5), 0 6px 18px rgba(0, 0, 0, 0.35) !important;
            transform: translate(-50%, -50%) scale(1.35) !important;
            z-index: 60 !important;
            color: #ffffff !important;
            border-color: #ffffff !important;
        }

        .start-map-user-marker {
            position: absolute;
            z-index: 100;
            transform: translate(-50%, -100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            pointer-events: none;
            animation: startUserMarkerPop 0.25s ease-out;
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
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        }

        .start-map-user-marker-label {
            margin-top: 4px;
            padding: 4px 8px;
            border-radius: 6px;
            background: #064e3b;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        }

        @keyframes startUserMarkerPop {
            from {
                opacity: 0;
                transform: translate(-50%, -100%) scale(0.7);
            }

            to {
                opacity: 1;
                transform: translate(-50%, -100%) scale(1);
            }
        }

        .start-gps-status {
            margin-top: 6px;
            padding: 8px 12px;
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

        .start-map-navigation-layer {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 20;
            /* Di atas gedung (max ~15), di bawah nav points (40) */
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

        @keyframes navDash {
            to {
                stroke-dashoffset: -20;
            }
        }

        .nav-path-active {
            stroke-dasharray: 8 6;
            animation: navDash 1s linear infinite;
        }

        /* =========================================================
           MODAL & PANORAMA
        ========================================================= */
        .modal {
            position: fixed;
            inset: 0;
            z-index: 5000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .modal.active {
            display: flex;
            animation: modalFadeIn 0.25s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.96);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal-content {
            position: relative;
            width: min(1080px, 100%);
            max-height: 92vh;
            overflow-y: auto;
            padding: 28px;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .modal-close {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 50%;
            background: #f1f5f9;
            color: #334155;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
            transform: scale(1.05);
        }

        .modal-header {
            padding-right: 50px;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            margin: 0;
            color: #064e3b;
            font-size: 24px;
            font-weight: 800;
        }

        .modal-header p {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 14px;
        }

        .point-preview {
            width: 100%;
            min-height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 16px;
            background: #0f172a;
            color: #cbd5e1;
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

        #point-preview-content {
            width: 100%;
        }

        #pannellum-viewer {
            width: 100%;
            height: 600px;
            min-height: 400px;
            border-radius: 14px;
            overflow: hidden;
            background: #0f172a;
        }

        .pnlm-container {
            border-radius: 14px;
        }

        /* =========================================================
           STATUS BOXES
        ========================================================= */
        .status-box {
            margin-bottom: 16px;
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 13.5px;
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
           RESPONSIVE DESIGN (LAPTOP, TABLET, HP / SMARTPHONE)
        ========================================================= */
        /* Tablet & Small Laptop (<= 1024px) */
        @media (max-width: 1024px) {
            .location-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .floor-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .detail-grid,
            .room-detail-grid {
                grid-template-columns: 1fr;
            }

            .campus-map-wrapper,
            .floor-map-wrapper,
            .start-campus-map-wrapper {
                height: 480px;
            }
        }

        /* Mobile Phone & Small Tablet (<= 768px) */
        @media (max-width: 768px) {
            .topbar-inner {
                padding: 10px 16px;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px 10px;
            }

            .brand {
                order: 1;
                justify-content: flex-start;
                gap: 10px;
            }

            .brand-logo-container {
                width: 42px;
                height: 42px;
            }

            .brand-text strong {
                font-size: 17px;
            }

            .brand-text span {
                font-size: 10px;
            }

            .topbar-actions {
                order: 2;
                margin-left: auto;
            }

            .theme-toggle-btn {
                padding: 6px 12px;
                font-size: 11.5px;
                gap: 6px;
            }

            .search-area {
                order: 3;
                width: 100%;
                flex: 1 0 100%;
            }

            #pannellum-viewer {
                height: 420px;
            }
        }

        @media (max-width: 480px) {
            .topbar-inner {
                padding: 8px 12px;
            }

            .brand {
                gap: 8px;
            }

            .brand-text strong {
                font-size: 15px;
            }

            .brand-text span {
                display: block;
                font-size: 9px;
                letter-spacing: 0.03em;
                line-height: 1.2;
                margin-top: 1px;
                white-space: nowrap;
            }

            .brand-logo-container {
                width: 38px;
                height: 38px;
            }

            .theme-toggle-btn {
                padding: 5px 10px;
                font-size: 11px;
                gap: 5px;
            }
        }

        /* Mobile Smartphone (<= 640px) */
        @media (max-width: 640px) {
            .main {
                width: calc(100% - 20px);
                padding: 16px 0 40px;
            }

            .location-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .floor-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .section-header-actions {
                width: 100%;
            }

            .section-header-actions .btn {
                flex: 1;
            }

            .map-card {
                padding: 14px;
                border-radius: 16px;
            }

            .map-toolbar {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .map-toolbar .btn {
                width: 100%;
            }

            .map-toolbar-info {
                margin-left: 0;
                width: 100%;
                text-align: center;
                justify-content: center;
            }

            .campus-map-wrapper,
            .floor-map-wrapper,
            .start-campus-map-wrapper {
                height: 420px;
                border-radius: 14px;
            }

            .map-floating-controls {
                top: auto;
                bottom: 12px;
                right: 12px;
                padding: 4px;
                gap: 4px;
            }

            .map-ctrl-btn {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }

            .map-gesture-hint {
                font-size: 10px;
                padding: 5px 10px;
                bottom: 8px;
                left: 12px;
                transform: none;
                pointer-events: none;
            }

            .room-media-grid {
                grid-template-columns: 1fr;
            }

            .start-type-buttons {
                grid-template-columns: 1fr;
            }

            .modal-content {
                padding: 18px;
                border-radius: 16px;
            }

            .modal-header h2 {
                font-size: 20px;
            }
        }

        /* =========================================================
           INDOOR MULTI-FLOOR NAVIGATION & JOURNEY STYLES
        ========================================================= */
        .multi-floor-container {
            display: flex;
            flex-direction: column;
            gap: 18px;
            animation: fadeInNav 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInNav {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .multi-stage-header {
            background: linear-gradient(135deg, #064e3b 0%, #047857 60%, #0f766e 100%);
            color: #ffffff;
            padding: 20px 24px;
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 25px -5px rgba(6, 78, 59, 0.25);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .multi-stage-header-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .multi-stage-header-title h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.01em;
        }

        .multi-stage-header-title p {
            margin: 4px 0 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
        }

        .multi-stage-header-badges {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .stage-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
        }

        .stage-pill-badge.gold {
            background: rgba(251, 191, 36, 0.22);
            border-color: rgba(251, 191, 36, 0.45);
            color: #fef3c7;
        }

        .stage-pill-badge.lift-pill {
            background: rgba(59, 130, 246, 0.28);
            border-color: rgba(147, 197, 253, 0.55);
            color: #dbeafe;
        }

        .stage-pill-badge.stair-pill {
            background: rgba(245, 158, 11, 0.28);
            border-color: rgba(253, 230, 138, 0.55);
            color: #fef3c7;
        }

        .stage-pill-badge.mixed-pill {
            background: rgba(139, 92, 246, 0.28);
            border-color: rgba(196, 181, 253, 0.55);
            color: #ede9fe;
        }

        /* Kartu Pengalih Rute Vertikal (Lift vs Tangga) */
        .transit-switch-card {
            margin-top: 10px;
            padding: 12px 18px;
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 1.5px solid #a7f3d0;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 4px 12px rgba(6, 78, 59, 0.06);
            transition: all 0.25s ease;
        }

        .transit-switch-card.using-stair {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border-color: #fde68a;
        }

        .transit-switch-card.using-mixed {
            background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
            border-color: #c4b5fd;
        }

        .transit-switch-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1 1 280px;
        }

        .transit-switch-icon {
            font-size: 26px;
            line-height: 1;
            padding: 8px;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .transit-switch-title {
            font-size: 13.5px;
            font-weight: 800;
            color: #065f46;
        }

        .transit-switch-card.using-stair .transit-switch-title {
            color: #92400e;
        }

        .transit-switch-desc {
            font-size: 11.5px;
            color: #047857;
            margin-top: 2px;
            line-height: 1.4;
        }

        .transit-switch-card.using-stair .transit-switch-desc {
            color: #b45309;
        }

        .btn-transit-toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            border: none;
            white-space: nowrap;
        }

        .btn-transit-toggle.btn-use-stair {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
        }

        .btn-transit-toggle.btn-use-stair:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(217, 119, 6, 0.25);
        }

        .btn-transit-toggle.btn-use-lift {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
        }

        .btn-transit-toggle.btn-use-lift:hover {
            background: linear-gradient(135deg, #047857 0%, #064e3b 100%);
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(4, 120, 87, 0.25);
        }

        .badge-no-lift {
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            background: #e5e7eb;
            padding: 5px 12px;
            border-radius: 999px;
            white-space: nowrap;
        }

        /* Stepper bar */
        .floor-stepper-wrap {
            overflow-x: auto;
            padding: 4px 2px 10px;
            -webkit-overflow-scrolling: touch;
        }

        .floor-stepper {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: max-content;
        }

        .floor-step-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 14px;
            background: #ffffff;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            user-select: none;
        }

        .floor-step-item:hover {
            border-color: #10b981;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(6, 78, 59, 0.08);
        }

        .floor-step-item.active {
            background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
            border-color: #047857;
            color: #ffffff;
            box-shadow: 0 8px 22px rgba(4, 120, 87, 0.28);
        }

        .floor-step-item.completed {
            background: #f0fdf4;
            border-color: #86efac;
            color: #166534;
        }

        .step-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            background: #f1f5f9;
            color: #475569;
            transition: all 0.2s;
        }

        .floor-step-item.active .step-circle {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .floor-step-item.completed .step-circle {
            background: #22c55e;
            color: #ffffff;
        }

        .step-info {
            display: flex;
            flex-direction: column;
        }

        .step-title {
            font-size: 13px;
            font-weight: 800;
            line-height: 1.2;
        }

        .step-subtitle {
            font-size: 11px;
            opacity: 0.8;
            margin-top: 2px;
        }

        .floor-step-item.active .step-subtitle {
            color: rgba(255, 255, 255, 0.9);
        }

        .step-connector {
            width: 24px;
            height: 2px;
            background: #cbd5e1;
            flex-shrink: 0;
        }

        /* Instruction Card */
        .stage-instruction-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .instruction-badge-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .instruction-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            background: #e0f2fe;
            color: #0369a1;
        }

        .instruction-tag.stair-direct {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .instruction-main-text {
            font-size: 15px;
            font-weight: 600;
            line-height: 1.55;
            color: #1e293b;
        }

        .instruction-callout-direct {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 12px;
            padding: 14px 18px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            color: #92400e;
            line-height: 1.5;
        }

        /* Indoor route SVG overlay */
        .indoor-route-overlay {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 26;
            pointer-events: none;
        }

        /* 1. Glow Pulse Halos Luar */
        .indoor-route-glow {
            stroke: rgba(37, 99, 235, 0.35);
            stroke-width: 14;
            stroke-linecap: round;
            stroke-linejoin: round;
            vector-effect: non-scaling-stroke;
            animation: indoorRouteGlowPulse 1.8s ease-in-out infinite;
        }

        @keyframes indoorRouteGlowPulse {

            0%,
            100% {
                stroke-width: 12;
                stroke: rgba(37, 99, 235, 0.28);
            }

            50% {
                stroke-width: 17;
                stroke: rgba(37, 99, 235, 0.55);
            }
        }

        /* 2. Solid Core Path (Garis Inti Kuat) */
        .indoor-route-base {
            stroke: #2563eb;
            stroke-width: 6;
            stroke-linecap: round;
            stroke-linejoin: round;
            vector-effect: non-scaling-stroke;
            filter: drop-shadow(0 2px 6px rgba(37, 99, 235, 0.45));
        }

        /* 3. Flowing Animated Dashes (Aliran Bergerak Menuju Ruangan Tujuan) */
        .indoor-route-line {
            stroke: #67e8f9;
            stroke-width: 3.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 10 12;
            animation: indoorRouteDash 0.9s linear infinite;
            vector-effect: non-scaling-stroke;
        }

        @keyframes indoorRouteDash {
            to {
                stroke-dashoffset: -22;
            }
        }

        .indoor-pulse-dot {
            position: absolute;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #ffffff;
            font-weight: 800;
            z-index: 38;
            pointer-events: none;
        }

        .indoor-pulse-dot.start {
            background: #2563eb;
            border: 3px solid #ffffff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.35);
            animation: indoorPulseBlue 1.8s infinite;
        }

        .indoor-pulse-dot.target {
            background: #dc2626;
            border: 3px solid #ffffff;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.35);
            animation: indoorPulseRed 1.8s infinite;
        }

        @keyframes indoorPulseBlue {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.6);
            }

            70% {
                box-shadow: 0 0 0 14px rgba(37, 99, 235, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0);
            }
        }

        @keyframes indoorPulseRed {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.6);
            }

            70% {
                box-shadow: 0 0 0 14px rgba(220, 38, 38, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
            }
        }

        /* Cross Campus Journey Tracker */
        .cross-campus-journey-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-card);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .journey-stepper-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 8px;
            background: #f8fafc;
            padding: 8px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
        }

        .journey-step-cell {
            padding: 10px 12px;
            border-radius: 10px;
            background: transparent;
            text-align: center;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            transition: all 0.2s;
        }

        .journey-step-cell.active {
            background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.2);
        }

        .journey-step-cell.completed {
            background: #e0f2fe;
            color: #0369a1;
        }

        .journey-step-number {
            font-size: 11px;
            opacity: 0.85;
        }

        /* =========================================================
           OUTDOOR NAVIGATION: HUD TOTAL JARAK & JARAK ANTAR POINT
        ========================================================= */
        .outdoor-nav-hud {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 45;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 14px;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
            color: #ffffff;
            pointer-events: auto;
            font-family: 'Plus Jakarta Sans', sans-serif;
            animation: fadeInDown 0.3s ease-out;
        }

        .outdoor-nav-hud .hud-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .outdoor-nav-hud .hud-icon {
            font-size: 18px;
        }

        .outdoor-nav-hud .hud-text {
            display: flex;
            flex-direction: column;
        }

        .outdoor-nav-hud .hud-label {
            font-size: 9px;
            font-weight: 700;
            color: #94a3b8;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .outdoor-nav-hud .hud-val {
            font-size: 14px;
            font-weight: 800;
            color: #38bdf8;
            line-height: 1.2;
        }

        .outdoor-nav-hud .hud-val.emerald {
            color: #34d399;
        }

        .outdoor-nav-hud .hud-divider {
            width: 1px;
            height: 24px;
            background: rgba(255, 255, 255, 0.2);
        }

        @media (max-width: 640px) {
            .outdoor-nav-hud {
                top: 8px;
                left: 8px;
                right: 8px;
                padding: 6px 10px;
                gap: 8px;
                justify-content: space-around;
            }

            .outdoor-nav-hud .hud-val {
                font-size: 12px;
            }

            .outdoor-nav-hud .hud-label {
                font-size: 8px;
            }
        }

        .outdoor-segments-card {
            margin-top: 18px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 18px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            text-align: left;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .outdoor-segments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .outdoor-segments-title {
            font-size: 14px;
            font-weight: 800;
            color: #064e3b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .outdoor-segments-total-badge {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 800;
        }

        .outdoor-segments-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .outdoor-segment-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
            font-size: 12.5px;
            transition: all 0.2s;
        }

        .outdoor-segment-item:hover {
            background: #f0fdf4;
            border-color: #bbf7d0;
            transform: translateX(2px);
        }

        .outdoor-segment-endpoints {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            font-weight: 600;
            color: #334155;
        }

        .outdoor-segment-step-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #0284c7;
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .outdoor-segment-arrow {
            color: #94a3b8;
            font-size: 13px;
        }

        .outdoor-segment-dist {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            white-space: nowrap;
            border: 1px solid #bae6fd;
        }

        /* Marker aktif untuk rute outdoor */
        .nav-route-marker {
            position: absolute;
            transform: translate(-50%, -100%);
            z-index: 45;
            pointer-events: auto;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: transform 0.2s;
        }

        .nav-route-marker:hover {
            transform: translate(-50%, -105%) scale(1.1);
            z-index: 50;
        }

        .nav-route-marker-pin {
            width: 28px;
            height: 28px;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
            border: 2px solid #ffffff;
        }

        .nav-route-marker-pin span {
            transform: rotate(45deg);
            font-size: 11px;
            font-weight: 800;
            color: #ffffff;
        }

        .nav-route-marker.start .nav-route-marker-pin {
            background: #10b981;
        }

        .nav-route-marker.step .nav-route-marker-pin {
            background: #0284c7;
        }

        .nav-route-marker.target .nav-route-marker-pin {
            background: #ef4444;
        }

        .nav-route-marker-label {
            margin-top: 4px;
            background: rgba(15, 23, 42, 0.85);
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 6px;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Animasi garis rute aktif */
        @keyframes navDashAnim {
            to {
                stroke-dashoffset: -32;
            }
        }

        .nav-path-active-pulse {
            stroke-dasharray: 10 6;
            animation: navDashAnim 1.2s linear infinite;
        }

        /* =========================================================
           TUTORIAL USER PENGGUNA SIBERMAP (MODERN & ATTRACTIVE)
           ========================================================= */
        .hero-tutorial-wrapper {
            margin: 18px 0 10px 0;
            display: inline-flex;
            justify-content: center;
            position: relative;
        }

        .tutorial-hero-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 12px 24px;
            background: linear-gradient(135deg, #0d9488 0%, #059669 50%, #047857 100%);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 9999px;
            color: #ffffff;
            cursor: pointer;
            box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.45), 0 8px 10px -6px rgba(5, 150, 105, 0.2);
            transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            user-select: none;
            overflow: visible;
        }

        .tutorial-hero-btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 16px 32px -6px rgba(5, 150, 105, 0.55), 0 10px 14px -6px rgba(5, 150, 105, 0.3);
            background: linear-gradient(135deg, #0f766e 0%, #047857 50%, #065f46 100%);
        }

        .tutorial-hero-btn:active {
            transform: translateY(1px) scale(0.99);
        }

        .tutorial-btn-pulse-glow {
            position: absolute;
            inset: -4px;
            border-radius: 9999px;
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.4), rgba(16, 185, 129, 0.4));
            z-index: -1;
            filter: blur(8px);
            animation: tutGlowPulse 2.4s ease-in-out infinite;
        }

        @keyframes tutGlowPulse {

            0%,
            100% {
                opacity: 0.5;
                transform: scale(1);
            }

            50% {
                opacity: 0.95;
                transform: scale(1.04);
            }
        }

        .tutorial-btn-badge {
            position: absolute;
            top: -10px;
            right: 18px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.05em;
            padding: 2px 9px;
            border-radius: 9999px;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 10px rgba(217, 119, 6, 0.45);
            animation: tutBadgeBounce 2s ease-in-out infinite;
        }

        @keyframes tutBadgeBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-3px);
            }
        }

        .tutorial-btn-inner {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .tutorial-btn-icon-wrapper {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.4);
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .tutorial-hero-btn:hover .tutorial-btn-icon-wrapper {
            transform: rotate(12deg) scale(1.08);
        }

        .tutorial-btn-text {
            display: flex;
            flex-direction: column;
            text-align: left;
            line-height: 1.25;
        }

        .tutorial-btn-text strong {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.01em;
        }

        .tutorial-btn-text small {
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 400;
            margin-top: 2px;
        }

        .tutorial-btn-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-left: 6px;
            transition: transform 0.25s ease;
            color: #a7f3d0;
        }

        .tutorial-hero-btn:hover .tutorial-btn-arrow {
            transform: translateX(4px);
        }

        /* Modal Overlay & Backdrop */
        .tutorial-overlay {
            position: fixed;
            inset: 0;
            z-index: 100000;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .tutorial-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .tutorial-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        /* Modal Card */
        .tutorial-modal {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 900px;
            max-height: 92vh;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.95) translateY(12px);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .tutorial-overlay.active .tutorial-modal {
            transform: scale(1) translateY(0);
        }

        /* Modal Header */
        .tutorial-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 1px solid #e2e8f0;
        }

        .tutorial-header-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tutorial-header-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #059669, #0d9488);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.25);
        }

        .tutorial-header-text h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .tutorial-header-text p {
            margin: 2px 0 0 0;
            font-size: 12px;
            color: #64748b;
        }

        .tutorial-close-btn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .tutorial-close-btn:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
            transform: rotate(90deg);
        }

        /* Top Progress Bar & Dots */
        .tutorial-progress-bar-wrap {
            height: 4px;
            background: #e2e8f0;
            width: 100%;
            position: relative;
        }

        .tutorial-progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #059669, #10b981);
            transition: width 0.35s ease;
        }

        .tutorial-nav-tabs {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .tutorial-tab-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .tutorial-tab-pill:hover {
            border-color: #10b981;
            color: #047857;
            background: #ecfdf5;
        }

        .tutorial-tab-pill.active {
            background: linear-gradient(135deg, #059669, #047857);
            color: #ffffff;
            border-color: #047857;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.3);
        }

        .tutorial-tab-pill.completed {
            border-color: #a7f3d0;
            color: #047857;
            background: #f0fdf4;
        }

        /* Modal Body */
        .tutorial-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .tutorial-step-card {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 24px;
            align-items: stretch;
        }

        @media (max-width: 768px) {
            .tutorial-step-card {
                grid-template-columns: 1fr;
            }
        }

        /* Image Showcase Card */
        .tutorial-image-container {
            position: relative;
            background: #0f172a;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.25);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            min-height: 280px;
        }

        .tutorial-image-tag {
            position: absolute;
            top: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(6px);
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .tutorial-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.35s ease;
            cursor: pointer;
        }

        .tutorial-image-container:hover .tutorial-img {
            transform: scale(1.02);
        }

        .tutorial-image-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.6) 70%, transparent 100%);
            padding: 24px 16px 10px;
            color: #ffffff;
            font-size: 12px;
            line-height: 1.4;
            z-index: 2;
        }

        /* Step Details Column */
        .tutorial-details-col {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 16px;
        }

        .tutorial-step-header {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .tutorial-step-category {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #059669;
            background: #ecfdf5;
            padding: 4px 10px;
            border-radius: 9999px;
            width: fit-content;
        }

        .tutorial-step-title {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.3;
        }

        .tutorial-step-desc {
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
            margin: 0;
        }

        /* Instructions List */
        .tutorial-points-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tutorial-point-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13.5px;
            color: #334155;
            line-height: 1.5;
            background: #f8fafc;
            padding: 10px 14px;
            border-radius: 12px;
            border-left: 3px solid #059669;
            transition: all 0.2s ease;
        }

        .tutorial-point-item:hover {
            background: #f1f5f9;
            transform: translateX(3px);
        }

        .tutorial-point-number {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #059669;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Pro Tip Box */
        .tutorial-tip-box {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 12px 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .tutorial-tip-icon {
            font-size: 20px;
            flex-shrink: 0;
        }

        .tutorial-tip-text {
            font-size: 12.5px;
            color: #92400e;
            line-height: 1.45;
        }

        .tutorial-tip-text strong {
            color: #78350f;
            display: block;
            margin-bottom: 2px;
            font-weight: 700;
        }

        /* Modal Footer */
        .tutorial-modal-footer {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .tutorial-counter {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
        }

        .tutorial-footer-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tut-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .tut-btn-secondary {
            background: #ffffff;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .tut-btn-secondary:hover:not(:disabled) {
            background: #f1f5f9;
            color: #0f172a;
        }

        .tut-btn-secondary:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .tut-btn-primary {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }

        .tut-btn-primary:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.45);
            transform: translateY(-1px);
        }

        .tut-btn-finish {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.35);
        }

        .tut-btn-finish:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            box-shadow: 0 6px 16px rgba(217, 119, 6, 0.5);
            transform: translateY(-1px);
        }
    </style>
</head>

<body>

    <!-- =========================================================
         GLOBAL LOADING & SPLASH SCREEN WITH PULSING BADGE
    ========================================================== -->
    <div id="global-loader" class="global-loader" role="status" aria-label="Memuat SiberMap...">
        <div class="loader-content">
            <div class="loader-logo-wrap">
                <!-- Ring-ring denyut memancar -->
                <div class="loader-ring"></div>
                <div class="loader-ring"></div>
                <div class="loader-ring"></div>
                <!-- Logo badge berdenyut -->
                <img src="{{ asset('images/sibermap-badge.png') }}" alt="SiberMap" class="loader-logo-img">
            </div>
            <h2 class="loader-title" id="loader-title">Siber<span>Map</span></h2>
            <p class="loader-sub" id="loader-sub">Peta &amp; Navigasi Kampus UINSSC</p>
            <div class="loader-dots">
                <span class="loader-dot"></span>
                <span class="loader-dot"></span>
                <span class="loader-dot"></span>
            </div>
        </div>
    </div>

    <!-- =========================================================
         HEADER (STICKY & MODERN TOPBAR)
    ========================================================== -->

    <header class="topbar">
        <div class="topbar-inner">

            <div class="brand" onclick="showLocations()">
                <div class="brand-logo-container">
                    <img src="{{ asset('images/logo-uinssc_v2.png') }}" alt="Logo UINSSC" class="brand-logo-img">
                </div>

                <div class="brand-text">
                    <strong>SiberMap UINSSC</strong>
                    <span>Peta & Navigasi Kampus</span>
                </div>
            </div>

            <div class="search-area">

                <div class="search-box">

                    <div class="search-icon">
                        🔎
                    </div>

                    <input type="text" id="search-input" placeholder="Cari gedung, ruangan, atau area..."
                        autocomplete="off">

                </div>

                <div id="search-results" class="search-results"></div>

            </div>

            <!-- Tombol Mode Siang & Malam (Pojok Kanan Atas) -->
            <div class="topbar-actions">
                <button type="button" id="theme-toggle-btn" class="theme-toggle-btn" onclick="toggleTheme()"
                    title="Ganti Mode Cerah / Malam" aria-label="Ganti Mode Cerah / Malam">
                    <span class="theme-toggle-icon">☀️</span>
                    <span class="theme-toggle-label">Mode Cerah</span>
                </button>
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

        <section id="locations-view" class="view active">

            <div class="hero-section">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span> Peta Digital & Navigasi Kampus UINSSC
                </div>
                <h1 class="hero-title">
                    Jelajahi Kampus <span class="text-gradient">UINSSC</span>
                </h1>

                <!-- Tombol Tutorial Penggunaan SiberMap (Tepat di bawah tulisan Jelajahi Kampus UINSSC) -->
                <div class="hero-tutorial-wrapper">
                    <button type="button" class="tutorial-hero-btn" onclick="openTutorial()" id="btn-start-tutorial"
                        title="Klik untuk membuka tutorial lengkap SiberMap">
                        <span class="tutorial-btn-pulse-glow"></span>
                        <span class="tutorial-btn-badge">PANDUAN LENGKAP</span>
                        <div class="tutorial-btn-inner">
                            <span class="tutorial-btn-icon-wrapper">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                    <polyline points="2 17 12 22 22 17"></polyline>
                                    <polyline points="2 12 12 17 22 12"></polyline>
                                </svg>
                            </span>
                            <span class="tutorial-btn-text">
                                <strong>Panduan Tutorial SiberMap</strong>
                                <small>Pencarian, Navigasi Outdoor/Indoor &amp; Panorama 360°</small>
                            </span>
                            <span class="tutorial-btn-arrow">➔</span>
                        </div>
                    </button>
                </div>


            </div>

            <div id="location-grid" class="location-grid"></div>

        </section>


        <!-- =====================================================
             VIEW 2
             DENAH LOKASI KAMPUS
        ====================================================== -->

        <section id="campus-view" class="view">

            <div id="campus-breadcrumb" class="breadcrumb"></div>

            <div class="section-header">

                <div>

                    <h2 id="campus-title">
                        Denah Lokasi Kampus
                    </h2>

                    <p id="campus-description"></p>

                </div>

                <div class="section-header-actions">

                    <button type="button" class="btn btn-light" onclick="showLocations()">
                        ← Semua Lokasi
                    </button>

                </div>

            </div>


            <div id="campus-status" style="display:none;"></div>


            <div class="map-card">

                <div class="map-toolbar">

                    <button type="button" class="btn btn-light" onclick="showLocations()">
                        🏠 Lokasi Kampus
                    </button>

                    <button type="button" class="btn btn-light" onclick="resetCampusMapPosition()">
                        ↺ Reset Tampilan
                    </button>

                    <div class="map-toolbar-info">
                        💡 Sentuh & geser untuk panning • Cubit / Zoom untuk melihat detail
                    </div>

                </div>


                <div class="campus-map-wrapper" id="campus-map-wrapper">

                    <div id="campus-map" class="campus-map"></div>

                    <!-- Floating Zoom & Rotate Controls -->
                    <div class="map-floating-controls" id="campus-map-controls">
                        <button type="button" class="map-ctrl-btn" title="Zoom In"
                            onclick="campusPanZoom.zoomIn()">+</button>
                        <div class="map-zoom-level" id="campus-zoom-level">100%</div>
                        <button type="button" class="map-ctrl-btn" title="Zoom Out"
                            onclick="campusPanZoom.zoomOut()">−</button>
                        <div class="map-ctrl-divider"></div>
                        <button type="button" class="map-ctrl-btn map-compass-btn"
                            title="Arahkan ke Utara (Reset Putaran)" onclick="campusPanZoom.resetRotation()">
                            <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)"
                            onclick="campusPanZoom.rotateLeft()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)"
                            onclick="campusPanZoom.rotateRight()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                                <path d="M21 3v5h-5" />
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Reset Tampilan"
                            onclick="campusPanZoom.reset()" style="font-size:13px;">↺</button>
                    </div>

                    <!-- Touch Hint -->
                    <div class="map-gesture-hint" id="campus-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>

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

        <section id="building-view" class="view">

            <div id="building-breadcrumb" class="breadcrumb"></div>

            <div class="section-header">

                <div>

                    <h2 id="building-title">
                        Detail Gedung
                    </h2>

                    <p id="building-subtitle"></p>

                </div>

                <div class="section-header-actions" id="building-header-actions">

                    <button type="button" class="btn btn-light" onclick="backToCampus()">
                        ← Kembali ke Denah Kampus
                    </button>

                </div>

            </div>


            <div id="building-content" class="detail-grid"></div>

        </section>


        <!-- =====================================================
             VIEW 4
             DENAH LANTAI
        ====================================================== -->

        <section id="floor-view" class="view">

            <div id="floor-breadcrumb" class="breadcrumb"></div>

            <div class="section-header">

                <div>

                    <h2 id="floor-title">
                        Denah Lantai
                    </h2>

                    <p id="floor-subtitle"></p>

                </div>

                <div class="section-header-actions" id="floor-header-actions">

                    <button type="button" class="btn btn-light" onclick="backToBuilding()">
                        ← Kembali ke Gedung
                    </button>

                </div>

            </div>

            <!-- Floor Switcher Bar -->
            <div id="floor-switcher-bar" class="floor-switcher-bar" style="display:none;"></div>

            <div class="map-card">

                <div class="map-toolbar">

                    <button type="button" class="btn btn-light" onclick="backToBuilding()">
                        🏢 Detail Gedung
                    </button>

                    <div id="floor-toolbar-actions"></div>

                    <button type="button" class="btn btn-light" onclick="resetFloorMapPosition()">
                        ↺ Reset Tampilan
                    </button>

                    <div class="map-toolbar-info">
                        💡 Sentuh & geser untuk panning • Cubit / Zoom untuk melihat detail
                    </div>

                </div>

                <div class="floor-map-wrapper" id="floor-map-wrapper">

                    <div id="floor-map" class="floor-map"></div>

                    <!-- Floating Zoom & Rotate Controls -->
                    <div class="map-floating-controls" id="floor-map-controls">
                        <button type="button" class="map-ctrl-btn" title="Zoom In"
                            onclick="floorPanZoom.zoomIn()">+</button>
                        <div class="map-zoom-level" id="floor-zoom-level">100%</div>
                        <button type="button" class="map-ctrl-btn" title="Zoom Out"
                            onclick="floorPanZoom.zoomOut()">−</button>
                        <div class="map-ctrl-divider"></div>
                        <button type="button" class="map-ctrl-btn map-compass-btn"
                            title="Arahkan ke Utara (Reset Putaran)" onclick="floorPanZoom.resetRotation()">
                            <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1" />
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)"
                            onclick="floorPanZoom.rotateLeft()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)"
                            onclick="floorPanZoom.rotateRight()">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                                <path d="M21 3v5h-5" />
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Reset Tampilan" onclick="floorPanZoom.reset()"
                            style="font-size:13px;">↺</button>
                    </div>

                    <!-- Touch Hint -->
                    <div class="map-gesture-hint" id="floor-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>

                </div>

            </div>

        </section>


        <!-- =====================================================
             VIEW 5
             DETAIL RUANGAN
        ====================================================== -->

        <section id="room-view" class="view">

            <div id="room-breadcrumb" class="breadcrumb"></div>

            <div class="room-title">

                <div>

                    <h2 id="room-title">
                        Detail Ruangan
                    </h2>

                    <p id="room-subtitle"></p>

                </div>

                <div id="room-header-actions" style="display: flex; gap: 8px;">

                    <button type="button" class="btn btn-light" onclick="backToFloor()">
                        ← Kembali ke Denah Lantai
                    </button>

                </div>

            </div>


            <div id="room-content" class="room-detail-grid"></div>

        </section>


        <!-- =====================================================
             VIEW 6
             NAVIGASI
        ====================================================== -->

        <section id="navigation-view" class="view">

            <div class="section-header" style="justify-content:flex-end; margin-bottom:14px;">
                <div>
                    <button type="button" class="btn btn-light" onclick="returnFromNavigation()">
                        ← Kembali
                    </button>
                </div>
            </div>


            <div id="navigation-content"></div>

        </section>

    </main>


    <!-- =========================================================
         FOOTER HAK CIPTA WEB (PUSTIKOM UINSSC)
    ========================================================== -->
    <footer class="site-footer">
        <div class="site-footer-inner">
            <div class="site-footer-brand">
                <img src="{{ asset('images/logo-uinssc_v2.png') }}" alt="Logo UINSSC" class="site-footer-logo">
                <span class="site-footer-brand-text">SiberMap UINSSC</span>
            </div>
            <div class="site-footer-copyright">
                Hak Cipta &copy; 2026 PUSTIKOM UIN Siber Syekh Nurjati Cirebon. All Rights Reserved.
            </div>
        </div>
    </footer>


    <!-- =========================================================
         TUTORIAL USER MODAL (PANDUAN INTERAKTIF SIBERMAP)
    ========================================================== -->
    <div id="tutorial-overlay" class="tutorial-overlay" role="dialog" aria-modal="true"
        aria-labelledby="tutorial-modal-title">
        <div class="tutorial-backdrop" onclick="closeTutorial()"></div>
        <div class="tutorial-modal">
            <!-- Modal Header -->
            <div class="tutorial-modal-header">
                <div class="tutorial-header-brand">
                    <div class="tutorial-header-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                            <polyline points="2 17 12 22 22 17"></polyline>
                            <polyline points="2 12 12 17 22 12"></polyline>
                        </svg>
                    </div>
                    <div class="tutorial-header-text">
                        <h3 id="tutorial-modal-title">Panduan Penggunaan SiberMap UINSSC</h3>
                        <p>Pelajari fitur pencarian, rute outdoor &amp; indoor, dan panorama 360° interaktif</p>
                    </div>
                </div>
                <button type="button" class="tutorial-close-btn" onclick="closeTutorial()" aria-label="Tutup Tutorial">
                    &times;
                </button>
            </div>

            <!-- Progress Bar -->
            <div class="tutorial-progress-bar-wrap">
                <div id="tutorial-progress-bar" class="tutorial-progress-bar-fill" style="width: 12.5%;"></div>
            </div>

            <!-- Tabs Navigation -->
            <div class="tutorial-nav-tabs" id="tutorial-tabs-list">
                <!-- Tabs filled by JavaScript -->
            </div>

            <!-- Modal Dynamic Content Body -->
            <div class="tutorial-modal-body" id="tutorial-body-content">
                <!-- Step card injected by JavaScript -->
            </div>

            <!-- Modal Footer -->
            <div class="tutorial-modal-footer">
                <div class="tutorial-counter" id="tutorial-step-counter">
                    Langkah <strong>1</strong> dari <strong>8</strong>
                </div>
                <div class="tutorial-footer-actions">
                    <button type="button" class="tut-btn tut-btn-secondary" id="tut-prev-btn" onclick="tutorialPrev()"
                        disabled>
                        &larr; Sebelumnya
                    </button>
                    <button type="button" class="tut-btn tut-btn-primary" id="tut-next-btn" onclick="tutorialNext()">
                        Selanjutnya &rarr;
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- =========================================================
         PANORAMA / POINT PREVIEW MODAL
    ========================================================== -->

    <div id="point-modal" class="modal">

        <div class="modal-content">

            <button type="button" class="modal-close" onclick="closePointModal()">
                ×
            </button>

            <div class="modal-header">

                <h2 id="point-modal-title">
                    Preview Titik
                </h2>

                <p id="point-modal-description"></p>

            </div>

            <div id="point-preview-content" class="point-preview"></div>

        </div>

    </div>


    <!-- =========================================================
         ROOM DETAIL MODAL
    ========================================================== -->

    <div id="room-modal" class="modal">

        <div class="modal-content">

            <button type="button" class="modal-close" onclick="closeRoomModal()">
                ×
            </button>

            <div id="room-modal-content"></div>

        </div>

    </div>


    <!-- =========================================================
         AREA DETAIL MODAL
    ========================================================== -->

    <div id="area-modal" class="modal" onclick="if(event.target === this) closeAreaModal()">

        <div class="modal-content" style="max-width: 480px;">

            <button type="button" class="modal-close" onclick="closeAreaModal()">
                ×
            </button>

            <div id="area-modal-content"></div>

        </div>

    </div>


    <script>
        /*
        |--------------------------------------------------------------------------
        | DATA DARI LARAVEL
        |--------------------------------------------------------------------------
        */

        const campusData = @json($locations);
        const SIBERMAP_BADGE_URL = @json(asset('images/sibermap-badge.png'));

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
        const INDOOR_PATH_URL = @json(route('sibermap.indoor-path'));
        const MULTI_FLOOR_PATH_URL = @json(route('sibermap.multi-floor-path'));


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

        /* Koordinat GPS Terkini User (Real-time / Cached) */
        let userGpsCoordinates = null;
        try {
            const cachedGps = sessionStorage.getItem('sibermap_user_gps');
            if (cachedGps) {
                userGpsCoordinates = JSON.parse(cachedGps);
            }
        } catch (e) {
            console.warn('Gagal membaca cache GPS:', e);
        }

        /* State Navigasi Multi-Lantai & Antar Kampus */
        let currentMultiFloorData = null;
        let currentMultiFloorStageIndex = 0;
        let currentCrossCampusState = null;
        window.indoorMultiFloorPanZoom = null;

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

        function escapeHtml(value) {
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


        function escapeAttribute(value) {
            return escapeHtml(value);
        }


        function formatNavigationDistance(meters) {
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


        function getBuildingFloors(building) {
            if (!building || !Array.isArray(building.floors)) {
                return [];
            }

            return building.floors;
        }

        function getBuildingFloorCount(building) {
            const floors = getBuildingFloors(building);
            if (floors.length > 0) return floors.length;
            const total = Number(building?.total_floors || building?.floor_count || 0);
            return total > 0 ? total : 1;
        }

        function getCampusAreaMeta(type) {
            const t = String(type || 'default').toLowerCase();
            if (t === 'parking') {
                return { icon: '🅿️', label: 'Parkiran', className: 'area-type-parking' };
            }
            if (t === 'garden') {
                return { icon: '🌳', label: 'Taman', className: 'area-type-garden' };
            }
            if (t === 'field') {
                return { icon: '⚽', label: 'Lapangan', className: 'area-type-field' };
            }
            if (t === 'open_area') {
                return { icon: '🏛️', label: 'Area Terbuka', className: 'area-type-open_area' };
            }
            return { icon: '📍', label: 'Area Kampus', className: 'area-type-default' };
        }

        function parseBuildingBoundaryPoints(boundary) {
            if (!boundary) return null;
            try {
                const parsed = typeof boundary === 'string' ? JSON.parse(boundary) : boundary;
                if (Array.isArray(parsed) && parsed.length >= 3) {
                    return parsed.map(pt => ({
                        x: Math.round(Number(pt.x) || 0),
                        y: Math.round(Number(pt.y) || 0)
                    }));
                }
            } catch (e) {
                console.warn('Error parsing boundary points:', e);
            }
            return null;
        }

        function getPolygonCentroid(points) {
            if (!points || points.length === 0) return { x: 50, y: 50 };
            if (points.length === 1) return { x: points[0].x, y: points[0].y };
            if (points.length === 2) return { x: (points[0].x + points[1].x) / 2, y: (points[0].y + points[1].y) / 2 };

            let signedArea = 0;
            let cx = 0;
            let cy = 0;
            const n = points.length;

            for (let i = 0; i < n; i++) {
                const p1 = points[i];
                const p2 = points[(i + 1) % n];
                const a = (p1.x * p2.y) - (p2.x * p1.y);
                signedArea += a;
                cx += (p1.x + p2.x) * a;
                cy += (p1.y + p2.y) * a;
            }

            signedArea = signedArea * 0.5;
            if (Math.abs(signedArea) < 1e-5) {
                let sx = 0, sy = 0;
                points.forEach(p => { sx += p.x; sy += p.y; });
                return {
                    x: Math.max(15, Math.min(85, Math.round(sx / n))),
                    y: Math.max(15, Math.min(85, Math.round(sy / n)))
                };
            }

            cx = cx / (6 * signedArea);
            cy = cy / (6 * signedArea);

            return {
                x: Math.max(15, Math.min(85, Math.round(cx))),
                y: Math.max(15, Math.min(85, Math.round(cy)))
            };
        }

        function renderCustomPolygonBuilding3d(building, boundaryPoints, floors, isTarget = false) {
            const bId = Number(building.id || 0) || Math.floor(Math.random() * 100000);
            const bHeight = Math.max(Number(building.height || 80), 20);
            const extrusionPx = Math.min(floors * 11 + 3, 36);
            const dy = Math.max(6, Math.min(22, (extrusionPx / bHeight) * 100));

            // Pastikan titik terurut Clockwise
            let area = 0;
            const n = boundaryPoints.length;
            for (let i = 0; i < n; i++) {
                const p1 = boundaryPoints[i];
                const p2 = boundaryPoints[(i + 1) % n];
                area += (p2.x - p1.x) * (p2.y + p1.y);
            }
            const pts = area > 0 ? [...boundaryPoints] : [...boundaryPoints].reverse();

            const badgeText = isTarget ? `🎯 ${floors} Lt` : `${floors} Lt`;
            const roofFill = isTarget ? `url(#bld-roof-target-${bId})` : `url(#bld-roof-${bId})`;
            const roofStroke = isTarget ? '#e11d48' : '#047857';

            // Dinding ekstrusi 3D mengikuti setiap sisi poligon
            let wallsHtml = '';
            for (let i = 0; i < n; i++) {
                const p1 = pts[i];
                const p2 = pts[(i + 1) % n];
                const dx = p2.x - p1.x;
                const dy_edge = p2.y - p1.y;
                const len = Math.sqrt(dx * dx + dy_edge * dy_edge);
                if (len < 0.1) continue;

                // Komponen normal luar Y: ny = -dx / len
                // Jika ny > 0.05, sisi menghadap ke pengamat (depan / south)
                const ny = -dx / len;
                const isFrontFacing = ny > 0.05;
                const isSideFacing = Math.abs(ny) <= 0.05;

                let fill = '';
                let stroke = '';
                if (isFrontFacing) {
                    fill = isTarget ? `url(#bld-front-target-${bId})` : `url(#bld-front-${bId})`;
                    stroke = isTarget ? '#be123c' : '#047857';
                } else if (isSideFacing) {
                    fill = isTarget ? '#9f1239' : '#065f46';
                    stroke = isTarget ? '#881337' : '#047857';
                } else {
                    fill = isTarget ? '#881337' : '#064e3b';
                    stroke = isTarget ? '#701a2b' : '#047857';
                }

                // Quad dinding: atap1 -> atap2 -> dasar2 -> dasar1
                const quad = `${p1.x},${p1.y} ${p2.x},${p2.y} ${p2.x},${p2.y + dy} ${p1.x},${p1.y + dy}`;
                wallsHtml += `<polygon class="bld-wall-poly" points="${quad}" fill="${fill}" stroke="${stroke}" stroke-width="0.8" stroke-linejoin="round" />`;

                // Garis pembagi lantai arsitektural pada dinding depan
                if (isFrontFacing && floors > 1 && len > 12) {
                    for (let fl = 1; fl < floors; fl++) {
                        const ratio = fl / floors;
                        const ly1 = p1.y + (dy * ratio);
                        const ly2 = p2.y + (dy * ratio);
                        wallsHtml += `<line x1="${p1.x}" y1="${ly1}" x2="${p2.x}" y2="${ly2}" stroke="rgba(255,255,255,0.4)" stroke-width="0.7" stroke-dasharray="3,1.5" />`;
                    }
                }
            }

            // Bayangan tanah (ground shadow) mengikuti bentuk gedung
            const shadowPoints = pts.map(p => `${p.x},${p.y + dy + 2.5}`).join(' ');

            // Atap poligon di posisi asli
            const roofPoints = pts.map(p => `${p.x},${p.y}`).join(' ');

            // Titik centroid untuk label teks agar selalu di tengah massa gedung
            const centroid = getPolygonCentroid(pts);

            return `
                <svg class="building-custom-3d-svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="bld-roof-${bId}" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#ffffff"/>
                            <stop offset="100%" stop-color="#f0fdf4"/>
                        </linearGradient>
                        <linearGradient id="bld-roof-target-${bId}" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#fff1f2"/>
                            <stop offset="100%" stop-color="#ffe4e6"/>
                        </linearGradient>
                        <linearGradient id="bld-front-${bId}" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#059669"/>
                            <stop offset="100%" stop-color="#047857"/>
                        </linearGradient>
                        <linearGradient id="bld-front-target-${bId}" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#e11d48"/>
                            <stop offset="100%" stop-color="#be123c"/>
                        </linearGradient>
                        <filter id="bld-shadow-${bId}" x="-25%" y="-25%" width="150%" height="150%">
                            <feGaussianBlur in="SourceGraphic" stdDeviation="1.8"/>
                        </filter>
                    </defs>
                    <polygon class="bld-shadow-poly" points="${shadowPoints}" fill="rgba(15, 23, 42, 0.2)" filter="url(#bld-shadow-${bId})" />
                    <g class="bld-walls-group">
                        ${wallsHtml}
                    </g>
                    <polygon class="bld-roof-poly" points="${roofPoints}" fill="${roofFill}" stroke="${roofStroke}" stroke-width="2.5" stroke-linejoin="round" />
                </svg>
                <div class="building-name-overlay" style="position:absolute; left:${centroid.x}%; top:${centroid.y}%; transform:translate(-50%, -50%); z-index:10; pointer-events:none; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:2px; text-align:center; max-width:90%;">
                    <span class="building-roof-name">${escapeHtml(building.name || 'Gedung')}</span>
                    <span class="building-roof-badge">${badgeText}</span>
                </div>
                <span class="building-name-full-tooltip">${escapeHtml(building.name || 'Gedung')}</span>
            `;
        }

        function getBuilding3dInnerHtml(building, isTarget = false) {
            const floors = getBuildingFloorCount(building);
            const extrusionH = Math.min(floors * 12, 48);
            const boundaryPoints = parseBuildingBoundaryPoints(building.boundary);

            // Jika gedung memiliki bentuk poligon kustom (L-shape, T-shape, polygon, dll)
            if (boundaryPoints && boundaryPoints.length >= 3) {
                return renderCustomPolygonBuilding3d(building, boundaryPoints, floors, isTarget);
            }

            // Default untuk gedung persegi panjang biasa (non-custom polygon)
            let facadeFloorsHtml = '';
            for (let f = 1; f <= floors; f++) {
                facadeFloorsHtml += `
                    <div class="building-facade-floor" title="Lantai ${f}">
                        <div class="building-facade-windows">
                            <span class="b-win"></span>
                            <span class="b-win"></span>
                            <span class="b-win"></span>
                            <span class="b-win"></span>
                        </div>
                        <div class="building-floor-num">${f}F</div>
                    </div>
                `;
            }

            const badgeText = isTarget ? `🎯 ${floors} Lt` : `${floors} Lt`;

            return `
                <div class="building-shadow-3d"></div>
                <div class="building-facade-3d" style="height: ${extrusionH}px;">
                    ${facadeFloorsHtml}
                </div>
                <div class="building-roof-3d">
                    <div class="building-roof-plate"></div>
                    <div class="building-name-overlay">
                        <span class="building-roof-name">${escapeHtml(building.name || 'Gedung')}</span>
                        <span class="building-roof-badge">${badgeText}</span>
                    </div>
                </div>
                <span class="building-name-full-tooltip">${escapeHtml(building.name || 'Gedung')}</span>
            `;
        }


        function getFloorRooms(floor) {
            if (!floor || !Array.isArray(floor.rooms)) {
                return [];
            }

            return floor.rooms;
        }


        function getFloorNavigationPoints(floor) {
            if (!floor) return [];
            return Array.isArray(floor.floorNavigationPoints)
                ? floor.floorNavigationPoints
                : (Array.isArray(floor.floor_navigation_points)
                    ? floor.floor_navigation_points
                    : []);
        }


        function getFloorNavigationPaths(floor) {
            if (!floor) return [];
            return Array.isArray(floor.floorNavigationPaths)
                ? floor.floorNavigationPaths
                : (Array.isArray(floor.floor_navigation_paths)
                    ? floor.floor_navigation_paths
                    : []);
        }


        function getFloorPathsSvgHtml(paths, points) {
            if (!Array.isArray(paths) || paths.length === 0 || !Array.isArray(points) || points.length === 0) {
                return '';
            }
            const pointMap = new Map();
            points.forEach(p => {
                if (p && p.id) pointMap.set(Number(p.id), p);
            });

            let linesHtml = '';
            paths.forEach(path => {
                const p1 = pointMap.get(Number(path.from_point_id));
                const p2 = pointMap.get(Number(path.to_point_id));
                if (!p1 || !p2) return;
                const x1 = Number(p1.position_x || 0);
                const y1 = Number(p1.position_y || 0);
                const x2 = Number(p2.position_x || 0);
                const y2 = Number(p2.position_y || 0);

                linesHtml += `
                    <line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" 
                          stroke="#cbd5e1" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" />
                    <line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" 
                          stroke="#94a3b8" stroke-width="2" stroke-dasharray="6 4" stroke-linecap="round" />
                `;
            });

            if (!linesHtml) return '';

            return `
                <svg class="floor-corridors-svg" viewBox="0 0 1000 600" preserveAspectRatio="none"
                     style="position:absolute; inset:0; width:1000px; height:600px; pointer-events:none; z-index:2;">
                    ${linesHtml}
                </svg>
            `;
        }


        /*
        |--------------------------------------------------------------------------
        | GAMBAR KOTAK ARSITEKTURAL TITIK DENAH LANTAI (PINTU KACA, PINTU KAYU, TANGGA, LIFT)
        |--------------------------------------------------------------------------
        */
        function getFloorPointGraphicBox(type, pt = {}) {
            let width = 42;
            let height = 32;
            let svgContent = '';
            let boxClass = '';
            let label = pt.name || '';

            switch (type) {
                case 'building_entrance':
                    width = 46;
                    height = 34;
                    boxClass = 'box-building-entrance';
                    label = label || 'Pintu Masuk Gedung';
                    svgContent = `<svg viewBox="0 0 48 38" class="floor-svg-asset" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="pubGlassGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#BAE6FD" stop-opacity="0.95"/>
                                <stop offset="50%" stop-color="#7DD3FC" stop-opacity="0.8"/>
                                <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.9"/>
                            </linearGradient>
                            <linearGradient id="pubMetalFrame" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#334155"/>
                                <stop offset="100%" stop-color="#0F172A"/>
                            </linearGradient>
                        </defs>
                        <rect x="2" y="2" width="44" height="34" rx="2" fill="url(#pubMetalFrame)"/>
                        <rect x="4" y="4" width="19" height="30" rx="1" fill="url(#pubGlassGrad)" stroke="#0284C7" stroke-width="0.75"/>
                        <rect x="25" y="4" width="19" height="30" rx="1" fill="url(#pubGlassGrad)" stroke="#0284C7" stroke-width="0.75"/>
                        <path d="M6 6 L18 6 L10 32 L4 32 Z" fill="#FFFFFF" opacity="0.4"/>
                        <path d="M27 6 L39 6 L31 32 L25 32 Z" fill="#FFFFFF" opacity="0.4"/>
                        <line x1="24" y1="3" x2="24" y2="35" stroke="#0F172A" stroke-width="1.5"/>
                        <rect x="20.5" y="14" width="1.8" height="12" rx="0.9" fill="#F8FAFC" stroke="#64748B" stroke-width="0.5"/>
                        <rect x="25.7" y="14" width="1.8" height="12" rx="0.9" fill="#F8FAFC" stroke="#64748B" stroke-width="0.5"/>
                        <rect x="18" y="2" width="12" height="2" rx="1" fill="#0284C7"/>
                    </svg>`;
                    break;

                case 'room_door':
                    width = 40;
                    height = 30;
                    boxClass = 'box-room-door';
                    label = label || 'Pintu Ruangan';
                    svgContent = `<svg viewBox="0 0 48 38" class="floor-svg-asset" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="pubWoodPanel" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#B45309"/>
                                <stop offset="50%" stop-color="#92400E"/>
                                <stop offset="100%" stop-color="#78350F"/>
                            </linearGradient>
                            <linearGradient id="pubWoodFrame" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#451A03"/>
                                <stop offset="100%" stop-color="#2D1102"/>
                            </linearGradient>
                        </defs>
                        <rect x="5" y="2" width="38" height="34" rx="2" fill="url(#pubWoodFrame)"/>
                        <rect x="8" y="4" width="32" height="30" rx="1" fill="url(#pubWoodPanel)"/>
                        <rect x="12" y="7" width="24" height="11" rx="1" fill="#78350F" stroke="#D97706" stroke-width="0.8"/>
                        <rect x="13.5" y="8.5" width="21" height="8" rx="0.5" fill="#92400E"/>
                        <rect x="12" y="20" width="24" height="11" rx="1" fill="#78350F" stroke="#D97706" stroke-width="0.8"/>
                        <rect x="13.5" y="21.5" width="21" height="8" rx="0.5" fill="#92400E"/>
                        <rect x="34" y="17" width="3" height="6" rx="1" fill="#FDE047" stroke="#CA8A04" stroke-width="0.5"/>
                        <circle cx="35.5" cy="18.5" r="1.2" fill="#EAB308"/>
                        <line x1="33" y1="18.5" x2="35.5" y2="18.5" stroke="#EAB308" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>`;
                    break;

                case 'stair':
                    width = 44;
                    height = 34;
                    boxClass = 'box-stair';
                    label = label || 'Tangga Gedung';
                    svgContent = `<svg viewBox="0 0 48 38" class="floor-svg-asset" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="pubStairConcrete" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#94A3B8"/>
                                <stop offset="100%" stop-color="#475569"/>
                            </linearGradient>
                        </defs>
                        <rect x="2" y="2" width="44" height="34" rx="3" fill="#F8FAFC" stroke="#CBD5E1" stroke-width="1"/>
                        <path d="M6 32 L6 26 L12 26 L12 20 L18 20 L18 14 L24 14 L24 8 L32 8 L32 32 Z" fill="url(#pubStairConcrete)"/>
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
                    break;

                case 'lift':
                    width = 42;
                    height = 34;
                    boxClass = 'box-lift';
                    label = label || 'Lift Gedung';
                    svgContent = `<svg viewBox="0 0 48 38" class="floor-svg-asset" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="pubLiftSteel" x1="0" y1="0" x2="0" y2="1">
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
                        <rect x="7" y="11" width="16" height="23" fill="url(#pubLiftSteel)"/>
                        <rect x="25" y="11" width="16" height="23" fill="url(#pubLiftSteel)"/>
                        <line x1="12" y1="12" x2="12" y2="33" stroke="#FFFFFF" stroke-width="1" opacity="0.6"/>
                        <line x1="30" y1="12" x2="30" y2="33" stroke="#FFFFFF" stroke-width="1" opacity="0.6"/>
                        <line x1="24" y1="11" x2="24" y2="34" stroke="#475569" stroke-width="1.8"/>
                        <rect x="42" y="18" width="2" height="6" rx="0.8" fill="#F8FAFC"/>
                        <circle cx="43" cy="20" r="0.6" fill="#7C3AED"/>
                    </svg>`;
                    break;

                default:
                    return null;
            }

            return {
                width,
                height,
                boxClass,
                svgContent,
                label
            };
        }

        function renderFloorPointBoxHtml(pt, isOnRoute = false) {
            const graphic = getFloorPointGraphicBox(pt.type, pt);
            const x = Number(pt.position_x || 0);
            const y = Number(pt.position_y || 0);

            if (!graphic) {
                if (pt.type === 'junction') {
                    const hasPanorama = !!(pt.panorama);
                    if (!hasPanorama) {
                        return '';
                    }

                    const panoramaUrl = imageUrl(pt.panorama);
                    const clickAttr = `onclick="event.stopPropagation(); openMediaPreview('${escapeAttribute(panoramaUrl)}', '${escapeAttribute((pt.name || 'Persimpangan') + ' - Panorama 360°')}')"`;

                    return `
                        <div
                            ${clickAttr}
                            class="floor-junction-point has-panorama ${isOnRoute ? 'on-route' : ''}"
                            style="left: ${(x / 1000) * 100}%; top: ${(y / 600) * 100}%;"
                            title="${escapeAttribute((pt.name || 'Persimpangan') + ' (Klik untuk Panorama 360°)')}"
                        >
                            <span>360°</span>
                        </div>
                    `;
                }
                return '';
            }

            const { width, height, boxClass, svgContent, label } = graphic;

            return `
                <div
                    class="floor-point-container ${isOnRoute ? 'on-route' : ''}"
                    style="
                        left: ${(x / 1000) * 100}%;
                        top: ${(y / 600) * 100}%;
                        width: ${width}px;
                        height: ${height}px;
                    "
                    onclick="event.stopPropagation(); this.classList.toggle('is-active');"
                    title="${escapeAttribute(pt.name || label)}"
                >
                    <div class="floor-point-graphic ${boxClass}">
                        ${svgContent}
                    </div>
                    <div class="floor-point-badge">
                        ${escapeHtml(pt.name || label)}
                    </div>
                </div>
            `;
        }


        function findLocationById(id) {
            return campusData.find(function (location) {
                return Number(location.id) === Number(id);
            });
        }


        function findBuildingById(location, id) {
            if (!location || !Array.isArray(location.buildings)) {
                return null;
            }

            return location.buildings.find(function (building) {
                return Number(building.id) === Number(id);
            }) || null;
        }


        function findFloorById(building, id) {
            const floors = getBuildingFloors(building);

            return floors.find(function (floor) {
                return Number(floor.id) === Number(id);
            }) || null;
        }


        function findRoomById(floor, id) {
            const rooms = getFloorRooms(floor);

            return rooms.find(function (room) {
                return Number(room.id) === Number(id);
            }) || null;
        }


        function imageUrl(path) {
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


        function formatFacilities(value) {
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

        function hideAllViews() {
            document
                .querySelectorAll('.view')
                .forEach(function (view) {
                    view.classList.remove('active');
                });
        }


        function showView(id) {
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

        function renderLocations() {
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
                                <div class="location-card-header">
                                    <div class="location-icon-box">
                                        <svg class="location-card-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 21h20M4 21V8l8-5 8 5v13M9 21v-5a3 3 0 0 1 6 0v5"/>
                                            <circle cx="12" cy="7.5" r="1.5" fill="currentColor"/>
                                        </svg>
                                    </div>
                                    <div class="location-badge-pill">
                                        <span class="location-badge-dot"></span>
                                        <span>Kampus Terpadu</span>
                                    </div>
                                </div>

                                <div class="location-title-wrap">
                                    <h3 class="location-title">
                                        <span class="location-title-text">${escapeHtml(location.name)}</span>
                                        <span class="location-title-accent"></span>
                                    </h3>
                                </div>

                                <p class="location-desc">
                                    ${escapeHtml(
                            location.description ||
                            'Pusat kegiatan akademik dan fasilitas terpadu UINSSC'
                        )}
                                </p>

                                <div class="location-card-footer">
                                    <div class="location-stat">
                                        <span style="font-size:15px;">🏢</span>
                                        <span class="location-stat-info">
                                            <strong>${buildingCount}</strong> Gedung
                                        </span>
                                    </div>

                                    <div class="location-action-btn">
                                        <span>Lihat Denah</span>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14M12 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </div>

                            </article>
                        `;
                    })
                    .join('');
        }


        function showLocations() {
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

        function openLocation(locationId) {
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


        function renderCampusView() {
            if (!currentLocation) {
                return;
            }

            if (typeof campusPanZoom !== 'undefined' && campusPanZoom && typeof campusPanZoom.setBaseBearing === 'function') {
                const bearing = parseFloat(currentLocation.compass_bearing || 0) || 0;
                campusPanZoom.setBaseBearing(bearing);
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


        function renderCampusMap() {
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

                const meta = getCampusAreaMeta(area.type);

                html += `
                    <div
                        class="public-campus-area ${meta.className}"
                        data-area-id="${Number(area.id)}"
                        style="
                            left: ${(x / 1000) * 100}%;
                            top: ${(y / 600) * 100}%;
                            width: ${(width / 1000) * 100}%;
                            height: ${(height / 600) * 100}%;
                            transform: rotate(${Number(area.rotation || 0)}deg);
                            transform-origin: center center;
                            pointer-events: auto;
                            cursor: pointer;
                        "
                        onclick="event.stopPropagation(); openAreaModal(${Number(area.id)})"
                        title="${escapeAttribute(area.name)}"
                    >
                        <span class="public-campus-area-icon">
                            ${meta.icon}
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

                const floors = getBuildingFloorCount(building);
                const extrusionH = Math.min(floors * 12, 48);

                html += `
                    <div
                        class="public-building"
                        data-building-id="${Number(building.id)}"
                        style="
                            left: ${(x / 1000) * 100}%;
                            top: ${(y / 600) * 100}%;
                            width: ${(width / 1000) * 100}%;
                            height: ${(height / 600) * 100}%;
                            transform: rotate(${Number(building.rotation || 0)}deg);
                            transform-origin: center center;
                            --extrusion-h: ${extrusionH}px;
                            --floor-count: ${floors};
                            z-index: ${5 + floors};
                        "
                        onclick="event.stopPropagation(); openBuilding(${Number(building.id)})"
                        title="${escapeAttribute(building.name)}"
                    >
                        ${getBuilding3dInnerHtml(building, false)}
                    </div>
                `;
            });


            /*
            |--------------------------------------------------------------------------
            | SVG ROADS (JALUR NAVIGASI SEBAGAI JALAN RAYA / WALKWAY KAMPUS)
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

                let roadCasings = '';
                let roadSurfaces = '';
                let roadMarkings = '';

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

                    const x1 = Number(from.position_x || 0);
                    const y1 = Number(from.position_y || 0);
                    const x2 = Number(to.position_x || 0);
                    const y2 = Number(to.position_y || 0);

                    // 1. Casing / border luar jalan
                    roadCasings += `<line class="campus-road-casing" x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" />`;
                    // 2. Permukaan jalan aspal/paving
                    roadSurfaces += `<line class="campus-road-surface" x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" />`;
                    // 3. Marka garis tengah jalan
                    roadMarkings += `<line class="campus-road-marking" x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" />`;
                });

                html += roadCasings + roadSurfaces + roadMarkings;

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
                const isJunction = (point.type === 'junction');
                const isBuildingEntrance = (point.type === 'building_entrance');
                const hasPanorama = !isBuildingEntrance && !!(point.panorama || point.image || point.photo);

                // Jika titik adalah persimpangan dan BELUM ADA 360, jangan render bulet point (jadikan jalan biasa)
                if (isJunction && !hasPanorama) {
                    return;
                }

                const x =
                    Number(point.position_x || 0);

                const y =
                    Number(point.position_y || 0);

                let icon = getNavigationPointIcon(point.type);

                let labelHtml = '';
                if (isJunction && hasPanorama) {
                    icon = '360°';
                } else if (!isJunction) {
                    labelHtml = `
                        <span class="navigation-point-label ${isBuildingEntrance ? 'interactive-label' : ''}">
                            ${escapeHtml(point.name)}
                        </span>
                    `;
                }

                let clickAction = '';
                let cursorStyle = 'cursor: pointer;';
                let pointTitle = '';

                if (isBuildingEntrance) {
                    pointTitle = escapeHtml(point.name || 'Pintu Masuk Gedung');
                    clickAction = `onclick="event.stopPropagation(); openNavigationPoint(${Number(point.id)})"`;
                } else if (isJunction && hasPanorama) {
                    pointTitle = escapeHtml((point.name || 'Persimpangan') + ' (Klik untuk Panorama 360°)');
                    clickAction = `onclick="event.stopPropagation(); this.classList.toggle('is-active'); openNavigationPoint(${Number(point.id)})"`;
                } else {
                    pointTitle = escapeHtml((point.name || 'Titik Navigasi') + (hasPanorama ? ' (Klik untuk Panorama 360°)' : ''));
                    clickAction = `onclick="event.stopPropagation(); this.classList.toggle('is-active'); openNavigationPoint(${Number(point.id)})"`;
                }

                html += `
                    <div
                        class="
                            navigation-point
                            type-${escapeAttribute(point.type)}
                            ${isJunction && hasPanorama ? 'has-360' : ''}
                        "
                        style="
                            left: ${(x / 1000) * 100}%;
                            top: ${(y / 600) * 100}%;
                            ${cursorStyle}
                        "
                        title="${pointTitle}"
                        ${clickAction}
                    >

                        ${icon}

                        ${labelHtml}

                    </div>
                `;
            });


            campusMap.innerHTML = html;
        }


        function findNavigationPoint(points, id) {
            return points.find(function (point) {
                return Number(point.id) === Number(id);
            }) || null;
        }


        function getNavigationPointIcon(type, point = null) {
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
                if (point && !!(point.panorama || point.image || point.photo)) {
                    return '360°';
                }
                return '+';
            }

            return '•';
        }


        function resetCampusSelection() {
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

        function openNavigationPoint(pointId) {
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

            // Hapus 360 untuk titik pintu masuk gedung: jika terhubung dengan gedung, buka modal info gedung
            if (point.type === 'building_entrance') {
                const bId = point.building_id || point.buildingId;
                if (bId) {
                    openBuilding(Number(bId));
                }
                return;
            }

            const panorama =
                point.panorama ||
                point.image ||
                point.photo ||
                null;

            // Untuk titik persimpangan: apabila admin belum mengunggah 360, jangan munculkan modal atau tampilan 360
            if (point.type === 'junction' && !panorama) {
                return;
            }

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


        function getNavigationPointTypeName(type) {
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


        function closePointModal() {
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

        function openBuilding(buildingId) {
            if (!buildingId) {
                return;
            }

            // Pastikan currentLocation terisi dan sesuai dengan kampus pemilik gedung
            if (!currentLocation || !findBuildingById(currentLocation, buildingId)) {
                if (Array.isArray(campusData)) {
                    for (const loc of campusData) {
                        const b = findBuildingById(loc, buildingId);
                        if (b) {
                            currentLocation = loc;
                            break;
                        }
                    }
                }
            }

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


        function renderBuildingView() {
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


        function backToCampus() {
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

        function openFloor(floorId) {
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


        function renderFloorView() {
            if (
                !currentLocation ||
                !currentBuilding ||
                !currentFloor
            ) {
                return;
            }

            if (typeof floorPanZoom !== 'undefined' && floorPanZoom && typeof floorPanZoom.setBaseBearing === 'function') {
                let floorBearing = 0;
                if (currentFloor.compass_bearing !== null && currentFloor.compass_bearing !== undefined) {
                    floorBearing = parseFloat(currentFloor.compass_bearing) || 0;
                } else if (currentFloor.effective_compass_bearing !== undefined && currentFloor.effective_compass_bearing !== null) {
                    floorBearing = parseFloat(currentFloor.effective_compass_bearing) || 0;
                } else {
                    const locB = parseFloat(currentLocation.compass_bearing || 0) || 0;
                    const bldR = parseFloat(currentBuilding.rotation || 0) || 0;
                    floorBearing = (locB - bldR + 360) % 360;
                }
                floorPanZoom.setBaseBearing(floorBearing);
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


            const floorToolbarActions = document.getElementById('floor-toolbar-actions');
            if (floorToolbarActions) floorToolbarActions.innerHTML = '';

            renderFloorMap(rooms);
        }


        function getFloorBoundarySvgHtml(boundaryData, rooms = []) {
            let points = [];
            if (boundaryData) {
                if (Array.isArray(boundaryData)) {
                    points = boundaryData;
                } else if (Array.isArray(boundaryData.points)) {
                    points = boundaryData.points;
                }
            }

            // Jika belum ada batas khusus dari admin, buat batas otomatis sesuai kontur ruangan atau persegi proporsional
            if (!points || points.length < 3) {
                if (Array.isArray(rooms) && rooms.length > 0) {
                    let minX = 1000, minY = 600, maxX = 0, maxY = 0;
                    rooms.forEach(r => {
                        const rx = Number(r.position_x || 0);
                        const ry = Number(r.position_y || 0);
                        const rw = Number(r.width || 100);
                        const rh = Number(r.height || 70);
                        if (rx < minX) minX = rx;
                        if (ry < minY) minY = ry;
                        if (rx + rw > maxX) maxX = rx + rw;
                        if (ry + rh > maxY) maxY = ry + rh;
                    });
                    const pad = 30;
                    minX = Math.max(15, minX - pad);
                    minY = Math.max(15, minY - pad);
                    maxX = Math.min(985, maxX + pad);
                    maxY = Math.min(585, maxY + pad);
                    points = [
                        { x: minX, y: minY },
                        { x: maxX, y: minY },
                        { x: maxX, y: maxY },
                        { x: minX, y: maxY }
                    ];
                } else {
                    points = [
                        { x: 30, y: 30 },
                        { x: 970, y: 30 },
                        { x: 970, y: 570 },
                        { x: 30, y: 570 }
                    ];
                }
            }

            const pointsStr = points.map(p => `${Math.round(p.x)},${Math.round(p.y)}`).join(' ');

            return `
                <svg class="floor-boundary-svg" viewBox="0 0 1000 600" preserveAspectRatio="none"
                     style="position:absolute; inset:0; width:1000px; height:600px; pointer-events:none; z-index:0;">
                    <!-- Garis Batas Denah Lantai (Outline Only) -->
                    <polygon points="${pointsStr}"
                             fill="none"
                             stroke="#0f766e"
                             stroke-width="4"
                             stroke-linejoin="round"
                             stroke-linecap="round" />
                    <!-- Garis Dalam Sekunder Arsitektural -->
                    <polygon points="${pointsStr}"
                             fill="none"
                             stroke="#34d399"
                             stroke-width="1.5"
                             stroke-dasharray="10 5"
                             stroke-linejoin="round"
                             stroke-linecap="round" />
                </svg>
            `;
        }

        function renderFloorMap(rooms) {
            if (!floorMap) {
                return;
            }

            const floorPoints = getFloorNavigationPoints(currentFloor);

            if ((!rooms || rooms.length === 0) && floorPoints.length === 0) {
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
                        Belum ada ruangan atau titik pada lantai ini.
                    </div>
                `;
                return;
            }

            let html = '';

            // Render Garis Batas Denah Lantai (Floor Boundary Outline)
            const floorBoundaryData = currentFloor ? currentFloor.boundary : null;
            html += getFloorBoundarySvgHtml(floorBoundaryData, rooms);

            // Render Jalur Lorong Penghubung (Floor Navigation Paths)
            const floorPaths = getFloorNavigationPaths(currentFloor);
            html += getFloorPathsSvgHtml(floorPaths, floorPoints);

            // Render Ruangan
            if (Array.isArray(rooms) && rooms.length > 0) {
                html += rooms
                    .map(function (room) {
                        const x = Number(room.position_x || 0);
                        const y = Number(room.position_y || 0);
                        const width = Number(room.width || 100);
                        const height = Number(room.height || 70);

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

            // Render Kotak Visual Titik Navigasi (Pintu Masuk Gedung, Pintu Ruangan, Tangga, Lift)
            if (floorPoints.length > 0) {
                floorPoints.forEach(function (pt) {
                    html += renderFloorPointBoxHtml(pt, false);
                });
            }

            floorMap.innerHTML = html;
        }


        function backToBuilding() {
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

        function openRoom(roomId) {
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

        function renderRoomView() {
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


        function backToFloor() {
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

        function openMediaPreview(url, title) {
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

        function closeRoomModal() {
            document
                .getElementById('room-modal')
                .classList.remove('active');
        }


        /*
        |--------------------------------------------------------------------------
        | AREA MODAL (TAMPIL NAMA LENGKAP & AKSI NAVIGASI)
        |--------------------------------------------------------------------------
        */

        function openAreaModal(areaId) {
            let areas = [];
            let locName = currentLocation ? currentLocation.name : '';

            if (currentLocation) {
                areas = Array.isArray(currentLocation.campus_areas)
                    ? currentLocation.campus_areas
                    : (Array.isArray(currentLocation.campusAreas) ? currentLocation.campusAreas : []);
            }

            if (areas.length === 0 && currentNavigationCampus) {
                areas = Array.isArray(currentNavigationCampus.campus_areas)
                    ? currentNavigationCampus.campus_areas
                    : (Array.isArray(currentNavigationCampus.campusAreas) ? currentNavigationCampus.campusAreas : []);
                if (!locName) {
                    locName = currentNavigationCampus.name;
                }
            }

            if (areas.length === 0 && Array.isArray(campusData)) {
                campusData.forEach(function (loc) {
                    const locAreas = Array.isArray(loc.campus_areas) ? loc.campus_areas : (Array.isArray(loc.campusAreas) ? loc.campusAreas : []);
                    const found = locAreas.find(function (a) { return Number(a.id) === Number(areaId); });
                    if (found) {
                        areas = [found];
                        if (!locName) locName = loc.name;
                    }
                });
            }

            const area = areas.find(function (item) {
                return Number(item.id) === Number(areaId);
            });

            if (!area) {
                return;
            }

            const meta = getCampusAreaMeta(area.type);
            const container = document.getElementById('area-modal-content');
            if (!container) return;

            container.innerHTML = `
                <div class="modal-header" style="text-align:center; padding-bottom:14px; border-bottom:1px solid #e2e8f0;">
                    <div style="font-size:44px; margin-bottom:8px; line-height:1;">${meta.icon}</div>
                    <span style="display:inline-block; margin-bottom:8px; padding:4px 12px; border-radius:999px; font-size:11px; font-weight:700; background:#ecfdf5; color:#047857; text-transform:uppercase; letter-spacing:0.05em; border:1px solid #a7f3d0;">
                        ${escapeHtml(meta.label || 'Area Kampus')}
                    </span>
                    <h2 style="margin:4px 0 6px; color:#064e3b; font-size:22px; font-weight:800; line-height:1.3; word-break:break-word;">
                        ${escapeHtml(area.name)}
                    </h2>
                    <p style="margin:0; color:#64748b; font-size:13px; font-weight:600;">
                        📍 ${escapeHtml(locName || 'Kampus UIN SSC')}
                    </p>
                </div>
                <div style="padding:16px 4px 6px;">
                    ${area.description ? `
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:12px 14px; margin-bottom:16px; font-size:13px; color:#334155; line-height:1.5;">
                            <strong style="display:block; color:#0f172a; margin-bottom:4px; font-size:12px; text-transform:uppercase; letter-spacing:0.03em;">Deskripsi / Keterangan:</strong>
                            ${escapeHtml(area.description)}
                        </div>
                    ` : ''}

                    <div style="display:flex; flex-direction:column; gap:10px; margin-top:14px;">
                        <button
                            type="button"
                            class="btn btn-primary"
                            onclick="closeAreaModal(); startNavigation('area', ${Number(area.id)});"
                            style="width:100%; justify-content:center; padding:12px 18px; font-size:14px; font-weight:800; background:linear-gradient(135deg, #047857 0%, #064e3b 100%); border:none; box-shadow:0 4px 14px rgba(4,120,87,0.3); border-radius:10px; display:inline-flex; align-items:center; gap:8px;"
                        >
                            🧭 Mulai Navigasi ke Area Ini
                        </button>
                        <button
                            type="button"
                            class="btn btn-light"
                            onclick="closeAreaModal();"
                            style="width:100%; justify-content:center; padding:10px 16px; font-size:13px; font-weight:600; border-radius:10px;"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            `;

            document.getElementById('area-modal').classList.add('active');
        }

        function closeAreaModal() {
            const modal = document.getElementById('area-modal');
            if (modal) {
                modal.classList.remove('active');
            }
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


        async function performSearch(keyword) {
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


        function renderSearchResults(results) {
            if (!results.length) {

                searchResults.innerHTML = `
                    <div class="search-empty">
                        Data gedung, ruangan, atau area tidak ditemukan.
                    </div>
                `;

                return;
            }


            searchResults.innerHTML =
                results.map(function (item) {

                    const isRoom =
                        item.type === 'room';
                    const isArea =
                        item.type === 'area';


                    const typeName =
                        isRoom
                            ? 'RUANGAN'
                            : (isArea ? 'AREA KAMPUS' : 'GEDUNG');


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

                    } else if (isArea) {

                        const meta = getCampusAreaMeta(item.area_type);

                        information = [
                            item.location_name,
                            `${meta.icon} ${meta.label || 'Area'}`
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

                            <div class="search-result-type ${isArea ? 'search-result-type-area' : ''}">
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


        function closeSearchResults() {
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

        async function previewSearchTarget(type, id) {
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

                if (type === 'area') {

                    openPreviewAreaResult(data);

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


        function openPreviewAreaResult(data) {
            const locationId = data.location?.id;
            const areaId = data.area?.id;

            const location = findLocationById(locationId);
            if (!location) {
                return;
            }

            currentLocation = location;
            openLocation(locationId);

            setTimeout(function () {
                openAreaModal(areaId);
                const areaEl = document.querySelector(`.public-campus-area[data-area-id="${areaId}"]`);
                if (areaEl) {
                    areaEl.classList.add('target');
                    areaEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center',
                        inline: 'center'
                    });
                }
            }, 180);
        }


        function openPreviewBuildingResult(data) {
            if (!data) return;

            const buildingId =
                data.building?.id ||
                data.building_id ||
                (data.type === 'building' ? (data.target?.id || data.id) : null);

            if (buildingId) {
                openBuilding(buildingId);
                return;
            }

            const locationId =
                data.location?.id ||
                data.location_id;

            if (locationId) {
                openLocation(locationId);
            }
        }


        function openPreviewRoomResult(data) {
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


        function highlightRoom(roomId) {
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

        async function startNavigation(type, id) {
            try {
                showGlobalLoader('Menyiapkan Navigasi...', 'Mengambil data target lokasi...');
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
                window.siberMapTarget = data;
                localStorage.setItem(
                    'sibermap_target',
                    JSON.stringify(data)
                );

                showView('navigation-view');
                showNavigationLoading();
                showGlobalLoader('Mencari Posisi Anda...', 'SiberMap sedang mengakses GPS untuk memeriksa lokasi kampus terdekat');
                requestUserLocation(data);

            } catch (error) {
                hideGlobalLoader(true);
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


        function startNavigationFromRoom() {
            if (!currentRoom) {
                return;
            }

            startNavigation(
                'room',
                currentRoom.id
            );
        }


        function startNavigationFromBuilding() {
            if (!currentBuilding) {
                return;
            }

            startNavigation(
                'building',
                currentBuilding.id
            );
        }


        function showNavigationLoading() {
            const badgeSrc = typeof SIBERMAP_BADGE_URL !== 'undefined' ? SIBERMAP_BADGE_URL : '{{ asset("images/sibermap-badge.png") }}';
            document.getElementById(
                'navigation-content'
            ).innerHTML = `
                <div class="navigation-panel inline-pulse-loader">
                    <div class="inline-pulse-wrap">
                        <div class="inline-pulse-ring"></div>
                        <img src="${badgeSrc}" alt="Loading" class="inline-pulse-img">
                    </div>
                    <h3 style="margin:0 0 8px; color:#064e3b; font-size:18px;">Mencari Sinyal GPS...</h3>
                    <p style="color:#64748b; margin:0; font-size:13px; max-width:380px;">
                        Mohon izinkan akses lokasi pada browser agar SiberMap dapat mendeteksi posisi Anda.
                    </p>
                </div>
            `;
        }


        /*
        |--------------------------------------------------------------------------
        | GPS
        |--------------------------------------------------------------------------
        */

        function requestUserLocation(target) {
            if (!navigator.geolocation) {
                hideGlobalLoader(true);
                showNavigationError(
                    'Browser ini tidak mendukung GPS.'
                );
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const latitude =
                        Number(position.coords.latitude);

                    const longitude =
                        Number(position.coords.longitude);

                    const accuracy =
                        Number(position.coords.accuracy || 0);

                    userGpsCoordinates = {
                        latitude: latitude,
                        longitude: longitude,
                        accuracy: accuracy,
                        timestamp: Date.now()
                    };
                    try {
                        sessionStorage.setItem('sibermap_user_gps', JSON.stringify(userGpsCoordinates));
                    } catch (e) { }

                    determineUserCampus(
                        latitude,
                        longitude,
                        target
                    );

                    hideGlobalLoader();
                },

                function (error) {
                    hideGlobalLoader(true);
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
        ) {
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


            const isAtTargetCampus =
                (Number(nearestCampus.id) === targetLocationId) &&
                (nearestDistance <= targetRadius);

            const isAtOtherCampus =
                (Number(nearestCampus.id) !== targetLocationId) &&
                (nearestDistance <= Number(nearestCampus.radius || 0));

            if (isAtTargetCampus) {
                showInsideTargetCampus(
                    targetCampus,
                    target,
                    false
                );
                return;
            }

            if (isAtOtherCampus) {
                showInsideTargetCampus(
                    nearestCampus,
                    target,
                    true,
                    nearestCampus,
                    targetCampus
                );
                return;
            }

            showOutsideCampus(
                target,
                targetCampus,
                latitude,
                longitude,
                targetDistance
            );
        }


        function calculateDistanceMeters(
            lat1,
            lon1,
            lat2,
            lon2
        ) {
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


        function toRadians(value) {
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
            target,
            isCrossCampus = false,
            originCampus = null,
            targetCampus = null
        ) {
            currentNavigationCampus =
                campus;


            const targetBuildingId =
                target.building?.id || '';


            const buildings =
                Array.isArray(campus.buildings)
                    ? campus.buildings
                    : [];

            const headerHtml = (isCrossCampus && originCampus && targetCampus)
                ? `
                    <h3>
                        🗺️ Navigasi Antar Kampus: ${escapeHtml(originCampus.name)} ➔ ${escapeHtml(targetCampus.name)}
                    </h3>
                    <p style="margin:0 0 10px; color:#475569;">
                        GPS mendeteksi Anda saat ini berada di wilayah <strong>${escapeHtml(originCampus.name)}</strong>, sedangkan tujuan Anda adalah <strong>${escapeHtml(target.building?.name || 'Gedung Tujuan')}${target.room ? ' (' + escapeHtml(target.room.room_number || target.room.name) + ')' : ''}</strong> di <strong>${escapeHtml(targetCampus.name)}</strong>.
                    </p>
                    <div class="status-box status-info" style="margin-bottom:16px;">
                        Silakan tentukan posisi awal Anda di <strong>${escapeHtml(originCampus.name)}</strong> (apakah di dalam gedung atau area luar kampus). SiberMap akan memandu Anda menuju gerbang keluar kampus.
                    </div>
                `
                : `
                    <h3>
                        ✅ Anda berada di
                        ${escapeHtml(campus.name)}
                    </h3>
                    <p>
                        GPS berhasil mendeteksi bahwa
                        Anda berada di wilayah kampus tujuan.
                    </p>
                `;

            document.getElementById(
                'navigation-content'
            ).innerHTML = `

                <div class="navigation-panel">

                    ${headerHtml}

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

        <div class="start-campus-map-wrapper" id="start-campus-map-wrapper">
            <div
                id="start-campus-map"
                class="start-campus-map"
            >
                <div class="start-campus-map-empty">
                    Pilih lokasi kampus terlebih dahulu.
                </div>
            </div>

            <!-- Floating Zoom & Rotate Controls -->
            <div class="map-floating-controls" id="start-campus-map-controls">
                <button type="button" class="map-ctrl-btn" title="Zoom In" onclick="if(window.startCampusPanZoom){window.startCampusPanZoom.zoomIn();}">+</button>
                <div class="map-zoom-level" id="start-campus-zoom-level">100%</div>
                <button type="button" class="map-ctrl-btn" title="Zoom Out" onclick="if(window.startCampusPanZoom){window.startCampusPanZoom.zoomOut();}">−</button>
                <div class="map-ctrl-divider"></div>
                <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)" onclick="if(window.startCampusPanZoom){window.startCampusPanZoom.resetRotation();}">
                    <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                        <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                        <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                        <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                        <polygon points="12,22 16,12 12,15" fill="#64748b" />
                        <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
                    </svg>
                </button>
                <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)" onclick="if(window.startCampusPanZoom){window.startCampusPanZoom.rotateLeft();}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                        <path d="M3 3v5h5"/>
                    </svg>
                </button>
                <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)" onclick="if(window.startCampusPanZoom){window.startCampusPanZoom.rotateRight();}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                        <path d="M21 3v5h-5"/>
                    </svg>
                </button>
                <button type="button" class="map-ctrl-btn" title="Reset Tampilan" style="font-size:13px;" onclick="if(window.startCampusPanZoom){window.startCampusPanZoom.reset();}">↺</button>
            </div>

            <!-- Touch Hint -->
            <div class="map-gesture-hint" id="start-campus-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>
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

        function setupStartLocationForm(campus) {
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
            function detectCampusFromGPS() {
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
                    function (position) {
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

                        userGpsCoordinates = {
                            latitude: latitude,
                            longitude: longitude,
                            accuracy: accuracy,
                            timestamp: Date.now()
                        };
                        try {
                            sessionStorage.setItem('sibermap_user_gps', JSON.stringify(userGpsCoordinates));
                        } catch (e) { }

                        let nearestCampus = null;
                        let nearestDistance = Infinity;

                        campusData.forEach(
                            function (campus) {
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
                    function (error) {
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
            ) {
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

            function setContinueButton() {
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


            function resetBuildingForm() {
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


            function resetAreaForm() {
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

            campusData.forEach(function (location) {
                const option = document.createElement('option');
                option.value = location.id;
                option.textContent = location.name;
                locationSelect.appendChild(option);
            });

            /*
            |--------------------------------------------------------------------------
            | RENDER DENAH + PILIH POSISI USER
            |--------------------------------------------------------------------------
            */

            function highlightStartMapObject(type, id, posX, posY, label) {
                const map = document.getElementById('start-campus-map');
                if (!map) return;

                map.querySelectorAll('.start-map-building, .start-map-area, .start-map-point').forEach(function (el) {
                    el.classList.remove('is-selected');
                });

                if (type === 'building') {
                    const el = map.querySelector(`.start-map-building[data-building-id="${id}"]`);
                    if (el) el.classList.add('is-selected');
                } else if (type === 'area') {
                    const el = map.querySelector(`.start-map-area[data-area-id="${id}"]`);
                    if (el) el.classList.add('is-selected');
                } else if (type === 'point') {
                    const el = map.querySelector(`.start-map-point[data-point-id="${id}"]`);
                    if (el) el.classList.add('is-selected');
                }

                if (posX !== undefined && posY !== undefined) {
                    let marker = map.querySelector('.start-map-user-marker');
                    if (!marker) {
                        marker = document.createElement('div');
                        marker.className = 'start-map-user-marker';
                        marker.innerHTML = `
                <div class="start-map-user-marker-pin">📍</div>
                <div class="start-map-user-marker-label"></div>
            `;
                        map.appendChild(marker);
                    }
                    marker.style.left = `${(posX / 1000) * 100}%`;
                    marker.style.top = `${(posY / 600) * 100}%`;
                    const labelEl = marker.querySelector('.start-map-user-marker-label');
                    if (labelEl) labelEl.textContent = label || 'Posisi Anda';
                }
            }

            function renderStartCampusMap() {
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

                buildings.forEach(function (building) {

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

                    element.dataset.buildingId =
                        building.id;


                    element.style.left =
                        `${(x / 1000) * 100}%`;

                    element.style.top =
                        `${(y / 600) * 100}%`;

                    element.style.width =
                        `${(width / 1000) * 100}%`;

                    element.style.height =
                        `${(height / 600) * 100}%`;

                    element.style.transform =
                        `rotate(${Number(building.rotation || 0)}deg)`;

                    element.style.transformOrigin =
                        'center center';

                    const _floors = getBuildingFloorCount(building);
                    const _extrusionH = Math.min(_floors * 12, 48);

                    element.style.setProperty('--extrusion-h', `${_extrusionH}px`);
                    element.style.setProperty('--floor-count', String(_floors));
                    element.style.zIndex = String(5 + _floors);

                    element.innerHTML =
                        getBuilding3dInnerHtml(building, false);


                    element.title =
                        'Klik untuk memilih posisi di gedung ini';


                    element.style.pointerEvents =
                        'auto';

                    element.style.cursor =
                        'pointer';


                    element.addEventListener(
                        'click',
                        function (event) {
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

                            highlightStartMapObject('building', building.id, x + width / 2, y + height / 2, building.name || 'Gedung');


                            setTimeout(function () {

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

                campusAreas.forEach(function (area) {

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


                    const _areaMeta = getCampusAreaMeta(area.type);

                    element.className =
                        `start-map-area ${_areaMeta.className}`;

                    element.dataset.areaId =
                        area.id;


                    element.style.left =
                        `${(x / 1000) * 100}%`;

                    element.style.top =
                        `${(y / 600) * 100}%`;

                    element.style.width =
                        `${(width / 1000) * 100}%`;

                    element.style.height =
                        `${(height / 600) * 100}%`;

                    element.style.transform =
                        `rotate(${Number(area.rotation || 0)}deg)`;

                    element.style.transformOrigin =
                        'center center';


                    element.innerHTML =
                        `<span class="public-campus-area-icon">${_areaMeta.icon}</span><span class="public-campus-area-name">${escapeHtml(area.name || 'Area')}</span>`;


                    element.title =
                        'Klik untuk memilih area ini';


                    element.style.pointerEvents =
                        'auto';

                    element.style.cursor =
                        'pointer';


                    element.addEventListener(
                        'click',
                        function (event) {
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

                            highlightStartMapObject('area', area.id, x + width / 2, y + height / 2, area.name || 'Area');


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

                navigationPoints.forEach(function (point) {
                    const isJunction = (point.type === 'junction');
                    const hasPanorama = !!(point.panorama || point.image || point.photo);

                    const element =
                        document.createElement('div');

                    const x =
                        Number(point.position_x) || 0;

                    const y =
                        Number(point.position_y) || 0;

                    element.className =
                        'start-map-point' + (isJunction ? ' type-junction' + (hasPanorama ? ' has-360' : '') : '');

                    element.style.left =
                        `${(x / 1000) * 100}%`;

                    element.style.top =
                        `${(y / 600) * 100}%`;

                    let icon = '📍';

                    if (isJunction) {
                        icon = ''; // Marker hijau bulat polos tanpa teks/simbol
                    } else if (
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

                    element.textContent =
                        icon;

                    element.title =
                        point.name ||
                        (isJunction ? 'Titik Persimpangan' : 'Titik Navigasi');


                    element.dataset.pointId =
                        point.id;


                    element.style.pointerEvents =
                        'auto';

                    element.style.cursor =
                        'pointer';


                    element.addEventListener(
                        'click',
                        function (event) {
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

                            highlightStartMapObject('point', point.id, x, y, point.name || 'Titik Navigasi');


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

                if (window.startCampusPanZoom && typeof window.startCampusPanZoom.fitView === 'function') {
                    requestAnimationFrame(function () {
                        window.startCampusPanZoom.fitView();
                    });
                }
            }

            /*
            |--------------------------------------------------------------------------
            | RENDER JALUR NAVIGASI SIBERMAP PADA POSISI AWAL
            |--------------------------------------------------------------------------
            */
            function renderStartNavigationPaths(mapElement, campus) {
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

                // LAYER 1: ROAD CASING (Batas Luar / Aspal Gelap)
                navigationPaths.forEach(function (path) {
                    const fromPoint = navigationPoints.find(p => Number(p.id) === Number(path.from_point_id));
                    const toPoint = navigationPoints.find(p => Number(p.id) === Number(path.to_point_id));
                    if (!fromPoint || !toPoint) return;

                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    line.classList.add('campus-road-casing');
                    line.setAttribute('x1', Number(fromPoint.position_x || 0));
                    line.setAttribute('y1', Number(fromPoint.position_y || 0));
                    line.setAttribute('x2', Number(toPoint.position_x || 0));
                    line.setAttribute('y2', Number(toPoint.position_y || 0));
                    svg.appendChild(line);
                });

                // LAYER 2: ROAD SURFACE (Permukaan Jalan / Paving)
                navigationPaths.forEach(function (path) {
                    const fromPoint = navigationPoints.find(p => Number(p.id) === Number(path.from_point_id));
                    const toPoint = navigationPoints.find(p => Number(p.id) === Number(path.to_point_id));
                    if (!fromPoint || !toPoint) return;

                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    line.classList.add('campus-road-surface');
                    line.setAttribute('x1', Number(fromPoint.position_x || 0));
                    line.setAttribute('y1', Number(fromPoint.position_y || 0));
                    line.setAttribute('x2', Number(toPoint.position_x || 0));
                    line.setAttribute('y2', Number(toPoint.position_y || 0));
                    svg.appendChild(line);
                });

                // LAYER 3: ROAD MARKING (Garis Putus-putus Marka Jalan)
                navigationPaths.forEach(function (path) {
                    const fromPoint = navigationPoints.find(p => Number(p.id) === Number(path.from_point_id));
                    const toPoint = navigationPoints.find(p => Number(p.id) === Number(path.to_point_id));
                    if (!fromPoint || !toPoint) return;

                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    line.classList.add('campus-road-marking');
                    line.setAttribute('x1', Number(fromPoint.position_x || 0));
                    line.setAttribute('y1', Number(fromPoint.position_y || 0));
                    line.setAttribute('x2', Number(toPoint.position_x || 0));
                    line.setAttribute('y2', Number(toPoint.position_y || 0));
                    svg.appendChild(line);
                });

                mapElement.appendChild(svg);
            }


            function populateBuildings() {
                resetBuildingForm();

                const buildings =
                    Array.isArray(
                        currentNavigationCampus?.buildings
                    )
                        ? currentNavigationCampus.buildings
                        : [];


                buildings.forEach(function (building) {

                    const option =
                        document.createElement('option');

                    option.value =
                        building.id;

                    option.textContent =
                        building.name || 'Gedung';

                    buildingSelect.appendChild(option);
                });
            }


            function populateAreasAndPoints() {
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


                    campusAreas.forEach(function (area) {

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


                    navigationPoints.forEach(function (point) {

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
                function () {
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
                            function (location) {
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

                    if (!window.startCampusPanZoom || !window.startCampusPanZoom.exists()) {
                        window.startCampusPanZoom = createPanZoom(
                            'start-campus-map-wrapper',
                            'start-campus-map',
                            'start-campus-zoom-level',
                            'start-campus-gesture-hint'
                        );
                    } else {
                        requestAnimationFrame(function () {
                            window.startCampusPanZoom.fitView();
                        });
                    }
                    if (window.startCampusPanZoom && typeof window.startCampusPanZoom.setBaseBearing === 'function') {
                        window.startCampusPanZoom.setBaseBearing(parseFloat(selectedCampus?.compass_bearing || 0) || 0);
                    }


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
                function () {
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
                function () {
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
                            function (item) {
                                return Number(item.id) ===
                                    buildingId;
                            }
                        );


                    if (!building) {

                        setContinueButton();

                        return;
                    }

                    const bx = Number(building.position_x) || 0;
                    const by = Number(building.position_y) || 0;
                    const bw = Number(building.width) || 150;
                    const bh = Number(building.height) || 100;
                    highlightStartMapObject('building', building.id, bx + bw / 2, by + bh / 2, building.name || 'Gedung');

                    const floors =
                        Array.isArray(building.floors)
                            ? building.floors
                            : [];


                    floors.forEach(function (floor) {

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
                function () {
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
                            function (item) {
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
                            function (item) {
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


                    rooms.forEach(function (room) {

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
                function () {
                    setContinueButton();
                }
            );


            areaSelect.addEventListener(
                'change',
                function () {
                    const val = this.value;
                    if (val.startsWith('area:')) {
                        const areaId = Number(val.replace('area:', ''));
                        window.selectedMapStartPosition = {
                            type: 'area',
                            campus_area_id: areaId
                        };
                        const areas = Array.isArray(currentNavigationCampus?.campus_areas)
                            ? currentNavigationCampus.campus_areas
                            : (currentNavigationCampus?.campusAreas || []);
                        const a = areas.find(function (item) { return Number(item.id) === areaId; });
                        if (a) {
                            const ax = Number(a.position_x) || 0;
                            const ay = Number(a.position_y) || 0;
                            const aw = Number(a.width) || 200;
                            const ah = Number(a.height) || 100;
                            highlightStartMapObject('area', a.id, ax + aw / 2, ay + ah / 2, a.name || 'Area');
                        }
                    } else if (val.startsWith('point:')) {
                        const pointId = Number(val.replace('point:', ''));
                        window.selectedMapStartPosition = {
                            type: 'navigation_point',
                            navigation_point_id: pointId
                        };
                        const points = Array.isArray(currentNavigationCampus?.navigation_points)
                            ? currentNavigationCampus.navigation_points
                            : (currentNavigationCampus?.navigationPoints || []);
                        const pt = points.find(function (item) { return Number(item.id) === pointId; });
                        if (pt) {
                            const px = Number(pt.position_x) || 0;
                            const py = Number(pt.position_y) || 0;
                            highlightStartMapObject('point', pt.id, px, py, pt.name || 'Titik Navigasi');
                        }
                    }
                    setContinueButton();
                }
            );


            resetBuildingForm();

            resetAreaForm();

            continueButton.disabled =
                true;

            if (campus && campus.id) {
                locationSelect.value = String(campus.id);
                populateBuildings();
                populateAreasAndPoints();
            }

            renderStartCampusMap();

            // Attach pan/zoom to the start campus map
            if (window.startCampusPanZoom && typeof window.startCampusPanZoom.destroy === 'function') {
                window.startCampusPanZoom.destroy();
            }
            window.startCampusPanZoom = createPanZoom(
                'start-campus-map-wrapper',
                'start-campus-map',
                'start-campus-zoom-level',
                'start-campus-gesture-hint'
            );
            if (window.startCampusPanZoom && typeof window.startCampusPanZoom.setBaseBearing === 'function') {
                const startBearing = parseFloat(currentLocation?.compass_bearing || (typeof selectedCampus !== 'undefined' ? selectedCampus?.compass_bearing : 0) || 0) || 0;
                window.startCampusPanZoom.setBaseBearing(startBearing);
            }

            detectCampusFromGPS();
        }


        /* =========================================================
           LANJUT INTERNAL NAVIGATION
           ========================================================= */

        function continueInternalNavigation() {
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

        function determineNavigationScenario() {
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

                startCrossCampusNavigation(
                    selectedTarget,
                    currentNavigationCampus,
                    selectedStartLocation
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

            if (
                selectedTarget.type === 'area' &&
                selectedStartLocation.start_type === 'area' &&
                selectedStartLocation.campus_area_id &&
                (Number(selectedStartLocation.campus_area_id) === Number(selectedTarget.area?.id || selectedTarget.id))
            ) {
                alert('Anda sudah berada di area tujuan ini.');
                return;
            }

            console.log(
                'Skenario: JALUR INTERNAL KAMPUS'
            );

            startInterBuildingNavigation();
        }


        /* =========================================================
           INTER-BUILDING MULTI-STAGE NAVIGATION (BEDA GEDUNG / AREA)
           ========================================================= */

        let currentInterBuildingState = null;

        function startInterBuildingNavigation() {
            if (!selectedStartLocation || !selectedTarget) {
                alert('Data posisi awal atau tujuan belum lengkap.');
                return;
            }

            const isTargetArea = selectedTarget.type === 'area';
            const targetAreaId = isTargetArea ? Number(selectedTarget.area?.id || selectedTarget.id) : null;
            const targetAreaName = isTargetArea ? (selectedTarget.area?.name || selectedTarget.name || 'Area Tujuan') : null;

            const startBuildingId = selectedStartLocation.building_id ? Number(selectedStartLocation.building_id) : null;
            const targetBuildingId = !isTargetArea
                ? Number(selectedTarget.building?.id || selectedTarget.building_id || 0) || null
                : null;
            const startFloorId = selectedStartLocation.floor_id ? Number(selectedStartLocation.floor_id) : null;
            const startRoomId = selectedStartLocation.room_id ? Number(selectedStartLocation.room_id) : null;

            // Cek apakah posisi awal user berada di dalam gedung (ruangan / lantai spesifik)
            const hasIndoorStart = Boolean(startBuildingId && (startRoomId || startFloorId) && selectedStartLocation.start_type !== 'navigation_point');
            const hasIndoorTarget = !isTargetArea && Boolean(targetBuildingId && (selectedTarget.room?.id || selectedTarget.room_id || selectedTarget.floor?.id || selectedTarget.floor_id || selectedTarget.type === 'room'));

            const startBuilding = findBuildingById(currentNavigationCampus, startBuildingId);
            const targetBuilding = !isTargetArea ? findBuildingById(currentNavigationCampus, targetBuildingId) : null;

            const startBuildingName = startBuilding?.name || (selectedStartLocation.start_type === 'area' ? 'Area Asal' : 'Posisi Awal');
            const targetBuildingName = isTargetArea ? targetAreaName : (targetBuilding?.name || selectedTarget.building?.name || 'Gedung Tujuan');

            currentInterBuildingState = {
                isTargetArea: isTargetArea,
                targetAreaId: targetAreaId,
                targetAreaName: targetAreaName,
                hasIndoorStart: hasIndoorStart,
                hasIndoorTarget: hasIndoorTarget,
                step: hasIndoorStart ? 1 : 2,
                startBuildingId: startBuildingId,
                startFloorId: startFloorId,
                startRoomId: startRoomId,
                targetBuildingId: targetBuildingId,
                targetFloorId: Number(selectedTarget.floor?.id || selectedTarget.floor_id || 0) || null,
                targetRoomId: (selectedTarget.type === 'room')
                    ? Number(selectedTarget.room?.id || selectedTarget.room_id || selectedTarget.id || 0) || null
                    : Number(selectedTarget.room?.id || selectedTarget.room_id || 0) || null,
                startBuildingName: startBuildingName,
                targetBuildingName: targetBuildingName,
                targetEntrancePointId: null,
                cachedIndoorData: null
            };

            renderInterBuildingStep(currentInterBuildingState.step);
        }

        function showDifferentBuildingNavigation() {
            startInterBuildingNavigation();
        }

        function getInterBuildingStepperHtml(activeStep) {
            const s = currentInterBuildingState;
            if (!s) return '';

            const steps = [];
            const hasTargetRoom = Boolean(s.targetRoomId);
            const indoorTargetLabel = hasTargetRoom ? 'Masuk Gedung & Ruangan' : 'Masuk Gedung';

            if (s.isTargetArea) {
                if (s.hasIndoorStart) {
                    steps.push({ num: 1, label: '1. Keluar Gedung Asal', icon: '🚪' });
                    steps.push({ num: 2, label: '2. Rute Menuju ' + (s.targetAreaName || 'Area'), icon: '🚶' });
                } else {
                    steps.push({ num: 2, label: '1. Rute Menuju ' + (s.targetAreaName || 'Area'), icon: '🚶' });
                }
            } else {
                if (s.hasIndoorStart) {
                    steps.push({ num: 1, label: '1. Keluar Gedung Asal', icon: '🚪' });
                    steps.push({ num: 2, label: '2. Rute Luar (Outdoor)', icon: '🚶' });
                    steps.push({ num: 3, label: `3. ${indoorTargetLabel}`, icon: '🎯' });
                } else {
                    steps.push({ num: 2, label: '1. Rute Luar (Outdoor)', icon: '🚶' });
                    steps.push({ num: 3, label: `2. ${indoorTargetLabel}`, icon: '🎯' });
                }
            }

            const currentIdx = steps.findIndex(st => st.num === activeStep);
            const totalSteps = steps.length;

            return `
        <div class="inter-building-journey-header" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:18px; padding:18px 20px; margin-bottom:18px; box-shadow:0 4px 16px rgba(0,0,0,0.04);">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
                <div>
                    <h3 style="margin:0 0 4px; font-size:17px; color:#064e3b; font-weight:800;">
                        🧭 Navigasi Kampus: ${escapeHtml(s.startBuildingName)} ➔ ${escapeHtml(s.targetBuildingName)}
                    </h3>
                    <p style="margin:0; font-size:12px; color:#64748b;">
                        ${s.hasIndoorStart ? 'Denah Dalam Gedung Asal ➔ ' : ''}Jalur Denah Kampus ➔ ${s.isTargetArea ? 'Area Tujuan' : (s.hasIndoorTarget ? 'Denah Gedung Tujuan' : 'Gedung Tujuan')}
                    </p>
                </div>
            </div>

            <div class="journey-stepper-bar" style="margin:0;">
                ${steps.map(cfg => {
                const isActive = cfg.num === activeStep;
                const isDone = cfg.num < activeStep;
                return `
                        <div class="journey-step-cell ${isActive ? 'active' : ''} ${isDone ? 'completed' : ''}" 
                             onclick="renderInterBuildingStep(${cfg.num})" 
                             style="cursor:pointer;" 
                             title="Buka ${escapeAttribute(cfg.label)}">
                            <span class="journey-step-number">${cfg.icon} ${isDone ? '✓' : ''}</span>
                            <span>${escapeHtml(cfg.label)}</span>
                        </div>
                    `;
            }).join('')}
            </div>
        </div>
    `;
        }

        async function renderInterBuildingStep(stepNumber) {
            if (!currentInterBuildingState) {
                startInterBuildingNavigation();
                return;
            }
            const s = currentInterBuildingState;
            s.step = stepNumber;

            const navContent = document.getElementById('navigation-content');
            if (!navContent) return;

            const stepperHtml = getInterBuildingStepperHtml(stepNumber);

            /* =======================================================
               TAHAP 1: KELUAR GEDUNG ASAL (INDOOR MULTI-FLOOR EXIT)
               ======================================================= */
            if (stepNumber === 1 && s.hasIndoorStart) {
                startIndoorMultiFloorNavigation({
                    building_id: s.startBuildingId,
                    start_floor_id: s.startFloorId,
                    start_room_id: s.startRoomId,
                    mode: 'to_exit',
                    fromOutdoor: false,
                    journeyHeaderHtml: stepperHtml,
                    onExitResolved: function (exitOutdoorId) {
                        if (exitOutdoorId) {
                            s.exitOutdoorPointId = exitOutdoorId;
                        }
                    },
                    onExitDone: function (exitOutdoorId) {
                        if (exitOutdoorId) {
                            s.exitOutdoorPointId = exitOutdoorId;
                        }
                        renderInterBuildingStep(2);
                    }
                });
                return;
            }

            /* =======================================================
               TAHAP 2: RUTE OUTDOOR KAMPUS MENUJU GEDUNG TUJUAN
               ======================================================= */
            if (stepNumber === 2) {
                showGlobalLoader('Menentukan Rute Navigasi...', 'Mencari rute terdekat menuju ' + (s.targetBuildingName || 'tujuan'));
                const badgeSrc = typeof SIBERMAP_BADGE_URL !== 'undefined' ? SIBERMAP_BADGE_URL : '{{ asset("images/sibermap-badge.png") }}';
                navContent.innerHTML = `
            ${stepperHtml}
            <div class="navigation-panel inline-pulse-loader">
                <div class="inline-pulse-wrap">
                    <div class="inline-pulse-ring"></div>
                    <img src="${badgeSrc}" alt="Loading" class="inline-pulse-img">
                </div>
                <h3 style="margin:0 0 8px; color:#064e3b; font-size:18px;">Menghitung Jalur Navigasi...</h3>
                <p style="color:#64748b; margin:0; font-size:13px; max-width:380px;">SiberMap sedang mencari jalur terdekat dari ${escapeHtml(s.startBuildingName)} menuju ${escapeHtml(s.targetBuildingName)}.</p>
            </div>
        `;

                const locationId = Number(selectedStartLocation.location_id || currentNavigationCampus.id);
                const params = new URLSearchParams();
                params.set('location_id', locationId);
                if (s.exitOutdoorPointId) {
                    params.set('start_type', 'navigation_point');
                    params.set('start_navigation_point_id', s.exitOutdoorPointId);
                } else {
                    params.set('start_type', selectedStartLocation.start_type || 'building');
                    if (s.startBuildingId) params.set('start_building_id', s.startBuildingId);
                    if (selectedStartLocation.campus_area_id) params.set('start_campus_area_id', selectedStartLocation.campus_area_id);
                    if (selectedStartLocation.navigation_point_id) params.set('start_navigation_point_id', selectedStartLocation.navigation_point_id);
                }
                if (s.startFloorId) params.set('start_floor_id', s.startFloorId);
                if (s.startRoomId) params.set('start_room_id', s.startRoomId);

                if (s.isTargetArea) {
                    params.set('target_type', 'area');
                    params.set('target_campus_area_id', s.targetAreaId);
                } else {
                    params.set('target_type', 'building');
                    params.set('target_building_id', s.targetBuildingId);
                    if (s.targetFloorId) params.set('target_floor_id', s.targetFloorId);
                    if (s.targetRoomId) params.set('target_room_id', s.targetRoomId);
                }

                try {
                    const response = await fetch(INTERNAL_PATH_URL + '?' + params.toString(), {
                        method: 'GET',
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Gagal menghitung jalur outdoor.');
                    }

                    // Simpan ID pintu masuk gedung tujuan dan data rute indoor jika sudah dihitung di awal
                    if (data.target_entrance_point_id) {
                        s.targetEntrancePointId = data.target_entrance_point_id;
                        window.lastOutdoorTargetEntrancePointId = data.target_entrance_point_id;
                    }
                    if (Array.isArray(data.path) && data.path.length > 0) {
                        const lastPt = data.path[data.path.length - 1];
                        if (lastPt && lastPt.id) {
                            if (!s.targetEntrancePointId) {
                                s.targetEntrancePointId = lastPt.id;
                            }
                            window.lastOutdoorTargetEntrancePointId = lastPt.id;
                        }
                    }
                    if (data.indoor_route && data.indoor_route.success) {
                        s.cachedIndoorData = data.indoor_route;
                    }

                    const path = Array.isArray(data.path) ? data.path : [];
                    const dist = Number(data.total_distance || 0);
                    const segments = Array.isArray(data.segments) ? data.segments : [];

                    navContent.innerHTML = `
                ${stepperHtml}
                <div class="navigation-panel">
                    <div style="margin-bottom:16px;">
                        <h3 style="margin:0 0 4px; color:#064e3b; font-size:18px;">🚶 Jalur Navigasi Menuju ${escapeHtml(s.targetBuildingName)}</h3>
                        <p style="margin:0; font-size:13px; color:#64748b;">
                            Dari <strong>${escapeHtml(s.startBuildingName)}</strong> menuju <strong>${escapeHtml(s.targetBuildingName)}</strong>
                        </p>
                    </div>

                    <div class="status-box status-info" style="margin-bottom:18px; text-align:left;">
                        <strong>🚶 Panduan Perjalanan:</strong><br>
                        1. ${s.hasIndoorStart ? `Keluar melalui pintu keluar gedung ${escapeHtml(s.startBuildingName)}.` : 'Berjalan dari posisi awal Anda.'}<br>
                        2. Ikuti garis biru pada denah peta kampus menuju <strong>${escapeHtml(s.targetBuildingName)}</strong>.<br>
                        3. ${s.isTargetArea ? 'Rute berakhir di titik navigasi terdekat tepat di samping/depan area tujuan.' : `Setibanya di ${escapeHtml(s.targetBuildingName)}, masuk melalui <strong>Pintu Masuk Gedung</strong> ${s.hasIndoorTarget ? 'untuk menuju ruangan yang dituju' : ''}.`}
                    </div>

                    <!-- Denah Peta Kampus -->
                    <div style="margin-top:16px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <h4 style="margin:0; color:#12372f; font-size:15px; font-weight:800;">🗺 Denah Jalur Navigasi Kampus</h4>
                            <button type="button" class="btn btn-light" style="padding:4px 10px; font-size:11px;" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺ Reset</button>
                        </div>
                        <div class="campus-map-wrapper" id="nav-instruction-map-wrapper">
                            <div id="nav-instruction-map" class="campus-map"></div>
                            <div class="map-floating-controls" id="nav-instruction-map-controls">
                                <button type="button" class="map-ctrl-btn" title="Zoom In" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomIn();}">+</button>
                                <div class="map-zoom-level" id="nav-instruction-zoom-level">100%</div>
                                <button type="button" class="map-ctrl-btn" title="Zoom Out" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomOut();}">−</button>
                                <div class="map-ctrl-divider"></div>
                                <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.resetRotation();}">
                                    <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                        <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                        <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                        <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                        <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                        <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateLeft();}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                        <path d="M3 3v5h5"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateRight();}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                        <path d="M21 3v5h-5"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Reset Tampilan" style="font-size:13px;" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺</button>
                            </div>
                            <div class="map-gesture-hint" id="nav-instruction-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="navigation-actions" style="margin-top:20px; flex-wrap:wrap; gap:10px;">
                        ${s.isTargetArea
                            ? `
                                     <button
                                         type="button"
                                         class="btn btn-primary"
                                         onclick="openAreaModal(${Number(s.targetAreaId)})"
                                         style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800;"
                                     >
                                         📍 Tiba di ${escapeHtml(s.targetBuildingName)} (Lihat Detail Area)
                                     </button>
                                  `
                            : (s.hasIndoorTarget
                                ? `
                                         <button
                                             type="button"
                                             class="btn btn-primary"
                                             onclick="renderInterBuildingStep(3)"
                                             style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border:none; box-shadow: 0 4px 14px rgba(4,120,87,0.35); font-weight:800; display:inline-flex; align-items:center; gap:8px;"
                                         >
                                             🏢 Sudah Sampai di ${escapeHtml(s.targetBuildingName)}? Masuk & Navigasi ke Ruangan (Indoor) →
                                         </button>
                                         <button
                                             type="button"
                                             class="btn btn-secondary"
                                             onclick="openBuilding(${Number(s.targetBuildingId)})"
                                         >
                                             🏢 Buka Detail Gedung
                                         </button>
                                      `
                                : `
                                         <button
                                             type="button"
                                             class="btn btn-primary"
                                             onclick="openBuilding(${Number(s.targetBuildingId)})"
                                             style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800;"
                                         >
                                             🏢 Buka Detail Gedung ${escapeHtml(s.targetBuildingName)}
                                         </button>
                                      `
                            )
                        }

                        ${s.hasIndoorStart
                            ? `
                                     <button type="button" class="btn btn-secondary" onclick="renderInterBuildingStep(1)">
                                         ← Lihat Kembali Denah Keluar ${escapeHtml(s.startBuildingName)}
                                     </button>
                                  `
                            : ''
                        }

                        <button type="button" class="btn btn-light" onclick="returnFromNavigation()">
                            ← Selesai Navigasi
                        </button>
                    </div>
                </div>
            `;

                    hideGlobalLoader();
                    setTimeout(function () {
                        renderNavInstructionMap('nav-instruction-map', path, dist, segments);
                    }, 60);

                } catch (err) {
                    hideGlobalLoader(true);
                    console.error('Outdoor route error:', err);
                    navContent.innerHTML = `
                ${stepperHtml}
                <div class="navigation-panel">
                    <div class="status-box status-warning">
                        <strong>⚠️ Jalur Luar Belum Tersedia</strong><br><br>
                        ${escapeHtml(err.message || 'Jalur outdoor belum dapat dihitung.')}
                    </div>
                    <div class="navigation-actions" style="margin-top:16px;">
                        <button type="button" class="btn btn-secondary" onclick="renderInterBuildingStep(2)">
                            🔄 Coba Lagi
                        </button>
                        ${s.hasIndoorTarget
                            ? `
                                    <button type="button" class="btn btn-primary" onclick="renderInterBuildingStep(3)">
                                        Langsung ke Navigasi Ruangan Tujuan →
                                    </button>
                                `
                            : ''
                        }
                    </div>
                </div>
            `;
                }
                return;
            }

            /* =======================================================
               TAHAP 3: MASUK GEDUNG TUJUAN & MENUJU RUANGAN (INDOOR)
               ======================================================= */
            if (stepNumber === 3) {

                /* Jika tujuan hanya gedung (bukan ruangan / lantai spesifik),
                   tampilkan halaman tiba — tidak perlu navigasi indoor */
                if (!s.targetRoomId && !s.targetFloorId) {
                    const targetBuilding = findBuildingById(currentNavigationCampus, s.targetBuildingId);
                    const bName = targetBuilding?.name || s.targetBuildingName || 'Gedung Tujuan';

                    document.getElementById('navigation-content').innerHTML = `
                        <div class="navigation-panel">
                            ${stepperHtml}
                            <div style="text-align:center; padding: 32px 20px;">
                                <div style="font-size:56px; margin-bottom:12px;">🏢</div>
                                <h3 style="margin:0 0 8px; color:#064e3b; font-size:20px; font-weight:800;">
                                    Anda Telah Tiba di ${escapeHtml(bName)}
                                </h3>
                                <p style="margin:0 0 20px; color:#64748b; font-size:14px; line-height:1.6;">
                                    Silakan masuk ke gedung melalui pintu masuk yang terdekat.
                                </p>
                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    onclick="openBuilding(${Number(s.targetBuildingId)})"
                                    style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800; margin-top:4px;"
                                >
                                    🏢 Buka Detail Gedung
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    onclick="renderInterBuildingStep(2)"
                                    style="margin-top:4px;"
                                >
                                    ← Kembali ke Jalur Outdoor
                                </button>
                            </div>
                        </div>
                    `;
                    return;
                }

                startIndoorMultiFloorNavigation({
                    building_id: s.targetBuildingId,
                    target_floor_id: s.targetFloorId,
                    target_room_id: s.targetRoomId,
                    outdoor_point_id: s.targetEntrancePointId || null,
                    mode: 'to_room',
                    fromOutdoor: true,
                    journeyHeaderHtml: stepperHtml,
                    cachedData: s.cachedIndoorData || null,
                    onBackToOutdoor: function () {
                        renderInterBuildingStep(2);
                    }
                });
                return;
            }
        }


        /* =========================================================
           SHOW SAME BUILDING NAVIGATION (GEDUNG SAMA)
           ========================================================= */

        function showSameBuildingNavigation() {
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

            const startFloorId = selectedStartLocation.floor_id ? Number(selectedStartLocation.floor_id) : null;
            const targetFloorId = selectedTarget.floor?.id ? Number(selectedTarget.floor.id) : null;
            const startRoomId = selectedStartLocation.room_id ? Number(selectedStartLocation.room_id) : null;
            const targetRoomId = selectedTarget.room?.id ? Number(selectedTarget.room.id) : null;
            const isPointStart = selectedStartLocation.start_type === 'navigation_point';
            const outdoorPointId = isPointStart ? (Number(selectedStartLocation.navigation_point_id) || null) : null;

            // Jalankan Navigasi Multi-Lantai Indoor dengan Algoritma Dijkstra
            startIndoorMultiFloorNavigation({
                building_id: startBuildingId,
                start_floor_id: startFloorId,
                start_room_id: startRoomId,
                target_floor_id: targetFloorId,
                target_room_id: targetRoomId,
                outdoor_point_id: outdoorPointId,
                mode: 'to_room',
                fromOutdoor: isPointStart
            });
        }


        /* =========================================================
           RENDER NAVIGATION FLOOR MAP
           ========================================================= */

        function renderNavigationFloorMap(
            containerId,
            floor,
            startRoomId = null,
            targetRoomId = null
        ) {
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
                ${escapeHtml(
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
                function (room) {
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


                    const sizeMetric = Math.min(width, height * 1.5);
                    const numSize = Math.max(10, Math.min(20, Math.round(10 + (sizeMetric / 100) * 4)));
                    const nameSize = Math.max(9, Math.min(15, Math.round(8.5 + (sizeMetric / 100) * 3)));
                    const isTall = height >= 90;

                    roomElement.innerHTML = `

                <div class="room-number" style="font-size: ${numSize}px; line-height: 1.2;">
                    ${escapeHtml(
                        room.room_number || '-'
                    )}
                </div>

                <div class="room-name" style="font-size: ${nameSize}px; line-height: 1.25; ${isTall ? 'white-space: normal; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;' : ''}">
                    ${escapeHtml(
                        room.name ||
                        'Ruangan'
                    )}
                </div>

                ${isStart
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

                ${isTarget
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
                        function () {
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
                        function (room) {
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
                        function (room) {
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

            // Build a wrapper div for pan/zoom
            const wrapperEl = document.createElement('div');
            const wrapperId = containerId + '-wrapper';
            const canvasId = containerId + '-canvas';
            const labelId = containerId + '-zoom-label';
            wrapperEl.id = wrapperId;
            wrapperEl.className = 'floor-map-wrapper';
            wrapperEl.style.marginTop = '8px';

            // Give the map canvas a unique ID so createPanZoom can find it
            map.id = canvasId;

            // Floating zoom controls
            const controlsEl = document.createElement('div');
            controlsEl.className = 'map-floating-controls';
            controlsEl.innerHTML = `
        <button type="button" class="map-ctrl-btn" title="Zoom In"
            onclick="(window['_navPZ_${containerId}'] || {zoomIn:function(){}}).zoomIn()">+</button>
        <div class="map-zoom-level" id="${labelId}">100%</div>
        <button type="button" class="map-ctrl-btn" title="Zoom Out"
            onclick="(window['_navPZ_${containerId}'] || {zoomOut:function(){}}).zoomOut()">−</button>
        <div class="map-ctrl-divider"></div>
        <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)"
            onclick="(window['_navPZ_${containerId}'] || {resetRotation:function(){}}).resetRotation()">
            <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                <polygon points="12,22 16,12 12,15" fill="#64748b" />
                <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
            </svg>
        </button>
        <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)"
            onclick="(window['_navPZ_${containerId}'] || {rotateLeft:function(){}}).rotateLeft()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                <path d="M3 3v5h5"/>
            </svg>
        </button>
        <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)"
            onclick="(window['_navPZ_${containerId}'] || {rotateRight:function(){}}).rotateRight()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                <path d="M21 3v5h-5"/>
            </svg>
        </button>
        <button type="button" class="map-ctrl-btn" title="Reset Tampilan" style="font-size:13px;"
            onclick="(window['_navPZ_${containerId}'] || {reset:function(){}}).reset()">↺</button>
    `;

            const hintEl = document.createElement('div');
            hintEl.className = 'map-gesture-hint';
            hintEl.textContent = '👆 Geser, cubit zoom & putar denah';
            hintEl.style.opacity = '0';

            wrapperEl.appendChild(map);
            wrapperEl.appendChild(controlsEl);
            wrapperEl.appendChild(hintEl);
            container.appendChild(wrapperEl);

            // Init pan/zoom (store on window so onclick can reach it)
            window['_navPZ_' + containerId] = createPanZoom(
                wrapperId,
                canvasId,
                labelId,
                null
            );
            if (floor && window['_navPZ_' + containerId] && typeof window['_navPZ_' + containerId].setBaseBearing === 'function') {
                let fb = 0;
                if (floor.compass_bearing !== null && floor.compass_bearing !== undefined) {
                    fb = parseFloat(floor.compass_bearing) || 0;
                } else if (floor.effective_compass_bearing !== undefined && floor.effective_compass_bearing !== null) {
                    fb = parseFloat(floor.effective_compass_bearing) || 0;
                }
                window['_navPZ_' + containerId].setBaseBearing(fb);
            }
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

            ${type === 'different-building' && Array.isArray(path) && path.length > 0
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
                            <div class="campus-map-wrapper" id="nav-instruction-map-wrapper">
                                <div id="nav-instruction-map" class="campus-map"></div>

                                <!-- Floating Zoom & Rotate Controls -->
                                <div class="map-floating-controls" id="nav-instruction-map-controls">
                                    <button type="button" class="map-ctrl-btn" title="Zoom In" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomIn();}">+</button>
                                    <div class="map-zoom-level" id="nav-instruction-zoom-level">100%</div>
                                    <button type="button" class="map-ctrl-btn" title="Zoom Out" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomOut();}">−</button>
                                    <div class="map-ctrl-divider"></div>
                                    <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.resetRotation();}">
                                        <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                            <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                            <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                            <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                            <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                            <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
                                        </svg>
                                    </button>
                                    <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateLeft();}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                            <path d="M3 3v5h5"/>
                                        </svg>
                                    </button>
                                    <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateRight();}">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                            <path d="M21 3v5h-5"/>
                                        </svg>
                                    </button>
                                    <button type="button" class="map-ctrl-btn" title="Reset Tampilan" style="font-size:13px;" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺</button>
                                </div>

                                <!-- Touch Hint -->
                                <div class="map-gesture-hint" id="nav-instruction-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>
                            </div>
                        </div>
                    `
                    : ''
                }

            <div class="navigation-actions" style="margin-top: 20px; flex-wrap: wrap; gap: 10px;">

                ${selectedTarget?.type === 'room'
                    ? `
                            <button
                                type="button"
                                class="btn btn-primary"
                                onclick="launchIndoorNavigationForTarget()"
                                style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); border:none; box-shadow: 0 4px 14px rgba(4,120,87,0.35); font-weight:800; display:inline-flex; align-items:center; gap:8px;"
                            >
                                🏢 Sudah Sampai Gedung? Lanjut Navigasi Dalam Gedung (Indoor) →
                            </button>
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

                ${selectedTarget?.building?.id
                    ? `
                            <button
                                type="button"
                                class="btn btn-secondary"
                                onclick="openBuilding(${Number(selectedTarget.building.id)})"
                            >
                                🏢 Buka Detail Gedung
                            </button>
                        `
                    : ''
                }

                <button
                    type="button"
                    class="btn btn-light"
                    onclick="openTargetFromNavigation()"
                >
                    📍 Buka Informasi Lokasi Tujuan
                </button>

            </div>

        </div>
    `;

            if (type === 'different-building' && Array.isArray(path) && path.length > 0) {
                setTimeout(function () {
                    renderNavInstructionMap('nav-instruction-map', path, totalDistance);
                }, 100);
            }
        }


        /* =========================================================
           HELPER JARAK SEGMEN OUTDOOR ANTAR DUA TITIK
           ========================================================= */

        function getOutdoorSegmentDistance(from, to, segments = [], navigationPaths = []) {
            if (!from || !to) return 0;

            // 1. Cek dari array segments (hasil kalkulasi Dijkstra backend)
            if (Array.isArray(segments) && segments.length > 0) {
                const seg = segments.find(function (s) {
                    return (
                        (Number(s.from_id) === Number(from.id) && Number(s.to_id) === Number(to.id)) ||
                        (Number(s.from_id) === Number(to.id) && Number(s.to_id) === Number(from.id))
                    );
                });
                if (seg && seg.distance !== undefined && seg.distance !== null && Number(seg.distance) >= 0) {
                    return Number(seg.distance);
                }
            }

            // 2. Cek properti segment_distance langsung dari titik backend
            if (from.segment_distance !== undefined && from.segment_distance !== null && Number(from.segment_distance) > 0) {
                return Number(from.segment_distance);
            }

            // 3. Cek dari daftar relasi navigation_paths yang ada di database kampus
            const paths = (Array.isArray(navigationPaths) && navigationPaths.length > 0)
                ? navigationPaths
                : (currentNavigationCampus?.navigation_paths || currentNavigationCampus?.navigationPaths || []);

            if (Array.isArray(paths)) {
                const edge = paths.find(function (p) {
                    return (
                        (Number(p.from_point_id) === Number(from.id) && Number(p.to_point_id) === Number(to.id)) ||
                        (Number(p.from_point_id) === Number(to.id) && Number(p.to_point_id) === Number(from.id))
                    );
                });
                if (edge && edge.distance !== undefined && edge.distance !== null && Number(edge.distance) > 0) {
                    return Number(edge.distance);
                }
            }

            // 4. Hitung menggunakan Haversine jika koordinat GPS latitude/longitude tersedia
            if (from.latitude && from.longitude && to.latitude && to.longitude && typeof calculateDistanceMeters === 'function') {
                const d = calculateDistanceMeters(
                    Number(from.latitude),
                    Number(from.longitude),
                    Number(to.latitude),
                    Number(to.longitude)
                );
                if (d > 0) return Math.round(d * 10) / 10;
            }

            // 5. Fallback Euclidean berbasis skala kanvas denah SVG (1000 x 600 px)
            const dx = Number(to.position_x || 0) - Number(from.position_x || 0);
            const dy = Number(to.position_y || 0) - Number(from.position_y || 0);
            const pxDist = Math.hypot(dx, dy);
            return Math.round(pxDist * 0.45 * 10) / 10;
        }


        /* =========================================================
           RENDER MAP PADA INSTRUCTION PAGE (INTERAKTIF & JALUR LENGKAP)
           MENAMPILKAN JARAK ANTAR POINT & TOTAL JARAK YANG DITEMPUH
           ========================================================= */

        function renderNavInstructionMap(containerId, path, totalDistance = null, segments = null) {
            const mapElement = document.getElementById(containerId);
            if (!mapElement || !currentNavigationCampus) return;

            const buildings = Array.isArray(currentNavigationCampus.buildings) ? currentNavigationCampus.buildings : [];
            const campusAreas = Array.isArray(currentNavigationCampus.campus_areas) ? currentNavigationCampus.campus_areas : (Array.isArray(currentNavigationCampus.campusAreas) ? currentNavigationCampus.campusAreas : []);
            const navigationPoints = Array.isArray(currentNavigationCampus.navigation_points) ? currentNavigationCampus.navigation_points : (Array.isArray(currentNavigationCampus.navigationPoints) ? currentNavigationCampus.navigationPoints : []);
            const navigationPaths = Array.isArray(currentNavigationCampus.navigation_paths) ? currentNavigationCampus.navigation_paths : (Array.isArray(currentNavigationCampus.navigationPaths) ? currentNavigationCampus.navigationPaths : []);

            let html = '';

            // Render Area Kampus
            campusAreas.forEach(function (area) {
                const x = Number(area.position_x || 0);
                const y = Number(area.position_y || 0);
                const width = Number(area.width || 200);
                const height = Number(area.height || 100);
                const areaMeta = getCampusAreaMeta(area.type);
                const isTargetArea = selectedTarget?.type === 'area' && (Number(selectedTarget.area?.id || selectedTarget.id) === Number(area.id));
                html += `
            <div
                class="public-campus-area ${areaMeta.className} ${isTargetArea ? 'target' : ''}"
                data-area-id="${Number(area.id)}"
                style="
                    left:${(x / 1000) * 100}%;
                    top:${(y / 600) * 100}%;
                    width:${(width / 1000) * 100}%;
                    height:${(height / 600) * 100}%;
                    transform: rotate(${Number(area.rotation || 0)}deg);
                    transform-origin: center center;
                    pointer-events: auto;
                    cursor: pointer;
                "
                onclick="event.stopPropagation(); openAreaModal(${Number(area.id)})"
                title="${escapeAttribute(area.name)}"
            >
                <span class="public-campus-area-icon">${areaMeta.icon}</span>
                <span class="public-campus-area-name">${escapeHtml(area.name)}</span>
            </div>
        `;
            });

            // Render Gedung Kampus
            buildings.forEach(function (building) {
                const x = Number(building.position_x || 0);
                const y = Number(building.position_y || 0);
                const width = Number(building.width || 120);
                const height = Number(building.height || 80);
                const isTarget = selectedTarget?.building?.id === building.id;
                const navFloors = getBuildingFloorCount(building);
                const navExtrusionH = Math.min(navFloors * 12, 48);
                html += `
            <div class="public-building ${isTarget ? 'selected' : ''}" style="left:${(x / 1000) * 100}%; top:${(y / 600) * 100}%; width:${(width / 1000) * 100}%; height:${(height / 600) * 100}%; transform: rotate(${Number(building.rotation || 0)}deg); transform-origin: center center; --extrusion-h: ${navExtrusionH}px; --floor-count: ${navFloors}; z-index: ${5 + navFloors}; cursor: pointer; pointer-events: auto;"
                 onclick="event.stopPropagation(); openBuilding(${Number(building.id)})"
                 title="${escapeAttribute(building.name)} (Klik untuk Buka Detail Gedung)">
                ${getBuilding3dInnerHtml(building, isTarget)}
            </div>
        `;
            });

            // Render Titik Navigasi Dasar
            navigationPoints.forEach(function (point) {
                const isJunction = (point.type === 'junction');
                const isBuildingEntrance = (point.type === 'building_entrance');
                const hasPanorama = !isBuildingEntrance && !!(point.panorama || point.image || point.photo);

                // Jika titik persimpangan belum ada 360, jangan render bulet point (jadikan jalan biasa)
                if (isJunction && !hasPanorama) {
                    return;
                }

                const x = Number(point.position_x || 0);
                const y = Number(point.position_y || 0);
                let icon = getNavigationPointIcon(point.type);

                let labelHtml = '';
                if (isJunction && hasPanorama) {
                    icon = '360°';
                } else if (!isJunction) {
                    labelHtml = `<span class="navigation-point-label ${isBuildingEntrance ? 'interactive-label' : ''}">${escapeHtml(point.name)}</span>`;
                }

                let clickAction = '';
                let cursorStyle = 'pointer-events: auto; cursor: pointer;';
                let pointTitle = '';

                if (isBuildingEntrance) {
                    pointTitle = escapeHtml(point.name || 'Pintu Masuk Gedung');
                    clickAction = `onclick="event.stopPropagation(); openNavigationPoint(${Number(point.id)})"`;
                } else if (isJunction && hasPanorama) {
                    pointTitle = escapeHtml((point.name || 'Persimpangan') + ' (Klik untuk Panorama 360°)');
                    clickAction = `onclick="event.stopPropagation(); this.classList.toggle('is-active'); openNavigationPoint(${Number(point.id)})"`;
                } else {
                    pointTitle = escapeHtml((point.name || 'Titik Navigasi') + (hasPanorama ? ' (Klik untuk Panorama 360°)' : ''));
                    clickAction = `onclick="event.stopPropagation(); this.classList.toggle('is-active'); openNavigationPoint(${Number(point.id)})"`;
                }

                html += `
            <div
                class="navigation-point type-${escapeAttribute(point.type)} ${isJunction && hasPanorama ? 'has-360' : ''}"
                style="left:${(x / 1000) * 100}%; top:${(y / 600) * 100}%; ${cursorStyle}"
                title="${pointTitle}"
                ${clickAction}
            >
                ${icon}
                ${labelHtml}
            </div>
        `;
            });


            mapElement.innerHTML = html;

            // Inisialisasi Elemen SVG
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('viewBox', '0 0 1000 600');
            svg.setAttribute('preserveAspectRatio', 'none');
            svg.style.cssText = 'position:absolute; inset:0; width:100%; height:100%; pointer-events:none; z-index:20;';

            // 1. Gambar Seluruh Jalur Dasar Sebagai Jalan (Road Network Casing)
            navigationPaths.forEach(function (p) {
                const fromPoint = navigationPoints.find(item => Number(item.id) === Number(p.from_point_id));
                const toPoint = navigationPoints.find(item => Number(item.id) === Number(p.to_point_id));

                if (fromPoint && toPoint) {
                    const casing = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    casing.setAttribute('x1', Number(fromPoint.position_x));
                    casing.setAttribute('y1', Number(fromPoint.position_y));
                    casing.setAttribute('x2', Number(toPoint.position_x));
                    casing.setAttribute('y2', Number(toPoint.position_y));
                    casing.setAttribute('stroke', '#94a3b8');
                    casing.setAttribute('stroke-width', '14');
                    casing.setAttribute('stroke-linecap', 'round');
                    casing.setAttribute('stroke-linejoin', 'round');
                    casing.setAttribute('opacity', '0.85');
                    svg.appendChild(casing);
                }
            });

            // 2. Permukaan Jalan (Road Surface Aspal/Paving Halus)
            navigationPaths.forEach(function (p) {
                const fromPoint = navigationPoints.find(item => Number(item.id) === Number(p.from_point_id));
                const toPoint = navigationPoints.find(item => Number(item.id) === Number(p.to_point_id));

                if (fromPoint && toPoint) {
                    const surface = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    surface.setAttribute('x1', Number(fromPoint.position_x));
                    surface.setAttribute('y1', Number(fromPoint.position_y));
                    surface.setAttribute('x2', Number(toPoint.position_x));
                    surface.setAttribute('y2', Number(toPoint.position_y));
                    surface.setAttribute('stroke', '#f8fafc');
                    surface.setAttribute('stroke-width', '10');
                    surface.setAttribute('stroke-linecap', 'round');
                    surface.setAttribute('stroke-linejoin', 'round');
                    svg.appendChild(surface);
                }
            });

            // 3. Marka Garis Tengah Jalan (Road Centerline)
            navigationPaths.forEach(function (p) {
                const fromPoint = navigationPoints.find(item => Number(item.id) === Number(p.from_point_id));
                const toPoint = navigationPoints.find(item => Number(item.id) === Number(p.to_point_id));

                if (fromPoint && toPoint) {
                    const mark = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    mark.setAttribute('x1', Number(fromPoint.position_x));
                    mark.setAttribute('y1', Number(fromPoint.position_y));
                    mark.setAttribute('x2', Number(toPoint.position_x));
                    mark.setAttribute('y2', Number(toPoint.position_y));
                    mark.setAttribute('stroke', '#cbd5e1');
                    mark.setAttribute('stroke-width', '1.5');
                    mark.setAttribute('stroke-linecap', 'round');
                    mark.setAttribute('stroke-dasharray', '4 6');
                    mark.setAttribute('opacity', '0.75');
                    svg.appendChild(mark);
                }
            });

            // Kalkulasi Jarak Per Segmen & Total Jarak
            let computedTotalDistance = 0;
            const resolvedSegments = [];

            if (Array.isArray(path) && path.length > 1) {
                for (let i = 0; i < path.length - 1; i++) {
                    const from = path[i];
                    const to = path[i + 1];
                    const segDist = getOutdoorSegmentDistance(from, to, segments, navigationPaths);
                    computedTotalDistance += segDist;

                    resolvedSegments.push({
                        step: i + 1,
                        from: from,
                        to: to,
                        distance: segDist
                    });
                }
            }

            const finalTotalDistance = (totalDistance !== null && totalDistance !== undefined && Number(totalDistance) > 0)
                ? Number(totalDistance)
                : computedTotalDistance;

            // Render Garis Rute Aktif & Badge Jarak Antar Point pada SVG (Garis Biru di Atas Jalan)
            if (resolvedSegments.length > 0) {
                resolvedSegments.forEach(function (seg) {
                    const from = seg.from;
                    const to = seg.to;

                    // 1. Garis Glow Luar (Aura Biru Muda pada Jalan)
                    const glowLine = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    glowLine.setAttribute('x1', Number(from.position_x));
                    glowLine.setAttribute('y1', Number(from.position_y));
                    glowLine.setAttribute('x2', Number(to.position_x));
                    glowLine.setAttribute('y2', Number(to.position_y));
                    glowLine.setAttribute('stroke', '#38bdf8');
                    glowLine.setAttribute('stroke-width', '16');
                    glowLine.setAttribute('stroke-linecap', 'round');
                    glowLine.setAttribute('stroke-linejoin', 'round');
                    glowLine.setAttribute('opacity', '0.45');
                    svg.appendChild(glowLine);

                    // 2. Garis Utama Rute (Biru dengan Animasi Pulse di Atas Permukaan Jalan)
                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    line.setAttribute('x1', Number(from.position_x));
                    line.setAttribute('y1', Number(from.position_y));
                    line.setAttribute('x2', Number(to.position_x));
                    line.setAttribute('y2', Number(to.position_y));
                    line.setAttribute('stroke', '#0284c7');
                    line.setAttribute('stroke-width', '7');
                    line.setAttribute('stroke-linecap', 'round');
                    line.setAttribute('stroke-linejoin', 'round');
                    line.setAttribute('class', 'nav-path-active nav-path-active-pulse');
                    line.setAttribute('opacity', '0.98');
                    svg.appendChild(line);
                });
            }

            mapElement.appendChild(svg);

            // Render Marker Khusus Tiap Titik Rute (Awal 🟢, Urutan Langkah 2..n, Tujuan 🎯)
            if (Array.isArray(path) && path.length > 0) {
                path.forEach(function (pt, idx) {
                    const isStart = (idx === 0);
                    const isTarget = (idx === path.length - 1);
                    const isJunction = (pt.type === 'junction');
                    const x = Number(pt.position_x || 0);
                    const y = Number(pt.position_y || 0);

                    let markerType = 'step';
                    let markerSymbol = (idx + 1).toString();
                    let markerLabel = pt.name || ('Titik ' + (idx + 1));

                    if (isStart) {
                        markerType = 'start';
                        markerSymbol = '🟢';
                        markerLabel = 'Mulai: ' + (pt.name || 'Titik Awal');
                    } else if (isTarget) {
                        markerType = 'target';
                        markerSymbol = '🎯';
                        markerLabel = 'Tujuan: ' + (pt.name || 'Gedung Tujuan');
                    }

                    const markerEl = document.createElement('div');
                    markerEl.className = `nav-route-marker ${markerType} ${isJunction ? 'is-junction' : ''}`;
                    markerEl.style.left = `${(x / 1000) * 100}%`;
                    markerEl.style.top = `${(y / 600) * 100}%`;

                    // Tampilkan teks nama hanya untuk Mulai & Tujuan, sembunyikan untuk persimpangan & langkah perantara agar tidak menumpuk di mobile
                    const showLabel = !isJunction && (isStart || isTarget);

                    markerEl.innerHTML = `
                <div class="nav-route-marker-pin" title="${escapeAttribute(markerLabel)}" onclick="event.stopPropagation(); this.closest('.nav-route-marker').classList.toggle('is-active');">
                    <span>${markerSymbol}</span>
                </div>
                ${!isJunction ? `<div class="nav-route-marker-label ${showLabel ? 'always-visible' : 'on-touch-only'}">${escapeHtml(markerLabel)}</div>` : ''}
            `;
                    mapElement.appendChild(markerEl);
                });
            }

            // FLOATING HUD TOTAL JARAK & ESTIMASI WAKTU PADA DENAH PETA
            const wrapper = mapElement.closest('.campus-map-wrapper') || mapElement.parentElement;
            if (wrapper) {
                const oldHud = wrapper.querySelector('.outdoor-nav-hud');
                if (oldHud) oldHud.remove();

                if (Array.isArray(path) && path.length > 1) {
                    const estMinutes = Math.max(1, Math.round(finalTotalDistance / 75)); // Asumsi ~75 meter per menit berjalan santai
                    const hud = document.createElement('div');
                    hud.className = 'outdoor-nav-hud';
                    hud.innerHTML = `
                <div class="hud-item" title="Total Jarak Tempuh Rute Outdoor">
                    <span class="hud-icon">📏</span>
                    <div class="hud-text">
                        <span class="hud-label">Total Jarak</span>
                        <span class="hud-val emerald">${formatNavigationDistance(finalTotalDistance)}</span>
                    </div>
                </div>
                <div class="hud-divider"></div>
                <div class="hud-item" title="Estimasi Waktu Tempuh Jalan Kaki">
                    <span class="hud-icon">⏱️</span>
                    <div class="hud-text">
                        <span class="hud-label">Est. Waktu</span>
                        <span class="hud-val">~${estMinutes} Mnt</span>
                    </div>
                </div>
                <div class="hud-divider"></div>
                <div class="hud-item" title="Jumlah Titik Navigasi & Segmen Jalur">
                    <span class="hud-icon">📍</span>
                    <div class="hud-text">
                        <span class="hud-label">Rute</span>
                        <span class="hud-val">${path.length} Titik (${resolvedSegments.length} Segmen)</span>
                    </div>
                </div>
            `;
                    wrapper.appendChild(hud);
                }
            }

            // KARTU BREAKDOWN DETAIL JARAK ANTAR TITIK DI BAWAH PETA
            if (wrapper && Array.isArray(resolvedSegments) && resolvedSegments.length > 0) {
                let detailCard = wrapper.parentElement.querySelector('.outdoor-segments-card');
                if (!detailCard) {
                    detailCard = document.createElement('div');
                    detailCard.className = 'outdoor-segments-card';
                    wrapper.insertAdjacentElement('afterend', detailCard);
                }

                let segmentsListHtml = '';
                let runningTotal = 0;
                resolvedSegments.forEach(function (s) {
                    runningTotal += s.distance;
                    segmentsListHtml += `
                <div class="outdoor-segment-item">
                    <div class="outdoor-segment-endpoints">
                        <span class="outdoor-segment-step-num">${s.step}</span>
                        <span>${escapeHtml(s.from.name || 'Titik ' + s.from.id)}</span>
                        <span class="outdoor-segment-arrow">➔</span>
                        <span>${escapeHtml(s.to.name || 'Titik ' + s.to.id)}</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="outdoor-segment-dist">📏 ${formatNavigationDistance(s.distance)}</span>
                        <span style="font-size:11px; color:#64748b; font-weight:600;">(Kumulatif: ${formatNavigationDistance(runningTotal)})</span>
                    </div>
                </div>
            `;
                });

                detailCard.innerHTML = `
            <div class="outdoor-segments-header">
                <div class="outdoor-segments-title">
                    <span>📊</span>
                    <span>Rincian Jarak Antar Titik Jalur Outdoor</span>
                </div>
                <div class="outdoor-segments-total-badge">
                    Total Jarak Tempuh: ${formatNavigationDistance(finalTotalDistance)}
                </div>
            </div>
            <div class="outdoor-segments-list">
                ${segmentsListHtml}
            </div>
        `;
            }

            // Inisialisasi Pan & Zoom pada denah rute navigasi
            const wrapperId = wrapper ? wrapper.id : 'nav-instruction-map-wrapper';
            const zoomLevelId = wrapper ? (wrapper.querySelector('.map-zoom-level')?.id || 'nav-instruction-zoom-level') : 'nav-instruction-zoom-level';
            const gestureHintId = wrapper ? (wrapper.querySelector('.map-gesture-hint')?.id || 'nav-instruction-gesture-hint') : 'nav-instruction-gesture-hint';

            if (window.navInstructionPanZoom && typeof window.navInstructionPanZoom.destroy === 'function') {
                window.navInstructionPanZoom.destroy();
            }
            window.navInstructionPanZoom = createPanZoom(
                wrapperId,
                containerId,
                zoomLevelId,
                gestureHintId
            );
            if (window.navInstructionPanZoom && typeof window.navInstructionPanZoom.setBaseBearing === 'function') {
                window.navInstructionPanZoom.setBaseBearing(parseFloat(currentLocation?.compass_bearing || 0) || 0);
            }
        }


        /* =========================================================
           LAUNCH INDOOR NAVIGATION (DARI OUTDOOR / RUANGAN)
           ========================================================= */

        function launchIndoorNavigationForTarget() {
            if (!selectedTarget) return;

            if (currentInterBuildingState) {
                renderInterBuildingStep(3);
                return;
            }

            const buildingId = Number(selectedTarget.building?.id || selectedTarget.building_id || (selectedTarget.type === 'building' ? selectedTarget.id : 0)) || null;
            if (!buildingId) {
                alert('Gedung tujuan tidak ditemukan.');
                return;
            }

            const targetRoomId = (selectedTarget.type === 'room')
                ? Number(selectedTarget.room?.id || selectedTarget.room_id || selectedTarget.id || 0) || null
                : Number(selectedTarget.room?.id || selectedTarget.room_id || 0) || null;
            const targetFloorId = Number(selectedTarget.floor?.id || selectedTarget.floor_id || 0) || null;

            if (!targetRoomId && !targetFloorId) {
                const bName = selectedTarget.building?.name || selectedTarget.name || 'Gedung Tujuan';
                const navigationContent = document.getElementById('navigation-content');
                if (navigationContent) {
                    navigationContent.innerHTML = `
                        <div class="navigation-panel" style="text-align:center; padding: 32px 20px;">
                            <div style="font-size:56px; margin-bottom:12px;">🏢</div>
                            <h3 style="margin:0 0 8px; color:#064e3b; font-size:20px; font-weight:800;">
                                Anda Telah Tiba di ${escapeHtml(bName)}
                            </h3>
                            <p style="margin:0 0 20px; color:#64748b; font-size:14px; line-height:1.6;">
                                Silakan masuk ke gedung melalui pintu masuk yang terdekat.
                            </p>
                            <button
                                type="button"
                                class="btn btn-secondary"
                                onclick="showView('map-view')"
                                style="margin-top:4px;"
                            >
                                ← Kembali ke Peta Kampus
                            </button>
                        </div>
                    `;
                }
                return;
            }

            const resolvedOutdoorPointId = (currentInterBuildingState && currentInterBuildingState.targetEntrancePointId)
                || window.lastOutdoorTargetEntrancePointId
                || (selectedStartLocation?.start_type === 'navigation_point' ? Number(selectedStartLocation.navigation_point_id) : null)
                || null;

            startIndoorMultiFloorNavigation({
                building_id: buildingId,
                target_room_id: targetRoomId,
                target_floor_id: targetFloorId,
                outdoor_point_id: resolvedOutdoorPointId,
                mode: 'to_room',
                fromOutdoor: true
            });
        }


        /* =========================================================
           START INDOOR MULTI-FLOOR NAVIGATION (DIJKSTRA MULTI-LANTAI)
           ========================================================= */

        async function startIndoorMultiFloorNavigation(options = {}) {
            const buildingId = options.building_id || selectedTarget?.building?.id;
            if (!buildingId) {
                alert('Gedung tujuan belum dipilih.');
                return;
            }

            // Pastikan currentBuilding dan currentLocation selalu sinkron dengan buildingId rute
            if (Array.isArray(campusData)) {
                for (const loc of campusData) {
                    const b = (loc.buildings || []).find(bld => Number(bld.id) === Number(buildingId));
                    if (b) {
                        currentLocation = loc;
                        currentBuilding = b;
                        break;
                    }
                }
            }

            const isFromOutdoor = Boolean(options.fromOutdoor);
            const startFloorId = options.start_floor_id || (!isFromOutdoor ? selectedStartLocation?.floor_id : null) || null;
            const startRoomId = options.start_room_id || (!isFromOutdoor ? selectedStartLocation?.room_id : null) || null;
            const startPointId = options.start_point_id || (!isFromOutdoor && selectedStartLocation?.floor_id ? selectedStartLocation?.navigation_point_id : null) || null;
            const targetFloorId = options.target_floor_id || selectedTarget?.floor?.id || null;
            const targetRoomId = options.target_room_id || selectedTarget?.room?.id || null;
            const targetPointId = options.target_point_id || null;
            const mode = options.mode || 'auto';

            const outdoorPointId = options.outdoor_point_id
                || (isFromOutdoor && currentInterBuildingState?.targetEntrancePointId)
                || (isFromOutdoor && window.lastOutdoorTargetEntrancePointId)
                || null;
            if (outdoorPointId) {
                window.lastOutdoorTargetEntrancePointId = outdoorPointId;
            }
            const preference = options.preference || 'lift';

            // Jika rute indoor sudah dihitung sebelumnya (misal di awal saat rute outdoor), gunakan langsung tanpa fetch ulang
            if (options && options.cachedData && options.cachedData.success && Array.isArray(options.cachedData.stages) && options.cachedData.stages.length > 0) {
                currentMultiFloorData = options.cachedData;
                currentMultiFloorData._options = options;
                currentMultiFloorData._options.preference = options.cachedData.preference || preference;
                currentMultiFloorStageIndex = 0;
                if (options.mode === 'to_exit' && options.cachedData.exit_outdoor_point_id) {
                    if (typeof options.onExitResolved === 'function') {
                        options.onExitResolved(options.cachedData.exit_outdoor_point_id, options.cachedData.exit_point);
                    }
                }
                renderMultiFloorNavigationUI();
                return;
            }

            showGlobalLoader(
                'Menghitung Navigasi Gedung...',
                preference === 'stair' ? 'Menganalisis tangga dan jalur lantai terdekat...' : 'Menganalisis lift dan rute terdekat...'
            );

            const badgeSrc = typeof SIBERMAP_BADGE_URL !== 'undefined' ? SIBERMAP_BADGE_URL : '{{ asset("images/sibermap-badge.png") }}';
            const navigationContent = document.getElementById('navigation-content');
            if (navigationContent) {
                navigationContent.innerHTML = `
            <div class="navigation-panel inline-pulse-loader">
                <div class="inline-pulse-wrap">
                    <div class="inline-pulse-ring"></div>
                    <img src="${badgeSrc}" alt="Loading" class="inline-pulse-img">
                </div>
                <h3 style="margin:0 0 10px; color:#064e3b; font-size:20px;">Menghitung Navigasi Dalam Gedung...</h3>
                <p style="color:#64748b; margin:0; font-size:14px; max-width:440px;">
                    SiberMap sedang menganalisis denah lantai, mencari jalur ${preference === 'stair' ? 'tangga' : 'lift'}, dan menghitung rute terpendek dengan Dijkstra...
                </p>
            </div>
        `;
            }

            const params = new URLSearchParams();
            params.set('building_id', buildingId);
            if (startFloorId) params.set('start_floor_id', startFloorId);
            if (startRoomId) params.set('start_room_id', startRoomId);
            if (startPointId) params.set('start_point_id', startPointId);
            if (targetFloorId) params.set('target_floor_id', targetFloorId);
            if (targetRoomId) params.set('target_room_id', targetRoomId);
            if (targetPointId) params.set('target_point_id', targetPointId);
            if (outdoorPointId) params.set('outdoor_point_id', outdoorPointId);
            params.set('mode', mode);
            params.set('preference', preference);

            try {
                const response = await fetch(MULTI_FLOOR_PATH_URL + '?' + params.toString(), {
                    method: 'GET',
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal memuat rute navigasi dalam gedung.');
                }

                currentMultiFloorData = data;
                currentMultiFloorData._options = options;
                currentMultiFloorData._options.preference = data.preference || preference;
                currentMultiFloorStageIndex = 0;

                if (options.mode === 'to_exit' && data.exit_outdoor_point_id) {
                    if (typeof options.onExitResolved === 'function') {
                        options.onExitResolved(data.exit_outdoor_point_id, data.exit_point);
                    }
                }

                hideGlobalLoader();
                renderMultiFloorNavigationUI();

            } catch (err) {
                hideGlobalLoader(true);
                console.error('Multi floor path error:', err);
                if (navigationContent) {
                    navigationContent.innerHTML = `
                <div class="navigation-panel">
                    <div class="status-box status-warning">
                        <strong>⚠️ Jalur Dalam Gedung Belum Tersedia</strong><br><br>
                        ${escapeHtml(err.message || 'Data navigasi pada denah lantai gedung ini belum lengkap.')}
                    </div>
                    <div class="navigation-actions" style="margin-top:20px;">
                        ${options.fromOutdoor
                            ? `
                                    <button type="button" class="btn btn-secondary" onclick="showDifferentBuildingNavigation()">
                                        ← Kembali ke Denah Kampus
                                    </button>
                                `
                            : `
                                    <button type="button" class="btn btn-light" onclick="returnFromNavigation()">
                                        ← Kembali
                                    </button>
                                `
                        }
                    </div>
                </div>
            `;
                }
            }
        }


        function switchMultiFloorTransitPreference(newPreference) {
            if (!currentMultiFloorData || !currentMultiFloorData._options) return;
            const stages = currentMultiFloorData.stages || [];
            const initialStartPointId = (stages.length > 0 && stages[0].start_point)
                ? Number(stages[0].start_point.id)
                : (currentMultiFloorData._options.start_point_id ? Number(currentMultiFloorData._options.start_point_id) : null);

            const nextOpts = Object.assign({}, currentMultiFloorData._options, {
                preference: newPreference,
                start_point_id: initialStartPointId,
                cachedData: null
            });
            startIndoorMultiFloorNavigation(nextOpts);
        }

        /* =========================================================
           RENDER MULTI-FLOOR NAVIGATION UI (STEPPER & STAGE)
           ========================================================= */

        function renderMultiFloorNavigationUI() {
            const navContent = document.getElementById('navigation-content');
            if (!navContent || !currentMultiFloorData) return;

            const data = currentMultiFloorData;
            const stages = Array.isArray(data.stages) ? data.stages : [];

            if (stages.length === 0) {
                navContent.innerHTML = `
            <div class="navigation-panel">
                <div class="status-box status-warning">
                    Tidak ada denah lantai yang tersedia untuk navigasi gedung ini.
                </div>
                <div class="navigation-actions" style="margin-top:16px;">
                    <button type="button" class="btn btn-light" onclick="returnFromNavigation()">← Kembali</button>
                </div>
            </div>
        `;
                return;
            }

            const currentStage = stages[currentMultiFloorStageIndex] || stages[0];
            const isFirstStage = currentMultiFloorStageIndex === 0;
            const isLastStage = currentMultiFloorStageIndex === stages.length - 1;
            const options = data._options || {};

            const isMultiFloor = stages.length > 1;
            const usedTransit = data.used_transit_type || (data._options && data._options.preference) || 'lift';
            const isMixed = usedTransit === 'mixed';
            const isUsingLift = usedTransit === 'lift';
            const isUsingStair = usedTransit === 'stair';
            const transitIcon = isMixed ? '🛗🪜' : (isUsingLift ? '🛗' : '🪜');
            const transitName = isMixed ? 'Lift & Tangga' : (isUsingLift ? 'Lift' : 'Tangga');

            let stepperHtml = '';
            stages.forEach((stage, idx) => {
                const isActive = idx === currentMultiFloorStageIndex;
                const isCompleted = idx < currentMultiFloorStageIndex;
                const stageIsLift = stage.connector_type === 'lift' || (stage.title && stage.title.toLowerCase().includes('lift'));
                const stageIcon = stageIsLift ? '🛗' : '🪜';
                const stageName = stageIsLift ? 'Lift' : 'Tangga';

                let subtitleText = '';
                if (stage.same_stair_skip) {
                    subtitleText = `${stageIcon} ${stageName} Menerus`;
                } else if (stage.stage_type === 'start_floor') {
                    subtitleText = `📍 Awal ➔ ${stageName}`;
                } else if (stage.stage_type === 'transfer_floor_walk') {
                    subtitleText = `🚶 Pindah ${stageName}`;
                } else if (stage.stage_type === 'target_floor') {
                    subtitleText = `🎯 ${stageName} ➔ Tujuan`;
                } else if (stage.stage_type === 'same_floor') {
                    subtitleText = '🎯 Rute 1 Lantai';
                } else {
                    subtitleText = 'Lantai ' + stage.floor_number;
                }

                stepperHtml += `
            <div class="floor-step-item ${isActive ? 'active' : ''} ${isCompleted ? 'completed' : ''}" onclick="goToMultiFloorStage(${idx})" title="Buka Tahap ${idx + 1}">
                <div class="step-circle">${isCompleted ? '✓' : (idx + 1)}</div>
                <div class="step-info">
                    <span class="step-title">${escapeHtml(stage.floor_name || ('Lantai ' + stage.floor_number))}</span>
                    <span class="step-subtitle">${escapeHtml(subtitleText)}</span>
                </div>
            </div>
            ${idx < stages.length - 1 ? '<div class="step-connector"></div>' : ''}
        `;
            });

            const currentStageIsLift = currentStage.connector_type === 'lift' || (currentStage.title && currentStage.title.toLowerCase().includes('lift'));
            const currentStageIcon = currentStageIsLift ? '🛗' : '🪜';
            const currentStageName = currentStageIsLift ? 'Lift' : 'Tangga';

            /* badge pill class */
            const transitPillClass = isMixed ? 'mixed-pill' : (isUsingLift ? 'lift-pill' : 'stair-pill');

            /* transit-switch-card class & content */
            const transitCardClass = isMixed ? 'using-mixed' : (isUsingLift ? 'using-lift' : 'using-stair');
            let transitSwitchDesc = '';
            let transitSwitchBtn = '';
            if (isMixed) {
                transitSwitchDesc = 'Rute menggunakan Lift dari lantai bawah, lalu beralih ke Tangga karena ada lantai yang tidak memiliki lift. Untuk rute tangga penuh, klik tombol di bawah.';
                transitSwitchBtn = `
                    <button type="button" class="btn-transit-toggle btn-use-stair" onclick="switchMultiFloorTransitPreference('stair')" title="Gunakan tangga dari lantai pertama">
                        <span>🪜</span>
                        <span>Gunakan Tangga Penuh</span>
                    </button>
                `;
            } else if (isUsingLift) {
                transitSwitchDesc = 'Secara default rute diarahkan menggunakan lift. Jika lift rusak, antre, atau tidak dapat digunakan, Anda dapat beralih ke tangga.';
                transitSwitchBtn = `
                    <button type="button" class="btn-transit-toggle btn-use-stair" onclick="switchMultiFloorTransitPreference('stair')" title="Jika lift tidak bisa digunakan, klik untuk menggunakan tangga">
                        <span>🪜</span>
                        <span>Gunakan Tangga</span>
                    </button>
                `;
            } else {
                transitSwitchDesc = 'Rute saat ini menggunakan tangga. Anda dapat beralih kembali ke jalur lift kapan saja.';
                transitSwitchBtn = data.has_lift
                    ? `
                        <button type="button" class="btn-transit-toggle btn-use-lift" onclick="switchMultiFloorTransitPreference('lift')" title="Klik untuk beralih menggunakan lift">
                            <span>🛗</span>
                            <span>Gunakan Lift</span>
                        </button>
                    `
                    : `<span class="badge-no-lift" title="Gedung ini tidak memiliki lift">Gedung Tanpa Lift</span>`;
            }

            navContent.innerHTML = `
        ${options.journeyHeaderHtml ? options.journeyHeaderHtml : ''}
        <div class="multi-floor-container">

            <!-- HEADER GEDUNG & RINGKASAN RUTE -->
            <div class="multi-stage-header">
                <div class="multi-stage-header-title">
                    <div style="font-size:32px;">🏢</div>
                    <div>
                        <h3>Navigasi Dalam Gedung: <button type="button" onclick="openBuilding(${Number(data.building?.id)})" style="background:none; border:none; padding:0; font:inherit; color:inherit; text-decoration:underline; cursor:pointer;" title="Klik untuk Buka Detail Gedung">${escapeHtml(data.building?.name || 'Gedung')}</button></h3>
                        <p>
                            ${escapeHtml(data.building?.location_name || 'Kampus')} • 
                            ${options.mode === 'to_exit' ? 'Rute Menuju Pintu Keluar Gedung' : (selectedTarget?.room ? 'Menuju ' + escapeHtml(selectedTarget.room.room_number || selectedTarget.room.name) : 'Menuju Tujuan')}
                        </p>
                    </div>
                </div>

                <div class="multi-stage-header-badges">
                    ${isMultiFloor ? `
                        <span class="stage-pill-badge ${transitPillClass}">
                            ${transitIcon} Jalur ${transitName}
                        </span>
                    ` : ''}
                    <span class="stage-pill-badge">
                        ${isMultiFloor ? (isMixed ? '🛗🪜' : transitIcon) : '📍'} Tahap ${currentMultiFloorStageIndex + 1} dari ${stages.length}
                    </span>
                    <span class="stage-pill-badge gold">
                        📏 Jarak Rute: ${formatNavigationDistance(data.total_distance)}
                    </span>
                </div>
            </div>
            ${data.door_switched ? `
                <div class="status-box status-warning" style="margin-top:14px; margin-bottom:14px; text-align:left; background:#fffbeb; border:1px solid #fef3c7; color:#92400e; padding:12px 16px; border-radius:12px; font-size:13px; line-height:1.5;">
                    🚪 <strong>Pintu Masuk Dialihkan:</strong> Pintu <em>${escapeHtml(data.original_door_name || 'sebelumnya')}</em> tidak terhubung ke ruangan/lantai yang dituju. SiberMap otomatis mengarahkan Anda masuk melalui <strong>${escapeHtml(data.switched_door_name || 'pintu masuk lain terdekat')}</strong> yang memiliki jalur navigasi ke tujuan.
                </div>
            ` : ''}

            <!-- KARTU PENGALIH TRANSIT (LIFT / TANGGA) UNTUK NAVIGASI BEDA LANTAI -->
            ${isMultiFloor ? `
                <div class="transit-switch-card ${transitCardClass}">
                    <div class="transit-switch-info">
                        <span class="transit-switch-icon">${transitIcon}</span>
                        <div class="transit-switch-text">
                            <div class="transit-switch-title">
                                Navigasi Antar Lantai: <strong>Jalur ${transitName}</strong>
                            </div>
                            <div class="transit-switch-desc">
                                ${transitSwitchDesc}
                            </div>
                        </div>
                    </div>
                    <div class="transit-switch-action">
                        ${transitSwitchBtn}
                    </div>
                </div>
            ` : ''}

            <!-- STEPPER BAR HORIZONTAL (KLIK UNTUK PINDAH TAHAP) -->
            <div class="floor-stepper-wrap">
                <div class="floor-stepper">
                    ${stepperHtml}
                </div>
            </div>

            <!-- DETAIL INSTRUKSI TAHAP AKTIF -->
            <div class="stage-instruction-card">
                <div class="instruction-badge-row">
                    <span class="instruction-tag ${currentStage.same_stair_skip ? 'stair-direct' : ''}">
                        ${currentStage.same_stair_skip ? `${currentStageIcon} ${currentStageName} Menerus (Posisi Sama)` : '🗺️ Denah Lantai ' + currentStage.floor_number}
                    </span>
                    <span style="font-size:12px; font-weight:700; color:#64748b;">
                        Jarak tahap ini: ${formatNavigationDistance(currentStage.distance)}
                    </span>
                </div>

                <div class="instruction-main-text">
                    ${escapeHtml(currentStage.instruction)}
                </div>

                ${currentStage.same_stair_skip
                    ? `
                            <div class="instruction-callout-direct">
                                <span style="font-size:24px;">💡</span>
                                <div>
                                    <strong>${currentStageName} Terhubung Langsung:</strong>
                                    Posisi ${currentStageName.toLowerCase()} dari lantai sebelumnya ke lantai berikutnya berada pada titik yang sama persis.
                                    Anda tidak perlu berjalan menyusuri lorong pada denah lantai ini, cukup lanjutkan naik/turun langsung menggunakan ${currentStageName.toLowerCase()} tersebut!
                                </div>
                            </div>
                        `
                    : ''
                }
            </div>

            <!-- DENAH LANTAI AKTIF DENGAN DIJKSTRA ROUTE LINE -->
            <div class="map-card" style="margin-top:4px;">
                <div class="map-toolbar">
                    <div style="font-weight:800; color:#064e3b; display:flex; align-items:center; gap:8px;">
                        <span>🗺️ Denah ${escapeHtml(currentStage.floor_name || ('Lantai ' + currentStage.floor_number))}</span>
                        ${currentStage.same_stair_skip ? `<span style="font-size:11px; padding:2px 8px; border-radius:999px; background:#fef3c7; color:#92400e;">${currentStageName} Menerus</span>` : ''}
                    </div>

                    <button type="button" class="btn btn-light" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.reset();}">
                        ↺ Reset Tampilan
                    </button>

                    <div class="map-toolbar-info">
                        💡 Sentuh & geser untuk panning • Cubit / Zoom untuk melihat detail rute
                    </div>
                </div>

                <div class="floor-map-wrapper" id="indoor-multifloor-wrapper" style="margin-top:0;">
                    <div id="indoor-multifloor-map" class="floor-map"></div>

                    <!-- Floating Zoom & Rotate Controls -->
                    <div class="map-floating-controls" id="indoor-multifloor-controls">
                        <button type="button" class="map-ctrl-btn" title="Zoom In" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.zoomIn();}">+</button>
                        <div class="map-zoom-level" id="indoor-multifloor-zoom-level">100%</div>
                        <button type="button" class="map-ctrl-btn" title="Zoom Out" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.zoomOut();}">−</button>
                        <div class="map-ctrl-divider"></div>
                        <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.resetRotation();}">
                            <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.rotateLeft();}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                <path d="M3 3v5h5"/>
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.rotateRight();}">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                <path d="M21 3v5h-5"/>
                            </svg>
                        </button>
                        <button type="button" class="map-ctrl-btn" title="Reset Tampilan" style="font-size:13px;" onclick="if(window.indoorMultiFloorPanZoom){window.indoorMultiFloorPanZoom.reset();}">↺</button>
                    </div>

                    <!-- Touch Hint -->
                    <div class="map-gesture-hint" id="indoor-multifloor-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>
                </div>
            </div>

            <!-- ACTION BUTTONS BAWAH -->
            <div class="navigation-actions" style="margin-top: 8px; flex-wrap: wrap; gap: 10px;">
                ${!isFirstStage
                    ? `
                            <button type="button" class="btn btn-secondary" onclick="goToMultiFloorStage(${currentMultiFloorStageIndex - 1})">
                                ← Lantai Sebelumnya
                            </button>
                        `
                    : ''
                }

                ${!isLastStage
                    ? `
                            <button type="button" class="btn btn-primary" onclick="goToMultiFloorStage(${currentMultiFloorStageIndex + 1})" style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%);">
                                Lanjut Lantai Berikutnya →
                            </button>
                            ${options.mode === 'to_exit' && typeof currentMultiFloorData._options?.onExitDone === 'function'
                        ? `
                                        <button type="button" class="btn btn-secondary" onclick="currentMultiFloorData._options.onExitDone(currentMultiFloorData.exit_outdoor_point_id)">
                                            🚶 Lewati Langsung ke Rute Outdoor →
                                        </button>
                                    `
                        : ''
                    }
                        `
                    : (
                        options.mode === 'to_exit'
                            ? `
                                    <button type="button" class="btn btn-primary" onclick="if(typeof currentMultiFloorData._options?.onExitDone === 'function'){ currentMultiFloorData._options.onExitDone(currentMultiFloorData.exit_outdoor_point_id); } else { returnFromNavigation(); }" style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800;">
                                        🚶 Sudah di Luar Gedung? Lanjut Navigasi Kampus →
                                    </button>
                                `
                            : `
                                    <button type="button" class="btn btn-primary" onclick="openTargetFromNavigation()" style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800;">
                                        🎯 Buka Detail Ruangan Tujuan
                                    </button>
                                `
                    )
                }

                ${isMultiFloor
                    ? (isUsingLift
                        ? `
                            <button type="button" class="btn btn-secondary" onclick="switchMultiFloorTransitPreference('stair')" style="display:inline-flex; align-items:center; gap:6px; border-color:#f59e0b; color:#b45309; background:#fffbeb;" title="Jika lift bermasalah atau antre, klik untuk beralih ke tangga">
                                <span>🪜</span> Gunakan Tangga
                            </button>
                        `
                        : (data.has_lift
                            ? `
                                <button type="button" class="btn btn-secondary" onclick="switchMultiFloorTransitPreference('lift')" style="display:inline-flex; align-items:center; gap:6px; border-color:#059669; color:#065f46; background:#ecfdf5;" title="Klik untuk beralih menggunakan lift">
                                    <span>🛗</span> Gunakan Lift
                                </button>
                            `
                            : ''
                        )
                    )
                    : ''
                }



                ${data.building?.id
                    ? `
                            <button type="button" class="btn btn-secondary" onclick="openBuilding(${Number(data.building.id)})">
                                🏢 Buka Detail Gedung
                            </button>
                        `
                    : ''
                }

                ${typeof options.onBackToOutdoor === 'function'
                    ? `
                            <button type="button" class="btn btn-secondary" onclick="if(typeof currentMultiFloorData._options?.onBackToOutdoor === 'function'){ currentMultiFloorData._options.onBackToOutdoor(); }">
                                ← Denah Kampus (Outdoor)
                            </button>
                        `
                    : (options.fromOutdoor
                        ? `
                                <button type="button" class="btn btn-secondary" onclick="showDifferentBuildingNavigation()">
                                    ← Denah Kampus (Outdoor)
                                </button>
                            `
                        : `
                                <button type="button" class="btn btn-light" onclick="returnFromNavigation()">
                                    ← Selesai
                                </button>
                            `
                    )
                }
            </div>

        </div>
    `;

            setTimeout(function () {
                renderIndoorFloorMapDOM('indoor-multifloor-map', currentStage);
            }, 50);
        }


        function goToMultiFloorStage(stageIndex) {
            if (!currentMultiFloorData || !Array.isArray(currentMultiFloorData.stages)) return;
            if (stageIndex < 0 || stageIndex >= currentMultiFloorData.stages.length) return;
            currentMultiFloorStageIndex = stageIndex;
            renderMultiFloorNavigationUI();
        }


        /* =========================================================
           RENDER INDOOR FLOOR MAP DOM (RUANGAN, POINT, & SVG ROUTE)
           ========================================================= */

        function renderIndoorFloorMapDOM(containerId, stage) {
            const mapElement = document.getElementById(containerId);
            if (!mapElement || !stage) return;

            const rooms = Array.isArray(stage.rooms) ? stage.rooms : [];
            const path = Array.isArray(stage.path) ? stage.path : [];
            const startPoint = stage.start_point || null;
            const targetPoint = stage.target_point || null;

            let html = '';

            // Render Garis Batas Denah Lantai (Floor Boundary Outline)
            const floorBoundaryData = stage ? stage.boundary : null;
            html += getFloorBoundarySvgHtml(floorBoundaryData, rooms);

            // Render Ruangan
            rooms.forEach(function (room) {
                const x = Number(room.position_x || 0);
                const y = Number(room.position_y || 0);
                const width = Number(room.width || 100);
                const height = Number(room.height || 70);
                const roomId = Number(room.id);

                const isStartRoom = startPoint && (Number(startPoint.room_id) === roomId);
                const isTargetRoom = targetPoint && (Number(targetPoint.room_id) === roomId);

                html += `
            <div
                class="public-room ${isTargetRoom ? 'target' : ''}"
                style="
                    left: ${(x / 1000) * 100}%;
                    top: ${(y / 600) * 100}%;
                    width: ${(width / 1000) * 100}%;
                    height: ${(height / 600) * 100}%;
                    ${isStartRoom ? 'background:#dbeafe; border-color:#2563eb; color:#1d4ed8; box-shadow:0 0 0 4px rgba(37,99,235,.20);' : ''}
                "
                title="${escapeAttribute(room.room_number || room.name || '')}"
            >
                <div class="room-number">${escapeHtml(room.room_number || '-')}</div>
                <div class="room-name">${escapeHtml(room.name || 'Ruangan')}</div>
                ${isStartRoom ? '<div style="margin-top:2px; font-size:9px; color:#2563eb; font-weight:900;">📍 AWAL</div>' : ''}
                ${isTargetRoom ? '<div style="margin-top:2px; font-size:9px; color:#ffffff; font-weight:900;">🎯 TUJUAN</div>' : ''}
            </div>
        `;
            });

            // Render Titik Denah Lantai Sebagai Kotak Arsitektural (Pintu Masuk Gedung, Tangga/Lift, Pintu Ruangan)
            const pathPointIds = new Set(path.map(function (p) { return Number(p.id); }));

            let pointsToRender = [];
            if (Array.isArray(stage.all_points) && stage.all_points.length > 0) {
                pointsToRender = stage.all_points;
            } else {
                const floorObj = currentBuilding ? findFloorById(currentBuilding, stage.floor_id) : null;
                if (floorObj) {
                    pointsToRender = getFloorNavigationPoints(floorObj);
                }
                if (pointsToRender.length === 0) {
                    const ptMap = new Map();
                    path.forEach(function (p) { ptMap.set(Number(p.id), p); });
                    if (startPoint && startPoint.id) ptMap.set(Number(startPoint.id), startPoint);
                    if (targetPoint && targetPoint.id) ptMap.set(Number(targetPoint.id), targetPoint);
                    pointsToRender = Array.from(ptMap.values());
                }
            }

            // Render Jalur Lorong Penghubung Latar Belakang (Floor Navigation Paths)
            const currentFloorObj = currentBuilding ? findFloorById(currentBuilding, stage.floor_id) : null;
            let allFloorPaths = (Array.isArray(stage.paths) && stage.paths.length > 0)
                ? stage.paths
                : (currentFloorObj ? getFloorNavigationPaths(currentFloorObj) : []);

            // Fallback: Jika allFloorPaths kosong, telusuri campusData untuk mendapatkan data lorong lantai ini
            if (allFloorPaths.length === 0 && Array.isArray(campusData)) {
                for (const loc of campusData) {
                    for (const b of (loc.buildings || [])) {
                        const f = (b.floors || []).find(fl => Number(fl.id) === Number(stage.floor_id));
                        if (f) {
                            allFloorPaths = getFloorNavigationPaths(f);
                            if (pointsToRender.length === 0) {
                                pointsToRender = getFloorNavigationPoints(f);
                            }
                            break;
                        }
                    }
                    if (allFloorPaths.length > 0) break;
                }
            }

            html += getFloorPathsSvgHtml(allFloorPaths, pointsToRender);

            pointsToRender.forEach(function (pt) {
                const isOnRoute = pathPointIds.has(Number(pt.id));
                html += renderFloorPointBoxHtml(pt, isOnRoute);
            });

            // Render Pulsing Dots for Start & Target
            if (startPoint) {
                const sx = Number(startPoint.position_x || 0);
                const sy = Number(startPoint.position_y || 0);
                html += `
            <div class="indoor-pulse-dot start" style="left:${(sx / 1000) * 100}%; top:${(sy / 600) * 100}%;" title="Mulai: ${escapeAttribute(startPoint.name || '')}">
                📍
            </div>
        `;
            }

            if (targetPoint) {
                const tx = Number(targetPoint.position_x || 0);
                const ty = Number(targetPoint.position_y || 0);
                html += `
            <div class="indoor-pulse-dot target" style="left:${(tx / 1000) * 100}%; top:${(ty / 600) * 100}%;" title="Tujuan: ${escapeAttribute(targetPoint.name || '')}">
                🎯
            </div>
        `;
            }

            mapElement.innerHTML = html;

            // Render SVG Dijkstra Route (3-Layer: Glow Pulse Halo + Solid Core + Flowing Animated Line)
            if (path.length > 1) {
                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('viewBox', '0 0 1000 600');
                svg.setAttribute('preserveAspectRatio', 'none');
                svg.setAttribute('class', 'indoor-route-overlay');

                const pointsStr = path.map(p => `${Number(p.position_x)},${Number(p.position_y)}`).join(' ');

                // 1. Layer Pendaran (Glow Pulse) Luar - Menyorot rute secara mencolok
                const polylineGlow = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
                polylineGlow.setAttribute('points', pointsStr);
                polylineGlow.setAttribute('class', 'indoor-route-glow');
                polylineGlow.setAttribute('fill', 'none');
                svg.appendChild(polylineGlow);

                // 2. Layer Garis Inti Solid (Biru Royal Tegas)
                const polylineBase = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
                polylineBase.setAttribute('points', pointsStr);
                polylineBase.setAttribute('class', 'indoor-route-base');
                polylineBase.setAttribute('fill', 'none');
                svg.appendChild(polylineBase);

                // 3. Layer Aliran Animasi (Flowing Dashes) Menuju Ruangan Tujuan
                const polylineDash = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
                polylineDash.setAttribute('points', pointsStr);
                polylineDash.setAttribute('class', 'indoor-route-line');
                polylineDash.setAttribute('fill', 'none');
                svg.appendChild(polylineDash);

                mapElement.appendChild(svg);
            }

            // Attach Pan & Zoom
            if (window.indoorMultiFloorPanZoom && typeof window.indoorMultiFloorPanZoom.destroy === 'function') {
                window.indoorMultiFloorPanZoom.destroy();
            }

            window.indoorMultiFloorPanZoom = createPanZoom(
                'indoor-multifloor-wrapper',
                'indoor-multifloor-map',
                'indoor-multifloor-zoom-level',
                'indoor-multifloor-gesture-hint'
            );
            if (window.indoorMultiFloorPanZoom && typeof window.indoorMultiFloorPanZoom.setBaseBearing === 'function') {
                let stageFloorBearing = 0;
                const targetFloor = currentFloorObj || (typeof f !== 'undefined' ? f : null);
                if (targetFloor) {
                    if (targetFloor.compass_bearing !== null && targetFloor.compass_bearing !== undefined) {
                        stageFloorBearing = parseFloat(targetFloor.compass_bearing) || 0;
                    } else if (targetFloor.effective_compass_bearing !== undefined && targetFloor.effective_compass_bearing !== null) {
                        stageFloorBearing = parseFloat(targetFloor.effective_compass_bearing) || 0;
                    }
                }
                if (!stageFloorBearing && currentBuilding && currentLocation) {
                    const locB = parseFloat(currentLocation.compass_bearing || 0) || 0;
                    const bldR = parseFloat(currentBuilding.rotation || 0) || 0;
                    stageFloorBearing = (locB - bldR + 360) % 360;
                }
                window.indoorMultiFloorPanZoom.setBaseBearing(stageFloorBearing);
            }
        }


        /* =========================================================
           CROSS-CAMPUS MULTI-STAGE NAVIGATION (KAMPUS 1 ➔ KAMPUS 2)
           ========================================================= */

        function startCrossCampusNavigation(target, currentCampus, startLoc) {
            console.log('=== MEMULAI NAVIGASI ANTAR KAMPUS ===');
            const startBuildingId = startLoc?.building_id ? Number(startLoc.building_id) : null;
            const targetCampusId = Number(target.location?.id || target.location_id || 0) || null;
            const targetBuildingId = Number(target.building?.id || target.building_id || 0) || null;
            const targetRoomId = (target.type === 'room')
                ? Number(target.room?.id || target.room_id || target.id || 0) || null
                : Number(target.room?.id || target.room_id || 0) || null;
            const targetFloorId = Number(target.floor?.id || target.floor_id || 0) || null;

            const isPointStart = startLoc?.start_type === 'navigation_point';
            const hasIndoorStart = Boolean(startBuildingId && (startLoc?.floor_id || startLoc?.room_id) && !isPointStart);

            currentCrossCampusState = {
                hasIndoorStart: hasIndoorStart,
                step: hasIndoorStart ? 1 : 2,
                target: target,
                currentCampus: currentCampus,
                startLoc: startLoc,
                startBuildingId: startBuildingId,
                startFloorId: startLoc?.floor_id ? Number(startLoc.floor_id) : null,
                startRoomId: startLoc?.room_id ? Number(startLoc.room_id) : null,
                targetCampusId: targetCampusId,
                targetBuildingId: targetBuildingId,
                targetRoomId: targetRoomId,
                targetFloorId: targetFloorId
            };

            renderCrossCampusStep(currentCrossCampusState.step);
        }


        async function renderCrossCampusStep(stepNumber) {
            if (!currentCrossCampusState) return;
            currentCrossCampusState.step = stepNumber;
            const s = currentCrossCampusState;
            const navContent = document.getElementById('navigation-content');
            if (!navContent) return;

            const targetCampus = findLocationById(s.targetCampusId) || s.target.location;
            const originCampus = s.currentCampus;

            // STEPPER HEADER TAHAP (Dinamis: 4 atau 5 Tahap tergantung posisi awal)
            const stepsConfig = [];
            if (s.hasIndoorStart) {
                stepsConfig.push({ num: 1, label: '1. Keluar Gedung', icon: '🏢' });
                stepsConfig.push({ num: 2, label: '2. Gerbang Keluar', icon: '🚶' });
                stepsConfig.push({ num: 3, label: '3. Google Maps', icon: '🗺️' });
                stepsConfig.push({ num: 4, label: '4. Menuju Gedung Tujuan', icon: '📍' });
                stepsConfig.push({ num: 5, label: '5. Ruangan Tujuan', icon: '🪜' });
            } else {
                stepsConfig.push({ num: 2, label: '1. Gerbang Keluar', icon: '🚶' });
                stepsConfig.push({ num: 3, label: '2. Google Maps', icon: '🗺️' });
                stepsConfig.push({ num: 4, label: '3. Menuju Gedung Tujuan', icon: '📍' });
                stepsConfig.push({ num: 5, label: '4. Ruangan Tujuan', icon: '🪜' });
            }

            const currentStepIdx = stepsConfig.findIndex(c => c.num === stepNumber) + 1;
            const stageBadgeText = `Tahap ${currentStepIdx > 0 ? currentStepIdx : 1} dari ${stepsConfig.length}`;

            let stepperBarHtml = `
        <div class="cross-campus-journey-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                <div>
                    <h3 style="margin:0 0 4px; font-size:18px; color:#064e3b;">
                        🗺️ Navigasi Antar Kampus: ${escapeHtml(originCampus?.name || 'Kampus Asal')} ➔ ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}
                    </h3>
                    <p style="margin:0; font-size:13px; color:#64748b;">
                        Target: ${escapeHtml(s.target.building?.name || 'Gedung')} ${s.target.room ? '• ' + escapeHtml(s.target.room.room_number || s.target.room.name) : ''}
                    </p>
                </div>
                <div class="stage-pill-badge gold">
                    ${stageBadgeText}
                </div>
            </div>

            <div class="journey-stepper-bar">
                ${stepsConfig.map(cfg => {
                const isActive = cfg.num === stepNumber;
                const isDone = cfg.num < stepNumber;
                return `
                        <div class="journey-step-cell ${isActive ? 'active' : ''} ${isDone ? 'completed' : ''}">
                            <span class="journey-step-number">${cfg.icon} ${isDone ? '✓' : ''}</span>
                            <span>${escapeHtml(cfg.label)}</span>
                        </div>
                    `;
            }).join('')}
            </div>

            <div id="cross-campus-step-container"></div>
        </div>
    `;

            navContent.innerHTML = stepperBarHtml;
            const stepContainer = document.getElementById('cross-campus-step-container');
            if (!stepContainer) return;

            /* TAHAP 1: KELUAR GEDUNG KAMPUS 1 (INDOOR MULTI-FLOOR EXIT) */
            if (stepNumber === 1) {
                stepContainer.innerHTML = `
            <div style="margin-top:10px;">
                <div class="status-box status-info" style="margin-bottom:16px;">
                    <strong>Tahap 1: Keluar dari Gedung di ${escapeHtml(originCampus?.name || 'Kampus Asal')}</strong><br>
                    Ikuti denah lantai dan tangga di bawah ini menuju pintu keluar gedung. Setelah berada di luar gedung, klik tombol lanjut untuk menuju pintu gerbang keluar kampus.
                </div>
                <div id="cross-campus-indoor-container"></div>
            </div>
        `;

                startIndoorMultiFloorNavigation({
                    building_id: s.startBuildingId,
                    start_floor_id: s.startFloorId,
                    start_room_id: s.startRoomId,
                    mode: 'to_exit',
                    onExitResolved: function (exitOutdoorId) {
                        if (exitOutdoorId) {
                            s.exitOutdoorPointId = exitOutdoorId;
                        }
                    },
                    onExitDone: function (exitOutdoorId) {
                        if (exitOutdoorId) {
                            s.exitOutdoorPointId = exitOutdoorId;
                        }
                        renderCrossCampusStep(2);
                    }
                });
                return;
            }

            /* TAHAP 2: OUTDOOR MENUJU PINTU KELUAR KAMPUS 1 */
            if (stepNumber === 2) {
                showGlobalLoader('Menghitung Rute Keluar...', 'Mencari jalur terdekat menuju gerbang keluar ' + (originCampus?.name || 'kampus'));
                const badgeSrc = typeof SIBERMAP_BADGE_URL !== 'undefined' ? SIBERMAP_BADGE_URL : '{{ asset("images/sibermap-badge.png") }}';
                stepContainer.innerHTML = `
            <div class="navigation-panel inline-pulse-loader" style="margin-top:10px;">
                <div class="inline-pulse-wrap">
                    <div class="inline-pulse-ring"></div>
                    <img src="${badgeSrc}" alt="Loading" class="inline-pulse-img">
                </div>
                <h3 style="margin:0 0 6px; color:#064e3b; font-size:18px;">Menghitung Rute Keluar...</h3>
                <p style="color:#64748b; margin:0; font-size:13px; max-width:380px;">SiberMap sedang mencari jalur terdekat menuju gerbang keluar ${escapeHtml(originCampus?.name || 'kampus')}.</p>
            </div>
        `;

                // Ambil jalur outdoor menuju campus_exit
                const params = new URLSearchParams();
                params.set('location_id', originCampus.id);
                if (s.exitOutdoorPointId) {
                    params.set('start_type', 'navigation_point');
                    params.set('start_navigation_point_id', s.exitOutdoorPointId);
                } else {
                    params.set('start_type', s.startLoc?.start_type || (s.startBuildingId ? 'building' : 'area'));
                    if (s.startBuildingId) params.set('start_building_id', s.startBuildingId);
                    if (s.startLoc?.campus_area_id) params.set('start_campus_area_id', s.startLoc.campus_area_id);
                    if (s.startLoc?.navigation_point_id) params.set('start_navigation_point_id', s.startLoc.navigation_point_id);
                }
                if (s.startFloorId) params.set('start_floor_id', s.startFloorId);
                if (s.startRoomId) params.set('start_room_id', s.startRoomId);
                params.set('target_type', 'campus_exit');

                try {
                    const res = await fetch(INTERNAL_PATH_URL + '?' + params.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    const path = (data.success && Array.isArray(data.path)) ? data.path : [];
                    const dist = data.total_distance || 0;

                    let originLat = Number(originCampus?.latitude || currentNavigationCampus?.latitude || 0);
                    let originLng = Number(originCampus?.longitude || currentNavigationCampus?.longitude || 0);

                    // Jika GPS pengguna aktif dan pengguna berada di luar kampus asal (contoh: di Kuningan),
                    // gunakan koordinat GPS sebenarnya agar titik awal di Google Maps akurat.
                    if (userGpsCoordinates && userGpsCoordinates.latitude && userGpsCoordinates.longitude) {
                        const distToOrigin = (originLat && originLng)
                            ? calculateDistanceMeters(userGpsCoordinates.latitude, userGpsCoordinates.longitude, originLat, originLng)
                            : Infinity;
                        if (distToOrigin > 1500 || !originLat) {
                            originLat = userGpsCoordinates.latitude;
                            originLng = userGpsCoordinates.longitude;
                        }
                    }

                    const targetLat = Number(targetCampus?.latitude || 0);
                    const targetLng = Number(targetCampus?.longitude || 0);

                    const originParam = (originLat && originLng) ? `${originLat},${originLng}` : '';
                    const destinationParam = `${targetLat},${targetLng}`;

                    const googleMapsUrl = originParam
                        ? `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(originParam)}&destination=${encodeURIComponent(destinationParam)}`
                        : `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destinationParam)}`;

                    stepContainer.innerHTML = `
                <div style="margin-top:10px; display:flex; flex-direction:column; gap:16px;">
                    <div class="status-box" style="text-align:left;">
                        <strong>🚶 Jalur Menuju Gerbang Keluar ${escapeHtml(originCampus?.name || 'Kampus Asal')}</strong><br>
                        Jarak ke gerbang keluar: <strong>${formatNavigationDistance(dist)}</strong>.<br>
                        Ikuti garis navigasi biru di denah kampus untuk menuju pintu keluar kawasan kampus.
                    </div>

                    <div class="map-card">
                        <div class="map-toolbar">
                            <span style="font-weight:700; color:#064e3b;">Denah Rute Menuju Gerbang Keluar</span>
                            <button type="button" class="btn btn-light" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺ Reset</button>
                        </div>
                        <div class="campus-map-wrapper" id="cross-campus-map-wrapper">
                            <div id="cross-campus-outdoor-map" class="campus-map"></div>
                            <div class="map-floating-controls">
                                <button type="button" class="map-ctrl-btn" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomIn();}">+</button>
                                <div class="map-zoom-level" id="cross-campus-zoom-level">100%</div>
                                <button type="button" class="map-ctrl-btn" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomOut();}">−</button>
                                <div class="map-ctrl-divider"></div>
                                <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.resetRotation();}">
                                    <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                        <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                        <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                        <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                        <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                        <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateLeft();}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                        <path d="M3 3v5h5"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateRight();}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                        <path d="M21 3v5h-5"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" style="font-size:13px;" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺</button>
                            </div>
                            <div class="map-gesture-hint" id="cross-campus-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>
                        </div>
                    </div>

                    <div class="navigation-actions" style="flex-wrap:wrap; gap:10px;">
                        <a
                            href="${escapeAttribute(googleMapsUrl)}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary"
                            onclick="setTimeout(function(){ renderCrossCampusStep(3); }, 500);"
                            style="text-decoration:none; display:inline-flex; align-items:center; gap:8px; font-weight:800; background: linear-gradient(135deg, #047857 0%, #064e3b 100%);"
                        >
                            🗺️ Sudah di Gerbang? Buka Google Maps ke ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')} →
                        </a>
                        ${s.hasIndoorStart
                            ? `
                                    <button type="button" class="btn btn-secondary" onclick="renderCrossCampusStep(1)">
                                        ← Kembali ke Denah Gedung
                                    </button>
                                `
                            : ''
                        }
                    </div>
                </div>
            `;

                    hideGlobalLoader();
                    setTimeout(function () {
                        currentNavigationCampus = originCampus;
                        renderNavInstructionMap('cross-campus-outdoor-map', path, dist, data.segments);
                    }, 60);

                } catch (e) {
                    hideGlobalLoader(true);
                    console.error('Cross campus outdoor step 2 error:', e);
                    renderCrossCampusStep(3);
                }
                return;
            }

            /* TAHAP 3: DALAM PERJALANAN VIA GOOGLE MAPS (TRANSIT) */
            if (stepNumber === 3) {
                let originLat = Number(originCampus?.latitude || currentNavigationCampus?.latitude || 0);
                let originLng = Number(originCampus?.longitude || currentNavigationCampus?.longitude || 0);

                // Jika GPS pengguna aktif dan pengguna berada di luar kampus asal (contoh: di Kuningan),
                // gunakan koordinat GPS sebenarnya agar titik awal di Google Maps akurat.
                if (userGpsCoordinates && userGpsCoordinates.latitude && userGpsCoordinates.longitude) {
                    const distToOrigin = (originLat && originLng)
                        ? calculateDistanceMeters(userGpsCoordinates.latitude, userGpsCoordinates.longitude, originLat, originLng)
                        : Infinity;
                    if (distToOrigin > 1500 || !originLat) {
                        originLat = userGpsCoordinates.latitude;
                        originLng = userGpsCoordinates.longitude;
                    }
                }

                const targetLat = Number(targetCampus?.latitude || 0);
                const targetLng = Number(targetCampus?.longitude || 0);

                const originParam = (originLat && originLng) ? `${originLat},${originLng}` : '';
                const destinationParam = `${targetLat},${targetLng}`;

                const googleMapsUrl = originParam
                    ? `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(originParam)}&destination=${encodeURIComponent(destinationParam)}`
                    : `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destinationParam)}`;

                stepContainer.innerHTML = `
            <div style="margin-top:14px; text-align:center; padding: 25px 15px;">
                <div style="font-size:48px; margin-bottom:12px; animation: bounce 1.2s infinite;">🚗</div>
                <h3 style="margin:0 0 10px; color:#064e3b;">Perjalanan Menuju ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}</h3>
                <p style="color:#475569; max-width:540px; margin:0 auto 20px; line-height:1.6;">
                    Gunakan panduan Google Maps saat di jalan raya. Setelah Anda tiba di gerbang atau area <strong>${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}</strong>, tekan tombol di bawah untuk melanjutkan navigasi SiberMap menuju gedung & ruangan tujuan.
                </p>

                <div class="navigation-actions" style="justify-content:center; gap:14px; flex-wrap:wrap;">
                    <button
                        type="button"
                        class="btn btn-primary"
                        onclick="renderCrossCampusStep(4)"
                        style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800; padding:14px 28px; font-size:15px; box-shadow:0 8px 24px rgba(4,120,87,0.35);"
                    >
                        ✅ Saya Sudah di Lokasi ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}
                    </button>

                    <a
                        href="${escapeAttribute(googleMapsUrl)}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-secondary"
                        style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;"
                    >
                        🗺️ Buka Kembali Google Maps
                    </a>

                    <button type="button" class="btn btn-light" onclick="renderCrossCampusStep(2)">
                        ← Kembali ke Gerbang Kampus Asal
                    </button>
                </div>
            </div>
        `;
                return;
            }

            /* TAHAP 4: TIBA DI KAMPUS 2 - OUTDOOR MENUJU GEDUNG / AREA TUJUAN */
            if (stepNumber === 4) {
                currentNavigationCampus = targetCampus;
                currentLocation = targetCampus;

                const isTargetArea = s.target.type === 'area';
                const targetName = isTargetArea ? (s.target.area?.name || s.target.name || 'Area Tujuan') : (s.target.building?.name || 'Gedung Tujuan');

                showGlobalLoader('Menghubungkan Rute Kampus...', 'Menghitung jalur dari gerbang masuk menuju ' + escapeHtml(targetName));
                const badgeSrc = typeof SIBERMAP_BADGE_URL !== 'undefined' ? SIBERMAP_BADGE_URL : '{{ asset("images/sibermap-badge.png") }}';
                stepContainer.innerHTML = `
            <div class="navigation-panel inline-pulse-loader" style="margin-top:10px;">
                <div class="inline-pulse-wrap">
                    <div class="inline-pulse-ring"></div>
                    <img src="${badgeSrc}" alt="Loading" class="inline-pulse-img">
                </div>
                <h3 style="margin:0 0 6px; color:#064e3b; font-size:18px;">Menghitung Rute Kampus Tujuan...</h3>
                <p style="color:#64748b; margin:0; font-size:13px; max-width:380px;">Menghubungkan gerbang masuk dengan ${escapeHtml(targetName)}...</p>
            </div>
        `;

                // Cari entrance point di Kampus 2
                const campus2Points = Array.isArray(targetCampus.navigation_points) ? targetCampus.navigation_points : (Array.isArray(targetCampus.navigationPoints) ? targetCampus.navigationPoints : []);
                let startPoint = campus2Points.find(p => p.type === 'campus_entrance') || campus2Points[0] || null;

                const params = new URLSearchParams();
                params.set('location_id', targetCampus.id);
                params.set('start_type', 'navigation_point');
                if (startPoint) params.set('start_navigation_point_id', startPoint.id);

                if (isTargetArea) {
                    params.set('target_type', 'area');
                    params.set('target_campus_area_id', s.target.area?.id || s.target.id);
                } else {
                    params.set('target_type', 'building');
                    params.set('target_building_id', s.targetBuildingId);
                    if (s.targetFloorId) params.set('target_floor_id', s.targetFloorId);
                    if (s.targetRoomId) params.set('target_room_id', s.targetRoomId);
                }

                try {
                    const res = await fetch(INTERNAL_PATH_URL + '?' + params.toString(), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    const path = (data.success && Array.isArray(data.path)) ? data.path : [];
                    const dist = data.total_distance || 0;

                    stepContainer.innerHTML = `
                <div style="margin-top:10px; display:flex; flex-direction:column; gap:16px;">
                    <div class="status-box" style="text-align:left;">
                        <strong>🎉 Selamat Datang di ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}!</strong><br>
                        Rute menuju <strong>${escapeHtml(targetName)}</strong>: Jarak <strong>${formatNavigationDistance(dist)}</strong>.<br>
                        Ikuti garis navigasi pada denah kampus menuju tujuan.
                    </div>

                    <div class="map-card">
                        <div class="map-toolbar">
                            <span style="font-weight:700; color:#064e3b;">Denah ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')} (Gerbang ➔ ${escapeHtml(targetName)})</span>
                            <button type="button" class="btn btn-light" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺ Reset</button>
                        </div>
                        <div class="campus-map-wrapper" id="cross-campus-c2-wrapper">
                            <div id="cross-campus-c2-map" class="campus-map"></div>
                            <div class="map-floating-controls">
                                <button type="button" class="map-ctrl-btn" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomIn();}">+</button>
                                <div class="map-zoom-level" id="cross-campus-c2-zoom-level">100%</div>
                                <button type="button" class="map-ctrl-btn" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.zoomOut();}">−</button>
                                <div class="map-ctrl-divider"></div>
                                <button type="button" class="map-ctrl-btn map-compass-btn" title="Arahkan ke Utara (Reset Putaran)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.resetRotation();}">
                                    <svg class="map-compass-icon" viewBox="0 0 24 24" fill="none">
                                        <polygon points="12,2 8,12 12,9" fill="#ef4444" />
                                        <polygon points="12,2 16,12 12,9" fill="#dc2626" />
                                        <polygon points="12,22 8,12 12,15" fill="#94a3b8" />
                                        <polygon points="12,22 16,12 12,15" fill="#64748b" />
                                        <circle cx="12" cy="12" r="2.2" fill="#0f172a" stroke="#ffffff" stroke-width="1"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Putar Kiri (-45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateLeft();}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                                        <path d="M3 3v5h5"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" title="Putar Kanan (+45°)" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.rotateRight();}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0 1 1-9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/>
                                        <path d="M21 3v5h-5"/>
                                    </svg>
                                </button>
                                <button type="button" class="map-ctrl-btn" style="font-size:13px;" onclick="if(window.navInstructionPanZoom){window.navInstructionPanZoom.reset();}">↺</button>
                            </div>
                            <div class="map-gesture-hint" id="cross-campus-c2-gesture-hint">👆 Geser, cubit zoom &amp; putar denah</div>
                        </div>
                    </div>

                    <div class="navigation-actions" style="flex-wrap:wrap; gap:10px;">
                        ${isTargetArea
                            ? `
                                    <button
                                        type="button"
                                        class="btn btn-primary"
                                        onclick="openAreaModal(${Number(s.target.area?.id || s.target.id)})"
                                        style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800;"
                                    >
                                        📍 Tiba di ${escapeHtml(targetName)} (Lihat Detail Area)
                                    </button>
                                `
                            : (s.target.type === 'room' || s.targetRoomId
                                ? `
                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            onclick="renderCrossCampusStep(5)"
                                            style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800; display:inline-flex; align-items:center; gap:8px;"
                                        >
                                            🏢 Sudah Sampai di Gedung? Lanjut Navigasi Ruangan (Indoor) →
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-secondary"
                                            onclick="openBuilding(${Number(s.targetBuildingId || s.target?.building?.id)})"
                                        >
                                            🏢 Buka Detail Gedung
                                        </button>
                                    `
                                : `
                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            onclick="openBuilding(${Number(s.targetBuildingId || s.target?.building?.id || s.target?.id)})"
                                            style="background: linear-gradient(135deg, #047857 0%, #064e3b 100%); font-weight:800;"
                                        >
                                            🏢 Buka Detail Gedung Tujuan
                                        </button>
                                    `
                            )
                        }
                        <button type="button" class="btn btn-secondary" onclick="renderCrossCampusStep(3)">
                            ← Perjalanan Antar-Kampus
                        </button>
                    </div>
                </div>
            `;

                    hideGlobalLoader();
                    setTimeout(function () {
                        renderNavInstructionMap('cross-campus-c2-map', path, dist, data.segments);
                    }, 60);

                } catch (err) {
                    hideGlobalLoader(true);
                    console.error('Cross campus step 4 error:', err);
                    if (s.target.type === 'room' || s.targetRoomId) {
                        renderCrossCampusStep(5);
                    }
                }
                return;
            }

            /* TAHAP 5: INDOOR MULTI-LANTAI DI KAMPUS 2 MENUJU RUANGAN */
            if (stepNumber === 5) {
                stepContainer.innerHTML = `
            <div style="margin-top:10px;">
                <div class="status-box status-info" style="margin-bottom:16px;">
                    <strong>Tahap 5: Navigasi Ruangan di ${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}</strong><br>
                    Ikuti denah lantai dan jalur tangga di bawah ini menuju ruangan yang Anda cari.
                </div>
                <div id="cross-campus-indoor-c2-container"></div>
            </div>
        `;

                startIndoorMultiFloorNavigation({
                    building_id: s.targetBuildingId,
                    target_floor_id: s.target.floor?.id || null,
                    target_room_id: s.targetRoomId,
                    mode: 'to_room',
                    fromOutdoor: false
                });
                return;
            }
        }


        /* Wrapper kompatibilitas showDifferentCampus */
        function showDifferentCampus(target, currentCampus) {
            if (selectedStartLocation) {
                startCrossCampusNavigation(target, currentCampus, selectedStartLocation);
            } else {
                const targetLocationId = Number(target.location?.id);
                const targetCampus = findLocationById(targetLocationId);
                showInsideTargetCampus(currentCampus, target, true, currentCampus, targetCampus);
            }
        }


        /* =========================================================
           LUAR SEMUA KAMPUS
           ========================================================= */

        function showOutsideCampus(
            target,
            targetCampus,
            userLat,
            userLng,
            targetDistance
        ) {
            const actualLat = (typeof userLat === 'number' && !isNaN(userLat))
                ? userLat
                : (userGpsCoordinates?.latitude ? Number(userGpsCoordinates.latitude) : null);

            const actualLng = (typeof userLng === 'number' && !isNaN(userLng))
                ? userLng
                : (userGpsCoordinates?.longitude ? Number(userGpsCoordinates.longitude) : null);

            const targetLat = Number(targetCampus?.latitude || 0);
            const targetLng = Number(targetCampus?.longitude || 0);
            const destinationParam = `${targetLat},${targetLng}`;

            let originParam = '';
            if (actualLat !== null && actualLng !== null && !isNaN(actualLat) && !isNaN(actualLng)) {
                originParam = `${actualLat},${actualLng}`;
            }

            const googleMapsUrl = originParam
                ? `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(originParam)}&destination=${encodeURIComponent(destinationParam)}`
                : `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(destinationParam)}`;

            let distMeters = targetDistance;
            if ((!distMeters || isNaN(distMeters)) && actualLat && actualLng && targetLat && targetLng) {
                distMeters = calculateDistanceMeters(actualLat, actualLng, targetLat, targetLng);
            }

            const targetName = target?.building?.name || target?.name || targetCampus?.name || 'Kampus Tujuan';
            const roomDetail = target?.room ? ` • Ruang ${target.room.room_number || target.room.name}` : '';

            document.getElementById(
                'navigation-content'
            ).innerHTML = `

        <div class="navigation-panel">

            <div style="margin-bottom:12px;">
                <h3 style="margin:0 0 6px; font-size:18px;">
                    📍 Anda Berada di Luar Wilayah Kampus
                </h3>
                <p style="margin:0; font-size:13.5px;">
                    Target: <strong>${escapeHtml(targetName)}${escapeHtml(roomDetail)}</strong> di <strong>${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}</strong>
                </p>
            </div>

            <div class="status-box status-info">
                ${originParam
                    ? `📌 Titik Awal (GPS Anda): <strong>${actualLat.toFixed(5)}, ${actualLng.toFixed(5)}</strong>`
                    : `⚠️ GPS perangkat belum terhubung.`
                }
                ${(typeof distMeters === 'number' && distMeters > 0)
                    ? `<br>📏 Jarak ke kampus tujuan: <strong>${formatNavigationDistance(distMeters)}</strong>`
                    : ''
                }
                <br><br>
                Gunakan Google Maps untuk memandu perjalanan langsung dari posisi Anda saat ini menuju wilayah <strong>${escapeHtml(targetCampus?.name || 'Kampus Tujuan')}</strong>.
                <br><br>
                Setelah sampai di kawasan kampus tujuan, kembali ke SiberMap dan klik <strong>"✅ Saya Sudah Sampai"</strong> untuk melanjutkan navigasi internal menuju gedung &amp; ruangan.
            </div>

            <div class="navigation-actions" style="flex-wrap:wrap; gap:10px;">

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
                        gap:8px;
                        font-weight:700;
                        background:linear-gradient(135deg, #047857 0%, #064e3b 100%);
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

        function verifyArrivalAtTargetCampus() {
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


        function previewTargetFromNavigation() {
            if (!selectedTarget) {
                return;
            }

            previewSearchTarget(
                selectedTarget.type,
                selectedTarget.target?.id || selectedTarget.area?.id || selectedTarget.room?.id || selectedTarget.building?.id
            );
        }


        function openTargetFromNavigation() {
            if (!selectedTarget) {
                return;
            }

            if (selectedTarget.type === 'room') {
                openRoomDetailFromTarget(selectedTarget);
            } else if (selectedTarget.type === 'area') {
                openPreviewAreaResult(selectedTarget);
            } else {
                openPreviewBuildingResult(selectedTarget);
            }
        }

        function openRoomDetailFromTarget(target) {
            if (!target) return;

            const locationId = target.location?.id;
            const buildingId = target.building?.id;
            const floorId = target.floor?.id;
            const roomId = target.room?.id || (target.type === 'room' ? (target.target?.id || target.id) : null);

            const location = findLocationById(locationId);
            const building = location ? findBuildingById(location, buildingId) : null;
            const floor = building ? findFloorById(building, floorId) : null;
            const room = (floor && roomId) ? findRoomById(floor, roomId) : null;

            if (location) currentLocation = location;
            if (building) currentBuilding = building;
            if (floor) currentFloor = floor;
            currentRoom = room || target.room || target;

            if (currentRoom) {
                renderRoomView();
                showView('room-view');
                closeSearchResults();
            } else {
                openPreviewRoomResult(target);
            }
        }


        function showCampusNavigationMap() {
            if (!selectedTarget || !selectedTarget.location) {
                return;
            }


            const locationId = Number(selectedTarget.location.id);


            openLocation(locationId);


            setTimeout(function () {
                drawInternalNavigationPath(selectedTarget.internalPath || []);
            }, 300);
        }

        function drawInternalNavigationPath(path, totalDistance = null, segments = null) {
            if (!Array.isArray(path) || path.length === 0) {
                console.warn('Tidak ada jalur internal untuk ditampilkan.');
                return;
            }

            const mapElement = document.getElementById('campus-map');
            if (!mapElement) {
                console.warn('Elemen campus-map tidak ditemukan.');
                return;
            }

            // Bersihkan rute dan marker lama
            const oldRoute = mapElement.querySelector('.sibermap-route-overlay');
            if (oldRoute) {
                oldRoute.remove();
            }
            mapElement.querySelectorAll('.nav-route-marker').forEach(el => el.remove());

            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.classList.add('sibermap-route-overlay');
            svg.setAttribute('viewBox', '0 0 1000 600');
            svg.setAttribute('preserveAspectRatio', 'none');
            svg.style.position = 'absolute';
            svg.style.left = '0';
            svg.style.top = '0';
            svg.style.width = '100%';
            svg.style.height = '100%';
            svg.style.pointerEvents = 'none';
            svg.style.zIndex = '50';

            // Kalkulasi jarak per segmen dan total jarak
            let computedTotal = 0;
            const resolvedSegments = [];

            if (path.length > 1) {
                for (let i = 0; i < path.length - 1; i++) {
                    const from = path[i];
                    const to = path[i + 1];
                    const segDist = typeof getOutdoorSegmentDistance === 'function'
                        ? getOutdoorSegmentDistance(from, to, segments)
                        : (from.segment_distance || 0);
                    computedTotal += segDist;
                    resolvedSegments.push({
                        step: i + 1,
                        from: from,
                        to: to,
                        distance: segDist
                    });
                }
            }

            const finalTotalDistance = (totalDistance !== null && totalDistance !== undefined && Number(totalDistance) > 0)
                ? Number(totalDistance)
                : computedTotal;

            // Render garis glow, garis utama, dan badge jarak antar point
            resolvedSegments.forEach(function (seg) {
                const from = seg.from;
                const to = seg.to;

                // Glow line
                const glowLine = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                glowLine.setAttribute('x1', Number(from.position_x));
                glowLine.setAttribute('y1', Number(from.position_y));
                glowLine.setAttribute('x2', Number(to.position_x));
                glowLine.setAttribute('y2', Number(to.position_y));
                glowLine.setAttribute('stroke', '#38bdf8');
                glowLine.setAttribute('stroke-width', '14');
                glowLine.setAttribute('stroke-linecap', 'round');
                glowLine.setAttribute('opacity', '0.35');
                svg.appendChild(glowLine);

                // Garis utama dengan animasi
                const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                line.setAttribute('x1', Number(from.position_x));
                line.setAttribute('y1', Number(from.position_y));
                line.setAttribute('x2', Number(to.position_x));
                line.setAttribute('y2', Number(to.position_y));
                line.setAttribute('stroke', '#0284c7');
                line.setAttribute('stroke-width', '7');
                line.setAttribute('stroke-linecap', 'round');
                line.setAttribute('stroke-linejoin', 'round');
                line.setAttribute('class', 'nav-path-active nav-path-active-pulse');
                line.setAttribute('opacity', '0.95');
                svg.appendChild(line);
            });

            mapElement.appendChild(svg);

            // Render Marker Khusus Tiap Titik Rute
            path.forEach(function (pt, idx) {
                const isStart = (idx === 0);
                const isTarget = (idx === path.length - 1);
                const x = Number(pt.position_x || 0);
                const y = Number(pt.position_y || 0);

                let markerType = 'step';
                let markerSymbol = (idx + 1).toString();
                let markerLabel = pt.name || ('Titik ' + (idx + 1));

                if (isStart) {
                    markerType = 'start';
                    markerSymbol = '🟢';
                    markerLabel = 'Mulai: ' + (pt.name || 'Titik Awal');
                } else if (isTarget) {
                    markerType = 'target';
                    markerSymbol = '🎯';
                    markerLabel = 'Tujuan: ' + (pt.name || 'Tujuan');
                }

                const markerEl = document.createElement('div');
                markerEl.className = `nav-route-marker ${markerType}`;
                markerEl.style.left = `${(x / 1000) * 100}%`;
                markerEl.style.top = `${(y / 600) * 100}%`;
                markerEl.innerHTML = `
            <div class="nav-route-marker-pin" title="${escapeAttribute(markerLabel)}">
                <span>${markerSymbol}</span>
            </div>
            <div class="nav-route-marker-label">${escapeHtml(markerLabel)}</div>
        `;
                mapElement.appendChild(markerEl);
            });

            // Pasang Floating HUD Total Jarak pada wrapper campus-map
            const wrapper = mapElement.closest('.campus-map-wrapper') || mapElement.parentElement;
            if (wrapper) {
                const oldHud = wrapper.querySelector('.outdoor-nav-hud');
                if (oldHud) oldHud.remove();

                if (path.length > 1) {
                    const estMinutes = Math.max(1, Math.round(finalTotalDistance / 75));
                    const hud = document.createElement('div');
                    hud.className = 'outdoor-nav-hud';
                    hud.innerHTML = `
                <div class="hud-item" title="Total Jarak Tempuh Rute Outdoor">
                    <span class="hud-icon">📏</span>
                    <div class="hud-text">
                        <span class="hud-label">Total Jarak</span>
                        <span class="hud-val emerald">${formatNavigationDistance(finalTotalDistance)}</span>
                    </div>
                </div>
                <div class="hud-divider"></div>
                <div class="hud-item" title="Estimasi Waktu Tempuh Jalan Kaki">
                    <span class="hud-icon">⏱️</span>
                    <div class="hud-text">
                        <span class="hud-label">Est. Waktu</span>
                        <span class="hud-val">~${estMinutes} Mnt</span>
                    </div>
                </div>
                <div class="hud-divider"></div>
                <div class="hud-item" title="Jumlah Titik Navigasi & Segmen Jalur">
                    <span class="hud-icon">📍</span>
                    <div class="hud-text">
                        <span class="hud-label">Rute</span>
                        <span class="hud-val">${path.length} Titik (${resolvedSegments.length} Segmen)</span>
                    </div>
                </div>
            `;
                    wrapper.appendChild(hud);
                }
            }

            mapElement.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        function showNavigationError(message) {
            document.getElementById('navigation-content').innerHTML = `
        <div class="status-box status-error">
            ${escapeHtml(message)}
        </div>
    `;
        }


        function returnFromNavigation() {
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
           PAN & ZOOM ENGINE
           ========================================================= */

        /**
         * createPanZoom(wrapperId, canvasId, zoomLabelId, hintId)
         * Returns a controller with: zoomIn(), zoomOut(), reset(), fitView()
         */
        function createPanZoom(wrapperId, canvasId, zoomLabelId, hintId) {
            const wrapper = typeof wrapperId === 'string' ? document.getElementById(wrapperId) : wrapperId;
            const canvas = typeof canvasId === 'string' ? document.getElementById(canvasId) : canvasId;
            const label = typeof zoomLabelId === 'string' ? document.getElementById(zoomLabelId) : zoomLabelId;
            const hint = typeof hintId === 'string' ? document.getElementById(hintId) : hintId;

            if (!wrapper || !canvas) {
                return {
                    zoomIn() { },
                    zoomOut() { },
                    rotateLeft() { },
                    rotateRight() { },
                    rotateBy() { },
                    resetRotation() { },
                    setRotation() { },
                    getRotation() { return 0; },
                    setBaseBearing() { },
                    getBaseBearing() { return 0; },
                    reset() { },
                    fitView() { },
                    exists() { return false; },
                    destroy() { }
                };
            }

            const CANVAS_W = 1000;
            const CANVAS_H = 600;
            const MIN_SCALE = 0.25;
            const MAX_SCALE = 4.0;
            const ZOOM_STEP = 0.2;

            let scale = 1;
            let tx = 0;   // translateX
            let ty = 0;   // translateY
            let rotation = 0; // rotation in degrees (0..360)
            let baseBearing = 0; // True North bearing in degrees (0..360)

            // Drag state
            let isDragging = false;
            let dragStartX = 0;
            let dragStartY = 0;
            let dragStartTx = 0;
            let dragStartTy = 0;
            let hasMoved = false;

            // Pinch & rotate gesture state
            let lastPinchDist = 0;
            let lastPinchAngle = null;

            // Ensure transform-origin is at the exact center of coordinate plane
            canvas.style.transformOrigin = '500px 300px';

            function setBaseBearing(deg) {
                baseBearing = (((parseFloat(deg) || 0) % 360) + 360) % 360;
                updateCompass();
            }

            function getBaseBearing() {
                return baseBearing;
            }

            // ---- helpers ----
            function updateCompass() {
                const compassIcons = wrapper.querySelectorAll('.map-compass-icon');
                const needleAngle = (baseBearing - rotation);
                compassIcons.forEach(icon => {
                    icon.style.transform = `rotate(${needleAngle}deg)`;
                });
                const compassBtns = wrapper.querySelectorAll('.map-compass-btn');
                const rotDeg = Math.round(rotation);
                const northDeg = Math.round(baseBearing);
                compassBtns.forEach(btn => {
                    btn.title = `Arahkan ke Utara (Arah Utara: ${northDeg}°, Putaran: ${rotDeg}°)`;
                });
            }

            function clampTranslate(ntx, nty, s) {
                const ww = wrapper.clientWidth || 350;
                const wh = wrapper.clientHeight || 350;
                const maxDim = Math.max(CANVAS_W, CANVAS_H) * s;
                const minCenterX = -maxDim * 0.4;
                const maxCenterX = ww + maxDim * 0.4;
                const minCenterY = -maxDim * 0.4;
                const maxCenterY = wh + maxDim * 0.4;

                const curCenterX = ntx + (CANVAS_W / 2);
                const curCenterY = nty + (CANVAS_H / 2);

                const clampedCX = Math.min(maxCenterX, Math.max(minCenterX, curCenterX));
                const clampedCY = Math.min(maxCenterY, Math.max(minCenterY, curCenterY));

                return [
                    clampedCX - (CANVAS_W / 2),
                    clampedCY - (CANVAS_H / 2)
                ];
            }

            function applyTransform() {
                canvas.style.transformOrigin = '500px 300px';
                canvas.style.transform = `translate(${tx}px, ${ty}px) scale(${scale}) rotate(${rotation}deg)`;
                if (label) label.textContent = Math.round(scale * 100) + '%';
                updateCompass();
            }

            function animateTransform(duration = 240) {
                canvas.style.transition = `transform ${duration}ms cubic-bezier(0.2, 0, 0, 1)`;
                applyTransform();
                setTimeout(() => {
                    if (canvas) canvas.style.transition = '';
                }, duration);
            }

            function fitView(animate = false) {
                const ww = wrapper.clientWidth;
                const wh = wrapper.clientHeight;
                if (!ww || !wh) {
                    setTimeout(function () { fitView(animate); }, 100);
                    return;
                }
                const scaleX = ww / CANVAS_W;
                const scaleY = wh / CANVAS_H;
                scale = Math.min(scaleX, scaleY, 1);
                rotation = 0;
                tx = (ww - CANVAS_W) / 2;
                ty = (wh - CANVAS_H) / 2;
                if (animate) {
                    animateTransform(240);
                } else {
                    applyTransform();
                }
            }

            function reset() {
                fitView(true);
            }

            function rotateBy(deg) {
                rotation = (rotation + deg) % 360;
                if (rotation < 0) rotation += 360;
                animateTransform(240);
            }

            function rotateLeft() {
                rotateBy(-45);
            }

            function rotateRight() {
                rotateBy(45);
            }

            function resetRotation() {
                if (Math.abs(rotation - baseBearing) < 1 && Math.abs(baseBearing) > 0.5) {
                    rotation = 0;
                } else {
                    rotation = baseBearing;
                }
                animateTransform(240);
            }

            function setRotation(deg) {
                rotation = ((deg % 360) + 360) % 360;
                animateTransform(240);
            }

            function zoomAt(clientX, clientY, newScale, animate = false) {
                const rect = wrapper.getBoundingClientRect();
                const Pwx = clientX - rect.left;
                const Pwy = clientY - rect.top;
                const oldScale = scale;
                scale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, newScale));
                const ratio = scale / oldScale;

                // Center of canvas in wrapper coordinates
                const curCenterX = tx + (CANVAS_W / 2);
                const curCenterY = ty + (CANVAS_H / 2);

                const newCenterX = Pwx - (Pwx - curCenterX) * ratio;
                const newCenterY = Pwy - (Pwy - curCenterY) * ratio;

                const ntx = newCenterX - (CANVAS_W / 2);
                const nty = newCenterY - (CANVAS_H / 2);

                [tx, ty] = clampTranslate(ntx, nty, scale);
                if (animate) {
                    animateTransform(200);
                } else {
                    applyTransform();
                }
            }

            function zoomIn() {
                const rect = wrapper.getBoundingClientRect();
                zoomAt(rect.left + rect.width / 2, rect.top + rect.height / 2, scale + ZOOM_STEP, true);
            }

            function zoomOut() {
                const rect = wrapper.getBoundingClientRect();
                zoomAt(rect.left + rect.width / 2, rect.top + rect.height / 2, scale - ZOOM_STEP, true);
            }

            // ---- Gesture hint ----
            let hintTimer = null;
            function showHint() {
                if (!hint) return;
                hint.style.opacity = '1';
                clearTimeout(hintTimer);
                hintTimer = setTimeout(function () {
                    if (hint) hint.style.opacity = '0';
                }, 2000);
            }

            // ---- Mouse events ----
            function onMouseDown(e) {
                if (e.button !== 0) return;
                if (e.target.closest('.map-floating-controls')) return;
                isDragging = true;
                hasMoved = false;
                dragStartX = e.clientX;
                dragStartY = e.clientY;
                dragStartTx = tx;
                dragStartTy = ty;
                canvas.style.transition = '';
                wrapper.style.cursor = 'grabbing';
            }

            function onMouseMove(e) {
                if (!isDragging) return;
                const dx = e.clientX - dragStartX;
                const dy = e.clientY - dragStartY;
                if (Math.abs(dx) > 3 || Math.abs(dy) > 3) {
                    hasMoved = true;
                    [tx, ty] = clampTranslate(dragStartTx + dx, dragStartTy + dy, scale);
                    applyTransform();
                }
            }

            function onMouseUp() {
                if (isDragging) {
                    isDragging = false;
                    wrapper.style.cursor = 'grab';
                }
            }

            function onClickCapture(e) {
                if (hasMoved) {
                    e.stopPropagation();
                    e.preventDefault();
                    hasMoved = false;
                }
            }

            function onWheel(e) {
                e.preventDefault();
                canvas.style.transition = '';
                const delta = e.deltaY < 0 ? ZOOM_STEP : -ZOOM_STEP;
                zoomAt(e.clientX, e.clientY, scale + delta);
            }

            wrapper.addEventListener('mousedown', onMouseDown);
            document.addEventListener('mousemove', onMouseMove);
            document.addEventListener('mouseup', onMouseUp);
            wrapper.addEventListener('click', onClickCapture, true);
            wrapper.addEventListener('wheel', onWheel, { passive: false });

            // ---- Touch events (Pinch-to-Zoom & Pinch-to-Rotate) ----
            function getPinchAngle(touches) {
                const dx = touches[1].clientX - touches[0].clientX;
                const dy = touches[1].clientY - touches[0].clientY;
                return Math.atan2(dy, dx) * (180 / Math.PI);
            }

            function onTouchStart(e) {
                if (e.target.closest('.map-floating-controls')) return;
                canvas.style.transition = '';
                showHint();
                if (e.touches.length === 1) {
                    isDragging = true;
                    hasMoved = false;
                    dragStartX = e.touches[0].clientX;
                    dragStartY = e.touches[0].clientY;
                    dragStartTx = tx;
                    dragStartTy = ty;
                } else if (e.touches.length === 2) {
                    isDragging = false;
                    lastPinchDist = getPinchDist(e.touches);
                    lastPinchAngle = getPinchAngle(e.touches);
                }
            }

            function onTouchMove(e) {
                if (e.touches.length === 1 && isDragging) {
                    const dx = e.touches[0].clientX - dragStartX;
                    const dy = e.touches[0].clientY - dragStartY;
                    if (Math.abs(dx) > 4 || Math.abs(dy) > 4) {
                        hasMoved = true;
                        if (e.cancelable) e.preventDefault();
                        [tx, ty] = clampTranslate(dragStartTx + dx, dragStartTy + dy, scale);
                        applyTransform();
                    }
                } else if (e.touches.length === 2) {
                    if (e.cancelable) e.preventDefault();
                    hasMoved = true;
                    const dist = getPinchDist(e.touches);
                    const angle = getPinchAngle(e.touches);

                    // 1. Pinch zoom
                    if (lastPinchDist > 0) {
                        const ratio = dist / lastPinchDist;
                        const midX = (e.touches[0].clientX + e.touches[1].clientX) / 2;
                        const midY = (e.touches[0].clientY + e.touches[1].clientY) / 2;
                        zoomAt(midX, midY, scale * ratio);
                    }
                    lastPinchDist = dist;

                    // 2. Two-finger rotation
                    if (lastPinchAngle !== null) {
                        let dAngle = angle - lastPinchAngle;
                        if (dAngle > 180) dAngle -= 360;
                        if (dAngle < -180) dAngle += 360;

                        if (Math.abs(dAngle) < 30) {
                            rotation = (rotation + dAngle) % 360;
                            if (rotation < 0) rotation += 360;
                            applyTransform();
                        }
                    }
                    lastPinchAngle = angle;
                }
            }

            function onTouchEnd(e) {
                if (e.touches.length < 2) {
                    lastPinchDist = 0;
                    lastPinchAngle = null;
                }
                if (e.touches.length === 0) {
                    isDragging = false;
                }
            }

            wrapper.addEventListener('touchstart', onTouchStart, { passive: true });
            wrapper.addEventListener('touchmove', onTouchMove, { passive: false });
            wrapper.addEventListener('touchend', onTouchEnd, { passive: true });

            function getPinchDist(touches) {
                const dx = touches[0].clientX - touches[1].clientX;
                const dy = touches[0].clientY - touches[1].clientY;
                return Math.sqrt(dx * dx + dy * dy);
            }

            // Init: fit map to wrapper
            requestAnimationFrame(function () {
                fitView();
                if (hint) { hint.style.opacity = '0'; }
            });

            const onResize = function () { fitView(); };
            window.addEventListener('resize', onResize);

            function destroy() {
                wrapper.removeEventListener('mousedown', onMouseDown);
                document.removeEventListener('mousemove', onMouseMove);
                document.removeEventListener('mouseup', onMouseUp);
                wrapper.removeEventListener('click', onClickCapture, true);
                wrapper.removeEventListener('wheel', onWheel);
                wrapper.removeEventListener('touchstart', onTouchStart);
                wrapper.removeEventListener('touchmove', onTouchMove);
                wrapper.removeEventListener('touchend', onTouchEnd);
                window.removeEventListener('resize', onResize);
            }

            return {
                zoomIn,
                zoomOut,
                rotateLeft,
                rotateRight,
                rotateBy,
                resetRotation,
                setRotation,
                getRotation() { return rotation; },
                setBaseBearing,
                getBaseBearing,
                reset,
                fitView,
                destroy,
                exists() { return !!(wrapper && wrapper.isConnected); }
            };
        }

        // Instantiate controllers
        const campusPanZoom = createPanZoom(
            'campus-map-wrapper',
            'campus-map',
            'campus-zoom-level',
            'campus-gesture-hint'
        );

        const floorPanZoom = createPanZoom(
            'floor-map-wrapper',
            'floor-map',
            'floor-zoom-level',
            'floor-gesture-hint'
        );

        // Global placeholders for dynamically mounted pan-zoom controllers
        window.startCampusPanZoom = null;
        window.navInstructionPanZoom = null;

        // Expose reset helpers called by existing toolbar buttons
        function resetCampusMapPosition() { campusPanZoom.reset(); }
        function resetFloorMapPosition() { floorPanZoom.reset(); }
        function resetStartCampusMapPosition() { if (window.startCampusPanZoom) window.startCampusPanZoom.reset(); }
        function resetNavInstructionMapPosition() { if (window.navInstructionPanZoom) window.navInstructionPanZoom.reset(); }
        function rotateCampusMap(deg) { campusPanZoom.rotateBy(deg); }
        function rotateFloorMap(deg) { floorPanZoom.rotateBy(deg); }

        // Hook showView to auto-reset the correct map after the view is shown
        (function () {
            const _origShowView = showView;
            showView = function (id) {
                _origShowView(id);
                if (id === 'campus-view') {
                    requestAnimationFrame(function () { campusPanZoom.reset(); });
                } else if (id === 'floor-view') {
                    requestAnimationFrame(function () { floorPanZoom.reset(); });
                } else if (id === 'navigation-view') {
                    requestAnimationFrame(function () {
                        if (window.startCampusPanZoom) window.startCampusPanZoom.reset();
                        if (window.navInstructionPanZoom) window.navInstructionPanZoom.reset();
                    });
                }
            };
        })();

        /* =========================================================
           INTERACTION: DISMISS LABELS ON OUTSIDE TOUCH
           ========================================================= */

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.navigation-point') && !e.target.closest('.nav-route-marker') && !e.target.closest('.floor-point-container')) {
                document.querySelectorAll('.navigation-point.is-active, .nav-route-marker.is-active, .floor-point-container.is-active').forEach(function (el) {
                    el.classList.remove('is-active');
                });
            }
        });

        /* =========================================================
           TUTORIAL PENGGUNA SIBERMAP (MODERN STEP-BY-STEP)
           ========================================================= */
        const SIBERMAP_TUTORIAL_STEPS = [
            {
                step: 1,
                tag: 'Pencarian Lokasi',
                title: 'Cari Gedung atau Ruangan Tujuan',
                image: '{{ asset("Tutorial User/1.png") }}',
                caption: 'Ketik nama gedung/ruangan di kotak pencarian bagian atas untuk saran instan.',
                desc: 'Temukan lokasi tujuan Anda di lingkungan kampus UINSSC dengan cepat menggunakan fitur pencarian terintegrasi.',
                points: [
                    'Ketik nama gedung, fakultas, atau ruangan di kolom pencarian pada header atas.',
                    'Daftar hasil pencarian relevan akan langsung muncul secara otomatis di bawah kolom.',
                    'Klik tombol <strong>"Arahkan Navigasi ke Sini"</strong> untuk langsung membuat rute menuju lokasi tersebut.'
                ],
                tip: 'Anda juga bisa mengklik tombol <strong>"Lihat Denah"</strong> jika ingin meninjau denah lantai dan daftar ruangan terlebih dahulu.'
            },
            {
                step: 2,
                tag: 'Cek Posisi Awal',
                title: 'Deteksi Lokasi & Panduan Akses Kampus',
                image: '{{ asset("Tutorial User/2.png") }}',
                caption: 'SiberMap mendeteksi posisi Anda dan menyediakan rute luar kampus via Google Maps atau panduan kampus.',
                desc: 'Sistem dapat mengenali posisi Anda baik saat berada di luar kampus maupun di dalam area kampus UINSSC.',
                points: [
                    'Jika Anda terdeteksi berada di luar kampus, muncul opsi <strong>"Buka Rute di Google Maps"</strong> menuju gerbang kampus.',
                    'Klik <strong>"Gunakan Panduan Kampus SiberMap"</strong> untuk melanjutkan perencanaan navigasi di dalam kampus.',
                    'SiberMap menghubungkan perjalanan Anda secara mulus mulai dari luar hingga masuk ke gerbang kampus.'
                ],
                tip: 'Aktifkan izin GPS/Lokasi di peramban (browser) HP atau laptop Anda untuk akurasi posisi awal yang optimal.'
            },
            {
                step: 3,
                tag: 'Input Lokasi Awal',
                title: 'Tentukan Titik Awal (Manual / Klik Denah)',
                image: '{{ asset("Tutorial User/3.png") }}',
                caption: 'Pilih titik awal keberangkatan Anda melalui formulir gedung/ruangan atau klik langsung titik di peta denah.',
                desc: 'Tentukan dari mana Anda akan memulai perjalanan menuju ruangan atau gedung yang ingin dikunjungi.',
                points: [
                    'Pilih Gedung, Lantai, dan Ruangan awal Anda melalui form dropdown penentuan lokasi.',
                    'Atau klik langsung pada salah satu titik/marker di denah peta kampus untuk menetapkan titik awal.',
                    'Setelah titik awal dan tujuan terpilih, klik tombol hijau <strong>"Mulai Navigasi"</strong>.'
                ],
                tip: 'Jika Anda berada di area jalan/taman luar gedung, pilih titik gerbang atau persimpangan terdekat sebagai titik awal Anda.'
            },
            {
                step: 4,
                tag: 'Navigasi Outdoor',
                title: 'Ikuti Rute Jalur Outdoor & Titik Persimpangan',
                image: '{{ asset("Tutorial User/4.png") }}',
                caption: 'Garis rute biru aktif dan pin nomor persimpangan memandu rute jalan kaki luar ruangan.',
                desc: 'Peta luar ruangan menampilkan garis rute tercepat dengan nomor urut di setiap persimpangan jalan.',
                points: [
                    'Ikuti jalur garis biru beranimasi di peta outdoor yang menghubungkan lokasi Anda ke gedung tujuan.',
                    'Setiap persimpangan jalan diberi pin bernomor (1, 2, 3, dst.) sesuai urutan langkah perjalanan.',
                    'pada pin nomor persimpangan untuk membaca instruksi arah belok (lurus, belok kiri, belok kanan).'
                ],
                tip: 'Gunakan gestur cubit (pinch) pada HP atau scroll mouse di laptop untuk memperbesar dan memperkecil peta.'
            },
            {
                step: 5,
                tag: 'Panorama 360° Outdoor',
                title: 'Lihat Panorama 360° di Persimpangan Jalan',
                image: '{{ asset("Tutorial User/5.png") }}',
                caption: 'Foto 360° interaktif di persimpangan jalan outdoor untuk memastikan arah belokan Anda benar.',
                desc: 'Pastikan Anda tidak salah jalan dengan melihat foto panorama 360 derajat nyata di setiap persimpangan kampus.',
                points: [
                    'Klik pin persimpangan jalan atau ikon 360° pada rute yang Anda lalui.',
                    'Jendela visual foto 360° interaktif akan terbuka sesuai kondisi nyata di lapangan.',
                    'Geser layar ke segala arah (360°) untuk mengamati landmark seperti pohon, papan nama, atau pintu masuk.'
                ],
                tip: 'Fitur panorama 360° ini sangat berguna mengenali situasi sekeliling sebelum Anda melangkah lebih jauh.'
            },
            {
                step: 6,
                tag: 'Tiba di Gedung',
                title: 'Rincian Langkah & Masuk ke Navigasi Indoor',
                image: '{{ asset("Tutorial User/6.png") }}',
                caption: 'Panduan rute outdoor selesai, lanjutkan masuk ke dalam gedung untuk navigasi ruangan indoor.',
                desc: 'Setelah menyelesaikan perjalanan rute luar gedung dan tiba di pintu masuk, beralihlah ke navigasi denah dalam gedung.',
                points: [
                    'Lihat rincian jarak dan panduan belokan langkah demi langkah di panel navigasi samping.',
                    'Setelah tiba di depan gedung tujuan, klik tombol <strong>"Sudah Sampai di Gedung? Masuk & Navigasi ke Ruangan (Indoor)"</strong>.',
                    'Sistem akan otomatis mengalihkan tampilan ke denah lantai dalam gedung tujuan Anda.'
                ],
                tip: 'Panel navigasi samping juga menampilkan estimasi waktu tempuh jalan kaki santai hingga ke gedung.'
            },
            {
                step: 7,
                tag: 'Navigasi Indoor',
                title: 'Navigasi Denah Lantai Dalam Gedung (Indoor)',
                image: '{{ asset("Tutorial User/7.png") }}',
                caption: 'Denah interaktif lantai menampilkan jalur lorong, tangga/lift, dan posisi ruangan tujuan.',
                desc: 'Panduan navigasi berlanjut di dalam gedung hingga tepat di depan pintu ruangan yang Anda tuju.',
                points: [
                    'Denah lantai menampilkan lorong jalan, letak tangga penghubung lantai, lift, serta tata letak ruangan.',
                    'Garis rute indoor memandu Anda dari pintu masuk gedung menuju lantai dan ruangan tujuan yang tepat.',
                    'Gunakan tombol pemilih lantai (Lantai 1, Lantai 2, dst.) untuk melihat rute di lantai yang berbeda.'
                ],
                tip: 'Klik pada ruangan mana saja di denah lantai untuk melihat detail informasi nama dan kode ruangan.'
            },
            {
                step: 8,
                tag: 'Panorama 360° Indoor',
                title: 'Panorama 360° Indoor & Sampai di Tujuan',
                image: '{{ asset("Tutorial User/8.png") }}',
                caption: 'Verifikasi koridor dan interior ruangan tujuan dengan foto panorama 360° sebelum sampai.',
                desc: 'Pastikan ruangan tujuan Anda dengan melihat panorama 360° koridor dan bagian dalam ruangan.',
                points: [
                    'Klik ikon titik 360° di lorong atau di dalam ruangan pada denah lantai.',
                    'Tampilan foto panorama 360° nyata di dalam ruangan/koridor akan terbuka secara interaktif.',
                    'Selamat! Anda telah memahami seluruh fitur SiberMap UINSSC dan siap menjelajahi kampus dengan percaya diri!'
                ],
                tip: 'Klik tombol "Selesai & Coba Sekarang" untuk langsung mulai mencoba mencari ruangan favorit Anda!'
            }
        ];

        let currentTutorialStepIndex = 0;

        function openTutorial(stepIndex = 0) {
            currentTutorialStepIndex = Math.max(0, Math.min(stepIndex, SIBERMAP_TUTORIAL_STEPS.length - 1));
            renderTutorialTabs();
            renderTutorialStep(currentTutorialStepIndex);

            const overlay = document.getElementById('tutorial-overlay');
            if (overlay) {
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeTutorial() {
            const overlay = document.getElementById('tutorial-overlay');
            if (overlay) {
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        function renderTutorialTabs() {
            const tabsList = document.getElementById('tutorial-tabs-list');
            if (!tabsList) return;

            tabsList.innerHTML = SIBERMAP_TUTORIAL_STEPS.map((s, idx) => {
                const isActive = idx === currentTutorialStepIndex;
                const isCompleted = idx < currentTutorialStepIndex;
                const statusClass = isActive ? 'active' : (isCompleted ? 'completed' : '');
                return `
                    <button type="button" class="tutorial-tab-pill ${statusClass}" onclick="goToTutorialStep(${idx})">
                        <span>${isCompleted ? '✓' : (idx + 1)}</span>
                        <span>${s.tag}</span>
                    </button>
                `;
            }).join('');
        }

        function renderTutorialStep(index) {
            const step = SIBERMAP_TUTORIAL_STEPS[index];
            if (!step) return;

            // Update Progress Bar
            const total = SIBERMAP_TUTORIAL_STEPS.length;
            const progressPercent = ((index + 1) / total) * 100;
            const progressBar = document.getElementById('tutorial-progress-bar');
            if (progressBar) {
                progressBar.style.width = progressPercent + '%';
            }

            // Update Counter
            const counter = document.getElementById('tutorial-step-counter');
            if (counter) {
                counter.innerHTML = `Langkah <strong>${index + 1}</strong> dari <strong>${total}</strong>`;
            }

            // Update Navigation Buttons
            const prevBtn = document.getElementById('tut-prev-btn');
            const nextBtn = document.getElementById('tut-next-btn');

            if (prevBtn) {
                prevBtn.disabled = index === 0;
            }

            if (nextBtn) {
                if (index === total - 1) {
                    nextBtn.className = 'tut-btn tut-btn-finish';
                    nextBtn.innerHTML = 'Selesai &amp; Coba Sekarang 🎉';
                } else {
                    nextBtn.className = 'tut-btn tut-btn-primary';
                    nextBtn.innerHTML = 'Selanjutnya &rarr;';
                }
            }

            // Update Tabs Status
            renderTutorialTabs();

            // Render Card Body
            const bodyContent = document.getElementById('tutorial-body-content');
            if (bodyContent) {
                bodyContent.innerHTML = `
                    <div class="tutorial-step-card">
                        <!-- Left: Visual Screenshot -->
                        <div class="tutorial-image-container">
                            <div class="tutorial-image-tag">
                                <span>📸</span> ${step.tag}
                            </div>
                            <img src="${step.image}" alt="${step.title}" class="tutorial-img" onclick="window.open('${step.image}', '_blank')" title="Klik untuk melihat gambar ukuran penuh">
                            <div class="tutorial-image-caption">
                                ${step.caption}
                            </div>
                        </div>

                        <!-- Right: Action Instructions -->
                        <div class="tutorial-details-col">
                            <div class="tutorial-step-header">
                                <span class="tutorial-step-category">Langkah ${step.step} dari ${total} &bull; ${step.tag}</span>
                                <h4 class="tutorial-step-title">${step.title}</h4>
                                <p class="tutorial-step-desc">${step.desc}</p>
                            </div>

                            <ul class="tutorial-points-list">
                                ${step.points.map((p, i) => `
                                    <li class="tutorial-point-item">
                                        <span class="tutorial-point-number">${i + 1}</span>
                                        <div>${p}</div>
                                    </li>
                                `).join('')}
                            </ul>

                            <div class="tutorial-tip-box">
                                <div class="tutorial-tip-icon">💡</div>
                                <div class="tutorial-tip-text">
                                    <strong>Tips Penggunaan:</strong>
                                    ${step.tip}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

        function tutorialNext() {
            if (currentTutorialStepIndex < SIBERMAP_TUTORIAL_STEPS.length - 1) {
                currentTutorialStepIndex++;
                renderTutorialStep(currentTutorialStepIndex);
            } else {
                closeTutorial();
                const searchInput = document.getElementById('search-input');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }

        function tutorialPrev() {
            if (currentTutorialStepIndex > 0) {
                currentTutorialStepIndex--;
                renderTutorialStep(currentTutorialStepIndex);
            }
        }

        function goToTutorialStep(index) {
            if (index >= 0 && index < SIBERMAP_TUTORIAL_STEPS.length) {
                currentTutorialStepIndex = index;
                renderTutorialStep(currentTutorialStepIndex);
            }
        }

        // Keyboard & Backdrop support for Tutorial
        document.addEventListener('keydown', function (e) {
            const overlay = document.getElementById('tutorial-overlay');
            if (!overlay || !overlay.classList.contains('active')) return;

            if (e.key === 'Escape') {
                closeTutorial();
            } else if (e.key === 'ArrowRight') {
                tutorialNext();
            } else if (e.key === 'ArrowLeft') {
                tutorialPrev();
            }
        });

        /* =========================================================
           THEME TOGGLE (MODE CERAH & MALAM)
           ========================================================= */

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
            setTheme(nextTheme);
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            try {
                localStorage.setItem('sibermap-theme', theme);
            } catch (e) {
                console.warn('LocalStorage error:', e);
            }
            updateThemeUI(theme);
        }

        function updateThemeUI(theme) {
            const btn = document.getElementById('theme-toggle-btn');
            if (!btn) return;
            const icon = btn.querySelector('.theme-toggle-icon');
            const label = btn.querySelector('.theme-toggle-label');

            if (theme === 'dark') {
                if (icon) icon.textContent = '🌙';
                if (label) label.textContent = 'Mode Malam';
                btn.setAttribute('title', 'Beralih ke Mode Cerah');
            } else {
                if (icon) icon.textContent = '☀️';
                if (label) label.textContent = 'Mode Cerah';
                btn.setAttribute('title', 'Beralih ke Mode Malam');
            }
        }

        try {
            if (window.matchMedia) {
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
                    if (!localStorage.getItem('sibermap-theme')) {
                        setTheme(e.matches ? 'dark' : 'light');
                    }
                });
            }
        } catch (e) { }

        /* =========================================================
           INIT
           ========================================================= */

        document.addEventListener('DOMContentLoaded', function () {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            updateThemeUI(currentTheme);
            renderLocations();
        });

        /* =========================================================
           GLOBAL LOADER MANAGER (DENGAN ANIMASI BADGE BERDENYUT)
           ========================================================= */
        let globalLoaderTimer = null;
        let globalLoaderStartTime = 0;

        function showGlobalLoader(title, subtitle) {
            const loader = document.getElementById('global-loader') || document.getElementById('splash-screen');
            if (!loader) return;

            if (globalLoaderTimer) {
                clearTimeout(globalLoaderTimer);
                globalLoaderTimer = null;
            }

            const titleEl = document.getElementById('loader-title');
            const subEl = document.getElementById('loader-sub');

            if (titleEl) {
                titleEl.innerHTML = title || 'Siber<span>Map</span>';
            }
            if (subEl) {
                subEl.textContent = subtitle || 'Memproses navigasi...';
            }

            loader.classList.remove('loader-hidden');
            loader.classList.remove('splash-hidden');
            globalLoaderStartTime = Date.now();
        }

        function hideGlobalLoader(force = false) {
            const loader = document.getElementById('global-loader') || document.getElementById('splash-screen');
            if (!loader) return;

            const elapsed = Date.now() - globalLoaderStartTime;
            const minDisplay = 650; // Minimal 650ms agar animasi denyut terlihat anggun

            const executeHide = () => {
                loader.classList.add('loader-hidden');
                loader.classList.add('splash-hidden');
            };

            if (!force && elapsed < minDisplay) {
                if (globalLoaderTimer) clearTimeout(globalLoaderTimer);
                globalLoaderTimer = setTimeout(executeHide, minDisplay - elapsed);
            } else {
                executeHide();
            }
        }

        // Inisialisasi: Sembunyikan splash screen awal saat web pertama dimuat
        (function () {
            function hideInitialSplash() {
                setTimeout(function () {
                    hideGlobalLoader(true);
                }, 1100);
            }

            if (document.readyState === 'complete') {
                hideInitialSplash();
            } else {
                window.addEventListener('load', hideInitialSplash);
                setTimeout(hideInitialSplash, 3500);
            }
        })();
    </script>
</body>

</html>