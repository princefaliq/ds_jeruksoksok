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
        Schema::create('layanan_terkaits', function (Blueprint $table) {
            $table->id();
            $table->string('judul');                    // "Profil & Layanan Desa"
            $table->string('deskripsi', 300)->nullable(); // "Struktur pemerintahan..."
            $table->string('ikon')->nullable(); // class FontAwesome
            $table->string('gambar')->nullable();
            $table->string('url')->nullable();          // href
            $table->unsignedInteger('urutan')->default(0); // nomor 01, 02, ...
            $table->boolean('is_active')->default(true); // tampil / sembunyi
            $table->timestamps();

            $table->index(['is_active', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_terkaits');
    }
};
