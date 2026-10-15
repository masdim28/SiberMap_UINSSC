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
            $table->decimal('width', 10, 2)->nullable()->after('position_y');
            $table->decimal('height', 10, 2)->nullable()->after('width');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('floor_navigation_points', function (Blueprint $table) {
            $table->dropColumn(['width', 'height']);
        });
    }
};
