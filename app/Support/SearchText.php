<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Turns Turkish text into a lowercase, accent-free form so that "Elektrikçi",
 * "ELEKTRİKÇİ" and "elektrikci" all match each other, whatever the database collation is.
 */
class SearchText
{
    public static function normalize(?string $text): string
    {
        $text = strtr((string) $text, ['İ' => 'i', 'I' => 'ı']);
        $text = Str::ascii(mb_strtolower($text, 'UTF-8'), 'tr');
        $text = preg_replace('/[^a-z0-9]+/', ' ', strtolower($text)) ?? '';

        return trim($text);
    }

    /**
     * Splits a search phrase into normalized words, ignoring one-letter fragments.
     *
     * @return list<string>
     */
    public static function terms(?string $phrase): array
    {
        $words = explode(' ', static::normalize($phrase));

        return array_values(array_unique(array_filter($words, fn (string $word): bool => mb_strlen($word) >= 2)));
    }
}
