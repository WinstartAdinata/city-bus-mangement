<?php

namespace App\Services\Utilities;

use Illuminate\Validation\ValidationException;

class PlateNumber
{
    public const AREA_CODES = [
        // Jawa
        'A',
        'B',
        'D',
        'E',
        'F',
        'G',
        'H',
        'K',
        'L',
        'M',
        'N',
        'P',
        'R',
        'S',
        'T',
        'W',
        'Z',
        'AA',
        'AB',
        'AD',
        'AE',
        'AG',
        // Sumatera
        'BA',
        'BB',
        'BD',
        'BE',
        'BG',
        'BH',
        'BK',
        'BL',
        'BM',
        'BN',
        'BP',
        // Kalimantan
        'DA',
        'KB',
        'KH',
        'KT',
        'KU',
        // Sulawesi
        'DB',
        'DC',
        'DD',
        'DL',
        'DM',
        'DN',
        'DP',
        'DT',
        'DW',
        // Bali & Nusa Tenggara
        'DH',
        'DK',
        'DR',
        'EA',
        'EB',
        'ED',
        // Maluku & Papua
        'DE',
        'DG',
        'PA',
        'PB',
        'PG',
        'PS',
        'PT',
        'PY',
    ];

    public static function normalize(string $value): string
    {
        $value = strtoupper(trim($value));

        if (!preg_match('/^([A-Z]{1,2})\s*([1-9][0-9]{0,3})\s*([A-Z]{0,3})$/', $value, $parts)) {
            return $value;
        }

        return trim("{$parts[1]} {$parts[2]} {$parts[3]}");
    }

    public static function isValid(string $value): bool
    {
        return preg_match('/^([A-Z]{1,2}) [1-9][0-9]{0,3}( [A-Z]{1,3})?$/D', self::normalize($value), $parts) === 1
            && in_array($parts[1], self::AREA_CODES, true);
    }

    /**
     * @throws ValidationException
     */
    public static function validated(string $value): string
    {
        if (!self::isValid($value)) {
            throw ValidationException::withMessages([
                'plate_number' => __('messages.validation.plate_number'),
            ]);
        }

        return self::normalize($value);
    }
}
