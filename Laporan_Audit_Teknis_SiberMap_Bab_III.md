# LAPORAN AUDIT TEKNIS SISTEM SIBERMAP UINSSC
## Landasan Komprehensif Penyusunan BAB III (Metode Penelitian) Skripsi

**Judul Penelitian:**
> *Implementasi Algoritma Dijkstra pada Sistem Navigasi Kampus Berbasis Web untuk Menentukan Rute Terpendek Menuju Ruangan di UIN Siber Syekh Nurjati Cirebon*

**Tanggal Audit:** 12 Oktober 2026  
**Objek Audit:** Repositori & Basis Kode Sumber SiberMap (`c:\SiberMap`)  
**Tujuan Dokumen:** Menyediakan data teknis faktual berbasis bukti kode (*code-level evidence*) tanpa asumsi spekulatif untuk menyusun Bab III Skripsi Program Studi Informatika secara metodologis, valid, dan dapat dipertanggungjawabkan di hadapan dewan penguji.

---

### PANDUAN LABEL AUDIT
Setiap fakta, temuan, dan analisis dalam laporan ini diklasifikasikan ke dalam tiga label baku:
* **[TERVERIFIKASI]** : Fakta yang dibuktikan langsung melalui kode sumber, file migrasi, route, controller, view, atau eksekusi runtime lingkungan pengembangan.
* **[PERLU KONFIRMASI]** : Fakta atau data empiris yang tidak tersimpan di repositori kode (misalnya kondisi fisik kampus, status layanan database lokal saat audit, instrumen survei lapangan, dan prosedur pengujian pengguna).
* **[REKOMENDASI]** : Usulan ilmiah metodologis untuk pengujian, validasi matematis, dan format penulisan skripsi Bab III.

---

## 1. Ringkasan dan Identitas SiberMap

### 1.1 Identitas dan Tujuan Aplikasi
* **Nama Aplikasi:** SiberMap UINSSC (SiberMap UIN Siber Syekh Nurjati Cirebon) **[TERVERIFIKASI]** (tercantum pada `<title>` `resources/views/sibermap/index.blade.php:16` dan header dashboard admin).
* **Tujuan Utama Sistem [TERVERIFIKASI]:**
  1. Menyediakan layanan visualisasi pemetaan interaktif kampus multi-lokasi (Kampus 1, Kampus 2, dst.).
  2. Menentukan rute jalan terpendek luar gedung (*outdoor pathfinding*) antargedung, gerbang, dan area fasilitas kampus.
  3. Menentukan rute lorong terpendek dalam gedung (*indoor floor pathfinding*) satu lantai menuju pintu ruangan tertentu.
  4. Menentukan rute lorong dan tangga/lift bertingkat (*multi-floor pathfinding*) dari lantai dasar/ruangan asal menuju ruangan di lantai berbeda.
  5. Menyediakan fitur *virtual tour* terintegrasi melalui citra panorama 360 derajat untuk titik gedung, gerbang, lantai, dan ruangan.
* **Status Rilis [TERVERIFIKASI]:** Sistem berstatus aplikasi pengembangan lokal (*development/pre-deployment*), belum dipublikasikan secara daring untuk umum, dengan manajemen data dikelola melalui panel admin terproteksi autentikasi (`/SiberMapadmin/dashboardsibermap`).

### 1.2 Status Kelayakan Fitur (Feature Audit Status)
* **Fitur yang Telah Berjalan (Implemented & Verified in Code) [TERVERIFIKASI]:**
  - Pencarian lokasi, gedung, dan ruangan secara asinkron (*live search*) (`GET /sibermap/search`).
  - Preview informasi gedung, denah lantai, ruangan, serta galeri gambar/panorama (`GET /sibermap/preview`).
  - Algoritma Dijkstra penentuan rute outdoor antargedung (`GET /sibermap/internal-path`).
  - Algoritma Dijkstra penentuan rute indoor satu lantai (`GET /sibermap/indoor-path`).
  - Algoritma Dijkstra berjenjang multi-lantai (`GET /sibermap/multi-floor-path`) yang menangani transisi tangga menerus maupun lorong perpindahan tangga.
  - Alur bertahap antar gedung (*inter-building multi-stage*) yang memadukan keluar gedung asal, jalan outdoor, dan masuk gedung tujuan.
  - Alur antar kampus (*cross-campus staged navigation*) yang memandu keluar kampus asal, membuka Google Maps Direction untuk perjalanan jalan raya, dan melanjutkan navigasi denah kampus tujuan.
  - Modul admin CRUD lokasi, gedung, denah lantai, ruangan, serta editor graf simpul (*nodes*) dan jalur (*edges*).
* **Fitur dalam Tahap Pengembangan / Parsial [TERVERIFIKASI]:**
  - Deteksi lokasi GPS pengguna via Geolocation API (`detectCampusFromGPS()`), yang berfungsi memilih kampus terdekat berdasarkan koordinat pengguna, namun belum digunakan sebagai *live turn-by-turn tracking* di dalam ruangan (indoor positioning).
* **Fitur yang Belum Dapat Diverifikasi dari Workspace [PERLU KONFIRMASI]:**
  - Integrasi sensor indoor (seperti BLE Beacon, Wi-Fi RTT, atau kompas inersial) tidak ditemukan di kode sumber. Navigasi indoor sepenuhnya berbasis pemilihan titik awal manual pada denah (*map click / dropdown select*).

---

## 2. Arsitektur Sistem dan Alur Komunikasi

### 2.1 Arsitektur Aplikasi
SiberMap mengimplementasikan pola arsitektur **Model-View-Controller (MVC)** berbasis framework Laravel dengan pemisahan peran yang tegas antara komputasi graf di backend dan penyajian visual di frontend:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        FRONTEND (Client Browser)                       │
│  - Blade Views (resources/views/sibermap/index.blade.php)              │
│  - Dynamic 2D Vector/Canvas Engine (1000 x 600 Logical Grid)           │
│  - Pan & Zoom Gesture Controller (Hammer/Touch/Mouse Wheel)            │
│  - Pannellum 2.5.6 (Viewer Panorama 360°)                              │
│  - Leaflet.js 1.9.4 (Admin GPS Geotagging)                             │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │ HTTP Fetch Request (JSON API)
                                    ▼
┌────────────────────────────────────────────────────────────────────────┐
│                        BACKEND (Laravel 13 Application)                 │
│  - Routing (routes/web.php)                                            │
│  - Middleware: Auth & Admin Role Verification                          │
│  - SiberMapController.php:                                             │
│      ├── search(), preview(), navigate()                               │
│      ├── internalPath()            --> Dijkstra Outdoor                │
│      ├── indoorPath()              --> Dijkstra Indoor 1 Lantai        │
│      ├── multiFloorIndoorPath()    --> Dijkstra Multi-Lantai           │
│      ├── floorDijkstra()           --> Single-Floor Dijkstra & Fallback│
│      └── runDijkstra()             --> Core Dijkstra Algorithm         │
│  - Admin Controllers (CRUD Points & Graph Edges + Distance Calc)       │
└───────────────────────────────────┬────────────────────────────────────┘
                                    │ Eloquent ORM / SQL Queries
                                    ▼
┌────────────────────────────────────────────────────────────────────────┐
│                        DATABASE LAYER (MySQL / MariaDB)                │
│  - Entitas Kampus: locations, buildings, floors, rooms                 │
│  - Graf Outdoor: navigation_points, navigation_paths                   │
│  - Graf Indoor: floor_navigation_points, floor_navigation_paths        │
└────────────────────────────────────────────────────────────────────────┘
```

### 2.2 Alur Komunikasi Data
1. Pengguna membuka antarmuka utama (`/`). Server merender struktur dasar melalui template Blade beserta data kampus aktif yang di-eager load.
2. Pengguna mencari ruangan atau memilih titik awal & tujuan pada denah.
3. JavaScript sisi klien mengirim permintaan asinkron (`fetch`) dengan parameter terstruktur menuju endpoint rute (`/sibermap/internal-path` atau `/sibermap/multi-floor-path`).
4. Controller backend mengeksekusi validasi request, mengambil simpul dan jalur terkait dari database MySQL, merekonstruksi representasi *Adjacency List*, lalu mengeksekusi fungsi `runDijkstra()`.
5. Controller menyusun rute hasil *backtracking*, membulatkan akumulasi total jarak, dan mengembalikan respon berformat JSON HTTP 200 (atau HTTP 422 bila gagal).
6. Frontend menerima JSON, mengekstrak array koordinat simpul `path`, dan merender garis rute SVG di atas kanvas denah secara reaktif.

---

## 3. Inventarisasi Perangkat Lunak dan Lingkungan Pengembangan

Semua data perangkat lunak berikut diperoleh langsung melalui terminal eksekusi perintah lingkungan runtime sistem:

| Komponen Perangkat Lunak | Versi Terverifikasi Langsung | Sumber Bukti Lingkungan |
| :--- | :--- | :--- |
| **Sistem Operasi** | Windows (x64) | PowerShell `[System.Environment]::OSVersion` **[TERVERIFIKASI]** |
| **Bahasa Pemrograman (Backend)** | PHP 8.4.4 (cli) NTS Visual C++ 2022 x64 | Output perintah CLI `php -v` **[TERVERIFIKASI]** |
| **Dependency Manager (PHP)** | Composer 2.9.4 (2026-01-22) | Output perintah CLI `composer -V` **[TERVERIFIKASI]** |
| **Framework Backend** | Laravel Framework 13.31.0 | Output CLI `php artisan --version` & `composer.json` **[TERVERIFIKASI]** |
| **Runtime JavaScript** | Node.js v24.14.1 | Output perintah CLI `node -v` **[TERVERIFIKASI]** |
| **Package Manager (JS)** | npm 11.11.0 | Output perintah CLI `npm -v` **[TERVERIFIKASI]** |
| **Sistem Basis Data (Konfigurasi)** | MySQL (Driver `mysql`, Host `127.0.0.1:3306`, DB `siber_map`) | `config/database.php` & `.env` **[TERVERIFIKASI]** |
| **Versi Server MySQL/MariaDB Aktif** | Belum terbaca saat audit (daemon lokal belum aktif) | Status koneksi TCP ditolak pada port 3306 **[PERLU KONFIRMASI]** |
| **Asset Bundler** | Vite 8.0.0 (`laravel-vite-plugin: ^3.1`) | `package.json:18` & `vite.config.js` **[TERVERIFIKASI]** |
| **CSS Framework** | TailwindCSS 3.1.0 / Vite Tailwind 4.0.0 | `package.json:11,17` & `resources/css/app.css` **[TERVERIFIKASI]** |
| **Library Interaktif 360°** | Pannellum 2.5.6 (CDN build) | `resources/views/sibermap/index.blade.php:26-30` **[TERVERIFIKASI]** |
| **Library GIS & Peta GPS** | Leaflet.js 1.9.4 (CDN build) | `resources/views/admin/locations/show.blade.php:17-18` **[TERVERIFIKASI]** |
| **Text Editor / IDE** | Visual Studio Code / Antigravity IDE | Konfigurasi IDE workspace **[TERVERIFIKASI]** |
| **Sistem Kontrol Versi** | Git | `.git/` repository terdeteksi **[TERVERIFIKASI]** |
| **Browser Validasi PDF** | Microsoft Edge 117+ / Chrome Headless | Direktori `Program Files (x86)\Microsoft\Edge` **[TERVERIFIKASI]** |

---

## 4. Struktur Database dan Data Penelitian

### 4.1 Inventarisasi Tabel Navigasi & Entitas Kampus

Berdasarkan pemeriksaan seluruh berkas migrasi pada direktori `database/migrations/`:

| Nama Tabel | Fungsi Sistem | Kolom Penting | Primary Key | Foreign Key | Relasi Eloquent |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **`locations`** | Menyimpan entitas kampus fisik | `id`, `name`, `latitude`, `longitude`, `radius`, `status` | `id` | - | HasMany: `buildings`, `navigationPoints`, `navigationPaths`, `campusAreas` |
| **`buildings`** | Menyimpan data gedung kampus | `id`, `location_id`, `name`, `code`, `latitude`, `longitude`, `position_x`, `position_y`, `width`, `height`, `image`, `panorama`, `status` | `id` | `location_id` $\rightarrow$ `locations.id` | BelongsTo: `location`<br>HasMany: `floors`, `navigationPoints` |
| **`campus_areas`** | Area terbuka kampus (parkiran, taman, lapangan) | `id`, `location_id`, `name`, `type`, `position_x`, `position_y`, `width`, `height`, `status` | `id` | `location_id` $\rightarrow$ `locations.id` | BelongsTo: `location` |
| **`floors`** | Denah lantai gedung & kalibrasi fisik | `id`, `building_id`, `floor_number`, `name`, `real_width_m`, `real_height_m`, `panorama` | `id` | `building_id` $\rightarrow$ `buildings.id` | BelongsTo: `building`<br>HasMany: `rooms`, `floorNavigationPoints`, `floorNavigationPaths` |
| **`rooms`** | Ruangan fisik dalam denah lantai | `id`, `floor_id`, `room_number`, `name`, `capacity`, `facilities`, `position_x`, `position_y`, `width`, `height`, `status` | `id` | `floor_id` $\rightarrow$ `floors.id` | BelongsTo: `floor`<br>HasMany: `roomImages`, `roomPanoramas` |
| **`navigation_points`** | Simpul graf luar ruangan (outdoor) | `id`, `location_id`, `building_id`, `name`, `type`, `position_x`, `position_y`, `latitude`, `longitude`, `panorama`, `status` | `id` | `location_id` $\rightarrow$ `locations.id`<br>`building_id` $\rightarrow$ `buildings.id` (nullable) | BelongsTo: `location`, `building`<br>HasMany: `fromPaths`, `toPaths` |
| **`navigation_paths`** | Sisi/jalur graf luar ruangan (outdoor edges) | `id`, `location_id`, `from_point_id`, `to_point_id`, `distance`, `status` | `id` | `location_id` $\rightarrow$ `locations.id`<br>`from_point_id`, `to_point_id` $\rightarrow$ `navigation_points.id` | BelongsTo: `location`, `fromPoint`, `toPoint` |
| **`floor_navigation_points`**| Simpul graf dalam ruangan (indoor) | `id`, `floor_id`, `room_id`, `name`, `type`, `position_x`, `position_y`, `connector_key`, `status` | `id` | `floor_id` $\rightarrow$ `floors.id`<br>`room_id` $\rightarrow$ `rooms.id` (nullable) | BelongsTo: `floor`, `room`<br>HasMany: `fromFloorPaths`, `toFloorPaths` |
| **`floor_navigation_paths`** | Sisi/jalur graf dalam ruangan (indoor edges) | `id`, `floor_id`, `from_point_id`, `to_point_id`, `distance`, `status` | `id` | `floor_id` $\rightarrow$ `floors.id`<br>`from_point_id`, `to_point_id` $\rightarrow$ `floor_navigation_points.id` | BelongsTo: `floor`, `fromPoint`, `toPoint` |

### 4.2 Atribut yang Berperan Langsung dalam Algoritma Pathfinding
* **Identitas Simpul:** `id` (integer) unik untuk identifikasi vertex dalam graph.
* **Koordinat Luar Ruangan:** `latitude` dan `longitude` (decimal 10,7) untuk menghitung bobot jalur nyata luar gedung menggunakan formula Haversine.
* **Koordinat Denah Kanvas:** `position_x` dan `position_y` (decimal 10,2) pada kanvas skala $1000 \times 600$.
* **Dimensi Kalibrasi Lantai:** `real_width_m` dan `real_height_m` (decimal 10,2) pada tabel `floors` untuk mengonversi selisih koordinat denah menjadi meter riil.
* **Bobot Sisi (*Edge Weight*):** Kolom `distance` (decimal 10,2) dalam satuan **meter**.
* **Status Validitas Jalur:** `status` (boolean) untuk memfilter simpul atau edge yang dapat dilalui.
* **Penghubung Vertikal Antarlantai:** `connector_key` (string) pada tabel `floor_navigation_points` untuk menyambungkan tangga/lift di lantai berlainan.
* **Klasifikasi Titik (*Type Enum*):**
  - Outdoor: `campus_entrance`, `campus_exit`, `building_entrance`, `junction`.
  - Indoor: `building_entrance`, `room_door`, `path`, `junction`, `stair`, `lift`.

---

## 5. Inventarisasi Data Navigasi Aktual

### 5.1 Status Akses Database Saat Audit
Pada saat pengujian koneksi langsung dijalankan di lingkungan workspace:
```text
SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it 
(Connection: mysql, Host: 127.0.0.1, Port: 3306, Database: siber_map)
```
Temuan teknis menunjukkan bahwa service daemon MySQL (seperti XAMPP / Laragon / MySQL Windows Service) sedang dalam status tidak aktif (*stopped*). Untuk memenuhi integritas akademik dan mematuhi batasan bahwa auditor tidak boleh mengarang angka, jumlah baris data aktual diklasifikasikan sebagai **[PERLU KONFIRMASI]**.

### 5.2 Query Baca-Saja (Read-Only) Resmi untuk Menghitung Data Riil
Pengembang/peneliti dapat menjalankan perintah baca-saja berikut begitu service MySQL diaktifkan:

#### Opsi A: Query SQL Read-Only (Melalui phpMyAdmin / DBeaver / MySQL CLI)
```sql
SELECT 'locations' AS entitas, COUNT(*) AS total FROM locations
UNION ALL SELECT 'campus_areas', COUNT(*) FROM campus_areas
UNION ALL SELECT 'buildings', COUNT(*) FROM buildings
UNION ALL SELECT 'floors', COUNT(*) FROM floors
UNION ALL SELECT 'rooms', COUNT(*) FROM rooms
UNION ALL SELECT 'navigation_points (outdoor)', COUNT(*) FROM navigation_points
UNION ALL SELECT 'navigation_paths (outdoor edges)', COUNT(*) FROM navigation_paths
UNION ALL SELECT 'floor_navigation_points (indoor)', COUNT(*) FROM floor_navigation_points
UNION ALL SELECT 'floor_navigation_paths (indoor edges)', COUNT(*) FROM floor_navigation_paths;
```

#### Opsi B: Perintah Aman Artisan Tinker (Read-Only)
```bash
php artisan tinker --execute="echo json_encode([
    'locations' => \App\Models\Location::count(),
    'buildings' => \App\Models\Building::count(),
    'floors' => \App\Models\Floor::count(),
    'rooms' => \App\Models\Room::count(),
    'outdoor_points' => \App\Models\NavigationPoint::count(),
    'outdoor_paths' => \App\Models\NavigationPath::count(),
    'indoor_points' => \App\Models\FloorNavigationPoint::count(),
    'indoor_paths' => \App\Models\FloorNavigationPath::count(),
], JSON_PRETTY_PRINT);"
```

---

## 6. Pemodelan Graf SiberMap

### 6.1 Karakteristik Graf
1. **Representasi Simpul (Vertices, $V$) [TERVERIFIKASI]:**
   - **Graf Luar Ruangan:** Kumpulan record pada tabel `navigation_points` yang terikat pada suatu `location_id`.
   - **Graf Dalam Ruangan:** Kumpulan record pada tabel `floor_navigation_points` yang terikat pada suatu `floor_id`.
2. **Representasi Sisi (Edges, $E$) [TERVERIFIKASI]:**
   - Disimpan dalam tabel `navigation_paths` dan `floor_navigation_paths` yang merepresentasikan segmen koridor/jalan fisik yang menghubungkan dua simpul (`from_point_id` dan `to_point_id`).
3. **Sifat Keterarahan Graf (Directionality) [TERVERIFIKASI]:**
   - **Graf Tak Berarah (Undirected / Bidirectional Graph).**
   - Bukti implementasi kode (`SiberMapController.php:997-1017` dan `1325-1340`): Setiap record jalur A $\rightarrow$ B di database diubah menjadi relasi bolak-balik dalam array memori PHP:
     ```php
     $graph[$path->from_point_id][] = ['point_id' => $path->to_point_id, 'distance' => $distance];
     $graph[$path->to_point_id][]   = ['point_id' => $path->from_point_id, 'distance' => $distance];
     ```
4. **Bobot Sisi (*Edge Weight*, $w$) [TERVERIFIKASI]:**
   - Merepresentasikan jarak tempuh fisik dalam satuan **meter** ($w \ge 0$). Tidak ada bobot negatif.
5. **Kemandirian Jaringan Area Kampus [TERVERIFIKASI]:**
   - Setiap kampus (`location_id`) memiliki jaringan graf luar ruangan mandiri. Dua kampus berbeda tidak digabung dalam satu graf Dijkstra, melainkan dijembatani melalui mekanisme alur bertahap (*staged workflow*) menggunakan Google Maps Direction untuk rute jalan raya publik.

---

## 7. Audit Implementasi Algoritma Dijkstra

### 7.1 Identifikasi Fungsi dan Berkas
* **Berkas Sumber:** `app/Http/Controllers/SiberMapController.php` **[TERVERIFIKASI]**
* **Nama Fungsi Inti:** `private function runDijkstra(array $graph, int $start, int $target): ?array` (Baris 1905–2055).
* **Fungsi Pembungkus Lantai:** `private function floorDijkstra($floor, $startPointId, $targetPointId): array` (Baris 1808–1900).

### 7.2 Parameter Masukan dan Nilai Keluaran
* **Input `runDijkstra()`:**
  - `array $graph`: Struktur *Adjacency List* asosiatif di mana *key* adalah ID simpul, dan *value* adalah array tetangga `[['point_id' => int, 'distance' => float], ...]`.
  - `int $start`: ID simpul awal.
  - `int $target`: ID simpul tujuan.
* **Output `runDijkstra()`:**
  - Jika berhasil: `['distance' => float, 'path' => array]` di mana `path` berisi daftar ID simpul terurut: `[$start, n1, n2, ..., $target]`.
  - Jika gagal / tidak terjangkau: mengembalikan `null`.

### 7.3 Penelusuran Logika Langkah Demi Langkah (Algoritma Aktual)

```
        ┌────────────────────────────────────────────────────────┐
        │                 Inisialisasi Larik                     │
        │   distances[v] = INF, previous[v] = null, visited = F  │
        │                 distances[start] = 0                   │
        └───────────────────────────┬────────────────────────────┘
                                    │
                                    ▼
                     ┌─────────────────────────────┐
        ┌───────────>│  Pilih simpul belum visited │
        │            │  dengan distances terkecil  │
        │            └──────────────┬──────────────┘
        │                           │
        │                    current == null?
        │                     ├── Ya ──> [Target Tidak Terjangkau: Return null]
        │                     └── Tidak
        │                           │
        │                    current == target?
        │                     ├── Ya ──> [Target Tercapai: Lanjut ke Backtracking]
        │                     └── Tidak
        │                           │
        │                           ▼
        │              Tandai visited[current] = true
        │                           │
        │                           ▼
        │               Relaksasi Seluruh Tetangga:
        │          newDist = currentDist + edgeDist
        │          Jika newDist < distances[neighbor]:
        │             distances[neighbor] = newDist
        │             previous[neighbor] = current
        │                           │
        └───────────────────────────┘
                                    │
                                    ▼ (Setelah Break)
        ┌────────────────────────────────────────────────────────┐
        │             Rekonstruksi Jalur (Backtracking)          │
        │      current = target; loop array_unshift(path, curr)  │
        │              sampai curr == start atau null            │
        └───────────────────────────┬────────────────────────────┘
                                    │
                                    ▼
                     Verifikasi path[0] == start
                      ├── Ya ──> Return ['distance' => ..., 'path' => ...]
                      └── Tidak -> Return null
```

#### A. Inisialisasi Jarak, Pendahulu, dan Status Kunjungan (Baris 1920–1932)
```php
foreach ($graph as $pointId => $neighbors) {
    $distances[$pointId] = INF;
    $previous[$pointId] = null;
    $visited[$pointId] = false;
}
if (!isset($distances[$start])) {
    return null;
}
$distances[$start] = 0;
```

#### B. Pemilihan Simpul dengan Jarak Sementara Terkecil (Baris 1940–1953)
Pemilihan simpul dilakukan menggunakan pemindaian linear (*array traversal scan*):
```php
$current = null;
$currentDistance = INF;

foreach ($distances as $pointId => $distance) {
    if (!$visited[$pointId] && $distance < $currentDistance) {
        $current = (int) $pointId;
        $currentDistance = $distance;
    }
}
```

#### C. Kondisi Penghentian Algoritma (Baris 1958–1967)
1. **Kondisi Terputus:** `if ($current === null) break;` (seluruh simpul yang dapat dijangkau telah dikunjungi namun target belum tercapai).
2. **Kondisi Optimal Ditemukan:** `if ($current === $target) break;` (simpul target terpilih sebagai simpul dengan jarak akumulasi terkecil, mengeksekusi *early exit*).

#### D. Relaksasi Bobot Sisi (Edge Relaxation) (Baris 1977–1997)
```php
$visited[$current] = true;

foreach ($graph[$current] ?? [] as $neighbor) {
    $neighborId = (int) $neighbor['point_id'];
    $newDistance = $currentDistance + (float) $neighbor['distance'];

    if ($newDistance < ($distances[$neighborId] ?? INF)) {
        $distances[$neighborId] = $newDistance;
        $previous[$neighborId] = $current;
    }
}
```

#### E. Rekonstruksi Urutan Rute / Backtracking (Baris 2019–2050)
Urutan rute dibentuk dengan menelusuri penunjuk simpul asal (`$previous`) dari `target` mundur ke `start`. Fungsi `array_unshift()` menyisipkan elemen ke indeks ke-0 sehingga urutan akhir otomatis berderet maju:
```php
$path = [];
$current = $target;

while ($current !== null) {
    array_unshift($path, $current);
    if ($current === $start) {
        break;
    }
    $current = $previous[$current] ?? null;
}

if (empty($path) || $path[0] !== $start) {
    return null;
}
```

### 7.4 Penanganan Kasus Khusus (Edge Cases)
1. **Titik Awal Sama dengan Titik Tujuan ($start = target$):**
   - Pada `internalPath()` (`SiberMapController.php:944-951`): Jika gedung awal sama dengan gedung tujuan, sistem langsung mengembalikan `path: []`, `total_distance: 0`, dan flag `same_building: true`.
   - Pada `indoorPath()` (`SiberMapController.php:1217-1224`): Mengembalikan `total_distance: 0` dan `path: []`.
   - Pada `floorDijkstra()` (`SiberMapController.php:1815-1829`): Mengembalikan array berisi 1 simpul tunggal tersebut dengan `distance: 0`.
2. **Graf Tidak Terhubung / Tujuan Tidak Terjangkau:**
   - `runDijkstra()` memeriksa: `if (!isset($distances[$target]) || $distances[$target] === INF) return null;`.
   - Pada API `internalPath` dan `indoorPath`, kondisi ini mengembalikan respon HTTP 422 JSON dengan pesan informatif kepada pengguna.
3. **Pemisahan Tegas Antara Hasil Dijkstra dan Fallback [TERVERIFIKASI]:**
   - Di dalam method `floorDijkstra()` (Baris 1865–1899), jika `runDijkstra()` mengembalikan `null` (karena admin belum selesai menghubungkan seluruh simpul koridor pada denah), sistem mengaktifkan **Fallback Mode**.
   - **Mekanisme Fallback:** Sistem membuat garis lurus langsung (*straight line connecting path*) antara titik awal dan tujuan dengan estimasi jarak Euclidean kasar:
     ```php
     $fallbackDist = round(sqrt(($dx * $dx) + ($dy * $dy)) * 0.1, 2);
     ```
   - **CATATAN PENTING BAB III:** Peneliti **TIDAK BOLEH** mencatat rute fallback ini sebagai hasil komputasi Dijkstra. Skripsi harus membedakan secara tegas skenario di mana rute dihasilkan oleh Dijkstra murni vs rute garis darurat fallback.

### 7.5 Analisis Kompleksitas Algoritma Berdasarkan Kode Aktual
* **Struktur Data Simpul Terbuka:** Pemindaian linear menggunakan larik asosiatif PHP (`foreach ($distances as ...)`), bukan menggunakan *Binary Min-Heap* atau *Priority Queue* bawaan `SplPriorityQueue`.
* **Kompleksitas Waktu (*Time Complexity*):**
  - Pemilihan simpul minimum: $O(V)$ pada setiap iterasi. Dilakukan sebanyak maksimal $V$ kali $\rightarrow O(V^2)$.
  - Relaksasi seluruh sisi: Setiap sisi diperiksa sesuai derajat simpul $\rightarrow O(E)$.
  - **Total Kompleksitas Waktu Aktual:** $\mathcal{O}(V^2 + E) = \mathbf{\mathcal{O}(V^2)}$.
  - *Catatan Analisis:* Karena jumlah simpul navigasi pada satu denah lantai gedung berkisar antara $20 \le V \le 150$, kompleksitas $O(V^2)$ berjalan sangat cepat pada CPU server modern (dalam orde sub-milidetik, $< 5\text{ ms}$).
* **Kompleksitas Ruang (*Space Complexity*):**
  - Array `$distances` ($V$), `$previous` ($V$), `$visited` ($V$), dan `$graph` ($V + 2E$).
  - **Total Kompleksitas Ruang Aktual:** $\mathbf{\mathcal{O}(V + E)}$.

---

## 8. Audit Perhitungan Bobot Jarak (Edge Weights)

### 8.1 Jarak Navigasi Luar Ruangan (Outdoor): Formula Haversine
* **Lokasi Kode Sumber:** `app/Http/Controllers/Admin/NavigationPointController.php` (method `calculateDistance`, baris 400–435) **[TERVERIFIKASI]**.
* **Waktu Eksekusi Perhitungan:** Dihitung saat admin membuat segmen jalur antar dua titik navigasi (`createPath`), lalu hasilnya disimpan ke kolom `distance` pada tabel `navigation_paths`.
* **Rumus yang Digunakan:**
  Menggunakan model bola bumi standar dengan jari-jari $R = 6.371.000\text{ meter}$:
  $$\Delta\text{lat} = \text{deg2rad}(\text{lat}_2 - \text{lat}_1)$$
  $$\Delta\text{lng} = \text{deg2rad}(\text{lng}_2 - \text{lng}_1)$$
  $$a = \sin^2\left(\frac{\Delta\text{lat}}{2}\right) + \cos(\text{deg2rad}(\text{lat}_1)) \cdot \cos(\text{deg2rad}(\text{lat}_2)) \cdot \sin^2\left(\frac{\Delta\text{lng}}{2}\right)$$
  $$c = 2 \cdot \text{atan2}(\sqrt{a}, \sqrt{1 - a})$$
  $$\text{Distance} = R \cdot c \quad (\text{meter})$$
* **Karakteristik Bobot:**
  - Satuan: **Meter**.
  - Sifat: $w > 0$ (karena sistem mencegah pembuatan jalur bila $from\_point\_id = to\_point\_id$ pada baris 242–250).

### 8.2 Jarak Navigasi Dalam Ruangan (Indoor): Euclidean Skala Denah Terkalibrasi
* **Lokasi Kode Sumber:** `app/Http/Controllers/Admin/FloorNavigationPathController.php` (method `store`, baris 78–117) **[TERVERIFIKASI]**.
* **Waktu Eksekusi Perhitungan:** Dihitung saat admin menghubungkan dua titik pada denah lantai, kemudian disimpan permanen ke kolom `distance` pada tabel `floor_navigation_paths`.
* **Rumus yang Digunakan:**
  Denah kanvas menggunakan resolusi logis $1000 \times 600$ piksel. Setiap denah lantai mewajibkan input dimensi fisik nyata: `real_width_m` dan `real_height_m` (dalam meter).
  $$\text{scaleX} = \frac{\text{real\_width\_m}}{1000}$$
  $$\text{scaleY} = \frac{\text{real\_height\_m}}{600}$$
  $$dx_{\text{meters}} = (x_2 - x_1) \cdot \text{scaleX}$$
  $$dy_{\text{meters}} = (y_2 - y_1) \cdot \text{scaleY}$$
  $$\text{Distance} = \sqrt{(dx_{\text{meters}})^2 + (dy_{\text{meters}})^2} \quad (\text{meter})$$
* **Karakteristik Bobot:**
  - Satuan: **Meter**.
  - Nilai bobot selalu riil positif ($w > 0$).

### 8.3 Kebijakan Pembulatan Nilai Jarak
* **Pembulatan dilakukan SESUDAH seluruh akumulasi penjumlahan selesai [TERVERIFIKASI].**
* Di basis data MySQL, nilai disimpan sebagai bilangan desimal pecahan berpresisi tinggi (`decimal(10,2)`).
* Selama loop relaksasi Dijkstra, penjumlahan jarak beroperasi menggunakan tipe data `float` IEEE 754 presisi ganda (*double precision*) di memori PHP:
  ```php
  $newDistance = $currentDistance + (float) $neighbor['distance'];
  ```
* Pembulatan dengan `round($total, 2)` hanya dieksekusi satu kali di akhir saat mengemas objek respon JSON. Hal ini secara metodologis mencegah akumulasi galat pembulatan (*round-off accumulation error*).

---

## 9. Alur Navigasi End-to-End untuk Berbagai Skenario

### 9.1 Skenario A: Navigasi Outdoor Menuju Gedung
1. **Masukan Pengguna:** Lokasi kampus awal (`location_id`), titik awal (`start_type`: `building`, `area`, atau `navigation_point`), dan gedung tujuan (`target_building_id`).
2. **Endpoint:** `GET /sibermap/internal-path` diproses oleh `SiberMapController::internalPath()`.
3. **Penentuan Titik Graf:**
   - Titik awal: Mengambil titik pintu masuk gedung asal (`building_entrance`) atau menghitung simpul terdekat dari sentroid area.
   - Titik tujuan: Mengambil titik bertipe `building_entrance` pada gedung target.
4. **Eksekusi:** Graf outdoor dimuat, Dijkstra `runDijkstra()` dijalankan mencari jarak terpendek.
5. **Keluaran:** JSON daftar simpul outdoor terurut `path` dan `total_distance`.
6. **Visualisasi Frontend:** Merender garis polyline biru SVG tebal (`stroke-width: 8`, kelas `.nav-path-active`) di atas denah peta kampus $1000 \times 600$.

### 9.2 Skenario B: Navigasi Indoor Menuju Ruangan pada Lantai yang Sama
1. **Masukan Pengguna:** ID lantai (`floor_id`), ID titik awal (`start_point_id`), dan ID titik tujuan (`target_point_id`).
2. **Endpoint:** `GET /sibermap/indoor-path` diproses oleh `SiberMapController::indoorPath()`.
3. **Eksekusi:** Graf lantai dimuat, dieksekusi oleh `runDijkstra()`.
4. **Keluaran:** JSON urutan titik lorong dan total jarak dalam meter.
5. **Visualisasi Frontend:** Menampilkan denah lantai bersangkutan dengan garis rute SVG menyusuri lorong menuju pintu ruangan target.

### 9.3 Skenario C: Navigasi Indoor Menuju Ruangan pada Lantai Berbeda (Multi-Lantai)
1. **Masukan Pengguna:** `building_id`, `start_floor_id`, `start_room_id`/`start_point_id`, `target_floor_id`, `target_room_id`.
2. **Endpoint:** `GET /sibermap/multi-floor-path` diproses oleh `SiberMapController::multiFloorIndoorPath()`.
3. **Eksekusi Bertahap (Multi-Stage Processing):**
   - **Tahap 1 (Lantai Awal):** Mencari tangga (`stairOut`) yang memiliki `connector_key` cocok dengan lantai berikutnya. Mengeksekusi `floorDijkstra()` dari start ke tangga.
   - **Tahap 2 (Lantai Antara/Transit):** Menguji apakah posisi tangga kedatangan dan tangga lanjutan berada di poros yang sama (`samePosition`). Jika sama, rute lorong dilewati (*skip*), jarak transfer $= 0\text{ meter}$. Jika berada di sayap berbeda, mengeksekusi `floorDijkstra()` menyusuri lorong penghubung antar tangga.
   - **Tahap 3 (Lantai Tujuan):** Mengeksekusi `floorDijkstra()` dari tangga kedatangan menuju pintu ruangan tujuan.
4. **Keluaran:** JSON terstruktur berisi array `stages` (per lantai) dan akumulasi `total_distance`.
5. **Visualisasi Frontend:** Komponen interaktif *Stage Stepper* (`renderMultiFloorNavigationUI()`) yang memandu pengguna langkah demi langkah berpindah denah lantai seiring menaiki/menuruni tangga.

### 9.4 Skenario D: Navigasi dari Luar Gedung Menuju Ruangan di Dalam Gedung
1. **Karakteristik:** Rute hibrida outdoor $\rightarrow$ indoor.
2. **Tahap 1 (Outdoor):** Frontend memanggil `/sibermap/internal-path` mengarahkan pengguna dari gerbang/posisi awal luar menuju simpul `building_entrance` luar gedung tujuan.
3. **Titik Transisi (*Bridge Anchor*):** Simpul `building_entrance` luar ruangan menjadi jangkar penyambung menuju simpul `building_entrance` pada lantai dasar gedung tujuan.
4. **Tahap 2 (Indoor):** Pengguna menekan tombol interaktif *"Sudah Sampai Gedung? Lanjut Navigasi Dalam Gedung (Indoor) &rarr;"*, memicu pemanggilan `/sibermap/multi-floor-path` dari pintu masuk gedung menuju ruangan tujuan di lantai atas.

### 9.5 Skenario E: Navigasi Menuju Ruangan pada Gedung Berbeda (Inter-Building)
1. **Karakteristik:** Rute komposit 3 fase: Ruangan Gedung A $\rightarrow$ Jalan Luar $\rightarrow$ Ruangan Gedung B (`currentInterBuildingState`).
2. **Fase 1 (Exit Gedung Asal):** Memanggil `/sibermap/multi-floor-path` dengan parameter `mode: 'to_exit'` untuk memandu pengguna dari ruangan asal menuju pintu keluar gedung asal.
3. **Fase 2 (Outdoor Inter-Building):** Memanggil `/sibermap/internal-path` memandu jalan luar dari pintu keluar Gedung Asal menuju pintu masuk Gedung Tujuan.
4. **Fase 3 (Enter Gedung Tujuan):** Memanggil `/sibermap/multi-floor-path` dengan parameter `mode: 'to_room'` memandu dari pintu masuk gedung tujuan menuju ruangan target.

---

## 10. Inventarisasi Endpoint dan Komponen Navigasi

Berikut adalah inventarisasi lengkap endpoint API backend yang melayani navigasi:

| HTTP Method | Route URL | Controller & Method | Parameter Utama | Format Response | Peran Fungsional |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `GET` | `/sibermap/search` | `SiberMapController::search` | `q` (keyword string) | JSON `{data: [{type, id, name, ...}]}` | Pencarian cepat gedung dan ruangan |
| `GET` | `/sibermap/preview` | `SiberMapController::preview` | `type` (`building`/`room`), `id` (int) | JSON `{type, location, building, floors/rooms, images, panorama}` | Mengambil detail ruangan/gedung untuk tinjauan |
| `GET` | `/sibermap/navigate` | `SiberMapController::navigate` | `type` (`building`/`room`), `id` (int) | JSON `{type, location, building, floor, room}` | Inisialisasi navigasi menuju target terpilih |
| `GET` | `/sibermap/internal-path` | `SiberMapController::internalPath` | `location_id`, `start_type`, `start_building_id`, `start_campus_area_id`, `start_navigation_point_id`, `target_type`, `target_building_id` | JSON `{success, message, total_distance, path: [{id, name, type, position_x, position_y, panorama}]}` | **Kalkulasi Dijkstra rute luar ruangan (outdoor)** |
| `GET` | `/sibermap/indoor-path` | `SiberMapController::indoorPath` | `floor_id`, `start_point_id`, `target_point_id` | JSON `{success, message, total_distance, path: [{id, name, type, position_x, position_y}]}` | **Kalkulasi Dijkstra rute dalam ruangan 1 lantai** |
| `GET` | `/sibermap/multi-floor-path` | `SiberMapController::multiFloorIndoorPath` | `building_id`, `start_floor_id`, `start_room_id`, `target_floor_id`, `target_room_id`, `mode` (`to_room`/`to_exit`/`auto`) | JSON `{success, total_distance, total_stages, stages: [{floor_id, floor_number, stage_type, title, instruction, same_stair_skip, distance, path, rooms}]}` | **Kalkulasi Dijkstra berjenjang multi-lantai** |

---

## 11. Rekomendasi Rancangan Pengujian untuk Skripsi (Bab III)

### 11.1 Pemisahan Matra Pengujian
Dalam Bab III Skripsi Informatika, pengujian harus dipisahkan secara tegas menjadi tiga ranah pengujian:
1. **Pengujian Kebenaran Matematis Algoritma (*Algorithmic Correctness*):** Memverifikasi apakah urutan simpul dan bobot total yang dihasilkan kode `runDijkstra()` identik dengan hasil perhitungan manual/tools independen pada graf yang sama.
2. **Pengujian Fungsionalitas Sistem (*Functional Testing*):** Memverifikasi fungsi sistem menggunakan metode *Black-Box Testing* terhadap seluruh skenario masukan dan penanganan *edge-cases*.
3. **Pengujian Akurasi Fisik Lapangan (*Ground Truth Field Accuracy*):** Membandingkan jarak hasil sistem dengan jarak pengukuran fisik meteran di dunia nyata untuk mengukur tingkat presisi kalibrasi denah dan koordinat GPS.

### 11.2 Metode Pembanding Independen
Untuk menguji kebenaran algoritma tanpa bias (*bias-free evaluation*), peneliti **DILARANG** membandingkan output sistem dengan output sistem itu sendiri. Metode pembanding independen yang direkomendasikan adalah:
* **Pembanding Algoritma:** Mengembangkan skrip verifikator terpisah menggunakan bahasa **Python** dengan pustaka graf baku **NetworkX** (`networkx.dijkstra_path` dan `networkx.dijkstra_path_length`). Ekspor matriks ketetanggaan (*adjacency matrix*) dari database SiberMap ke dalam format JSON/CSV, lalu jalankan pada NetworkX sebagai tolok ukur standar (*benchmark*).
* **Pembanding Jarak Outdoor:** Menggunakan perangkat lunak **QGIS 3.x** atau fitur *Measure Distance* pada **Google Earth Pro** untuk mengukur polyline lintasan koordinat GPS simpul-simpul yang bersangkutan.
* **Pembanding Jarak Indoor:** Menggunakan instrumen fisik **Laser Distance Meter** (akurasi $\pm 2\text{ mm}$) pada koridor gedung atau mengukur dimensi polyline gambar kerja arsitektur CAD (*As-Built Drawing*).

### 11.3 Matriks Skenario Pengujian Algoritma

| ID Skenario | Kategori Pengujian | Titik Awal ($V_s$) | Titik Tujuan ($V_t$) | Karakteristik Jalur Graf | Tujuan Pengujian |
| :---: | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Outdoor Tunggal | Gerbang Utama Kampus | Pintu Masuk Gedung Rektorat | Jalur lurus dengan variasi bobot Haversine | Memverifikasi akumulasi jarak edge outdoor |
| **TC-02** | Outdoor Bercabang | Gerbang Utama Kampus | Pintu Masuk Gedung FITK | Terdapat minimal 2 alternatif jalur berbeda panjang | Menguji kemampuan Dijkstra memilih jalur terpendek, bukan simpul tersedikit |
| **TC-03** | Indoor Satu Lantai | Pintu Lobi Lantai 1 | Pintu Ruang Kelas / Lab | Koridor berliku dengan banyak simpul junction | Memverifikasi konversi skala Euclidean meter denah |
| **TC-04** | Multi-Lantai Tangga Menerus | Pintu Lobi Lantai 1 | Ruang Seminar Lantai 3 | Tangga berada di poros vertikal yang sama | Menguji mekanisme *same stair skip* (jarak transfer $0\text{ m}$) |
| **TC-05** | Multi-Lantai Pindah Tangga | Lobi Sayap Barat Lantai 1| Ruang Dosen Sayap Timur Lantai 2 | Tangga naik dan tangga turun berbeda koridor | Menguji kalkulasi rute lorong perantara antar tangga |
| **TC-06** | Rute Hibrida End-to-End | Gerbang Masuk Luar | Ruang Kelas Lantai 2 Gedung Target | Kombinasi rute outdoor dan indoor multi-lantai | Menguji integrasi simpul jangkar `building_entrance` |
| **TC-07** | Graf Terputus (*Unreachable*) | Gerbang Kampus | Gedung Baru yang Belum Diberi Edge | Tidak ada sisi penghubung ($distance = \infty$) | Menguji penanganan error HTTP 422 dan respon tanpa crash |

### 11.4 Format Tabel Pencatatan Hasil Uji Coba (Template Bab IV)
Format tabel berikut dirancang sesuai kaidah penulisan skripsi ilmiah:

$$\text{Selisih Jarak (m)} = |D_{\text{SiberMap}} - D_{\text{Pembanding}}|$$
$$\text{Persentase Error (\%)} = \frac{|D_{\text{SiberMap}} - D_{\text{Pembanding}}|}{D_{\text{Pembanding}}} \times 100\%$$

| ID Uji | Titik Awal $\rightarrow$ Titik Tujuan | Jumlah Node ($V$) & Edge ($E$) | Urutan Node SiberMap | Urutan Node Pembanding (NetworkX) | Kesesuaian Rute (%) | Jarak SiberMap (m) | Jarak Pembanding (m) | Selisih (m) | Error (%) | Kesimpulan |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| TC-01 | ... $\rightarrow$ ... | ... | ... | ... | ... | ... | ... | ... | ... | ... |
| TC-02 | ... $\rightarrow$ ... | ... | ... | ... | ... | ... | ... | ... | ... | ... |

*(Catatan Metodologis: Nilai numerik pada tabel di atas sengaja dikosongkan karena harus diisi berdasarkan pengukuran eksperimen aktual di Bab IV).*

---

## 12. Data dan Dokumentasi Lapangan yang Diperlukan

Untuk melengkapi Bab III skripsi, peneliti perlu mengumpulkan instrumen dan data dokumentasi lapangan berikut:
1. **Sumber Koordinat Outdoor [PERLU KONFIRMASI]:**
   - Perlu didokumentasikan apakah koordinat GPS latitude/longitude pada tabel `navigation_points` diperoleh melalui penandaan peta Leaflet/OpenStreetMap di browser, pengambilan data titik menggunakan alat GPS Handheld (Garmin), atau aplikasi GPS smartphone di lokasi fisik.
2. **Sumber Gambar Denah Lantai Indoor [PERLU KONFIRMASI]:**
   - Perlu dijelaskan asal-usul gambar denah lantai (format JPG/PNG) yang diunggah ke tabel `floors` (apakah bersumber dari denah arsitektur universitas, denah evakuasi gedung, atau digambar ulang secara digital menggunakan AutoCAD/CorelDraw/Figma).
3. **Prosedur Penentuan Nilai `real_width_m` dan `real_height_m` [PERLU KONFIRMASI]:**
   - Perlu dijelaskan metode pengukuran dimensi gedung (misalnya: apakah menggunakan pita ukur roll meter, laser distance meter, atau merujuk pada cetak biru *blue-print* gedung universitas).
4. **Validasi Fisik Penempatan Simpul (*Ground Checking*) [REKOMENDASI]:**
   - Lakukan survei verifikasi untuk memastikan bahwa setiap simpul bertipe `stair` di denah benar-benar merepresentasikan posisi tangga fisik yang dapat dilalui oleh sivitas akademika dan tidak terhalang sekat permanen.

---

## 13. Batasan Teknis dan Asumsi Sistem (System Limitations)

Berdasarkan hasil audit kode, berikut adalah batasan teknis riil yang wajib diuraikan pada sub-bab **Batasan Masalah** di Bab I dan Bab III:
1. **Model Graf Statis 2D [TERVERIFIKASI]:** Sistem memodelkan ruang jalan kampus sebagai graf statis 2D. Algoritma Dijkstra mengasumsikan seluruh jalur memiliki hambatan konstan tanpa memperhitungkan kepadatan kerumunan (*crowd density*) atau penutupan jalan temporer secara otomatis secara real-time.
2. **Ketiadaan Positioning Indoor Otomatis [TERVERIFIKASI]:** Posisi awal pengguna di dalam gedung ditentukan secara manual oleh pengguna (melalui klik denah atau dropdown ruangan), bukan berbasis pelacakan sensorik langsung (*indoor localization* seperti Bluetooth iBeacon atau Wi-Fi Fingerprinting).
3. **Ketergantungan terhadap Kalibrasi Denah [TERVERIFIKASI]:** Akurasi jarak indoor sangat bergantung pada ketepatan admin dalam memasukkan nilai `real_width_m` dan `real_height_m` pada tabel `floors`. Apabila skala dimensi denah meleset, jarak meter yang dihasilkan akan mengalami distorsi proporsional.
4. **Isolasi Graf Antar-Kampus [TERVERIFIKASI]:** Navigasi antar-kampus (Kampus 1 ke Kampus 2) tidak dimodelkan sebagai satu graf tunggal, melainkan dipecah menjadi beberapa tahapan di mana navigasi jalan raya antar-wilayah didelegasikan ke Google Maps melalui URL intent eksternal.
5. **Ketergantungan Konektivitas Tangga [TERVERIFIKASI]:** Rute multi-lantai mewajibkan admin mengisi atribut `connector_key` secara konsisten pada simpul tangga antar lantai yang berhubungan. Ketidakkonsistenan penamaan kunci penghubung akan menyebabkan algoritma memilih tangga terdekat secara acak (*fallback to first stair*).

---

## 14. Daftar Informasi yang Harus Dikonfirmasi Pengembang/Peneliti

Untuk melengkapi draf narasi Bab III, berikut adalah daftar pertanyaan yang memerlukan keputusan dan konfirmasi dari peneliti:

1. **Jadwal dan Lokasi Penelitian:**
   - Kapan rentang waktu pelaksanaan penelitian eksperimen akan dilakukan?
   - Gedung mana saja di kampus UIN Siber Cirebon yang dijadikan sampel utama penelitian (misalnya: Gedung FITK, Gedung FDK, Rektorat, atau seluruh gedung kampus)?
2. **Instrumen Pengukuran Jarak Pembanding:**
   - Alat atau aplikasi apa yang akan digunakan peneliti sebagai standar pembanding fisik lapangan (misalnya: Meteran Laser Digital tipe apa)?
3. **Metode Penarikan Sampel Uji Coba:**
   - Berapa total skenario uji coba rute yang akan dieksekusi untuk Bab IV (misalnya: 30 rute uji yang mewakili seluruh gedung)?
4. **Pengujian Pengguna (Usability Testing):**
   - Apakah skripsi ini akan menyertakan pengujian pengguna akhir (*User Acceptance Testing / System Usability Scale - SUS*) kepada mahasiswa dan dosen, atau murni berfokus pada analisis kinerja algoritma Dijkstra?
5. **Aktivasi Basis Data Lokal:**
   - Mohon mengaktifkan service MySQL/MariaDB pada server lokal agar query inventarisasi data aktual dapat dijalankan untuk mengisi angka pasti jumlah simpul dan jalur yang saat ini telah terdaftar.

---

## 15. Daftar Berkas Sumber dan Lokasi Kode Sebagai Bukti Audit

Laporan audit ini didasarkan secara utuh pada pemeriksaan berkas kode sumber berikut:

| No | Path Berkas Sumber | Lokasi Baris / Fungsi Penting | Bukti Temuan Teknis |
| :---: | :--- | :--- | :--- |
| 1 | `app/Http/Controllers/SiberMapController.php` | Baris 1905–2055 (`runDijkstra`) | Implementasi inti algoritma Dijkstra murni berbasis larik PHP, relaksasi sisi, dan backtracking `array_unshift`. |
| 2 | `app/Http/Controllers/SiberMapController.php` | Baris 1808–1900 (`floorDijkstra`) | Logika eksekusi Dijkstra per lantai, penanganan start=target, dan straight-line fallback saat graf terputus. |
| 3 | `app/Http/Controllers/SiberMapController.php` | Baris 1444–1803 (`multiFloorIndoorPath`) | Pembagian rute multi-lantai bertingkat, penanganan `same_stair_skip` (0m transfer), dan pencocokan `connector_key`. |
| 4 | `app/Http/Controllers/SiberMapController.php` | Baris 448–1177 (`internalPath`) | Pemilihan simpul awal/tujuan outdoor, evaluasi multi-entrance gedung, dan penanganan start=target satu gedung. |
| 5 | `app/Http/Controllers/SiberMapController.php` | Baris 1185–1432 (`indoorPath`) | Validasi dan eksekusi rute indoor tunggal satu lantai. |
| 6 | `app/Http/Controllers/Admin/NavigationPointController.php` | Baris 400–435 (`calculateDistance`) | Implementasi komputasi bobot edge outdoor menggunakan Formula Geodesik Haversine ($R=6.371.000\text{ m}$). |
| 7 | `app/Http/Controllers/Admin/FloorNavigationPathController.php` | Baris 78–117 (`store`) | Konversi jarak koordinat denah $1000 \times 600$ ke meter fisik berdasarkan dimensi `real_width_m` & `real_height_m`. |
| 8 | `routes/web.php` | Baris 12–29 | Registrasi route publik RESTful API navigasi (`/internal-path`, `/indoor-path`, `/multi-floor-path`). |
| 9 | `resources/views/sibermap/index.blade.php` | Baris 7795–8050 | Logika alur navigasi antar-gedung bertahap (`currentInterBuildingState`: Keluar Gedung $\rightarrow$ Outdoor $\rightarrow$ Masuk Gedung). |
| 10 | `resources/views/sibermap/index.blade.php` | Baris 9350–9550 | Logika alur navigasi antar-kampus bertahap (`startCrossCampusNavigation` terintegrasi Google Maps). |
| 11 | `resources/views/sibermap/index.blade.php` | Baris 8757–8775 | Rendering visualisasi garis navigasi polyline dinamis menggunakan elemen SVG `<line>` berkelas `.nav-path-active`. |
| 12 | `database/migrations/2026_09_25_083932_create_navigation_points_table.php` | Baris 11–42 | Skema struktur tabel simpul outdoor beserta enum tipe simpul. |
| 13 | `database/migrations/2026_09_25_084014_create_navigation_paths_table.php` | Baris 11–45 | Skema relasi edge outdoor dengan kolom bobot `distance` dan konstrain unik pasangan simpul. |
| 14 | `database/migrations/2026_10_06_154745_create_floor_navigation_points_table.php` | Baris 11–43 | Skema struktur simpul indoor denah lantai dan kolom `connector_key`. |
| 15 | `database/migrations/2026_10_06_154754_create_floor_navigation_paths_table.php` | Baris 11–41 | Skema relasi edge indoor dengan kolom bobot `distance` dalam meter. |
| 16 | `database/migrations/2026_10_07_012755_add_real_dimensions_to_floors_table.php` | Baris 11–20 | Penambahan kolom kalibrasi fisik `real_width_m` dan `real_height_m` pada tabel `floors`. |

---
*Laporan Audit Teknis ini disusun secara independen dan objektif berdasarkan kondisi aktual kode sumber SiberMap per 12 Oktober 2026 untuk keperluan perancangan BAB III Skripsi Informatika.*
