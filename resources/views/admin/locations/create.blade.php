<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Lokasi Kampus - SiberMap UINSSC</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />

    <style>
        #map {
            height: 450px;
            width: 100%;
            border-radius: 12px;
            z-index: 1;
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="min-h-screen">

        <!-- Header -->
        <header class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-6 py-4">

                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        Tambah Lokasi Kampus
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Tambahkan lokasi kampus baru ke SiberMap UINSSC
                    </p>
                </div>

            </div>
        </header>


        <!-- Main -->
        <main class="max-w-7xl mx-auto px-6 py-8">

            <form
                action="{{ route('locations.store') }}"
                method="POST"
            >

                @csrf


                <!-- Error -->
                @if($errors->any())

                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg">

                        <ul class="list-disc list-inside text-sm">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <!-- Card -->
                <div class="bg-white rounded-xl shadow-sm border overflow-hidden">

                    <div class="p-6">

                        <!-- Nama -->
                        <div class="mb-6">

                            <label
                                for="name"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Nama Lokasi Kampus
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Kampus 1 UINSSC"
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >

                        </div>


                        <!-- Deskripsi -->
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
                                placeholder="Masukkan deskripsi lokasi kampus..."
                                class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                            >{{ old('description') }}</textarea>

                        </div>


                        <!-- Map -->
                        <div class="mb-6">

                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Pilih Titik Lokasi Kampus
                            </label>

                            <p class="text-sm text-gray-500 mb-3">
                                Klik pada peta untuk menentukan titik lokasi kampus.
                                Latitude dan longitude akan terisi otomatis.
                            </p>


                            <div id="map"></div>

                        </div>


                        <!-- Koordinat -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <!-- Latitude -->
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
                                    class="w-full bg-gray-100 border-gray-300 rounded-lg"
                                    readonly
                                    required
                                >

                            </div>


                            <!-- Longitude -->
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
                                    class="w-full bg-gray-100 border-gray-300 rounded-lg"
                                    readonly
                                    required
                                >

                            </div>

                        </div>


                        <!-- Radius -->
                        <div class="mb-6">

                            <label
                                for="radius"
                                class="block text-sm font-semibold text-gray-700 mb-2"
                            >
                                Radius Wilayah Kampus
                            </label>

                            <div class="flex items-center gap-3">

                                <input
                                    type="number"
                                    name="radius"
                                    id="radius"
                                    value="{{ old('radius', 300) }}"
                                    min="1"
                                    max="10000"
                                    class="w-full md:w-64 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >

                                <span class="text-gray-600">
                                    meter
                                </span>

                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                Radius digunakan untuk menentukan apakah pengguna
                                sudah berada di wilayah kampus.
                            </p>

                        </div>


                        <!-- Status -->
                        <div class="mb-6">

                            <label class="inline-flex items-center">

                                <input
                                    type="checkbox"
                                    name="status"
                                    value="1"
                                    {{ old('status', true) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                >

                                <span class="ml-2 text-sm text-gray-700">
                                    Lokasi kampus aktif
                                </span>

                            </label>

                        </div>


                        <!-- Buttons -->
                        <div class="flex items-center justify-end gap-3 pt-4 border-t">

                            <a
                                href="{{ route('locations.index') }}"
                                class="px-5 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 transition"
                            >
                                Simpan Lokasi Kampus
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </main>

    </div>


    <!-- Leaflet JS -->
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>


    <script>

        // Posisi awal peta
        // Cirebon sebagai titik awal tampilan
        const initialLatitude = -6.7320;
        const initialLongitude = 108.5523;
        const initialZoom = 14;


        // Membuat peta
        const map = L.map('map').setView(
            [initialLatitude, initialLongitude],
            initialZoom
        );


        // OpenStreetMap
        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        // Marker
        let marker = null;


        // Circle radius
        let radiusCircle = null;


        // Klik pada peta
        map.on('click', function(e) {

            const latitude = e.latlng.lat;
            const longitude = e.latlng.lng;


            // Masukkan latitude
            document.getElementById('latitude').value =
                latitude.toFixed(7);


            // Masukkan longitude
            document.getElementById('longitude').value =
                longitude.toFixed(7);


            // Hapus marker lama
            if (marker !== null) {

                map.removeLayer(marker);

            }


            // Buat marker baru
            marker = L.marker([
                latitude,
                longitude
            ]).addTo(map);


            marker.bindPopup(
                '<b>Lokasi Kampus</b><br>' +
                'Lat: ' + latitude.toFixed(7) + '<br>' +
                'Lng: ' + longitude.toFixed(7)
            ).openPopup();


            // Update radius
            updateRadius();

        });


        // Ketika radius berubah
        document.getElementById('radius').addEventListener(
            'input',
            updateRadius
        );


        function updateRadius() {

            const latitude =
                document.getElementById('latitude').value;

            const longitude =
                document.getElementById('longitude').value;

            const radius =
                document.getElementById('radius').value;


            // Belum memilih lokasi
            if (!latitude || !longitude) {

                return;

            }


            // Hapus circle lama
            if (radiusCircle !== null) {

                map.removeLayer(radiusCircle);

            }


            // Buat circle baru
            radiusCircle = L.circle(
                [
                    parseFloat(latitude),
                    parseFloat(longitude)
                ],
                {
                    radius: parseFloat(radius),
                    fillOpacity: 0.15
                }
            ).addTo(map);

        }

    </script>

</body>
</html>