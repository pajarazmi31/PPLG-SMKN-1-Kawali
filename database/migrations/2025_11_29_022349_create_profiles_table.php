<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();

            $table->longText('about')->nullable();
            $table->string('hero_image')->nullable();

            $table->longText('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->longText('goal')->nullable();

            // Sambutan Kepala Program Keahlian
            $table->string('head_name')->nullable();
            $table->string('head_title')->nullable();
            $table->string('head_photo')->nullable();
            $table->longText('head_message')->nullable();

            // Prospek (opsional, tetap dipertahankan)
            $table->string('prospects_title')->nullable();
            $table->text('prospects_subtitle')->nullable();

            // Guru / Staff
            $table->string('staff_title')->nullable();
            $table->text('staff_subtitle')->nullable();

            // Fasilitas
            $table->string('facility_title')->nullable();
            $table->text('facility_subtitle')->nullable();

            // JSON data (bisa diisi/diedit dari admin profile jika diperlukan)
            $table->json('histories')->nullable();
            $table->json('facilities')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
