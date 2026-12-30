@php
    $messages = $messages ?? trans('frontend');
    $cart = $cart ?? ['count' => 0];
    $cartCount = (int) ($cart['count'] ?? 0);
    $navItemClass = 'flex flex-col items-center gap-0.5 px-1 py-2 text-[11px] font-semibold text-slate-600 transition-colors hover:text-brand-red';
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-2px_12px_rgba(13,44,126,0.08)] backdrop-blur md:hidden" aria-label="{{ $messages['menu'] ?? 'Menu' }}">
    <ul class="grid grid-cols-5">
        <li>
            <a href="{{ home_url() }}" class="{{ $navItemClass }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" />
                </svg>
                <span>{{ $messages['home'] ?? 'Home' }}</span>
            </a>
        </li>
        <li>
            <a href="{{ home_url('collections/all') }}" class="{{ $navItemClass }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                <span>{{ $messages['mobile_categories'] ?? 'Categories' }}</span>
            </a>
        </li>
        <li>
            <a href="{{ home_url('cart') }}" class="{{ $navItemClass }} relative">
                <span class="relative inline-flex">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -right-2.5 -top-1.5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-red px-1 text-[10px] font-bold text-white">
                            {{ $cartCount }}
                        </span>
                    @endif
                </span>
                <span>{{ $messages['cart'] ?? 'Cart' }}</span>
            </a>
        </li>
        <li>
            <a href="{{ home_url('collections/all?sale=1') }}" class="{{ $navItemClass }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z" />
                    <circle cx="7" cy="7" r="1.5" fill="currentColor" />
                </svg>
                <span>{{ $messages['mobile_promotions'] ?? 'Promotions' }}</span>
            </a>
        </li>
        <li>
            <a href="{{ \App\Support\LocalizedUrl::resolve('/stores') }}" class="{{ $navItemClass }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <span>{{ $messages['mobile_store'] ?? 'Store' }}</span>
            </a>
        </li>
    </ul>
</nav>
