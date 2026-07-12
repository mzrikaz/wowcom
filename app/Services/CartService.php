<?php

namespace App\Services;

use App\Contracts\Services\CartServiceInterface;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class CartService implements CartServiceInterface
{
    private const COOKIE_NAME = 'cart_id';

    private const COOKIE_DAYS = 30;

    /**
     * Get or create the cart for the current session.
     * Authenticated users get a user-bound cart; guests get a cookie-bound cart.
     */
    public function current(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(
                ['user_id' => Auth::id()],
            );
        }

        $cookieId = Cookie::get(self::COOKIE_NAME) ?? $this->newCookieId();

        return Cart::firstOrCreate(
            ['cookie_id' => $cookieId],
        );
    }

    /**
     * Add a product to the cart, incrementing quantity if it already exists.
     */
    public function add(string $productId, int $quantity = 1): void
    {
        $cart = $this->current();

        $item = $cart->items()->where('product_id', $productId)->first();

        if ($item) {
            $item->increment('quantity', $quantity);
        } else {
            $cart->items()->create([
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }
    }

    /**
     * Set the quantity of a cart item. Removes the item if quantity <= 0.
     */
    public function update(string $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($productId);

            return;
        }

        $this->current()->items()
            ->where('product_id', $productId)
            ->update(['quantity' => $quantity]);
    }

    /**
     * Remove a product from the cart entirely.
     */
    public function remove(string $productId): void
    {
        $this->current()->items()
            ->where('product_id', $productId)
            ->delete();
    }

    /**
     * Remove all items from the cart.
     */
    public function clear(): void
    {
        $this->current()->items()->delete();
    }

    /**
     * Total number of items (sum of quantities).
     */
    public function count(): int
    {
        return $this->current()->items()->sum('quantity');
    }

    /**
     * Merge a guest cookie cart into the logged-in user's cart after login.
     * Increments quantities for overlapping products, then deletes the guest cart.
     */
    public function mergeGuestCart(string $cookieId): void
    {
        $guestCart = Cart::where('cookie_id', $cookieId)->with('items')->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        foreach ($guestCart->items as $guestItem) {
            $existing = $userCart->items()->where('product_id', $guestItem->product_id)->first();

            if ($existing) {
                $existing->increment('quantity', $guestItem->quantity);
            } else {
                $userCart->items()->create([
                    'product_id' => $guestItem->product_id,
                    'quantity' => $guestItem->quantity,
                ]);
            }
        }

        $guestCart->delete();
        Cookie::queue(Cookie::forget(self::COOKIE_NAME));
    }

    /**
     * Generate a new cookie ID and queue the cookie.
     */
    private function newCookieId(): string
    {
        $id = Str::uuid()->toString();
        Cookie::queue(self::COOKIE_NAME, $id, self::COOKIE_DAYS * 24 * 60);

        return $id;
    }
}
