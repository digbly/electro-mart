@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $title = $data['title'] ?? null;
    $description = $data['description'] ?? null;

    $features = [
        [
            'title' => $messages['service_free_shipping_title'] ?? 'Free delivery',
            'description' => $messages['service_free_shipping_desc'] ?? '',
            'icon' => 'truck',
        ],
        [
            'title' => $messages['service_fast_delivery_title'] ?? 'Express delivery',
            'description' => $messages['service_fast_delivery_desc'] ?? '',
            'icon' => 'bolt',
        ],
        [
            'title' => $messages['service_returns_title'] ?? '30-day returns',
            'description' => $messages['service_returns_desc'] ?? '',
            'icon' => 'returns',
        ],
        [
            'title' => $messages['service_support_title'] ?? '24/7 support',
            'description' => $messages['service_support_desc'] ?? '',
            'icon' => 'support',
        ],
    ];
@endphp

<section aria-label="{{ $title ?? ($messages['page_block_features'] ?? 'Service features') }}">
    @if (! empty($title) || ! empty($description))
        @include('frontend.components.section-heading', [
            'title' => $title,
            'subtitle' => $description,
        ])
    @endif

    <div class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4 lg:gap-4 lg:p-5">
        @foreach ($features as $feature)
            <div class="flex items-start gap-3 rounded-xl bg-slate-50/70 p-3.5">
                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-brand-red">
                    @switch($feature['icon'])
                        @case('truck')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M1 3h14v13H1zM15 8h4l3 3v5h-7" />
                                <circle cx="5.5" cy="18.5" r="2.5" />
                                <circle cx="18.5" cy="18.5" r="2.5" />
                            </svg>
                            @break
                        @case('bolt')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2Z" />
                            </svg>
                            @break
                        @case('returns')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                            @break
                        @default
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 14v-2a8 8 0 0 1 16 0v2" />
                                <path d="M4 14a2 2 0 0 1 2-2h1v6H6a2 2 0 0 1-2-2v-2ZM20 14a2 2 0 0 0-2-2h-1v6h1a2 2 0 0 0 2-2v-2Z" />
                                <path d="M18 18v1a3 3 0 0 1-3 3h-3" />
                            </svg>
                    @endswitch
                </span>
                <span class="min-w-0">
                    <span class="block text-sm font-bold text-brand-navy">{{ $feature['title'] }}</span>
                    <span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $feature['description'] }}</span>
                </span>
            </div>
        @endforeach
    </div>
</section>
