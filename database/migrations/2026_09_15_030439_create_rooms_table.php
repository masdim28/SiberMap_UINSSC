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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            // Relasi ke lantai
            $table->foreignId('floor_id')
                ->constrained('floors')
                ->cascadeOnDelete();

            // Informasi ruangan
            $table->string('room_number');
            $table->string('name')->nullable();
            $table->text('description')->nullable();

            // Informasi tambahan ruangan
            $table->unsignedInteger('capacity')->nullable();
            $table->text('facilities')->nullable();

            // Posisi dan ukuran ruangan pada denah lantai
            $table->decimal('position_x', 10, 2)->default(0);
            $table->decimal('position_y', 10, 2)->default(0);
            $table->decimal('width', 10, 2)->default(100);
            $table->decimal('height', 10, 2)->default(80);

            // Status ruangan
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
