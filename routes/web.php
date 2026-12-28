<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StoreProfileController;
use App\Http\Controllers\StorefrontController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/katalog', [StorefrontController::class, 'catalog'])->name('catalog');
Route::get('/produk/{product:slug}', [StorefrontController::class, 'show'])->name('products.show');
Route::get('/hubungi', [StorefrontController::class, 'contact'])->name('contact');

Route::get('dashboard', fn () => to_route('admin.products.index'))
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

Route::get('admin', [StoreProfileController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::patch('admin/store-profile', [StoreProfileController::class, 'update'])
    ->middleware(['auth', 'admin'])
    ->name('admin.store-profile.update');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('products/create', fn () => to_route('admin.products.index'))->name('products.create');
        Route::get('products/{product}/edit', fn (Product $product) => redirect()->to(route('admin.products.index').'#product-'.$product->id))->name('products.edit');
        Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::patch('products/{product}/featured', [ProductController::class, 'toggleFeatured'])->name('products.featured');
        Route::patch('products/{product}/publish', [ProductController::class, 'togglePublished'])->name('products.publish');
        Route::patch('products/{product}/stock', [ProductController::class, 'adjustStock'])->name('products.stock');
    });

Route::middleware(['auth', 'admin'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
});

require __DIR__.'/auth.php';
