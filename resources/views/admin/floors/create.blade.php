<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tambah Lantai - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-6 py-5">

            <a
                href="{{ $selectedBuilding
                    ? route('buildings.show', $selectedBuilding)
                    : route('floors.index') }}"
                class="text-sm text-indigo-600 hover:text-indigo-800"
            >
                ← Kembali
            </a>

            <h1 class="mt-2 text-2xl font-bold text-gray-800">
                Tambah Lantai
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Tambahkan lantai baru ke dalam gedung.
            </p>

        </div>
    </header>


    {{-- CONTENT --}}
    <main class="max-w-4xl mx-auto px-6 py-8">

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())

            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-5">

                <h3 class="font-bold text-red-800 mb-2">
                    Terdapat kesalahan:
                </h3>

                <ul class="list-disc list-inside text-sm text-red-700 space-y-1">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- FORM --}}
        <div class="bg-white rounded-xl shadow-sm p-6">

            <form
                action="{{ route('floors.store') }}"
                method="POST"
            >

                @csrf


                {{-- GEDUNG --}}
                <div class="mb-6">

                    <label
                        for="building_id"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Gedung
                    </label>

                    <select
                        name="building_id"
                        id="building_id"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            -- Pilih Gedung --
                        </option>

                        @foreach ($buildings as $building)

                            <option
                                value="{{ $building->id }}"
                                {{ old('building_id', $selectedBuilding?->id) == $building->id ? 'selected' : '' }}
                            >

                                {{ $building->name }}

                                @if($building->code)
                                    ({{ $building->code }})
                                @endif

                                — {{ $building->location->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('building_id')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- NOMOR LANTAI --}}
                <div class="mb-6">

                    <label
                        for="floor_number"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Nomor Lantai
                    </label>

                    <input
                        type="number"
                        name="floor_number"
                        id="floor_number"
                        value="{{ old('floor_number') }}"
                        min="1"
                        max="100"
                        required
                        placeholder="Contoh: 1"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <p class="mt-1 text-xs text-gray-500">
                        Gunakan angka 1 untuk lantai pertama, 2 untuk lantai kedua, dan seterusnya.
                    </p>

                    @error('floor_number')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- NAMA LANTAI --}}
                <div class="mb-6">

                    <label
                        for="name"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Nama Lantai
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Contoh: Lantai 1"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('name')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- INFO --}}
                <div class="mb-6 bg-indigo-50 border border-indigo-100 rounded-lg p-4">

                    <div class="flex gap-3">

                        <div class="text-xl">
                            💡
                        </div>

                        <div>

                            <p class="font-semibold text-indigo-800">
                                Langkah berikutnya
                            </p>

                            <p class="text-sm text-indigo-700 mt-1">
                                Setelah lantai disimpan, Anda dapat membuat
                                denah lantai dan menambahkan ruangan secara
                                interaktif.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- BUTTON --}}
                <div class="flex items-center justify-end gap-3">

                    <a
                        href="{{ $selectedBuilding
                            ? route('buildings.show', $selectedBuilding)
                            : route('floors.index') }}"
                        class="px-5 py-3 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition"
                    >
                        Simpan Lantai
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>