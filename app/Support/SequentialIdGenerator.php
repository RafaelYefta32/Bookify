<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class SequentialIdGenerator
{
    public function next(string $sequence, string $prefix): string
    {
        return DB::transaction(function () use ($sequence, $prefix): string {
            $updated = DB::table('application_sequences')
                ->where('name', $sequence)
                ->increment('value');

            if ($updated !== 1) {
                throw new RuntimeException("The [$sequence] ID sequence is missing.");
            }

            $value = DB::table('application_sequences')
                ->where('name', $sequence)
                ->value('value');

            return $prefix.str_pad((string) $value, 4, '0', STR_PAD_LEFT);
        });
    }
}
