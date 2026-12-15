<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // aslab
            $table->string('peran', 20)->default('utama');  // utama | pendamping
            $table->timestamps();

            $table->unique(['unit_id', 'user_id']);         // satu aslab satu peran per unit
            $table->index('user_id');                        // untuk cek bentrok jadwal
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
