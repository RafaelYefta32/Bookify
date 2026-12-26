<?php

namespace App\Dao;

use App\Models\Buku;
use App\Models\Keranjang;
use App\Support\SequentialIdGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class CartDao
{
    public function __construct(private SequentialIdGenerator $ids)
    {
    }

    public function addCart(array $cart): bool
    {
        $quantity = (int) $cart['jumlah'];
        if ($quantity < 1) {
            return false;
        }

        $connection = DB::connection();
        $transactionLevelBefore = $connection->transactionLevel();
        $pdoInTransactionBefore = $connection->getPdo()->inTransaction();

        $operation = function () use ($cart, $quantity): bool {
            $basket = Keranjang::query()
                ->where('ID_User', Auth::id())
                ->lockForUpdate()
                ->first();
            $book = Buku::query()
                ->where('ISBN', $cart['ISBN'])
                ->lockForUpdate()
                ->first();

            if ($basket === null || $book === null || $book->Stok < $quantity) {
                return false;
            }

            $alreadyInCart = DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $basket->ID_Keranjang)
                ->where('ISBN', $book->ISBN)
                ->exists();
            if ($alreadyInCart) {
                return false;
            }

            DB::table('tbkeranjang_buku')->insert([
                'ID_Keranjang' => $basket->ID_Keranjang,
                'ISBN' => $book->ISBN,
                'Status' => 'unchecked',
                'Jumlah_buku' => $quantity,
                'Total_harga' => $quantity * $book->Harga,
            ]);

            $book->decrement('Stok', $quantity);

            return true;
        };

        try {
            return $connection->transaction($operation);
        } catch (QueryException $exception) {
            $sqlstate = $exception->errorInfo[0] ?? (string) $exception->getCode();
            Log::error('Cart add database transaction failed', [
                'sqlstate' => $sqlstate,
                'transaction_level_before' => $transactionLevelBefore,
                'pdo_in_transaction_before' => $pdoInTransactionBefore,
                'transaction_level_after_rollback' => $connection->transactionLevel(),
            ]);

            if (
                $sqlstate === '25P02'
                && $transactionLevelBefore === 0
                && !$pdoInTransactionBefore
            ) {
                $connectionName = $connection->getName();
                Log::warning('Retrying cart add after PostgreSQL aborted transaction', [
                    'sqlstate' => $sqlstate,
                ]);
                DB::purge($connectionName);

                return DB::connection($connectionName)->transaction($operation);
            }

            throw $exception;
        }
    }

    public function updateCart(array $cart): bool
    {
        $isbns = array_values(array_unique($cart['isbn']));
        if ($isbns === []) {
            return false;
        }

        return DB::transaction(function () use ($cart, $isbns): bool {
            $ownsBasket = Keranjang::query()
                ->where('ID_Keranjang', $cart['id_keranjang'])
                ->where('ID_User', Auth::id())
                ->exists();
            if (!$ownsBasket) {
                return false;
            }

            $matchingBooks = DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $cart['id_keranjang'])
                ->whereIn('ISBN', $isbns)
                ->count();
            if ($matchingBooks !== count($isbns)) {
                return false;
            }

            DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $cart['id_keranjang'])
                ->whereIn('ISBN', $isbns)
                ->update(['Status' => 'checked']);

            return true;
        });
    }

    public function deleteCart(array $cart): bool
    {
        return DB::transaction(function () use ($cart): bool {
            $basket = Keranjang::query()
                ->where('ID_Keranjang', $cart['id_keranjang'])
                ->where('ID_User', Auth::id())
                ->exists();
            if (!$basket) {
                return false;
            }

            $item = DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $cart['id_keranjang'])
                ->where('ISBN', $cart['isbn'])
                ->lockForUpdate()
                ->first();
            if ($item === null) {
                return false;
            }

            Buku::query()->where('ISBN', $item->ISBN)->increment('Stok', $item->Jumlah_buku);
            DB::table('tbkeranjang_buku')
                ->where('ID_Keranjang', $item->ID_Keranjang)
                ->where('ISBN', $item->ISBN)
                ->delete();

            return true;
        });
    }
}
