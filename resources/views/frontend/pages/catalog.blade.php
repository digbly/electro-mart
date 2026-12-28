@extends('frontend.layout')

@php
    $messages = $messages ?? trans('frontend');
    $heading = $heading ?? ($messages['all_products'] ?? 'All products');
    $subheading = $subheading ?? null;
    $category = $category ?? null;
    $products = $products ?? ['data' => [], 'total' => 0, 'from' => 0, 'to' => 0, 'last_page' => 1, 'links' => []];
    $categories = $categories ?? [];
    $brands = $brands ?? [];
    $filters = $filters ?? [];
    $sorts = $sorts ?? [];
    $baseUrl = $baseUrl ?? home_url('collections/all', app()->getLocale());
    $items = $products['data'] ?? [];
    $total = (int) ($products['total'] ?? count($items));
    $from = (int) ($products['from'] ?? 0);
    $to = (int) ($products['to'] ?? 0);
    $locale = app()->getLocale();
    $allUrl = home_url('collections/all', $locale);
    $homeUrl = home_url();
    $sortAction = $category['url'] ?? $allUrl;
@endphp

@section('title'){{ $heading }}@endsection

@section('content')
    <nav aria-label="{{ $messages['breadcrumb'] ?? 'Breadcrumb' }}" class="mb-4 text-sm text-slate-500">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li>
                <a href="{{ $homeUrl }}" class="inline-flex items-center gap-1 transition-colors hover:text-brand-red">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10z"/>
                    </svg>
                    {{ $messages['home_breadcrumb'] ?? 'Home' }}
                </a>
            </li>
            <li aria-hidden="true" class="text-slate-300">/</li>
            @if ($category)
                <li><a href="{{ $allUrl }}" class="transition-colors hover:text-brand-red">{{ $messages['all_products'] ?? 'All products' }}</a></li>
                <li aria-hidden="true" class="text-slate-300">/</li>
                <li aria-current="page" class="font-medium text-slate-800">{{ $heading }}</li>
            @else
                <li aria-current="page" class="font-medium text-slate-800">{{ $heading }}</li>
            @endif
        </ol>
    </nav>

    <header class="mb-6 rounded-xl border border-slate-200/80 bg-white px-5 py-4 shadow-sm">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">{{ $heading }}</h1>
                @if (! empty($subheading))
                    <p class="mt-1 text-sm leading-6 text-slate-500">{{ $subheading }}</p>
                @endif
            </div>
            @if ($total > 0)
                <p class="text-sm font-medium text-slate-500">
                    {{ trans('frontend.products_found', ['count' => $total]) }}
                </p>
            @endif
        </div>
    </header>

    <div class="grid items-start gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
        <aside aria-label="{{ $messages['filters'] ?? 'Filters' }}" class="min-w-0">
            @include('frontend.components.product-filters', [
                'filters' => $filters,
                'categories' => $categories,
                'brands' => $brands,
                'sorts' => $sorts,
                'baseUrl' => $baseUrl,
            ])
        </aside>

        <div class="min-w-0">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-white px-4 py-3 shadow-sm">
                <p class="text-sm text-slate-500">
                    @if ($total > 0 && $to > 0)
                        {{ trans('frontend.showing_results', ['from' => $from, 'to' => $to, 'total' => $total]) }}
                    @else
                        {{ trans('frontend.products_found', ['count' => $total]) }}
                    @endif
                </p>

                <form action="{{ $sortAction }}" method="GET" class="flex items-center gap-2">
                    <label for="sort-select" class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        {{ $messages['sort_by'] ?? 'Sort by' }}
                    </label>
                    @foreach (['q', 'category', 'brand', 'min_price', 'max_price', 'sale', 'in_stock'] as $key)
                        @if (($filters[$key] ?? '') !== '')
                            <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}">
                        @endif
                    @endforeach
                    <select
                        id="sort-select"
                        name="sort"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/15"
                    >
                        @foreach ($sorts as $key => $label)
                            <option value="{{ $key }}" @selected((string) ($filters['sort'] ?? 'newest') === (string) $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript>
                        <button type="submit" class="rounded-lg bg-brand-navy px-3 py-2 text-xs font-semibold text-white">{{ $messages['apply'] ?? 'Apply' }}</button>
                    </noscript>
                </form>
            </div>

            @if (count($items) > 0)
                @include('frontend.components.product-grid', ['products' => $items])

                @include('frontend.components.pagination', ['paginator' => $products])
            @else
                <div class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400" aria-hidden="true">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>
                    </span>
                    <p class="text-base font-semibold text-slate-700">{{ $messages['no_products_found'] ?? 'No products matched your filters.' }}</p>
                    <a href="{{ $baseUrl }}" class="inline-flex items-center justify-center rounded-lg bg-brand-red px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-red-dark">
                        {{ $messages['clear_filters'] ?? 'Clear filters' }}
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
