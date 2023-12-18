<?php

namespace App\Support;

class Money
{
    public static function format($amount): string
    {
        $amount = (float) $amount;
        $decimals = floor($amount) == $amount ? 0 : 2;

        return number_format($amount, $decimals, ',', ' ') . ' DH';
    }
}
