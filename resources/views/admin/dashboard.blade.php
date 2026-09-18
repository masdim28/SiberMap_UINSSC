<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">

            <!-- LOGO -->
            <div class="px-6 py-6 border-b border-gray-200">

                <h1 class="text-xl font-bold text-green-600">
                    SiberMap
                </h1>

                <p class="text-xs text-gray-500 mt-1">
                    UINSSC
                </p>

                <p class="text-xs text-gray-400 mt-2">
                    Admin Panel
                </p>

            </div>


            <!-- MENU -->
            <nav class="flex-1 px-4 py-6">

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          bg-green-50 text-green-600 font-semibold mb-2">

                    <span>📊</span>

                    <span>
                        Dashboard
                    </span>

                </a>


                <!-- Lokasi Kampus -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          text-gray-600 hover:bg-gray-100 mb-2">

                    <span>📍</span>

                    <span>
                        Lokasi Kampus
                    </span>

                </a>


                <!-- Gedung -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          text-gray-600 hover:bg-gray-100 mb-2">

                    <span>🏢</span>

                    <span>
                        Gedung
                    </span>

                </a>


                <!-- Lantai -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          text-gray-600 hover:bg-gray-100 mb-2">

                    <span>🏬</span>

                    <span>
                        Lantai
                    </span>

                </a>


                <!-- Ruangan -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          text-gray-600 hover:bg-gray-100 mb-2">

                    <span>🚪</span>

                    <span>
                        Ruangan
                    </span>

                </a>


                <!-- Media -->
                <a href="#"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg
                          text-gray-600 hover:bg-gray-100 mb-2">

                    <span>🖼️</span>

                    <span>
                        Media
                    </span>

                </a>

            </nav>


            <!-- LOGOUT -->
            <div class="px-4 py-5 border-t border-gray-200">

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3
                               rounded-lg text-red-500
                               hover:bg-red-50">

                        <span>🚪</span>

                        <span>
                            Logout
                        </span>

                    </button>

                </form>

            </div>

        </aside>



        <!-- MAIN CONTENT -->
        <main class="flex-1">

            <!-- TOPBAR -->
            <header class="bg-white border-b border-gray-200">

                <div class="px-8 py-5 flex items-center justify-between">

                    <div>

                        <h2 class="text-2xl font-bold text-gray-800">
                            Dashboard Admin
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Kelola data SiberMap UINSSC
                        </p>

                    </div>


                    <!-- ADMIN -->
                    <div class="flex items-center gap-3">

                        <div class="text-right">

                            <p class="text-sm font-semibold text-gray-700">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="text-xs text-gray-500">
                                Administrator
                            </p>

                        </div>

                        <div
                            class="w-10 h-10 rounded-full
                                   bg-green-100 flex items-center
                                   justify-center text-green-600
                                   font-bold">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </header>



            <!-- CONTENT -->
            <section class="p-8">

                <!-- WELCOME -->
                <div class="bg-white rounded-xl border border-gray-200 p-6 mb-8">

                    <h3 class="text-lg font-bold text-gray-800">
                        Selamat datang, {{ auth()->user()->name }} 👋
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Selamat datang di Dashboard Admin SiberMap UINSSC.
                        Dari halaman ini admin dapat mengelola lokasi kampus,
                        gedung, lantai, ruangan, dan media.
                    </p>

                </div>



                <!-- STATISTICS -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">


                    <!-- LOKASI -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-gray-500">
                                    Lokasi Kampus
                                </p>

                                <p class="text-3xl font-bold text-gray-800 mt-2">
                                    0
                                </p>

                            </div>

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-green-100 flex items-center
                                       justify-center text-2xl">

                                📍

                            </div>

                        </div>

                    </div>



                    <!-- GEDUNG -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-gray-500">
                                    Gedung
                                </p>

                                <p class="text-3xl font-bold text-gray-800 mt-2">
                                    0
                                </p>

                            </div>

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-blue-100 flex items-center
                                       justify-center text-2xl">

                                🏢

                            </div>

                        </div>

                    </div>



                    <!-- LANTAI -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-gray-500">
                                    Lantai
                                </p>

                                <p class="text-3xl font-bold text-gray-800 mt-2">
                                    0
                                </p>

                            </div>

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-purple-100 flex items-center
                                       justify-center text-2xl">

                                🏬

                            </div>

                        </div>

                    </div>



                    <!-- RUANGAN -->
                    <div class="bg-white rounded-xl border border-gray-200 p-6">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm text-gray-500">
                                    Ruangan
                                </p>

                                <p class="text-3xl font-bold text-gray-800 mt-2">
                                    0
                                </p>

                            </div>

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-orange-100 flex items-center
                                       justify-center text-2xl">

                                🚪

                            </div>

                        </div>

                    </div>

                </div>



                <!-- QUICK ACTION -->
                <div class="mt-8">

                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        Aksi Cepat
                    </h3>


                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">


                        <!-- TAMBAH LOKASI -->
                        <a href="{{ route('locations.index') }}">
                           class="bg-white border border-gray-200
                                  rounded-xl p-6
                                  hover:shadow-md transition">

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-green-100 flex items-center
                                       justify-center text-2xl mb-4">

                                📍

                            </div>

                            <h4 class="font-bold text-gray-800">
                                Tambah Lokasi Kampus
                            </h4>

                            <p class="text-sm text-gray-500 mt-2">
                                Tambahkan lokasi kampus baru
                                menggunakan Google Maps.
                            </p>

                        </a>



                        <!-- KELOLA GEDUNG -->
                        <a href="#"
                           class="bg-white border border-gray-200
                                  rounded-xl p-6
                                  hover:shadow-md transition">

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-blue-100 flex items-center
                                       justify-center text-2xl mb-4">

                                🏢

                            </div>

                            <h4 class="font-bold text-gray-800">
                                Kelola Gedung
                            </h4>

                            <p class="text-sm text-gray-500 mt-2">
                                Tambah dan kelola gedung
                                pada setiap lokasi kampus.
                            </p>

                        </a>



                        <!-- KELOLA RUANGAN -->
                        <a href="#"
                           class="bg-white border border-gray-200
                                  rounded-xl p-6
                                  hover:shadow-md transition">

                            <div
                                class="w-12 h-12 rounded-xl
                                       bg-orange-100 flex items-center
                                       justify-center text-2xl mb-4">

                                🚪

                            </div>

                            <h4 class="font-bold text-gray-800">
                                Kelola Ruangan
                            </h4>

                            <p class="text-sm text-gray-500 mt-2">
                                Kelola ruangan pada setiap lantai
                                gedung.
                            </p>

                        </a>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>
</html>