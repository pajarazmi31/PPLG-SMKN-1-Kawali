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

            $table->string('prospects_title')->nullable();
            $table->text('prospects_subtitle')->nullable();

            $table->string('staff_title')->nullable();
            $table->text('staff_subtitle')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};