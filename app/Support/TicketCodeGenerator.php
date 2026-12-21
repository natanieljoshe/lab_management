<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class TicketCodeGenerator
{
    /**
     * Generate a daily sequential ticket code (e.g. RP-20261221-001).
     * Call inside a database transaction so lockForUpdate() prevents duplicates on MySQL.
     */
    public static function generate(string $table, string $prefix, string $column = 'ticket_code'): string
    {
        $datePart = now('Asia/Jakarta')->format('Ymd');
        $basePrefix = "{$prefix}-{$datePart}-";

        $existingCodes = DB::table($table)
            ->where($column, 'like', $basePrefix . '%')
            ->lockForUpdate()
            ->pluck($column);

        $maxSequence = 0;
        foreach ($existingCodes as $code) {
            if (!is_string($code)) {
                continue;
            }
            $suffix = substr($code, strlen($basePrefix));
            if (ctype_digit($suffix)) {
                $maxSequence = max($maxSequence, (int) $suffix);
            }
        }

        return $basePrefix . str_pad((string) ($maxSequence + 1), 3, '0', STR_PAD_LEFT);
    }
}
