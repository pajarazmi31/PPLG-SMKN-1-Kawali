<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beranda', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable(); // optional short title
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable(); // path storage
            $table->text('about')->nullable(); // HTML allowed
            $table->string('logo_navbar')->nullable();
            $table->string('logo_footer')->nullable();
            // footer
            $table->string('footer_address')->nullable();
            $table->string('footer_email')->nullable();
            $table->string('footer_phone')->nullable();
            $table->json('socials')->nullable(); // {"instagram":"u","tiktok":"u","youtube":"u"}
            // status
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beranda');
    }
};