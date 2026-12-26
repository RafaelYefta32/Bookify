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
        Schema::create('tbpembayaran', function (Blueprint $table) {
            $table->string('ID_Pembayaran',10)->primary();
            $table->string('ID_Pemesanan',10);
            $table->float('Total_harga');
            $table->date('Tanggal')->nullable();
            $table->string('Status',10);
            $table->string('Metode_bayar');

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
        Schema::dropIfExists('tbpembayaran');
    }
};
