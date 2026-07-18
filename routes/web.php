<?php

use App\Http\Controllers\PayHereNotifyController;
use App\Livewire\Checkout;
use App\Livewire\CollectionPage;
use App\Livewire\Collections\ManageCollectionProducts;
use App\Livewire\Collections\ManageCollections;
use App\Livewire\OrderConfirmation;
use App\Livewire\Orders\ManageOrders;
use App\Livewire\Orders\ViewOrder;
use App\Livewire\ProductPage;
use App\Livewire\Products\ManageContentJobs;
use App\Livewire\Products\ManageProducts;
use App\Livewire\Storefront;
use Illuminate\Support\Facades\Route;

Route::get('/', Storefront::class)->name('home');
Route::get('/products/{slug}', ProductPage::class)->name('products.show');
Route::get('/collections/{path}', CollectionPage::class)->name('collections.show')->where('path', '.+');
Route::post('/payhere/notify', PayHereNotifyController::class)->name('payhere.notify');
Route::get('/checkout', Checkout::class)->name('checkout');
Route::get('/checkout/payhere/return', fn () => redirect()->route('home'))->name('checkout.payhere.return');
Route::get('/checkout/payhere/cancel', fn () => redirect()->route('checkout'))->name('checkout.payhere.cancel');
Route::get('/orders/{orderNumber}', OrderConfirmation::class)->name('orders.show');

Route::middleware(['auth', 'verified'])->prefix('dashboard')->group(function () {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::livewire('/products', ManageProducts::class)->name('products.index');
    Route::livewire('/products/content-jobs', ManageContentJobs::class)->name('products.content-jobs');
    Route::livewire('/collections', ManageCollections::class)->name('collections.index');
    Route::livewire('/collections/{collection}/products', ManageCollectionProducts::class)->name('collections.products');
    Route::livewire('/orders', ManageOrders::class)->name('orders.index');
    Route::livewire('/orders/{order}', ViewOrder::class)->name('orders.view');
});

require __DIR__.'/settings.php';
