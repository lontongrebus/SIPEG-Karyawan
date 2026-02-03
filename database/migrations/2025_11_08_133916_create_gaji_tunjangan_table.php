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
        // Tabel pivot untuk relasi Many-to-Many antara Gaji dan Tunjangan
        Schema::create('gaji_tunjangan', function (Blueprint $table) {
            $table->increments('id');

            // Foreign Key ke tabel gaji
            $table->integer('gaji_id')
                ->constrained('gaji') // Asumsi nama tabel adalah 'gaji'
                ->onDelete('cascade');

            // Foreign Key ke tabel tunjangan
            $table->integer('tunjangan_id')
                ->constrained('tunjangans') // Asumsi nama tabel adalah 'tunjangans'
                ->onDelete('cascade');

            $table->timestamps();

            // Memastikan kombinasi gaji_id dan tunjangan_id unik
            $table->unique(['gaji_id', 'tunjangan_id']);
        });

        // PERHATIAN: Hapus kolom tunjangan_id dari tabel 'gaji' jika belum dilakukan

    }


    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('gaji_tunjangan');
    }
};