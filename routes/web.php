<?php

use App\Livewire\Collections\ManageCollections;
use App\Livewire\Products\ManageProducts;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('products', ManageProducts::class)->name('products.index');
    Route::livewire('collections', ManageCollections::class)->name('collections.index');
});

require __DIR__.'/settings.php';
