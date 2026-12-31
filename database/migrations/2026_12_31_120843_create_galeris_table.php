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
        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('judul');                          // "Kantor & Gerbang Desa"
            $table->enum('tipe', ['image', 'video'])->default('image');
            $table->string('file')->nullable();               // path upload (untuk image)
            $table->string('youtube_id')->nullable();         // ID YouTube (untuk video)
            $table->string('url_embed')->nullable();          // opsional: URL embed full
            $table->boolean('is_featured')->default(false);   // item "Utama" (besar di grid)
            $table->unsignedInteger('urutan')->default(0);    // urutan tampil
            $table->boolean('is_active')->default(true);      // tampil / sembunyi
            $table->timestamps();

            $table->index(['is_active', 'urutan']);
            $table->index(['tipe', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
