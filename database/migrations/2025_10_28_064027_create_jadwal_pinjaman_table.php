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
        Schema::create('jadwal_penggajian', function (Blueprint $table) {
            $table->id();
            // Hari pemotongan gaji (misalnya: tanggal 25 setiap bulan)
            $table->integer('tanggal_potong_gaji')->default(25)->comment('Hari (1-31) potong gaji');
            // Hari pembayaran gaji (misalnya: tanggal 1 setiap bulan berikutnya)
            $table->integer('tanggal_pembayaran_gaji')->default(1)->comment('Hari (1-31) pembayaran gaji');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_penggajian');
    }
};
