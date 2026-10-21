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
        Schema::create('room_images', function (Blueprint $table) {
            $table->id();

            // Relasi ke ruangan
            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            // Lokasi file foto
            $table->string('image');

            // Keterangan foto
            $table->string('caption')->nullable();

            // Urutan tampilan foto
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_images');
    }
};
