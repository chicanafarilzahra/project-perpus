<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->enum('status', [
                'menunggu', 
                'disetujui', 
                'ditolak', 
                'dipinjam', 
                'menunggu_pengembalian', 
                'dikembalikan'
            ])->default('menunggu')->change();
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->enum('status', [
                'dipinjam', 'dikembalikan'
            ])->default('dipinjam')->change();
        });
    }
};
