<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('floors', function (Blueprint $table) {
            $table->decimal('real_width_m', 10, 2)
                ->nullable()
                ->after('name');

            $table->decimal('real_height_m', 10, 2)
                ->nullable()
                ->after('real_width_m');
        });
    }

    public function down(): void
    {
        Schema::table('floors', function (Blueprint $table) {
            $table->dropColumn([
                'real_width_m',
                'real_height_m',
            ]);
        });
    }
};
