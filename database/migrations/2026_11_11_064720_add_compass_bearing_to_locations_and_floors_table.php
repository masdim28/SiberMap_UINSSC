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
        Schema::table('locations', function (Blueprint $table) {
            $table->decimal('compass_bearing', 5, 2)->default(0)->after('radius');
        });

        Schema::table('floors', function (Blueprint $table) {
            $table->decimal('compass_bearing', 5, 2)->nullable()->default(null)->after('real_height_m');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('floors', function (Blueprint $table) {
            $table->dropColumn('compass_bearing');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn('compass_bearing');
        });
    }
};
