<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Ecommerce\Models\Category;
use Modules\Ecommerce\Models\Product;

/**
 * Filtering, sorting and pagination for the public product catalogue.
 */
class CatalogQuery
{
    public const SORTS = ['newest', 'price_asc', 'price_desc', 'name', 'popular'];

    /**
     * @return Builder<Product>
     */
    public function query(Request $request, ?string $categorySlug = null): Builder
    {
        $query = Product::query()
            ->published()
            ->with(['translations', 'variants', 'categories.translations']);

        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $this->applySearch($query, $search);
        }

        $category = $categorySlug ?: $request->query('category');

        if (is_string($category) && $category !== '') {
            $categoryIds = $this->categoryIds($category);
            $query->whereHas('categories', fn (Builder $builder) => $builder->whereIn('ecommerce_categories.id', $categoryIds));
        }

        $brand = trim((string) $request->query('brand', ''));

        if ($brand !== '') {
            $query->where('brand', $brand);
        }

        $min = Price::fromInput($request->query('min_price'));

        if ($min !== null) {
            $query->whereHas('variants', fn (Builder $builder) => $builder->where('is_active', true)->where('price', '>=', $min));
        }

        $max = Price::fromInput($request->query('max_price'));

        if ($max !== null) {
            $query->whereHas('variants', fn (Builder $builder) => $builder->where('is_active', true)->where('price', '<=', $max));
        }

        $onSale = $request->query('sale');

        if ($onSale === '1') {
            $query->whereHas('variants', fn (Builder $builder) => $builder
                ->where('is_active', true)
                ->whereNotNull('compare_at_price')
                ->whereColumn('compare_at_price', '>', 'price'));
        }

        $inStock = $request->query('in_stock');

        if ($inStock === '1') {
            $query->whereHas('variants', fn (Builder $builder) => $builder
                ->where('is_active', true)
                ->where(fn (Builder $inner) => $inner->where('stock', '>', 0)->orWhere('allow_backorder', true)));
        }

        $this->applySort($query, (string) $request->query('sort', 'newest'));

        return $query;
    }

    public function paginate(Request $request, ?string $categorySlug = null, int $perPage = 12): LengthAwarePaginator
    {
        return $this->query($request, $categorySlug)
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Product $product) => ProductPresenter::card($product));
    }

    /**
     * Restrict search to the active locale translation and match complete
     * word tokens, ranking name matches ahead of description/content matches.
     *
     * @param  Builder<Product>  $query
     */
    protected function applySearch(Builder $query, string $search): void
    {
        $tokens = SearchTerms::tokens($search);
        $locale = app()->getLocale();

        if ($tokens === []) {
            $query->whereRaw('1 = 0');

            return;
        }

        $query->whereHas('translations', function (Builder $builder) use ($tokens, $locale): void {
            $builder->where('locale', $locale);
            $builder->where(function (Builder $all) use ($tokens): void {
                foreach ($tokens as $token) {
                    $all->where(function (Builder $any) use ($token): void {
                        SearchTerms::whereColumnToken($any, 'name', $token);
                        $any->orWhere(function (Builder $description) use ($token): void {
                            SearchTerms::whereColumnToken($description, 'description', $token);
                        });
                        $any->orWhere(function (Builder $content) use ($token): void {
                            SearchTerms::whereColumnToken($content, 'content', $token);
                        });
                    });
                }
            });
        });

        $condition = SearchTerms::columnCondition('t.name', $tokens[0]);

        $query->orderByRaw(
            "CASE WHEN EXISTS (SELECT 1 FROM ecommerce_product_translations t WHERE t.product_id = ecommerce_products.id AND t.locale = ? AND {$condition['sql']}) THEN 0 ELSE 1 END",
            array_merge([$locale], $condition['bindings'])
        );
    }

    /**
     * @return list<string>
     */
    public function categoryIds(string $slug): array
    {
        $category = Category::query()
            ->with('translations')
            ->whereHas('translations', fn (Builder $builder) => $builder->where('slug', $slug))
            ->first();

        if ($category === null) {
            return [];
        }

        $ids = [$category->getKey()];
        $pending = [$category->getKey()];

        while ($pending !== []) {
            $children = Category::query()->whereIn('parent_id', $pending)->pluck('id')->all();
            $pending = array_values(array_diff($children, $ids));
            $ids = array_merge($ids, $pending);
        }

        return $ids;
    }

    /**
     * @return list<string>
     */
    public function brands(): array
    {
        return Product::query()
            ->published()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand')
            ->all();
    }

    /**
     * @param  Builder<Product>  $query
     */
    protected function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->withMin(['variants as min_price' => fn (Builder $builder) => $builder->where('is_active', true)], 'price')
                ->orderBy('min_price')
                ->orderByDesc('created_at'),
            'price_desc' => $query->withMin(['variants as min_price' => fn (Builder $builder) => $builder->where('is_active', true)], 'price')
                ->orderByDesc('min_price')
                ->orderByDesc('created_at'),
            'name' => $query->orderBy('id'),
            'popular' => $query->orderByDesc('rating_count')->orderByDesc('rating_avg')->latest(),
            default => $query->latest(),
        };
    }
}
