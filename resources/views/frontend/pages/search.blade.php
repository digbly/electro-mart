@extends('frontend.layout')

@php
    $messages = $messages ?? trans('frontend');
    $search = trim((string) ($search ?? ''));
    $products = $products ?? ['data' => [], 'total' => 0, 'links' => [], 'last_page' => 1, 'current_page' => 1];
    $posts = $posts ?? ['data' => [], 'links' => [], 'last_page' => 1, 'current_page' => 1];
    $productItems = $products['data'] ?? [];
    $postItems = $posts['data'] ?? [];
    $hasProducts = count($productItems) > 0;
    $hasPosts = count($postItems) > 0;
    $heading = $search !== ''
        ? str_replace(':query', $search, $messages['search_results'] ?? 'Search results for ":query"')
        : ($messages['search_products'] ?? 'Search products');
    $locale = app()->getLocale();
@endphp

@section('title'){{ $messages['search'] ?? 'Search' }}@endsection

@section('content')
    <header class="mb-6 rounded-xl border border-slate-200/80 bg-white px-5 py-5 shadow-sm">
        <h1 class="text-2xl font-extrabold tracking-tight text-brand-navy sm:text-3xl">{{ $heading }}</h1>

        <form action="{{ home_url('search', $locale) }}" method="GET" class="mt-4 flex max-w-xl gap-2" role="search">
            <div class="relative min-w-0 flex-1">
                <label for="search-q" class="sr-only">{{ $messages['search'] ?? 'Search' }}</label>
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input
                    id="search-q"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="{{ $messages['search_placeholder'] ?? 'Search products...' }}"
                    class="w-full rounded-lg border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-700 focus:border-brand-red focus:outline-none focus:ring-2 focus:ring-brand-red/15"
                >
            </div>
            <button type="submit" class="inline-flex shrink-0 items-center justify-center rounded-lg bg-brand-red px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-brand-red-dark">
                {{ $messages['search'] ?? 'Search' }}
            </button>
        </form>
    </header>

    @if ($hasProducts)
        <section class="mb-10" aria-labelledby="search-products-heading">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 id="search-products-heading" class="text-lg font-bold tracking-tight text-brand-navy">{{ $messages['products'] ?? 'Products' }}</h2>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                    {{ trans('frontend.products_found', ['count' => (int) ($products['total'] ?? count($productItems))]) }}
                </span>
            </div>

            @include('frontend.components.product-grid', ['products' => $productItems])

            @include('frontend.components.pagination', ['paginator' => $products])
        </section>
    @endif

    @if ($hasPosts)
        <section aria-labelledby="search-posts-heading">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 id="search-posts-heading" class="text-lg font-bold tracking-tight text-brand-navy">{{ $messages['search_posts_heading'] ?? 'Articles' }}</h2>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                    {{ (int) ($posts['total'] ?? count($postItems)) }}
                </span>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($postItems as $post)
                    @include('frontend.components.post-card', ['post' => $post])
                @endforeach
            </div>

            @include('frontend.components.pagination', ['paginator' => $posts])
        </section>
    @endif

    @if (! $hasProducts && ! $hasPosts)
        <div class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
            <span class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
            </span>
            @if ($search !== '')
                <p class="text-base font-semibold text-slate-700">{{ str_replace(':query', $search, $messages['search_no_results_title'] ?? 'No results for ":query"') }}</p>
                <p class="text-sm text-slate-500">{{ $messages['search_no_results_hint'] ?? 'Try a different keyword or browse all products.' }}</p>
                <a href="{{ home_url('collections/all', $locale) }}" class="mt-1 inline-flex items-center justify-center rounded-lg bg-brand-red px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-brand-red-dark">
                    {{ $messages['view_all_products'] ?? 'View all products' }}
                </a>
            @else
                <p class="text-base font-semibold text-slate-700">{{ $messages['search_empty_title'] ?? 'Search our store' }}</p>
                <p class="text-sm text-slate-500">{{ $messages['search_empty_hint'] ?? 'Enter a product name, category or brand to start searching.' }}</p>
            @endif
        </div>
    @endif
@endsection
