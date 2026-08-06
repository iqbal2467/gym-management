<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tahap 3: Bergantung pada branches, class_types, dan trainers.
     */
    public function up(): void
    {
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_type_id')
                  ->constrained('class_types')
                  ->cascadeOnDelete();
            $table->foreignId('trainer_id')
                  ->nullable()
                  ->constrained('trainers')
                  ->nullOnDelete();
            $table->foreignId('branch_id')
                  ->nullable()
                  ->constrained('branches')
                  ->nullOnDelete();
            $table->tinyInteger('day_of_week');           // 0=Minggu, 1=Senin, ..., 6=Sabtu
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('max_capacity')->default(20); // Kapasitas maksimal peserta
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_schedules');
    }
};
