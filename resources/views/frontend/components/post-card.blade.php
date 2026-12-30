@php
    $messages = $messages ?? trans('frontend');
    $categories = $post['categories'] ?? [];
    $date = ! empty($post['created_at'])
        ? \Illuminate\Support\Carbon::parse($post['created_at'])->format(app()->getLocale() === 'vi' ? 'd/m/Y' : 'M j, Y')
        : '';
@endphp
<article class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-[#d41420]/30 hover:shadow-lg hover:shadow-slate-200/70">
    <div class="flex flex-1 flex-col p-5">
        @if (count($categories) > 0)
            <div class="mb-3 flex flex-wrap gap-1.5">
                @foreach ($categories as $category)
                    <a href="{{ $category['url'] ?? '#' }}" class="rounded-full bg-[#d41420]/10 px-2.5 py-1 text-xs font-semibold text-[#d41420] transition-colors hover:bg-[#d41420] hover:text-white">{{ $category['name'] }}</a>
                @endforeach
            </div>
        @endif

        <h2 class="text-lg font-bold leading-snug tracking-tight text-[#0d2c7e]">
            <a href="{{ $post['url'] ?? '#' }}" class="transition-colors hover:text-[#d41420]">{{ $post['title'] }}</a>
        </h2>

        @if (! empty($post['description']))
            <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-500">{{ $post['description'] }}</p>
        @endif

        <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-3 text-xs text-slate-500">
            <span class="inline-flex items-center gap-1.5 truncate">
                <svg class="h-3.5 w-3.5 shrink-0 text-[#f6b21b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M20 21a8 8 0 0 0-16 0" />
                    <circle cx="12" cy="8" r="4" />
                </svg>
                <span class="truncate">{{ $post['author_name'] ?? '' }}</span>
            </span>
            <span class="inline-flex shrink-0 items-center gap-1.5">
                <svg class="h-3.5 w-3.5 text-[#f6b21b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <time datetime="{{ $post['created_at'] ?? '' }}">{{ $date }}</time>
            </span>
        </div>
    </div>
</article>
