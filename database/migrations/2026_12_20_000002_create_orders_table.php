<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemesan', 120);
            $table->string('no_hp', 25)->index();
            $table->date('tanggal_acara');
            $table->foreignId('menu_id')->constrained('menus')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('jumlah_porsi');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedInteger('total_harga');
            $table->text('alamat_antar');
            $table->text('catatan')->nullable();
            $table->enum('status', ['Baru', 'Dimasak', 'Dikirim', 'Batal'])->default('Baru');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['tanggal_acara', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
