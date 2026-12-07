<?php

use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SocialImageController as AdminSocialImageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SocialGalleryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/products', 'products')->name('products');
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
    ->middleware(['auth', 'can:manage-social-gallery'])
    ->group(function () {
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::delete('/contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
        Route::get('/hero-slides', [AdminHeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::get('/hero-slides/create', [AdminHeroSlideController::class, 'create'])->name('hero-slides.create');
        Route::post('/hero-slides', [AdminHeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::get('/hero-slides/{heroSlide}/edit', [AdminHeroSlideController::class, 'edit'])->name('hero-slides.edit');
        Route::put('/hero-slides/{heroSlide}', [AdminHeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slides/{heroSlide}', [AdminHeroSlideController::class, 'destroy'])->name('hero-slides.destroy');
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/social-images', [AdminSocialImageController::class, 'index'])->name('social-images.index');
        Route::get('/social-images/create', [AdminSocialImageController::class, 'create'])->name('social-images.create');
        Route::post('/social-images', [AdminSocialImageController::class, 'store'])->name('social-images.store');
        Route::get('/social-images/{socialImage}/edit', [AdminSocialImageController::class, 'edit'])->name('social-images.edit');
        Route::put('/social-images/{socialImage}', [AdminSocialImageController::class, 'update'])->name('social-images.update');
        Route::delete('/social-images/{socialImage}', [AdminSocialImageController::class, 'destroy'])->name('social-images.destroy');
        Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
    });

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');
