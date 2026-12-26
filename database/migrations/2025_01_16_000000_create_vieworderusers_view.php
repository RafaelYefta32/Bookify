<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE VIEW vieworderusers AS
            SELECT
                p."ID_Pemesanan" AS "ID_Pemesanan",
                p."Alamat" AS "Alamat",
                p."Tanggal" AS "Tanggal",
                pay."Total_harga" AS "Total_harga",
                pay."Status" AS "Status",
                MIN(d."ID_Keranjang") AS "ID_Keranjang",
                u.name AS "Nama",
                u.email AS "Email"
            FROM tbpemesanan AS p
            JOIN tbpembayaran AS pay ON p."ID_Pemesanan" = pay."ID_Pemesanan"
            LEFT JOIN tbpemesanan_detail AS d ON p."ID_Pemesanan" = d."ID_Pemesanan"
            JOIN tbkeranjang AS c ON d."ID_Keranjang" = c."ID_Keranjang"
            JOIN tbuser AS u ON c."ID_User" = u.id
            GROUP BY
                p."ID_Pemesanan",
                p."Alamat",
                p."Tanggal",
                pay."Total_harga",
                pay."Status",
                u.name,
                u.email
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS vieworderusers');
    }
};
