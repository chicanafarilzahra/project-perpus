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
    Schema::table('loans', function (Blueprint $table) {
        if (!Schema::hasColumn('loans', 'batas_pengembalian')) {
            $table->date('batas_pengembalian')->nullable()->after('tanggal_pinjam');
        }

        if (!Schema::hasColumn('loans', 'denda')) {
            $table->integer('denda')->default(0)->after('status');
        }
    });
}

public function down(): void
{
    Schema::table('loans', function (Blueprint $table) {
        $table->dropColumn(['batas_pengembalian', 'denda']);
    });
}
};
