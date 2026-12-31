<?php

namespace Tests\Feature\Storefront;

use Digbly\Core\Auth\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Ecommerce\Support\Currency;
use Tests\TestCase;

class DemoSeedSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->artisan('electro-mart:seed')->assertSuccessful();
    }

    public function test_seeded_storefront_pages_render_in_english_and_vietnamese(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('frontend.pages.home')
            ->assertSee('Electro Mart')
            ->assertSee('EGA15')
            ->assertSee('Flash sale')
            ->assertSee('Sony');

        $this->get('/vi')
            ->assertOk()
            ->assertViewIs('frontend.pages.home');

        $this->assertSame('USD', Currency::base());

        $this->get('/collections/all')
            ->assertOk()
            ->assertViewIs('frontend.pages.catalog')
            ->assertSee('Sony');

        $this->get('/vi/collections/all')
            ->assertOk()
            ->assertViewIs('frontend.pages.catalog');

        $this->get('/products/google-tivi-sony-4k-43-inch-kd-43x77l')
            ->assertOk()
            ->assertViewIs('frontend.pages.product')
            ->assertSee('$771.60');

        $this->get('/collections/tvs-sound')
            ->assertOk()
            ->assertViewIs('frontend.pages.catalog');

        $this->get('/search?q=tivi')
            ->assertOk()
            ->assertViewIs('frontend.pages.search');

        $this->get('/cart')
            ->assertOk()
            ->assertViewIs('frontend.pages.cart');

        $this->get('/categories/news')
            ->assertOk()
            ->assertViewIs('frontend.pages.category');

        $this->get('/about')
            ->assertOk()
            ->assertViewIs('frontend.pages.page');

        $this->get('/installment')
            ->assertOk()
            ->assertViewIs('frontend.pages.page');

        $home = $this->get('/')->assertOk()->assertSee('All rights reserved.');
        $this->assertSame(1, substr_count($home->getContent(), 'All rights reserved.'));
        $this->assertStringNotContainsString('Electro Mart. &copy;', $home->getContent());

        $this->get('/vi')
            ->assertOk()
            ->assertSee('Tất cả các quyền được bảo lưu.')
            ->assertDontSee('All rights reserved.');

        $this->get('/posts/how-to-choose-a-tv')
            ->assertOk()
            ->assertSee('How to choose the right TV')
            ->assertSee('Pick the right screen size')
            ->assertSee('Electro Mart Editorial Team')
            ->assertDontSee('Test User')
            ->assertDontSee('Common causes');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('support@electromart.vn')
            ->assertDontSee('support@electromart.test');

        $data = json_decode((string) file_get_contents(database_path('data/electro-mart/store.json')), true);

        foreach ($data['products'] as $product) {
            foreach ($product['images'] as $image) {
                $this->assertStringEndsWith('.svg', $image);
            }
        }
    }

    public function test_seeded_menus_resolve_category_urls(): void
    {
        $response = $this->get('/')->assertOk();

        $response->assertViewHas('navMenu', function (array $items): bool {
            return count($items) > 0
                && collect($items)->contains(fn (array $item) => is_string($item['url'] ?? null) && str_contains($item['url'], '/collections/'));
        });
    }

    public function test_admin_customizer_and_menu_builder_expose_storefront_settings(): void
    {
        $admin = User::factory()->create(['is_super_admin' => true]);

        $this->actingAs($admin, 'web')
            ->get('/admin/customize')
            ->assertOk()
            ->assertSee('Store contact &amp; announcement', false)
            ->assertSee('Homepage hero')
            ->assertSee('Footer &amp; social links', false);

        $this->actingAs($admin, 'web')
            ->get('/admin/menus')
            ->assertOk()
            ->assertSee('Primary category menu');

        $this->actingAs($admin, 'web')
            ->get('/admin/ecommerce/settings')
            ->assertOk()
            ->assertSee('ecommerce_base_currency', false);
    }
}
