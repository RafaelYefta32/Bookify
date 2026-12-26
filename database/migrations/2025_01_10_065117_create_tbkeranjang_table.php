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
        Schema::create('tbkeranjang', function (Blueprint $table) {
            $table->string('ID_Keranjang', 10)->primary();
            $table->unsignedBigInteger('ID_User');
            $table->foreign('ID_User')->references('id')->on('tbuser')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbkeranjang');
    }
};
