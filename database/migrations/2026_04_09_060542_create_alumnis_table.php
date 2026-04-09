<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('alumni', function (Blueprint $table) {
        $table->id();
        $table->string('nama_lulusan')->index(); // Index untuk search nama
        $table->string('nim')->unique();        // Unique index untuk search NIM
        $table->year('tahun_masuk');
        $table->string('tanggal_lulus');
        $table->string('fakultas');
        $table->string('program_studi');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};
