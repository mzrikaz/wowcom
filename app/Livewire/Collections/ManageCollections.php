<?php

namespace App\Livewire\Collections;

use App\Contracts\Services\CollectionServiceInterface;
use App\Livewire\Forms\CollectionForm;
use App\Models\Collection;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Manage Collections')]
class ManageCollections extends Component
{
    use WithPagination;

    public CollectionForm $form;

    public string $search = '';

    public string $sortField = 'sort_order';

    public string $sortDirection = 'asc';

    public bool $showingCollectionModal = false;

    public bool $showingDeleteModal = false;

    public ?string $deletingCollectionId = null;

    /**
     * Get the collection service instance.
     */
    protected function collectionService(): CollectionServiceInterface
    {
        return App::make(CollectionServiceInterface::class);
    }

    /**
     * Reset pagination when search query updates.
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Auto-generate slug when name is updated.
     */
    public function updatedFormName(string $value): void
    {
        if (empty($this->form->slug)) {
            $this->form->slug = Str::slug($value);
        }
    }

    /**
     * Sort by the given field.
     */
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    /**
     * Open modal to create a new collection.
     */
    public function createCollection(): void
    {
        $this->form->reset();
        $this->showingCollectionModal = true;
    }

    /**
     * Open modal to edit an existing collection.
     */
    public function editCollection(Collection $collection): void
    {
        $this->form->reset();
        $this->form->setCollection($collection);
        $this->showingCollectionModal = true;
    }

    /**
     * Save the collection (create or update).
     */
    public function saveCollection(): void
    {
        $isUpdate = $this->form->collection !== null;

        if ($isUpdate) {
            $this->form->update();
            Flux::toast(variant: 'success', text: __('Collection updated successfully.'));
        } else {
            $this->form->store();
            Flux::toast(variant: 'success', text: __('Collection created successfully.'));
        }

        $this->showingCollectionModal = false;
    }

    /**
     * Prompt for collection deletion.
     */
    public function confirmDeleteCollection(string $id): void
    {
        $this->deletingCollectionId = $id;
        $this->showingDeleteModal = true;
    }

    /**
     * Delete the collection via the service layer.
     */
    public function deleteCollection(): void
    {
        if ($this->deletingCollectionId) {
            $this->collectionService()->delete($this->deletingCollectionId);
            Flux::toast(variant: 'success', text: __('Collection deleted successfully.'));
            $this->deletingCollectionId = null;
            $this->showingDeleteModal = false;
        }
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $collections = $this->collectionService()->list([
            'search' => $this->search,
            'sortField' => $this->sortField,
            'sortDirection' => $this->sortDirection,
            'perPage' => 10,
        ]);

        $parentCollections = Collection::query()
            ->when($this->form->collection, fn ($q) => $q->where('id', '!=', $this->form->collection->id))
            ->orderBy('name')
            ->get();

        return view('livewire.collections.manage-collections', [
            'collections' => $collections,
            'parentCollections' => $parentCollections,
        ]);
    }
}
