@php
    $messages = $messages ?? trans('frontend');

    $hotline = (string) (theme_setting('hotline') ?? '');
    $hotlineTel = preg_replace('/[^0-9+]/', '', $hotline);
    $zaloUrl = (string) (theme_setting('chat_zalo_url') ?? '');
    $messengerUrl = (string) (theme_setting('chat_messenger_url') ?? '');
    $actionClass = 'inline-flex h-11 w-11 items-center justify-center rounded-full text-white shadow-lg shadow-slate-900/15 transition-transform hover:-translate-y-0.5 sm:h-12 sm:w-12';
@endphp

<div
    class="fixed right-4 bottom-24 z-40 flex flex-col items-center gap-2 sm:right-5 sm:bottom-6"
    x-data="{ showTop: false }"
    @scroll.window="showTop = window.scrollY > 400"
    aria-label="{{ $messages['floating_support'] ?? 'Quick support' }}"
>
    @if ($hotline !== '')
        <a
            href="tel:{{ $hotlineTel }}"
            class="{{ $actionClass }} bg-brand-red"
            aria-label="{{ $messages['call_now'] ?? 'Call us now' }}: {{ $hotline }}"
            title="{{ $messages['call_now'] ?? 'Call us now' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" />
            </svg>
        </a>
    @endif

    @if ($zaloUrl !== '')
        <a
            href="{{ $zaloUrl }}"
            target="_blank"
            rel="noreferrer"
            class="{{ $actionClass }} bg-[#0068ff]"
            aria-label="{{ $messages['chat_zalo'] ?? 'Chat on Zalo' }}"
            title="{{ $messages['chat_zalo'] ?? 'Chat on Zalo' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 3C6.48 3 2 6.86 2 11.5c0 2.37 1.18 4.51 3.08 6.02-.13 1.02-.57 2.27-1.28 3.24-.24.33.08.79.47.64 1.67-.64 3.03-1.36 3.85-1.85.94.28 1.95.45 3.02.45 5.52 0 10-3.86 10-8.5S17.52 3 12 3Zm-4.2 5.35h5.7v1.4H9.9v.02l3.1 3.75v.02H7.8v-1.38h3.04v-.02L7.8 8.35v-.02Zm7.3 0h1.45v5.17h-1.45V8.35Zm3.05 1.4h1.45v3.77h-1.45V9.75Z" />
            </svg>
        </a>
    @endif

    @if ($messengerUrl !== '')
        <a
            href="{{ $messengerUrl }}"
            target="_blank"
            rel="noreferrer"
            class="{{ $actionClass }} bg-gradient-to-br from-[#00c6ff] to-[#0072ff]"
            aria-label="{{ $messages['chat_messenger'] ?? 'Chat on Messenger' }}"
            title="{{ $messages['chat_messenger'] ?? 'Chat on Messenger' }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2C6.36 2 2 6.13 2 11.7c0 2.9 1.2 5.4 3.2 7.17.17.15.27.36.28.59l.05 1.97c.02.63.68 1.04 1.26.78l2.18-.96c.15-.07.33-.08.49-.04 1 .27 2.05.42 3.14.42 5.64 0 10-4.13 10-9.7S17.64 2 12 2Zm-2.34 12.64-2.55-2.7 4.2-2.2-2.55-2.7 1.2-1.13 3.74 3.95-4.72 2.5 2.55 2.7-1.87-.42Z" />
            </svg>
        </a>
    @endif

    <button
        type="button"
        x-show="showTop"
        x-cloak
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="{{ $actionClass }} bg-brand-navy"
        aria-label="{{ $messages['back_to_top'] ?? 'Back to top' }}"
        title="{{ $messages['back_to_top'] ?? 'Back to top' }}"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path d="M12 19V5M5 12l7-7 7 7" />
        </svg>
    </button>
</div>
