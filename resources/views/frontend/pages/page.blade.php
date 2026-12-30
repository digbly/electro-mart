@extends('frontend.layout')

@section('title'){{ $heading ?? '' }}@endsection

@section('content')
    @php
        $messages = $messages ?? trans('frontend');
        $template = $template ?? null;
        $blocks = $blocks ?? [];
        $heading = $heading ?? null;
        $content = $content ?? null;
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
        <article>
            @if (! empty($heading))
                <header class="relative mb-6 overflow-hidden rounded-2xl bg-[#0d2c7e] px-6 py-8 text-white sm:px-8">
                    <span class="absolute inset-y-0 left-0 w-1.5 bg-[#d41420]" aria-hidden="true"></span>
                    <h1 class="text-3xl font-extrabold tracking-tight">{{ $heading }}</h1>
                </header>
            @endif

            @if (! empty($content))
                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <div class="article-content">{!! $content !!}</div>
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-200 bg-white px-6 py-14 text-center">
                    <p class="text-sm text-slate-500">{{ $messages['no_content'] ?? 'This page has no content yet.' }}</p>
                </div>
            @endif
        </article>
    @endif
@endsection
