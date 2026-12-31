# Electro Mart — Digbly CMS Template

An electrical appliances & electronics storefront template for [Digbly CMS](https://github.com/digbly/cms), inspired by modern Vietnamese electronics retail websites.

Built with **Laravel 12 · Blade · Alpine.js · Tailwind CSS 4 · Vite 7**, using the [digbly/ecommerce](https://github.com/digbly/ecommerce-module) module for the catalogue, cart, checkout and orders.

## Features

### Storefront

- Sticky header with announcement bar, search, cart drawer, category mega menu and mobile navigation.
- Homepage built from admin-editable blocks:
  - Hero banner
  - Service features strip
  - Promo codes / coupons
  - Flash sale with countdown
  - Featured categories
  - Product showcase tabs
  - Promo banners
  - Trusted brands
  - News & buying guides
- Product catalogue at `/collections/all` and per-category pages with filtering (category, brand, price, sale, stock) and sorting.
- Product detail page with image gallery, variant selector, stock status, related products and customer reviews.
- Site search covering both products and blog posts.
- Guest cart with quantity update, item removal and coupon codes.
- Checkout with delivery details, shipping rate selection, payment method selection and order confirmation page.
- Blog category, post, comments and static pages.
- Mobile bottom navigation, floating call/Zalo/Messenger actions and back-to-top button.

### Admin & customization

- **Customizer**: store contact details, announcement bar, homepage hero content/image, flash sale end time, promo banners, footer content, newsletter text and social links.
- **Menu builder locations**: primary category mega menu, secondary top links, footer customer support and footer policies.
- **Menu content sources**: product categories and products can be added directly to menus.
- **Page templates & blocks**: assign the storefront landing template to any page and compose the homepage from the blocks above.
- **Commerce admin**: manage products, variants, categories, coupons, orders, payment methods, shipping zones, tax rates, reviews and reports from the Digbly ecommerce module.
- **Translations**: all interface strings are translatable; default language is `en` with a full `vi` translation included.

### Demo content

The `php artisan electro-mart:seed` command installs an idempotent bilingual demo store from the bundled dataset in `database/data/electro-mart/store.json` and the locale-neutral product SVG artwork in `database/data/electro-mart/images/`:

- 29 products across 13 categories with variants and prices in USD
- 4 coupons (`EGA15`, `EGA30`, `EGA50`, `FSHIP`)
- Cash on delivery and bank transfer payment methods
- Vietnam shipping zone with standard and free shipping rates
- 6 blog posts with categories
- 9 static pages and 4 navigation menus
- Homepage with 9 configured blocks
- Locale-neutral SVG product artwork bundled in `database/data/electro-mart/images/products/` (seeded into the Media Library) and self-contained SVG artwork for banners, categories, brands and payments in `public/images/electro-mart/`

## Requirements

- PHP 8.2+ with standard Laravel extensions
- Composer 2
- Node.js 22+ and pnpm
- SQLite (default) or MySQL / PostgreSQL

## Installation

```bash
git clone git@github.com:digbly/electro-mart.git electro-mart
cd electro-mart

composer setup                   # install dependencies, .env, app key, Passport keys, migrate
php artisan db:seed              # create the demo admin user
php artisan electro-mart:seed    # seed the Electro Mart demo store from bundled data/images
php artisan storage:link
pnpm install && pnpm run build

php artisan serve
```

Open http://localhost:8000 for the storefront. The default language is English; Vietnamese is served under `/vi`.

### Admin panel

The admin panel is available at `/admin`.

The demo user is `test@example.com` / `password`. Create a super admin account if needed:

```bash
php artisan make:user --super-admin
```

The ecommerce module is already installed in `modules/ecommerce` and enabled. Its migrations run with `php artisan migrate`.

## Local development

```bash
composer dev
```

Runs the Laravel server, queue listener and Vite dev server together.

## Template structure

```text
app/
├── Http/Controllers/          # Storefront controllers (home, catalog, product, cart, checkout, blog)
├── Providers/
│   └── FrontendServiceProvider.php  # Theme settings, customizer, menus, page blocks, widgets
└── Support/                   # Presenters, catalog query, cart manager, price/media helpers

app/Console/Commands/
└── SeedElectroMartCommand.php # php artisan electro-mart:seed importer

database/
├── data/electro-mart/
│   ├── store.json             # Bundled bilingual demo dataset (settings, catalogue, pages, menus)
│   └── images/                # Real product photographs + logo seeded through the Media Library
├── migrations/                # Includes the default USD base currency setting migration
└── seeders/
    └── DatabaseSeeder.php     # Creates the default test user

modules/ecommerce/             # digbly/ecommerce module (installed via module:install)

public/images/electro-mart/    # Logo, hero, category, brand, banner and payment SVG assets

resources/
├── css/frontend.css           # Tailwind CSS 4 theme
├── js/frontend.js             # Alpine.js entry
├── lang/{en,vi}/frontend.php  # Interface translations
└── views/frontend/
    ├── layout.blade.php
    ├── components/            # Header, footer, navigation, product card, cart drawer, widgets, comments
    │   └── blocks/            # Homepage page blocks
    └── pages/                 # Home, catalog, product, search, cart, checkout, order success, blog, static pages

routes/web.php                 # Locale-aware storefront routes
```

## Customizing the template

- **Homepage**: Appearance → Customize → choose the Home page and reorder/add blocks. Block titles, descriptions and limits are edited in the same customizer panel.
- **Theme content**: Customize panels `Store contact & announcement`, `Homepage hero`, `Promotions & banners`, `Footer & social links`.
- **Menus**: Appearance → Menus, then assign menus to the registered locations.
- **Product catalogue**: manage products, categories, coupons, shipping, payments and orders from the Shop section in the admin sidebar.
- **Translations**: edit `resources/lang/en/frontend.php` and `resources/lang/vi/frontend.php` (all keys must exist in both locales).
- **Branding & images**: replace the SVG files under `public/images/electro-mart/` and the locale-neutral product SVGs under `database/data/electro-mart/images/products/`, or upload media from the admin Media library.
- **Demo seeding**: run `php artisan electro-mart:seed` to (re)seed the bundled data idempotently on any environment.

### Adding a new homepage block

1. Register the block in `app/Providers/FrontendServiceProvider.php` with a `view` and optional `data` resolver.
2. Create its Blade view in `resources/views/frontend/components/blocks/`.
3. Add any new strings to both `en` and `vi` translation files and update `database/data/electro-mart/store.json` if the block belongs in the demo homepage.

## Currency

The template uses the ecommerce module's multi-currency system (module v1.1.0):

- The shop's base currency is set to **USD** by default through the `ecommerce_base_currency` setting (seeded by migration and `php artisan electro-mart:seed`).
- USD has two decimal places, so prices are stored as integer cents and formatted through the module's `Currency` and `Money` helpers (e.g. `$771.60`).
- Admins can configure additional active currencies, exchange rates and the base currency under **Shop → Settings** before catalogue or order data exists.
- Cart totals, coupons, shipping rates, payment methods and order snapshots all follow the module's currency rules.

## Testing

```bash
php artisan test
vendor/bin/pint --test
pnpm run build
```

## License

Electro Mart is based on Digbly CMS and is released under the Common Public Attribution License 1.0 (CPAL-1.0). See [LICENSE](LICENSE).
