@php
    $data = $block['data'] ?? [];
    $messages = $messages ?? trans('frontend');

    $posts = $data['posts'] ?? [];
    $title = $data['title'] ?? ($block['label'] ?? ($messages['latest_news'] ?? 'News & buying guides'));
    $description = $data['description'] ?? null;
@endphp

<section aria-label="{{ $title }}">
    @include('frontend.components.section-heading', [
        'title' => $title,
        'subtitle' => $description,
        'viewAllUrl' => \App\Support\LocalizedUrl::resolve('/categories/news'),
        'viewAllLabel' => $messages['view_all'] ?? 'View all',
    ])

    @if (count($posts) === 0)
        <p class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-8 text-center text-sm text-slate-500">{{ $messages['no_posts'] ?? 'No posts found.' }}</p>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($posts as $post)
                @include('frontend.components.post-card', ['post' => $post])
            @endforeach
        </div>
    @endif
</section>
