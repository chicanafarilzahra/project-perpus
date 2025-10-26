<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id')->nullable(); // relasi ke peminjaman
            $table->unsignedBigInteger('user_id')->nullable(); // siapa yang kena denda
            $table->integer('amount')->default(0); // jumlah denda (Rp)
            $table->string('status')->default('belum_dibayar'); // status: belum_dibayar / lunas
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
