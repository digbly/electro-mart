@php
    $messages = $messages ?? trans('frontend');
    $siteName = $siteName ?? app(\App\Support\BrandData::class)->name();
    $siteLogo = $siteLogo ?? null;
    $footerSupportNav = $footerSupportNav ?? [];
    $footerPolicyNav = $footerPolicyNav ?? [];

    $footerAbout = \App\Support\ThemeCopy::get('footer_about');
    $footerNote = trim(\App\Support\ThemeCopy::get('footer_note'));
    $newsletterTitle = \App\Support\ThemeCopy::get('newsletter_title');
    $newsletterDescription = \App\Support\ThemeCopy::get('newsletter_description');

    $hotline = (string) (theme_setting('hotline') ?? '');
    $hotlineTel = preg_replace('/[^0-9+]/', '', $hotline);
    $hotlineHours = (string) (theme_setting('hotline_hours') ?? '');
    $email = (string) (theme_setting('email') ?? '');
    $address = \App\Support\ThemeCopy::get('address');
    $taxCode = (string) (theme_setting('tax_code') ?? '');

    $socials = [
        ['key' => 'facebook', 'label' => 'Facebook', 'url' => (string) (theme_setting('social_facebook') ?? '')],
        ['key' => 'youtube', 'label' => 'YouTube', 'url' => (string) (theme_setting('social_youtube') ?? '')],
        ['key' => 'tiktok', 'label' => 'TikTok', 'url' => (string) (theme_setting('social_tiktok') ?? '')],
        ['key' => 'instagram', 'label' => 'Instagram', 'url' => (string) (theme_setting('social_instagram') ?? '')],
        ['key' => 'zalo', 'label' => 'Zalo', 'url' => (string) (theme_setting('social_zalo') ?? '')],
    ];
    $socials = array_values(array_filter($socials, fn ($social) => $social['url'] !== ''));

    $footerNote = trim((string) preg_replace(
        '/^(?:©|\(c\)|&copy;)\s*\d{4}\s+'.preg_quote($siteName, '/').'\.\s*/iu',
        '',
        $footerNote
    ));

    if ($footerNote === '') {
        $footerNote = (string) ($messages['all_rights_reserved'] ?? 'All rights reserved.');
    }

    $footerLinkClass = 'text-sm text-slate-300 transition-colors hover:text-brand-gold';
    $paymentBadges = ['cod.svg', 'bank_transfer.svg', 'card.svg'];
@endphp

<footer class="mt-10 bg-brand-navy text-slate-200">
    {{-- Newsletter strip --}}
    <div class="border-b border-white/10">
        <div class="mx-auto grid max-w-[1240px] gap-5 px-4 py-7 sm:px-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,28rem)] lg:items-center lg:gap-10">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight text-white sm:text-xl">
                    {{ $newsletterTitle !== '' ? $newsletterTitle : ($messages['newsletter_title_default'] ?? '') }}
                </h2>
                <p class="mt-1 text-sm leading-6 text-slate-300">
                    {{ $newsletterDescription !== '' ? $newsletterDescription : ($messages['newsletter_description_default'] ?? '') }}
                </p>
            </div>

            <div x-data="{ subscribed: false }" class="w-full">
                <form
                    method="post"
                    action="{{ home_url() }}"
                    @submit.prevent="subscribed = true"
                    class="flex flex-col gap-2 sm:flex-row"
                >
                    @csrf
                    <label for="newsletter-email" class="sr-only">{{ $messages['email_placeholder'] ?? 'Your email address' }}</label>
                    <input
                        id="newsletter-email"
                        type="email"
                        name="email"
                        required
                        autocomplete="email"
                        placeholder="{{ $messages['email_placeholder'] ?? 'Your email address' }}"
                        class="min-w-0 flex-1 rounded-xl border-0 bg-white px-4 py-3 text-sm text-slate-800 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-gold"
                    >
                    <button
                        type="submit"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-red px-5 py-3 text-sm font-bold text-white transition-colors hover:bg-brand-red-dark"
                    >
                        <span>{{ $messages['subscribe'] ?? 'Subscribe' }}</span>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m22 2-7 20-4-9-9-4Z" />
                            <path d="M22 2 11 13" />
                        </svg>
                    </button>
                </form>
                <p x-show="subscribed" x-cloak role="status" aria-live="polite" class="mt-2 flex items-center gap-1.5 text-sm font-semibold text-brand-gold">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                    <span>{{ $messages['subscribed'] ?? 'Thank you for subscribing!' }}</span>
                </p>
            </div>
        </div>
    </div>

    {{-- Main footer columns --}}
    <div class="mx-auto grid max-w-[1240px] gap-8 px-4 py-10 sm:px-6 md:grid-cols-2 lg:grid-cols-4">
        <div class="md:col-span-2 lg:col-span-1">
            <a href="{{ home_url() }}" class="inline-flex items-center gap-2" aria-label="{{ $siteName }}">
                @if ($siteLogo)
                    <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="h-10 w-auto rounded bg-white p-1">
                @else
                    <span class="text-lg font-black tracking-tight text-white">{{ $siteName }}</span>
                @endif
            </a>
            <p class="mt-3 max-w-sm text-sm leading-6 text-slate-300">
                {{ $footerAbout !== '' ? $footerAbout : ($messages['footer_about_default'] ?? '') }}
            </p>

            @if (count($socials) > 0)
                <div class="mt-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-brand-gold">{{ $messages['follow_us'] ?? 'Follow us' }}</p>
                    <ul class="mt-2 flex flex-wrap items-center gap-2">
                        @foreach ($socials as $social)
                            <li>
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noreferrer"
                                    aria-label="{{ $social['label'] }}"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white transition-colors hover:bg-brand-red hover:text-white"
                                >
                                    @switch($social['key'])
                                        @case('facebook')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z" />
                                            </svg>
                                            @break
                                        @case('youtube')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M21.6 7.2a2.5 2.5 0 0 0-1.76-1.77C18.25 5 12 5 12 5s-6.25 0-7.84.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.76 1.77C5.75 19 12 19 12 19s6.25 0 7.84-.43a2.5 2.5 0 0 0 1.76-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15.5v-7l6 3.5-6 3.5Z" />
                                            </svg>
                                            @break
                                        @case('tiktok')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-1.85-2.48V9.77a5.68 5.68 0 1 0 4.94 5.63V8.9a7.35 7.35 0 0 0 4.46 1.5V7.31a4.3 4.3 0 0 1-3.4-1.49Z" />
                                            </svg>
                                            @break
                                        @case('instagram')
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <rect x="2" y="2" width="20" height="20" rx="5" />
                                                <circle cx="12" cy="12" r="4" />
                                                <circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" />
                                            </svg>
                                            @break
                                        @default
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                                            </svg>
                                    @endswitch
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">{{ $messages['footer_customer_support'] ?? 'Customer support' }}</h3>
            @if (count($footerSupportNav) === 0)
                <p class="mt-3 text-sm text-slate-400">{{ $messages['no_menu_items'] ?? 'No menu items yet.' }}</p>
            @else
                <ul class="mt-3 space-y-2">
                    @foreach ($footerSupportNav as $item)
                        <li>
                            @include('frontend.components.nav-link', ['item' => $item, 'class' => $footerLinkClass])
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">{{ $messages['footer_policies'] ?? 'Policies' }}</h3>
            @if (count($footerPolicyNav) === 0)
                <p class="mt-3 text-sm text-slate-400">{{ $messages['no_menu_items'] ?? 'No menu items yet.' }}</p>
            @else
                <ul class="mt-3 space-y-2">
                    @foreach ($footerPolicyNav as $item)
                        <li>
                            @include('frontend.components.nav-link', ['item' => $item, 'class' => $footerLinkClass])
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">{{ $messages['footer_contact'] ?? 'Contact us' }}</h3>
            <ul class="mt-3 space-y-2.5 text-sm text-slate-300">
                @if ($hotline !== '')
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>
                            <span class="block text-xs uppercase tracking-wide text-slate-400">{{ $messages['hotline_label'] ?? 'Hotline' }}</span>
                            <a href="tel:{{ $hotlineTel }}" class="font-semibold text-white transition-colors hover:text-brand-gold">{{ $hotline }}</a>
                            @if ($hotlineHours !== '')
                                <span class="block text-xs text-slate-400">{{ $messages['working_hours'] ?? 'Working hours' }}: {{ $hotlineHours }}</span>
                            @endif
                        </span>
                    </li>
                @endif

                @if ($email !== '')
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2" />
                            <path d="m22 7-10 6L2 7" />
                        </svg>
                        <span>
                            <span class="block text-xs uppercase tracking-wide text-slate-400">{{ $messages['email_label'] ?? 'Email' }}</span>
                            <a href="mailto:{{ $email }}" class="text-slate-200 transition-colors hover:text-brand-gold">{{ $email }}</a>
                        </span>
                    </li>
                @endif

                @if ($address !== '')
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        <span>
                            <span class="block text-xs uppercase tracking-wide text-slate-400">{{ $messages['address_label'] ?? 'Address' }}</span>
                            {{ $address }}
                        </span>
                    </li>
                @endif

                @if ($taxCode !== '')
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 3h16v18l-2-1.5L16 21l-2-1.5L12 21l-2-1.5L8 21l-2-1.5L4 21V3Z" />
                            <path d="M8 8h8M8 12h8M8 16h4" />
                        </svg>
                        <span>
                            <span class="block text-xs uppercase tracking-wide text-slate-400">{{ $messages['tax_code_label'] ?? 'Tax code' }}</span>
                            {{ $taxCode }}
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    {{-- Payment badges + bottom bar --}}
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-[1240px] flex-col gap-4 px-4 py-5 sm:px-6">
            <div class="flex flex-wrap items-center gap-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $messages['payment_methods'] ?? 'Payment methods' }}</span>
                <ul class="flex flex-wrap items-center gap-2">
                    @foreach ($paymentBadges as $badgeFile)
                        <li class="rounded-lg bg-white px-2 py-1">
                            <img
                                src="{{ asset('images/electro-mart/payments/'.$badgeFile) }}"
                                alt="{{ $messages['payment_methods'] ?? 'Payment methods' }}"
                                class="h-7 w-auto"
                                loading="lazy"
                            >
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="flex flex-col gap-3 border-t border-white/10 pt-4 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>
                    &copy; {{ date('Y') }} {{ $siteName }}. {{ $footerNote }}
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    @include('frontend.components.language-switcher', ['variant' => 'dark'])

                    <a href="{{ home_url() }}" class="inline-flex items-center gap-1.5 font-semibold text-slate-200 transition-colors hover:text-brand-gold">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M19 12H5M12 19l-7-7 7-7" />
                        </svg>
                        <span>{{ $messages['back_home'] ?? 'Back to home' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>
