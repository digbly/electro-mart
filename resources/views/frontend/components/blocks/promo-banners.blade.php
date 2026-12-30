@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $banners = $data['banners'] ?? [];
    $title = $data['title'] ?? null;
    $description = $data['description'] ?? null;
@endphp

@if (count($banners) > 0)
    <section aria-label="{{ $title ?? ($messages['page_block_promo_banners'] ?? 'Promo banners') }}">
        @if (! empty($title) || ! empty($description))
            @include('frontend.components.section-heading', [
                'title' => $title,
                'subtitle' => $description,
            ])
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            @foreach (array_slice($banners, 0, 2) as $banner)
                @php
                    $bannerUrl = (string) ($banner['url'] ?? '');
                    $isExternal = str_starts_with($bannerUrl, 'http://') || str_starts_with($bannerUrl, 'https://');
                    $bannerUrl = $bannerUrl !== '' && ! $isExternal
                        ? (string) \App\Support\LocalizedUrl::resolve($bannerUrl)
                        : $bannerUrl;
                    $href = $bannerUrl !== '' ? $bannerUrl : '#';
                @endphp

                <article class="relative flex min-h-[220px] flex-col justify-end overflow-hidden rounded-2xl bg-brand-navy p-6 text-white shadow-sm sm:min-h-[250px] sm:p-8">
                    @if (! empty($banner['image']))
                        <img
                            src="{{ $banner['image'] }}"
                            alt=""
                            class="absolute inset-0 h-full w-full object-cover"
                            aria-hidden="true"
                            loading="lazy"
                        >
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-r from-brand-navy/95 via-brand-navy/75 to-brand-navy/20" aria-hidden="true"></div>

                    <div class="relative max-w-sm">
                        @if (! empty($banner['title']))
                            <h3 class="text-2xl font-black leading-tight tracking-tight sm:text-3xl">{{ $banner['title'] }}</h3>
                        @endif
                        @if (! empty($banner['subtitle']))
                            <p class="mt-2 text-sm leading-6 text-slate-200">{{ $banner['subtitle'] }}</p>
                        @endif
                        <a
                            href="{{ $href }}"
                            @if ($isExternal) target="_blank" rel="noreferrer" @endif
                            class="mt-4 inline-flex items-center gap-2 rounded-xl bg-brand-gold px-4 py-2.5 text-sm font-bold text-brand-navy transition-colors hover:bg-white"
                        >
                            <span>{{ $messages['banner_shop_now'] ?? 'Shop now' }}</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
