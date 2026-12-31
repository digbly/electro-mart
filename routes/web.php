<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\CanonicalLocaleRedirect;
use App\Http\Middleware\ForgetLegacyLocale;
use App\Support\LocalizedUrl;
use Digbly\Core\Auth\Http\Controllers\Web\ForgotPasswordController as AuthForgotPasswordController;
use Digbly\Core\Auth\Http\Controllers\Web\LoginController as AuthLoginController;
use Digbly\Core\Auth\Http\Controllers\Web\RegisterController as AuthRegisterController;
use Digbly\Core\Auth\Http\Controllers\Web\ResetPasswordController as AuthResetPasswordController;
use Digbly\Core\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Front-end Routes
|--------------------------------------------------------------------------
|
| In `prefix` mode every language except the default is served under its
| locale segment (e.g. /vi/posts/hello); the default language stays at the
| root. In every other mode the un-prefixed routes are the only ones used.
|
| SetLocale only reads the locale segment after a route has matched, so the
| `{locale}` prefix is still required for the prefixed routes to match.
|
*/

$frontendRoutes = function (): void {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/search', [HomeController::class, 'search'])->name('search');

    Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->name('comments.store')
        ->middleware('throttle:20,1');

    // Storefront: products, categories, cart, checkout and orders.
    Route::get('/collections/all', [CollectionController::class, 'all'])->name('collections.all');
    Route::get('/collections/{slug}', [CollectionController::class, 'show'])->name('collections.show');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/products/{product}/reviews', [ProductController::class, 'submitReview'])
        ->name('products.reviews.store')
        ->middleware('throttle:10,1');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [CartController::class, 'add'])->name('cart.items.store');
    Route::patch('/cart/items/{variant}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{variant}', [CartController::class, 'remove'])->name('cart.items.destroy');
    Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.store');
    Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.destroy');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders/{number}', [CheckoutController::class, 'success'])->name('orders.show');

    // Static pages resolve last so they never shadow the reserved routes above.
    Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show');
};

// Only configured language codes may be used as the locale segment, so
// three-letter page slugs such as /faq are never captured as a locale.
$localePattern = LocalizedUrl::routePattern();

// Unprefixed authentication screens share the same controllers and route
// names as the core package, but also run through SetLocale so the active
// language always reflects the site default when no locale is prefixed.
Route::middleware(SetLocale::class)
    ->group(function (): void {
        Route::get('/login', [AuthLoginController::class, 'show'])
            ->middleware('guest:web')
            ->name('login');
        Route::post('/login', [AuthLoginController::class, 'store'])
            ->middleware(['guest:web', 'throttle:login'])
            ->name('login.attempt');

        Route::get('/register', [AuthRegisterController::class, 'show'])
            ->middleware('guest:web')
            ->name('register');
        Route::post('/register', [AuthRegisterController::class, 'store'])
            ->middleware(['guest:web', 'throttle:auth']);

        Route::get('/forgot-password', [AuthForgotPasswordController::class, 'show'])
            ->middleware('guest:web')
            ->name('password.request');
        Route::post('/forgot-password', [AuthForgotPasswordController::class, 'store'])
            ->middleware(['guest:web', 'throttle:auth'])
            ->name('password.email');

        Route::get('/reset-password/{token}', [AuthResetPasswordController::class, 'show'])
            ->middleware('guest:web')
            ->name('password.reset');
        Route::post('/reset-password', [AuthResetPasswordController::class, 'store'])
            ->middleware(['guest:web', 'throttle:auth'])
            ->name('password.update');
    });

// Locale-prefixed authentication screens are registered first so they always
// win over the storefront catch-all page route.
Route::prefix('{locale}')
    ->where(['locale' => $localePattern])
    ->middleware([SetLocale::class, CanonicalLocaleRedirect::class])
    ->name('frontend.locale.')
    ->group(function (): void {
        Route::get('/login', [AuthLoginController::class, 'show'])
            ->middleware('guest:web')
            ->name('auth.login');
        Route::post('/login', [AuthLoginController::class, 'store'])
            ->middleware(['guest:web', 'throttle:login'])
            ->name('auth.login.attempt');

        Route::get('/register', [AuthRegisterController::class, 'show'])
            ->middleware('guest:web')
            ->name('auth.register');
        Route::post('/register', [AuthRegisterController::class, 'store'])
            ->middleware(['guest:web', 'throttle:auth'])
            ->name('auth.register.store');

        Route::get('/forgot-password', [AuthForgotPasswordController::class, 'show'])
            ->middleware('guest:web')
            ->name('auth.password.request');
        Route::post('/forgot-password', [AuthForgotPasswordController::class, 'store'])
            ->middleware(['guest:web', 'throttle:auth'])
            ->name('auth.password.email');

        Route::get('/reset-password/{token}', [AuthResetPasswordController::class, 'show'])
            ->middleware('guest:web')
            ->name('auth.password.reset');
        Route::post('/reset-password', [AuthResetPasswordController::class, 'store'])
            ->middleware(['guest:web', 'throttle:auth'])
            ->name('auth.password.update');
    });

// Locale-prefixed routes are registered first so a two-letter page slug can
// never shadow a language segment.
Route::prefix('{locale}')
    ->where(['locale' => $localePattern])
    ->middleware([SetLocale::class, CanonicalLocaleRedirect::class])
    ->name('frontend.locale.')
    ->group($frontendRoutes);

Route::middleware([SetLocale::class, CanonicalLocaleRedirect::class])
    ->name('frontend.')
    ->group($frontendRoutes);

// Backwards-compatible fallback for non-configured locale segments. It uses
// its own placeholder name so it never overwrites the constrained locale
// routes, and it is registered last so /faq and other slugs stay content.
Route::prefix('{legacyLocale}')
    ->where(['legacyLocale' => '(?!(?:'.$localePattern.')(?:/|$))[A-Za-z]{2,3}([_-][A-Za-z]{2,4})?'])
    ->middleware([SetLocale::class, ForgetLegacyLocale::class, CanonicalLocaleRedirect::class])
    ->name('frontend.legacy.')
    ->group($frontendRoutes);
