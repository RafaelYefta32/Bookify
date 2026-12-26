<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class SequentialIdGenerator
{
    public function next(string $sequence, string $prefix): string
    {
        $row = DB::selectOne(
            'UPDATE application_sequences SET value = value + 1 WHERE name = ? RETURNING value',
            [$sequence]
        );

        if ($row === null) {
            throw new RuntimeException("The [$sequence] ID sequence is missing.");
        }

        return $prefix.str_pad((string) $row->value, 4, '0', STR_PAD_LEFT);
    }
}
