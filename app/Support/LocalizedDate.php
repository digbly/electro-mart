<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Throwable;

/**
 * Formats stored timestamps for the active storefront language.
 */
class LocalizedDate
{
    /**
     * @var array<string, array<string, string>>
     */
    protected const FORMATS = [
        'date' => [
            'en' => 'M j, Y',
            'vi' => 'd/m/Y',
        ],
        'datetime' => [
            'en' => 'M j, Y, H:i',
            'vi' => 'd/m/Y H:i',
        ],
        'datetime12' => [
            'en' => 'M j, Y, h:i A',
            'vi' => 'd/m/Y H:i',
        ],
    ];

    public static function format(?string $value, string $style = 'date'): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        $locale = app()->getLocale();
        $format = self::FORMATS[$style][$locale]
            ?? self::FORMATS[$style]['en']
            ?? self::FORMATS['date']['en'];

        try {
            return Carbon::parse($value)->format($format);
        } catch (Throwable) {
            return '';
        }
    }
}
