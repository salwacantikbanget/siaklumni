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
    Schema::create('jawaban_kuesioner', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kuesioner_id')->unique()->constrained('kuesioner')->cascadeOnDelete();
        $table->string('nama_pengisi')->nullable();
        $table->unsignedTinyInteger('nilai_etika');
        $table->unsignedTinyInteger('nilai_keahlian');
        $table->unsignedTinyInteger('nilai_komunikasi');
        $table->text('saran')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('jawaban_kuesioner');
}
};
