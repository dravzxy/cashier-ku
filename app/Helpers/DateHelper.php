<?php

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    public static function formatDate($date, $format = 'd M Y')
    {
        return Carbon::parse($date)->format($format);
    }

    public static function formatDateTime($date, $format = 'd M Y H:i:s')
    {
        return Carbon::parse($date)->format($format);
    }

    public static function toIndonesian($date)
    {
        return Carbon::parse($date)->locale('id')->translatedFormat('d F Y');
    }
}