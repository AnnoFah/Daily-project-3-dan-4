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
    Schema::create('alumni_details', function (Blueprint $table) {
        $table->id();
        $table->string('nim')->unique(); // Relasi ke tabel alumni
        $table->string('email')->nullable();
        $table->string('no_hp')->nullable();
        // Sosmed
        $table->string('linkedin')->nullable();
        $table->string('instagram')->nullable();
        $table->string('facebook')->nullable();
        $table->string('tiktok')->nullable();
        // Pekerjaan
        $table->string('tempat_kerja')->nullable();
        $table->text('alamat_kerja')->nullable();
        $table->string('posisi')->nullable();
        $table->enum('jenis_instansi', ['PNS', 'Swasta', 'Wirausaha', 'Lainnya'])->default('Swasta');
        $table->string('sosmed_kerja')->nullable(); // Sosmed tempat bekerja
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_details');
    }
};
