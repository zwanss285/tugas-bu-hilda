<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->string('kode_transaksi')->unique();
            $table->decimal('total_harga', 12, 2); // Pastikan kolom ini ada
            $table->enum('status_pembayaran', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('metode_pembayaran', ['cash', 'transfer', 'qris'])->nullable();
            $table->timestamp('tanggal_bayar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};