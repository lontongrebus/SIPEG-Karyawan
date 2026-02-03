<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gajis', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('karyawan_id');
            $table->string('periode_gaji');
            $table->date('tanggal_pembayaran');
            $table->string('gaji_pokok');
            $table->integer('jasa_medis_id')->nullable();
            $table->string('total_gaji')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gajis');
    }
};
