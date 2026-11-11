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
        <span>Menu Navigasi</span>
        <span class="text-[10px] bg-[#52796F] text-white px-2 py-0.5 rounded-full font-semibold">Tersedia</span>
    </div>

    <!-- MENU NAVIGASI UTAMA -->
    <nav class="flex-1 px-4 py-5 space-y-1 overflow-y-auto overscroll-contain">

        <!-- 1. Dashboard -->
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium {{ $activeMenu === 'dashboard' ? 'bg-[#52796F] text-white shadow-sm' : 'text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
            <span>Dashboard</span>
        </a>

        <!-- 2. Lokasi Kampus -->
        <a href="{{ route('locations.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium {{ $activeMenu === 'locations' ? 'bg-[#52796F] text-white shadow-sm' : 'text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
            <span>Lokasi Kampus</span>
        </a>

        <!-- 3. Gedung (Daftar Semua Gedung) -->
        <a href="{{ route('buildings.index') }}"
           class="flex items-center justify-between px-4 py-3 rounded-xl transition font-medium group {{ $activeMenu === 'buildings' ? 'bg-[#52796F] text-white shadow-sm' : 'text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white' }}"
           title="Daftar Seluruh Gedung">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" /></svg>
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
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5a17.92 17.92 0 0 1-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" /></svg>
            <span>Lihat Web SiberMap</span>
        </a>

    </nav>

    <!-- LOGOUT -->
    <div class="px-4 py-4 border-t border-[#3E4E43] shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 hover:text-red-200 transition font-medium">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" /></svg>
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
