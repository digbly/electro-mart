<?php

namespace App\Http\Middleware;

use App\Support\LocalizedUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirects duplicate locale URLs to their canonical, localized destination.
 *
 * - Unknown legacy locale prefixes are removed.
 * - The default language prefix is removed in prefix mode.
 * - Localized content slugs are redirected to the matching locale URL.
 */
class CanonicalLocaleRedirect
{
    /**
     * @var array<string, string>
     */
    protected const CONTENT_ROUTES = [
        'pages.show' => 'page',
        'products.show' => 'product',
        'collections.show' => 'category',
        'categories.show' => 'post_category',
        'posts.show' => 'post',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $route = $request->route();
        $name = (string) ($route?->getName() ?? '');
        $segments = array_values(array_filter(
            explode('/', trim(rawurldecode($request->path()), '/')),
            fn (string $segment): bool => $segment !== ''
        ));

        if (str_starts_with($name, 'frontend.legacy.')) {
            $target = $this->joinPath(array_slice($segments, 1));

            return $this->redirectIfChanged($request, $target, $next);
        }

        $isLocaleRoute = str_starts_with($name, 'frontend.locale.');
        $suffix = $name;

        if ($isLocaleRoute) {
            $suffix = substr($suffix, strlen('frontend.locale.'));
        } elseif (str_starts_with($suffix, 'frontend.')) {
            $suffix = substr($suffix, strlen('frontend.'));
        }

        $type = self::CONTENT_ROUTES[$suffix] ?? null;

        if ($type !== null) {
            $slug = $route?->parameter('slug');

            if (is_string($slug) && $slug !== '') {
                $target = LocalizedUrl::canonicalTranslation($type, $slug, app()->getLocale());

                if ($target !== null) {
                    $path = match ($type) {
                        'page' => $target['slug'],
                        'product' => 'products/'.$target['slug'],
                        'category' => 'collections/'.$target['slug'],
                        'post_category' => 'categories/'.$target['slug'],
                        'post' => 'posts/'.$target['slug'],
                    };

                    return $this->redirectIfChanged(
                        $request,
                        LocalizedUrl::path($path, $target['locale']),
                        $next
                    );
                }
            }

            return $next($request);
        }

        if ($isLocaleRoute && $segments !== []) {
            $prefix = $segments[0];

            if (! LocalizedUrl::isPrefixMode() || $prefix === LocalizedUrl::defaultLocale()) {
                return $this->redirectIfChanged(
                    $request,
                    $this->joinPath(array_slice($segments, 1)),
                    $next
                );
            }
        }

        return $next($request);
    }

    /**
     * @param  list<string>  $segments
     */
    protected function joinPath(array $segments): string
    {
        return $segments === [] ? '/' : '/'.implode('/', $segments);
    }

    protected function redirectIfChanged(Request $request, string $target, Closure $next): Response
    {
        $current = '/'.trim(rawurldecode($request->path()), '/');

        if ($current === $target) {
            return $next($request);
        }

        $url = url($target);
        $query = $request->getQueryString();

        if (is_string($query) && $query !== '') {
            $url .= '?'.$query;
        }

        return redirect()->to($url, 301);
    }
}
