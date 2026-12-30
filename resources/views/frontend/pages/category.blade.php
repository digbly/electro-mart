@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    @php
        $messages = $messages ?? trans('frontend');
        $posts = $posts ?? ['data' => []];
        $sidebarWidgets = $sidebarWidgets ?? [];
    @endphp

    <nav class="mb-4 text-xs text-slate-500" aria-label="{{ $messages['breadcrumb'] ?? 'Breadcrumb' }}">
        <ol class="flex flex-wrap items-center gap-1.5">
            <li>
                <a href="{{ home_url() }}" class="font-medium text-slate-600 transition-colors hover:text-[#d41420]">{{ $messages['home_breadcrumb'] ?? 'Home' }}</a>
            </li>
            <li aria-hidden="true">/</li>
            <li>
                <span class="text-slate-500">{{ $messages['categories'] ?? 'Categories' }}</span>
            </li>
            <li aria-hidden="true">/</li>
            <li class="font-semibold text-slate-700" aria-current="page">{{ $heading }}</li>
        </ol>
    </nav>

    <header class="relative mb-8 overflow-hidden rounded-2xl bg-[#0d2c7e] px-6 py-8 text-white sm:px-8">
        <span class="absolute inset-y-0 left-0 w-1.5 bg-[#d41420]" aria-hidden="true"></span>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f6b21b]">{{ $messages['categories'] ?? 'Categories' }}</p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $heading }}</h1>
        @if (! empty($subheading))
            <p class="mt-2 max-w-2xl text-sm leading-6 text-white/75">{{ $subheading }}</p>
        @endif
    </header>

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <div class="min-w-0">
            @if (count($posts['data'] ?? []) === 0)
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-14 text-center">
                    <p class="text-sm text-slate-500">{{ $messages['no_posts'] ?? 'No posts found.' }}</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2">
                    @foreach ($posts['data'] as $post)
                        @include('frontend.components.post-card', ['post' => $post])
                    @endforeach
                </div>
            @endif

            @include('frontend.components.pagination', ['paginator' => $posts])
        </div>

        @if (count($sidebarWidgets) > 0)
            <div class="min-w-0">
                @include('frontend.components.sidebar', ['widgets' => $sidebarWidgets])
            </div>
        @endif
    </div>
@endsection
