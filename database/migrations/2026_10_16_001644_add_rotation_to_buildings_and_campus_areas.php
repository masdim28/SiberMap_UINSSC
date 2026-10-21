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
        if (! Schema::hasColumn('buildings', 'rotation')) {
            Schema::table('buildings', function (Blueprint $table) {
                $table->decimal('rotation', 8, 2)->default(0)->after('height');
            });
        }

        if (! Schema::hasColumn('campus_areas', 'rotation')) {
            Schema::table('campus_areas', function (Blueprint $table) {
                $table->decimal('rotation', 8, 2)->default(0)->after('height');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('buildings', 'rotation')) {
            Schema::table('buildings', function (Blueprint $table) {
                $table->dropColumn('rotation');
            });
        }

        if (Schema::hasColumn('campus_areas', 'rotation')) {
            Schema::table('campus_areas', function (Blueprint $table) {
                $table->dropColumn('rotation');
            });
        }
    }
};
