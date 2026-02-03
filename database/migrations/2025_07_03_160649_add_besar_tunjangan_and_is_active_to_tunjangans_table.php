// database/migrations/xxxx_xx_xx_add_besar_tunjangan_and_is_active_to_tunjangan_table.php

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
        Schema::table('tunjangans', function (Blueprint $table) {
            $table->decimal('besar_tunjangan', 15, 2)->nullable()->after('tipe_tunjangan');
            $table->boolean('is_active')->default(true)->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tunjangans', function (Blueprint $table) {
            $table->dropColumn('besar_tunjangan');
            $table->dropColumn('is_active');
        });
    }
};