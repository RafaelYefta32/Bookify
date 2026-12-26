<?php

namespace App\Dao;

use App\Models\Buku;
use App\Models\Denda;
use App\Models\Pinjaman;
use App\Support\SequentialIdGenerator;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LoanDao
{
    public function __construct(private SequentialIdGenerator $ids)
    {
    }

    public function addLoan(array $loan): bool
    {
        $connection = DB::connection();
        $transactionLevelBefore = $connection->transactionLevel();
        $pdoInTransactionBefore = $connection->getPdo()->inTransaction();

        $operation = function () use ($loan): bool {
            $book = Buku::query()
                ->where('ISBN', $loan['isbn'])
                ->lockForUpdate()
                ->first();
            if ($book === null || $book->Status_loan !== 'Tersedia') {
                return false;
            }

            Pinjaman::query()->create([
                'ID_Pinjaman' => $this->ids->next('loan', 'L-'),
                'ID_User' => $loan['id_user'],
                'ISBN' => $loan['isbn'],
                'Tanggal_pinjam' => $loan['borrow_date'],
                'Tanggal_max_kembali' => $loan['max_date'],
                'Tanggal_kembali' => $loan['return_date'],
                'Status' => $loan['status'],
            ]);

            $book->update(['Status_loan' => 'Tidak tersedia']);

            return true;
        };

        try {
            return $connection->transaction($operation);
        } catch (QueryException $exception) {
            $sqlstate = $exception->errorInfo[0] ?? (string) $exception->getCode();
            Log::error('Loan add database transaction failed', [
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
                Log::warning('Retrying loan add after PostgreSQL aborted transaction', [
                    'sqlstate' => $sqlstate,
                ]);
                DB::purge($connectionName);

                return DB::connection($connectionName)->transaction($operation);
            }

            throw $exception;
        }
    }

    public function editLoan(string $id): bool
    {
        return DB::transaction(function () use ($id): bool {
            $loan = Pinjaman::query()
                ->where('ID_Pinjaman', $id)
                ->lockForUpdate()
                ->first();
            if ($loan === null || $loan->Status === 'Done') {
                return false;
            }

            $dueDate = Carbon::parse($loan->Tanggal_max_kembali)->startOfDay();
            $today = now()->startOfDay();
            $daysLate = max(0, (int) $dueDate->diffInDays($today, false));

            if ($daysLate > 0) {
                Denda::query()->create([
                    'ID_Denda' => $this->ids->next('fine', 'F-'),
                    'ID_Pinjaman' => $id,
                    'Jumlah' => 10000 * $daysLate,
                ]);
            }

            $loan->update([
                'Status' => 'Done',
                'Tanggal_kembali' => $today->toDateString(),
            ]);

            Buku::query()
                ->where('ISBN', $loan->ISBN)
                ->update(['Status_loan' => 'Tersedia']);

            return true;
        });
    }
}
