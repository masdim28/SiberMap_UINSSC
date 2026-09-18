<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Gedung - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white border-b">

        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex items-center justify-between">

                <div>

                    <h1 class="text-2xl font-bold text-gray-800">
                        Tambah Gedung
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Tambahkan gedung ke lokasi kampus
                    </p>

                </div>

                <a
                    href="{{ $selectedLocation
                        ? route('locations.show', $selectedLocation)
                        : route('locations.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition"
                >
                    ← Kembali
                </a>

            </div>

        </div>

    </header>


    {{-- MAIN --}}
    <main class="max-w-5xl mx-auto px-6 py-8">

        {{-- ERROR --}}
        @if($errors->any())

            <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-lg">

                <p class="font-bold mb-2">
                    Terdapat kesalahan:
                </p>

                <ul class="list-disc list-inside text-sm">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- FORM --}}
        <form
            action="{{ route('buildings.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">


                {{-- INFORMASI DASAR --}}
                <div class="p-6 border-b">

                    <h2 class="text-lg font-bold text-gray-800">
                        Informasi Gedung
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Masukkan informasi dasar gedung.
                    </p>

                </div>


                <div class="p-6">


                    {{-- LOKASI KAMPUS --}}
                    <div class="mb-6">

                        <label
                            for="location_id"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Lokasi Kampus
                        </label>

                        <select
                            name="location_id"
                            id="location_id"
                            class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >

                            <option value="">
                                -- Pilih Lokasi Kampus --
                            </option>

                            @foreach($locations as $location)

                                <option
                                    value="{{ $location->id }}"
                                    {{ old('location_id', $selectedLocation?->id) == $location->id ? 'selected' : '' }}
                                >
                                    {{ $location->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- NAMA + KODE --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">


                        <div>

                            <label
                                for="name"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Nama Gedung
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Gedung Rektorat"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >

                        </div>


                        <div>

                            <label
                                for="code"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Kode Gedung
                            </label>

                            <input
                                type="text"
                                name="code"
                                id="code"
                                value="{{ old('code') }}"
                                placeholder="Contoh: RKT"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>


                    </div>


                    {{-- DESKRIPSI --}}
                    <div class="mb-6">

                        <label
                            for="description"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Deskripsi Gedung
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            placeholder="Masukkan deskripsi gedung..."
                            class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('description') }}</textarea>

                    </div>


                    {{-- FOTO GEDUNG --}}
                    <div class="mb-6">

                        <label
                            for="image"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Foto Gedung
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full border border-gray-300 rounded-lg p-2 bg-white"
                        >

                        <p class="text-xs text-gray-500 mt-2">
                            Format: JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
                        </p>

                    </div>


                    {{-- PANORAMA --}}
                    <div class="mb-6">

                        <label
                            for="panorama"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Panorama 360 Gedung
                            <span class="font-normal text-gray-500">
                                (Opsional)
                            </span>
                        </label>

                        <input
                            type="file"
                            name="panorama"
                            id="panorama"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full border border-gray-300 rounded-lg p-2 bg-white"
                        >

                        <p class="text-xs text-gray-500 mt-2">
                            Upload gambar panorama/equirectangular jika tersedia.
                            Maksimal 15 MB.
                        </p>

                    </div>


                </div>


                {{-- KOORDINAT --}}
                <div class="p-6 border-t border-b bg-gray-50">

                    <h2 class="text-lg font-bold text-gray-800">
                        Koordinat Gedung
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-6">
                        Koordinat bersifat opsional. Untuk tahap awal,
                        posisi gedung pada denah akan menggunakan posisi X dan Y.
                    </p>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                        <div>

                            <label
                                for="latitude"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Latitude
                            </label>

                            <input
                                type="text"
                                name="latitude"
                                id="latitude"
                                value="{{ old('latitude') }}"
                                placeholder="-6.7320000"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>


                        <div>

                            <label
                                for="longitude"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Longitude
                            </label>

                            <input
                                type="text"
                                name="longitude"
                                id="longitude"
                                value="{{ old('longitude') }}"
                                placeholder="108.5523000"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>


                    </div>

                </div>


                {{-- POSISI DENAH --}}
                <div class="p-6 border-b">

                    <h2 class="text-lg font-bold text-gray-800">
                        Posisi Gedung pada Denah
                    </h2>

                    <p class="text-sm text-gray-500 mt-1 mb-6">
                        Nilai ini digunakan untuk menentukan posisi dan ukuran
                        kotak gedung pada denah kampus.
                    </p>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">


                        {{-- X --}}
                        <div>

                            <label
                                for="position_x"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Posisi X
                            </label>

                            <input
                                type="number"
                                name="position_x"
                                id="position_x"
                                value="{{ old('position_x', 50) }}"
                                min="0"
                                step="1"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>


                        {{-- Y --}}
                        <div>

                            <label
                                for="position_y"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Posisi Y
                            </label>

                            <input
                                type="number"
                                name="position_y"
                                id="position_y"
                                value="{{ old('position_y', 50) }}"
                                min="0"
                                step="1"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>


                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                        {{-- WIDTH --}}
                        <div>

                            <label
                                for="width"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Lebar Gedung
                            </label>

                            <div class="flex items-center gap-3">

                                <input
                                    type="number"
                                    name="width"
                                    id="width"
                                    value="{{ old('width', 150) }}"
                                    min="50"
                                    step="1"
                                    class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                <span class="text-sm text-gray-500">
                                    px
                                </span>

                            </div>

                        </div>


                        {{-- HEIGHT --}}
                        <div>

                            <label
                                for="height"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Tinggi Gedung
                            </label>

                            <div class="flex items-center gap-3">

                                <input
                                    type="number"
                                    name="height"
                                    id="height"
                                    value="{{ old('height', 100) }}"
                                    min="50"
                                    step="1"
                                    class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                                >

                                <span class="text-sm text-gray-500">
                                    px
                                </span>

                            </div>

                        </div>


                    </div>

                </div>


                {{-- STATUS --}}
                <div class="p-6 border-b">

                    <label class="inline-flex items-center">

                        <input
                            type="checkbox"
                            name="status"
                            value="1"
                            {{ old('status', true) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >

                        <span class="ml-2 text-sm text-gray-700">
                            Gedung aktif
                        </span>

                    </label>

                </div>


                {{-- BUTTON --}}
                <div class="p-6 flex items-center justify-end gap-3">

                    <a
                        href="{{ $selectedLocation
                            ? route('locations.show', $selectedLocation)
                            : route('locations.index') }}"
                        class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition"
                    >
                        Simpan Gedung
                    </button>

                </div>


            </div>

        </form>

    </main>

</div>

</body>
</html>