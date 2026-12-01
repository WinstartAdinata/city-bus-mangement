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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstname', 25);
            $table->string('lastname', 25);
            $table->string('username', 25)->unique();
            $table->string('email', 255)->unique();
            $table->string('password', 255);
            $table->string('phone', 25);
            $table->string('address')->nullable();
            // $table->timestamp('email_verified_at')->nullable();
            // $table->rememberToken();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
