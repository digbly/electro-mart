<?php

namespace Database\Seeders;

use App\Support\MenuSources\CategoryMenuSource;
use Digbly\Core\Auth\Models\User;
use Digbly\Core\Blog\Enums\PostStatus;
use Digbly\Core\Blog\Models\Category as BlogCategory;
use Digbly\Core\Blog\Models\Post;
use Digbly\Core\Enums\PageStatus;
use Digbly\Core\Facades\Setting;
use Digbly\Core\Models\MediaItem;
use Digbly\Core\Models\Menus\Menu;
use Digbly\Core\Models\Menus\MenuItem;
use Digbly\Core\Models\Pages\Page;
use Digbly\Core\Models\Pages\PageBlock;
use Digbly\Core\Models\Pages\PageTranslation;
use Digbly\Core\Models\Setting as SettingModel;
use Digbly\Core\Models\SettingTranslation;
use Illuminate\Database\Seeder;
use Modules\Ecommerce\Models\Category;
use Modules\Ecommerce\Models\CategoryTranslation;
use Modules\Ecommerce\Models\Coupon;
use Modules\Ecommerce\Models\PaymentMethod;
use Modules\Ecommerce\Models\Product;
use Modules\Ecommerce\Models\ProductTranslation;
use Modules\Ecommerce\Models\ShippingRate;
use Modules\Ecommerce\Models\ShippingZone;
use Modules\Ecommerce\Models\Variant;
use Nwidart\Modules\Facades\Module;
use Throwable;

class ElectroMartDemoSeeder extends Seeder
{
    /**
     * Seeded product categories keyed by their English slug.
     *
     * @var array<string, Category>
     */
    protected array $categories = [];

    public function run(): void
    {
        Module::find('Ecommerce')?->enable();

        $this->seedSettings();
        $this->seedThemeSettings();
        $this->seedCategories();
        $this->seedProducts();
        $this->seedCoupons();
        $this->seedPaymentMethods();
        $this->seedShipping();
        $this->seedBlog();
        $this->seedPages();
        $this->seedHomePage();
        $this->seedMenus();

        Setting::locale('en');
    }

    protected function seedSettings(): void
    {
        Setting::set('sitename', 'Electro Mart');
        Setting::set('multiple_language', 'prefix');
        Setting::set('language', 'en');
        Setting::set('ecommerce_base_currency', 'VND');

        $this->translatedSetting('en', 'title', 'Electro Mart');
        $this->translatedSetting('en', 'description', 'Shop TVs, audio, fridges, laundry, air care, kitchen appliances, mobile gadgets and personal care products at Electro Mart.');

        $this->translatedSetting('vi', 'title', 'Electro Mart');
        $this->translatedSetting('vi', 'description', 'Mua sắm Tivi, âm thanh, tủ lạnh, máy giặt, điện máy gia dụng và thiết bị công nghệ chính hãng tại Electro Mart.');

        Setting::set('logo', $this->mediaId('logo.svg', 'Electro Mart logo', 'Electro Mart'));
    }

    protected function translatedSetting(string $locale, string $key, string $value): void
    {
        Setting::locale($locale)->set($key, $value);

        $setting = SettingModel::query()->where('code', $key)->first();

        if (! $setting) {
            return;
        }

        SettingTranslation::query()->updateOrCreate(
            ['setting_id' => $setting->getKey(), 'locale' => $locale],
            ['lang_value' => $value],
        );
    }

    protected function seedThemeSettings(): void
    {
        $settings = [
            'hero_image' => '/images/electro-mart/hero.svg',
            'hero_eyebrow' => 'Welcome to Electro Mart',
            'hero_title' => 'Smart appliances for a modern home',
            'hero_subtitle' => 'Genuine TVs, speakers, fridges, laundry and kitchen appliances with fast delivery and 0% installment.',
            'hero_cta_label' => 'Shop all deals',
            'hero_cta_url' => '/collections/all?sale=1',
            'flash_sale_ends_at' => now()->addDays(3)->setTime(23, 59, 0)->toIso8601String(),
            'announcement' => 'Free shipping on orders from 500,000₫ — 0% installment available',
            'hotline' => '1900 6750',
            'hotline_hours' => '8:00 - 20:00',
            'support_phone' => '1900 9999',
            'warranty_phone' => '1900 8888',
            'email' => 'support@electromart.test',
            'address' => '70 Lu Gia Street, District 11, Ho Chi Minh City',
            'tax_code' => '0123456789',
            'banner_primary_title' => 'TV & Sound deals',
            'banner_primary_subtitle' => 'Save up to 30% on selected TVs, soundbars and karaoke speakers.',
            'banner_primary_url' => '/collections/all?sale=1',
            'banner_secondary_title' => 'Kitchen & Cooling offers',
            'banner_secondary_subtitle' => 'Inverter fridges, washing machines and air conditioners at great prices.',
            'banner_secondary_url' => '/collections/all?sale=1',
            'footer_about' => 'Electro Mart is a trusted electrical appliances store offering genuine products, competitive prices, fast delivery and dedicated customer support.',
            'footer_note' => '© 2026 Electro Mart. All rights reserved.',
            'newsletter_title' => 'Get the best deals first',
            'newsletter_description' => 'Sign up for weekly promotions, new arrivals and appliance buying tips.',
            'social_facebook' => 'https://www.facebook.com/electromart',
            'social_youtube' => 'https://www.youtube.com/@electromart',
            'social_tiktok' => 'https://www.tiktok.com/@electromart',
            'social_instagram' => 'https://www.instagram.com/electromart',
            'social_zalo' => 'https://zalo.me/electromart',
            'chat_zalo_url' => 'https://zalo.me/electromart',
            'chat_messenger_url' => 'https://m.me/electromart',
        ];

        foreach ($settings as $key => $value) {
            theme_setting()->set($key, $value);
        }
    }

    protected function seedCategories(): void
    {
        $this->categories = [];

        $this->categories['tvs-sound'] = $this->category('tvs-sound', [
            'en' => ['name' => 'TVs, Audio & Karaoke', 'description' => 'Smart TVs, soundbars, karaoke speakers and home audio.'],
            'vi' => ['name' => 'Tivi, Loa, Âm thanh', 'description' => 'Tivi thông minh, loa thanh, loa karaoke và âm thanh gia đình.'],
        ], null, 0);

        $this->categories['refrigeration'] = $this->category('refrigeration', [
            'en' => ['name' => 'Refrigeration', 'description' => 'Inverter fridges, freezers and coolers for every kitchen.'],
            'vi' => ['name' => 'Tủ lạnh, Tủ đông, Tủ mát', 'description' => 'Tủ lạnh inverter, tủ đông và tủ mát cho mọi gian bếp.'],
        ], null, 1);

        $this->categories['laundry'] = $this->category('laundry', [
            'en' => ['name' => 'Laundry', 'description' => 'Washing machines and dryers with inverter technology.'],
            'vi' => ['name' => 'Máy giặt, Máy sấy', 'description' => 'Máy giặt và máy sấy ứng dụng công nghệ inverter.'],
        ], null, 2);

        $this->categories['air-care'] = $this->category('air-care', [
            'en' => ['name' => 'Air Conditioning & Fans', 'description' => 'Inverter air conditioners, air coolers and fans.'],
            'vi' => ['name' => 'Máy lạnh, Quạt điều hoà', 'description' => 'Máy lạnh inverter, quạt điều hoà và quạt làm mát.'],
        ], null, 3);

        $this->categories['kitchen'] = $this->category('kitchen', [
            'en' => ['name' => 'Kitchen Appliances', 'description' => 'Microwaves, rice cookers and essential kitchen helpers.'],
            'vi' => ['name' => 'Đồ dùng nhà bếp', 'description' => 'Lò vi sóng, nồi cơm điện và đồ dùng nhà bếp thiết yếu.'],
        ], null, 4);

        $this->categories['home-living'] = $this->category('home-living', [
            'en' => ['name' => 'Home & Living', 'description' => 'Vacuum cleaners, water purifiers and home comfort products.'],
            'vi' => ['name' => 'Gia dụng gia đình', 'description' => 'Máy hút bụi, máy lọc nước và thiết bị tiện ích gia đình.'],
        ], null, 5);

        $this->categories['mobile-gadgets'] = $this->category('mobile-gadgets', [
            'en' => ['name' => 'Mobile & Gadgets', 'description' => 'Smartphones, tablets and mobile accessories.'],
            'vi' => ['name' => 'Thiết bị di động', 'description' => 'Điện thoại thông minh, máy tính bảng và phụ kiện di động.'],
        ], null, 6);

        $this->categories['health-beauty'] = $this->category('health-beauty', [
            'en' => ['name' => 'Health & Beauty', 'description' => 'Hair dryers, shavers and personal care appliances.'],
            'vi' => ['name' => 'Gia dụng sức khoẻ', 'description' => 'Máy sấy tóc, máy cạo râu và thiết bị chăm sóc cá nhân.'],
        ], null, 7);

        $this->categories['tvs'] = $this->category('tvs', [
            'en' => ['name' => 'TVs', 'description' => 'Smart TVs and 4K LED, QLED televisions.'],
            'vi' => ['name' => 'Tivi', 'description' => 'Tivi thông minh, tivi LED 4K và QLED.'],
        ], $this->categories['tvs-sound']->getKey(), 0);

        $this->categories['speakers'] = $this->category('speakers', [
            'en' => ['name' => 'Speakers', 'description' => 'Bluetooth speakers and computer speakers.'],
            'vi' => ['name' => 'Loa', 'description' => 'Loa Bluetooth và loa vi tính.'],
        ], $this->categories['tvs-sound']->getKey(), 1);

        $this->categories['karaoke'] = $this->category('karaoke', [
            'en' => ['name' => 'Karaoke', 'description' => 'Portable karaoke speakers and trolley speakers.'],
            'vi' => ['name' => 'Karaoke', 'description' => 'Loa karaoke xách tay và loa kéo karaoke.'],
        ], $this->categories['tvs-sound']->getKey(), 2);

        $this->categories['fridges'] = $this->category('fridges', [
            'en' => ['name' => 'Fridges', 'description' => 'Inverter refrigerators, side-by-side and multi-door models.'],
            'vi' => ['name' => 'Tủ lạnh', 'description' => 'Tủ lạnh inverter, tủ lạnh side by side và nhiều cửa.'],
        ], $this->categories['refrigeration']->getKey(), 0);

        $this->categories['cookers'] = $this->category('cookers', [
            'en' => ['name' => 'Cookers', 'description' => 'Rice cookers and electric cooking appliances.'],
            'vi' => ['name' => 'Nồi cơm điện', 'description' => 'Nồi cơm điện và thiết bị nấu nướng điện.'],
        ], $this->categories['kitchen']->getKey(), 0);
    }

    /**
     * @param  array<string, array{name: string, description?: string}>  $translations
     */
    protected function category(string $slug, array $translations, ?string $parentId, int $position): Category
    {
        $existing = CategoryTranslation::query()
            ->where('locale', 'en')
            ->where('slug', $slug)
            ->first();

        $category = $existing ? Category::query()->find($existing->category_id) : null;

        if (! $category) {
            $category = Category::query()->create([
                'parent_id' => $parentId,
                'position' => $position,
            ]);
        } else {
            $category->update([
                'parent_id' => $parentId,
                'position' => $position,
            ]);
        }

        foreach ($translations as $locale => $data) {
            CategoryTranslation::query()->updateOrCreate(
                ['category_id' => $category->getKey(), 'locale' => $locale],
                [
                    'name' => $data['name'],
                    'slug' => $locale === 'en' ? $slug : $slug.'-'.$locale,
                    'description' => $data['description'] ?? null,
                ],
            );
        }

        return $category;
    }

    protected function seedProducts(): void
    {
        $products = [
            // TVs
            [
                'slug' => 'google-tivi-sony-4k-43-inch-kd-43x77l',
                'brand' => 'Sony',
                'cats' => ['tvs-sound', 'tvs'],
                'price' => 19_290_000,
                'compare' => 22_870_000,
                'stock' => 18,
                'rating' => [4.8, 32],
                'en' => [
                    'name' => 'Google Tivi Sony 4K 43 inch KD-43X77L',
                    'description' => '43-inch 4K Google TV with Sony X-Reality PRO picture processing, Dolby Audio and built-in Chromecast.',
                ],
                'vi' => [
                    'name' => 'Google Tivi Sony 4K 43 inch KD-43X77L',
                    'description' => 'Tivi Google TV 4K 43 inch với bộ xử lý hình ảnh X-Reality PRO, Dolby Audio và Chromecast tích hợp.',
                ],
            ],
            [
                'slug' => 'google-tivi-qled-tcl-4k-tcl69b',
                'brand' => 'TCL',
                'cats' => ['tvs-sound', 'tvs'],
                'price' => 14_990_000,
                'compare' => 17_490_000,
                'stock' => 12,
                'rating' => [4.7, 24],
                'en' => [
                    'name' => 'Google Tivi QLED TCL 4K TCL69B',
                    'description' => 'QLED 4K Google TV with HDR10+, Dolby Vision and a slim bezel-less design for immersive entertainment.',
                ],
                'vi' => [
                    'name' => 'Google Tivi QLED TCL 4K TCL69B',
                    'description' => 'Tivi Google QLED 4K hỗ trợ HDR10+, Dolby Vision với thiết kế viền mỏng mang lại trải nghiệm giải trí sống động.',
                ],
            ],
            [
                'slug' => 'android-tivi-aqua-43-inch',
                'brand' => 'Aqua',
                'cats' => ['tvs-sound', 'tvs'],
                'price' => 7_690_000,
                'compare' => 9_190_000,
                'stock' => 20,
                'rating' => [4.5, 18],
                'en' => [
                    'name' => 'Android Tivi Aqua 43 inch',
                    'description' => 'Affordable 43-inch Android TV with Full HD display, Google Play Store and voice remote.',
                ],
                'vi' => [
                    'name' => 'Android Tivi Aqua 43 inch',
                    'description' => 'Tivi Android 43 inch Full HD với Google Play Store và điều khiển bằng giọng nói, giá hợp lý.',
                ],
            ],
            [
                'slug' => 'google-tivi-led-hisense-4k-a6500k',
                'brand' => 'Hisense',
                'cats' => ['tvs-sound', 'tvs'],
                'price' => 11_990_000,
                'compare' => 13_990_000,
                'stock' => 9,
                'rating' => [4.6, 15],
                'en' => [
                    'name' => 'Google Tivi LED Hisense 4K A6500K',
                    'description' => '4K UHD LED Google TV with Dolby Vision, Dolby Atmos and game mode for smooth gaming.',
                ],
                'vi' => [
                    'name' => 'Google Tivi LED Hisense 4K A6500K',
                    'description' => 'Tivi Google LED 4K UHD hỗ trợ Dolby Vision, Dolby Atmos và chế độ game mượt mà.',
                ],
            ],
            [
                'slug' => 'google-tivi-tcl-4k-p635',
                'brand' => 'TCL',
                'cats' => ['tvs-sound', 'tvs'],
                'price' => 9_490_000,
                'compare' => 11_490_000,
                'stock' => 0,
                'rating' => [4.5, 22],
                'en' => [
                    'name' => 'Google Tivi TCL 4K P635',
                    'description' => '4K HDR Google TV with micro-dimming, Dolby Audio and a fast Google TV interface.',
                ],
                'vi' => [
                    'name' => 'Google Tivi TCL 4K P635',
                    'description' => 'Tivi Google 4K HDR với công nghệ micro-dimming, Dolby Audio và giao diện Google TV mượt mà.',
                ],
            ],

            // Speakers & karaoke
            [
                'slug' => 'loa-karaoke-xach-tay-sumico-bella-42',
                'brand' => 'Sumico',
                'cats' => ['tvs-sound', 'karaoke'],
                'price' => 6_290_000,
                'compare' => 7_490_000,
                'stock' => 14,
                'rating' => [4.6, 21],
                'options' => $this->colorOptions(
                    ['black', 'red'],
                    ['Black', 'Red'],
                    ['Đen', 'Đỏ'],
                ),
                'variants' => [
                    ['options' => ['color' => 'black'], 'price' => 6_290_000, 'compare' => 7_490_000, 'stock' => 8, 'position' => 0, 'suffix' => 'BLK'],
                    ['options' => ['color' => 'red'], 'price' => 6_290_000, 'compare' => 7_490_000, 'stock' => 6, 'position' => 1, 'suffix' => 'RED'],
                ],
                'en' => [
                    'name' => 'Sumico BELLA 42 Portable Karaoke Speaker',
                    'description' => 'Portable 100W karaoke speaker with Bluetooth, wireless microphone, USB port and long-lasting battery.',
                ],
                'vi' => [
                    'name' => 'Loa karaoke xách tay Sumico BELLA 42',
                    'description' => 'Loa karaoke xách tay công suất 100W, Bluetooth, micro không dây, cổng USB và pin bền bỉ.',
                ],
            ],
            [
                'slug' => 'loa-keo-karaoke-birici-nb-6889-1200w',
                'brand' => 'Birici',
                'cats' => ['tvs-sound', 'karaoke'],
                'price' => 8_990_000,
                'compare' => null,
                'stock' => 7,
                'rating' => [4.7, 11],
                'en' => [
                    'name' => 'Birici NB-6889 1200W Karaoke Trolley Speaker',
                    'description' => 'Powerful 1200W karaoke trolley speaker with dual wireless microphones, RGB light and sturdy wheels.',
                ],
                'vi' => [
                    'name' => 'Loa kéo karaoke Birici NB-6889 1200W',
                    'description' => 'Loa kéo karaoke công suất 1200W, hai micro không dây, đèn LED RGB và bánh xe chắc chắn.',
                ],
            ],
            [
                'slug' => 'loa-keo-nanomax-pro-9500-3600w',
                'brand' => 'Nanomax',
                'cats' => ['tvs-sound', 'karaoke'],
                'price' => 15_900_000,
                'compare' => 17_900_000,
                'stock' => 0,
                'rating' => [4.8, 9],
                'en' => [
                    'name' => 'Nanomax Pro-9500 3600W Karaoke Trolley Speaker',
                    'description' => 'Professional 3600W karaoke speaker system with dual woofers, digital display and wireless microphones.',
                ],
                'vi' => [
                    'name' => 'Loa kéo Nanomax Pro-9500 3600W',
                    'description' => 'Loa kéo karaoke chuyên nghiệp công suất 3600W, hai loa bass, màn hình số và micro không dây.',
                ],
            ],
            [
                'slug' => 'loa-bluetooth-jbl-charge-5',
                'brand' => 'JBL',
                'cats' => ['tvs-sound', 'speakers'],
                'price' => 3_490_000,
                'compare' => 4_290_000,
                'stock' => 26,
                'rating' => [4.9, 45],
                'options' => $this->colorOptions(
                    ['black', 'blue', 'red'],
                    ['Black', 'Blue', 'Red'],
                    ['Đen', 'Xanh dương', 'Đỏ'],
                ),
                'variants' => [
                    ['options' => ['color' => 'black'], 'price' => 3_490_000, 'compare' => 4_290_000, 'stock' => 10, 'position' => 0, 'suffix' => 'BLK'],
                    ['options' => ['color' => 'blue'], 'price' => 3_490_000, 'compare' => 4_290_000, 'stock' => 8, 'position' => 1, 'suffix' => 'BLU'],
                    ['options' => ['color' => 'red'], 'price' => 3_590_000, 'compare' => 4_290_000, 'stock' => 8, 'position' => 2, 'suffix' => 'RED'],
                ],
                'en' => [
                    'name' => 'JBL Charge 5 Bluetooth Speaker',
                    'description' => 'Waterproof portable Bluetooth speaker with JBL Pro Sound, 20-hour battery and built-in power bank.',
                ],
                'vi' => [
                    'name' => 'Loa Bluetooth JBL Charge 5',
                    'description' => 'Loa Bluetooth di động chống nước với JBL Pro Sound, pin 20 giờ và sạc dự phòng tích hợp.',
                ],
            ],
            [
                'slug' => 'loa-vi-tinh-bluetooth-enkor-s2880',
                'brand' => 'Enkor',
                'cats' => ['tvs-sound', 'speakers'],
                'price' => 1_290_000,
                'compare' => 1_590_000,
                'stock' => 40,
                'rating' => [4.4, 12],
                'en' => [
                    'name' => 'Enkor S2880 Bluetooth Computer Speaker',
                    'description' => 'Compact 2.1 computer speaker with Bluetooth, USB and AUX input, rich bass and LED volume control.',
                ],
                'vi' => [
                    'name' => 'Loa vi tính Bluetooth Enkor S2880',
                    'description' => 'Loa vi tính 2.1 nhỏ gọn với Bluetooth, cổng USB, AUX, âm bass mạnh mẽ và núm chỉnh âm lượng LED.',
                ],
            ],

            // Fridges
            [
                'slug' => 'tu-lanh-toshiba-inverter-180-lit',
                'brand' => 'Toshiba',
                'cats' => ['refrigeration', 'fridges'],
                'price' => 7_990_000,
                'compare' => 9_490_000,
                'stock' => 10,
                'rating' => [4.6, 17],
                'en' => [
                    'name' => 'Toshiba Inverter 180L Fridge',
                    'description' => '180-litre inverter refrigerator with Origin Fresh cooling, energy saving and a compact two-door design.',
                ],
                'vi' => [
                    'name' => 'Tủ lạnh Toshiba Inverter 180 lít',
                    'description' => 'Tủ lạnh inverter 180 lít với công nghệ Origin Fresh, tiết kiệm điện và thiết kế hai cánh gọn gàng.',
                ],
            ],
            [
                'slug' => 'tu-lanh-samsung-inverter-583-lit-side-by-side',
                'brand' => 'Samsung',
                'cats' => ['refrigeration', 'fridges'],
                'price' => 24_990_000,
                'compare' => 29_990_000,
                'stock' => 5,
                'rating' => [4.8, 8],
                'en' => [
                    'name' => 'Samsung Inverter 583L Side By Side Fridge',
                    'description' => 'Spacious 583-litre side-by-side fridge with Digital Inverter, SpaceMax interior and a water dispenser.',
                ],
                'vi' => [
                    'name' => 'Tủ lạnh Samsung Inverter 583 lít Side By Side',
                    'description' => 'Tủ lạnh Side By Side 583 lít với Digital Inverter, công nghệ SpaceMax và ngăn lấy nước tiện lợi.',
                ],
            ],
            [
                'slug' => 'tu-lanh-panasonic-inverter-234-lit',
                'brand' => 'Panasonic',
                'cats' => ['refrigeration', 'fridges'],
                'price' => 10_490_000,
                'compare' => null,
                'stock' => 11,
                'rating' => [4.7, 19],
                'en' => [
                    'name' => 'Panasonic Inverter 234L Fridge',
                    'description' => '234-litre inverter fridge with Ag Clean deodorising, Prime Fresh freezing and quiet operation.',
                ],
                'vi' => [
                    'name' => 'Tủ lạnh Panasonic Inverter 234 lít',
                    'description' => 'Tủ lạnh inverter 234 lít với khử mùi Ag Clean, cấp đông mềm Prime Fresh và vận hành êm ái.',
                ],
            ],
            [
                'slug' => 'tu-lanh-sharp-inverter-181-lit',
                'brand' => 'Sharp',
                'cats' => ['refrigeration', 'fridges'],
                'price' => 6_990_000,
                'compare' => 8_290_000,
                'stock' => 13,
                'rating' => [4.5, 14],
                'en' => [
                    'name' => 'Sharp Inverter 181L Fridge',
                    'description' => '181-litre inverter fridge with Plasmacluster Ion technology, energy-efficient cooling and a sleek finish.',
                ],
                'vi' => [
                    'name' => 'Tủ lạnh Sharp Inverter 181 lít',
                    'description' => 'Tủ lạnh inverter 181 lít với công nghệ Plasmacluster Ion, làm lạnh tiết kiệm điện và kiểu dáng sang trọng.',
                ],
            ],
            [
                'slug' => 'tu-lanh-aqua-inverter-550-lit',
                'brand' => 'Aqua',
                'cats' => ['refrigeration', 'fridges'],
                'price' => 14_490_000,
                'compare' => null,
                'stock' => 6,
                'rating' => [4.5, 10],
                'en' => [
                    'name' => 'Aqua Inverter 550L Fridge',
                    'description' => '550-litre multi-door inverter fridge with Inverter inverter compressor, door cooling and a large fresh zone.',
                ],
                'vi' => [
                    'name' => 'Tủ lạnh Aqua Inverter 550 lít',
                    'description' => 'Tủ lạnh inverter 550 lít nhiều cửa với máy nén inverter, làm mát cánh cửa và ngăn tươi rộng rãi.',
                ],
            ],

            // Laundry
            [
                'slug' => 'may-giat-aqua-inverter-10-kg',
                'brand' => 'Aqua',
                'cats' => ['laundry'],
                'price' => 8_990_000,
                'compare' => 10_490_000,
                'stock' => 9,
                'rating' => [4.6, 23],
                'en' => [
                    'name' => 'Aqua Inverter 10kg Washing Machine',
                    'description' => '10kg top-load inverter washing machine with AI smart washing, quick wash and a durable stainless drum.',
                ],
                'vi' => [
                    'name' => 'Máy giặt Aqua Inverter 10 kg',
                    'description' => 'Máy giặt cửa trên inverter 10 kg với AI thông minh, giặt nhanh và lồng thép không gỉ bền bỉ.',
                ],
            ],
            [
                'slug' => 'may-giat-lg-inverter-9-kg',
                'brand' => 'LG',
                'cats' => ['laundry'],
                'price' => 11_490_000,
                'compare' => null,
                'stock' => 8,
                'rating' => [4.8, 27],
                'en' => [
                    'name' => 'LG Inverter 9kg Washing Machine',
                    'description' => '9kg front-load inverter washing machine with AI DD fabric care, Steam and a quiet direct-drive motor.',
                ],
                'vi' => [
                    'name' => 'Máy giặt LG Inverter 9 kg',
                    'description' => 'Máy giặt cửa trước inverter 9 kg với AI DD bảo vệ vải, Steam và động cơ trực tiếp êm ái.',
                ],
            ],
            [
                'slug' => 'may-giat-electrolux-inverter-10-kg',
                'brand' => 'Electrolux',
                'cats' => ['laundry'],
                'price' => 13_990_000,
                'compare' => 15_990_000,
                'stock' => 5,
                'rating' => [4.7, 9],
                'en' => [
                    'name' => 'Electrolux Inverter 10kg Washing Machine',
                    'description' => '10kg front-load inverter washing machine with SensorWash, EcoInverter motor and a time-saver program.',
                ],
                'vi' => [
                    'name' => 'Máy giặt Electrolux Inverter 10 kg',
                    'description' => 'Máy giặt cửa trước inverter 10 kg với SensorWash, động cơ EcoInverter và chương trình tiết kiệm thời gian.',
                ],
            ],

            // Air care
            [
                'slug' => 'may-lanh-panasonic-inverter-1-5-hp',
                'brand' => 'Panasonic',
                'cats' => ['air-care'],
                'price' => 12_990_000,
                'compare' => 14_990_000,
                'stock' => 12,
                'rating' => [4.7, 20],
                'en' => [
                    'name' => 'Panasonic Inverter 1.5 HP Air Conditioner',
                    'description' => 'Energy-saving 1.5 HP inverter air conditioner with nanoe-X air purification and quiet cooling.',
                ],
                'vi' => [
                    'name' => 'Máy lạnh Panasonic Inverter 1.5 HP',
                    'description' => 'Máy lạnh inverter 1.5 HP tiết kiệm điện với công nghệ lọc khí nanoe-X và làm lạnh êm ái.',
                ],
            ],
            [
                'slug' => 'quat-dieu-hoa-sunhouse',
                'brand' => 'Sunhouse',
                'cats' => ['air-care'],
                'price' => 2_990_000,
                'compare' => 3_690_000,
                'stock' => 30,
                'rating' => [4.4, 11],
                'en' => [
                    'name' => 'Sunhouse Air Cooler',
                    'description' => 'Portable evaporative air cooler with 3-in-1 cooling, humidifying and air purifying, plus a 20-litre tank.',
                ],
                'vi' => [
                    'name' => 'Quạt điều hoà Sunhouse',
                    'description' => 'Quạt điều hoà di động 3 trong 1 làm mát, tạo ẩm và lọc khí, bình nước 20 lít.',
                ],
            ],
            [
                'slug' => 'may-lanh-casper-inverter-1-hp',
                'brand' => 'Casper',
                'cats' => ['air-care'],
                'price' => 6_490_000,
                'compare' => null,
                'stock' => 15,
                'rating' => [4.5, 13],
                'en' => [
                    'name' => 'Casper Inverter 1 HP Air Conditioner',
                    'description' => 'Compact 1 HP inverter air conditioner with UV sterilisation, fast cooling and low noise operation.',
                ],
                'vi' => [
                    'name' => 'Máy lạnh Casper Inverter 1 HP',
                    'description' => 'Máy lạnh inverter 1 HP nhỏ gọn với khử khuẩn UV, làm lạnh nhanh và vận hành ít tiếng ồn.',
                ],
            ],

            // Kitchen
            [
                'slug' => 'lo-vi-song-sharp',
                'brand' => 'Sharp',
                'cats' => ['kitchen'],
                'price' => 2_290_000,
                'compare' => 2_790_000,
                'stock' => 18,
                'rating' => [4.6, 21],
                'en' => [
                    'name' => 'Sharp Microwave Oven',
                    'description' => '23-litre microwave oven with 10 power levels, grill function and easy-clean interior.',
                ],
                'vi' => [
                    'name' => 'Lò vi sóng Sharp',
                    'description' => 'Lò vi sóng 23 lít với 10 mức công suất, chức năng nướng và khoang lò dễ vệ sinh.',
                ],
            ],
            [
                'slug' => 'noi-com-dien-tu-toshiba',
                'brand' => 'Toshiba',
                'cats' => ['kitchen', 'cookers'],
                'price' => 1_590_000,
                'compare' => 1_990_000,
                'stock' => 22,
                'rating' => [4.7, 30],
                'en' => [
                    'name' => 'Toshiba Electric Rice Cooker',
                    'description' => '1.8-litre digital rice cooker with fuzzy logic, 12 cooking programs and a keep-warm timer.',
                ],
                'vi' => [
                    'name' => 'Nồi cơm điện tử Toshiba',
                    'description' => 'Nồi cơm điện tử 1.8 lít với công nghệ fuzzy logic, 12 chương trình nấu và hẹn giờ giữ ấm.',
                ],
            ],

            // Home & living
            [
                'slug' => 'may-hut-bui-electrolux-cam-tay',
                'brand' => 'Electrolux',
                'cats' => ['home-living'],
                'price' => 4_290_000,
                'compare' => 4_990_000,
                'stock' => 10,
                'rating' => [4.5, 16],
                'en' => [
                    'name' => 'Electrolux Cordless Handheld Vacuum Cleaner',
                    'description' => 'Lightweight cordless vacuum cleaner with strong suction, washable filter and up to 45 minutes of runtime.',
                ],
                'vi' => [
                    'name' => 'Máy hút bụi Electrolux cầm tay',
                    'description' => 'Máy hút bụi không dây nhẹ nhàng, lực hút mạnh, lọc rửa được và thời gian sử dụng tới 45 phút.',
                ],
            ],
            [
                'slug' => 'may-loc-nuoc-aqua-9-loi',
                'brand' => 'Aqua',
                'cats' => ['home-living'],
                'price' => 5_490_000,
                'compare' => null,
                'stock' => 8,
                'rating' => [4.4, 7],
                'en' => [
                    'name' => 'Aqua 9-Stage Water Purifier',
                    'description' => '9-stage RO water purifier with mineral cartridge, hot and cold water and a compact under-sink design.',
                ],
                'vi' => [
                    'name' => 'Máy lọc nước Aqua 9 lõi',
                    'description' => 'Máy lọc nước RO 9 lõi với lõi khoáng, nước nóng lạnh và thiết kế gọn gàng dưới bồn rửa.',
                ],
            ],

            // Mobile & gadgets
            [
                'slug' => 'dien-thoai-samsung-galaxy-a56',
                'brand' => 'Samsung',
                'cats' => ['mobile-gadgets'],
                'price' => 8_490_000,
                'compare' => 9_490_000,
                'stock' => 25,
                'rating' => [4.7, 34],
                'en' => [
                    'name' => 'Samsung Galaxy A56 Smartphone',
                    'description' => '5G smartphone with a 6.7-inch Super AMOLED display, 50MP OIS camera, long battery life and 4 years of updates.',
                ],
                'vi' => [
                    'name' => 'Điện thoại Samsung Galaxy A56',
                    'description' => 'Điện thoại 5G với màn hình Super AMOLED 6.7 inch, camera 50MP chống rung OIS, pin bền bỉ và 4 năm cập nhật.',
                ],
            ],
            [
                'slug' => 'may-tinh-bang-samsung-galaxy-tab-a9-plus',
                'brand' => 'Samsung',
                'cats' => ['mobile-gadgets'],
                'price' => 6_490_000,
                'compare' => 7_490_000,
                'stock' => 12,
                'rating' => [4.6, 12],
                'en' => [
                    'name' => 'Samsung Galaxy Tab A9+ Tablet',
                    'description' => '11-inch tablet with a 90Hz display, quad speakers, 64GB storage and expandable microSD slot.',
                ],
                'vi' => [
                    'name' => 'Máy tính bảng Samsung Galaxy Tab A9+',
                    'description' => 'Máy tính bảng 11 inch màn hình 90Hz, bốn loa, bộ nhớ 64GB và khe thẻ microSD mở rộng.',
                ],
            ],

            // Health & beauty
            [
                'slug' => 'may-say-toc-panasonic',
                'brand' => 'Panasonic',
                'cats' => ['health-beauty'],
                'price' => 890_000,
                'compare' => 1_090_000,
                'stock' => 35,
                'rating' => [4.6, 22],
                'en' => [
                    'name' => 'Panasonic Hair Dryer',
                    'description' => 'Compact 1600W hair dryer with 3 heat settings, cool shot and a lightweight ergonomic handle.',
                ],
                'vi' => [
                    'name' => 'Máy sấy tóc Panasonic',
                    'description' => 'Máy sấy tóc 1600W nhỏ gọn với 3 mức nhiệt, chức năng làm mát và tay cầm nhẹ dễ sử dụng.',
                ],
            ],
            [
                'slug' => 'may-cao-rau-panasonic-es-ll21',
                'brand' => 'Panasonic',
                'cats' => ['health-beauty'],
                'price' => 1_290_000,
                'compare' => 1_590_000,
                'stock' => 19,
                'rating' => [4.5, 15],
                'en' => [
                    'name' => 'Panasonic ES-LL21 Electric Shaver',
                    'description' => 'Wet and dry electric shaver with 3 blades, flexible head and a 50-minute runtime on a full charge.',
                ],
                'vi' => [
                    'name' => 'Máy cạo râu Panasonic ES-LL21',
                    'description' => 'Máy cạo râu khô và ướt với 3 lưỡi cắt, đầu linh hoạt và thời lượng pin 50 phút.',
                ],
            ],
        ];

        foreach ($products as $data) {
            $product = $this->seedProduct($data);

            $categoryIds = collect($data['cats'])
                ->filter(fn (string $slug): bool => isset($this->categories[$slug]))
                ->map(fn (string $slug): string => $this->categories[$slug]->getKey())
                ->values()
                ->all();

            if ($categoryIds !== []) {
                $product->categories()->syncWithoutDetaching($categoryIds);
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function colorOptions(array $values, array $en, array $vi): array
    {
        return [
            [
                'name' => 'color',
                'values' => $values,
                'translations' => [
                    'en' => ['name' => 'Color', 'values' => $en],
                    'vi' => ['name' => 'Màu sắc', 'values' => $vi],
                ],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedProduct(array $data): Product
    {
        $slug = $data['slug'];
        $existing = ProductTranslation::query()
            ->where('locale', 'en')
            ->where('slug', $slug)
            ->first();

        $product = $existing ? Product::query()->find($existing->product_id) : null;
        $product ??= new Product;

        $product->status = Product::STATUS_PUBLISHED;
        $product->brand = $data['brand'];
        $product->options = $data['options'] ?? [];
        $product->rating_avg = $data['rating'][0];
        $product->rating_count = $data['rating'][1];
        $product->publish_at = null;
        $product->images = [
            $this->mediaId(
                "products/{$slug}.svg",
                "Electro Mart product {$slug}",
                $data['en']['name'],
            ),
        ];
        $product->save();

        foreach (['en', 'vi'] as $locale) {
            $translation = $data[$locale];

            ProductTranslation::query()->updateOrCreate(
                ['product_id' => $product->getKey(), 'locale' => $locale],
                [
                    'name' => $translation['name'],
                    'slug' => $locale === 'en' ? $slug : $slug.'-'.$locale,
                    'description' => $translation['description'],
                    'meta_title' => $translation['name'],
                    'meta_description' => $translation['description'],
                    'content' => $this->productContent(
                        $translation['name'],
                        $translation['description'],
                        $locale === 'vi',
                    ),
                ],
            );
        }

        if (! empty($data['variants'])) {
            foreach ($data['variants'] as $variant) {
                $this->variant(
                    $product,
                    'EM-'.strtoupper($slug).'-'.$variant['suffix'],
                    $variant['options'],
                    (int) $variant['price'],
                    $variant['compare'] !== null ? (int) $variant['compare'] : null,
                    (int) $variant['stock'],
                    (int) $variant['position'],
                );
            }
        } else {
            $this->variant(
                $product,
                'EM-'.strtoupper($slug),
                [],
                (int) $data['price'],
                $data['compare'] !== null ? (int) $data['compare'] : null,
                (int) $data['stock'],
                0,
            );
        }

        return $product;
    }

    /**
     * @param  array<string, string>  $options
     */
    protected function variant(
        Product $product,
        string $sku,
        array $options,
        int $price,
        ?int $compareAtPrice,
        int $stock,
        int $position,
    ): Variant {
        return Variant::query()->updateOrCreate(
            ['sku' => $sku],
            [
                'product_id' => $product->getKey(),
                'options' => $options,
                'price' => $price,
                'compare_at_price' => $compareAtPrice,
                'stock' => $stock,
                'is_active' => true,
                'position' => $position,
            ],
        );
    }

    protected function productContent(string $name, string $description, bool $vietnamese = false): string
    {
        if ($vietnamese) {
            return implode("\n", [
                '<p>'.$description.'</p>',
                '<h2>Đặc điểm nổi bật</h2>',
                '<ul>',
                '<li>Sản phẩm chính hãng '.$name.', bảo hành theo tiêu chuẩn nhà sản xuất.</li>',
                '<li>Thiết kế hiện đại, vận hành tiết kiệm điện và thân thiện với gia đình.</li>',
                '<li>Giao hàng nhanh trên toàn quốc, hỗ trợ lắp đặt và hướng dẫn sử dụng.</li>',
                '</ul>',
                '<h2>Dịch vụ tại Electro Mart</h2>',
                '<p>Miễn phí giao hàng cho đơn từ 500.000₫, trả góp 0% qua thẻ tín dụng và hỗ trợ đổi trả trong 30 ngày nếu lỗi kỹ thuật từ nhà sản xuất.</p>',
            ]);
        }

        return implode("\n", [
            '<p>'.$description.'</p>',
            '<h2>Key features</h2>',
            '<ul>',
            '<li>Genuine '.$name.' covered by the manufacturer warranty.</li>',
            '<li>Modern design with energy-efficient operation for everyday family use.</li>',
            '<li>Fast nationwide delivery with installation guidance and setup support.</li>',
            '</ul>',
            '<h2>Electro Mart service</h2>',
            '<p>Free standard delivery on orders from 500,000₫, 0% installment with eligible cards and a 30-day return policy for manufacturer defects.</p>',
        ]);
    }

    protected function seedCoupons(): void
    {
        $expires = now()->addDays(30);

        $coupons = [
            [
                'code' => 'EGA15',
                'type' => Coupon::TYPE_PERCENT,
                'value' => 15,
                'min_subtotal' => 500_000,
                'max_discount' => 5_000_000,
                'free_shipping' => false,
            ],
            [
                'code' => 'EGA30',
                'type' => Coupon::TYPE_PERCENT,
                'value' => 30,
                'min_subtotal' => 1_500_000,
                'max_discount' => 10_000_000,
                'free_shipping' => false,
            ],
            [
                'code' => 'EGA50',
                'type' => Coupon::TYPE_PERCENT,
                'value' => 50,
                'min_subtotal' => 10_000_000,
                'max_discount' => 20_000_000,
                'free_shipping' => false,
            ],
            [
                'code' => 'FSHIP',
                'type' => Coupon::TYPE_FIXED,
                'value' => 0,
                'min_subtotal' => 200_000,
                'max_discount' => null,
                'free_shipping' => true,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::query()->updateOrCreate(
                ['code' => $coupon['code']],
                [
                    'type' => $coupon['type'],
                    'value' => $coupon['value'],
                    'min_subtotal' => $coupon['min_subtotal'],
                    'max_discount' => $coupon['max_discount'],
                    'free_shipping' => $coupon['free_shipping'],
                    'usage_limit' => null,
                    'per_user_limit' => null,
                    'starts_at' => null,
                    'expires_at' => $expires,
                    'is_active' => true,
                ],
            );
        }
    }

    protected function seedPaymentMethods(): void
    {
        $this->paymentMethod('cod', [
            'en' => ['name' => 'Cash on delivery', 'instructions' => 'Pay in cash when your order is delivered.'],
            'vi' => ['name' => 'Thanh toán khi nhận hàng', 'instructions' => 'Thanh toán bằng tiền mặt khi nhận hàng.'],
        ], 0);

        $this->paymentMethod('bank_transfer', [
            'en' => [
                'name' => 'Bank transfer',
                'instructions' => 'Transfer to account 000000 and include your order number as the payment reference.',
            ],
            'vi' => [
                'name' => 'Chuyển khoản ngân hàng',
                'instructions' => 'Chuyển khoản tới tài khoản 000000 và ghi mã đơn hàng trong nội dung chuyển khoản.',
            ],
        ], 1);
    }

    /**
     * @param  array<string, array{name: string, instructions?: string|null}>  $translations
     */
    protected function paymentMethod(string $driver, array $translations, int $position): PaymentMethod
    {
        $method = PaymentMethod::query()->where('driver', $driver)->first();

        if (! $method) {
            $method = PaymentMethod::query()->create([
                'driver' => $driver,
                'config' => [],
                'is_active' => true,
                'position' => $position,
            ]);
        } else {
            $method->update([
                'is_active' => true,
                'position' => $position,
            ]);
        }

        foreach ($translations as $locale => $data) {
            $method->translations()->updateOrCreate(
                ['locale' => $locale],
                [
                    'name' => $data['name'],
                    'instructions' => $data['instructions'] ?? null,
                ],
            );
        }

        return $method;
    }

    protected function seedShipping(): void
    {
        $zone = ShippingZone::query()->updateOrCreate(
            ['name' => 'Vietnam'],
            [
                'countries' => ['VN'],
                'regions' => null,
                'is_active' => true,
                'position' => 0,
            ],
        );

        ShippingRate::query()->updateOrCreate(
            ['zone_id' => $zone->getKey(), 'name' => 'Standard delivery'],
            [
                'type' => ShippingRate::TYPE_FLAT,
                'price' => 30_000,
                'min_subtotal' => null,
                'max_subtotal' => null,
                'is_active' => true,
                'position' => 0,
            ],
        );

        ShippingRate::query()->updateOrCreate(
            ['zone_id' => $zone->getKey(), 'name' => 'Free shipping'],
            [
                'type' => ShippingRate::TYPE_FREE,
                'price' => 0,
                'min_subtotal' => 500_000,
                'max_subtotal' => null,
                'is_active' => true,
                'position' => 1,
            ],
        );
    }

    protected function seedBlog(): void
    {
        $categories = [
            'news' => [
                'en' => ['name' => 'News', 'description' => 'Latest promotions and product news from Electro Mart.'],
                'vi' => ['name' => 'Tin tức', 'description' => 'Tin khuyến mãi và sản phẩm mới nhất tại Electro Mart.'],
            ],
            'guides' => [
                'en' => ['name' => 'Buying guides', 'description' => 'Practical guides to choose the right appliances for your home.'],
                'vi' => ['name' => 'Cẩm nang', 'description' => 'Cẩm nang chọn mua thiết bị điện máy phù hợp cho gia đình.'],
            ],
            'tips' => [
                'en' => ['name' => 'Tips', 'description' => 'Troubleshooting tips and tricks for everyday appliance care.'],
                'vi' => ['name' => 'Mẹo hay', 'description' => 'Mẹo xử lý sự cố và chăm sóc đồ điện máy hằng ngày.'],
            ],
        ];

        $categoryModels = [];

        foreach ($categories as $slug => $translations) {
            $existing = BlogCategory::query()
                ->whereHas('translations', fn ($query) => $query->where('locale', 'en')->where('slug', $slug))
                ->first();

            $category = $existing ?? BlogCategory::query()->create(['parent_id' => null, 'is_home' => false]);
            $category->update(['is_home' => false]);

            foreach ($translations as $locale => $data) {
                $category->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'name' => $data['name'],
                        'slug' => $locale === 'en' ? $slug : $slug.'-'.$locale,
                        'description' => $data['description'],
                    ],
                );
            }

            $categoryModels[$slug] = $category;
        }

        $author = User::query()->first();

        if (! $author) {
            $author = User::query()->firstOrCreate(
                ['email' => 'test@example.com'],
                ['name' => 'Test User', 'password' => bcrypt('password')],
            );
        }

        $posts = [
            [
                'slug' => 'fixing-aqua-washing-machine-ea-error',
                'category' => 'tips',
                'views' => 1840,
                'en' => [
                    'title' => 'How to fix Aqua washing machine EA error',
                    'description' => 'The EA error on an Aqua washing machine usually points to a water inlet problem. Here is how to check it step by step.',
                ],
                'vi' => [
                    'title' => 'Cách sửa lỗi EA trên máy giặt Aqua',
                    'description' => 'Lỗi EA trên máy giặt Aqua thường liên quan đến việc cấp nước. Cùng kiểm tra từng bước đơn giản tại nhà.',
                ],
            ],
            [
                'slug' => 'fixing-aqua-washing-machine-u4-error',
                'category' => 'tips',
                'views' => 1320,
                'en' => [
                    'title' => 'Aqua washing machine U4 error: causes and fixes',
                    'description' => 'The U4 error means the door is not closed properly or the door lock sensor has a problem. Learn how to resolve it safely.',
                ],
                'vi' => [
                    'title' => 'Lỗi U4 trên máy giặt Aqua: nguyên nhân và cách khắc phục',
                    'description' => 'Lỗi U4 thường do cửa máy giặt chưa đóng chặt hoặc cảm biến khoá cửa gặp trục trặc. Cùng tìm hiểu cách xử lý an toàn.',
                ],
            ],
            [
                'slug' => 'fixing-casper-air-conditioner-e3-error',
                'category' => 'tips',
                'views' => 980,
                'en' => [
                    'title' => 'Casper air conditioner E3 error explained',
                    'description' => 'An E3 error on a Casper air conditioner can indicate a fan motor or indoor unit fault. Follow these checks before calling a technician.',
                ],
                'vi' => [
                    'title' => 'Lỗi E3 trên máy lạnh Casper và cách xử lý',
                    'description' => 'Lỗi E3 trên máy lạnh Casper có thể liên quan đến quạt dàn lạnh hoặc bo mạch. Thực hiện các bước kiểm tra trước khi gọi thợ.',
                ],
            ],
            [
                'slug' => 'how-to-choose-a-tv',
                'category' => 'guides',
                'views' => 2450,
                'en' => [
                    'title' => 'How to choose the right TV for your living room',
                    'description' => 'Screen size, resolution, panel type and smart features all matter when buying a new TV. Use this guide to pick the best fit.',
                ],
                'vi' => [
                    'title' => 'Cách chọn Tivi phù hợp cho phòng khách',
                    'description' => 'Kích thước màn hình, độ phân giải, loại tấm nền và tính năng thông minh đều quan trọng khi mua Tivi. Tham khảo hướng dẫn sau.',
                ],
            ],
            [
                'slug' => 'karaoke-speaker-buying-guide',
                'category' => 'guides',
                'views' => 1670,
                'en' => [
                    'title' => 'Karaoke speaker buying guide for family gatherings',
                    'description' => 'From portable speakers to 3600W trolley systems, choose a karaoke speaker that matches your room and budget.',
                ],
                'vi' => [
                    'title' => 'Cẩm nang chọn loa karaoke cho gia đình',
                    'description' => 'Từ loa xách tay đến loa kéo 3600W, hãy chọn loa karaoke phù hợp với không gian và ngân sách của gia đình.',
                ],
            ],
            [
                'slug' => 'energy-saving-inverter-fridge-guide',
                'category' => 'news',
                'views' => 2110,
                'en' => [
                    'title' => 'Why an inverter fridge saves energy all year round',
                    'description' => 'Inverter compressors adjust speed to keep food fresh while cutting electricity use. See how to choose the right capacity.',
                ],
                'vi' => [
                    'title' => 'Vì sao tủ lạnh inverter tiết kiệm điện quanh năm',
                    'description' => 'Máy nén inverter điều chỉnh tốc độ linh hoạt giúp bảo quản thực phẩm tươi ngon và tiết kiệm điện. Cùng chọn dung tích phù hợp.',
                ],
            ],
        ];

        foreach ($posts as $data) {
            $slug = $data['slug'];
            $existing = Post::query()
                ->whereHas('translations', fn ($query) => $query->where('locale', 'en')->where('slug', $slug))
                ->first();

            $post = $existing ?? new Post;
            $post->status = PostStatus::Published;
            $post->views = $data['views'];
            $post->user_id = $author->getKey();
            $post->save();

            foreach (['en', 'vi'] as $locale) {
                $translation = $data[$locale];

                $post->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'title' => $translation['title'],
                        'slug' => $locale === 'en' ? $slug : $slug.'-'.$locale,
                        'description' => $translation['description'],
                        'content' => $this->postContent($translation['title'], $translation['description'], $locale === 'vi'),
                    ],
                );
            }

            if (isset($categoryModels[$data['category']])) {
                $post->categories()->syncWithoutDetaching([$categoryModels[$data['category']]->getKey()]);
            }
        }
    }

    protected function postContent(string $title, string $description, bool $vietnamese = false): string
    {
        if ($vietnamese) {
            return implode("\n", [
                '<p>'.$description.'</p>',
                '<h2>Nguyên nhân thường gặp</h2>',
                '<p>Phần lớn sự cố điện máy bắt nguồn từ nguồn điện, nước hoặc thói quen sử dụng chưa phù hợp. Kiểm tra các yếu tố đơn giản trước sẽ giúp bạn tiết kiệm thời gian và chi phí.</p>',
                '<h2>Các bước kiểm tra cơ bản</h2>',
                '<ul>',
                '<li>Đảm bảo nguồn điện ổn định và phích cắm tiếp xúc tốt.</li>',
                '<li>Kiểm tra van nước, ống thoát và vệ sinh bộ lọc định kỳ.</li>',
                '<li>Ghi lại mã lỗi hiển thị để được hỗ trợ nhanh khi cần kỹ thuật viên.</li>',
                '</ul>',
                '<p>Bài viết liên quan đến '.$title.'. Nếu thiết bị vẫn gặp sự cố sau khi kiểm tra, hãy liên hệ hotline Electro Mart để được hỗ trợ kỹ thuật.</p>',
            ]);
        }

        return implode("\n", [
            '<p>'.$description.'</p>',
            '<h2>Common causes</h2>',
            '<p>Most appliance issues come down to power supply, water flow or daily usage habits. Checking the basics first saves time and money before booking a technician.</p>',
            '<h2>Simple checks to try first</h2>',
            '<ul>',
            '<li>Make sure the power supply is stable and the plug is fully connected.</li>',
            '<li>Check water valves, drain hoses and clean filters regularly.</li>',
            '<li>Note the error code shown on the display so support can help faster.</li>',
            '</ul>',
            '<p>This guide covers '.$title.'. If the issue continues after these checks, call the Electro Mart hotline for technical support.</p>',
        ]);
    }

    protected function seedPages(): void
    {
        $pages = [
            'about' => [
                'en' => ['title' => 'About us', 'description' => 'Learn about Electro Mart, our mission and our customer service.'],
                'vi' => ['title' => 'Giới thiệu', 'description' => 'Tìm hiểu về Electro Mart, sứ mệnh và dịch vụ khách hàng của chúng tôi.'],
            ],
            'contact' => [
                'en' => ['title' => 'Contact', 'description' => 'Contact Electro Mart for sales advice, delivery and warranty support.'],
                'vi' => ['title' => 'Liên hệ', 'description' => 'Liên hệ Electro Mart để được tư vấn mua hàng, giao nhận và bảo hành.'],
            ],
            'installment' => [
                'en' => ['title' => '0% installment', 'description' => 'Buy electrical appliances now and pay in interest-free monthly installments.'],
                'vi' => ['title' => 'Trả góp 0%', 'description' => 'Mua sắm điện máy trả góp 0% lãi suất với thủ tục nhanh gọn.'],
            ],
            'repair-booking' => [
                'en' => ['title' => 'Repair booking', 'description' => 'Book a certified technician to inspect and repair your appliances.'],
                'vi' => ['title' => 'Đặt lịch sửa chữa', 'description' => 'Đặt lịch kỹ thuật viên kiểm tra và sửa chữa thiết bị điện máy tại nhà.'],
            ],
            'stores' => [
                'en' => ['title' => 'Store locator', 'description' => 'Find the nearest Electro Mart store in Ho Chi Minh City and across Vietnam.'],
                'vi' => ['title' => 'Hệ thống cửa hàng', 'description' => 'Tìm cửa hàng Electro Mart gần nhất tại TP. Hồ Chí Minh và trên toàn quốc.'],
            ],
            'faq' => [
                'en' => ['title' => 'FAQ', 'description' => 'Answers to common questions about delivery, payment, installment and warranty.'],
                'vi' => ['title' => 'Câu hỏi thường gặp', 'description' => 'Giải đáp các câu hỏi thường gặp về giao hàng, thanh toán, trả góp và bảo hành.'],
            ],
            'return-policy' => [
                'en' => ['title' => 'Return policy', 'description' => 'Our 30-day return and exchange policy for defective products.'],
                'vi' => ['title' => 'Chính sách đổi trả', 'description' => 'Chính sách đổi trả và hoàn tiền trong 30 ngày đối với sản phẩm lỗi.'],
            ],
            'privacy-policy' => [
                'en' => ['title' => 'Privacy policy', 'description' => 'How Electro Mart collects, uses and protects your personal information.'],
                'vi' => ['title' => 'Chính sách bảo mật', 'description' => 'Cách Electro Mart thu thập, sử dụng và bảo vệ thông tin cá nhân của bạn.'],
            ],
            'terms' => [
                'en' => ['title' => 'Terms of service', 'description' => 'Terms and conditions for shopping on the Electro Mart website.'],
                'vi' => ['title' => 'Điều khoản dịch vụ', 'description' => 'Các điều khoản và điều kiện khi mua sắm trên website Electro Mart.'],
            ],
        ];

        foreach ($pages as $slug => $translations) {
            $this->page($slug, $slug.'-vi', null, $translations['en'], $translations['vi']);
        }
    }

    protected function seedHomePage(): void
    {
        $page = $this->page('home', 'trang-chu-vi', 'landing', [
            'title' => 'Home',
            'description' => 'Smart appliances for a modern home.',
        ], [
            'title' => 'Trang chủ',
            'description' => 'Thiết bị điện máy thông minh cho ngôi nhà hiện đại.',
        ]);

        $blocks = [
            [
                'block' => 'hero',
                'label' => ['en' => 'Hero', 'vi' => 'Banner'],
                'data' => [
                    'title' => 'Smart appliances for a modern home',
                    'description' => 'Shop genuine TVs, speakers, fridges, laundry, air care and kitchen appliances with fast delivery and 0% installment.',
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Smart appliances for a modern home',
                        'description' => 'Shop genuine TVs, speakers, fridges, laundry, air care and kitchen appliances with fast delivery and 0% installment.',
                    ],
                    'vi' => [
                        'title' => 'Thiết bị điện máy thông minh cho ngôi nhà hiện đại',
                        'description' => 'Mua sắm Tivi, loa, tủ lạnh, máy giặt, máy lạnh và đồ dùng nhà bếp chính hãng với giao hàng nhanh và trả góp 0%.',
                    ],
                ],
            ],
            [
                'block' => 'features',
                'label' => ['en' => 'Features', 'vi' => 'Điểm nổi bật'],
                'data' => [
                    'title' => 'Why shop with Electro Mart',
                    'description' => 'Genuine products, free delivery from 500,000₫, 0% installment and dedicated warranty support.',
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Why shop with Electro Mart',
                        'description' => 'Genuine products, free delivery from 500,000₫, 0% installment and dedicated warranty support.',
                    ],
                    'vi' => [
                        'title' => 'Vì sao chọn Electro Mart',
                        'description' => 'Sản phẩm chính hãng, miễn phí giao hàng từ 500.000₫, trả góp 0% và hỗ trợ bảo hành tận tâm.',
                    ],
                ],
            ],
            [
                'block' => 'promo_codes',
                'label' => ['en' => 'Promo Codes', 'vi' => 'Mã khuyến mãi'],
                'data' => [
                    'title' => 'Exclusive offers',
                    'description' => 'Apply one of these coupon codes at checkout to save more on your order.',
                    'limit' => 4,
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Exclusive offers',
                        'description' => 'Apply one of these coupon codes at checkout to save more on your order.',
                    ],
                    'vi' => [
                        'title' => 'Ưu đãi sốc',
                        'description' => 'Áp dụng mã giảm giá khi thanh toán để tiết kiệm hơn cho đơn hàng của bạn.',
                    ],
                ],
            ],
            [
                'block' => 'flash_sale',
                'label' => ['en' => 'Flash Sale', 'vi' => 'Khuyến mãi Online'],
                'data' => [
                    'title' => 'Flash sale',
                    'description' => 'Limited-time deals on selected appliances. Grab them before the clock runs out.',
                    'limit' => 8,
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Flash sale',
                        'description' => 'Limited-time deals on selected appliances. Grab them before the clock runs out.',
                    ],
                    'vi' => [
                        'title' => 'Khuyến mãi Online',
                        'description' => 'Ưu đãi có hạn cho các thiết bị điện máy chọn lọc. Nhanh tay chốt đơn trước khi hết giờ.',
                    ],
                ],
            ],
            [
                'block' => 'featured_categories',
                'label' => ['en' => 'Featured Categories', 'vi' => 'Danh mục sản phẩm'],
                'data' => [
                    'title' => 'Shop by category',
                    'description' => 'Browse our main appliance categories and find what your home needs.',
                    'limit' => 8,
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Shop by category',
                        'description' => 'Browse our main appliance categories and find what your home needs.',
                    ],
                    'vi' => [
                        'title' => 'Danh mục sản phẩm',
                        'description' => 'Khám phá các danh mục điện máy chính và chọn sản phẩm phù hợp cho gia đình.',
                    ],
                ],
            ],
            [
                'block' => 'product_showcase',
                'label' => ['en' => 'Product Showcase', 'vi' => 'Gợi ý cho bạn'],
                'data' => [
                    'title' => 'Recommended for you',
                    'description' => 'Popular picks from our top categories.',
                    'limit' => 4,
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Recommended for you',
                        'description' => 'Popular picks from our top categories.',
                    ],
                    'vi' => [
                        'title' => 'Gợi ý cho bạn',
                        'description' => 'Những sản phẩm bán chạy từ các danh mục hàng đầu.',
                    ],
                ],
            ],
            [
                'block' => 'promo_banners',
                'label' => ['en' => 'Promo Banners', 'vi' => 'Banner khuyến mãi'],
                'data' => [
                    'title' => '',
                    'description' => '',
                ],
                'fields' => [
                    'en' => ['title' => '', 'description' => ''],
                    'vi' => ['title' => '', 'description' => ''],
                ],
            ],
            [
                'block' => 'brands',
                'label' => ['en' => 'Brands', 'vi' => 'Nhãn hiệu'],
                'data' => [
                    'title' => 'Trusted brands',
                    'description' => 'Official products from the brands customers trust.',
                ],
                'fields' => [
                    'en' => [
                        'title' => 'Trusted brands',
                        'description' => 'Official products from the brands customers trust.',
                    ],
                    'vi' => [
                        'title' => 'Nhãn hiệu tin dùng',
                        'description' => 'Sản phẩm chính hãng từ những thương hiệu được khách hàng tin chọn.',
                    ],
                ],
            ],
            [
                'block' => 'news',
                'label' => ['en' => 'News', 'vi' => 'Bảng tin khuyến mãi'],
                'data' => [
                    'title' => 'News & buying guides',
                    'description' => 'Appliance tips, repair guides and the latest promotions.',
                    'limit' => 4,
                ],
                'fields' => [
                    'en' => [
                        'title' => 'News & buying guides',
                        'description' => 'Appliance tips, repair guides and the latest promotions.',
                    ],
                    'vi' => [
                        'title' => 'Bảng tin khuyến mãi',
                        'description' => 'Mẹo sử dụng, hướng dẫn sửa chữa và khuyến mãi mới nhất.',
                    ],
                ],
            ],
        ];

        foreach ($blocks as $index => $definition) {
            $block = PageBlock::query()->updateOrCreate(
                ['page_id' => $page->getKey(), 'block' => $definition['block']],
                [
                    'container' => 'content',
                    'display_order' => $index + 1,
                    'data' => $definition['data'],
                ],
            );

            foreach (['en', 'vi'] as $locale) {
                $block->translations()->updateOrCreate(
                    ['locale' => $locale],
                    [
                        'label' => $definition['label'][$locale],
                        'fields' => $definition['fields'][$locale],
                    ],
                );
            }
        }

        theme_setting()->set('home_page', $page->getKey());
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array{title: string, description?: string, content?: string}  $en
     * @param  array{title: string, description?: string, content?: string}  $vi
     */
    protected function page(string $enSlug, string $viSlug, ?string $template, array $attributes, array $viAttributes, ?string $content = null): Page
    {
        $existing = PageTranslation::query()->where('slug', $enSlug)->first();
        $page = $existing ? Page::query()->find($existing->page_id) : null;

        if (! $page) {
            $page = Page::query()->create([
                'status' => PageStatus::Published,
                'template' => $template,
            ]);
        } else {
            $page->update([
                'status' => PageStatus::Published,
                'template' => $template,
            ]);
        }

        $page->translations()->updateOrCreate(
            ['locale' => 'en'],
            [
                'title' => $attributes['title'],
                'slug' => $enSlug,
                'description' => $attributes['description'] ?? null,
                'content' => $attributes['content'] ?? $this->staticPageContent($enSlug, 'en'),
            ],
        );

        $page->translations()->updateOrCreate(
            ['locale' => 'vi'],
            [
                'title' => $viAttributes['title'],
                'slug' => $viSlug,
                'description' => $viAttributes['description'] ?? null,
                'content' => $viAttributes['content'] ?? $this->staticPageContent($enSlug, 'vi'),
            ],
        );

        return $page;
    }

    protected function staticPageContent(string $slug, string $locale): string
    {
        $content = [
            'about' => [
                'en' => '<p>Electro Mart is a modern electrical appliances store serving families across Vietnam. We bring together TVs, audio systems, refrigeration, laundry, air care, kitchen appliances, mobile gadgets and personal care products in one trusted place.</p><h2>Our mission</h2><p>We believe every home deserves reliable, energy-efficient appliances at a fair price. Our team carefully selects genuine products from leading brands and backs every order with attentive advice.</p><ul><li>Genuine products with full manufacturer warranty.</li><li>Fast delivery and installation guidance.</li><li>0% installment and flexible payment options.</li><li>Dedicated customer support before and after purchase.</li></ul><h2>Visit us</h2><p>Our flagship showroom is located at 70 Lu Gia Street, District 11, Ho Chi Minh City. Call our hotline 1900 6750 for product advice.</p>',
                'vi' => '<p>Electro Mart là cửa hàng điện máy hiện đại phục vụ các gia đình trên toàn quốc. Chúng tôi quy tụ Tivi, âm thanh, tủ lạnh, máy giặt, thiết bị làm mát, đồ dùng nhà bếp, thiết bị di động và chăm sóc cá nhân tại một nơi uy tín.</p><h2>Sứ mệnh của chúng tôi</h2><p>Mỗi ngôi nhà đều xứng đáng được sử dụng thiết bị điện máy bền bỉ, tiết kiệm điện với mức giá hợp lý. Đội ngũ Electro Mart tuyển chọn sản phẩm chính hãng từ các thương hiệu hàng đầu và đồng hành cùng khách hàng sau khi mua.</p><ul><li>Sản phẩm chính hãng, bảo hành đầy đủ theo nhà sản xuất.</li><li>Giao hàng nhanh và hỗ trợ lắp đặt, hướng dẫn sử dụng.</li><li>Trả góp 0% và nhiều phương thức thanh toán linh hoạt.</li><li>Chăm sóc khách hàng tận tâm trước và sau khi mua.</li></ul><h2>Ghé thăm chúng tôi</h2><p>Showroom chính đặt tại 70 Lữ Gia, Quận 11, TP. Hồ Chí Minh. Gọi hotline 1900 6750 để được tư vấn sản phẩm.</p>',
            ],
            'contact' => [
                'en' => '<p>Our customer care team is ready to help you choose the right appliance, track an order or arrange warranty service.</p><h2>Contact information</h2><ul><li>Hotline: 1900 6750 (8:00 - 20:00 every day).</li><li>Technical support: 1900 9999.</li><li>Warranty line: 1900 8888.</li><li>Email: support@electromart.test.</li><li>Address: 70 Lu Gia Street, District 11, Ho Chi Minh City.</li></ul><h2>Send a message</h2><p>Use the contact form on this page or reach us through Zalo and Facebook Messenger. We usually reply within 30 minutes during business hours.</p>',
                'vi' => '<p>Đội ngũ chăm sóc khách hàng luôn sẵn sàng tư vấn chọn thiết bị, kiểm tra đơn hàng và hỗ trợ bảo hành.</p><h2>Thông tin liên hệ</h2><ul><li>Hotline: 1900 6750 (8:00 - 20:00 hằng ngày).</li><li>Hỗ trợ kỹ thuật: 1900 9999.</li><li>Bảo hành: 1900 8888.</li><li>Email: support@electromart.test.</li><li>Địa chỉ: 70 Lữ Gia, Quận 11, TP. Hồ Chí Minh.</li></ul><h2>Gửi lời nhắn</h2><p>Bạn có thể để lại thông tin qua biểu mẫu trên trang hoặc liên hệ qua Zalo, Facebook Messenger. Chúng tôi thường phản hồi trong vòng 30 phút trong giờ làm việc.</p>',
            ],
            'installment' => [
                'en' => '<p>Shop now and pay later with 0% interest installment plans at Electro Mart. The process is quick and transparent.</p><h2>How it works</h2><ul><li>Choose an eligible product from 3,000,000₫.</li><li>Select 0% installment at checkout or at the showroom.</li><li>Provide your ID card and eligible credit card.</li><li>Pay in equal monthly installments for 3, 6, 9 or 12 months.</li></ul><h2>Good to know</h2><p>Installment approval depends on your card issuer. Our staff will help you complete the paperwork and confirm the monthly amount before you commit.</p>',
                'vi' => '<p>Mua trước trả sau với gói trả góp 0% lãi suất tại Electro Mart. Thủ tục nhanh gọn và minh bạch.</p><h2>Cách thức</h2><ul><li>Chọn sản phẩm đủ điều kiện từ 3.000.000₫.</li><li>Chọn hình thức trả góp 0% khi thanh toán hoặc tại cửa hàng.</li><li>Cung cấp CCCD và thẻ tín dụng hợp lệ.</li><li>Thanh toán chia đều trong 3, 6, 9 hoặc 12 tháng.</li></ul><h2>Lưu ý</h2><p>Việc duyệt trả góp phụ thuộc vào ngân hàng phát hành thẻ. Nhân viên sẽ hỗ trợ hoàn thiện hồ sơ và xác nhận số tiền mỗi tháng trước khi hoàn tất.</p>',
            ],
            'repair-booking' => [
                'en' => '<p>Book a qualified technician to diagnose and repair your appliance at home. We service TVs, fridges, washing machines, air conditioners and small kitchen appliances.</p><h2>What is included</h2><ul><li>Diagnostic check by an experienced technician.</li><li>Clear quote before any repair work begins.</li><li>Genuine replacement parts where available.</li><li>A 30-day warranty on repair labour.</li></ul><h2>How to book</h2><p>Call 1900 9999 or fill in the booking form with your appliance model, issue description and preferred visit time. Our team will confirm the appointment within 24 hours.</p>',
                'vi' => '<p>Đặt lịch kỹ thuật viên kiểm tra và sửa chữa thiết bị tại nhà. Chúng tôi nhận sửa Tivi, tủ lạnh, máy giặt, máy lạnh và đồ điện gia dụng nhỏ.</p><h2>Dịch vụ bao gồm</h2><ul><li>Kiểm tra và chẩn đoán bởi kỹ thuật viên nhiều kinh nghiệm.</li><li>Báo giá rõ ràng trước khi tiến hành sửa chữa.</li><li>Linh kiện chính hãng khi có sẵn.</li><li>Bảo hành 30 ngày cho công sửa chữa.</li></ul><h2>Cách đặt lịch</h2><p>Gọi 1900 9999 hoặc điền biểu mẫu với model thiết bị, mô tả lỗi và thời gian mong muốn. Đội ngũ sẽ xác nhận lịch hẹn trong vòng 24 giờ.</p>',
            ],
            'stores' => [
                'en' => '<p>Find your nearest Electro Mart showroom for hands-on product demos and in-store promotions.</p><h2>Flagship showroom</h2><p>70 Lu Gia Street, District 11, Ho Chi Minh City. Open daily from 8:00 to 20:00. Hotline: 1900 6750.</p><h2>Branch highlights</h2><ul><li>District 11 flagship: all appliance categories and repair counter.</li><li>Thu Duc branch: TVs, audio and mobile gadgets.</li><li>Binh Tan branch: refrigeration, laundry and kitchen appliances.</li></ul><p>Call ahead to confirm stock of a specific model before visiting.</p>',
                'vi' => '<p>Tìm showroom Electro Mart gần nhất để trực tiếp trải nghiệm sản phẩm và nhận ưu đãi tại cửa hàng.</p><h2>Showroom chính</h2><p>70 Lữ Gia, Quận 11, TP. Hồ Chí Minh. Mở cửa hằng ngày từ 8:00 đến 20:00. Hotline: 1900 6750.</p><h2>Điểm bán tiêu biểu</h2><ul><li>Showroom Quận 11: đầy đủ danh mục điện máy và quầy tiếp nhận sửa chữa.</li><li>Chi nhánh Thủ Đức: Tivi, âm thanh và thiết bị di động.</li><li>Chi nhánh Bình Tân: tủ lạnh, máy giặt và đồ dùng nhà bếp.</li></ul><p>Hãy gọi trước để kiểm tra hàng tồn của model bạn cần trước khi đến.</p>',
            ],
            'faq' => [
                'en' => '<h2>Delivery</h2><p>Standard delivery costs 30,000₫ nationwide and is free for orders from 500,000₫. Orders placed before 16:00 are usually dispatched the same day in Ho Chi Minh City.</p><h2>Payment and installment</h2><p>We accept cash on delivery, bank transfer and 0% installment with eligible credit cards. Bank transfer instructions include account 000000 and your order number.</p><h2>Warranty</h2><ul><li>All products carry the manufacturer warranty.</li><li>Keep your invoice and order number for warranty requests.</li><li>Call 1900 8888 to arrange warranty inspection.</li></ul>',
                'vi' => '<h2>Giao hàng</h2><p>Giao hàng tiêu chuẩn toàn quốc 30.000₫, miễn phí cho đơn từ 500.000₫. Đơn đặt trước 16:00 thường được gửi trong ngày tại TP. Hồ Chí Minh.</p><h2>Thanh toán và trả góp</h2><p>Chúng tôi nhận thanh toán khi nhận hàng, chuyển khoản ngân hàng và trả góp 0% qua thẻ tín dụng hợp lệ. Hướng dẫn chuyển khoản ghi tài khoản 000000 và mã đơn hàng.</p><h2>Bảo hành</h2><ul><li>Tất cả sản phẩm đều được bảo hành theo nhà sản xuất.</li><li>Vui lòng giữ hoá đơn và mã đơn hàng khi yêu cầu bảo hành.</li><li>Gọi 1900 8888 để đặt lịch kiểm tra bảo hành.</li></ul>',
            ],
            'return-policy' => [
                'en' => '<p>Electro Mart offers a 30-day return and exchange policy for products with manufacturer defects or incorrect delivery.</p><h2>Conditions</h2><ul><li>The product is unused, with original packaging and accessories.</li><li>You can provide the invoice or order number.</li><li>The defect is confirmed by our technical team or manufacturer service centre.</li></ul><h2>How to request a return</h2><p>Call 1900 6750 or email support@electromart.test within 30 days of delivery. We will arrange collection or an in-store exchange after confirming the issue.</p>',
                'vi' => '<p>Electro Mart áp dụng chính sách đổi trả trong 30 ngày cho sản phẩm lỗi kỹ thuật từ nhà sản xuất hoặc giao sai sản phẩm.</p><h2>Điều kiện</h2><ul><li>Sản phẩm chưa sử dụng, còn nguyên hộp và phụ kiện đi kèm.</li><li>Có hoá đơn hoặc mã đơn hàng để đối chiếu.</li><li>Lỗi được đội kỹ thuật hoặc trung tâm bảo hành hãng xác nhận.</li></ul><h2>Cách yêu cầu đổi trả</h2><p>Gọi 1900 6750 hoặc email support@electromart.test trong vòng 30 ngày kể từ khi nhận hàng. Chúng tôi sẽ thu hồi tận nơi hoặc hỗ trợ đổi tại cửa hàng sau khi xác nhận lỗi.</p>',
            ],
            'privacy-policy' => [
                'en' => '<p>This privacy policy explains how Electro Mart collects and uses your personal data when you browse, order or contact us.</p><h2>Information we collect</h2><ul><li>Contact details such as name, phone number, email and delivery address.</li><li>Order history and payment confirmation details.</li><li>Technical data such as browser type and pages visited.</li></ul><h2>How we use it</h2><p>We use your information to process orders, deliver products, provide warranty support and send promotional updates you have agreed to receive. We never sell your personal data to third parties.</p><h2>Your rights</h2><p>You may request access, correction or deletion of your personal information by contacting support@electromart.test.</p>',
                'vi' => '<p>Chính sách bảo mật này giải thích cách Electro Mart thu thập và sử dụng dữ liệu cá nhân khi bạn truy cập, đặt hàng hoặc liên hệ.</p><h2>Thông tin chúng tôi thu thập</h2><ul><li>Thông tin liên hệ như họ tên, số điện thoại, email và địa chỉ giao hàng.</li><li>Lịch sử đơn hàng và thông tin xác nhận thanh toán.</li><li>Dữ liệu kỹ thuật như loại trình duyệt và các trang đã xem.</li></ul><h2>Cách chúng tôi sử dụng</h2><p>Chúng tôi dùng thông tin để xử lý đơn hàng, giao sản phẩm, hỗ trợ bảo hành và gửi thông tin khuyến mãi khi bạn đồng ý. Chúng tôi không bán dữ liệu cá nhân cho bên thứ ba.</p><h2>Quyền của bạn</h2><p>Bạn có thể yêu cầu truy cập, chỉnh sửa hoặc xoá thông tin cá nhân bằng cách liên hệ support@electromart.test.</p>',
            ],
            'terms' => [
                'en' => '<h2>Ordering</h2><p>By placing an order on Electro Mart you confirm that the information provided is accurate and that you are authorised to use the selected payment method.</p><h2>Pricing and availability</h2><p>Prices are shown in Vietnamese dong and include applicable taxes unless stated otherwise. If an item is out of stock, we will contact you to arrange a replacement or refund.</p><h2>Delivery and ownership</h2><ul><li>Delivery estimates are provided in good faith and may vary by location.</li><li>Risk passes to the customer upon delivery and acceptance of the product.</li><li>Promotional coupons cannot be exchanged for cash.</li></ul><h2>Contact</h2><p>Questions about these terms can be sent to support@electromart.test or by calling 1900 6750.</p>',
                'vi' => '<h2>Đặt hàng</h2><p>Khi đặt hàng trên Electro Mart, bạn xác nhận thông tin cung cấp là chính xác và có quyền sử dụng phương thức thanh toán đã chọn.</p><h2>Giá và tình trạng hàng</h2><p>Giá hiển thị bằng đồng Việt Nam và đã bao gồm thuế áp dụng trừ khi có ghi chú khác. Nếu sản phẩm hết hàng, chúng tôi sẽ liên hệ để thay thế hoặc hoàn tiền.</p><h2>Giao hàng và quyền sở hữu</h2><ul><li>Thời gian giao hàng dự kiến có thể thay đổi theo khu vực.</li><li>Rủi ro chuyển sang khách hàng khi giao nhận sản phẩm.</li><li>Mã giảm giá không thể quy đổi thành tiền mặt.</li></ul><h2>Liên hệ</h2><p>Mọi thắc mắc về điều khoản xin gửi đến support@electromart.test hoặc gọi 1900 6750.</p>',
            ],
        ];

        return $content[$slug][$locale] ?? '';
    }

    protected function seedMenus(): void
    {
        $primary = Menu::query()->firstOrCreate(['name' => 'Primary Category Menu']);
        $secondary = Menu::query()->firstOrCreate(['name' => 'Secondary Top Links']);
        $footerSupport = Menu::query()->firstOrCreate(['name' => 'Footer Customer Support']);
        $footerPolicy = Menu::query()->firstOrCreate(['name' => 'Footer Policies']);

        $this->seedPrimaryMenu($primary);
        $this->seedSecondaryMenu($secondary);
        $this->seedFooterSupportMenu($footerSupport);
        $this->seedFooterPolicyMenu($footerPolicy);

        Setting::set('nav_location', [
            'primary' => $primary->getKey(),
            'secondary' => $secondary->getKey(),
            'footer_support' => $footerSupport->getKey(),
            'footer_policy' => $footerPolicy->getKey(),
        ]);
    }

    protected function seedPrimaryMenu(Menu $menu): void
    {
        $this->menuItem($menu, null, 0, 'custom', '/collections/all?sale=1', null, null, [
            'en' => '⚡ Flash Sale',
            'vi' => '⚡ Flash Sale',
        ]);

        $children = [
            'tvs-sound' => ['tvs', 'speakers', 'karaoke'],
            'refrigeration' => ['fridges'],
            'kitchen' => ['cookers'],
        ];

        $order = 1;

        foreach (['tvs-sound', 'refrigeration', 'laundry', 'air-care', 'kitchen', 'home-living', 'mobile-gadgets', 'health-beauty'] as $slug) {
            if (! isset($this->categories[$slug])) {
                continue;
            }

            $category = $this->categories[$slug];
            $parent = $this->menuItem($menu, null, $order, 'product-categories', null, CategoryMenuSource::class, $category->getKey(), $this->categoryLabels($category));
            $order++;

            foreach ($children[$slug] ?? [] as $childOrder => $childSlug) {
                if (! isset($this->categories[$childSlug])) {
                    continue;
                }

                $child = $this->categories[$childSlug];

                $this->menuItem(
                    $menu,
                    $parent->getKey(),
                    $childOrder,
                    'product-categories',
                    null,
                    CategoryMenuSource::class,
                    $child->getKey(),
                    $this->categoryLabels($child),
                );
            }
        }
    }

    /**
     * @return array{en: string, vi: string}
     */
    protected function categoryLabels(Category $category): array
    {
        $labels = ['en' => $category->displayName(), 'vi' => $category->displayName()];

        foreach (['en', 'vi'] as $locale) {
            $name = CategoryTranslation::query()
                ->where('category_id', $category->getKey())
                ->where('locale', $locale)
                ->value('name');

            if (is_string($name) && $name !== '') {
                $labels[$locale] = $name;
            }
        }

        return $labels;
    }

    protected function seedSecondaryMenu(Menu $menu): void
    {
        $items = [
            ['/collections/all?sale=1', 'Flash Sale', 'Flash Sale'],
            ['/installment', '0% Installment', 'Trả góp 0%'],
            ['/repair-booking', 'Repair booking', 'Đặt lịch sửa chữa'],
            ['/stores', 'Store locator', 'Hệ thống cửa hàng'],
            ['/categories/news', 'News', 'Tin tức'],
        ];

        foreach ($items as $order => [$link, $en, $vi]) {
            $this->menuItem($menu, null, $order, 'custom', $link, null, null, [
                'en' => $en,
                'vi' => $vi,
            ]);
        }
    }

    protected function seedFooterSupportMenu(Menu $menu): void
    {
        $items = [
            ['/about', 'About', 'Giới thiệu'],
            ['/contact', 'Contact', 'Liên hệ'],
            ['/faq', 'FAQ', 'Câu hỏi thường gặp'],
            ['/stores', 'Store locator', 'Hệ thống cửa hàng'],
            ['/search', 'Search', 'Tìm kiếm'],
        ];

        foreach ($items as $order => [$link, $en, $vi]) {
            $this->menuItem($menu, null, $order, 'custom', $link, null, null, [
                'en' => $en,
                'vi' => $vi,
            ]);
        }
    }

    protected function seedFooterPolicyMenu(Menu $menu): void
    {
        $items = [
            ['/return-policy', 'Return policy', 'Chính sách đổi trả'],
            ['/privacy-policy', 'Privacy policy', 'Chính sách bảo mật'],
            ['/terms', 'Terms of service', 'Điều khoản dịch vụ'],
        ];

        foreach ($items as $order => [$link, $en, $vi]) {
            $this->menuItem($menu, null, $order, 'custom', $link, null, null, [
                'en' => $en,
                'vi' => $vi,
            ]);
        }
    }

    /**
     * @param  array{en: string, vi: string}  $labels
     */
    protected function menuItem(
        Menu $menu,
        ?string $parentId,
        int $order,
        string $boxKey,
        ?string $link,
        ?string $menuableType,
        ?string $menuableId,
        array $labels,
    ): MenuItem {
        $item = MenuItem::query()->updateOrCreate(
            [
                'menu_id' => $menu->getKey(),
                'parent_id' => $parentId,
                'box_key' => $boxKey,
                'link' => $link,
                'menuable_type' => $menuableType,
                'menuable_id' => $menuableId,
            ],
            [
                'target' => '_self',
                'is_home' => false,
                'display_order' => $order,
            ],
        );

        foreach (['en', 'vi'] as $locale) {
            $item->translations()->updateOrCreate(
                ['locale' => $locale],
                ['label' => $labels[$locale]],
            );
        }

        return $item;
    }

    protected function mediaId(string $relativePath, string $title, string $alt): string
    {
        $fallback = '/images/electro-mart/'.ltrim($relativePath, '/');
        $path = public_path('images/electro-mart/'.ltrim($relativePath, '/'));

        if (! is_file($path)) {
            return $fallback;
        }

        try {
            $item = MediaItem::query()->firstOrCreate(
                ['title' => $title],
                ['alt' => $alt],
            );

            if (! $item->getFirstMedia()) {
                try {
                    $item->addMedia($path)->toMediaCollection('default');
                } catch (Throwable) {
                    // SVG conversions may not be supported by the image driver;
                    // the original file is still stored by the media library.
                }

                $item->refresh();
            }

            if (! $item->getFirstMedia('default')) {
                return $fallback;
            }

            return (string) $item->getKey();
        } catch (Throwable) {
            return $fallback;
        }
    }
}
