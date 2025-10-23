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
        Schema::create('sopir', function (Blueprint $table) {
            $table->id('id_sopir');
            $table->string('nama', 100);
            $table->string('id_pegawai', 50)->unique();
            $table->string('nomor_telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('lisensi_driver', 20)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->enum('status_pegawai', ['aktif', 'nonaktif', 'cuti', 'suspended'])->default('aktif');
            $table->date('tanggal_mulai_kerja')->nullable();
            $table->enum('shift_kerja', ['pagi', 'siang', 'malam', '24jam'])->default('pagi');
            $table->json('rute_tetap')->nullable();
            $table->timestamp('last_login')->nullable();
            $table->boolean('is_online')->default(false);
            $table->enum('status_kerja', ['online', 'offline', 'busy', 'break'])->default('offline');
            $table->decimal('total_trips', 5, 2)->default(0);
            $table->decimal('total_distance', 10, 2)->default(0);
            $table->decimal('total_violations', 5, 2)->default(0);
            $table->decimal('average_speed', 5, 2)->default(0);
            $table->decimal('on_time_percentage', 5, 2)->default(0);
            $table->decimal('customer_rating', 3, 2)->default(0);
            $table->decimal('safety_score', 3, 2)->default(0);
            $table->timestamps();
        });

        // Create indexes
        Schema::table('sopir', function (Blueprint $table) {
            $table->index('nama');
            $table->index('id_pegawai');
            $table->index('status_pegawai');
            $table->index('created_at');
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
