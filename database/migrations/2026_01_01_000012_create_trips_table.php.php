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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('trip_code')->unique();
            $table->dateTime('departure_at');
            $table->dateTime('arrival_at');
            $table->unsignedSmallInteger('duration_minutes');
            $table->foreignId('route_id')->constrained('routes')->restrictOnDelete();
            $table->foreignId('bus_id')->constrained('buses')->restrictOnDelete();

            //snapshot
            $table->string('origin_city_name');
            $table->string('destination_city_name');
            $table->string('bus_name');
            $table->string('bus_type_name');
            $table->string('plate_number');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
