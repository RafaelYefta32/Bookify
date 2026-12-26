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
        Schema::create('tbkeranjang_buku', function (Blueprint $table) {
            $table->string('ID_Keranjang', 10);
            $table->string('ISBN',13);
            $table->string('Status',10);
            $table->integer('Jumlah_buku');
            $table->float('Total_harga');

            $table->primary(['ID_Keranjang', 'ISBN']);
            $table->foreign('ID_Keranjang')
                  ->references('ID_Keranjang')
                  ->on('tbkeranjang')
                  ->onDelete('cascade');

            $table->foreign('ISBN')
                  ->references('ISBN')
                  ->on('tbbuku')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbkeranjang_buku');
    }
};
