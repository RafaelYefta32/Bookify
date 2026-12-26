<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE VIEW "viewUserPesan" AS
            SELECT
                p."ID_Pesan",
                u.name,
                u.email,
                p."Subjek",
                p."Pesan",
                p."Tanggal"
            FROM tbuser AS u
            JOIN tbpesan AS p ON u.id = p."ID_User"
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS "viewUserPesan"');
    }
};
