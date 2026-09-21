<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tambah Ruangan - SiberMap UINSSC
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>


<body class="bg-gray-100 min-h-screen">


    {{-- HEADER --}}
    <header class="bg-white border-b border-gray-200">

        <div class="max-w-4xl mx-auto px-6 py-5">

            <a
                href="{{ $selectedFloor
                    ? route('floors.show', $selectedFloor)
                    : route('rooms.index') }}"
                class="text-sm text-indigo-600 hover:text-indigo-800"
            >
                ← Kembali
            </a>


            <h1 class="mt-2 text-2xl font-bold text-gray-800">
                Tambah Ruangan
            </h1>


            <p class="text-sm text-gray-500 mt-1">
                Tambahkan ruangan ke dalam lantai gedung.
            </p>

        </div>

    </header>



    {{-- CONTENT --}}
    <main class="max-w-4xl mx-auto px-6 py-8">


        {{-- ERROR VALIDATION --}}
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
                action="{{ route('rooms.store') }}"
                method="POST"
            >

                @csrf



                {{-- LANTAI --}}
                <div class="mb-6">

                    <label
                        for="floor_id"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Lantai
                    </label>


                    <select
                        name="floor_id"
                        id="floor_id"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                        <option value="">
                            -- Pilih Lantai --
                        </option>


                        @foreach ($floors as $floor)

                            <option
                                value="{{ $floor->id }}"
                                {{ old('floor_id', $selectedFloor?->id) == $floor->id ? 'selected' : '' }}
                            >

                                {{ $floor->building->name }}

                                @if($floor->building->code)

                                    ({{ $floor->building->code }})

                                @endif

                                — {{ $floor->name }}

                            </option>

                        @endforeach

                    </select>


                    @error('floor_id')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                {{-- NOMOR RUANGAN --}}
                <div class="mb-6">

                    <label
                        for="room_number"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Nomor Ruangan
                    </label>


                    <input
                        type="text"
                        name="room_number"
                        id="room_number"
                        value="{{ old('room_number') }}"
                        required
                        placeholder="Contoh: 101"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >


                    <p class="mt-1 text-xs text-gray-500">
                        Masukkan nomor ruangan sesuai penamaan gedung.
                    </p>


                    @error('room_number')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                {{-- NAMA RUANGAN --}}
                <div class="mb-6">

                    <label
                        for="name"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Nama Ruangan
                    </label>


                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Ruang Rapat"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >


                    @error('name')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                {{-- DESKRIPSI --}}
                <div class="mb-6">

                    <label
                        for="description"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Deskripsi
                    </label>


                    <textarea
                        name="description"
                        id="description"
                        rows="4"
                        placeholder="Deskripsi ruangan..."
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('description') }}</textarea>


                    @error('description')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                {{-- KAPASITAS --}}
                <div class="mb-6">

                    <label
                        for="capacity"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Kapasitas
                    </label>


                    <input
                        type="number"
                        name="capacity"
                        id="capacity"
                        value="{{ old('capacity') }}"
                        min="0"
                        placeholder="Contoh: 40"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >


                    @error('capacity')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                {{-- FASILITAS --}}
                <div class="mb-6">

                    <label
                        for="facilities"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Fasilitas
                    </label>


                    <textarea
                        name="facilities"
                        id="facilities"
                        rows="3"
                        placeholder="Contoh: AC, Proyektor, Meja, Kursi"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >{{ old('facilities') }}</textarea>


                    @error('facilities')

                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>



                {{-- POSISI AWAL --}}
                <div class="mb-6">

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        Posisi Awal Pada Denah
                    </h3>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">


                        {{-- X --}}
                        <div>

                            <label
                                for="position_x"
                                class="block text-xs text-gray-500 mb-1"
                            >
                                Posisi X
                            </label>


                            <input
                                type="number"
                                name="position_x"
                                id="position_x"
                                value="{{ old('position_x', 50) }}"
                                min="0"
                                step="0.01"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>



                        {{-- Y --}}
                        <div>

                            <label
                                for="position_y"
                                class="block text-xs text-gray-500 mb-1"
                            >
                                Posisi Y
                            </label>


                            <input
                                type="number"
                                name="position_y"
                                id="position_y"
                                value="{{ old('position_y', 50) }}"
                                min="0"
                                step="0.01"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>

                    </div>

                </div>



                {{-- UKURAN AWAL --}}
                <div class="mb-6">

                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        Ukuran Awal Pada Denah
                    </h3>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">


                        {{-- WIDTH --}}
                        <div>

                            <label
                                for="width"
                                class="block text-xs text-gray-500 mb-1"
                            >
                                Lebar
                            </label>


                            <input
                                type="number"
                                name="width"
                                id="width"
                                value="{{ old('width', 120) }}"
                                min="50"
                                step="0.01"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>



                        {{-- HEIGHT --}}
                        <div>

                            <label
                                for="height"
                                class="block text-xs text-gray-500 mb-1"
                            >
                                Tinggi
                            </label>


                            <input
                                type="number"
                                name="height"
                                id="height"
                                value="{{ old('height', 80) }}"
                                min="50"
                                step="0.01"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                        </div>

                    </div>

                </div>



                {{-- STATUS --}}
                <div class="mb-6">

                    <label class="flex items-center gap-3 cursor-pointer">

                        <input
                            type="checkbox"
                            name="status"
                            value="1"
                            checked
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >

                        <span class="text-sm font-semibold text-gray-700">
                            Ruangan aktif
                        </span>

                    </label>

                </div>



                {{-- INFO --}}
                <div class="mb-6 bg-indigo-50 border border-indigo-100 rounded-lg p-4">

                    <div class="flex gap-3">

                        <div class="text-xl">
                            💡
                        </div>


                        <div>

                            <p class="font-semibold text-indigo-800">
                                Denah Interaktif
                            </p>


                            <p class="text-sm text-indigo-700 mt-1">
                                Setelah ruangan disimpan, ruangan akan muncul
                                pada denah lantai. Posisi dan ukurannya nanti
                                dapat diatur dengan drag dan resize.
                            </p>

                        </div>

                    </div>

                </div>



                {{-- BUTTON --}}
                <div class="flex items-center justify-end gap-3">


                    <a
                        href="{{ $selectedFloor
                            ? route('floors.show', $selectedFloor)
                            : route('rooms.index') }}"
                        class="px-5 py-3 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition"
                    >
                        Batal
                    </a>


                    <button
                        type="submit"
                        class="px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition"
                    >
                        Simpan Ruangan
                    </button>

                </div>


            </form>

        </div>

    </main>

</body>

</html>