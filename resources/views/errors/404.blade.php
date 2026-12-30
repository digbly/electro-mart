@php
    $messages = $messages ?? trans('frontend');
    $brand = app(\App\Support\BrandData::class);

    $siteName = $siteName ?? $brand->name();
    $siteLogo = $siteLogo ?? $brand->logoUrl();
    $navMenu = $navMenu ?? app(\App\Support\NavigationData::class)->menu('primary');
    $sidebarWidgets = $sidebarWidgets ?? [];
@endphp
@extends('frontend.layout')

@section('title'){{ $messages['not_found'] ?? 'Page not found' }}@endsection

@section('content')
    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center sm:px-10 sm:py-16">
        <span class="absolute inset-x-0 top-0 h-1.5 bg-[#d41420]" aria-hidden="true"></span>
        <p class="text-6xl font-black tracking-tight text-[#0d2c7e] sm:text-7xl">404</p>
        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">{{ $messages['not_found'] ?? 'Page not found' }}</h1>
        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">{{ $messages['not_found_description'] ?? '' }}</p>
        <a href="{{ home_url() }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#d41420] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#b0101a]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                <path d="M9 22V12h6v10" />
            </svg>
            {{ $messages['back_home'] ?? 'Back to home' }}
        </a>
    </div>
@endsection
