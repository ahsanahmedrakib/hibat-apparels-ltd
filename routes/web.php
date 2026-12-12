<?php

use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\ProductCategoryController as AdminProductCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SocialImageController as AdminSocialImageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductCategoryController as FrontProductCategoryController;
use App\Http\Controllers\SocialGalleryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/products', [FrontProductCategoryController::class, 'index'])->name('products');
Route::get('/products/{slug}', [FrontProductCategoryController::class, 'show'])->name('products.show');
Route::view('/clients', 'clients')->name('clients');
Route::get('/social', [SocialGalleryController::class, 'index'])->name('social.index');
Route::get('/social/{category}', [SocialGalleryController::class, 'show'])->name('social.category');
Route::view('/fresh-order', 'service-group', ['serviceGroup' => 'fresh-order'])->name('services.fresh-order');
Route::view('/surplus-stocklot-exporter', 'service-group', ['serviceGroup' => 'surplus-stocklot-exporter'])->name('services.surplus-stocklot-exporter');

Route::get('/admin', [AdminSessionController::class, 'create'])->name('admin');
Route::get('/admin/login', [AdminSessionController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminSessionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'can:access-admin-panel'])
    ->group(function () {
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::get('/hero-slides', [AdminHeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::get('/hero-slides/create', [AdminHeroSlideController::class, 'create'])->name('hero-slides.create');
        Route::post('/hero-slides', [AdminHeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::get('/hero-slides/{heroSlide}/edit', [AdminHeroSlideController::class, 'edit'])->name('hero-slides.edit');
        Route::put('/hero-slides/{heroSlide}', [AdminHeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::get('/product-categories', [AdminProductCategoryController::class, 'index'])->name('categories.index');
        Route::get('/product-categories/create', [AdminProductCategoryController::class, 'create'])->name('categories.create');
        Route::post('/product-categories', [AdminProductCategoryController::class, 'store'])->name('categories.store');
        Route::get('/product-categories/{productCategory}/edit', [AdminProductCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/product-categories/{productCategory}', [AdminProductCategoryController::class, 'update'])->name('categories.update');
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::get('/social-images', [AdminSocialImageController::class, 'index'])->name('social-images.index');
        Route::get('/social-images/create', [AdminSocialImageController::class, 'create'])->name('social-images.create');
        Route::post('/social-images', [AdminSocialImageController::class, 'store'])->name('social-images.store');
        Route::get('/social-images/{socialImage}/edit', [AdminSocialImageController::class, 'edit'])->name('social-images.edit');
        Route::put('/social-images/{socialImage}', [AdminSocialImageController::class, 'update'])->name('social-images.update');

        Route::middleware('can:delete-content')->group(function () {
            Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
            Route::delete('/hero-slides/{heroSlide}', [AdminHeroSlideController::class, 'destroy'])->name('hero-slides.destroy');
            Route::delete('/product-categories/{productCategory}', [AdminProductCategoryController::class, 'destroy'])->name('categories.destroy');
            Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
            Route::delete('/social-images/{socialImage}', [AdminSocialImageController::class, 'destroy'])->name('social-images.destroy');
        });

        Route::get('/account', [AdminUserController::class, 'account'])->name('account.edit');
        Route::put('/account', [AdminUserController::class, 'updateAccount'])->name('account.update');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

        Route::middleware('can:manage-users')->group(function () {
            Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });

        Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
    });

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');
