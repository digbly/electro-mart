@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $products = $data['products'] ?? [];
    $endsAt = $data['ends_at'] ?? null;
    $title = $data['title'] ?? ($block['label'] ?? ($messages['flash_sale'] ?? 'Flash sale'));
    $description = $data['description'] ?? null;
@endphp

<section class="overflow-hidden rounded-2xl border border-red-100 bg-white shadow-sm" aria-label="{{ $title }}">
    <div class="flex flex-col gap-4 bg-gradient-to-r from-brand-red via-red-500 to-orange-500 px-5 py-5 text-white sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div class="min-w-0">
            <h2 class="flex items-center gap-2 text-xl font-black tracking-tight sm:text-2xl">
                <svg class="h-6 w-6 text-brand-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M13 2 4.5 13.5H11L10 22l8.5-11.5H12L13 2Z" />
                </svg>
                <span>{{ $title }}</span>
            </h2>
            @if (! empty($description))
                <p class="mt-1 text-sm text-white/90">{{ $description }}</p>
            @endif
        </div>

        <div
            class="shrink-0"
            x-data="{
                ends: Date.parse(@js($endsAt)) || 0,
                now: Date.now(),
                timer: null,
                get diff() { return Math.max(0, this.ends - this.now); },
                get days() { return Math.floor(this.diff / 86400000); },
                get hours() { return Math.floor(this.diff / 3600000) % 24; },
                get minutes() { return Math.floor(this.diff / 60000) % 60; },
                get seconds() { return Math.floor(this.diff / 1000) % 60; },
                init() {
                    this.timer = setInterval(() => {
                        this.now = Date.now();
                        if (this.diff <= 0) window.clearInterval(this.timer);
                    }, 1000);
                },
                destroy() { window.clearInterval(this.timer); }
            }"
        >
            <div x-show="diff > 0" x-cloak class="flex items-center gap-2">
                <span class="hidden text-xs font-bold uppercase tracking-wider text-white/90 sm:inline">{{ $messages['ends_in'] ?? 'Ends in' }}</span>
                <div class="flex items-center gap-1.5">
                    <span class="flex min-w-[3.25rem] flex-col items-center rounded-lg bg-white/95 px-2 py-1 text-brand-red shadow-sm">
                        <span class="text-lg font-black leading-none tabular-nums" x-text="String(days).padStart(2, '0')">00</span>
                        <span class="text-[10px] font-semibold uppercase text-slate-500">{{ $messages['days'] ?? 'days' }}</span>
                    </span>
                    <span class="text-lg font-black" aria-hidden="true">:</span>
                    <span class="flex min-w-[3.25rem] flex-col items-center rounded-lg bg-white/95 px-2 py-1 text-brand-red shadow-sm">
                        <span class="text-lg font-black leading-none tabular-nums" x-text="String(hours).padStart(2, '0')">00</span>
                        <span class="text-[10px] font-semibold uppercase text-slate-500">{{ $messages['hours'] ?? 'hours' }}</span>
                    </span>
                    <span class="text-lg font-black" aria-hidden="true">:</span>
                    <span class="flex min-w-[3.25rem] flex-col items-center rounded-lg bg-white/95 px-2 py-1 text-brand-red shadow-sm">
                        <span class="text-lg font-black leading-none tabular-nums" x-text="String(minutes).padStart(2, '0')">00</span>
                        <span class="text-[10px] font-semibold uppercase text-slate-500">{{ $messages['minutes'] ?? 'minutes' }}</span>
                    </span>
                    <span class="text-lg font-black" aria-hidden="true">:</span>
                    <span class="flex min-w-[3.25rem] flex-col items-center rounded-lg bg-white/95 px-2 py-1 text-brand-red shadow-sm">
                        <span class="text-lg font-black leading-none tabular-nums" x-text="String(seconds).padStart(2, '0')">00</span>
                        <span class="text-[10px] font-semibold uppercase text-slate-500">{{ $messages['seconds'] ?? 'seconds' }}</span>
                    </span>
                </div>
            </div>
            <p x-show="diff <= 0" x-cloak role="status" class="rounded-lg bg-white/95 px-3 py-2 text-sm font-semibold text-brand-red">
                {{ $messages['sale_ended'] ?? 'The flash sale has ended. Check back soon!' }}
            </p>
        </div>
    </div>

    <div class="p-4 sm:p-5">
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
            <a href="{{ home_url('collections/all?sale=1') }}" class="inline-flex items-center gap-1.5 rounded-xl border-2 border-brand-red px-5 py-2.5 text-sm font-bold text-brand-red transition-colors hover:bg-brand-red hover:text-white">
                <span>{{ $messages['view_all'] ?? 'View all' }}</span>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="m9 6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </div>
</section>
