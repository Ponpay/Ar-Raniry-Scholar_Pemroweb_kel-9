<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('praktikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained()->nullOnDelete(); // null = belum tergabung unit
            $table->string('nim', 20)->unique(); // otomatis dari awalan email saat daftar mandiri
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('praktikans');
    }
};
