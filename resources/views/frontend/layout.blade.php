@php
    $siteName = $siteName ?? app(\App\Support\BrandData::class)->name();
    $siteLogo = $siteLogo ?? null;
    $messages = $messages ?? trans('frontend');
    $navMenu = $navMenu ?? [];
    $secondaryNav = $secondaryNav ?? [];
    $footerSupportNav = $footerSupportNav ?? [];
    $footerPolicyNav = $footerPolicyNav ?? [];
    $cart = $cart ?? ['count' => 0, 'items' => []];
    $flash = $flash ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@hasSection('title')@yield('title')@else{{ $siteName }}@endif</title>

        @php
            $resolvedMetaDescription = trim((string) ($metaDescription ?? ''));
            if ($resolvedMetaDescription === '') {
                $resolvedMetaDescription = trim((string) (setting('description') ?: __('frontend.meta_description_default')));
            }
        @endphp
        @if ($resolvedMetaDescription !== '')
            <meta name="description" content="{{ $resolvedMetaDescription }}">
        @endif

        @php
            $localeAlternates = \App\Support\LocalizedUrl::alternateLinks();
            $defaultLocale = \App\Support\LocalizedUrl::defaultLocale();
        @endphp
        @foreach ($localeAlternates as $alternateCode => $alternateUrl)
            <link rel="alternate" hreflang="{{ str_replace('_', '-', (string) $alternateCode) }}" href="{{ $alternateUrl }}">
        @endforeach
        @if (isset($localeAlternates[$defaultLocale]))
            <link rel="alternate" hreflang="x-default" href="{{ $localeAlternates[$defaultLocale] }}">
        @endif
        @if (isset($localeAlternates[app()->getLocale()]))
            <link rel="canonical" href="{{ $localeAlternates[app()->getLocale()] }}">
        @endif

        {{-- Pages, including 404, must still render before the assets are built. --}}
        @if (is_file(public_path('hot')) || is_file(public_path('build/manifest.json')))
            @vite(['resources/js/frontend.js'])
        @endif

        @stack('head')
    </head>
    <body class="font-sans antialiased bg-store-bg text-slate-800">
        <div class="flex min-h-screen flex-col pb-[calc(5rem_+_env(safe-area-inset-bottom))] md:pb-0">
            @include('frontend.components.header')

            @if (! empty($flash['success']) || ! empty($flash['error']) || ! empty($flash['warning']))
                <div class="mx-auto w-full max-w-[1240px] px-4 pt-4 sm:px-6" aria-live="polite">
                    @foreach (['success', 'error', 'warning'] as $flashType)
                        @if (! empty($flash[$flashType]))
                            <div
                                role="{{ $flashType === 'success' ? 'status' : 'alert' }}"
                                class="mb-2 rounded-xl border px-4 py-3 text-sm font-medium {{ $flashType === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($flashType === 'error' ? 'border-red-200 bg-red-50 text-red-800' : 'border-amber-200 bg-amber-50 text-amber-900') }}"
                            >
                                {{ $flash[$flashType] }}
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            <main id="main-content" class="min-w-0 flex-1">
                <div class="mx-auto w-full max-w-[1240px] px-4 py-6 sm:px-6">
                    @yield('content')
                </div>
            </main>

            @include('frontend.components.footer')

            @include('frontend.components.mobile-bottom-nav')
            @include('frontend.components.floating-actions')

            @if (view()->exists('frontend.components.cart-drawer'))
                @include('frontend.components.cart-drawer')
            @endif
        </div>

        @stack('scripts')
    </body>
</html>
