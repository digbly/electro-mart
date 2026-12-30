@extends('frontend.layout')

@section('title'){{ $post['title'] ?? '' }}@endsection

@section('content')
    @php
        $messages = $messages ?? trans('frontend');
        $commentStatus = $commentStatus ?? null;
        $comments = $comments ?? ['data' => [], 'total' => 0];
        $sidebarWidgets = $sidebarWidgets ?? [];
        $formatDate = fn (?string $value): string => ! empty($value)
            ? \Illuminate\Support\Carbon::parse($value)->format(app()->getLocale() === 'vi' ? 'd/m/Y' : 'M j, Y')
            : '';
    @endphp

    <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
    <article class="min-w-0">
        <header class="relative overflow-hidden rounded-2xl bg-[#0d2c7e] px-6 py-9 text-white sm:px-8 sm:py-11">
            <span class="absolute inset-y-0 left-0 w-1.5 bg-[#d41420]" aria-hidden="true"></span>

            @if (count($post['categories'] ?? []) > 0)
                <div class="mb-4 flex flex-wrap gap-2">
                    @foreach ($post['categories'] as $category)
                        <a href="{{ $category['url'] ?? '#' }}" class="rounded-full bg-[#d41420] px-3 py-1 text-xs font-semibold text-white transition-colors hover:bg-[#b0101a]">{{ $category['name'] }}</a>
                    @endforeach
                </div>
            @endif

            <h1 class="text-3xl font-black leading-tight tracking-tight sm:text-4xl">{{ $post['title'] ?? '' }}</h1>

            @if (! empty($post['description']))
                <p class="mt-3 max-w-2xl text-base leading-7 text-white/75">{{ $post['description'] }}</p>
            @endif

            <div class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-white/70">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-[#f6b21b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0" />
                        <circle cx="12" cy="8" r="4" />
                    </svg>
                    {{ $messages['by'] ?? 'By' }} {{ $post['author_name'] ?? $siteName }}
                </span>
                <span aria-hidden="true">&bull;</span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-[#f6b21b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                    <time datetime="{{ $post['created_at'] ?? '' }}">{{ $formatDate($post['created_at'] ?? null) }}</time>
                </span>
                <span aria-hidden="true">&bull;</span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-[#f6b21b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    {{ $post['views'] ?? 0 }} {{ $messages['views'] ?? 'views' }}
                </span>
            </div>
        </header>

        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
            <div class="article-content">{!! $post['content'] ?? '' !!}</div>
        </div>

        <section id="comments" class="mt-12 border-t border-slate-200 pt-8">
            <h2 class="flex items-center gap-2 text-xl font-bold tracking-tight text-slate-900">
                <svg class="h-5 w-5 text-[#d41420]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg>
                {{ $messages['comments'] ?? 'Comments' }}
                <span class="text-sm font-semibold text-slate-500">({{ $comments['total'] ?? 0 }})</span>
            </h2>

            @if (! empty($commentStatus))
                <p class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-800" role="status">{{ $commentStatus }}</p>
            @endif

            <div class="mt-6">
                @include('frontend.components.comments.comment-list', ['postId' => $post['id'] ?? null, 'comments' => $comments['data'] ?? []])
            </div>

            @include('frontend.components.pagination', ['paginator' => $comments])

            <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6">
                <h3 class="mb-4 flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-[#0d2c7e]">
                    <svg class="h-4 w-4 text-[#d41420]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                    {{ $messages['leave_comment'] ?? 'Leave a comment' }}
                </h3>
                @include('frontend.components.comments.comment-form', [
                    'postId' => $post['id'] ?? null,
                    'submitLabel' => $messages['submit_comment'] ?? 'Post comment',
                ])
            </div>
        </section>
    </article>

    @if (count($sidebarWidgets) > 0)
        <div class="min-w-0">
            @include('frontend.components.sidebar', ['widgets' => $sidebarWidgets])
        </div>
    @endif
    </div>
@endsection
