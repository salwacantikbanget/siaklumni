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
    Schema::create('informasi_prodi', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->text('isi');
        $table->enum('jenis', ['profil', 'pengumuman'])->default('pengumuman');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('informasi_prodi');
}
};
