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
        Schema::create('profil_desas', function (Blueprint $table) {
            $table->id();
            $table->string('judul_atas')->default('Sambutan Kepala Desa');
            $table->string('judul_utama');
            $table->string('judul_highlight'); // "Transparansi & Pelayanan"
            $table->longText('konten')->nullable();
            $table->text('kutipan_penutup')->nullable();
            $table->string('nama_kepala_desa');
            $table->string('jabatan')->default('Kepala Desa');
            $table->string('foto_kepala_desa'); // path file
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_desas');
    }
};
