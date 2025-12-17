<?php

use App\Http\Controllers\Account\OrderController as AccountOrderController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Dashboard\AdminDashController;
use App\Http\Controllers\User\UserManagementController;
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CatalogController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\WishlistController;
use App\Http\Controllers\Webhook\StripeWebhookController;
use App\Http\Controllers\Visitors\ContactController;
use App\Http\Controllers\Visitors\DetailsController;
use App\Http\Controllers\Visitors\SearchController;
use App\Http\Controllers\Visitors\WelcomeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    Artisan::call('route:clear');

    return 'Cache is cleared';
});

// ########################### Shop & Public Pages Routes ###############################
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/shop', [CatalogController::class, 'index'])->name('shop.index');
Route::get('/category/{slug}', [CatalogController::class, 'category'])->name('shop.category');
Route::get('/product/{slug}', [CatalogController::class, 'show'])->name('shop.product.show');

// Legacy welcome route (optional redirect for old links)
Route::get('/welcome', [WelcomeController::class, 'index'])->name('welcome');
Route::any('search', [SearchController::class, 'show'])->name('search');
Route::get('viewdetails', [SearchController::class, 'details'])->name('viewdetails');
Route::get('propertydetails', [SearchController::class, 'propertydetails'])->name('propertydetails');
Route::get('aboutus', [DetailsController::class, 'show'])->name('aboutus');

// Contact form
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ########################### Admin ecommerce routes ###############################
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::resource('products', AdminProductController::class);
        Route::resource('categories', AdminCategoryController::class)->except(['show']);
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    });

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

// Wishlist (requires auth)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
});

// Checkout (requires auth)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->name('checkout.place');
    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
});

// Stripe webhook (no CSRF protection)
Route::post('/webhooks/stripe', [StripeWebhookController::class, 'handle'])
    ->middleware('web')
    ->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // ########################### Dashboard Routes ###############################
    Route::get('/dashboard', [AdminDashController::class, 'show'])->name('dashboard');

    // ########################### Manage Users Routes ###############################
    Route::get('users/list', [UserManagementController::class, 'list'])->name('users.list');
    Route::get('users/add', [UserManagementController::class, 'add'])->name('users.add');
    Route::post('users/postadd', [UserManagementController::class, 'postadd'])->name('users.postadd');
    Route::get('users/details', [UserManagementController::class, 'details'])->name('users.details');
    Route::get('users/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::post('users/update', [UserManagementController::class, 'update'])->name('users.update');
    Route::get('users/delete', [UserManagementController::class, 'delete'])->name('users.delete');

    // ########################### Customer account routes ###############################
    Route::get('/account/orders', [AccountOrderController::class, 'index'])->name('account.orders.index');
    Route::get('/account/orders/{order}', [AccountOrderController::class, 'show'])->name('account.orders.show');
});
