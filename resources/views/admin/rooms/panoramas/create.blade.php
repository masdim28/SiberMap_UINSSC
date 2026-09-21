<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tambah Panorama 360° - {{ $room->room_number }}
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>


<body class="bg-gray-100 min-h-screen">


<div class="max-w-4xl mx-auto px-6 py-8">


    {{-- HEADER --}}

    <div class="mb-8">

        <a
            href="{{ route('rooms.show', $room) }}"
            class="text-sm text-indigo-600 hover:text-indigo-800"
        >
            ← Kembali ke Detail Ruangan
        </a>

        <h1 class="text-3xl font-bold text-gray-800 mt-3">
            Tambah Panorama 360°
        </h1>

        <p class="text-gray-500 mt-1">
            {{ $room->room_number }}

            @if($room->name)
                - {{ $room->name }}
            @endif
        </p>

    </div>


    {{-- INFO --}}

    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6">

        <h2 class="font-bold text-blue-800">
            Tentang Panorama 360°
        </h2>

        <p class="text-sm text-blue-700 mt-2 leading-relaxed">

            Upload foto panorama 360° dalam bentuk gambar
            equirectangular. Foto seperti ini biasanya memiliki
            perbandingan ukuran sekitar 2:1, misalnya
            6000 × 3000 piksel.

        </p>

    </div>


    {{-- FORM --}}

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">


        <form
            action="{{ route('rooms.panoramas.store', $room) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- PANORAMA --}}

            <div class="mb-6">

                <label
                    for="panorama"
                    class="block text-sm font-semibold text-gray-700 mb-2"
                >
                    File Panorama 360°
                </label>


                <input
                    type="file"
                    id="panorama"
                    name="panorama"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                    class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                >


                <p class="text-xs text-gray-500 mt-2">

                    Format JPG, JPEG, PNG, atau WEBP.
                    Maksimal 20 MB.

                </p>


                @error('panorama')

                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- PREVIEW --}}

            <div
                id="preview-container"
                class="hidden mb-6"
            >

                <p class="text-sm font-semibold text-gray-700 mb-2">
                    Preview Panorama
                </p>


                <div class="bg-gray-900 rounded-xl overflow-hidden">

                    <img
                        id="preview"
                        src=""
                        alt="Preview panorama"
                        class="w-full max-h-96 object-contain"
                    >

                </div>


                <p
                    id="image-size"
                    class="text-xs text-gray-500 mt-2"
                ></p>

            </div>


            {{-- TITLE --}}

            <div class="mb-6">

                <label
                    for="title"
                    class="block text-sm font-semibold text-gray-700 mb-2"
                >
                    Judul Panorama
                    <span class="font-normal text-gray-400">
                        (opsional)
                    </span>
                </label>


                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Contoh: Panorama Ruang 101"
                    maxlength="255"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >


                @error('title')

                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- DESCRIPTION --}}

            <div class="mb-6">

                <label
                    for="description"
                    class="block text-sm font-semibold text-gray-700 mb-2"
                >
                    Deskripsi
                    <span class="font-normal text-gray-400">
                        (opsional)
                    </span>
                </label>


                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Deskripsi panorama..."
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >{{ old('description') }}</textarea>


                @error('description')

                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            {{-- BUTTON --}}

            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('rooms.show', $room) }}"
                    class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="px-5 py-3 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700"
                >
                    Upload Panorama
                </button>

            </div>

        </form>

    </div>

</div>


{{-- PREVIEW SCRIPT --}}

<script>

    const panoramaInput =
        document.getElementById('panorama');

    const previewContainer =
        document.getElementById('preview-container');

    const preview =
        document.getElementById('preview');

    const imageSize =
        document.getElementById('image-size');


    panoramaInput.addEventListener(
        'change',
        function () {

            const file = this.files[0];


            if (!file) {

                previewContainer.classList.add('hidden');

                preview.src = '';

                imageSize.textContent = '';

                return;
            }


            const reader =
                new FileReader();


            reader.onload =
                function (event) {

                    preview.src =
                        event.target.result;

                    previewContainer.classList.remove(
                        'hidden'
                    );


                    const image =
                        new Image();


                    image.onload =
                        function () {

                            imageSize.textContent =
                                `Ukuran gambar: ${this.width} × ${this.height} piksel`;

                        };


                    image.src =
                        event.target.result;

                };


            reader.readAsDataURL(file);

        }
    );

</script>


</body>

</html>