<?php

namespace App\Livewire;

use App\Contracts\Services\CartServiceInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;

class CartPanel extends Component
{
    public bool $open = false;

    public function mount(): void
    {
        $this->open = false;
    }

    #[On('cart:open')]
    public function openPanel(): void
    {
        Log::info('dewfwef');
        $this->open = true;
        $this->dispatch('cart:updated');
    }

    #[On('add-to-cart')]
    public function addToCart(string $productId, int $quantity = 1): void
    {
        $this->add($productId, $quantity);
    }

    public function add(string $productId, int $quantity = 1): void
    {
        app(CartServiceInterface::class)->add($productId, $quantity);
        $this->open = true;
        $this->dispatch('cart:updated');
    }

    public function update(string $productId, int $quantity): void
    {
        app(CartServiceInterface::class)->update($productId, $quantity);
        $this->dispatch('cart:updated');
    }

    public function remove(string $productId): void
    {
        app(CartServiceInterface::class)->remove($productId);
        $this->dispatch('cart:updated');
    }

    public function render(): View
    {
        $cart = app(CartServiceInterface::class)->current();
        $items = $cart->items()->with('product')->get();

        $subtotal = $items->sum(fn ($item) => $item->quantity * $item->product->sale_price);

        return view('livewire.cart-panel', [
            'items' => $items,
            'subtotal' => $subtotal,
        ]);
    }
}
