<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // Nama kode: dashboard, members, dll.
            $table->string('display_name');                  // Label tampilan: Dashboard, Member, dll.
            $table->string('icon')->nullable();              // Bootstrap Icon class: bi-speedometer2
            $table->string('route')->nullable();             // Named route Laravel: admin.dashboard
            $table->foreignId('parent_id')                  // FK ke dirinya sendiri (untuk submenu)
                  ->nullable()
                  ->constrained('menus')
                  ->nullOnDelete();
            $table->integer('sort_order')->default(0);       // Urutan tampilan di sidebar
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
