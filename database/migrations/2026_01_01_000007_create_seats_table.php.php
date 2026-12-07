<?php

use App\Enums\SeatDeck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->string('seat_code', 25);
            $table->unsignedInteger('row_number');
            $table->unsignedInteger('column_number');
            $table->string('deck')->default(SeatDeck::Lower->value);
            $table->foreignId('seat_class_id')->constrained('seat_classes');
            $table->unsignedInteger('price')->default(0);
            $table->foreignId('bus_id')->constrained('buses')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['bus_id', 'seat_code']);
            $table->unique(['bus_id', 'deck', 'row_number', 'column_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
