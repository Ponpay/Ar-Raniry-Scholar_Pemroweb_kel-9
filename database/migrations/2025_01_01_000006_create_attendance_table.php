<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('praktikan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('status', 12)->default('hadir'); // hadir | izin | alpa
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['praktikan_id', 'module_id']);  // satu status per pertemuan
            $table->index('module_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
