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
        if (!Schema::hasTable('violations')) {
            Schema::create('violations', function (Blueprint $table) {
                $table->id('id');
                $table->string('driver_id', 100);
                $table->unsignedBigInteger('location_id');
                $table->string('violation_type', 50);
                $table->string('zone_id', 100)->nullable();
                $table->string('zone_name', 255)->nullable();
                $table->decimal('duration_minutes', 8, 2)->nullable();
                $table->enum('severity', ['low', 'medium', 'high'])->default('medium');
                $table->enum('status', ['pending', 'acknowledged', 'resolved'])->default('pending');
                $table->text('reason')->nullable();
                $table->text('admin_notes')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('resolved_at')->nullable();

                // Foreign key constraints
                $table->foreign('location_id', 'fk_violation_location')->references('id')->on('driver_locations')->onDelete('cascade');
            });
        }

        // Create indexes if they don't exist
        Schema::table('violations', function (Blueprint $table) {
            if (!Schema::hasIndex('violations', 'violations_driver_id_index')) {
                $table->index('driver_id');
            }
            if (!Schema::hasIndex('violations', 'violations_location_id_index')) {
                $table->index('location_id');
            }
            if (!Schema::hasIndex('violations', 'violations_zone_id_index')) {
                $table->index('zone_id');
            }
            if (!Schema::hasIndex('violations', 'violations_status_index')) {
                $table->index('status');
            }
            if (!Schema::hasIndex('violations', 'violations_created_at_index')) {
                $table->index('created_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('violations');
    }
};
