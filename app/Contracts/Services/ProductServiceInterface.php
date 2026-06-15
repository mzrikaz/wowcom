<?php

namespace App\Contracts\Services;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    /**
     * Get paginated, filtered, and sorted products.
     *
     * @param  array{search?: string, sortField?: string, sortDirection?: string, perPage?: int}  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator;

    /**
     * Create a new product.
     */
    public function create(array $data): Product;

    /**
     * Update an existing product.
     */
    public function update(Product $product, array $data): Product;

    /**
     * Delete a product by ID.
     */
    public function delete(string $id): void;

    /**
     * Find a product by ID.
     */
    public function findById(string $id): ?Product;
}
