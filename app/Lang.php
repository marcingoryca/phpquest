<?php

declare(strict_types=1);

namespace App;

/**
 * Minimal language holder for server-side messages and content selection.
 */
final class Lang
{
    private static string $lang = 'pl';

    public static function set(string $lang): void
    {
        self::$lang = $lang === 'en' ? 'en' : 'pl';
    }

    public static function get(): string
    {
        return self::$lang;
    }

    public static function isEn(): bool
    {
        return self::$lang === 'en';
    }

    public static function t(string $pl, string $en): string
    {
        return self::$lang === 'en' ? $en : $pl;
    }
}
