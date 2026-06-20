<?php

namespace App\Livewire;

use App\Models\Collection;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Shop')]
#[Layout('layouts.storefront')]
class Storefront extends Component
{
    public function render(): View
    {
        $collections = Collection::query()
            ->whereNull('parent_id')
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        $featuredProducts = Product::query()
            ->where('stock_quantity', '>', 0)
            ->latest()
            ->limit(8)
            ->get();

        return view('livewire.storefront', [
            'collections' => $collections,
            'featuredProducts' => $featuredProducts,
        ]);
    }
}
