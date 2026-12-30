@php
    $items = $items ?? [];
    $messages = $messages ?? trans('frontend');
    $desktopLinkClass = 'inline-flex shrink-0 items-center gap-1 whitespace-nowrap rounded-lg px-2.5 py-2 text-sm font-semibold text-brand-navy transition-colors hover:bg-red-50 hover:text-brand-red xl:px-3';
    $visibleItems = array_slice($items, 0, 4);
    $overflowItems = array_slice($items, 4);
    $megaLinkClass = 'block rounded-lg px-2.5 py-2 text-sm font-semibold text-brand-navy transition-colors hover:bg-red-50 hover:text-brand-red';
    $megaSubClass = 'block rounded-lg px-2.5 py-1.5 text-sm text-slate-600 transition-colors hover:bg-slate-50 hover:text-brand-red';
    $mobileLinkClass = 'flex items-center justify-between gap-2 rounded-xl px-3 py-3 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 hover:text-brand-red';
    $mobileSubLinkClass = 'block rounded-lg px-3 py-2 text-sm text-slate-600 transition-colors hover:bg-slate-50 hover:text-brand-red';
@endphp

<div
    class="relative border-t border-slate-200 bg-white"
    x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false"
>
    <div class="mx-auto flex h-11 max-w-[1240px] items-center gap-2 px-4 sm:px-6">
        <button
            type="button"
            class="inline-flex items-center gap-2 rounded-lg bg-brand-red px-3 py-2 text-xs font-bold uppercase tracking-wide text-white transition-colors hover:bg-brand-red-dark md:hidden"
            @click="mobileOpen = true"
            :aria-expanded="mobileOpen"
            aria-controls="mobile-category-menu"
            aria-label="{{ $messages['toggle_menu'] ?? 'Toggle menu' }}"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <span>{{ $messages['all_categories'] ?? 'All categories' }}</span>
        </button>

        <nav class="hidden min-w-0 flex-nowrap items-center gap-0.5 md:flex" aria-label="{{ $messages['nav_primary'] ?? 'Primary category menu' }}">
            <a href="{{ home_url() }}" class="{{ $desktopLinkClass }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" />
                </svg>
                <span>{{ $messages['home'] ?? 'Home' }}</span>
            </a>

            @foreach ($visibleItems as $item)
                @if (! empty($item['children']))
                    <div
                        class="relative"
                        x-data="{ open: false }"
                        @mouseenter="open = true"
                        @mouseleave="open = false"
                        @focusin="open = true"
                        @focusout="if (! $el.contains($event.relatedTarget)) open = false"
                        @keydown.escape.window="open = false"
                    >
                        <div class="inline-flex items-center gap-0.5">
                            @include('frontend.components.nav-link', ['item' => $item, 'class' => $desktopLinkClass])
                            <button
                                type="button"
                                class="inline-flex h-7 w-6 items-center justify-center rounded-md text-brand-navy transition-colors hover:bg-red-50 hover:text-brand-red"
                                @click="open = !open"
                                :aria-expanded="open"
                                aria-haspopup="true"
                                aria-label="{{ ($messages['toggle_menu'] ?? 'Toggle menu') }}: {{ $item['label'] ?? '' }}"
                            >
                                <svg class="h-3.5 w-3.5 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>
                        </div>

                        <div
                            x-show="open"
                            x-cloak
                            class="absolute left-0 top-full z-50 mt-1 w-[min(46rem,calc(100vw-2rem))] rounded-xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10"
                        >
                            <div class="grid gap-x-6 gap-y-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($item['children'] as $child)
                                    <div class="min-w-0">
                                        @include('frontend.components.nav-link', ['item' => $child, 'class' => $megaLinkClass])
                                        @if (! empty($child['children']))
                                            <div class="mt-1 border-l border-slate-100 pl-2">
                                                @include('frontend.components.nav-dropdown-items', ['items' => $child['children'], 'class' => $megaSubClass])
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    @include('frontend.components.nav-link', ['item' => $item, 'class' => $desktopLinkClass])
                @endif
            @endforeach

            @if (count($overflowItems) > 0)
                <div
                    class="relative shrink-0"
                    x-data="{ open: false }"
                    @mouseenter="open = true"
                    @mouseleave="open = false"
                    @focusin="open = true"
                    @focusout="if (! $el.contains($event.relatedTarget)) open = false"
                    @keydown.escape.window="open = false"
                >
                    <button
                        type="button"
                        class="{{ $desktopLinkClass }}"
                        @click="open = !open"
                        :aria-expanded="open"
                        aria-haspopup="true"
                        aria-label="{{ $messages['more_categories_label'] ?? 'More categories' }}"
                    >
                        <span>{{ $messages['more_categories'] ?? 'More' }}</span>
                        <svg class="h-3.5 w-3.5 shrink-0 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-cloak
                        class="absolute right-0 top-full z-50 mt-1 w-[min(34rem,calc(100vw-2rem))] rounded-xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-900/10"
                    >
                        <div class="grid gap-x-6 gap-y-2 sm:grid-cols-2">
                            @foreach ($overflowItems as $item)
                                <div class="min-w-0">
                                    @include('frontend.components.nav-link', ['item' => $item, 'class' => $megaLinkClass])
                                    @if (! empty($item['children']))
                                        <div class="mt-1 border-l border-slate-100 pl-2">
                                            @include('frontend.components.nav-dropdown-items', ['items' => $item['children'], 'class' => $megaSubClass])
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <a href="{{ home_url('collections/all') }}" class="{{ $desktopLinkClass }} text-brand-red hover:bg-brand-red hover:text-white">
                <span>{{ $messages['all_products'] ?? 'All products' }}</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" />
                </svg>
            </a>
        </nav>

        <span class="ml-auto hidden shrink-0 items-center gap-1.5 whitespace-nowrap text-xs font-medium text-slate-500 2xl:flex">
            <svg class="h-4 w-4 shrink-0 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M20 12v7a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-7M2 7h20v5H2zM12 22V7M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7ZM12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7Z" />
            </svg>
            <span class="inline">{{ $messages['brand_tagline'] ?? 'Electrical appliances & electronics' }}</span>
        </span>
    </div>

    {{-- Mobile navigation drawer --}}
    <div
        id="mobile-category-menu"
        x-show="mobileOpen"
        x-cloak
        class="fixed inset-0 z-[60] md:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="{{ $messages['menu'] ?? 'Menu' }}"
    >
        <div class="absolute inset-0 bg-slate-900/50" @click="mobileOpen = false" aria-hidden="true"></div>

        <div class="absolute inset-y-0 left-0 flex w-80 max-w-[85vw] flex-col bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 bg-brand-navy px-4 py-3 text-white">
                <span class="text-sm font-bold uppercase tracking-wide">{{ $messages['menu'] ?? 'Menu' }}</span>
                <button
                    type="button"
                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-white/90 transition-colors hover:bg-white/10 hover:text-white"
                    @click="mobileOpen = false"
                    aria-label="{{ $messages['close'] ?? 'Close' }}"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-3" aria-label="{{ $messages['menu'] ?? 'Menu' }}">
                <div class="flex flex-col gap-1">
                    <a href="{{ home_url() }}" class="{{ $mobileLinkClass }}">
                        <span>{{ $messages['home'] ?? 'Home' }}</span>
                    </a>

                    @foreach ($items as $item)
                        @if (! empty($item['children']))
                            <div x-data="{ expanded: false }">
                                <div class="flex items-center gap-1">
                                    <div class="min-w-0 flex-1">
                                        @include('frontend.components.nav-link', ['item' => $item, 'class' => $mobileLinkClass])
                                    </div>
                                    <button
                                        type="button"
                                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-brand-navy transition-colors hover:bg-red-50 hover:text-brand-red"
                                        @click="expanded = !expanded"
                                        :aria-expanded="expanded"
                                        aria-label="{{ ($messages['toggle_menu'] ?? 'Toggle menu') }}: {{ $item['label'] ?? '' }}"
                                    >
                                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': expanded }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="m6 9 6 6 6-6" />
                                        </svg>
                                    </button>
                                </div>

                                <div x-show="expanded" x-cloak class="ml-2 mt-1 space-y-0.5 border-l border-slate-200 pl-2">
                                    @include('frontend.components.nav-dropdown-items', ['items' => $item['children'], 'class' => $mobileSubLinkClass])
                                </div>
                            </div>
                        @else
                            @include('frontend.components.nav-link', ['item' => $item, 'class' => $mobileLinkClass])
                        @endif
                    @endforeach

                    @if (count($items) === 0)
                        <p class="px-3 py-2 text-sm text-slate-500">{{ $messages['no_menu_items'] ?? 'No menu items yet.' }}</p>
                    @endif

                    <a href="{{ home_url('collections/all') }}" class="mt-2 inline-flex items-center justify-center gap-2 rounded-xl bg-brand-red px-4 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark">
                        <span>{{ $messages['all_products'] ?? 'All products' }}</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m9 6 6 6-6 6" />
                        </svg>
                    </a>

                    <div class="mt-4 border-t border-slate-200 pt-3">
                        <p class="px-3 pb-1.5 text-xs font-bold uppercase tracking-wider text-slate-500">{{ $messages['language'] ?? 'Language' }}</p>
                        <div class="px-2">
                            @include('frontend.components.language-switcher', ['variant' => 'light'])
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</div>
