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
        Schema::create('driver_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_sopir');
            $table->unsignedBigInteger('id_tracking')->nullable();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('speed', 8, 2)->nullable();
            $table->boolean('is_moving')->default(true);
            $table->timestamp('timestamp')->useCurrent();
            $table->text('address')->nullable();
            $table->timestamps();

            $table->foreign('id_sopir', 'fk_driver_loc_sopir')->references('id_sopir')->on('sopir')->onDelete('cascade');
            $table->foreign('id_tracking', 'fk_driver_loc_tracking')->references('id_tracking')->on('tracking')->onDelete('set null');
            $table->index(['id_sopir', 'timestamp']);
            $table->index(['latitude', 'longitude']);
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

