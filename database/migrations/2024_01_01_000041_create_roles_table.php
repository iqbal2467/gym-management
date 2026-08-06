<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();           // Slug: super_admin, admin, staff, customer
            $table->string('display_name');             // Tampilan: Super Admin, Admin, Staff, Customer
            $table->text('description')->nullable();
            $table->string('color')->default('#6c757d'); // Warna badge (hex)
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
