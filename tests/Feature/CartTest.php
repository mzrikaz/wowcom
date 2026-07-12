<?php

use App\Contracts\Services\CartServiceInterface;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cookie;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = app(CartServiceInterface::class);
    $this->product = Product::factory()->create(['stock_quantity' => 10, 'sale_price' => 25.00]);
});

it('creates a guest cart bound to a cookie', function () {
    Cookie::queue('cart_id', 'test-cookie-123', 60);

    $cart = Cart::firstOrCreate(['cookie_id' => 'test-cookie-123']);

    expect($cart->user_id)->toBeNull()
        ->and($cart->cookie_id)->toBe('test-cookie-123');
});

it('creates a user cart for authenticated users', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $cart = $this->service->current();

    expect($cart->user_id)->toBe($user->id)
        ->and($cart->cookie_id)->toBeNull();
});

it('adds a product to the cart', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->service->add($this->product->id, 2);

    expect($this->service->count())->toBe(2);
});

it('increments quantity when adding the same product twice', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->service->add($this->product->id, 1);
    $this->service->add($this->product->id, 3);

    expect($this->service->count())->toBe(4);
});

it('updates item quantity', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->service->add($this->product->id, 2);
    $this->service->update($this->product->id, 5);

    expect($this->service->count())->toBe(5);
});

it('removes item when quantity is set to zero', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->service->add($this->product->id, 2);
    $this->service->update($this->product->id, 0);

    expect($this->service->count())->toBe(0);
});

it('removes a product from the cart', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->service->add($this->product->id, 3);
    $this->service->remove($this->product->id);

    expect($this->service->count())->toBe(0);
});

it('clears all items from the cart', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $productB = Product::factory()->create(['stock_quantity' => 5, 'sale_price' => 10.00]);

    $this->service->add($this->product->id, 2);
    $this->service->add($productB->id, 1);
    $this->service->clear();

    expect($this->service->count())->toBe(0);
});

it('merges guest cart into user cart on login', function () {
    $productB = Product::factory()->create(['stock_quantity' => 5, 'sale_price' => 10.00]);

    // Guest cart
    $guestCart = Cart::create(['cookie_id' => 'guest-cookie']);
    $guestCart->items()->create(['product_id' => $this->product->id, 'quantity' => 2]);
    $guestCart->items()->create(['product_id' => $productB->id, 'quantity' => 1]);

    $user = User::factory()->create();
    $this->actingAs($user);

    // User already has one of the products
    $userCart = Cart::create(['user_id' => $user->id]);
    $userCart->items()->create(['product_id' => $this->product->id, 'quantity' => 1]);

    $this->service->mergeGuestCart('guest-cookie');

    $userCart->refresh();
    $items = $userCart->items()->get()->keyBy('product_id');

    expect($items[$this->product->id]->quantity)->toBe(3) // 1 + 2 merged
        ->and($items[$productB->id]->quantity)->toBe(1)
        ->and(Cart::where('cookie_id', 'guest-cookie')->exists())->toBeFalse();
});
