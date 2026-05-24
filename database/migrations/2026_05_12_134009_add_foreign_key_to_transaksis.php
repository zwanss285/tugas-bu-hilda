<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Pastikan kolom booking_id ada
            if (!Schema::hasColumn('transaksis', 'booking_id')) {
                $table->foreignId('booking_id')->nullable()->constrained()->onDelete('set notnull');
            } else {
                $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set notnull');
            }
        });
    }

    public function down()
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
        });
    }
};