<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_sequences', function (Blueprint $table) {
            $table->string('name', 20)->primary();
            $table->unsignedBigInteger('value')->default(0);
        });

        DB::table('application_sequences')->insert([
            ['name' => 'cart', 'value' => 0],
            ['name' => 'order', 'value' => 0],
            ['name' => 'loan', 'value' => 0],
            ['name' => 'fine', 'value' => 0],
            ['name' => 'message', 'value' => 0],
            ['name' => 'payment', 'value' => 0],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('application_sequences');
    }
};
