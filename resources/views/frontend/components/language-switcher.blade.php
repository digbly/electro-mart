@php
    $messages = $messages ?? trans('frontend');
    $variant = $variant ?? 'dark';
    $localeLinks = $localeLinks ?? \App\Support\LocalizedUrl::switcher();
    $linkBase = 'inline-flex items-center rounded-md px-2 py-1 text-[11px] font-bold uppercase tracking-wide transition-colors';
    $activeClass = $variant === 'light' ? 'bg-brand-red text-white' : 'bg-white/15 text-white';
    $inactiveClass = $variant === 'light' ? 'text-slate-600 hover:bg-slate-100 hover:text-brand-red' : 'text-white/75 hover:text-brand-gold';
@endphp

@if (count($localeLinks) > 1)
    <nav aria-label="{{ $messages['language'] ?? 'Language' }}" class="flex items-center gap-1">
        @foreach ($localeLinks as $link)
            @php
                $hreflang = str_replace('_', '-', $link['code']);
            @endphp
            <a
                href="{{ $link['url'] }}"
                hreflang="{{ $hreflang }}"
                lang="{{ $hreflang }}"
                aria-label="{{ $link['name'] }}"
                title="{{ $link['name'] }}"
                @if ($link['current']) aria-current="page" @endif
                class="{{ $linkBase }} {{ $link['current'] ? $activeClass : $inactiveClass }}"
            >
                {{ strtoupper($link['code']) }}
            </a>
        @endforeach
    </nav>
@endif
