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
        if (!Schema::hasTable('tracking')) {
            Schema::create('tracking', function (Blueprint $table) {
                $table->id('id_tracking');
                $table->unsignedBigInteger('id_sopir');
                $table->unsignedBigInteger('id_bus');
                $table->timestamp('waktu_mulai')->default(DB::raw('CURRENT_TIMESTAMP'));
                $table->timestamp('waktu_selesai')->nullable();
                $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
                $table->string('rute', 100)->nullable();
                $table->string('tujuan', 100)->nullable();
                $table->decimal('total_distance', 10, 2)->default(0.00);
                $table->decimal('average_speed', 5, 2)->default(0.00);
                $table->integer('total_violations')->default(0);
                $table->text('notes')->nullable();
                $table->string('no_polisi', 20)->nullable();
                $table->timestamps();

                // Foreign key constraints
                $table->foreign('id_sopir', 'fk_tracking_sopir')->references('id_sopir')->on('sopir')->onDelete('cascade');
                $table->foreign('id_bus', 'fk_tracking_bus')->references('id_bus')->on('bus')->onDelete('cascade');
            });
        }

        // Add missing columns if they don't exist
        Schema::table('tracking', function (Blueprint $table) {
            if (!Schema::hasColumn('tracking', 'driver_name')) {
                $table->string('driver_name', 255)->nullable()->after('id_sopir');
            }
            if (!Schema::hasColumn('tracking', 'driver_id')) {
                $table->string('driver_id', 255)->nullable()->after('driver_name');
            }
            if (!Schema::hasColumn('tracking', 'bus_number')) {
                $table->string('bus_number', 50)->nullable()->after('driver_id');
            }
            if (!Schema::hasColumn('tracking', 'phone_number')) {
                $table->string('phone_number', 20)->nullable()->after('bus_number');
            }
            if (!Schema::hasColumn('tracking', 'destination')) {
                $table->string('destination', 255)->nullable()->after('tujuan');
            }
        });

        // Create indexes
        Schema::table('tracking', function (Blueprint $table) {
            if (!Schema::hasIndex('tracking', 'tracking_id_sopir_index')) {
                $table->index('id_sopir');
            }
            if (!Schema::hasIndex('tracking', 'tracking_id_bus_index')) {
                $table->index('id_bus');
            }
            if (!Schema::hasIndex('tracking', 'tracking_driver_name_index')) {
                $table->index('driver_name');
            }
            if (!Schema::hasIndex('tracking', 'tracking_driver_id_index')) {
                $table->index('driver_id');
            }
            if (!Schema::hasIndex('tracking', 'tracking_bus_number_index')) {
                $table->index('bus_number');
            }
            if (!Schema::hasIndex('tracking', 'tracking_phone_number_index')) {
                $table->index('phone_number');
            }
            if (!Schema::hasIndex('tracking', 'tracking_waktu_mulai_index')) {
                $table->index('waktu_mulai');
            }
            if (!Schema::hasIndex('tracking', 'tracking_status_index')) {
                $table->index('status');
            }
            if (!Schema::hasIndex('tracking', 'tracking_created_at_index')) {
                $table->index('created_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracking');
    }
};
