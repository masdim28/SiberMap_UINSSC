<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_points', function (Blueprint $table) {
            $table->id();

            $table->foreignId('location_id')
                ->constrained('locations')
                ->cascadeOnDelete();

            $table->foreignId('building_id')
                ->nullable()
                ->constrained('buildings')
                ->nullOnDelete();

            $table->string('name');

            $table->enum('type', [
                'campus_entrance',
                'campus_exit',
                'building_entrance',
                'junction',
            ]);

            /*
             * Posisi relatif terhadap canvas denah kampus.
             * Canvas kita sekarang menggunakan 1000 x 600.
             */
            $table->decimal('position_x', 10, 2);
            $table->decimal('position_y', 10, 2);

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_points');
    }
};
