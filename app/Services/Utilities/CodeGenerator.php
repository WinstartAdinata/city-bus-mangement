<?php

namespace App\Services\Utilities;

use Illuminate\Support\Str;

/**
 * Format kode unik yang dipakai service maupun seeder: BK000001, TR000001, BU000001.
 */
class CodeGenerator
{
    public static function make(string $prefix, int $id): string
    {
        return $prefix . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    /** Pengisi sementara (kolom kode NOT NULL) sebelum id tersedia. */
    public static function temporary(): string
    {
        return 'TMP-' . Str::uuid();
    }
}
