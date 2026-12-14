<?php

namespace App\Support;

/**
 * Numéros de téléphone : format ivoirien (10 chiffres, ex. 07 00 00 00 00) ou international (+33…).
 * Stockés sous une forme lisible (+225 07 00 00 00 00) et convertibles pour WhatsApp / appel.
 */
class Phone
{
    /** Chiffres au format international sans « + » (ex. 2250700000000), ou null si invalide. */
    public static function digits(?string $raw): ?string
    {
        $raw = trim((string) $raw);
        if ($raw === '' || preg_match('/[^\d\s+().\-\/]/', $raw)) {
            return null;
        }
        $plus = str_starts_with($raw, '+') || str_starts_with($raw, '00');
        $d = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($raw, '00')) {
            $d = substr($d, 2);
        }

        if (! $plus && strlen($d) === 10 && preg_match('/^0[1579]|^2[157]/', $d)) {
            return '225'.$d;                                   // numéro ivoirien local
        }
        if (str_starts_with($d, '225')) {
            return strlen($d) === 13 ? $d : null;               // +225 + 10 chiffres
        }

        return ($plus && strlen($d) >= 8 && strlen($d) <= 15) ? $d : null; // autre pays
    }

    public static function isValid(?string $raw): bool
    {
        return self::digits($raw) !== null;
    }

    /** Forme lisible : +225 07 00 00 00 00. */
    public static function format(?string $raw): ?string
    {
        $d = self::digits($raw);
        if ($d === null) {
            return $raw;
        }
        if (str_starts_with($d, '225')) {
            return '+225 '.trim(chunk_split(substr($d, 3), 2, ' '));
        }

        return '+'.$d;
    }

    public static function tel(?string $raw): string
    {
        return '+'.(self::digits($raw) ?? preg_replace('/\D+/', '', (string) $raw));
    }

    public static function whatsapp(?string $raw, ?string $text = null): string
    {
        $d = self::digits($raw) ?? preg_replace('/\D+/', '', (string) $raw);

        return 'https://wa.me/'.$d.($text ? '?text='.rawurlencode($text) : '');
    }
}
