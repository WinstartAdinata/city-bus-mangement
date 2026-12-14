<?php

namespace App\Services\Utilities;

use Illuminate\Support\Str;

class CodeGenerator
{
    public static function make(string $prefix, int $id): string
    {
        return $prefix . str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }

    public static function temporary(): string
    {
        return 'TMP-' . Str::uuid();
    }
}
