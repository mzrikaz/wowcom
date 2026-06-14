<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('product can be mass-assigned', function () {
    $attributes = [
        'name' => 'Product Name',
        'slug' => 'product-name',
        'sku' => 'PROD-001',
        'short_description' => 'Short description',
        'description' => 'Detailed description',
        'images' => ['image1.jpg', 'image2.jpg'],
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
    expect($product->images)->toEqual(['image1.jpg', 'image2.jpg']);
    expect((float) $product->sale_price)->toEqual(99.99);
    expect((float) $product->regular_price)->toEqual(120.00);
    expect($product->stock_quantity)->toEqual(10);
});
