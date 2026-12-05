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
        Schema::create('appointments', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('pet_id');
    $table->string('service_type');
    $table->dateTime('appointment_date');
    $table->string('status')->default('Pendiente');
    $table->timestamps();

    $table->foreign('pet_id')->references('id')->on('pets')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
