<?php

namespace App\Support;

use Illuminate\Support\Carbon;

final class Wib
{
    public const TIMEZONE = 'Asia/Jakarta';

    public static function now(): Carbon
    {
        return now(self::TIMEZONE)->locale('id');
    }
}
