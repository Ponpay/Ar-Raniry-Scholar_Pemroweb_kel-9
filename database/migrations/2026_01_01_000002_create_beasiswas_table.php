<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('penyelenggara');
            $table->text('deskripsi');
            $table->string('jenis'); // internal | eksternal
            $table->tinyInteger('semester_min')->nullable();
            $table->tinyInteger('semester_max')->nullable();
            $table->decimal('ipk_min', 3, 2)->nullable();
            $table->string('prodi')->nullable(); // CSV daftar prodi; NULL = semua prodi
            $table->integer('kuota')->nullable();
            $table->date('tenggat');
            $table->string('sumber_url')->nullable();
            $table->string('status')->default('draft'); // draft | terbit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beasiswas');
    }
};
