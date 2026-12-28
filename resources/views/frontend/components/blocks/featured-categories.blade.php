@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $categories = $data['categories'] ?? [];
    $title = $data['title'] ?? ($block['label'] ?? ($messages['featured_categories'] ?? 'Shop by category'));
    $description = $data['description'] ?? null;
    $placeholder = \App\Support\ThemeMedia::asset('categories/placeholder.svg');
@endphp

<section aria-label="{{ $title }}">
    @include('frontend.components.section-heading', [
        'title' => $title,
        'subtitle' => $description,
    ])

    @if (count($categories) === 0)
        <p class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">{{ $messages['no_categories'] ?? 'No categories yet.' }}</p>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($categories as $category)
                @php
                    $image = ! empty($category['cover_image']) ? $category['cover_image'] : (! empty($category['image']) ? $category['image'] : $placeholder);
                    $name = $category['name'] ?? '';
                    $url = $category['url'] ?? '#';
                    $count = (int) ($category['products_count'] ?? 0);
                @endphp

                <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-shadow hover:shadow-lg">
                    <a href="{{ $url }}" class="flex flex-1 flex-col">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-50">
                            <img
                                src="{{ $image }}"
                                alt="{{ $name }}"
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                loading="lazy"
                            >
                        </div>
                        <div class="flex flex-1 flex-col items-center px-3 py-3 text-center">
                            <span class="text-sm font-bold text-brand-navy transition-colors group-hover:text-brand-red">{{ $name }}</span>
                            <span class="mt-0.5 text-xs text-slate-500">{{ __('frontend.product_count', ['count' => $count]) }}</span>
                        </div>
                    </a>

                    @if (! empty($category['children']))
                        <div class="flex flex-wrap justify-center gap-1.5 border-t border-slate-100 px-3 py-2.5">
                            @foreach (array_slice($category['children'], 0, 3) as $child)
                                <a
                                    href="{{ $child['url'] ?? '#' }}"
                                    class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600 transition-colors hover:bg-red-50 hover:text-brand-red"
                                >{{ $child['name'] ?? '' }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</section>
