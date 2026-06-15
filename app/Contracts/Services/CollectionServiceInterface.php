<?php

namespace App\Contracts\Services;

use App\Models\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface CollectionServiceInterface
{
    /**
     * Get paginated, filtered, and sorted collections.
     *
     * @param  array{search?: string, sortField?: string, sortDirection?: string, perPage?: int}  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator;

    /**
     * Create a new collection.
     */
    public function create(array $data): Collection;

    /**
     * Update an existing collection.
     */
    public function update(Collection $collection, array $data): Collection;

    /**
     * Delete a collection by ID.
     */
    public function delete(string $id): void;

    /**
     * Find a collection by ID.
     */
    public function findById(string $id): ?Collection;
}
