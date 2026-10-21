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
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();

            // Relasi ke lokasi kampus
            $table->foreignId('location_id')
                ->constrained('locations')
                ->cascadeOnDelete();

            // Informasi gedung
            $table->string('name');
            $table->string('code')->nullable();
            $table->text('description')->nullable();

            // Koordinat gedung
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Posisi dan ukuran gedung pada denah kampus
            $table->decimal('position_x', 10, 2)->default(0);
            $table->decimal('position_y', 10, 2)->default(0);
            $table->decimal('width', 10, 2)->default(150);
            $table->decimal('height', 10, 2)->default(100);

            // Media gedung
            $table->string('image')->nullable();
            $table->string('panorama')->nullable();

            // Status gedung
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
