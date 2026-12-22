<?php

namespace App\Support;

/**
 * Email helpers (Statamic's `obfuscate_email` modifier, used by Peak's buttons).
 */
class Email
{
    /**
     * Randomly encodes each character as a decimal or hex entity, or leaves it as is,
     * and always encodes `@`, so the address is harder for bots to harvest.
     */
    public static function obfuscate(string $email): string
    {
        $safe = '';

        foreach (mb_str_split($email) as $letter) {
            $ord = mb_ord($letter);

            $safe .= match (random_int(1, 3)) {
                1 => "&#{$ord};",
                2 => '&#x' . dechex($ord) . ';',
                default => e($letter),
            };
        }

        return str_replace('@', '&#64;', $safe);
    }
}
