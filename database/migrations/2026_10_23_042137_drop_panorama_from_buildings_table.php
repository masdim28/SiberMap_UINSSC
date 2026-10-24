<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hapus tabel khusus building_panoramas jika pernah dibuat sebelumnya
        if (Schema::hasTable('building_panoramas')) {
            Schema::dropIfExists('building_panoramas');
        }

        // Hapus kolom panorama pada tabel buildings beserta file fisiknya
        if (Schema::hasColumn('buildings', 'panorama')) {
            try {
                $panoramas = DB::table('buildings')
                    ->whereNotNull('panorama')
                    ->where('panorama', '!=', '')
                    ->pluck('panorama');

                foreach ($panoramas as $file) {
                    if ($file && Storage::disk('public')->exists($file)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            } catch (Throwable $e) {
                // Abaikan bila storage belum terkonfigurasi
            }

            Schema::table('buildings', function (Blueprint $table) {
                $table->dropColumn('panorama');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('buildings', 'panorama')) {
            Schema::table('buildings', function (Blueprint $table) {
                $table->string('panorama')->nullable()->after('image');
            });
        }
    }
};
