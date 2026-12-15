<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('praktikum_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('nomor');           // 2, 3, 4, 5
            $table->string('judul');                        // Auth Laravel
            $table->text('deskripsi')->nullable();
            $table->string('materi_path')->nullable();      // storage/app/public/materi/...
            $table->string('materi_nama_asli')->nullable();
            $table->string('status', 20)->default('draft'); // draft | terbit
            $table->dateTime('tenggat')->nullable();        // batas kumpul laprak
            $table->timestamps();

            $table->unique(['praktikum_id', 'nomor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
