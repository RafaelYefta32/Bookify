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
        Schema::create('tbdenda', function (Blueprint $table) {
            $table->string('ID_Denda', 10)->primary();
            $table->string('ID_Pinjaman', 10);
            $table->integer('Jumlah');
            $table->foreign('ID_Pinjaman')->references('ID_Pinjaman')->on('tbpinjaman')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbdenda');
    }
};
