<?php

namespace App\Support;

/**
 * Resolves localized values for admin-editable theme copy settings.
 *
 * The base theme setting key stores the default-language value for backwards
 * compatibility, while every additional configured language stores its own
 * `{key}_{locale}` theme setting so the customizer can edit both values.
 */
class ThemeCopy
{
    /**
     * Theme setting keys whose values are marketing copy that must be
     * translated per locale, mapped to their translation fallback key.
     *
     * @var array<string, string>
     */
    public const KEYS = [
        'announcement' => 'announcement_default',
        'address' => 'address_default',
        'hero_eyebrow' => 'hero_eyebrow_default',
        'hero_title' => 'hero_title_default',
        'hero_subtitle' => 'hero_subtitle_default',
        'hero_cta_label' => 'hero_cta_default',
        'banner_primary_title' => 'banner_primary_default_title',
        'banner_primary_subtitle' => 'banner_primary_default_subtitle',
        'banner_secondary_title' => 'banner_secondary_default_title',
        'banner_secondary_subtitle' => 'banner_secondary_default_subtitle',
        'footer_about' => 'footer_about_default',
        'footer_note' => 'footer_note_default',
        'newsletter_title' => 'newsletter_title_default',
        'newsletter_description' => 'newsletter_description_default',
    ];

    /**
     * Locale-specific theme setting key for a base key.
     */
    public static function key(string $key, string $locale): string
    {
        return $key.'_'.$locale;
    }

    /**
     * Locale codes that need a separate theme setting row (all configured
     * languages except the default language, which uses the base key).
     *
     * @return list<string>
     */
    public static function additionalLocales(): array
    {
        $default = LocalizedUrl::defaultLocale();

        return array_values(array_filter(
            array_keys(LocalizedUrl::languages()),
            fn ($code) => (string) $code !== $default
        ));
    }

    /**
     * Return the localized theme copy for the current request locale with a
     * translated fallback when nothing has been configured yet.
     */
    public static function get(string $key, ?string $fallbackKey = null): string
    {
        $locale = app()->getLocale();
        $fallbackKey ??= self::KEYS[$key] ?? null;

        $localized = theme_setting(self::key($key, $locale));

        if (is_string($localized) && trim($localized) !== '') {
            return $localized;
        }

        if ($locale === LocalizedUrl::defaultLocale()) {
            $base = theme_setting($key);

            if (is_string($base) && trim($base) !== '') {
                return $base;
            }
        }

        if ($fallbackKey !== null) {
            return (string) __('frontend.'.$fallbackKey);
        }

        return '';
    }
}
