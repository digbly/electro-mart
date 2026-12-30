@extends('frontend.layout')

@section('title'){{ $homeTitle ?? $siteName }}@endsection

@section('content')
    @php
        $messages = $messages ?? trans('frontend');
        $template = $template ?? null;
        $blocks = $blocks ?? [];
        $posts = $posts ?? null;
        $hasBlocks = $template !== null && count($blocks) > 0;
    @endphp

    @if ($hasBlocks)
        <div class="space-y-10">
            @foreach ($template['blocks'] ?? [] as $container => $containerLabel)
                <div class="space-y-8">
                    @foreach ($blocks[$container] ?? [] as $block)
                        @include('frontend.components.block-renderer', ['block' => $block])
                    @endforeach
                </div>
            @endforeach
        </div>
    @else
        <header class="relative mb-8 overflow-hidden rounded-2xl bg-[#0d2c7e] px-6 py-8 text-white sm:px-8 sm:py-10">
            <span class="absolute inset-y-0 left-0 w-1.5 bg-[#d41420]" aria-hidden="true"></span>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f6b21b]">{{ $messages['latest_posts'] ?? 'Latest posts' }}</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $heading ?? $siteName }}</h1>
            @if (! empty($subheading))
                <p class="mt-2 max-w-2xl text-sm leading-6 text-white/75">{{ $subheading }}</p>
            @endif
        </header>

        @if (! $posts || count($posts['data'] ?? []) === 0)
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

        @if ($posts)
            @include('frontend.components.pagination', ['paginator' => $posts])
        @endif
    @endif
@endsection
