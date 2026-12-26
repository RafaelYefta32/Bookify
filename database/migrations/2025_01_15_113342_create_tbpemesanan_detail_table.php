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
        Schema::create('tbpemesanan_detail', function (Blueprint $table) {
            $table->id();
            $table->string('ID_Keranjang', 10);
            $table->string('ID_Pemesanan',10);
            $table->string('ISBN',13);
            $table->integer('Jumlah_buku');
            $table->float('Total_harga');

            $table->foreign('ID_Keranjang')
                  ->references('ID_Keranjang')
                  ->on('tbkeranjang')
                  ->onDelete('cascade');

            $table->foreign('ID_Pemesanan')
                  ->references('ID_Pemesanan')
                  ->on('tbpemesanan')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbpemesanan_detail');
    }
};
