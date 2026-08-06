<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tahap 3: Bergantung pada members dan class_schedules.
     */
    public function up(): void
    {
        Schema::create('class_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')
                  ->constrained('members')
                  ->cascadeOnDelete();
            $table->foreignId('class_schedule_id')
                  ->constrained('class_schedules')
                  ->cascadeOnDelete();
            $table->date('class_date');                  // Tanggal spesifik kelas yang dipesan
            $table->enum('status', ['booked', 'attended', 'cancelled', 'absent'])->default('booked');
            $table->timestamp('booked_at')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->timestamps();

            // Satu member hanya bisa booking satu kali untuk jadwal & tanggal yang sama
            $table->unique(['member_id', 'class_schedule_id', 'class_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_bookings');
    }
};
