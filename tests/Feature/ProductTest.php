<?php

use App\Livewire\Products\ManageProducts;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

test('product can be mass-assigned', function () {
    $attributes = [
        'name' => 'Product Name',
        'slug' => 'product-name',
        'sku' => 'PROD-001',
        'short_description' => 'Short description',
        'description' => 'Detailed description',
        'images' => ['https://example.com/image1.jpg', 'https://example.com/image2.jpg'],
        'sale_price' => 99.99,
        'regular_price' => 120.00,
        'stock_quantity' => 10,
    ];

    $product = Product::create($attributes);

    expect($product->id)->not->toBeNull();
    expect($product->name)->toEqual('Product Name');
    expect($product->slug)->toEqual('product-name');
    expect($product->sku)->toEqual('PROD-001');
    expect($product->short_description)->toEqual('Short description');
    expect($product->description)->toEqual('Detailed description');
    expect($product->images)->toEqual(['https://example.com/image1.jpg', 'https://example.com/image2.jpg']);
    expect((float) $product->sale_price)->toEqual(99.99);
    expect((float) $product->regular_price)->toEqual(120.00);
    expect($product->stock_quantity)->toEqual(10);
});

test('products page is protected by auth', function () {
    $this->get(route('products.index'))->assertRedirect(route('login'));
});

test('products page can be displayed to authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('products.index'))
        ->assertOk();
});

test('user can search for products', function () {
    $user = User::factory()->create();
    $product1 = Product::factory()->create(['name' => 'Apple iPhone']);
    $product2 = Product::factory()->create(['name' => 'Google Pixel']);

    $this->actingAs($user);

    Livewire::test(ManageProducts::class)
        ->set('search', 'Apple')
        ->assertSee('Apple iPhone')
        ->assertDontSee('Google Pixel');
});

test('user can sort products', function () {
    $user = User::factory()->create();
    $product1 = Product::factory()->create(['name' => 'A Product', 'sale_price' => 10.00]);
    $product2 = Product::factory()->create(['name' => 'B Product', 'sale_price' => 20.00]);

    $this->actingAs($user);

    Livewire::test(ManageProducts::class)
        ->set('sortField', 'sale_price')
        ->set('sortDirection', 'asc')
        ->call('sortBy', 'sale_price')
        ->assertSet('sortDirection', 'desc');
});

test('user can create a product', function () {
    Queue::fake();

    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(ManageProducts::class)
        ->call('createProduct')
        ->set('form.name', 'New Product')
        ->set('form.slug', 'new-product')
        ->set('form.sku', 'NP-123')
        ->set('form.sale_price', '49.99')
        ->set('form.regular_price', '59.99')
        ->set('form.stock_quantity', 15)
        ->call('saveProduct')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('products', [
        'name' => 'New Product',
        'slug' => 'new-product',
        'sku' => 'NP-123',
        'sale_price' => 49.99,
        'regular_price' => 59.99,
        'stock_quantity' => 15,
    ]);
});

test('user can edit a product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create([
        'name' => 'Original Product',
        'slug' => 'original-product',
    ]);

    $this->actingAs($user);

    Livewire::test(ManageProducts::class)
        ->call('editProduct', $product)
        ->set('form.name', 'Updated Product')
        ->set('form.slug', 'updated-product')
        ->call('saveProduct')
        ->assertHasNoErrors();

    expect($product->fresh()->name)->toEqual('Updated Product');
    expect($product->fresh()->slug)->toEqual('updated-product');
});

test('user can delete a product', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $this->actingAs($user);

    Livewire::test(ManageProducts::class)
        ->call('confirmDeleteProduct', $product->id)
        ->assertSet('deletingProductId', $product->id)
        ->call('deleteProduct')
        ->assertSet('deletingProductId', null);

    $this->assertDatabaseMissing('products', ['id' => $product->id]);
});
