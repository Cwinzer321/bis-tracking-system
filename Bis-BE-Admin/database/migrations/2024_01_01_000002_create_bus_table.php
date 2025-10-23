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
        Schema::create('bus', function (Blueprint $table) {
            $table->id('id_bus');
            $table->string('no_polisi', 20)->unique();
            $table->integer('kapasitas');
            $table->string('merk', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->integer('tahun_pembuatan')->nullable();
            $table->string('warna', 50)->nullable();
            $table->enum('status', ['aktif', 'maintenance', 'nonaktif'])->default('aktif');
            $table->string('rute_tetap', 100)->nullable();
            $table->decimal('total_km', 10, 2)->default(0);
            $table->date('tanggal_service_terakhir')->nullable();
            $table->date('tanggal_service_berikutnya')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // Create indexes
        Schema::table('bus', function (Blueprint $table) {
            $table->index('no_polisi');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus');
    }
};
