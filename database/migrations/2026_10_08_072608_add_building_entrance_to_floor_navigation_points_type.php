<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE floor_navigation_points MODIFY COLUMN type ENUM('room_door', 'path', 'junction', 'stair', 'lift', 'building_entrance') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE floor_navigation_points MODIFY COLUMN type ENUM('room_door', 'path', 'junction', 'stair', 'lift') NOT NULL");
    }
};
