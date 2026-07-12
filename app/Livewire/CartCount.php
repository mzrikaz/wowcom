<?php

namespace App\Livewire;

use App\Contracts\Services\CartServiceInterface;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class CartCount extends Component
{
    public int $count = 0;

    public function mount(): void
    {
        $this->count = app(CartServiceInterface::class)->count();
    }

    #[On('cart:updated')]
    public function refresh(): void
    {
        $this->count = app(CartServiceInterface::class)->count();
    }

    public function render(): View
    {
        return view('livewire.cart-count');
    }
}
