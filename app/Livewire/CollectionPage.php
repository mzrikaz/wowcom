<?php

namespace App\Livewire;

use App\Models\Collection;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Layout('layouts.storefront')]
class CollectionPage extends Component
{
    use WithPagination;

    public Collection $collection;

    /** @var Collection[] */
    public array $ancestors = [];

    public function mount(string $path): void
    {
        $segments = array_filter(explode('/', $path));

        $parent = null;
        $collection = null;

        foreach ($segments as $slug) {
            $collection = Collection::where('slug', $slug)
                ->where('parent_id', $parent?->id)
                ->first();

            if (! $collection) {
                throw new NotFoundHttpException;
            }

            if ($parent) {
                $this->ancestors[] = $parent;
            }

            $parent = $collection;
        }

        $this->collection = $collection;
    }

    public function render(): View
    {
        $products = $this->collection->products()
            ->where('stock_quantity', '>', 0)
            ->paginate(12);

        $subCollections = $this->collection->children()
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        return view('livewire.collection-page', [
            'products' => $products,
            'subCollections' => $subCollections,
        ])->title($this->collection->name);
    }
}
