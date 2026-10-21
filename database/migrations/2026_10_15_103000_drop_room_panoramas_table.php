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
        if (Schema::hasTable('room_panoramas')) {
            // Hapus file fisik panorama ruangan jika ada
            try {
                $panoramas = DB::table('room_panoramas')->pluck('panorama');
                foreach ($panoramas as $file) {
                    if ($file && Storage::disk('public')->exists($file)) {
                        Storage::disk('public')->delete($file);
                    }
                }
            } catch (Throwable $e) {
                // Abaikan jika storage belum terkonfigurasi saat rollback/migrasi
            }

            Schema::dropIfExists('room_panoramas');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('room_panoramas')) {
            Schema::create('room_panoramas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')
                    ->constrained('rooms')
                    ->cascadeOnDelete();
                $table->string('panorama');
                $table->string('title')->nullable();
                $table->text('description')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }
};
