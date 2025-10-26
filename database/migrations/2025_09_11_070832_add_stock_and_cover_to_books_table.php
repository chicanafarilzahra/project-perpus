<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('books', function (Blueprint $table) {
        if (!Schema::hasColumn('books', 'stock')) {
            $table->integer('stock')->default(0);
        }
        if (!Schema::hasColumn('books', 'cover')) {
            $table->string('cover')->nullable();
        }
    });
}

public function down()
{
    Schema::table('books', function (Blueprint $table) {
        $table->dropColumn(['stock', 'cover']);
    });
}

};
