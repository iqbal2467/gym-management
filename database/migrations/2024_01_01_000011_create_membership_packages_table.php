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
        Schema::create('membership_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Daily Pass, Monthly, Premium 12 Bulan, dll.
            $table->string('badge_color')->nullable();   // Warna badge tampilan (misal: #3498db)
            $table->text('description')->nullable();
            $table->integer('duration_days');            // 1, 30, 365, dll.
            $table->decimal('price', 12, 2);             // Rp 50.000, Rp 350.000, Rp 3.500.000
            $table->boolean('access_class')->default(false);           // Apakah bisa booking kelas
            $table->boolean('access_all_facilities')->default(true);   // Akses semua fasilitas
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);   // Urutan tampilan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_packages');
    }
};
