<?php

use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\SocialImageController as AdminSocialImageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SocialGalleryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/products', 'products')->name('products');
Route::get('/social', [SocialGalleryController::class, 'index'])->name('social.index');
Route::get('/social/{category}', [SocialGalleryController::class, 'show'])->name('social.category');
Route::view('/services', 'services')->name('services');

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
        Route::get('/social-images', [AdminSocialImageController::class, 'index'])->name('social-images.index');
        Route::post('/social-images', [AdminSocialImageController::class, 'store'])->name('social-images.store');
        Route::put('/social-images/{socialImage}', [AdminSocialImageController::class, 'update'])->name('social-images.update');
        Route::delete('/social-images/{socialImage}', [AdminSocialImageController::class, 'destroy'])->name('social-images.destroy');
        Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
    });

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');
