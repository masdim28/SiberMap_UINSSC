@php
    $currentRoute = request()->route() ? request()->route()->getName() : '';
    $activeMenu = $active ?? '';

    if (!$activeMenu) {
        if (request()->routeIs('admin.dashboard')) {
            $activeMenu = 'dashboard';
        } elseif (request()->routeIs('locations.*')) {
            $activeMenu = 'locations';
        } elseif (request()->routeIs('buildings.*')) {
            $activeMenu = 'buildings';
        }
    }
@endphp

<!-- BACKDROP OVERLAY PETI SIDEBAR (MOBILE ONLY) -->
<div id="sidebar-backdrop"
     x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 md:hidden"
     style="display: none;">
</div>

<!-- SPACER DESKTOP (Menjaga layout flow agar konten utama tidak tertimpa sidebar yang terkunci/fixed) -->
<div class="hidden md:block w-64 shrink-0" aria-hidden="true"></div>

<!-- SIDEBAR PETI (Sage Green Darker Theme, Drawer Responsif di Mobile, Terkunci/Fixed di Desktop) -->
<aside id="admin-sidebar"
       :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 h-screen bg-[#2D3B32] text-white flex flex-col shadow-2xl md:shadow-xl transition-transform duration-300 ease-in-out -translate-x-full md:translate-x-0 shrink-0">

    <!-- LOGO & BRANDING + TOMBOL TUTUP PETI -->
    <div class="px-6 py-5 border-b border-[#3E4E43] flex items-center justify-between shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/Logo UINSSC White.png') }}" alt="Logo UIN SSC" class="w-10 h-10 object-contain bg-white/10 p-1 rounded-lg">
            <div>
                <h1 class="text-lg font-bold tracking-wide text-white leading-none">
                    SiberMap
                </h1>
                <p class="text-xs text-[#A3B18A] mt-1 font-medium">
                    UINSSC Admin Panel
                </p>
            </div>
        </a>

        <!-- Tombol Tutup Peti (Mobile Only) -->
        <button id="sidebar-close-btn"
                @click="sidebarOpen = false"
                type="button"
                class="md:hidden p-2 rounded-xl text-white/70 hover:text-white hover:bg-white/10 transition focus:outline-none"
                aria-label="Tutup Peti Menu"
                title="Tutup Peti Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- PETI STATUS BAR (KHUSUS MOBILE) -->
    <div class="md:hidden px-6 py-2.5 bg-[#233027] border-b border-[#3E4E43] flex items-center justify-between text-xs text-[#CAD2C5] shrink-0">
        <span>📦 Peti Menu Navigasi</span>
        <span class="text-[10px] bg-[#52796F] text-white px-2 py-0.5 rounded-full font-semibold">Tersedia</span>
    </div>

    <!-- MENU NAVIGASI UTAMA -->
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto overscroll-contain">

        <!-- 1. Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium {{ $activeMenu === 'dashboard' ? 'bg-[#52796F] text-white shadow-sm' : 'text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white' }}">
            <span class="text-lg">📊</span>
            <span>Dashboard</span>
        </a>

        <!-- 2. Lokasi Kampus -->
        <a href="{{ route('locations.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium {{ $activeMenu === 'locations' ? 'bg-[#52796F] text-white shadow-sm' : 'text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white' }}">
            <span class="text-lg">📍</span>
            <span>Lokasi Kampus</span>
        </a>

        <!-- 3. Gedung (Daftar Semua Gedung) -->
        <a href="{{ route('buildings.index') }}"
           class="flex items-center justify-between px-4 py-3 rounded-xl transition font-medium group {{ $activeMenu === 'buildings' ? 'bg-[#52796F] text-white shadow-sm' : 'text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white' }}"
           title="Daftar Seluruh Gedung">
            <div class="flex items-center gap-3">
                <span class="text-lg">🏢</span>
                <span>Gedung</span>
            </div>
            @if(isset($navBuildingsCount) && $navBuildingsCount > 0)
                <span class="text-xs bg-white/10 px-2 py-0.5 rounded-md text-white/80 group-hover:bg-[#52796F]">
                    {{ $navBuildingsCount }}
                </span>
            @endif
        </a>

        <div class="pt-4 pb-2">
            <p class="px-4 text-[11px] font-semibold text-[#84A98C] uppercase tracking-wider">
                Akses Publik
            </p>
        </div>

        <!-- 4. Lihat Peta Publik -->
        <a href="{{ url('/') }}"
           target="_blank"
           class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white transition">
            <span class="text-lg">🌐</span>
            <span>Lihat Web SiberMap</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="px-4 py-4 border-t border-[#3E4E43] shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 hover:text-red-200 transition font-medium">
                <span class="text-lg">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

<!-- SCRIPT PENDUKUNG PETI MOBILE (FALLBACK JAVASCRIPT NATIVE) -->
<script>
    (function () {
        function initPetiSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const openBtns = document.querySelectorAll('#sidebar-open-btn, .btn-open-sidebar');
            const closeBtn = document.getElementById('sidebar-close-btn');
            const backdrop = document.getElementById('sidebar-backdrop');

            function openPeti() {
                if (sidebar) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                }
                if (backdrop) {
                    backdrop.style.display = 'block';
                }
            }

            function closePeti() {
                if (sidebar) {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                }
                if (backdrop) {
                    backdrop.style.display = 'none';
                }
            }

            openBtns.forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    openPeti();
                });
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    closePeti();
                });
            }

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    closePeti();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closePeti();
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPetiSidebar);
        } else {
            initPetiSidebar();
        }
    })();
</script>
