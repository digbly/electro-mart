@php
    $messages = $messages ?? trans('frontend');
    $siteName = $siteName ?? app(\App\Support\BrandData::class)->name();
    $siteLogo = $siteLogo ?? null;
    $secondaryNav = $secondaryNav ?? [];
    $navMenu = $navMenu ?? [];
    $cart = $cart ?? ['count' => 0, 'items' => []];
    $cartCount = (int) ($cart['count'] ?? 0);

    $announcement = \App\Support\ThemeCopy::get('announcement');
    $hotline = (string) (theme_setting('hotline') ?? '');
    $hotlineHours = (string) (theme_setting('hotline_hours') ?? '');
    $hotlineTel = preg_replace('/[^0-9+]/', '', $hotline);
    $topLinkClass = 'text-white/80 transition-colors hover:text-brand-gold';
@endphp

<header class="sticky top-0 z-50 bg-white shadow-[0_2px_12px_rgba(13,44,126,0.08)]">
    {{-- Top announcement bar --}}
    <div class="bg-brand-navy text-white">
        <div class="mx-auto flex h-9 max-w-[1240px] items-center justify-between gap-4 px-4 text-[11px] sm:px-6 sm:text-xs">
            <p class="min-w-0 flex-1 truncate font-medium text-white/90">
                {{ $announcement !== '' ? $announcement : ($messages['announcement_default'] ?? '') }}
            </p>

            <div class="flex shrink-0 items-center gap-4">
                @if ($hotline !== '')
                    <a href="tel:{{ $hotlineTel }}" class="hidden items-center gap-1.5 font-semibold text-brand-gold transition-colors hover:text-white sm:inline-flex">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>{{ $messages['hotline_label'] ?? 'Hotline' }}: {{ $hotline }}</span>
                    </a>
                @endif

                @if (count($secondaryNav) > 0)
                    <nav class="hidden items-center gap-3 md:flex" aria-label="{{ $messages['nav_secondary'] ?? 'Secondary links' }}">
                        @foreach ($secondaryNav as $item)
                            @include('frontend.components.nav-link', ['item' => $item, 'class' => $topLinkClass])
                        @endforeach
                    </nav>
                @endif

                <div class="hidden md:flex">
                    @include('frontend.components.language-switcher', ['variant' => 'dark'])
                </div>
            </div>
        </div>
    </div>

    {{-- Main header row --}}
    <div class="border-b border-slate-100">
        <div class="mx-auto flex max-w-[1240px] items-center gap-3 px-4 py-2.5 sm:px-6 lg:gap-5">
            <a href="{{ home_url() }}" class="flex shrink-0 items-center gap-2" aria-label="{{ $siteName }}">
                <img
                    src="{{ $siteLogo ?: asset('images/electro-mart/logo.svg') }}"
                    alt="{{ $siteName }}"
                    class="h-10 w-auto sm:h-11"
                >
            </a>

            <form action="{{ home_url('search') }}" method="get" role="search" class="hidden flex-1 md:block">
                <div class="relative">
                    <label for="header-search" class="sr-only">{{ $messages['search'] ?? 'Search' }}</label>
                    <input
                        id="header-search"
                        type="search"
                        name="q"
                        value="{{ request()->query('q', '') }}"
                        placeholder="{{ $messages['search_placeholder'] ?? 'Search products...' }}"
                        class="w-full rounded-xl border-2 border-slate-200 bg-slate-50 py-2.5 pl-4 pr-12 text-sm text-slate-700 transition-colors placeholder:text-slate-500 focus:border-brand-red focus:bg-white focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="absolute right-1 top-1/2 inline-flex h-8 w-9 -translate-y-1/2 items-center justify-center rounded-lg bg-brand-red text-white transition-colors hover:bg-brand-red-dark"
                        aria-label="{{ $messages['search'] ?? 'Search' }}"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </button>
                </div>
            </form>

            @if ($hotline !== '')
                <a href="tel:{{ $hotlineTel }}" class="hidden shrink-0 items-center gap-2.5 xl:flex" aria-label="{{ $messages['support_hotline'] ?? 'Support hotline' }}: {{ $hotline }}">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-red-50 text-brand-red">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </span>
                    <span class="flex flex-col leading-tight">
                        <span class="text-[11px] font-medium uppercase tracking-wide text-slate-500">{{ $messages['hotline_label'] ?? 'Hotline' }}</span>
                        <span class="text-sm font-extrabold text-brand-red">{{ $hotline }}</span>
                        @if ($hotlineHours !== '')
                            <span class="text-[10px] text-slate-500">{{ $hotlineHours }}</span>
                        @endif
                    </span>
                </a>
            @endif

            @if (Route::has('login'))
                <a href="{{ home_url('login') }}" class="hidden shrink-0 items-center gap-1.5 rounded-xl px-2 py-2 text-sm font-semibold text-brand-navy transition-colors hover:text-brand-red sm:inline-flex" aria-label="{{ $messages['login'] ?? 'Sign in' }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    </svg>
                    <span class="hidden xl:inline">{{ $messages['login'] ?? 'Sign in' }}</span>
                </a>
            @endif

            <button
                type="button"
                x-data="{}"
                @click="$dispatch('open-cart')"
                class="relative ml-auto inline-flex shrink-0 items-center gap-2 rounded-xl border-2 border-brand-red/15 bg-red-50 px-3 py-1.5 text-brand-red transition-colors hover:border-brand-red hover:bg-brand-red hover:text-white sm:ml-0"
                aria-label="{{ $messages['cart_title'] ?? 'Your cart' }} ({{ $messages['cart_count'] ?? ':count items' }}: {{ $cartCount }})"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="9" cy="21" r="1" />
                    <circle cx="20" cy="21" r="1" />
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                </svg>
                <span class="hidden flex-col leading-tight text-left sm:flex">
                    <span class="text-[11px] font-medium uppercase tracking-wide text-slate-500">{{ $messages['cart'] ?? 'Cart' }}</span>
                    <span class="text-xs font-bold text-brand-navy">{{ str_replace(':count', (string) $cartCount, $messages['cart_count'] ?? ':count items') }}</span>
                </span>
                <span class="absolute -right-2 -top-2 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-brand-gold px-1 text-[11px] font-extrabold text-brand-navy shadow-sm" aria-hidden="true">
                    {{ $cartCount }}
                </span>
            </button>
        </div>

        {{-- Mobile search --}}
        <div class="px-4 pb-3 md:hidden">
            <form action="{{ home_url('search') }}" method="get" role="search">
                <div class="relative">
                    <label for="mobile-search" class="sr-only">{{ $messages['search'] ?? 'Search' }}</label>
                    <input
                        id="mobile-search"
                        type="search"
                        name="q"
                        value="{{ request()->query('q', '') }}"
                        placeholder="{{ $messages['search_placeholder'] ?? 'Search products...' }}"
                        class="w-full rounded-xl border-2 border-slate-200 bg-slate-50 py-2.5 pl-4 pr-12 text-sm text-slate-700 transition-colors placeholder:text-slate-500 focus:border-brand-red focus:bg-white focus:outline-none"
                    >
                    <button
                        type="submit"
                        class="absolute right-1 top-1/2 inline-flex h-8 w-9 -translate-y-1/2 items-center justify-center rounded-lg bg-brand-red text-white transition-colors hover:bg-brand-red-dark"
                        aria-label="{{ $messages['search'] ?? 'Search' }}"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-3.5-3.5" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('frontend.components.nav-menu', ['items' => $navMenu])
</header>
