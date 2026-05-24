<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Hapus foreign key constraint
            $table->dropForeign(['booking_id']);
        });
    }

    public function down()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Kembalikan foreign key jika rollback
            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });
    }
};