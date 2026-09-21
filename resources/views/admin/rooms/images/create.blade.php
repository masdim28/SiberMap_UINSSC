<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Tambah Foto - {{ $room->room_number }}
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
            Tambah Foto Ruangan
        </h1>

        <p class="text-gray-500 mt-1">
            {{ $room->room_number }}
            @if($room->name)
                - {{ $room->name }}
            @endif
        </p>

    </div>


    {{-- FORM --}}

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">


        <form
            action="{{ route('rooms.images.store', $room) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            {{-- FOTO --}}

            <div class="mb-6">

                <label
                    for="image"
                    class="block text-sm font-semibold text-gray-700 mb-2"
                >
                    Foto Ruangan
                </label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                    class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                >

                <p class="text-xs text-gray-500 mt-2">
                    Format: JPG, JPEG, PNG, atau WEBP.
                    Maksimal 5 MB.
                </p>

                @error('image')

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
                    Preview
                </p>

                <img
                    id="preview"
                    src=""
                    alt="Preview foto"
                    class="w-full max-h-96 object-contain rounded-lg border border-gray-200 bg-gray-50"
                >

            </div>


            {{-- CAPTION --}}

            <div class="mb-6">

                <label
                    for="caption"
                    class="block text-sm font-semibold text-gray-700 mb-2"
                >
                    Caption
                    <span class="font-normal text-gray-400">
                        (opsional)
                    </span>
                </label>

                <input
                    type="text"
                    id="caption"
                    name="caption"
                    value="{{ old('caption') }}"
                    placeholder="Contoh: Tampak depan Ruang 101"
                    maxlength="255"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >

                @error('caption')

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
                    Upload Foto
                </button>

            </div>

        </form>

    </div>

</div>


{{-- PREVIEW JAVASCRIPT --}}

<script>

    const imageInput =
        document.getElementById('image');

    const previewContainer =
        document.getElementById('preview-container');

    const preview =
        document.getElementById('preview');


    imageInput.addEventListener(
        'change',
        function () {

            const file = this.files[0];

            if (!file) {

                previewContainer.classList.add('hidden');

                preview.src = '';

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

                };


            reader.readAsDataURL(file);

        }
    );

</script>


</body>

</html>