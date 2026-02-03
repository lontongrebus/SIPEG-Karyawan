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
        Schema::create('kalender', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama_event');
            $table->enum('tipe', ['LIBUR_NASIONAL', 'CUTI_BERSAMA', 'EVENT_PENTING'])->default('LIBUR_NASIONAL');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            // Memastikan tidak ada event ganda di tanggal yang sama
            $table->unique('tanggal');
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('kalender');
    }
};
