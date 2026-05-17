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
        Schema::create('kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->unsignedBigInteger('id_penginapan');
            $table->string('tipe_kamar');
            $table->integer('kapasitas');
            $table->integer('harga');
            $table->text('fasilitas')->nullable();
            $table->json('foto')->nullable();
            $table->timestamps();

            $table->foreign('id_penginapan')->references('id_penginapan')->on('penginapan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
