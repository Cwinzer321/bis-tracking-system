<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if table exists, if not create it
        if (!Schema::hasTable('driver_locations')) {
            Schema::create('driver_locations', function (Blueprint $table) {
                $table->id('id');
                $table->string('driver_id', 100);
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->decimal('accuracy', 8, 2)->nullable();
                $table->decimal('altitude', 8, 2)->nullable();
                $table->decimal('speed', 8, 2)->nullable();
                $table->decimal('heading', 8, 2)->nullable();
                $table->timestamp('timestamp')->useCurrent();
                $table->boolean('is_moving')->default(true);
                $table->text('address')->nullable();
                $table->string('zone_id', 100)->nullable();
                $table->string('zone_name', 255)->nullable();
                $table->boolean('is_restricted_zone')->default(false);
                $table->unsignedBigInteger('id_tracking')->nullable();

                // Foreign key constraints
                $table->foreign('id_tracking', 'fk_driver_tracking')->references('id_tracking')->on('tracking')->onDelete('set null');
            });
        }

        // Create indexes if they don't exist
        Schema::table('driver_locations', function (Blueprint $table) {
            if (!Schema::hasIndex('driver_locations', 'driver_locations_driver_id_index')) {
                $table->index('driver_id');
            }
            if (!Schema::hasIndex('driver_locations', 'driver_locations_timestamp_index')) {
                $table->index('timestamp');
            }
            if (!Schema::hasIndex('driver_locations', 'driver_locations_zone_id_index')) {
                $table->index('zone_id');
            }
            if (!Schema::hasIndex('driver_locations', 'idx_driver_locations_coordinates')) {
                $table->index(['latitude', 'longitude'], 'idx_driver_locations_coordinates');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_locations');
    }
};
