<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campus_areas', function (Blueprint $table) {
            $table->id();

            // Relasi ke lokasi/kampus
            $table->foreignId('location_id')
                ->constrained('locations')
                ->cascadeOnDelete();

            // Nama area
            // Contoh: Parkiran Utama, Taman Fakultas, Lapangan Tengah
            $table->string('name');

            // Jenis area
            // parking, garden, field, open_area, other
            $table->enum('type', [
                'parking',
                'garden',
                'field',
                'open_area',
                'other',
            ]);

            // Posisi dan ukuran pada canvas denah kampus
            // Canvas kampus: 1000 x 600
            $table->decimal('position_x', 10, 2)->default(0);
            $table->decimal('position_y', 10, 2)->default(0);
            $table->decimal('width', 10, 2)->default(200);
            $table->decimal('height', 10, 2)->default(100);

            // Keterangan tambahan
            $table->text('description')->nullable();

            // Aktif / tidak aktif
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campus_areas');
    }
};
