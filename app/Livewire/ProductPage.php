<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.storefront')]
class ProductPage extends Component
{
    public Product $product;

    public function mount(string $slug): void
    {
        $this->product = Product::with(['primaryCollection' => fn ($q) => $q->with('parent.parent')])
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function render(): View
    {
        return view('livewire.product-page')->title($this->product->name.' - '.config('app.name'));
    }
}
