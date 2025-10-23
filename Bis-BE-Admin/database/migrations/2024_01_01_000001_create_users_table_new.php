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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'supir'])->default('supir');
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            $table->string('no_wa', 20)->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            $table->index(['username', 'status']);
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

