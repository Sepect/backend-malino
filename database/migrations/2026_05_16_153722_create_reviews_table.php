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
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id('id_ulasan');
            $table->unsignedBigInteger('id_reservasi');
            $table->unsignedBigInteger('id_penginapan');
            $table->unsignedBigInteger('id_wisatawan');
            $table->integer('rating');
            $table->text('komentar')->nullable();
            $table->dateTime('tanggal_ulasan');
            $table->string('foto_ulasan')->nullable();
            $table->timestamps();

            $table->foreign('id_reservasi')->references('id_reservasi')->on('reservasi')->onDelete('cascade');
            $table->foreign('id_penginapan')->references('id_penginapan')->on('penginapan')->onDelete('cascade');
            $table->foreign('id_wisatawan')->references('id_wisatawan')->on('wisatawan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
