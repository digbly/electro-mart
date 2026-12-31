<?php

namespace App\Support;

use Digbly\Core\Blog\Models\CategoryTranslation as BlogCategoryTranslation;
use Digbly\Core\Blog\Models\PostTranslation;
use Digbly\Core\Models\Language;
use Digbly\Core\Models\Pages\PageTranslation;
use Modules\Ecommerce\Models\CategoryTranslation;
use Modules\Ecommerce\Models\ProductTranslation;
use Throwable;

/**
 * Resolves public URLs for the active language, including translated content
 * slugs, and builds alternate-language URLs for switchers and hreflang links.
 */
class LocalizedUrl
{
    /**
     * Reserved first path segments that are never content slugs.
     */
    protected const RESERVED_SEGMENTS = [
        'admin',
        'auth',
        'cart',
        'categories',
        'checkout',
        'collections',
        'email',
        'forgot-password',
        'login',
        'logout',
        'orders',
        'posts',
        'products',
        'profile',
        'register',
        'reset-password',
        'search',
        'sitemap',
    ];

    /**
     * Request-scoped memo of translated slug lookups.
     *
     * @var array<string, string>
     */
    protected static array $slugCache = [];

    public static function flush(): void
    {
        self::$slugCache = [];
    }

    /**
     * Configured language codes, falling back to config when the languages
     * table is not available yet (e.g. during install or test boot).
     *
     * @return list<string>
     */
    public static function codes(): array
    {
        $codes = [];

        try {
            $codes = Language::codes();
        } catch (Throwable) {
            $codes = [];
        }

        if ($codes === []) {
            $fallback = config('frontend.fallback_locales', [config('translatable.fallback_locale', 'en')]);
            $codes = is_array($fallback) ? $fallback : [$fallback];
            $codes = array_values(array_filter($codes, 'is_string'));
        }

        if ($codes === []) {
            $codes = [(string) config('translatable.fallback_locale', 'en')];
        }

        return array_values(array_unique($codes));
    }

    /**
     * Route regular expression matching only configured language codes.
     */
    public static function routePattern(): string
    {
        $codes = self::codes();
        usort($codes, fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        return implode('|', array_map(fn (string $code): string => preg_quote($code, '/'), $codes));
    }

    /**
     * Codes and display names of the configured languages.
     *
     * @return array<string, string>
     */
    public static function languages(): array
    {
        try {
            $languages = Language::languages();

            if ($languages->isNotEmpty()) {
                return $languages
                    ->mapWithKeys(fn (Language $language): array => [(string) $language->code => (string) $language->name])
                    ->all();
            }
        } catch (Throwable) {
            // Fall through to the configured defaults.
        }

        $names = ['en' => 'English', 'vi' => 'Vietnamese'];
        $result = [];

        foreach (self::codes() as $code) {
            $result[$code] = $names[$code] ?? strtoupper($code);
        }

        return $result;
    }

    public static function defaultLocale(): string
    {
        try {
            $default = setting('language');

            if (is_string($default) && $default !== '') {
                return $default;
            }
        } catch (Throwable) {
            // Fall through to config.
        }

        return (string) config('translatable.fallback_locale', 'en');
    }

    public static function isPrefixMode(): bool
    {
        try {
            return setting('multiple_language', 'none') === 'prefix';
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Localize an internal link for the given locale, translating known content
     * slugs such as static pages, products, collections, categories and posts.
     * External links, anchors and non-path links are returned untouched.
     */
    public static function resolve(?string $url, ?string $locale = null): ?string
    {
        if ($url === null) {
            return null;
        }

        $url = trim($url);

        if ($url === ''
            || str_starts_with($url, '#')
            || str_starts_with($url, '//')
            || preg_match('#^[a-z][a-z0-9+.-]*:#i', $url) === 1) {
            return $url;
        }

        $locale ??= app()->getLocale();

        $fragment = '';
        if (($fragmentPos = strpos($url, '#')) !== false) {
            $fragment = substr($url, $fragmentPos);
            $url = substr($url, 0, $fragmentPos);
        }

        $query = '';
        if (($queryPos = strpos($url, '?')) !== false) {
            $query = substr($url, $queryPos);
            $url = substr($url, 0, $queryPos);
        }

        $segments = array_values(array_filter(
            explode('/', trim($url, '/')),
            fn (string $segment): bool => $segment !== ''
        ));

        if ($segments !== [] && in_array($segments[0], self::codes(), true)) {
            array_shift($segments);
        }

        $segments = self::translateSegments($segments, $locale);
        $path = implode('/', $segments);

        return self::path($path, $locale).$query.$fragment;
    }

    /**
     * Build a root-relative URL for a path in the given locale.
     */
    public static function path(string $path, string $locale): string
    {
        $prefix = self::isPrefixMode() && $locale !== self::defaultLocale()
            ? '/'.trim($locale, '/')
            : '';

        $path = trim($path, '/');
        $url = $prefix.($path !== '' ? '/'.$path : '');

        return $url !== '' ? $url : '/';
    }

    /**
     * Resolve a translated slug for a content type in the target locale.
     */
    public static function translatedSlug(string $type, string $slug, string $locale): string
    {
        $map = [
            'page' => [PageTranslation::class, 'page_id'],
            'product' => [ProductTranslation::class, 'product_id'],
            'category' => [CategoryTranslation::class, 'category_id'],
            'post_category' => [BlogCategoryTranslation::class, 'post_category_id'],
            'post' => [PostTranslation::class, 'post_id'],
        ];

        if ($slug === '' || ! isset($map[$type])) {
            return $slug;
        }

        $cacheKey = $type.'|'.$slug.'|'.$locale;

        if (isset(self::$slugCache[$cacheKey])) {
            return self::$slugCache[$cacheKey];
        }

        [$model, $foreignKey] = $map[$type];

        try {
            $source = $model::query()->where('slug', $slug)->first();

            if ($source === null) {
                return self::$slugCache[$cacheKey] = $slug;
            }

            $target = $model::query()
                ->where($foreignKey, $source->{$foreignKey})
                ->where('locale', $locale)
                ->value('slug');

            return self::$slugCache[$cacheKey] = (is_string($target) && $target !== '') ? $target : $slug;
        } catch (Throwable) {
            return $slug;
        }
    }

    /**
     * Resolve the canonical locale and slug for a content translation.
     *
     * Returns null when the requested slug has no canonical variant to
     * redirect to (for example a fallback language without a translated slug).
     *
     * @return array{locale: string, slug: string}|null
     */
    public static function canonicalTranslation(string $type, string $slug, string $servedLocale): ?array
    {
        $map = [
            'page' => [PageTranslation::class, 'page_id'],
            'product' => [ProductTranslation::class, 'product_id'],
            'category' => [CategoryTranslation::class, 'category_id'],
            'post_category' => [BlogCategoryTranslation::class, 'post_category_id'],
            'post' => [PostTranslation::class, 'post_id'],
        ];

        if ($slug === '' || ! isset($map[$type])) {
            return null;
        }

        [$model, $foreignKey] = $map[$type];

        try {
            $source = $model::query()->where('slug', $slug)->first();

            if ($source === null) {
                return null;
            }

            $matchedLocale = (string) $source->locale;
            $matchedSlug = (string) $source->slug;
            $defaultLocale = self::defaultLocale();

            $current = $model::query()
                ->where($foreignKey, $source->{$foreignKey})
                ->where('locale', $servedLocale)
                ->first();
            $currentSlug = $current !== null && (string) $current->slug !== ''
                ? (string) $current->slug
                : null;

            if ($matchedLocale === $servedLocale) {
                return ['locale' => $matchedLocale, 'slug' => $matchedSlug];
            }

            if ($currentSlug !== null && $servedLocale !== $defaultLocale) {
                return ['locale' => $servedLocale, 'slug' => $currentSlug];
            }

            if ($currentSlug !== null && $matchedLocale !== $defaultLocale) {
                return ['locale' => $matchedLocale, 'slug' => $matchedSlug];
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Build the equivalent URL for another locale, preserving the query string.
     */
    public static function alternate(string $locale): string
    {
        $path = trim((string) request()->path(), '/');
        $segments = $path === '' ? [] : explode('/', $path);
        $codes = self::codes();
        $routeName = (string) (request()->route()?->getName() ?? '');
        $currentLocale = app()->getLocale();

        if ($segments !== []
            && in_array($segments[0], $codes, true)
            && (str_starts_with($routeName, 'frontend.locale.') || $segments[0] === $currentLocale)) {
            array_shift($segments);
        }

        $segments = self::translateSegments($segments, $locale);
        $url = url(self::path(implode('/', $segments), $locale));
        $query = request()->getQueryString();

        if (is_string($query) && $query !== '') {
            $url .= '?'.$query;
        }

        return $url;
    }

    /**
     * Alternate URL for every configured language.
     *
     * @return array<string, string>
     */
    public static function alternateLinks(): array
    {
        $links = [];

        foreach (array_keys(self::languages()) as $code) {
            $links[(string) $code] = self::alternate((string) $code);
        }

        return $links;
    }

    /**
     * Language switcher entries for the active request.
     *
     * @return list<array{code: string, name: string, url: string, current: bool}>
     */
    public static function switcher(): array
    {
        $current = app()->getLocale();
        $entries = [];

        foreach (self::languages() as $code => $name) {
            $code = (string) $code;

            $entries[] = [
                'code' => $code,
                'name' => $name,
                'url' => self::alternate($code),
                'current' => $code === $current,
            ];
        }

        return $entries;
    }

    /**
     * Translate slug segments of a path for the target locale.
     *
     * @param  list<string>  $segments
     * @return list<string>
     */
    protected static function translateSegments(array $segments, string $locale): array
    {
        $count = count($segments);

        if ($count === 0) {
            return [];
        }

        if ($count === 1) {
            if (! in_array($segments[0], self::RESERVED_SEGMENTS, true)) {
                $segments[0] = self::translatedSlug('page', $segments[0], $locale);
            }

            return $segments;
        }

        if ($count === 2) {
            switch ($segments[0]) {
                case 'products':
                    $segments[1] = self::translatedSlug('product', $segments[1], $locale);
                    break;
                case 'collections':
                    if ($segments[1] !== 'all') {
                        $segments[1] = self::translatedSlug('category', $segments[1], $locale);
                    }
                    break;
                case 'categories':
                    $segments[1] = self::translatedSlug('post_category', $segments[1], $locale);
                    break;
                case 'posts':
                    $segments[1] = self::translatedSlug('post', $segments[1], $locale);
                    break;
            }
        }

        return $segments;
    }
}
