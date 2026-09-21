<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        Edit Gedung - {{ $building->name }} - SiberMap UINSSC
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-8">


    {{-- HEADER --}}

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>

            <a
                href="{{ route('buildings.show', $building) }}"
                class="text-sm text-indigo-600 hover:text-indigo-800"
            >
                ← Kembali ke Detail Gedung
            </a>

            <h1 class="text-3xl font-bold text-gray-800 mt-2">
                Edit Gedung
            </h1>

            <p class="text-gray-500 mt-1">
                Ubah informasi Gedung {{ $building->name }}.
            </p>

        </div>


        <a
            href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center px-4 py-3 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-300"
        >
            Dashboard
        </a>

    </div>


    {{-- ERROR --}}

    @if($errors->any())

        <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-5 mb-6">

            <p class="font-bold mb-2">
                Terdapat kesalahan:
            </p>

            <ul class="list-disc pl-5 space-y-1">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('buildings.update', $building) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        @method('PUT')


        {{-- INFORMASI GEDUNG --}}

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Informasi Gedung
            </h2>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                {{-- LOKASI KAMPUS --}}

                <div class="md:col-span-2">

                    <label
                        for="location_id"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Lokasi Kampus
                    </label>

                    <select
                        id="location_id"
                        name="location_id"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        @foreach($locations as $location)

                            <option
                                value="{{ $location->id }}"
                                {{ old('location_id', $building->location_id) == $location->id ? 'selected' : '' }}
                            >
                                {{ $location->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- NAMA --}}

                <div>

                    <label
                        for="name"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Nama Gedung
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $building->name) }}"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- KODE --}}

                <div>

                    <label
                        for="code"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Kode Gedung
                    </label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code', $building->code) }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>


                {{-- DESKRIPSI --}}

                <div class="md:col-span-2">

                    <label
                        for="description"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Deskripsi Gedung
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('description', $building->description) }}</textarea>

                </div>

            </div>

        </div>


        {{-- KOORDINAT --}}

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                Koordinat Gedung
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Koordinat ini dapat digunakan untuk menentukan posisi gedung secara geografis.
            </p>


            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                <div>

                    <label
                        for="latitude"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Latitude
                    </label>

                    <input
                        type="number"
                        step="any"
                        id="latitude"
                        name="latitude"
                        value="{{ old('latitude', $building->latitude) }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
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
                        type="number"
                        step="any"
                        id="longitude"
                        name="longitude"
                        value="{{ old('longitude', $building->longitude) }}"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                </div>

            </div>

        </div>


        {{-- FOTO GEDUNG --}}

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                Foto Gedung
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Upload foto baru jika ingin mengganti foto gedung.
            </p>


            @if($building->image)

                <div class="mb-5">

                    <p class="text-sm font-semibold text-gray-700 mb-2">
                        Foto Saat Ini
                    </p>

                    <img
                        src="{{ asset('storage/' . $building->image) }}"
                        alt="{{ $building->name }}"
                        class="w-full max-w-md h-64 object-cover rounded-xl border"
                    >

                </div>

            @endif


            <label
                for="image"
                class="block text-sm font-semibold text-gray-700 mb-2"
            >
                Ganti Foto Gedung
            </label>

            <input
                type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-gray-600"
            >

            <p class="text-xs text-gray-500 mt-2">
                JPG, JPEG, PNG, WEBP. Maksimal 5 MB.
            </p>

        </div>


        {{-- PANORAMA GEDUNG --}}

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <h2 class="text-xl font-bold text-gray-800 mb-2">
                Panorama Gedung
            </h2>

            <p class="text-sm text-gray-500 mb-5">
                Upload panorama equirectangular jika tersedia.
            </p>


            @if($building->panorama)

                <div class="mb-5">

                    <p class="text-sm font-semibold text-gray-700 mb-2">
                        Panorama Saat Ini
                    </p>

                    <img
                        src="{{ asset('storage/' . $building->panorama) }}"
                        alt="Panorama {{ $building->name }}"
                        class="w-full max-w-2xl h-64 object-cover rounded-xl border"
                    >

                </div>

            @endif


            <label
                for="panorama"
                class="block text-sm font-semibold text-gray-700 mb-2"
            >
                Ganti Panorama
            </label>

            <input
                type="file"
                id="panorama"
                name="panorama"
                accept="image/jpeg,image/png,image/webp"
                class="block w-full text-sm text-gray-600"
            >

            <p class="text-xs text-gray-500 mt-2">
                JPG, JPEG, PNG, WEBP. Maksimal 20 MB.
            </p>

        </div>


        {{-- STATUS --}}

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

            <label class="flex items-center gap-3">

                <input
                    type="checkbox"
                    name="status"
                    value="1"
                    {{ old('status', $building->status) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                >

                <span class="text-sm font-semibold text-gray-700">
                    Gedung aktif
                </span>

            </label>

        </div>


        {{-- BUTTON --}}

        <div class="flex flex-col sm:flex-row justify-end gap-3">

            <a
                href="{{ route('buildings.show', $building) }}"
                class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold text-center hover:bg-gray-300"
            >
                Batal
            </a>

            <button
                type="submit"
                class="px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

</body>
</html>