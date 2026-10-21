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
        Schema::create('room_panoramas', function (Blueprint $table) {
            $table->id();

            // Relasi ke ruangan
            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            // File panorama 360°
            $table->string('panorama');

            // Informasi panorama
            $table->string('title')->nullable();
            $table->text('description')->nullable();

            // Urutan panorama jika satu ruangan memiliki beberapa panorama
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_panoramas');
    }
};
