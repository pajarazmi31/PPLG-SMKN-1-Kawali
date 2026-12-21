<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
   public function up(): void
{
    Schema::create('staffs', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('nip')->nullable()->unique();
        $table->string('position')->nullable();
        $table->string('photo')->nullable();
        $table->timestamps();
    });
}

};
