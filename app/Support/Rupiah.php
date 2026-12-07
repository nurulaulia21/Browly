<?php

namespace App\Support;

class Rupiah
{
    /** Format angka menjadi "Rp1.234.567" (negatif: "-Rp50.000"). */
    public static function format(int|float|null $angka): string
    {
        $angka = (int) round($angka ?? 0);

        return ($angka < 0 ? '-' : '').'Rp'.number_format(abs($angka), 0, ',', '.');
    }
}
