RANCANGAN PROJEK
SIBERMAP UINSSC
Sistem Pemetaan dan Navigasi Digital Area Kampus
UIN Syekh Nurjati Cirebon (UINSSC)
Laravel 13 • MySQL/MariaDB • Leaflet + OpenStreetMap • Pannellum
Dokumen rancangan versi terbaru • 2026
SiberMap UINSSC • Rancangan Projek • Halaman 1
1. Gambaran Umum Projek
SiberMap UINSSC merupakan sistem pemetaan kampus berbasis web untuk membantu pengguna menemukan lokasi
kampus, gedung, lantai, dan ruangan. Sistem dirancang untuk beberapa area kampus yang terpisah dan dikelola
secara terpusat melalui panel administrator.
Versi terbaru menggunakan denah digital yang dibuat langsung oleh administrator. Gedung dan ruangan
direpresentasikan sebagai objek berbentuk kotak yang dapat dipindahkan dan diubah ukurannya. Posisi dan ukuran
objek disimpan di database sehingga denah tidak bergantung pada gambar denah statis.
2. Tujuan Sistem
• Menyediakan peta digital untuk beberapa lokasi kampus UINSSC.
• Memudahkan pengguna mencari gedung dan ruangan.
• Menyediakan informasi gedung, lantai, dan ruangan secara terstruktur.
• Menyediakan foto dan panorama 360° untuk objek yang memiliki media.
• Mendukung pemeriksaan posisi pengguna menggunakan Geolocation API.
• Menghubungkan pengguna ke Google Maps untuk perjalanan menuju area kampus ketika berada di luar radius.
• Memudahkan administrator menambah, mengubah, dan menghapus data tanpa perubahan kode.
3. Aktor Sistem
Aktor
Akses dan fungsi
Pengguna umum
Login ke halaman admin dan mengelola lokasi kampus, denah, gedung, lantai, ruangan, foto,
dan panorama.
Tidak perlu login. Melihat peta, mencari gedung/ruangan, melihat detail, menggunakan lokasi
perangkat, dan memperoleh navigasi menuju area kampus.
Administrator
4. Arsitektur Sistem
Arsitektur menggunakan Laravel sebagai framework aplikasi, MySQL/MariaDB sebagai basis data, Leaflet dan
OpenStreetMap untuk peta, serta Pannellum untuk panorama 360°.
Komponen
Teknologi / fungsi
Backend
Frontend
Database
Peta
Lokasi pengguna
Laravel 13, PHP 8.4
Blade, HTML, CSS, JavaScript
MySQL/MariaDB
Leaflet + OpenStreetMap
Browser Geolocation API
Navigasi eksternal
Panorama
Google Maps melalui URL directions
Pannellum + gambar equirectangular
5. Alur Kerja Administrator
DASHBOARD ADMIN fi TAMBAH LOKASI fi INPUT DATA fi PILIH TITIK DI OPENSTREETMAP fi TENTUKAN RADIUS fi BUAT
DENAH KAMPUS fi TAMBAH GEDUNG fi TAMBAH LANTAI fi BUAT DENAH LANTAI fi TAMBAH RUANGAN fi TAMBAHKAN
FOTO/PANORAMA fi SIMPAN
SiberMap UINSSC • Rancangan Projek • Halaman 2
SiberMap UINSSC • Rancangan Projek • Halaman 3
6. Denah Digital Interaktif
• Denah kampus dibuat dari objek gedung berbentuk kotak.
• Denah lantai dibuat dari objek ruangan berbentuk kotak.
• Objek dapat dipindahkan dengan drag.
• Ukuran objek dapat diubah dengan resize handle.
• Posisi dan ukuran disimpan menggunakan nilai relatif.
• Admin dapat menambah lokasi, gedung, lantai, dan ruangan baru tanpa mengubah source code.
7. Struktur Data
LOKASI KAMPUS fi GEDUNG fi LANTAI fi RUANGAN fi FOTO / PANORAMA
Tabel Fungsi
locations Lokasi kampus, koordinat, radius, deskripsi, status.
buildings Gedung, koordinat, posisi/ukuran denah, foto, panorama.
floors Lantai gedung, nomor/nama, panorama lantai.
rooms Nomor/nama, deskripsi, kapasitas, fasilitas, posisi/ukuran denah.
room_images Foto ruangan.
room_panoramas Panorama 360° ruangan.
users Akun administrator dan role.
8. Relasi Database
locations (1) nnn< buildings (N)
buildings (1) nnn< floors (N)
floors (1) nnn< rooms (N)
rooms (1) nnn< room_images (N)
rooms (1) nnn< room_panoramas (N)
Relasi menggunakan foreign key dan cascade delete pada struktur data bertingkat. File media juga dibersihkan oleh
controller ketika data terkait dihapus.
9. Modul Admin
Modul Fungsi
Dashboard Halaman utama administrator.
Lokasi Kampus CRUD lokasi, titik koordinat, radius, dan status.
Denah Kampus Mengatur posisi dan ukuran gedung secara interaktif.
Gedung CRUD gedung, foto tampak depan, panorama 360°.
Lantai CRUD lantai dan panorama 360°.
Ruangan CRUD ruangan, denah, kapasitas, fasilitas, foto, panorama.
10. Alur Pengguna Umum
Pengguna membuka SiberMap fi mencari lokasi/gedung/ruangan fi memilih target fi memberikan izin lokasi fi
sistem memeriksa radius fi jika di luar radius, tampilkan navigasi menuju kampus melalui Google Maps fi
jika di dalam radius, tampilkan peta internal fi Gedung fi Lantai fi Ruangan fi informasi, foto, panorama
360°.
11. Konsep Radius Kampus
Setiap lokasi kampus memiliki titik pusat latitude/longitude dan radius. Posisi pengguna dibandingkan dengan titik
tersebut. Radius digunakan sebagai batas sederhana untuk menentukan apakah pengguna sudah berada di area
kampus.
Jika pengguna berada di luar area target, SiberMap dapat membuka Google Maps melalui URL directions dengan
koordinat kampus sebagai tujuan. Setelah berada di area kampus, pengguna menggunakan peta internal SiberMap.
12. Tampilan Publik yang Direncanakan
• Halaman utama SiberMap.
• Pencarian gedung dan ruangan.
• Pilihan area kampus.
• Peta kampus interaktif dan penanda posisi pengguna.
• Detail gedung dan daftar lantai.
• Denah lantai interaktif.
• Detail ruangan.
• Galeri foto.
• Viewer panorama 360°.
13. Pengelolaan Media
Media disimpan pada public storage Laravel. Panorama menggunakan gambar equirectangular dan ditampilkan
dengan Pannellum agar pengguna dapat menggeser sudut pandang dan melakukan zoom.
Objek
Media
Gedung
Lantai
Ruangan
Foto tampak depan + panorama 360° opsional
Panorama 360° opsional
Beberapa foto + beberapa panorama 360° opsional
14. Keamanan dan Hak Akses
• Halaman administrasi dilindungi autentikasi.
• Middleware admin membatasi akses berdasarkan role.
• Pengguna umum tidak memerlukan login.
• Form menggunakan CSRF protection Laravel.
• File upload divalidasi tipe dan ukuran.
• Penghapusan data bertingkat dan pembersihan file media ditangani pada controller.
SiberMap UINSSC • Rancangan Projek • Halaman 4
15. Status Implementasi Terbaru
Fitur
Status
Laravel + database
Admin login + middleware
CRUD lokasi + titik/radius Leaflet
Denah kampus manual
Sudah berjalan
Sudah berjalan
Sudah berjalan
Sudah berjalan
CRUD gedung
Foto + panorama gedung
CRUD lantai
Panorama lantai
CRUD ruangan
Foto + panorama ruangan
Halaman publik
Geolocation + pemeriksaan radius
Navigasi eksternal Google Maps
16. Tahapan Pengembangan Berikutnya
1. Perapihan dan finalisasi dashboard administrator.
2. Pengecekan seluruh CRUD serta penghapusan media.
3. Pembuatan halaman publik SiberMap tanpa login.
4. Pembuatan pencarian gedung dan ruangan.
5. Pembuatan peta kampus untuk pengguna.
6. Implementasi Geolocation API dan pengecekan radius.
7. Integrasi tombol navigasi eksternal menuju Google Maps.
8. Pembuatan alur Gedung fi Lantai fi Ruangan pada sisi publik.
9. Integrasi foto dan panorama 360° pada sisi publik.
10. Pengujian sistem dan dokumentasi.
17. Kesimpulan Rancangan
Sudah berjalan
Sudah tersedia
Sudah berjalan
Sudah tersedia
Sudah berjalan
Sudah tersedia
Tahap berikutnya
Tahap berikutnya
Tahap berikutnya
SiberMap UINSSC dirancang sebagai sistem pemetaan kampus yang fleksibel untuk banyak lokasi. Struktur lokasi fi
gedung fi lantai fi ruangan membuat data mudah dikelola. Denah digital berbasis objek memungkinkan admin
membuat denah tanpa gambar denah statis. Leaflet/OpenStreetMap menangani peta admin, Geolocation API
digunakan untuk posisi pengguna, Google Maps digunakan sebagai navigasi eksternal menuju area kampus, dan
Pannellum digunakan untuk panorama 360°.
SiberMap UINSSC • Rancangan Projek • Halaman 5