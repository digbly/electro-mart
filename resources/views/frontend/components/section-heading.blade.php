@php
    $title = $title ?? '';
    $subtitle = $subtitle ?? null;
    $viewAllUrl = $viewAllUrl ?? null;
    $viewAllLabel = $viewAllLabel ?? ($messages['view_all'] ?? 'View all');
    $eyebrow = $eyebrow ?? null;
@endphp

<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div class="min-w-0">
        @if (! empty($eyebrow))
            <span class="text-xs font-bold uppercase tracking-widest text-brand-red">{{ $eyebrow }}</span>
        @endif
        <h2 class="flex items-center gap-2 text-xl font-extrabold tracking-tight text-brand-navy sm:text-2xl">
            <span class="h-5 w-1 rounded-full bg-brand-red" aria-hidden="true"></span>
            <span>{{ $title }}</span>
        </h2>
        @if (! empty($subtitle))
            <p class="mt-1 pl-3 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @if (! empty($viewAllUrl))
        <a href="{{ $viewAllUrl }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-brand-red/20 bg-white px-3 py-1.5 text-sm font-semibold text-brand-red transition-colors hover:border-brand-red hover:bg-brand-red hover:text-white">
            <span>{{ $viewAllLabel }}</span>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m9 6 6 6-6 6" />
            </svg>
        </a>
    @endif
</div>
