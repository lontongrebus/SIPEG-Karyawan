<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('jasa_medis', function (Blueprint $table) {
            $table->increments('id');
            // Field baru untuk data master
            $table->string('nama_jasa_medis')->unique();
            $table->string('total_jasa_medis');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('jasa_medis');
    }
};