<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps the legacy unknown-locale route parameter out of controller arguments.
 */
class ForgetLegacyLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $request->route()?->forgetParameter('legacyLocale');

        return $next($request);
    }
}
