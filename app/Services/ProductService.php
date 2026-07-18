<?php

namespace App\Services;

use App\Contracts\Services\ProductServiceInterface;
use App\Jobs\GenerateProductContentJob;
use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService implements ProductServiceInterface
{
    /**
     * Get paginated, filtered, and sorted products.
     *
     * @param  array{search?: string, sortField?: string, sortDirection?: string, perPage?: int}  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? '';
        $sortField = $filters['sortField'] ?? 'created_at';
        $sortDirection = $filters['sortDirection'] ?? 'desc';
        $perPage = $filters['perPage'] ?? 10;

        return Product::query()
            ->when($search, fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            }))
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);
    }

    /**
     * Create a new product.
     */
    public function create(array $data): Product
    {
        if (($data['regular_price'] ?? '') === '') {
            $data['regular_price'] = null;
        }

        $product = Product::create($data);

        GenerateProductContentJob::dispatch($product->id);

        return $product;
    }

    /**
     * Update an existing product.
     */
    public function update(Product $product, array $data): Product
    {
        if (($data['regular_price'] ?? '') === '') {
            $data['regular_price'] = null;
        }

        $product->update($data);

        return $product;
    }

    /**
     * Delete a product by ID.
     */
    public function delete(string $id): void
    {
        Product::destroy($id);
    }

    /**
     * Find a product by ID.
     */
    public function findById(string $id): ?Product
    {
        return Product::find($id);
    }
}
