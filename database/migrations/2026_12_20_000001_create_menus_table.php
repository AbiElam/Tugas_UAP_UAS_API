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
            $table->string('nama', 120);
            $table->enum('kategori', ['Nasi Kotak', 'Prasmanan', 'Kue']);
            $table->unsignedInteger('harga_per_porsi');
            $table->string('alergen', 255)->default('');
            $table->string('deskripsi', 255)->default('');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
