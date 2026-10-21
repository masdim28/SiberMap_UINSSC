<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floor_navigation_points', function (Blueprint $table) {
            $table->id();

            // Lantai tempat titik navigasi berada
            $table->foreignId('floor_id')
                ->constrained('floors')
                ->cascadeOnDelete();

            // Nama titik
            $table->string('name');

            // Jenis titik navigasi
            $table->enum('type', [
                'room_door',
                'path',
                'junction',
                'stair',
                'lift',
            ]);

            // Posisi pada denah lantai 1000 x 600
            $table->decimal('position_x', 10, 2)->default(0);
            $table->decimal('position_y', 10, 2)->default(0);

            // Untuk menghubungkan tangga/lift
            // yang sama antar lantai
            $table->string('connector_key')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floor_navigation_points');
    }
};
