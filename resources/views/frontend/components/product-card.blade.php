@php
    $messages = $messages ?? trans('frontend');
    $product = $product ?? [];
    $image = $product['image'] ?? null;
    $imageUrl = is_array($image) ? ($image['url'] ?? $image['thumb'] ?? '') : '';
    $imageAlt = is_array($image) && ! empty($image['alt']) ? $image['alt'] : ($product['name'] ?? '');
    $label = $product['brand'] ?? null;
    if (! $label && ! empty($product['category_name'])) {
        $label = $product['category_name'];
    }
    $inStock = (bool) ($product['in_stock'] ?? false);
    $singleVariant = $inStock
        && (int) ($product['variants_count'] ?? 0) === 1
        && ! empty($product['default_variant_id'])
        && ($product['default_variant_in_stock'] ?? true);
    $productName = $product['name'] ?? '';
    $productUrl = $product['url'] ?? '#';
    $priceFormatted = $product['price_formatted'] ?? '';
@endphp
<article class="group relative flex h-full flex-col overflow-hidden rounded-xl border border-slate-200/80 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-brand-red/30 hover:shadow-md">
    <div class="relative">
        <a href="{{ $productUrl }}" class="block aspect-square overflow-hidden bg-white p-2 sm:p-3" @if ($productName !== '') aria-label="{{ $productName }}" @endif>
            @if ($imageUrl !== '')
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $imageAlt }}"
                    width="400"
                    height="400"
                    loading="lazy"
                    decoding="async"
                    class="h-full w-full object-contain transition-transform duration-300 ease-out group-hover:scale-105"
                >
            @else
                <span class="flex h-full w-full items-center justify-center text-slate-300" aria-hidden="true">
                    <svg class="h-12 w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="m3 16 5-5 4 4 3-3 6 6"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                    </svg>
                </span>
            @endif
        </a>

        <div class="pointer-events-none absolute left-2 top-2 flex flex-col items-start gap-1">
            @if (! empty($product['on_sale']) && (int) ($product['discount_percent'] ?? 0) > 0)
                <span class="inline-flex items-center rounded-md bg-brand-red px-2 py-0.5 text-xs font-bold leading-5 text-white shadow-sm">
                    -{{ (int) $product['discount_percent'] }}%
                </span>
            @endif
            @if (! $inStock)
                <span class="inline-flex items-center rounded-md bg-slate-700/90 px-2 py-0.5 text-[11px] font-semibold leading-5 text-white">
                    {{ $messages['out_of_stock'] ?? 'Out of stock' }}
                </span>
            @endif
        </div>
    </div>

    <div class="flex flex-1 flex-col gap-1.5 p-3 sm:p-3.5">
        @if ($label)
            <p class="truncate text-[11px] font-semibold uppercase tracking-wide text-brand-navy/70">{{ $label }}</p>
        @endif

        <h3 class="text-sm font-semibold leading-5 text-slate-800">
            <a href="{{ $productUrl }}" class="line-clamp-2 transition-colors hover:text-brand-red">{{ $productName }}</a>
        </h3>

        @if ((int) ($product['rating_count'] ?? 0) > 0)
            <a href="{{ $productUrl }}#reviews" class="inline-flex w-fit items-center gap-1" aria-label="{{ str_replace(':count', (int) $product['rating_count'], $messages['reviews_count'] ?? ':count reviews') }}">
                @include('frontend.components.rating', [
                    'rating' => $product['rating_avg'] ?? 0,
                    'count' => $product['rating_count'] ?? 0,
                    'showCount' => true,
                    'starClass' => 'h-3 w-3',
                ])
            </a>
        @endif

        <div class="mt-0.5 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
            <span class="text-base font-extrabold text-brand-red">{{ $priceFormatted }}</span>
            @if (! empty($product['compare_price_formatted']))
                <span class="text-xs font-medium text-slate-400 line-through">{{ $product['compare_price_formatted'] }}</span>
            @endif
        </div>

        <div class="mt-auto flex flex-col gap-1.5 pt-2.5">
            @if (! $inStock)
                <span class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-400" aria-disabled="true">
                    {{ $messages['out_of_stock'] ?? 'Out of stock' }}
                </span>
            @elseif ($singleVariant)
                <form action="{{ home_url('cart/items', app()->getLocale()) }}" method="POST" class="w-full">
                    @csrf
                    <input type="hidden" name="variant_id" value="{{ $product['default_variant_id'] }}">
                    <input type="hidden" name="quantity" value="1">
                    <button
                        type="submit"
                        aria-label="{{ ($messages['add_to_cart'] ?? 'Add to cart').' - '.$productName }}"
                        class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg bg-brand-red px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-red-dark"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h8.7a1 1 0 0 0 1-.8L20 7H6.2"/>
                            <circle cx="9.5" cy="19.5" r="1.2"/>
                            <circle cx="17" cy="19.5" r="1.2"/>
                        </svg>
                        {{ $messages['add_to_cart'] ?? 'Add to cart' }}
                    </button>
                </form>
            @else
                <a
                    href="{{ $productUrl }}"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-brand-navy px-3 py-2 text-xs font-semibold text-white transition-colors hover:bg-brand-navy/90"
                >
                    {{ (int) ($product['variants_count'] ?? 0) > 1 ? ($messages['choose_options'] ?? 'Choose options') : ($messages['view_product'] ?? 'View product') }}
                </a>
            @endif

            <a href="{{ $productUrl }}" class="inline-flex w-fit items-center self-center gap-1 text-[11px] font-medium text-slate-400 transition-colors hover:text-brand-red">
                {{ $messages['view_details'] ?? 'View details' }}
                <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </a>
        </div>
    </div>
</article>
