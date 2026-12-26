<?php

namespace App\Dao;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use App\Support\SequentialIdGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderDao
{
    public function __construct(private SequentialIdGenerator $ids)
    {
    }

    public function addOrder(array $order): bool
    {
        return DB::transaction(function () use ($order): bool {
            $ownsBasket = DB::table('tbkeranjang')
                ->where('ID_Keranjang', $order['id_keranjang'])
                ->where('ID_User', Auth::id())
                ->exists();
            if (!$ownsBasket) {
                return false;
            }

            $cartItems = DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $order['id_keranjang'])
                ->where('Status', 'checked')
                ->lockForUpdate()
                ->get();
            if ($cartItems->isEmpty()) {
                return false;
            }

            $subtotal = 0;
            foreach ($cartItems as $item) {
                $subtotal += $item->Total_harga;
            }

            $shippingFee = match ($order['metode_kirim']) {
                'JNE Express' => 10000,
                'Regular Delivery' => 0,
                default => 15000,
            };
            $total = round(($subtotal + $shippingFee) * 1.1, 2);
            $orderId = $this->ids->next('order', 'OR-');

            Pemesanan::query()->create([
                'ID_Pemesanan' => $orderId,
                'Alamat' => $order['alamat'],
                'Metode_kirim' => $order['metode_kirim'],
                'Tanggal' => now()->toDateString(),
            ]);

            foreach ($cartItems as $item) {
                DB::table('tbpemesanan_detail')->insert([
                    'ID_Keranjang' => $item->ID_Keranjang,
                    'ID_Pemesanan' => $orderId,
                    'ISBN' => $item->ISBN,
                    'Jumlah_buku' => $item->Jumlah_buku,
                    'Total_harga' => $item->Total_harga,
                ]);
            }

            Pembayaran::query()->create([
                'ID_Pembayaran' => $this->ids->next('payment', 'M-'),
                'ID_Pemesanan' => $orderId,
                'Total_harga' => $total,
                'Tanggal' => null,
                'Status' => 'pending',
                'Metode_bayar' => $order['metode_bayar'],
            ]);

            foreach ($cartItems as $item) {
                DB::table('tbbuku')
                    ->where('ISBN', $item->ISBN)
                    ->increment('Stok', $item->Jumlah_buku);
            }

            DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $order['id_keranjang'])
                ->where('Status', 'checked')
                ->delete();

            return true;
        });
    }

    public function updateOrder(array $order): bool
    {
        return Pembayaran::query()
            ->where('ID_Pemesanan', $order['id_pemesanan'])
            ->update([
                'Status' => $order['status'],
                'Tanggal' => $order['tanggal'],
            ]) > 0;
    }
}
