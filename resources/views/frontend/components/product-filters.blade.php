@php
    $messages = $messages ?? trans('frontend');
    $filters = $filters ?? [];
    $categories = $categories ?? [];
    $brands = $brands ?? [];
    $sorts = $sorts ?? [];
    $baseUrl = $baseUrl ?? home_url('collections/all', app()->getLocale());
    $activeCategory = (string) ($filters['category'] ?? '');
    $filterAction = home_url('collections/all', app()->getLocale());
    $selectClass = 'w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/15';
    $labelClass = 'mb-1.5 block text-xs font-semibold uppercase tracking-wide text-slate-500';
@endphp
<div x-data="{ open: false }" class="w-full">
    <button
        type="button"
        class="mb-4 inline-flex w-full items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-brand-navy shadow-sm lg:hidden"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="product-filters-panel"
    >
        <span class="inline-flex items-center gap-2">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M4 6h16M7 12h10M10 18h4"/>
            </svg>
            {{ $messages['filter_products'] ?? 'Filter products' }}
        </span>
        <svg class="h-4 w-4 transition-transform" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    </button>

    <div id="product-filters-panel" x-show="open" class="space-y-5 lg:block!">
        <form action="{{ $filterAction }}" method="GET" class="space-y-4 rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold text-brand-navy">{{ $messages['filters'] ?? 'Filters' }}</h2>
                <a href="{{ $baseUrl }}" class="text-xs font-semibold text-brand-red hover:underline">
                    {{ $messages['clear_filters'] ?? 'Clear filters' }}
                </a>
            </div>

            <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}">

            <div>
                <label for="filter-q" class="{{ $labelClass }}">{{ $messages['search'] ?? 'Search' }}</label>
                <div class="relative">
                    <input
                        id="filter-q"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="{{ $messages['search_placeholder'] ?? 'Search products...' }}"
                        class="{{ $selectClass }} pl-9"
                    >
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                </div>
            </div>

            <div>
                <label for="filter-category" class="{{ $labelClass }}">{{ $messages['category'] ?? 'Category' }}</label>
                <select id="filter-category" name="category" class="{{ $selectClass }}">
                    <option value="">{{ $messages['all_categories'] ?? 'All categories' }}</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item['slug'] ?? '' }}" @selected($activeCategory === (string) ($item['slug'] ?? ''))>
                            {{ $item['name'] ?? '' }} ({{ (int) ($item['products_count'] ?? 0) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="filter-brand" class="{{ $labelClass }}">{{ $messages['brand'] ?? 'Brand' }}</label>
                <select id="filter-brand" name="brand" class="{{ $selectClass }}">
                    <option value="">{{ $messages['all_brands'] ?? 'All brands' }}</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand }}" @selected((string) ($filters['brand'] ?? '') === (string) $brand)>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <span class="{{ $labelClass }}">{{ $messages['price_range'] ?? 'Price range' }}</span>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="filter-min-price" class="sr-only">{{ $messages['min_price'] ?? 'Min price' }}</label>
                        <input
                            id="filter-min-price"
                            type="number"
                            name="min_price"
                            min="0"
                            step="1000"
                            inputmode="numeric"
                            value="{{ $filters['min_price'] ?? '' }}"
                            placeholder="{{ $messages['min_price'] ?? 'Min price' }}"
                            class="{{ $selectClass }}"
                        >
                    </div>
                    <div>
                        <label for="filter-max-price" class="sr-only">{{ $messages['max_price'] ?? 'Max price' }}</label>
                        <input
                            id="filter-max-price"
                            type="number"
                            name="max_price"
                            min="0"
                            step="1000"
                            inputmode="numeric"
                            value="{{ $filters['max_price'] ?? '' }}"
                            placeholder="{{ $messages['max_price'] ?? 'Max price' }}"
                            class="{{ $selectClass }}"
                        >
                    </div>
                </div>
            </div>

            <fieldset class="space-y-2">
                <legend class="sr-only">{{ $messages['filters'] ?? 'Filters' }}</legend>
                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        name="sale"
                        value="1"
                        @checked((string) ($filters['sale'] ?? '') === '1')
                        class="h-4 w-4 rounded border-slate-300 text-brand-red focus:ring-brand-red/30"
                    >
                    <span>{{ $messages['on_sale_filter'] ?? 'On sale only' }}</span>
                </label>
                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-700">
                    <input
                        type="checkbox"
                        name="in_stock"
                        value="1"
                        @checked((string) ($filters['in_stock'] ?? '') === '1')
                        class="h-4 w-4 rounded border-slate-300 text-brand-red focus:ring-brand-red/30"
                    >
                    <span>{{ $messages['in_stock_filter'] ?? 'In stock only' }}</span>
                </label>
            </fieldset>

            <div class="flex items-center gap-2 pt-1">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-brand-red px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-red-dark">
                    {{ $messages['apply'] ?? 'Apply' }}
                </button>
                <a href="{{ $baseUrl }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-500 transition-colors hover:border-slate-300 hover:text-slate-700">
                    {{ $messages['clear'] ?? 'Clear' }}
                </a>
            </div>
        </form>

        @if (count($categories) > 0)
            <nav class="rounded-xl border border-slate-200/80 bg-white p-4 shadow-sm" aria-label="{{ $messages['categories'] ?? 'Categories' }}">
                <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-brand-navy">{{ $messages['categories'] ?? 'Categories' }}</h2>
                <ul class="space-y-1">
                    <li>
                        <a
                            href="{{ home_url('collections/all', app()->getLocale()) }}"
                            class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-sm transition-colors {{ ! $activeCategory ? 'bg-brand-red/5 font-semibold text-brand-red' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-red' }}"
                        >
                            <span>{{ $messages['all_products'] ?? 'All products' }}</span>
                        </a>
                    </li>
                    @foreach ($categories as $item)
                        @php $isActive = $activeCategory !== '' && $activeCategory === (string) ($item['slug'] ?? ''); @endphp
                        <li>
                            <a
                                href="{{ $item['url'] ?? '#' }}"
                                @if ($isActive) aria-current="page" @endif
                                class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-sm transition-colors {{ $isActive ? 'bg-brand-red/5 font-semibold text-brand-red' : 'text-slate-600 hover:bg-slate-50 hover:text-brand-red' }}"
                            >
                                <span class="min-w-0 truncate">{{ $item['name'] ?? '' }}</span>
                                <span class="shrink-0 rounded-full bg-slate-100 px-1.5 py-0.5 text-[11px] font-semibold text-slate-500">{{ (int) ($item['products_count'] ?? 0) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>
</div>
