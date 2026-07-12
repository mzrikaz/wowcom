<?php

namespace App\Contracts\Services;

use App\Models\Cart;

interface CartServiceInterface
{
    /**
     * Get or create the cart for the current session.
     */
    public function current(): Cart;

    /**
     * Add a product to the cart or increment quantity if already present.
     */
    public function add(string $productId, int $quantity = 1): void;

    /**
     * Update the quantity of a cart item.
     */
    public function update(string $productId, int $quantity): void;

    /**
     * Remove a product from the cart.
     */
    public function remove(string $productId): void;

    /**
     * Empty all items from the cart.
     */
    public function clear(): void;

    /**
     * Total number of items (sum of quantities) in the cart.
     */
    public function count(): int;

    /**
     * Merge a guest cookie cart into the authenticated user's cart.
     */
    public function mergeGuestCart(string $cookieId): void;
}
