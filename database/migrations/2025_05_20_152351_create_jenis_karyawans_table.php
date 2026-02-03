<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jenis_karyawans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis')->unique();
            $table->integer('lama_kerja');
            $table->integer('potongan_absen_harian');
            $table->integer('potongan_target_per_jam');
            $table->integer('uang_lembur_harian');
            $table->integer('waktu_kerja_harian');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_karyawans');
    }
};
