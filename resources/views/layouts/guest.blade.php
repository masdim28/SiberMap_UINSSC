<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SiberMap') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <!-- Background Gradasi Hijau Sage ke Kuning / Emerald -->
        <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-br from-emerald-900 via-teal-800 to-amber-600/80 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
            
            <!-- Ornamen Dekoratif / Glow Effect Khas UIN Siber -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-amber-400/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Mengapus Logo Laravel bawaan, langsung menampilkan $slot -->
            {{ $slot }}

            <!-- Footer Hak Cipta -->
            <footer class="mt-8 text-center text-xs text-emerald-200/70 z-10 font-medium">
                Hak Cipta &copy; 2026 <strong>PUSTIKOM UIN Siber Syekh Nurjati Cirebon</strong>
            </footer>
        </div>
    </body>
</html>