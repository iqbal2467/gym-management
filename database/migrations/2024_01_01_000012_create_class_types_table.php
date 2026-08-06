<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tahap 1: Tabel dasar tanpa foreign key.
     */
    public function up(): void
    {
        Schema::create('class_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Yoga Morning, Zumba Fitness, Body Combat, Strength Training
            $table->text('description')->nullable();
            $table->integer('duration_minutes');         // Durasi kelas dalam menit (misal: 60, 90)
            $table->string('thumbnail')->nullable();     // Gambar/foto kelas
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_types');
    }
};
