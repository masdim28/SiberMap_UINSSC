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
        Edit Lokasi - {{ $location->name }} - SiberMap UINSSC
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- LEAFLET --}}
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

</head>


<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto px-6 py-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

            <div>

                <a
                    href="{{ route('locations.show', $location) }}"
                    class="text-sm text-indigo-600 hover:text-indigo-800"
                >
                    ← Kembali ke Detail Lokasi
                </a>

                <h1 class="text-3xl font-bold text-gray-800 mt-2">
                    Edit Lokasi Kampus
                </h1>

                <p class="text-gray-500 mt-1">
                    Ubah informasi lokasi kampus.
                </p>

            </div>

            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center px-4 py-3 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-300"
            >
                Dashboard
            </a>

        </div>


        {{-- ERROR VALIDASI --}}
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


        {{-- FORM --}}
        <form
            action="{{ route('locations.update', $location) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            {{-- INFORMASI DASAR --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Informasi Lokasi
                </h2>


                <div class="space-y-5">

                    {{-- NAMA --}}
                    <div>

                        <label
                            for="name"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Nama Lokasi Kampus
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $location->name) }}"
                            required
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >

                    </div>


                    {{-- DESKRIPSI --}}
                    <div>

                        <label
                            for="description"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            Deskripsi
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        >{{ old('description', $location->description) }}</textarea>

                    </div>

                </div>

            </div>


            {{-- PETA --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                <h2 class="text-xl font-bold text-gray-800 mb-2">
                    Titik Lokasi Kampus
                </h2>

                <p class="text-sm text-gray-500 mb-5">
                    Klik pada peta untuk mengubah titik lokasi kampus.
                </p>


                <div
                    id="map"
                    class="w-full rounded-xl border border-gray-300"
                    style="height: 450px;"
                ></div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">

                    {{-- LATITUDE --}}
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
                            value="{{ old('latitude', $location->latitude) }}"
                            required
                            class="w-full rounded-lg border-gray-300 bg-gray-50"
                        >

                    </div>


                    {{-- LONGITUDE --}}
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
                            value="{{ old('longitude', $location->longitude) }}"
                            required
                            class="w-full rounded-lg border-gray-300 bg-gray-50"
                        >

                    </div>

                </div>

            </div>


            {{-- RADIUS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                <h2 class="text-xl font-bold text-gray-800 mb-5">
                    Radius Wilayah Kampus
                </h2>

                <div class="max-w-md">

                    <label
                        for="radius"
                        class="block text-sm font-semibold text-gray-700 mb-2"
                    >
                        Radius (meter)
                    </label>

                    <input
                        type="number"
                        id="radius"
                        name="radius"
                        min="1"
                        value="{{ old('radius', $location->radius) }}"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <p class="text-sm text-gray-500 mt-2">
                        Radius digunakan untuk menentukan apakah user berada di wilayah kampus.
                    </p>

                </div>

            </div>


            {{-- STATUS --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                <label class="flex items-center gap-3">

                    <input
                        type="checkbox"
                        name="status"
                        value="1"
                        {{ old('status', $location->status) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="text-sm font-semibold text-gray-700">
                        Lokasi kampus aktif
                    </span>

                </label>

            </div>


            {{-- BUTTON --}}
            <div class="flex flex-col sm:flex-row justify-end gap-3">

                <a
                    href="{{ route('locations.show', $location) }}"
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


    {{-- LEAFLET --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    <script>

        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const radiusInput = document.getElementById('radius');


        const initialLatitude =
            parseFloat(latitudeInput.value) || -6.7320;

        const initialLongitude =
            parseFloat(longitudeInput.value) || 108.5523;

        const initialRadius =
            parseInt(radiusInput.value) || 300;


        const map = L.map('map').setView(
            [
                initialLatitude,
                initialLongitude
            ],
            17
        );


        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution:
                    '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        let marker = L.marker([
            initialLatitude,
            initialLongitude
        ]).addTo(map);


        let circle = L.circle(
            [
                initialLatitude,
                initialLongitude
            ],
            {
                radius: initialRadius,
                color: '#4f46e5',
                fillColor: '#6366f1',
                fillOpacity: 0.15
            }
        ).addTo(map);


        function updateLocation(lat, lng)
        {
            latitudeInput.value = lat.toFixed(7);
            longitudeInput.value = lng.toFixed(7);

            marker.setLatLng([
                lat,
                lng
            ]);

            circle.setLatLng([
                lat,
                lng
            ]);
        }


        map.on('click', function(e)
        {
            updateLocation(
                e.latlng.lat,
                e.latlng.lng
            );
        });


        latitudeInput.addEventListener(
            'change',
            updateFromInput
        );

        longitudeInput.addEventListener(
            'change',
            updateFromInput
        );


        radiusInput.addEventListener(
            'input',
            function()
            {
                const radius =
                    parseInt(this.value) || 0;

                circle.setRadius(radius);
            }
        );


        function updateFromInput()
        {
            const lat =
                parseFloat(latitudeInput.value);

            const lng =
                parseFloat(longitudeInput.value);

            if (
                Number.isNaN(lat) ||
                Number.isNaN(lng)
            ) {
                return;
            }

            marker.setLatLng([
                lat,
                lng
            ]);

            circle.setLatLng([
                lat,
                lng
            ]);

            map.setView([
                lat,
                lng
            ]);
        }

    </script>

</body>

</html>