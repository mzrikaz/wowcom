<?php

namespace App\Services;

use App\Contracts\Services\CollectionServiceInterface;
use App\Models\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CollectionService implements CollectionServiceInterface
{
    /**
     * Get paginated, filtered, and sorted collections.
     *
     * @param  array{search?: string, sortField?: string, sortDirection?: string, perPage?: int}  $filters
     */
    public function list(array $filters = []): LengthAwarePaginator
    {
        $search = $filters['search'] ?? '';
        $sortField = $filters['sortField'] ?? 'sort_order';
        $sortDirection = $filters['sortDirection'] ?? 'asc';
        $perPage = $filters['perPage'] ?? 10;

        return Collection::query()
            ->when($search, fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            }))
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);
    }

    /**
     * Create a new collection.
     */
    public function create(array $data): Collection
    {
        if (($data['parent_id'] ?? '') === '') {
            $data['parent_id'] = null;
        }

        if (($data['image'] ?? '') === '') {
            $data['image'] = null;
        }

        return Collection::create($data);
    }

    /**
     * Update an existing collection.
     */
    public function update(Collection $collection, array $data): Collection
    {
        if (($data['parent_id'] ?? '') === '') {
            $data['parent_id'] = null;
        }

        if (($data['image'] ?? '') === '') {
            $data['image'] = null;
        }

        $collection->update($data);

        return $collection;
    }

    /**
     * Delete a collection by ID.
     */
    public function delete(string $id): void
    {
        Collection::destroy($id);
    }

    /**
     * Find a collection by ID.
     */
    public function findById(string $id): ?Collection
    {
        return Collection::find($id);
    }
}
