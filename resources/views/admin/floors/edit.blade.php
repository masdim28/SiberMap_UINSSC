<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lantai - SiberMap UINSSC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-5">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Edit Lantai
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $floor->building->name }}
                    </p>
                </div>

                <a
                    href="{{ route('buildings.show', $floor->building) }}"
                    class="inline-flex items-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition"
                >
                    ← Kembali
                </a>
            </div>
        </div>
    </header>

    {{-- CONTENT --}}
    <main class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">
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

            <div class="bg-white shadow-sm rounded-xl p-6">

                <form
                    action="{{ route('floors.update', $floor) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    >
                    @csrf
                    @method('PUT')

                    {{-- Gedung --}}
                    <div class="mb-5">
                        <label
                            for="building_id"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Gedung
                        </label>

                        <select
                            id="building_id"
                            name="building_id"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                        >
                            @foreach ($buildings as $building)
                                <option
                                    value="{{ $building->id }}"
                                    {{ old('building_id', $floor->building_id) == $building->id ? 'selected' : '' }}
                                >
                                    {{ $building->name }}

                                    @if ($building->location)
                                        — {{ $building->location->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        @error('building_id')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Nomor Lantai --}}
                    <div class="mb-5">
                        <label
                            for="floor_number"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Nomor Lantai
                        </label>

                        <input
                            type="number"
                            id="floor_number"
                            name="floor_number"
                            min="1"
                            max="100"
                            required
                            value="{{ old('floor_number', $floor->floor_number) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            placeholder="Contoh: 1"
                        >

                        @error('floor_number')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Nama Lantai --}}
                    <div class="mb-6">
                        <label
                            for="name"
                            class="block text-sm font-medium text-gray-700 mb-2"
                        >
                            Nama Lantai
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            required
                            value="{{ old('name', $floor->name) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500"
                            placeholder="Contoh: Lantai 1"
                        >

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Panorama 360° Lantai --}}
                    <div class="mb-6">

                        <label
                            for="panorama"
                            class="mb-2 block text-sm font-medium text-gray-700"
                        >
                            Panorama 360° Lantai
                        </label>

                        @if ($floor->panorama)
                            <div class="mb-4 rounded-xl border border-gray-200 bg-gray-50 p-4">

                                <p class="mb-3 text-sm font-medium text-gray-700">
                                    Panorama saat ini
                                </p>

                                <div class="overflow-hidden rounded-lg bg-gray-900">
                                    <img
                                        src="{{ asset('storage/' . $floor->panorama) }}"
                                        alt="Panorama {{ $floor->name }}"
                                        class="h-64 w-full object-contain"
                                    >
                                </div>

                                <p class="mt-2 text-xs text-gray-500">
                                    Upload panorama baru jika ingin mengganti panorama ini.
                                </p>

                            </div>
                        @else
                            <div class="mb-4 rounded-lg border border-dashed border-gray-300 bg-gray-50 p-5 text-center">

                                <p class="text-sm text-gray-500">
                                    Belum ada panorama 360° untuk lantai ini.
                                </p>

                            </div>
                        @endif


                        <input
                            type="file"
                            id="panorama"
                            name="panorama"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            class="block w-full rounded-lg border border-gray-300 bg-white text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-green-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-green-700"
                        >

                        <p class="mt-2 text-xs text-gray-500">
                            Format: JPG, JPEG, PNG, atau WEBP. Maksimal 20 MB.
                        </p>

                        @error('panorama')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- Tombol --}}
                    <div class="flex items-center justify-end gap-3">

                        <a
                            href="{{ route('buildings.show', $floor->building) }}"
                            class="rounded-lg bg-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-300 transition"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700 transition"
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