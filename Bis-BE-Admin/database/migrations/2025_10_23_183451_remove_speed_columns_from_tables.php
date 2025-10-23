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
        // Remove speed column from driver_locations table
        if (Schema::hasColumn('driver_locations', 'speed')) {
            Schema::table('driver_locations', function (Blueprint $table) {
                $table->dropColumn('speed');
            });
        }

        // Remove average_speed column from sopir table
        if (Schema::hasColumn('sopir', 'average_speed')) {
            Schema::table('sopir', function (Blueprint $table) {
                $table->dropColumn('average_speed');
            });
        }

        // Remove average_speed column from tracking table
        if (Schema::hasColumn('tracking', 'average_speed')) {
            Schema::table('tracking', function (Blueprint $table) {
                $table->dropColumn('average_speed');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back speed column to driver_locations table
        Schema::table('driver_locations', function (Blueprint $table) {
            $table->decimal('speed', 8, 2)->nullable();
        });

        // Add back average_speed column to sopir table
        Schema::table('sopir', function (Blueprint $table) {
            $table->decimal('average_speed', 5, 2)->default(0);
        });

        // Add back average_speed column to tracking table
        Schema::table('tracking', function (Blueprint $table) {
            $table->decimal('average_speed', 5, 2)->default(0);
        });
    }
};
