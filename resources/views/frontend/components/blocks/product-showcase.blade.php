@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $collections = array_values($data['collections'] ?? []);
    $title = $data['title'] ?? ($block['label'] ?? ($messages['products'] ?? 'Products'));
    $description = $data['description'] ?? null;
    $tabsCount = count($collections);
    $tabBaseClass = 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl px-4 py-2.5 text-sm font-bold transition-colors';
@endphp

<section aria-label="{{ $title }}">
    @include('frontend.components.section-heading', [
        'title' => $title,
        'subtitle' => $description,
    ])

    @if ($tabsCount === 0)
        <p class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">{{ $messages['no_products'] ?? 'No products found.' }}</p>
    @else
        <div x-data="{ active: 0 }" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div
                role="tablist"
                aria-label="{{ $title }}"
                class="flex gap-2 overflow-x-auto border-b border-slate-100 bg-slate-50/80 px-3 py-3 sm:px-4"
                @keydown.arrow-right.prevent="
                    active = (active + 1) % {{ $tabsCount }};
                    $nextTick(() => document.getElementById('showcase-tab-' + active)?.focus())
                "
                @keydown.arrow-left.prevent="
                    active = (active - 1 + {{ $tabsCount }}) % {{ $tabsCount }};
                    $nextTick(() => document.getElementById('showcase-tab-' + active)?.focus())
                "
            >
                @foreach ($collections as $index => $collection)
                    @php $category = $collection['category'] ?? []; @endphp
                    <button
                        type="button"
                        role="tab"
                        id="showcase-tab-{{ $index }}"
                        aria-controls="showcase-panel-{{ $index }}"
                        :aria-selected="active === {{ $index }} ? 'true' : 'false'"
                        :tabindex="active === {{ $index }} ? 0 : -1"
                        @click="active = {{ $index }}"
                        class="{{ $tabBaseClass }}"
                        :class="active === {{ $index }} ? 'bg-brand-red text-white shadow-sm' : 'bg-white text-brand-navy hover:bg-red-50 hover:text-brand-red'"
                    >
                        <span>{{ $category['name'] ?? '' }}</span>
                    </button>
                @endforeach
            </div>

            @foreach ($collections as $index => $collection)
                @php
                    $category = $collection['category'] ?? [];
                    $products = $collection['products'] ?? [];
                    $categoryUrl = $category['url'] ?? '#';
                @endphp
                <div
                    role="tabpanel"
                    id="showcase-panel-{{ $index }}"
                    aria-labelledby="showcase-tab-{{ $index }}"
                    x-show="active === {{ $index }}"
                    @if ($index !== 0) x-cloak @endif
                    class="p-4 sm:p-5"
                >
                    @if (count($products) === 0)
                        <p class="py-6 text-center text-sm text-slate-500">{{ $messages['no_products'] ?? 'No products found.' }}</p>
                    @else
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">
                            @foreach ($products as $product)
                                @include('frontend.components.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-5 flex justify-center">
                        <a href="{{ $categoryUrl }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-brand-navy px-5 py-2.5 text-sm font-bold text-brand-navy transition-colors hover:bg-brand-navy hover:text-white">
                            <span>{{ $messages['view_all'] ?? 'View all' }}</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path d="m9 6 6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
