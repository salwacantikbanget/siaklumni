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
    Schema::create('pekerjaan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alumni_id')->constrained('alumni')->cascadeOnDelete();
        $table->foreignId('perusahaan_id')->constrained('perusahaan')->cascadeOnDelete();
        $table->string('jabatan');
        $table->string('tahun_mulai', 4);
        $table->unsignedSmallInteger('masa_tunggu')->nullable(); // dalam bulan
        $table->enum('kesesuaian_bidang', ['sesuai', 'cukup_sesuai', 'tidak_sesuai']);
        $table->string('rentang_penghasilan');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pekerjaan');
}
};
