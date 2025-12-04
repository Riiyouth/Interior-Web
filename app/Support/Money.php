<?php

namespace App\Support;

class Money
{
    /**
     * Format number to Indonesian Rupiah style, e.g. 1250000 -> "Rp 1.250.000"
     */
    public static function format($amount)
    {
        if ($amount === null || $amount === '') {
            return '';
        }

        $value = (float) $amount;
        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}
