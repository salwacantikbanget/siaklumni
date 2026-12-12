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
    Schema::create('donasi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alumni_id')->constrained('alumni')->cascadeOnDelete();
        $table->unsignedBigInteger('nominal');
        $table->string('tujuan');
        $table->date('tanggal');
        $table->string('bukti_donasi')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('donasi');
}
};
