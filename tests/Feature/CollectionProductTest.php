<?php

use App\Livewire\Collections\ManageCollectionProducts;
use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('collection products page requires auth', function () {
    $collection = Collection::factory()->create();

    $this->get(route('collections.products', $collection))->assertRedirect(route('login'));
});

test('collection products page can be displayed', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('collections.products', Collection::factory()->create()))
        ->assertOk();
});

test('user can add products to a collection', function () {
    $this->actingAs(User::factory()->create());
    $collection = Collection::factory()->create();
    $products = Product::factory()->count(2)->create();

    Livewire::test(ManageCollectionProducts::class, ['collection' => $collection])
        ->set('selectedProductIds', $products->pluck('id')->all())
        ->call('addProducts')
        ->assertHasNoErrors();

    expect($collection->products()->count())->toBe(2);
});

test('user can remove a product from a collection', function () {
    $this->actingAs(User::factory()->create());
    $collection = Collection::factory()->create();
    $product = Product::factory()->create();
    $collection->products()->attach($product->id);

    Livewire::test(ManageCollectionProducts::class, ['collection' => $collection])
        ->call('removeProduct', $product->id);

    expect($collection->products()->count())->toBe(0);
});

test('adding a product twice does not create duplicates', function () {
    $this->actingAs(User::factory()->create());
    $collection = Collection::factory()->create();
    $product = Product::factory()->create();

    $component = Livewire::test(ManageCollectionProducts::class, ['collection' => $collection]);
    $component->set('selectedProductIds', [$product->id])->call('addProducts');
    $component->set('selectedProductIds', [$product->id])->call('addProducts');

    expect($collection->products()->count())->toBe(1);
});
