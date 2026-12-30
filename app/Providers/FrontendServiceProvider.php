<?php

namespace App\Providers;

use App\Support\BrandData;
use App\Support\CartManager;
use App\Support\CatalogQuery;
use App\Support\CategoryPresenter;
use App\Support\LocalizedUrl;
use App\Support\MenuSources\CategoryMenuSource;
use App\Support\MenuSources\ProductMenuSource;
use App\Support\NavigationData;
use App\Support\PostPresenter;
use App\Support\Price;
use App\Support\ProductPresenter;
use App\Support\SidebarData;
use App\Support\ThemeCopy;
use App\Support\ThemeMedia;
use Digbly\Core\Blog\Models\Post;
use Digbly\Core\Facades\Customize;
use Digbly\Core\Facades\MenuBox;
use Digbly\Core\Facades\NavMenu;
use Digbly\Core\Facades\PageBlock;
use Digbly\Core\Facades\PageTemplate;
use Digbly\Core\Facades\Sidebar;
use Digbly\Core\Facades\ThemeSetting;
use Digbly\Core\Facades\Widget;
use Digbly\Core\Models\Pages\PageBlock as PageBlockModel;
use Digbly\Core\Models\ThemeSidebar;
use Digbly\Core\Support\Customizes\Customize as CustomizeBuilder;
use Digbly\Core\Support\Customizes\CustomizeControl;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Modules\Ecommerce\Models\Category;
use Modules\Ecommerce\Models\Coupon;
use Modules\Ecommerce\Models\Product;

class FrontendServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        LocalizedUrl::flush();

        $this->registerSidebars();
        $this->registerWidgets();
        $this->registerNavLocations();
        $this->registerMenuBoxes();
        $this->registerPageTemplates();
        $this->registerPageBlocks();
        $this->registerThemeSettings();
        $this->registerCustomizePanels();
        $this->registerViewComposer();
    }

    /**
     * Register the sidebars widgets can be assigned to.
     */
    protected function registerSidebars(): void
    {
        Sidebar::make('sidebar', fn () => [
            'label' => __('frontend.sidebar_main'),
            'description' => __('frontend.sidebar_main_description'),
        ]);
    }

    /**
     * Register the widgets of the public site. Each widget exposes a
     * component key plus a resolver whose payload the Blade partials
     * render server-side.
     */
    protected function registerWidgets(): void
    {
        Widget::make('categories', fn () => [
            'label' => __('frontend.widget_categories'),
            'description' => __('frontend.widget_categories_description'),
            'view' => 'frontend.components.widgets.categories',
            'component' => 'Widgets/Categories',
            'only' => ['sidebar'],
            'data' => fn (): array => [
                'categories' => app(SidebarData::class)
                    ->categories()
                    ->map(fn ($category) => PostPresenter::category($category))
                    ->values()
                    ->all(),
            ],
        ]);

        Widget::make('recent-posts', fn () => [
            'label' => __('frontend.widget_recent_posts'),
            'description' => __('frontend.widget_recent_posts_description'),
            'view' => 'frontend.components.widgets.recent-posts',
            'component' => 'Widgets/RecentPosts',
            'only' => ['sidebar'],
            'defaults' => ['limit' => 5],
            'data' => fn (ThemeSidebar $sidebar, array $data): array => [
                'posts' => $this->presentPosts(
                    app(SidebarData::class)->recent((int) ($data['limit'] ?? 5))
                ),
            ],
        ]);

        Widget::make('popular-posts', fn () => [
            'label' => __('frontend.widget_popular_posts'),
            'description' => __('frontend.widget_popular_posts_description'),
            'view' => 'frontend.components.widgets.popular-posts',
            'component' => 'Widgets/PopularPosts',
            'only' => ['sidebar'],
            'defaults' => ['limit' => 5],
            'data' => fn (ThemeSidebar $sidebar, array $data): array => [
                'posts' => $this->presentPosts(
                    app(SidebarData::class)->popular((int) ($data['limit'] ?? 5))
                ),
            ],
        ]);
    }

    /**
     * Editable navigation locations exposed in the admin menu builder.
     */
    protected function registerNavLocations(): void
    {
        foreach (['primary', 'secondary', 'footer_support', 'footer_policy'] as $location) {
            NavMenu::make($location, fn () => [
                'label' => __('frontend.nav_'.$location),
                'description' => __('frontend.nav_'.$location.'_description'),
            ]);
        }
    }

    /**
     * Content sources the menu builder can pull store items from.
     */
    protected function registerMenuBoxes(): void
    {
        MenuBox::make('product-categories', CategoryMenuSource::class, fn () => [
            'label' => __('frontend.menu_box_categories'),
            'icon' => 'folder-tree',
            'field' => 'name',
            'priority' => 30,
        ]);

        MenuBox::make('products', ProductMenuSource::class, fn () => [
            'label' => __('frontend.menu_box_products'),
            'icon' => 'shopping-bag',
            'field' => 'name',
            'priority' => 40,
        ]);
    }

    /**
     * Register the page templates the homepage builder can assign to a page,
     * mapping each template to the containers its blocks are placed in.
     */
    protected function registerPageTemplates(): void
    {
        PageTemplate::make('landing', fn () => [
            'label' => __('frontend.page_template_landing'),
            'blocks' => [
                'content' => __('frontend.page_container_content'),
            ],
        ]);
    }

    /**
     * Register the blocks available to the page templates, with
     * the frontend component and data resolver used to render each block.
     */
    protected function registerPageBlocks(): void
    {
        PageBlock::make('hero', fn () => [
            'label' => __('frontend.page_block_hero'),
            'view' => 'frontend.components.blocks.hero',
            'component' => 'Blocks/Hero',
        ]);

        PageBlock::make('posts', fn () => [
            'label' => __('frontend.page_block_posts'),
            'view' => 'frontend.components.blocks.posts',
            'component' => 'Blocks/Posts',
            'data' => fn (PageBlockModel $block, array $data): array => [
                'posts' => $this->presentPosts($this->postsForBlock($data)),
            ],
        ]);

        PageBlock::make('promo_codes', fn () => [
            'label' => __('frontend.page_block_promo_codes'),
            'view' => 'frontend.components.blocks.promo-codes',
            'component' => 'Blocks/PromoCodes',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'coupons' => $this->promoCoupons((int) ($data['limit'] ?? 4)),
            ],
        ]);

        PageBlock::make('flash_sale', fn () => [
            'label' => __('frontend.page_block_flash_sale'),
            'view' => 'frontend.components.blocks.flash-sale',
            'component' => 'Blocks/FlashSale',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'products' => ProductPresenter::collection($this->saleProducts((int) ($data['limit'] ?? 8))),
                'ends_at' => theme_setting('flash_sale_ends_at') ?: now()->endOfDay()->toIso8601String(),
            ],
        ]);

        PageBlock::make('featured_categories', fn () => [
            'label' => __('frontend.page_block_featured_categories'),
            'view' => 'frontend.components.blocks.featured-categories',
            'component' => 'Blocks/FeaturedCategories',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'categories' => array_slice(CategoryPresenter::tree(), 0, max(1, (int) ($data['limit'] ?? 8))),
            ],
        ]);

        PageBlock::make('product_showcase', fn () => [
            'label' => __('frontend.page_block_product_showcase'),
            'view' => 'frontend.components.blocks.product-showcase',
            'component' => 'Blocks/ProductShowcase',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'collections' => $this->productShowcase(max(1, (int) ($data['limit'] ?? 4))),
            ],
        ]);

        PageBlock::make('brands', fn () => [
            'label' => __('frontend.page_block_brands'),
            'view' => 'frontend.components.blocks.brands',
            'component' => 'Blocks/Brands',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'brands' => $this->brands(),
            ],
        ]);

        PageBlock::make('promo_banners', fn () => [
            'label' => __('frontend.page_block_promo_banners'),
            'view' => 'frontend.components.blocks.promo-banners',
            'component' => 'Blocks/PromoBanners',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'banners' => [
                    [
                        'title' => ThemeCopy::get('banner_primary_title'),
                        'subtitle' => ThemeCopy::get('banner_primary_subtitle'),
                        'url' => (string) theme_setting('banner_primary_url', home_url('collections/all')),
                        'image' => ThemeMedia::asset('banners/banner-1.svg'),
                    ],
                    [
                        'title' => ThemeCopy::get('banner_secondary_title'),
                        'subtitle' => ThemeCopy::get('banner_secondary_subtitle'),
                        'url' => (string) theme_setting('banner_secondary_url', home_url('collections/all')),
                        'image' => ThemeMedia::asset('banners/banner-2.svg'),
                    ],
                ],
            ],
        ]);

        PageBlock::make('news', fn () => [
            'label' => __('frontend.page_block_news'),
            'view' => 'frontend.components.blocks.news',
            'component' => 'Blocks/News',
            'translatable' => ['title', 'description'],
            'data' => fn (PageBlockModel $block, array $data): array => [
                'posts' => $this->presentPosts($this->postsForBlock($data)),
            ],
        ]);

        PageBlock::make('features', fn () => [
            'label' => __('frontend.page_block_features'),
            'view' => 'frontend.components.blocks.features',
            'component' => 'Blocks/Features',
            'translatable' => ['title', 'description'],
        ]);
    }

    /**
     * @param  Collection<int, Post>  $posts
     * @return array<int, array<string, mixed>>
     */
    protected function presentPosts(Collection $posts): array
    {
        return $posts
            ->map(fn (Post $post) => PostPresenter::post($post))
            ->values()
            ->all();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return Collection<int, Post>
     */
    protected function postsForBlock(array $data): Collection
    {
        $limit = (int) ($data['limit'] ?? 6);

        return Post::query()
            ->published()
            ->with(['translations', 'categories.translations', 'author'])
            ->latest()
            ->limit(max(1, $limit))
            ->get();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function promoCoupons(int $limit): array
    {
        return Coupon::query()
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->orderBy('expires_at')
            ->orderBy('code')
            ->limit(max(1, $limit))
            ->get()
            ->map(fn (Coupon $coupon) => [
                'id' => $coupon->getKey(),
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => (int) $coupon->value,
                'free_shipping' => (bool) $coupon->free_shipping,
                'min_subtotal' => $coupon->min_subtotal !== null ? (int) $coupon->min_subtotal : null,
                'min_subtotal_formatted' => $coupon->min_subtotal !== null ? Price::format((int) $coupon->min_subtotal) : null,
                'max_discount' => $coupon->max_discount !== null ? (int) $coupon->max_discount : null,
                'max_discount_formatted' => $coupon->max_discount !== null ? Price::format((int) $coupon->max_discount) : null,
                'expires_at' => $coupon->expires_at?->toIso8601String(),
                'expires_label' => $coupon->expires_at?->format('d/m/Y'),
            ])
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, Product>
     */
    protected function saleProducts(int $limit): Collection
    {
        return Product::query()
            ->published()
            ->with(['translations', 'variants', 'categories.translations'])
            ->whereHas('variants', fn ($query) => $query
                ->where('is_active', true)
                ->whereNotNull('compare_at_price')
                ->whereColumn('compare_at_price', '>', 'price'))
            ->latest()
            ->limit(max(1, $limit))
            ->get();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function productShowcase(int $limit): array
    {
        $categories = Category::query()
            ->with('translations')
            ->whereNull('parent_id')
            ->orderBy('position')
            ->orderBy('created_at')
            ->limit($limit)
            ->get();

        $collections = [];

        foreach ($categories as $category) {
            $products = $category->products()
                ->published()
                ->with(['translations', 'variants', 'categories.translations'])
                ->latest()
                ->limit(6)
                ->get();

            if ($products->isEmpty()) {
                continue;
            }

            $collections[] = [
                'category' => CategoryPresenter::card($category),
                'products' => ProductPresenter::collection($products),
            ];
        }

        return $collections;
    }

    /**
     * @return array<int, array{name: string, slug: string, logo: string}>
     */
    protected function brands(): array
    {
        return collect(app(CatalogQuery::class)->brands())
            ->map(function (string $brand) {
                $slug = Str::slug($brand);
                $logo = is_file(public_path("images/electro-mart/brands/{$slug}.svg"))
                    ? ThemeMedia::asset("brands/{$slug}.svg")
                    : ThemeMedia::asset('brands/placeholder.svg');

                return ['name' => $brand, 'slug' => $slug, 'logo' => $logo];
            })
            ->values()
            ->all();
    }

    /**
     * Register the theme settings the customizer exposes.
     */
    protected function registerThemeSettings(): void
    {
        $settings = [
            'home_page' => ['type' => 'string', 'default' => null],
            'announcement' => ['type' => 'string', 'default' => __('frontend.announcement_default')],
            'hotline' => ['type' => 'string', 'default' => '1900 6750'],
            'hotline_hours' => ['type' => 'string', 'default' => '8:00 - 20:00'],
            'support_phone' => ['type' => 'string', 'default' => '1900 9999'],
            'warranty_phone' => ['type' => 'string', 'default' => '1900 8888'],
            'email' => ['type' => 'string', 'default' => 'support@electromart.test'],
            'address' => ['type' => 'string', 'default' => __('frontend.address_default')],
            'tax_code' => ['type' => 'string', 'default' => '0123456789'],
            'hero_image' => ['type' => 'string', 'default' => null],
            'hero_eyebrow' => ['type' => 'string', 'default' => __('frontend.hero_eyebrow_default')],
            'hero_title' => ['type' => 'string', 'default' => __('frontend.hero_title_default')],
            'hero_subtitle' => ['type' => 'string', 'default' => __('frontend.hero_subtitle_default')],
            'hero_cta_label' => ['type' => 'string', 'default' => __('frontend.hero_cta_default')],
            'hero_cta_url' => ['type' => 'string', 'default' => '/collections/all'],
            'flash_sale_ends_at' => ['type' => 'string', 'default' => null],
            'banner_primary_title' => ['type' => 'string', 'default' => __('frontend.banner_primary_default_title')],
            'banner_primary_subtitle' => ['type' => 'string', 'default' => __('frontend.banner_primary_default_subtitle')],
            'banner_primary_url' => ['type' => 'string', 'default' => '/collections/all'],
            'banner_secondary_title' => ['type' => 'string', 'default' => __('frontend.banner_secondary_default_title')],
            'banner_secondary_subtitle' => ['type' => 'string', 'default' => __('frontend.banner_secondary_default_subtitle')],
            'banner_secondary_url' => ['type' => 'string', 'default' => '/collections/all'],
            'footer_about' => ['type' => 'string', 'default' => __('frontend.footer_about_default')],
            'footer_note' => ['type' => 'string', 'default' => __('frontend.footer_note_default')],
            'newsletter_title' => ['type' => 'string', 'default' => __('frontend.newsletter_title_default')],
            'newsletter_description' => ['type' => 'string', 'default' => __('frontend.newsletter_description_default')],
            'social_facebook' => ['type' => 'string', 'default' => 'https://www.facebook.com/'],
            'social_youtube' => ['type' => 'string', 'default' => 'https://www.youtube.com/'],
            'social_tiktok' => ['type' => 'string', 'default' => 'https://www.tiktok.com/'],
            'social_instagram' => ['type' => 'string', 'default' => 'https://www.instagram.com/'],
            'social_zalo' => ['type' => 'string', 'default' => 'https://zalo.me/'],
            'chat_zalo_url' => ['type' => 'string', 'default' => 'https://zalo.me/'],
            'chat_messenger_url' => ['type' => 'string', 'default' => 'https://m.me/'],
        ];

        foreach ($settings as $key => $definition) {
            ThemeSetting::make($key)
                ->label(__('frontend.customize_'.$key))
                ->type($definition['type'])
                ->default($definition['default'])
                ->add();
        }

        $languages = LocalizedUrl::languages();
        $additionalLocales = array_values(array_filter(
            array_keys($languages),
            fn ($code) => (string) $code !== LocalizedUrl::defaultLocale()
        ));

        foreach (ThemeCopy::KEYS as $key => $fallbackKey) {
            $default = __('frontend.'.$fallbackKey);

            foreach ($additionalLocales as $locale) {
                $localeKey = ThemeCopy::key($key, $locale);

                ThemeSetting::make($localeKey)
                    ->label(__('frontend.customize_'.$key).' ('.($languages[$locale] ?? strtoupper($locale)).')')
                    ->type('string')
                    ->default($default)
                    ->add();
            }
        }
    }

    /**
     * Register the customizer panels of the public site.
     */
    protected function registerCustomizePanels(): void
    {
        Customize::register(function (CustomizeBuilder $customize): void {
            $customize->addSection('home_page_settings', [
                'title' => __('admin.customize.home_page'),
                'priority' => 1,
            ]);

            $customize->addControl(new CustomizeControl('home_page', [
                'label' => __('admin.customize.home_page'),
                'section' => 'home_page_settings',
                'settings' => 'home_page',
                'type' => 'homepage',
                'is_theme' => true,
            ]));

            $customize->addSection('widgets', [
                'title' => __('admin.customize.widgets_title'),
                'priority' => 3,
            ]);

            $customize->addControl(new CustomizeControl('widgets', [
                'label' => __('admin.customize.widgets_title'),
                'section' => 'widgets',
                'settings' => 'widgets',
                'type' => 'widgets',
                'is_theme' => true,
            ]));

            $sections = [
                'store_contact' => [
                    'title' => __('frontend.customize_store_contact'),
                    'priority' => 10,
                    'controls' => [
                        'announcement' => 'text',
                        'hotline' => 'text',
                        'hotline_hours' => 'text',
                        'support_phone' => 'text',
                        'warranty_phone' => 'text',
                        'email' => 'text',
                        'address' => 'text',
                        'tax_code' => 'text',
                    ],
                ],
                'store_hero' => [
                    'title' => __('frontend.customize_store_hero'),
                    'priority' => 12,
                    'controls' => [
                        'hero_image' => 'image',
                        'hero_eyebrow' => 'text',
                        'hero_title' => 'text',
                        'hero_subtitle' => 'textarea',
                        'hero_cta_label' => 'text',
                        'hero_cta_url' => 'text',
                    ],
                ],
                'store_promotions' => [
                    'title' => __('frontend.customize_store_promotions'),
                    'priority' => 14,
                    'controls' => [
                        'flash_sale_ends_at' => 'text',
                        'banner_primary_title' => 'text',
                        'banner_primary_subtitle' => 'text',
                        'banner_primary_url' => 'text',
                        'banner_secondary_title' => 'text',
                        'banner_secondary_subtitle' => 'text',
                        'banner_secondary_url' => 'text',
                    ],
                ],
                'store_footer' => [
                    'title' => __('frontend.customize_store_footer'),
                    'priority' => 16,
                    'controls' => [
                        'footer_about' => 'textarea',
                        'footer_note' => 'text',
                        'newsletter_title' => 'text',
                        'newsletter_description' => 'textarea',
                        'social_facebook' => 'text',
                        'social_youtube' => 'text',
                        'social_tiktok' => 'text',
                        'social_instagram' => 'text',
                        'social_zalo' => 'text',
                        'chat_zalo_url' => 'text',
                        'chat_messenger_url' => 'text',
                    ],
                ],
            ];

            $languages = LocalizedUrl::languages();
            $additionalLocales = array_values(array_filter(
                array_keys($languages),
                fn ($code) => (string) $code !== LocalizedUrl::defaultLocale()
            ));

            foreach ($sections as $sectionKey => $section) {
                $customize->addSection($sectionKey, [
                    'title' => $section['title'],
                    'priority' => $section['priority'],
                ]);

                foreach ($section['controls'] as $controlKey => $type) {
                    $customize->addControl(new CustomizeControl($controlKey, [
                        'label' => __('frontend.customize_'.$controlKey),
                        'section' => $sectionKey,
                        'settings' => $controlKey,
                        'type' => $type,
                        'is_theme' => true,
                    ]));

                    if (! isset(ThemeCopy::KEYS[$controlKey])) {
                        continue;
                    }

                    foreach ($additionalLocales as $locale) {
                        $localeKey = ThemeCopy::key($controlKey, $locale);
                        $languageName = $languages[$locale] ?? strtoupper($locale);

                        $customize->addControl(new CustomizeControl($localeKey, [
                            'label' => __('frontend.customize_'.$controlKey).' ('.$languageName.')',
                            'section' => $sectionKey,
                            'settings' => $localeKey,
                            'type' => $type,
                            'is_theme' => true,
                        ]));
                    }
                }
            }
        });
    }

    /**
     * Share the storefront shell data with every public layout render,
     * including error pages resolved outside FrontendController.
     */
    protected function registerViewComposer(): void
    {
        view()->composer(['frontend.layout', 'errors.404', 'auth::layouts.*', 'auth::auth.*'], function ($view): void {
            $data = $view->getData();

            if (! isset($data['siteName'])) {
                $view->with('siteName', app(BrandData::class)->name());
            }

            if (! isset($data['siteLogo'])) {
                $view->with('siteLogo', app(BrandData::class)->logoUrl());
            }

            if (! isset($data['messages'])) {
                $view->with('messages', trans('frontend'));
            }

            if (! isset($data['navMenu']) || ! isset($data['secondaryNav'])) {
                $navigation = app(NavigationData::class);
                $view->with('navMenu', $navigation->menu('primary'));
                $view->with('secondaryNav', $navigation->menu('secondary'));
                $view->with('footerSupportNav', $navigation->menu('footer_support'));
                $view->with('footerPolicyNav', $navigation->menu('footer_policy'));
            }

            if (! isset($data['cart'])) {
                $view->with('cart', app(CartManager::class)->summary());
            }

            if (! isset($data['flash'])) {
                $view->with('flash', [
                    'success' => session('success'),
                    'error' => session('error'),
                    'warning' => session('warning'),
                ]);
            }

            if (! isset($data['sidebarWidgets'])) {
                $view->with('sidebarWidgets', []);
            }
        });
    }
}
