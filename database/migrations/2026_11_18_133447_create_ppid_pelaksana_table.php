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
        Schema::create('ppid_pelaksana', function (Blueprint $table) {
            $table->id();
            $table->string('skpd_code', 50)->unique();   // refer ke data_skpd.code
            $table->string('nama');                      // snapshot nama saat dibuat (bisa disinkron ulang)
            $table->string('kategori')->nullable();      // SKPD / BADAN / RS / KECAMATAN / BUMD

            // Kontak & lokasi
            $table->text('alamat')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->text('maps_embed')->nullable();      // iframe google maps
            $table->string('latitude', 50)->nullable();  // opsional
            $table->string('longitude', 50)->nullable(); // opsional

            // Sosial media
            $table->string('instagram')->nullable();
            $table->string('tiktok')->nullable();
            $table->string('youtube')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();

            // Pimpinan
            $table->string('pimpinan_nama')->nullable();
            $table->string('pimpinan_foto')->nullable();
            $table->string('pimpinan_nip', 50)->nullable();
            $table->string('pimpinan_pangkat')->nullable();
            $table->string('pimpinan_golongan', 20)->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid_pelaksana');
    }
};
