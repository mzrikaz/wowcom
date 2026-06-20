<?php

use App\Livewire\Collections\ManageCollectionProducts;
use App\Livewire\Collections\ManageCollections;
use App\Livewire\Products\ManageProducts;
use App\Livewire\Storefront;
use Illuminate\Support\Facades\Route;

Route::get('/', Storefront::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('products', ManageProducts::class)->name('products.index');
    Route::livewire('collections', ManageCollections::class)->name('collections.index');
    Route::livewire('collections/{collection}/products', ManageCollectionProducts::class)->name('collections.products');
});

require __DIR__.'/settings.php';
