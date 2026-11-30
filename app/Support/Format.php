<?php

namespace App\Support;

class Format
{
    public const MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function month(int $m): string
    {
        return self::MONTHS[$m] ?? (string) $m;
    }

    public static function rupiah($n): string
    {
        return 'Rp '.number_format((float) $n, 0, ',', '.');
    }
}
