@extends('frontend.layout')

@php
    $messages = $messages ?? trans('frontend');
    $siteName = $siteName ?? app(\App\Support\BrandData::class)->name();
    $siteLogo = $siteLogo ?? app(\App\Support\BrandData::class)->logoUrl();
    $title = $title ?? ($messages['auth_login_title'] ?? 'Sign in');
    $subtitle = $subtitle ?? null;
@endphp

@section('title'){{ $title }} — {{ $siteName }}@endsection

@section('content')
    <div class="mx-auto w-full max-w-md py-4 sm:py-8">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="h-1.5 w-full bg-brand-red" aria-hidden="true"></div>
            <div class="p-6 sm:p-8">
                <div class="text-center">
                    <a href="{{ home_url() }}" class="inline-flex items-center justify-center gap-2" aria-label="{{ $siteName }}">
                        <img
                            src="{{ $siteLogo ?: asset('images/electro-mart/logo.svg') }}"
                            alt="{{ $siteName }}"
                            class="h-10 w-auto sm:h-11"
                        >
                    </a>
                    <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-brand-navy">{{ $title }}</h1>
                    @if (! empty($subtitle))
                        <p class="mt-2 text-sm leading-6 text-slate-500">{{ $subtitle }}</p>
                    @endif
                </div>

                <div class="mt-6">
                    @yield('auth_content')
                </div>
            </div>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="{{ home_url() }}" class="inline-flex items-center gap-1.5 font-semibold text-brand-red transition-colors hover:text-brand-red-dark">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                <span>{{ $messages['back_home'] ?? 'Back to home' }}</span>
            </a>
        </p>
    </div>
@endsection

@push('head')
    @do_action('auth.head')
@endpush

@push('scripts')
    @do_action('auth.footer')
@endpush
