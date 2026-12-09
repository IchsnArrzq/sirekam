<?php

namespace App\Actions;

use Illuminate\Support\Facades\DB;

/**
 * Menghasilkan nomor urut berikutnya untuk sebuah key secara atomik (row lock).
 * Panggil di dalam transaksi pemanggil agar nomor ikut rollback bila proses gagal.
 */
class GenerateSequenceNumberAction
{
    public function handle(string $key): int
    {
        return DB::transaction(function () use ($key): int {
            DB::table('sequences')->insertOrIgnore(['key' => $key, 'value' => 0]);

            $next = (int) DB::table('sequences')->where('key', $key)->lockForUpdate()->value('value') + 1;

            DB::table('sequences')->where('key', $key)->update(['value' => $next]);

            return $next;
        });
    }
}
