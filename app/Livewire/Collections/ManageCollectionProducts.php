<?php

namespace App\Livewire\Collections;

use App\Models\Collection;
use App\Models\Product;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Collection Products')]
class ManageCollectionProducts extends Component
{
    use WithPagination;

    public Collection $collection;

    public string $search = '';

    /** @var array<string> */
    public array $selectedProductIds = [];

    public function mount(Collection $collection): void
    {
        $this->collection = $collection;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function addProducts(): void
    {
        if (empty($this->selectedProductIds)) {
            return;
        }

        $this->collection->products()->syncWithoutDetaching($this->selectedProductIds);
        $this->selectedProductIds = [];

        Flux::toast(variant: 'success', text: __('Products added to collection.'));
    }

    public function removeProduct(string $productId): void
    {
        $this->collection->products()->detach($productId);

        Flux::toast(variant: 'success', text: __('Product removed from collection.'));
    }

    public function render(): View
    {
        $collectionProducts = $this->collection->products()
            ->paginate(10);

        $availableProducts = Product::query()
            ->whereNotIn('id', $this->collection->products()->pluck('products.id'))
            ->when($this->search, fn ($q) => $q->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('sku', 'like', '%'.$this->search.'%');
            }))
            ->orderBy('name')
            ->get();

        return view('livewire.collections.manage-collection-products', [
            'collectionProducts' => $collectionProducts,
            'availableProducts' => $availableProducts,
        ]);
    }
}
