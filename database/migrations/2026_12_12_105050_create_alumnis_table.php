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
    Schema::create('alumni', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('nama');
        $table->string('nim')->unique();
        $table->string('angkatan', 4);
        $table->string('tahun_lulus', 4)->nullable();
        $table->string('no_hp')->nullable();
        $table->enum('status_verifikasi', ['pending', 'disetujui', 'ditolak'])->default('pending');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('alumni');
}
};
