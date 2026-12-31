<?php

namespace Tests\Feature\Storefront;

use Digbly\Core\Facades\Setting;
use Digbly\Core\Models\Menus\Menu;
use Digbly\Core\Models\Pages\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Ecommerce\Models\Product;
use Tests\TestCase;

class LocaleNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Setting::set('sitename', 'Electro Mart');
        Setting::set('language', 'en');
        Setting::set('multiple_language', 'prefix');
    }

    protected function makePage(
        string $enSlug,
        string $viSlug,
        string $enTitle = 'FAQ',
        string $viTitle = 'Câu hỏi thường gặp',
    ): Page {
        $page = Page::query()->create(['status' => 'published']);
        $page->translations()->create([
            'locale' => 'en',
            'title' => $enTitle,
            'slug' => $enSlug,
            'content' => '<p>English body</p>',
        ]);
        $page->translations()->create([
            'locale' => 'vi',
            'title' => $viTitle,
            'slug' => $viSlug,
            'content' => '<p>Vietnamese body</p>',
        ]);

        return $page;
    }

    protected function makeMenuLink(string $location, string $link, string $enLabel, string $viLabel): void
    {
        $menu = Menu::query()->create(['name' => ucfirst($location)]);
        $item = $menu->items()->create([
            'box_key' => 'custom',
            'link' => $link,
            'display_order' => 0,
            'is_home' => false,
        ]);
        $item->translations()->create(['locale' => 'en', 'label' => $enLabel]);
        $item->translations()->create(['locale' => 'vi', 'label' => $viLabel]);

        $locations = (array) Setting::get('nav_location', []);
        $locations[$location] = $menu->getKey();
        Setting::set('nav_location', $locations);
    }

    public function test_faq_page_resolves_instead_of_being_captured_as_a_locale(): void
    {
        $this->makePage('faq', 'faq-vi');

        $this->get('/faq')
            ->assertOk()
            ->assertViewIs('frontend.pages.page')
            ->assertSee('FAQ')
            ->assertSee('English body', false)
            ->assertDontSee('Vietnamese body', false);

        $this->get('/vi/faq-vi')
            ->assertOk()
            ->assertViewIs('frontend.pages.page')
            ->assertSee('Câu hỏi thường gặp')
            ->assertSee('Vietnamese body', false);

        $this->get('/faq-vi')
            ->assertRedirect(home_url('faq-vi', 'vi'));

        $this->get('/vi/faq')
            ->assertRedirect(home_url('faq-vi', 'vi'));
    }

    public function test_vietnamese_menu_links_and_language_switcher_preserve_locale_and_slugs(): void
    {
        $this->makePage('faq', 'faq-vi');
        $this->makePage('about', 'about-vi', 'About us', 'Giới thiệu');
        $this->makeMenuLink('footer_support', '/faq', 'FAQ', 'Câu hỏi thường gặp');
        $this->makeMenuLink('primary', '/about', 'About', 'Giới thiệu');

        $this->get('/vi')
            ->assertOk()
            ->assertSee('/vi/about-vi', false)
            ->assertViewHas('navMenu', function (array $items): bool {
                return collect($items)->contains(fn (array $item): bool => ($item['url'] ?? null) === '/vi/about-vi');
            })
            ->assertViewHas('footerSupportNav', function (array $items): bool {
                return collect($items)->contains(fn (array $item): bool => ($item['url'] ?? null) === '/vi/faq-vi');
            });

        $this->get('/faq')
            ->assertOk()
            ->assertSee('hreflang="en"', false)
            ->assertSee('hreflang="vi"', false)
            ->assertSee(url('/vi/faq-vi'), false)
            ->assertSee('hreflang="x-default"', false);

        $this->get('/vi/faq-vi')
            ->assertOk()
            ->assertSee('hreflang="en"', false)
            ->assertSee(url('/faq'), false);
    }

    public function test_duplicate_locale_and_localized_slug_urls_redirect_to_canonical_urls(): void
    {
        $this->makePage('about', 'about-vi', 'About us', 'Giới thiệu');

        $product = Product::query()->create([
            'status' => Product::STATUS_PUBLISHED,
            'options' => [],
            'images' => [],
        ]);
        $product->translations()->create(['locale' => 'en', 'name' => 'English TV', 'slug' => 'english-tv']);
        $product->translations()->create(['locale' => 'vi', 'name' => 'Tivi tiếng Việt', 'slug' => 'tivi-tieng-viet']);

        $this->get('/en')->assertRedirect(url('/'));
        $this->get('/en/about')->assertRedirect(url('/about'));
        $this->get('/en/about-vi')->assertRedirect(url('/vi/about-vi'));
        $this->get('/en/about?tab=specs')->assertRedirect(url('/about').'?tab=specs');

        $this->get('/about-vi')->assertRedirect(url('/vi/about-vi'));
        $this->get('/vi/about')->assertRedirect(url('/vi/about-vi'));
        $this->get('/vi/about-vi')->assertOk()->assertSee('Giới thiệu');

        $this->get('/products/tivi-tieng-viet')->assertRedirect(url('/vi/products/tivi-tieng-viet'));
        $this->get('/vi/products/english-tv')->assertRedirect(url('/vi/products/tivi-tieng-viet'));
        $this->get('/vi/products/tivi-tieng-viet')->assertOk()->assertSee('Tivi tiếng Việt');

        $this->get('/xx/about')->assertStatus(301)->assertRedirect(url('/about'));
    }

    public function test_auth_screens_are_themed_localized_and_available_under_the_locale_prefix(): void
    {
        $pages = [
            '/login' => 'Sign in — Electro Mart',
            '/vi/login' => 'Đăng nhập — Electro Mart',
            '/register' => 'Create an account — Electro Mart',
            '/vi/register' => 'Tạo tài khoản — Electro Mart',
            '/forgot-password' => 'Reset your password — Electro Mart',
            '/vi/forgot-password' => 'Đặt lại mật khẩu — Electro Mart',
        ];

        foreach ($pages as $url => $title) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<title>'.$title.'</title>', false)
                ->assertSee('Electro Mart')
                ->assertDontSee('Laravel')
                ->assertDontSee('Digbly');
        }

        $this->get('/vi/login')
            ->assertSee('<html lang="vi">', false)
            ->assertSee('Địa chỉ email')
            ->assertSee('Mật khẩu')
            ->assertSee('action="'.url('/vi/login').'"', false)
            ->assertSee(url('/vi/login'), false);

        $this->get('/vi/login')
            ->assertSee('hreflang="en"', false)
            ->assertSee(url('/login'), false);
    }
}
