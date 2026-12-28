@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $brands = $data['brands'] ?? [];
    $title = $data['title'] ?? ($block['label'] ?? ($messages['trusted_brands'] ?? 'Trusted brands'));
    $description = $data['description'] ?? null;
    $placeholder = \App\Support\ThemeMedia::asset('brands/placeholder.svg');
@endphp

<section aria-label="{{ $title }}">
    @include('frontend.components.section-heading', [
        'title' => $title,
        'subtitle' => $description,
    ])

    @if (count($brands) === 0)
        <p class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">{{ $messages['no_products'] ?? 'No products found.' }}</p>
    @else
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 md:grid-cols-4 lg:grid-cols-6">
            @foreach ($brands as $brand)
                <div class="flex flex-col items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-4 shadow-sm transition-shadow hover:shadow-md">
                    <img
                        src="{{ ! empty($brand['logo']) ? $brand['logo'] : $placeholder }}"
                        alt="{{ $brand['name'] ?? '' }}"
                        class="h-10 w-auto max-w-full object-contain sm:h-12"
                        loading="lazy"
                    >
                    <span class="text-center text-xs font-semibold text-slate-600">{{ $brand['name'] ?? '' }}</span>
                </div>
            @endforeach
        </div>
    @endif
</section>
