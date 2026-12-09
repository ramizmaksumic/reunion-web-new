<?php

namespace App\Support;

class SeoUrl
{
    public const ORIGIN = 'https://reunionagencija.com';

    public static function portfolio(int $page = 1): string
    {
        return self::ORIGIN . route('portfolio', $page > 1 ? ['page' => $page] : [], false);
    }
}
