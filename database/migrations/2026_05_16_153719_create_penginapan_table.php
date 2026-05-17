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
        Schema::create('penginapan', function (Blueprint $table) {
            $table->id('id_penginapan');
            $table->unsignedBigInteger('id_pengelola');
            $table->string('nama_penginapan');
            $table->text('deskripsi')->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->string('titik_koordinat')->nullable();
            $table->json('foto')->nullable();
            $table->timestamps();

            $table->foreign('id_pengelola')->references('id_pengelola')->on('pengelola')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penginapan');
    }
};
