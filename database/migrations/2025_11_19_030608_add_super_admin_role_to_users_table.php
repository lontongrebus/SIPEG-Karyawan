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
        Schema::table('users', function (Blueprint $table) {
            // Drop enum lama dan buat ulang dengan nilai baru
            $table->enum('role', ['super_admin', 'admin', 'pimpinan', 'karyawan'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Jika rollback, kembalikan ke enum lama
            $table->enum('role', ['admin', 'pimpinan', 'karyawan'])->change();
        });
    }
};
