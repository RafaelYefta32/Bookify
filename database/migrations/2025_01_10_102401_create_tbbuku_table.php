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
        Schema::create('tbbuku', function (Blueprint $table) {
            $table->string('ISBN', 13)->primary();
            $table->string('Judul', 50);
            $table->string('Genre', 20);
            $table->string('Author', 50);
            $table->float('Harga');
            $table->date('Tahun_terbit');
            $table->string('Status_loan',20);
            $table->string('No_rak',10);
            $table->integer('Stok');
            $table->string('Cover', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbbuku');
    }
};
