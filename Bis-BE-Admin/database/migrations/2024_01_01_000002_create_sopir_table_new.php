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
        Schema::create('sopir', function (Blueprint $table) {
            $table->id('id_sopir');
            $table->unsignedBigInteger('user_id');
            $table->string('nama_sopir', 100);
            $table->string('id_driver', 50)->unique();
            $table->string('plat_nomor_bus', 20);
            $table->string('no_wa', 20);
            $table->enum('status_kerja', ['online', 'offline', 'berhenti', 'jalan'])->default('offline');
            $table->boolean('gps_active')->default(false);
            $table->timestamp('last_active_at')->nullable();
            $table->integer('total_violations')->default(0);
            $table->timestamps();

            $table->foreign('user_id', 'fk_sopir_user')->references('id')->on('users')->onDelete('cascade');
            $table->index(['status_kerja', 'gps_active']);
            $table->index('id_driver');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sopir');
    }
};

