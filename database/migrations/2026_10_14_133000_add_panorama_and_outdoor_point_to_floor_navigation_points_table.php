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
        Schema::table('floor_navigation_points', function (Blueprint $table) {
            $table->string('panorama')->nullable()->after('connector_key');
            $table->foreignId('outdoor_point_id')
                ->nullable()
                ->after('room_id')
                ->constrained('navigation_points')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('floor_navigation_points', function (Blueprint $table) {
            $table->dropForeign(['outdoor_point_id']);
            $table->dropColumn(['outdoor_point_id', 'panorama']);
        });
    }
};
