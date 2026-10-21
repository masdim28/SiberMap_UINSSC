<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floor_navigation_paths', function (Blueprint $table) {
            $table->id();

            // Lantai tempat jalur berada
            $table->foreignId('floor_id')
                ->constrained('floors')
                ->cascadeOnDelete();

            // Titik awal dan tujuan
            $table->foreignId('from_point_id')
                ->constrained('floor_navigation_points')
                ->cascadeOnDelete();

            $table->foreignId('to_point_id')
                ->constrained('floor_navigation_points')
                ->cascadeOnDelete();

            // Bobot edge untuk algoritma Dijkstra
            $table->decimal('distance', 10, 2);

            $table->boolean('status')->default(true);

            $table->timestamps();

            // Satu koneksi yang sama tidak boleh dibuat dua kali
            $table->unique([
                'from_point_id',
                'to_point_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floor_navigation_paths');
    }
};
