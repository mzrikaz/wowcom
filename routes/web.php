<?php

use App\Livewire\CollectionPage;
use App\Livewire\Collections\ManageCollectionProducts;
use App\Livewire\Collections\ManageCollections;
use App\Livewire\ProductPage;
use App\Livewire\Products\ManageProducts;
use App\Livewire\Storefront;
use Illuminate\Support\Facades\Route;

Route::get('/', Storefront::class)->name('home');
Route::get('/products/{slug}', ProductPage::class)->name('products.show');
Route::get('/collections/{path}', CollectionPage::class)->name('collections.show')->where('path', '.+');

Route::middleware(['auth', 'verified'])->prefix('dashboard')->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::livewire('/products', ManageProducts::class)->name('products.index');
    Route::livewire('/collections', ManageCollections::class)->name('collections.index');
    Route::livewire('/collections/{collection}/products', ManageCollectionProducts::class)->name('collections.products');
});

require __DIR__.'/settings.php';
