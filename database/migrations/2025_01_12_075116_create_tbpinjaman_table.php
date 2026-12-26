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
        Schema::create('tbpinjaman', function (Blueprint $table) {
            $table->string('ID_Pinjaman', 6)->primary();
            $table->unsignedBigInteger('ID_User');
            $table->string('ISBN',13);
            $table->date('Tanggal_pinjam');
            $table->date('Tanggal_max_kembali');
            $table->date('Tanggal_kembali')->nullable();
            $table->string('Status',50);
            $table->foreign('ID_User')->references('id')->on('tbuser');
            $table->foreign('ISBN')->references('ISBN')->on('tbbuku');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbpinjaman');
    }
};
