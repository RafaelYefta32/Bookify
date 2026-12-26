<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE VIEW "viewPinjamanUser" AS
            SELECT
                p."ID_Pinjaman",
                p."ISBN",
                b."Judul",
                u.name,
                u.email,
                p."Tanggal_pinjam",
                p."Tanggal_max_kembali",
                p."Tanggal_kembali",
                p."Status"
            FROM tbpinjaman AS p
            JOIN tbbuku AS b ON p."ISBN" = b."ISBN"
            JOIN tbuser AS u ON p."ID_User" = u.id
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS "viewPinjamanUser"');
    }
};
