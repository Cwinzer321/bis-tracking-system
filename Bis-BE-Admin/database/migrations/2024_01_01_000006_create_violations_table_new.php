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
        Schema::create('violations', function (Blueprint $table) {
            $table->id('id_violation');
            $table->unsignedBigInteger('id_sopir');
            $table->unsignedBigInteger('id_tracking')->nullable();
            $table->enum('violation_type', ['berhenti_terlalu_lama', 'zona_terlarang'])->default('berhenti_terlalu_lama');
            $table->decimal('duration_minutes', 6, 2)->nullable();
            $table->enum('status', ['pending', 'dikirim', 'diperbaiki'])->default('pending');
            $table->text('admin_message')->nullable();
            $table->boolean('sent_to_whatsapp')->default(false);
            $table->timestamps();

            $table->foreign('id_sopir', 'fk_violation_sopir')->references('id_sopir')->on('sopir')->onDelete('cascade');
            $table->foreign('id_tracking', 'fk_violation_tracking')->references('id_tracking')->on('tracking')->onDelete('set null');
            $table->index(['status', 'created_at']);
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

