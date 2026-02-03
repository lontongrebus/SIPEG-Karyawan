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
        Schema::create('pinjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->integer('jumlah_pinjaman');
            $table->integer('jumlah_cicilan_per_bulan'); // Jumlah yang akan dipotong setiap bulan
            $table->integer('sisa_pinjaman'); // Sisa pinjaman yang belum lunas
            $table->string('keterangan')->nullable();
            $table->enum('status', ['BELUM_LUNAS', 'LUNAS'])->default('BELUM_LUNAS');
            $table->timestamps();
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinjaman');
    }
};
