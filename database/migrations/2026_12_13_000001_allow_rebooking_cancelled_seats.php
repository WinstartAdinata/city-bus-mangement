<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kursi dari booking yang dibatalkan boleh dipesan lagi, sehingga (trip_id, seat_id)
 * tidak bisa unik. Bentrok kursi aktif dicegah di service (baris trip dikunci).
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('booking_passengers', function (Blueprint $table) {
            $table->index(['trip_id', 'seat_id']);
            $table->dropUnique(['trip_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::table('booking_passengers', function (Blueprint $table) {
            $table->unique(['trip_id', 'seat_id']);
            $table->dropIndex(['trip_id', 'seat_id']);
        });
    }
};
