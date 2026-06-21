<?php

namespace App\Livewire\Forms;

use App\Contracts\Services\ProductServiceInterface;
use App\Models\Product;
use Livewire\Form;

class ProductForm extends Form
{
    public ?Product $product = null;

    public string $name = '';

    public string $slug = '';

    public ?string $sku = '';

    public ?string $short_description = '';

    public ?string $description = '';

    public array $images = [];

    public string $sale_price = '';

    public ?string $regular_price = '';

    public int $stock_quantity = 0;

    /** @var array<string> */
    public array $collectionIds = [];

    public ?string $primaryCollectionId = null;

    /**
     * Get validation rules.
     */
    public function rules(): array
    {
        $productId = $this->product?->id;

        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|alpha_dash|unique:products,slug'.($productId ? ",$productId,id" : ''),
            'sku' => 'nullable|string|max:255|unique:products,sku'.($productId ? ",$productId,id" : ''),
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'required|url',
            'sale_price' => 'required|numeric|min:0',
            'regular_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ];
    }

    /**
     * Get the validated data, transforming empty strings to null where appropriate.
     *
     * @return array<string, mixed>
     */
    public function getValidatedData(): array
    {
        $validated = $this->validate();

        if (($validated['regular_price'] ?? '') === '') {
            $validated['regular_price'] = null;
        }

        return $validated;
    }

    /**
     * Set form fields based on a Product model.
     */
    public function setProduct(Product $product): void
    {
        $this->product = $product;

        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->sku = $product->sku;
        $this->short_description = $product->short_description;
        $this->description = $product->description;
        $this->images = $product->images ?? [];
        $this->sale_price = (string) $product->sale_price;
        $this->regular_price = $product->regular_price !== null ? (string) $product->regular_price : '';
        $this->stock_quantity = $product->stock_quantity;
        $this->collectionIds = $product->collections()->pluck('collections.id')->all();
        $this->primaryCollectionId = $product->collections()->wherePivot('is_primary', true)->value('collections.id');
    }

    /**
     * Create a new product via the service layer.
     */
    public function store(): Product
    {
        $data = $this->getValidatedData();

        $product = app(ProductServiceInterface::class)->create($data);

        $this->syncCollections($product);

        $this->reset();

        return $product;
    }

    /**
     * Update the existing product via the service layer.
     */
    public function update(): Product
    {
        $data = $this->getValidatedData();

        $product = app(ProductServiceInterface::class)->update($this->product, $data);

        $this->syncCollections($product);

        $this->reset();

        return $product;
    }

    /**
     * Build pivot sync data with is_primary flag.
     *
     * @return array<string, array<string, bool>>
     */
    protected function buildCollectionSyncData(): array
    {
        return collect($this->collectionIds)
            ->mapWithKeys(fn (string $id) => [
                $id => ['is_primary' => $id === $this->primaryCollectionId],
            ])
            ->all();
    }

    /**
     * Sync collections, clearing is_primary first to avoid unique constraint violations.
     */
    public function syncCollections(Product $product): void
    {
        // Clear existing primary before syncing to prevent unique index conflict
        $product->collections()->newPivotStatement()
            ->where('product_id', $product->id)
            ->update(['is_primary' => false]);

        $product->collections()->sync($this->buildCollectionSyncData());
    }
}
