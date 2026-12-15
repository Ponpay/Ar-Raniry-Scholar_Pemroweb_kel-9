<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();           // pengaju
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->nullable()->constrained()->nullOnDelete();
            $table->string('jenis', 12)->default('izin');   // izin | tukar
            $table->text('alasan');
            $table->foreignId('pengganti_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('menunggu'); // menunggu | disetujui | ditolak
            $table->text('catatan')->nullable();            // catatan dosen saat memutus
            $table->dateTime('diputus_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
