<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');

            // Tanggal-tanggal penting
            $table->timestamp('tanggal_pinjam')->nullable();
            $table->timestamp('batas_pengembalian')->nullable();
            $table->timestamp('tanggal_kembali')->nullable();
            $table->timestamp('tanggal_dikembalikan')->nullable();

            // Status pinjaman (lebih lengkap)
            $table->enum('status', [
                'menunggu_persetujuan',   // siswa/guru baru ajukan pinjam
                'dipinjam',               // admin menyetujui
                'ditolak',                // admin menolak
                'menunggu_pengembalian',  // siswa/guru ajukan pengembalian
                'dikembalikan'            // admin setujui pengembalian
            ])->default('menunggu_persetujuan');

            // Denda
            $table->integer('denda')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
