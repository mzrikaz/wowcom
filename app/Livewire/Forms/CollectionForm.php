<?php

namespace App\Livewire\Forms;

use App\Contracts\Services\CollectionServiceInterface;
use App\Models\Collection;
use Livewire\Form;

class CollectionForm extends Form
{
    public ?Collection $collection = null;

    public string $name = '';

    public string $slug = '';

    public ?string $description = '';

    public ?string $image = '';

    public ?string $parent_id = '';

    public int $sort_order = 0;

    /**
     * Get validation rules.
     */
    public function rules(): array
    {
        $collectionId = $this->collection?->id;

        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|alpha_dash|unique:collections,slug'.($collectionId ? ",$collectionId,id" : ''),
            'description' => 'nullable|string',
            'image' => 'nullable|string|url',
            'parent_id' => 'nullable|exists:collections,id',
            'sort_order' => 'required|integer|min:0',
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

        if (($validated['parent_id'] ?? '') === '') {
            $validated['parent_id'] = null;
        }

        if (($validated['image'] ?? '') === '') {
            $validated['image'] = null;
        }

        return $validated;
    }

    /**
     * Set form fields based on a Collection model.
     */
    public function setCollection(Collection $collection): void
    {
        $this->collection = $collection;

        $this->name = $collection->name;
        $this->slug = $collection->slug;
        $this->description = $collection->description;
        $this->image = $collection->image;
        $this->parent_id = $collection->parent_id;
        $this->sort_order = $collection->sort_order;
    }

    /**
     * Create a new collection via the service layer.
     */
    public function store(): Collection
    {
        $data = $this->getValidatedData();

        $collection = app(CollectionServiceInterface::class)->create($data);

        $this->reset();

        return $collection;
    }

    /**
     * Update the existing collection via the service layer.
     */
    public function update(): Collection
    {
        $data = $this->getValidatedData();

        $collection = app(CollectionServiceInterface::class)->update($this->collection, $data);

        $this->reset();

        return $collection;
    }
}
