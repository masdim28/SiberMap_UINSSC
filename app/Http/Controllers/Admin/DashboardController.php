<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Floor;
use App\Models\Location;
use App\Models\Room;
use App\Models\RoomImage;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard admin dengan total statistik dinamis.
     */
    public function index()
    {
        $locationsCount = Location::count();
        $buildingsCount = Building::count();
        $floorsCount = Floor::count();
        $roomsCount = Room::count();

        // Hitung total seluruh media (foto & panorama 360°)
        $roomImagesCount = RoomImage::count();
        $floorPanoramas = Floor::whereNotNull('panorama')->where('panorama', '!=', '')->count();
        $mediaCount = $roomImagesCount + $floorPanoramas;

        $firstLocation = Location::first();
        $firstBuilding = Building::first();
        $firstFloor = Floor::first();
        $firstRoom = Room::first();

        // Data terbaru untuk tampilan ringkas aktivitas
        $recentLocations = Location::latest()->take(4)->get();
        $recentBuildings = Building::with('location')->latest()->take(4)->get();

        // Data statistik per lokasi kampus untuk visualisasi chart
        $locationsStats = Location::with(['buildings.floors.rooms'])
            ->orderBy('id')
            ->get()
            ->map(function ($loc) {
                $bCount = $loc->buildings->count();
                $fCount = $loc->buildings->flatMap->floors->count();
                $rCount = $loc->buildings->flatMap->floors->flatMap->rooms->count();

                return [
                    'id' => $loc->id,
                    'name' => $loc->name,
                    'description' => $loc->description,
                    'buildings_count' => $bCount,
                    'floors_count' => $fCount,
                    'rooms_count' => $rCount,
                    'total_items' => $bCount + $rCount,
                ];
            });

        // Tutorial Admin dengan deteksi dinamis foto tahapan
        $tutorials = $this->getAdminTutorials();

        return view('admin.dashboard', compact(
            'locationsCount',
            'buildingsCount',
            'floorsCount',
            'roomsCount',
            'mediaCount',
            'firstLocation',
            'firstBuilding',
            'firstFloor',
            'firstRoom',
            'recentLocations',
            'recentBuildings',
            'locationsStats',
            'tutorials'
        ));
    }

    /**
     * Mengambil konfigurasi dan foto tutorial admin berdasarkan folder public/Tutorial Admin
     *
     * @return array<string, array<string, mixed>>
     */
    private function getAdminTutorials(): array
    {
        $tutorials = [
            'tambah-lokasi' => [
                'id' => 'tambah-lokasi',
                'number' => 1,
                'title' => 'Tambah Lokasi Kampus',
                'badge' => 'Tahap 1',
                'subtitle' => 'Panduan mendaftarkan titik koordinat kampus baru beserta radius geofencing',
                'icon' => '📍',
                'folder' => 'Tutorial Admin/Tambah Lokasi',
                'action_url' => route('locations.create'),
                'action_label' => '+ Buka Form Tambah Lokasi',
                'steps_info' => [
                    1 => [
                        'title' => 'Akses Formulir Tambah Lokasi Kampus',
                        'desc' => 'Klik tombol "+ Tambah Lokasi Baru" pada banner dashboard atau akses menu "Lokasi Kampus" melalui sidebar admin.',
                        'tips' => 'Pastikan koneksi internet aktif agar peta Leaflet dan OpenStreetMap dapat termuat sempurna.',
                    ],
                    2 => [
                        'title' => 'Isi Data, Titik Koordinat Peta & Radius Geofencing',
                        'desc' => 'Masukkan Nama Kampus & Deskripsi, gunakan fitur cari lokasi atau geser pin marker biru ke titik presisi kampus, lalu tentukan radius wilayah (dalam meter) untuk deteksi area pengunjung.',
                        'tips' => 'Radius geofencing otomatis mendeteksi apakah pengunjung web berada di area kampus tersebut.',
                    ],
                    3 => [
                        'title' => 'Verifikasi Lokasi Baru Telah Aktif',
                        'desc' => 'Setelah menekan "Simpan Lokasi Kampus", lokasi baru akan muncul pada daftar kartu Lokasi Kampus dengan status Aktif serta rincian latitude, longitude, dan radius.',
                        'tips' => 'Anda dapat mengklik tombol "Edit" kapan saja untuk memperbarui koordinat atau mengubah radius wilayah.',
                    ],
                ],
            ],
            'gedung-navigasi-outdoor' => [
                'id' => 'gedung-navigasi-outdoor',
                'number' => 2,
                'title' => 'Tambah & Atur Denah Gedung, Atur Jalur Navigasi Outdoor',
                'badge' => 'Tahap 2',
                'subtitle' => 'Panduan menambah gedung kampus, mengatur tapak/posisi gedung di peta, serta menghubungkan rute jalur navigasi outdoor',
                'icon' => '🏛️',
                'folder' => 'Tutorial Admin/Tmbah & atr dnh gedung, atur Jalur Navigasi outdor',
                'action_url' => route('locations.index'),
                'action_label' => 'Buka Lokasi Kampus & Denah',
                'steps_info' => [
                    1 => [
                        'title' => 'Buka Menu Lokasi Kampus & Klik "Lihat"',
                        'desc' => 'Akses menu "Lokasi Kampus" melalui sidebar admin. Cari lokasi kampus yang ingin dikelola (misalnya Kampus 1, Kampus 2, Kampus Siber, atau Kampus 3), kemudian klik tombol "Lihat" pada kartu kampus tersebut untuk membuka denah interaktif.',
                        'tips' => 'Awal pengaturan denah dan penambahan gedung dilakukan melalui halaman detail lokasi kampus.',
                    ],
                    2 => [
                        'title' => 'Klik Tombol "+ Tambah Gedung"',
                        'desc' => 'Pada halaman detail lokasi kampus, gulir ke bagian "Daftar Gedung" yang terletak di bawah canvas denah kampus interaktif. Klik tombol "+ Tambah Gedung" (poin 1) untuk mulai menambahkan gedung baru di kampus tersebut.',
                        'tips' => 'Anda juga dapat melihat daftar gedung yang sudah terdaftar beserta tombol pintas "Lihat Detail" dan "Edit Gedung".',
                    ],
                    3 => [
                        'title' => 'Isi Informasi Gedung & Simpan Gedung',
                        'desc' => 'Lengkapi data formulir gedung: Nama Gedung, Kode Gedung, Deskripsi, Foto Gedung, Panorama 360 (opsional), Koordinat GPS (latitude & longitude), serta Posisi X, Y dan Dimensi Lebar & Tinggi awal denah. Setelah selesai, klik tombol "Simpan Gedung" (poin 2).',
                        'tips' => 'Posisi X/Y dan dimensi awal dapat diisi perkiraan karena posisi presisi akan digeser langsung pada canvas denah.',
                    ],
                    4 => [
                        'title' => 'Atur Tata Letak Denah, Bentuk Gedung & Tambah Area',
                        'desc' => "Pada tab 'Tata Letak' denah kampus interaktif:\n• Poin 3: Geser posisi kotak gedung ke lokasi yang tepat dan tarik titik handle kuning di pojok bawah untuk mengatur ukuran luas gedung.\n• Poin 4: Pilih jenis area (Parkiran, Taman, Lapangan, dll) atau klik 'Area Lainnya' untuk custom nama area, klik 'Tambah Area', atur posisinya di canvas, lalu klik 'Simpan Area' untuk mengunci posisi area.\n• Poin 5: Klik kotak gedung lalu klik tombol 'Bentuk Gedung' untuk menyesuaikan geometri bentuk fisik gedung (misal bentuk L, U, atau T).\n• Poin 6: Klik tombol 'Simpan Layout Gedung' untuk menyimpan posisi dan denah seluruh gedung.",
                        'tips' => 'Selalu klik tombol Simpan (Simpan Layout Gedung / Simpan Area) setiap kali selesai mengubah posisi atau bentuk objek denah.',
                    ],
                    5 => [
                        'title' => 'Buka Tab Navigasi & Rute Serta Siapkan Titik Node',
                        'desc' => "Beralih ke tab 'Navigasi & Rute' (poin 7) pada denah interaktif:\n• Letakkan titik simpul outdoor sesuai kebutuhan: Pintu Masuk Kampus, Pintu Keluar, Persimpangan, atau Pintu Masuk Gedung.\n• Poin 8: Klik ikon pin merah pada simpul navigasi untuk menentukan titik koordinat GPS nyata pada peta Leaflet.\n• Poin 9: Klik ikon 360 biru pada simpul untuk menambahkan foto panorama 360° pada titik tersebut.\n• Poin 10: Klik tombol 'Buat Jalur' untuk mengaktifkan mode penghubung rute jalan outdoor.",
                        'tips' => 'Tempatkan simpul Pintu Masuk Gedung tepat di depan pintu akses gedung agar rute navigasi terarah langsung ke pintu masuk.',
                    ],
                    6 => [
                        'title' => 'Tentukan Koordinat GPS Titik Navigasi pada Peta',
                        'desc' => 'Pada jendela modal peta "Tentukan Koordinat Titik Navigasi", klik lokasi sebenarnya pada peta atau geser penanda pin biru ke posisi jalan/gerbang nyata untuk mengisi koordinat Latitude dan Longitude secara akurat, kemudian klik tombol "Simpan Koordinat".',
                        'tips' => 'Titik koordinat GPS ini digunakan oleh sistem untuk melacak posisi live GPS pengguna dan orientasi kompas di web publik.',
                    ],
                    7 => [
                        'title' => 'Unggah Foto Panorama 360° pada Titik Navigasi',
                        'desc' => 'Pada jendela modal simpul navigasi (misalnya Pintu Masuk Kampus atau Persimpangan), klik tombol "Pilih Panorama 360°" untuk mengunggah file gambar equirectangular panorama 360° (JPG, PNG, WEBP hingga 20 MB), lalu klik "Upload Panorama".',
                        'tips' => 'Foto 360° akan memunculkan tombol panorama interaktif saat pengunjung mengklik titik tersebut di peta.',
                    ],
                    8 => [
                        'title' => 'Hubungkan Rute Jalur Navigasi & Simpan Titik Navigasi',
                        'desc' => "Dengan mode 'Buat Jalur' aktif:\n• Poin 11: Klik simpul titik awal navigasi (misalnya Pintu Masuk Kampus).\n• Poin 12: Klik simpul titik akhir navigasi (misalnya Persimpangan atau Pintu Masuk Gedung) hingga garis rute penghubung terpasang.\n• Poin 13: Setelah seluruh jaringan jalur pejalan kaki terhubung, klik tombol 'Simpan Titik Navigasi' untuk menyimpan seluruh rute navigasi outdoor kampus.",
                        'tips' => 'Pastikan semua gedung dan pintu masuk terhubung dengan jaringan jalan utama agar rute terpendek dapat dihitung secara optimal.',
                    ],
                ],
            ],
            'lantai-ruangan-navigasi-indoor' => [
                'id' => 'lantai-ruangan-navigasi-indoor',
                'number' => 3,
                'title' => 'Tambah Lantai & Ruangan Gedung, Atur Navigasi Indoor',
                'badge' => 'Tahap 3',
                'subtitle' => 'Panduan mendaftarkan lantai & ukuran skala, mendata ruangan, menyusun denah interaktif, serta perutean navigasi dalam gedung',
                'icon' => '🏬',
                'folder' => 'Tutorial Admin/tmbah lantai & ruangn, atr navigasi indor',
                'action_url' => route('buildings.index'),
                'action_label' => 'Buka Kelola Gedung & Lantai',
                'steps_info' => [
                    1 => [
                        'title' => 'Pilih Gedung & Klik Tombol "Detail"',
                        'desc' => 'Buka menu "Gedung" melalui navigasi sidebar admin. Temukan gedung yang ingin dikelola lantai dan ruangannya (misalnya Gedung FEBI, FDKI, Fasya, Rektorat, dll), kemudian klik tombol "Detail" (poin 1) pada kartu gedung tersebut.',
                        'tips' => 'Kartu gedung sudah dikelompokkan berdasarkan kampus masing-masing untuk memudahkan penelusuran.',
                    ],
                    2 => [
                        'title' => 'Kelola Lantai Gedung & Pilih Denah Lantai',
                        'desc' => "Pada halaman detail gedung yang terbuka:\n• Poin 2: Klik tombol '+ Tambah Lantai' di sebelah kanan jika ingin mendaftarkan tingkat lantai baru pada gedung ini.\n• Poin 3: Klik tombol 'Denah' pada salah satu kartu lantai yang terdaftar (misalnya Lt 1 FEBI) untuk membuka editor denah interaktif lantai dan tata kelola ruangan.",
                        'tips' => 'Setiap gedung dapat memiliki banyak lantai dengan susunan denah dan navigasi masing-masing.',
                    ],
                    3 => [
                        'title' => 'Isi Formulir Tambah Lantai & Ukuran Skala Referensi',
                        'desc' => "Pada formulir 'Tambah Lantai':\n• Masukkan Nomor Lantai (misal 1, 2, dst) dan Nama Lantai (misal Lt 1 FEBI).\n• Bagian 'Ukuran Referensi Lantai (opsional)': Masukkan Lebar/Panjang Horizontal dan Tinggi/Panjang Vertikal dalam satuan meter. Ukuran ini dapat diambil dari pengukuran dimensi tapak gedung di Google Maps sebagai acuan skala perhitungan jarak navigasi.\n• Poin 2: Klik tombol 'Simpan Lantai' untuk menyimpan data lantai.",
                        'tips' => 'Ukuran referensi lantai dalam meter sangat penting agar estimasi jarak meter dan waktu tempuh pejalan kaki di dalam gedung terhitung presisi.',
                    ],
                    4 => [
                        'title' => 'Formulir Tambah Ruangan Baru',
                        'desc' => "Pada formulir 'Tambah Ruangan':\n• Isi detail data ruangan: Nomor Ruangan (misal 101, 102), Nama Ruangan (misal Ruang Rapat Dekanat, Ruang Dosen), Kapasitas Orang, Deskripsi Ruangan, dan Fasilitas Ruangan (AC, Proyektor, Wi-Fi, dll).\n• Bagian 'Posisi Awal & Dimensi Kotak Pada Denah': Biarkan saja nilai defaultnya, karena posisi penempatan dan ukuran kotak ruangan akan diatur langsung secara visual pada denah interaktif lantai.\n• Poin 4: Klik tombol 'Simpan Ruangan' untuk menyimpan data ruangan.",
                        'tips' => 'Setelah ruangan tersimpan, kotak ruangan akan otomatis muncul di denah lantai dan siap digeser ke posisi yang tepat.',
                    ],
                    5 => [
                        'title' => 'Atur Denah Ruangan, Titik Point & Navigasi Indoor',
                        'desc' => "Pada editor denah interaktif lantai:\n• Poin 4: Tombol '+ Tambah Ruangan' untuk mendaftarkan ruangan baru jika masih ada yang perlu ditambahkan.\n• Poin 5: Klik tombol 'Batas Bentuk Lantai' untuk membuat batas lantai menyesuaikan bentuk fisik gedung.\n• Poin 6: Atur denah ruangan dengan cara drag & drop kotak ruangan ke posisi denah yang sesuai dan tarik titik handle kuning untuk menyesuaikan ukuran ruangan.\n• Poin 7: Sesuaikan letak pintu masuk dalam ruangan dengan posisi pintu yang ada di luar gedung, lalu klik 'Simpan Posisi Denah'.\n• Poin 8 & Titik Point: Tambahkan titik simpul (Pintu Ruangan, Pintu Masuk, Tangga Gedung, Lift Gedung, Titik Jalur Koridor, Persimpangan). Khusus Tangga dan Lift, pastikan nama/key-nya sama antar lantai agar sistem otomatis menghubungkan rute multi-lantai.\n• Poin 9: Klik simpul persimpangan untuk menambahkan foto panorama 360° dalam ruangan.\n• Poin 10: Klik 'Mode Buat Jalur' untuk menghubungkan rute navigasi indoor antar simpul koridor dan ruangan, lalu klik 'Simpan Titik Navigasi'.",
                        'tips' => 'Kesesuaian nama/key Tangga dan Lift antar lantai adalah kunci agar navigasi multi-lantai (misal dari Lantai 1 ke Lantai 2) berjalan otomatis!',
                    ],
                ],
            ],
        ];

        foreach ($tutorials as $key => &$tutorial) {
            $folderPath = public_path($tutorial['folder']);
            $images = [];

            if (is_dir($folderPath)) {
                $files = glob($folderPath.'/*.{png,PNG,jpg,JPG,jpeg,JPEG,webp,WEBP,gif,GIF}', GLOB_BRACE) ?: [];
                natsort($files);

                foreach ($files as $file) {
                    $filename = basename($file);
                    preg_match('/^(\d+)/', $filename, $matches);
                    $stepNum = isset($matches[1]) ? (int) $matches[1] : (count($images) + 1);

                    $info = $tutorial['steps_info'][$stepNum] ?? [
                        'title' => "Tahapan Langkah {$stepNum}",
                        'desc' => "Langkah ke-{$stepNum} dalam alur {$tutorial['title']}.",
                        'tips' => 'Ikuti petunjuk sesuai gambar tangkapan layar di atas.',
                    ];

                    $urlPath = implode('/', array_map('rawurlencode', explode('/', $tutorial['folder'].'/'.$filename)));

                    $images[] = [
                        'filename' => $filename,
                        'step_number' => $stepNum,
                        'url' => asset($urlPath),
                        'info' => $info,
                    ];
                }

                // Urutkan gambar berdasarkan step_number agar selalu runut
                usort($images, fn ($a, $b) => $a['step_number'] <=> $b['step_number']);
            }

            $tutorial['images'] = $images;
            $tutorial['images_count'] = count($images);
        }
        unset($tutorial);

        return $tutorials;
    }
}
