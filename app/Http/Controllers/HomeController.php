<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ListsPosts;
use App\Support\BrandData;
use App\Support\CatalogQuery;
use App\Support\PostPresenter;
use App\Support\SearchTerms;
use Digbly\Core\Facades\PageTemplate;
use Digbly\Core\Models\Pages\Page;
use Digbly\Core\Support\PageBlockRenderer;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class HomeController extends FrontendController
{
    use ListsPosts;

    public function index(): View
    {
        $home = Page::home();
        $homeTranslation = $home !== null
            ? ($home->translate(app()->getLocale()) ?: $home->translations()->first())
            : null;
        $homeTitle = (string) __('frontend.home_title', ['site' => app(BrandData::class)->name()]);
        $metaDescription = trim((string) ($homeTranslation?->description ?: setting('description')));
        $shared = [
            'homeTitle' => $homeTitle,
            'metaDescription' => $metaDescription !== '' ? $metaDescription : null,
        ];

        if ($home !== null && $home->template !== null) {
            $template = PageTemplate::get($home->template);
            $blocks = app(PageBlockRenderer::class)->payload($home);

            if ($template !== null && $blocks !== []) {
                return $this->render('frontend.pages.home', array_merge($shared, [
                    'heading' => $homeTranslation?->title ?: $homeTitle,
                    'subheading' => $homeTranslation?->description,
                    'template' => [
                        'key' => $template->key,
                        'label' => $template->get('label'),
                        'blocks' => $template->get('blocks') ?? [],
                    ],
                    'blocks' => $blocks,
                ]));
            }
        }

        $posts = $this->publishedPostsQuery()
            ->latest()
            ->paginate((int) config('frontend.per_page', 9))
            ->through(fn ($post) => PostPresenter::post($post))
            ->toArray();

        return $this->render('frontend.pages.home', array_merge($shared, [
            'heading' => __('frontend.latest_posts'),
            'subheading' => __('frontend.latest_posts_subtitle'),
            'posts' => $posts,
            'template' => null,
            'blocks' => [],
        ]));
    }

    public function search(Request $request, CatalogQuery $catalog): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = $search !== ''
            ? $catalog->paginate($request, null, (int) config('frontend.per_page', 12))->toArray()
            : ['data' => [], 'total' => 0, 'links' => [], 'last_page' => 1, 'current_page' => 1];

        $locale = app()->getLocale();
        $tokens = SearchTerms::tokens($search);

        $posts = $this->publishedPostsQuery()
            ->when($search !== '', function (Builder $query) use ($tokens, $locale): void {
                if ($tokens === []) {
                    $query->whereRaw('1 = 0');

                    return;
                }

                $query->whereHas('translations', function (Builder $translations) use ($tokens, $locale): void {
                    $translations->where('locale', $locale);
                    $translations->where(function (Builder $all) use ($tokens): void {
                        foreach ($tokens as $token) {
                            $all->where(function (Builder $any) use ($token): void {
                                SearchTerms::whereColumnToken($any, 'title', $token);
                                $any->orWhere(function (Builder $description) use ($token): void {
                                    SearchTerms::whereColumnToken($description, 'description', $token);
                                });
                            });
                        }
                    });
                });
            })
            ->latest()
            ->paginate((int) config('frontend.per_page', 9))
            ->withQueryString()
            ->through(fn ($post) => PostPresenter::post($post))
            ->toArray();

        return $this->render('frontend.pages.search', [
            'search' => $search,
            'products' => $products,
            'posts' => $posts,
            'metaDescription' => $search !== ''
                ? str_replace(':query', $search, (string) __('frontend.search_results'))
                : (string) __('frontend.search_empty_hint'),
        ]);
    }
}
