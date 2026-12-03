<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_passengers', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('lastname');
            $table->date('birth_date');
            $table->string('phone')->nullable();
            $table->string('id_number');
            $table->string('gender');
            $table->string('passenger_type');
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('trip_id')->constrained('trips')->restrictOnDelete();
            $table->foreignId('seat_id')->constrained('seats')->restrictOnDelete();

            // snapshot
            $table->string('seat_code');
            $table->string('seat_class_name');
            $table->unsignedInteger('passenger_price');

            $table->timestamps();

            $table->unique(['trip_id', 'seat_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_passengers');
    }
};
