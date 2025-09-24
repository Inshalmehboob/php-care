<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_appoinments', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('doctor');
            $table->string('Name');
            $table->string('Email');
            $table->string('Date')->nullable();
            $table->string('Time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_appoinments');
    }
};
