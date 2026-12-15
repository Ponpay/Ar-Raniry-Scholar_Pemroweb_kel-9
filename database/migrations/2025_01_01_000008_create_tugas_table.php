<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tugas: bisa dibuat dosen/aslab (jenis tugas) atau otomatis per modul (jenis laprak)
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->nullable()->constrained()->nullOnDelete();
            $table->string('judul');                          // "Laprak Modul 2" / "Tugas Form HTML"
            $table->text('deskripsi')->nullable();
            $table->string('lampiran_path')->nullable();      // lampiran dari dosen/aslab
            $table->string('lampiran_nama_asli')->nullable();
            $table->string('jenis', 12)->default('tugas');    // tugas | laprak
            $table->dateTime('tenggat');
            $table->timestamps();

            $table->index(['unit_id', 'tenggat']);
        });

        // Pengumpulan: pivot tugas<->praktikan (M:N) — kumpulkan ulang MENGGANTI file lama
        Schema::create('pengumpulan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained()->cascadeOnDelete();
            $table->foreignId('praktikan_id')->constrained()->cascadeOnDelete();
            $table->string('path');                           // pengumpulan/240705136_...
            $table->string('nama_asli');
            $table->unsignedInteger('ukuran');
            $table->dateTime('dikumpulkan_pada');
            $table->string('status', 20)->default('dikumpulkan'); // dikumpulkan | terlambat | dinilai
            $table->decimal('skor', 5, 2)->nullable();        // dinilai langsung di sini (ala Classroom)
            $table->text('komentar')->nullable();             // umpan balik penilai ("dikembalikan")
            $table->dateTime('dinilai_pada')->nullable();
            $table->timestamps();

            $table->unique(['tugas_id', 'praktikan_id']);     // satu pengumpulan per tugas
            $table->index('tugas_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumpulan');
        Schema::dropIfExists('tugas');
    }
};
