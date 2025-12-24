<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pesanan')->unique();
            $table->enum('tipe_pesanan', ['dine_in', 'take_away']);
            $table->string('nama_pembeli');
            $table->string('no_handphone');
            $table->string('no_meja')->nullable();
            $table->enum('jenis_pembayaran', ['cash', 'qris']);
            $table->decimal('total_harga', 10, 2)->default(0);
            $table->enum('status', ['selesai'])->default('selesai');
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
