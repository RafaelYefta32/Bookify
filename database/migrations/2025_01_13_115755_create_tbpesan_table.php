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
        Schema::create('tbpesan', function (Blueprint $table) {
            $table->string('ID_Pesan',10)->primary();
            $table->unsignedBigInteger('ID_User');
            $table->string('Subjek',45);
            $table->string('Pesan',500);
            $table->string('Reply',500)->nullable();
            $table->date('Tanggal');
            $table->foreign('ID_User')->references('id')->on('tbuser')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbpesan');
    }
};
