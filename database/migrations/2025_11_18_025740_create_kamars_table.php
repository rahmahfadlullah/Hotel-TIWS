<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kategori')->constrained('kategori_kamars')->onDelete('cascade');
            $table->string('nama');
            $table->integer('jumlah_kamar');
            $table->string('ukuran_kamar');
            $table->integer('jumlah_ranjang');
            $table->integer('kapasitas_kamar');
            $table->integer('harga');
            $table->string('foto1')->nullable();
            $table->string('foto2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('kamars');
    }
};
