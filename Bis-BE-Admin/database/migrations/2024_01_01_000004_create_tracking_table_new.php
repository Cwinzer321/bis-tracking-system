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
        Schema::create('tracking', function (Blueprint $table) {
            $table->id('id_tracking');
            $table->unsignedBigInteger('id_sopir');
            $table->unsignedBigInteger('id_bus')->nullable();
            $table->enum('status', ['aktif', 'selesai', 'dihentikan'])->default('aktif');
            $table->timestamp('waktu_mulai')->useCurrent();
            $table->timestamp('waktu_selesai')->nullable();
            $table->decimal('total_durasi', 8, 2)->default(0.00);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->foreign('id_sopir', 'fk_tracking_sopir')->references('id_sopir')->on('sopir')->onDelete('cascade');
            $table->foreign('id_bus', 'fk_tracking_bus')->references('id_bus')->on('bus')->onDelete('set null');
            $table->index(['status', 'waktu_mulai']);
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

