<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_paths', function (Blueprint $table) {
            $table->id();

            $table->foreignId('location_id')
                ->constrained('locations')
                ->cascadeOnDelete();

            $table->foreignId('from_point_id')
                ->constrained('navigation_points')
                ->cascadeOnDelete();

            $table->foreignId('to_point_id')
                ->constrained('navigation_points')
                ->cascadeOnDelete();

            /*
             * Jarak relatif/aktual jalur.
             * Bisa digunakan nanti untuk menentukan
             * jalur terpendek.
             */
            $table->decimal('distance', 10, 2)->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();

            /*
             * Mencegah relasi titik yang sama
             * dibuat berkali-kali.
             */
            $table->unique([
                'from_point_id',
                'to_point_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_paths');
    }
};
