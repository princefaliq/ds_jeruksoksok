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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group')->default('general');  // general, social, contact, seo
            $table->string('key')->unique();              // facebook_url, phone, email
            $table->longText('value')->nullable();
            $table->string('type')->default('text');      // text, textarea, email, url, number, time, image, boolean, json
            $table->string('label');                      // "Facebook URL"
            $table->string('description')->nullable();    // "Masukkan link halaman Facebook"
            $table->string('default')->nullable();
            $table->boolean('is_public')->default(true);  // bisa diakses publik?
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['group', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
