<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('judul');
            $table->string('slug')->nullable()->unique();
            $table->enum('kategori', ['website', 'game'])->nullable();
            $table->string('nama_siswa')->nullable();
            $table->string('nis')->nullable();
            $table->string('kelas')->nullable();
            $table->date('tanggal')->nullable();    // <-- Baru: opsional (selain created_at)
            $table->text('deskripsi')->nullable();
            $table->text('deskripsi_singkat')->nullable();
            $table->string('link_demo')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('status')->default('pending');
            $table->boolean('is_published')->default(false);
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyek');
    }
};