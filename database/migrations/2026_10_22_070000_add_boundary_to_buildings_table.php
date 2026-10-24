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
        if (! Schema::hasColumn('buildings', 'boundary')) {
            Schema::table('buildings', function (Blueprint $table) {
                $table->json('boundary')->nullable()->after('rotation');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('buildings', 'boundary')) {
            Schema::table('buildings', function (Blueprint $table) {
                $table->dropColumn('boundary');
            });
        }
    }
};
