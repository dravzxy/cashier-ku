<?php

namespace App\Helpers;

class NumberHelper
{
    public static function format($number, $decimal = 0)
    {
        return number_format($number, $decimal, ',', '.');
    }

    public static function toRupiah($number)
    {
        return 'Rp ' . self::format($number);
    }

    public static function parse($text)
    {
        return (float) str_replace(['.', ','], ['', '.'], $text);
    }
}