<?php

namespace App\Support;

use Modules\Ecommerce\Support\Money;

/**
 * Formats the integer-cent amounts stored by the ecommerce module for display.
 */
class Price
{
    public static function currency(): string
    {
        return (string) config('ecommerce.currency', 'VND');
    }

    public static function format(?int $cents, ?string $currency = null): string
    {
        $cents ??= 0;
        $currency = strtoupper($currency ?? self::currency());

        if ($currency === 'VND') {
            $negative = $cents < 0;
            $amount = intdiv(abs($cents), 100);

            return ($negative ? '-' : '').number_format($amount, 0, ',', '.').'₫';
        }

        return Money::format($cents, $currency);
    }

    /**
     * Convert a whole currency amount typed in a filter form to cents.
     */
    public static function fromInput(mixed $amount): ?int
    {
        if ($amount === null || $amount === '' || ! is_numeric($amount)) {
            return null;
        }

        return max(0, (int) round(((float) $amount) * 100));
    }
}
