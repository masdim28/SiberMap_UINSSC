<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SiberMap UINSSC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans">

    <div class="min-h-screen flex">

        <!-- SIDEBAR (Sage Green Darker Theme) -->
        <aside class="w-64 bg-[#2D3B32] text-white flex flex-col shadow-xl">

            <!-- LOGO & BRANDING -->
            <div class="px-6 py-6 border-b border-[#3E4E43] flex items-center gap-3">
                <!-- Logo UIN SSC -->
                <img src="{{ asset('images/Logo UINSSC White.png') }}" alt="Logo UIN SSC" class="w-10 h-10 object-contain bg-white/10 p-1 rounded-lg">
                
                <div>
                    <h1 class="text-lg font-bold tracking-wide text-white leading-none">
                        SiberMap
                    </h1>
                    <p class="text-xs text-[#A3B18A] mt-1 font-medium">
                        UINSSC Admin Panel
                    </p>
                </div>
            </div>

            <!-- MENU NAVIGASI -->
            <nav class="flex-1 px-4 py-6 space-y-1">

                <!-- Dashboard (Active) -->
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#52796F] text-white font-medium shadow-sm transition">
                    <span class="text-lg">📊</span>
                    <span>Dashboard</span>
                </a>

                <!-- Lokasi Kampus -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white transition">
                    <span class="text-lg">📍</span>
                    <span>Lokasi Kampus</span>
                </a>

                <!-- Gedung -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white transition">
                    <span class="text-lg">🏢</span>
                    <span>Gedung</span>
                </a>

                <!-- Lantai -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white transition">
                    <span class="text-lg">🏬</span>
                    <span>Lantai</span>
                </a>

                <!-- Ruangan -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white transition">
                    <span class="text-lg">🚪</span>
                    <span>Ruangan</span>
                </a>

                <!-- Media -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#CAD2C5] hover:bg-[#3E4E43] hover:text-white transition">
                    <span class="text-lg">🖼️</span>
                    <span>Media</span>
                </a>

            </nav>

            <!-- LOGOUT -->
            <div class="px-4 py-5 border-t border-[#3E4E43]">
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

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col">

            <!-- TOPBAR (Sage Green Header) -->
            <header class="bg-[#84A98C] text-white shadow-md">
                <div class="px-8 py-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight">
                            Dashboard Admin
                        </h2>
                        <p class="text-sm text-[#E9F5EC] mt-0.5">
                            Kelola data pemetaan SiberMap UINSSC
                        </p>
                    </div>

                    <!-- PROFILE ADMIN -->
                    <div class="flex items-center gap-3 bg-[#52796F] px-4 py-2 rounded-full border border-white/20 shadow-sm">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-white leading-tight">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-xs text-[#E9F5EC]">
                                Administrator
                            </p>
                        </div>

                        <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center text-white font-bold border border-white/30">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT BODY -->
            <section class="p-8 flex-1">

                <!-- WELCOME BANNER -->
                <div class="bg-gradient-to-r from-[#84A98C] to-[#52796F] rounded-2xl p-6 mb-8 text-white shadow-sm">
                    <h3 class="text-xl font-bold">
                        Selamat datang kembali, {{ auth()->user()->name }} 👋
                    </h3>
                    <p class="text-sm text-[#E9F5EC] mt-1 max-w-2xl">
                        Selamat datang di Dashboard Admin SiberMap UINSSC. Dari halaman ini Anda dapat mengelola lokasi kampus, gedung, lantai, ruangan, serta media visual secara terstruktur.
                    </p>
                </div>

                <!-- STATISTICS GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

                    <!-- LOKASI -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Lokasi Kampus
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    0
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center text-2xl">
                                📍
                            </div>
                        </div>
                    </div>

                    <!-- GEDUNG -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Gedung
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    0
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">
                                🏢
                            </div>
                        </div>
                    </div>

                    <!-- LANTAI -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Lantai
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    0
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl">
                                🏬
                            </div>
                        </div>
                    </div>

                    <!-- RUANGAN -->
                    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Ruangan
                                </p>
                                <p class="text-3xl font-extrabold text-[#2D3B32] mt-2">
                                    0
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                                🚪
                            </div>
                        </div>
                    </div>

                </div>

                <!-- QUICK ACTIONS -->
                <div class="mt-8">
                    <h3 class="text-lg font-bold text-[#2D3B32] mb-4">
                        Aksi Cepat
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <!-- TAMBAH LOKASI -->
                        <a href="{{ route('locations.index') }}"
                           class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#84A98C] transition group">
                            <div class="w-12 h-12 rounded-xl bg-[#E9F5EC] text-[#52796F] flex items-center justify-center text-2xl mb-4 group-hover:scale-105 transition">
                                📍
                            </div>
                            <h4 class="font-bold text-gray-800 group-hover:text-[#52796F] transition">
                                Tambah Lokasi Kampus
                            </h4>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Tambahkan lokasi kampus baru menggunakan titik kordinat Google Maps.
                            </p>
                        </a>

                        <!-- KELOLA GEDUNG -->
                        <a href="#"
                           class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#84A98C] transition group">
                            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-105 transition">
                                🏢
                            </div>
                            <h4 class="font-bold text-gray-800 group-hover:text-[#52796F] transition">
                                Kelola Gedung
                            </h4>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Tambah dan kelola daftar gedung pada setiap area lokasi kampus.
                            </p>
                        </a>

                        <!-- KELOLA RUANGAN -->
                        <a href="#"
                           class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#84A98C] transition group">
                            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mb-4 group-hover:scale-105 transition">
                                🚪
                            </div>
                            <h4 class="font-bold text-gray-800 group-hover:text-[#52796F] transition">
                                Kelola Ruangan
                            </h4>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Atur dan petakan ruangan pada setiap lantai gedung secara rinci.
                            </p>
                        </a>

                    </div>
                </div>

            </section>

        </main>

    </div>

</body>
</html>