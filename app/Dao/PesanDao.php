<?php

namespace App\Dao;

use App\Models\Pesan;
use App\Support\SequentialIdGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesanDao
{
    public function __construct(private SequentialIdGenerator $ids)
    {
    }

    public function addMessage(array $pesan): bool
    {
        $userId = Auth::id();
        if ($userId === null) {
            return false;
        }

        return DB::transaction(function () use ($pesan, $userId): bool {
            Pesan::query()->create([
                'ID_Pesan' => $this->ids->next('message', 'MSG-'),
                'ID_User' => $userId,
                'Subjek' => $pesan['subjek'],
                'Pesan' => $pesan['message'],
                'Reply' => null,
                'Tanggal' => now()->toDateString(),
            ]);

            return true;
        });
    }

    public function updateMessage(array $pesan): bool
    {
        return Pesan::query()
            ->where('ID_Pesan', $pesan['id_pesan'])
            ->update(['Reply' => $pesan['reply']]) > 0;
    }
}
