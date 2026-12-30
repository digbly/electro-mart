@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $heroImage = \App\Support\ThemeMedia::setting('hero_image', \App\Support\ThemeMedia::asset('hero.svg'));
    $eyebrow = (string) (theme_setting('hero_eyebrow') ?? '');
    $title = $data['title'] ?? theme_setting('hero_title');
    $description = $data['description'] ?? theme_setting('hero_subtitle');
    $ctaLabel = (string) (theme_setting('hero_cta_label') ?: ($messages['hero_cta'] ?? 'Explore deals'));
    $ctaUrl = (string) (theme_setting('hero_cta_url') ?: '/collections/all');

    if (str_starts_with($ctaUrl, 'http://') || str_starts_with($ctaUrl, 'https://')) {
        $ctaHref = $ctaUrl;
    } else {
        $ctaHref = \App\Support\LocalizedUrl::resolve($ctaUrl);
    }
@endphp

<section class="relative overflow-hidden rounded-2xl bg-brand-navy text-white shadow-sm">
    @if ($heroImage)
        <img src="{{ $heroImage }}" alt="" class="absolute inset-0 h-full w-full object-cover" aria-hidden="true">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-brand-navy via-brand-navy/80 to-brand-navy/20" aria-hidden="true"></div>

    <div class="relative max-w-2xl px-6 py-10 sm:px-10 sm:py-14 lg:px-14 lg:py-20">
        @if ($eyebrow !== '')
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-gold/15 px-3 py-1 text-xs font-bold uppercase tracking-widest text-brand-gold">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-gold" aria-hidden="true"></span>
                {{ $eyebrow }}
            </span>
        @endif

        @if (! empty($title))
            <h1 class="mt-4 text-3xl font-black leading-tight tracking-tight sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @endif

        @if (! empty($description))
            <p class="mt-4 max-w-xl text-sm leading-7 text-slate-200 sm:text-base">{{ $description }}</p>
        @endif

        <a href="{{ $ctaHref }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-brand-red px-5 py-3 text-sm font-bold text-white shadow-lg shadow-brand-red/30 transition-colors hover:bg-brand-red-dark">
            <span>{{ $ctaLabel }}</span>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6" />
            </svg>
        </a>
    </div>
</section>
