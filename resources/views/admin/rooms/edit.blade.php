<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ruangan</title>

    <!-- Load Tailwind CSS / Vite Bawaan Laravel -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Header Custom (Ganti x-slot name="header") -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Edit Ruangan
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $room->room_number }} - {{ $room->name }}
                    </p>
                </div>

                <a
                    href="{{ route('rooms.show', $room) }}"
                    class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700"
                >
                    ← Kembali
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4">
                    <div class="font-semibold text-red-700 mb-2">
                        Terdapat kesalahan:
                    </div>

                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- Informasi Lokasi --}}
            <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">
                    Lokasi Ruangan
                </h3>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <p class="text-xs text-gray-500">
                            Kampus
                        </p>
                        <p class="font-medium text-gray-800">
                            {{ $room->floor->building->location->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">
                            Gedung
                        </p>
                        <p class="font-medium text-gray-800">
                            {{ $room->floor->building->name ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">
                            Lantai
                        </p>
                        <p class="font-medium text-gray-800">
                            {{ $room->floor->name ?? 'Lantai ' . $room->floor->floor_number }}
                        </p>
                    </div>
                </div>
            </div>


            {{-- Form Edit --}}
            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="mb-6 text-lg font-semibold text-gray-800">
                    Informasi Ruangan
                </h3>

                <form
                    action="{{ route('rooms.update', $room) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    {{-- Nomor Ruangan --}}
                    <div class="mb-5">
                        <label
                            for="room_number"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Nomor Ruangan
                        </label>

                        <input
                            type="text"
                            id="room_number"
                            name="room_number"
                            value="{{ old('room_number', $room->room_number) }}"
                            required
                            maxlength="100"
                            placeholder="Contoh: 101"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                        @error('room_number')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Nama Ruangan --}}
                    <div class="mb-5">
                        <label
                            for="name"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Nama Ruangan
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $room->name) }}"
                            required
                            maxlength="255"
                            placeholder="Contoh: Ruang Administrasi"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-5">
                        <label
                            for="description"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Deskripsi
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Masukkan deskripsi ruangan"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >{{ old('description', $room->description) }}</textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Kapasitas --}}
                    <div class="mb-5">
                        <label
                            for="capacity"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Kapasitas
                        </label>

                        <input
                            type="number"
                            id="capacity"
                            name="capacity"
                            value="{{ old('capacity', $room->capacity) }}"
                            min="0"
                            max="100000"
                            placeholder="Contoh: 30"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >

                        @error('capacity')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Fasilitas --}}
                    <div class="mb-5">
                        <label
                            for="facilities"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Fasilitas
                        </label>

                        <textarea
                            id="facilities"
                            name="facilities"
                            rows="3"
                            placeholder="Contoh: Meja, Kursi, AC, Proyektor"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >{{ old('facilities', $room->facilities) }}</textarea>

                        <p class="mt-1 text-xs text-gray-500">
                            Pisahkan fasilitas menggunakan koma.
                        </p>

                        @error('facilities')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="mb-6">
                        <label
                            for="status"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Status Ruangan
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >
                            <option
                                value="1"
                                {{ old('status', $room->status) ? 'selected' : '' }}
                            >
                                Aktif
                            </option>

                            <option
                                value="0"
                                {{ !old('status', $room->status) ? 'selected' : '' }}
                            >
                                Tidak Aktif
                            </option>
                        </select>

                        @error('status')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center justify-end gap-3">
                        <a
                            href="{{ route('rooms.show', $room) }}"
                            class="rounded-lg bg-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-300"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

</body>
</html>