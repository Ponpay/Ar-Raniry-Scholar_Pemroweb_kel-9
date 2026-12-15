<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('praktikum_id')->constrained()->cascadeOnDelete();
            $table->string('nama');                         // TI-5A / Unit 1
            $table->string('hari', 10);                     // Senin..Sabtu
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruang', 60)->nullable();
            $table->timestamps();

            $table->index(['praktikum_id', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
