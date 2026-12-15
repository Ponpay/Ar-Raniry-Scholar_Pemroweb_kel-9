<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('praktikan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('jenis', 12)->default('quiz');   // quiz | laprak
            $table->decimal('skor', 5, 2);                  // 0 - 100
            $table->timestamps();

            $table->unique(['praktikan_id', 'module_id', 'jenis']);
            $table->index('module_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
