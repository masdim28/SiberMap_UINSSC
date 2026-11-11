<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tambah Foto - Ruangan {{ $room->room_number }} - SiberMap UINSSC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Logo UINSSC White.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F4F6F4] text-gray-800 antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex relative overflow-x-hidden">

        {{-- SIDEBAR --}}
        @include('admin.partials.sidebar', ['active' => 'rooms'])

        <div class="flex-1 flex flex-col min-w-0">

            {{-- HEADER (Sage Green Theme) --}}
            <header class="bg-[#84A98C] text-white shadow-sm sticky top-0 z-30">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3.5 sm:py-4">
                    <div class="flex items-center justify-between gap-2 sm:gap-4">

                        {{-- Sisi Kiri: Menu & Judul --}}
                        <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                            <button id="sidebar-open-btn"
                                    @click="sidebarOpen = true"
                                    type="button"
                                    class="md:hidden shrink-0 inline-flex items-center justify-center p-2 rounded-xl bg-white/20 hover:bg-white/30 text-white transition border border-white/20 focus:outline-none"
                                    aria-label="Buka Menu"
                                    title="Buka Menu Navigasi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>

                            <div class="truncate">
                                <h1 class="text-base sm:text-2xl font-bold tracking-tight text-white leading-tight truncate">
                                    Tambah Foto Ruangan
                                </h1>
                                <p class="text-[11px] sm:text-xs text-[#E9F5EC] mt-0.5 truncate">
                                    Ruangan {{ $room->room_number }}{{ $room->name ? ' - ' . $room->name : '' }}
                                </p>
                            </div>
                        </div>

                        {{-- Sisi Kanan: Tombol Kembali --}}
                        <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                            <a href="{{ route('rooms.show', $room) }}"
                               class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-[#52796F] text-white rounded-xl text-xs font-semibold hover:bg-[#3E4E43] transition border border-white/10 shadow-xs"
                               title="Kembali ke Detail Ruangan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                <span>Kembali</span>
                            </a>
                        </div>

                    </div>
                </div>
            </header>

            {{-- MAIN CONTENT --}}
            <main class="max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-8 w-full flex-1">

                {{-- ERROR VALIDASI --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4 sm:p-5 mb-6 text-xs sm:text-sm">
                        <p class="font-bold mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Terdapat kesalahan pada pengisian form:</span>
                        </p>
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM CARD --}}
                <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 p-5 sm:p-7">

                    <form action="{{ route('rooms.images.store', $room) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-6">
                        @csrf

                        {{-- INPUT FILE FOTO --}}
                        <div>
                            <label for="image" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">
                                Foto Ruangan <span class="text-red-500">*</span>
                            </label>

                            <div class="relative border-2 border-dashed border-gray-300 hover:border-[#84A98C] rounded-2xl p-5 sm:p-8 text-center transition bg-gray-50/60 hover:bg-[#F4F6F4]">
                                <input type="file"
                                       id="image"
                                       name="image"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       required
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                                <div class="space-y-2 pointer-events-none">
                                    <div class="w-12 h-12 mx-auto rounded-full bg-[#E9F5EC] text-[#52796F] flex items-center justify-center shadow-xs">
                                        <svg class="w-6 h-6 text-[#52796F]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-xs sm:text-sm font-semibold text-gray-700">
                                        Pilih foto atau tarik ke sini
                                    </p>
                                    <p class="text-[11px] sm:text-xs text-gray-500">
                                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                    </p>
                                </div>
                            </div>

                            @error('image')
                                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PREVIEW CONTAINER --}}
                        <div id="preview-container" class="hidden">
                            <label class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">
                                Pratinjau Foto
                            </label>
                            <div class="p-3 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col items-center justify-center">
                                <img id="preview"
                                     src=""
                                     alt="Pratinjau foto"
                                     class="max-h-72 sm:max-h-96 w-auto rounded-xl object-contain shadow-xs">
                                <p id="preview-filename" class="text-[11px] text-gray-500 mt-2 font-mono truncate max-w-full"></p>
                            </div>
                        </div>

                        {{-- CAPTION INPUT --}}
                        <div>
                            <label for="caption" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-1.5">
                                Keterangan / Caption <span class="font-normal text-gray-400 text-xs">(opsional)</span>
                            </label>
                            <input type="text"
                                   id="caption"
                                   name="caption"
                                   value="{{ old('caption') }}"
                                   placeholder="Contoh: Tampak depan Ruang {{ $room->room_number }}"
                                   maxlength="255"
                                   class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-xs sm:text-sm focus:ring-2 focus:ring-[#84A98C]/30 focus:border-[#84A98C] transition">
                            @error('caption')
                                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2.5 sm:gap-3 pt-4 border-t border-gray-100">
                            <a href="{{ route('rooms.show', $room) }}"
                               class="w-full sm:w-auto px-4 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl text-xs sm:text-sm hover:bg-gray-200 transition text-center">
                                Batal
                            </a>
                            <button type="submit"
                                    class="w-full sm:w-auto px-5 py-2.5 bg-[#52796F] text-white font-semibold rounded-xl text-xs sm:text-sm hover:bg-[#3E4E43] transition shadow-xs flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span>Upload Foto</span>
                            </button>
                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

    {{-- SCRIPT PREVIEW --}}
    <script>
        const imageInput = document.getElementById('image');
        const previewContainer = document.getElementById('preview-container');
        const preview = document.getElementById('preview');
        const previewFilename = document.getElementById('preview-filename');

        imageInput?.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) {
                previewContainer.classList.add('hidden');
                preview.src = '';
                previewFilename.textContent = '';
                return;
            }

            previewFilename.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            const reader = new FileReader();
            reader.onload = function (event) {
                preview.src = event.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>

</html>