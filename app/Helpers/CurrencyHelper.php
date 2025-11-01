<?php

namespace App\Helpers;

use Stringable;

class CurrencyHelper
{
    public static function format(int|float|string|Stringable|null $amount, string $suffix = 'F CFA', ?string $emptyPlaceholder = null): string
    {
        if ($amount === null || $amount === '') {
            return $emptyPlaceholder ?? '—';
        }

        if ($amount instanceof Stringable) {
            $amount = (string) $amount;
        }

        if (is_string($amount) && trim($amount) === '') {
            return $emptyPlaceholder ?? '—';
        }

        $numeric = (float) $amount;

        if (! is_finite($numeric)) {
            return $emptyPlaceholder ?? '—';
        }

        $rounded = (int) \round($numeric);

        return \number_format($rounded, 0, ',', ' ') . ' ' . $suffix;
    }
}
