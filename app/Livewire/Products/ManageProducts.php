<?php

namespace App\Livewire\Products;

use App\Actions\ImageUploadAction;
use App\Contracts\Services\ProductServiceInterface;
use App\Livewire\Forms\ProductForm;
use App\Models\Collection;
use App\Models\Product;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Title('Manage Products')]
class ManageProducts extends Component
{
    use WithFileUploads, WithPagination;

    public ProductForm $form;

    public string $search = '';

    public string $sortField = 'created_at';

    public string $sortDirection = 'desc';

    public bool $showingProductModal = false;

    public bool $showingDeleteModal = false;

    public ?string $deletingProductId = null;

    #[Validate(['uploadedImages.*' => 'image|max:10240'])]
    public array $uploadedImages = [];

    /**
     * Get the product service instance.
     */
    protected function productService(): ProductServiceInterface
    {
        return App::make(ProductServiceInterface::class);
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
     * Open modal to create a new product.
     */
    public function createProduct(): void
    {
        $this->form->reset();
        $this->uploadedImages = [];
        $this->showingProductModal = true;
    }

    /**
     * Open modal to edit an existing product.
     */
    public function editProduct(Product $product): void
    {
        $this->form->reset();
        $this->form->setProduct($product);
        $this->uploadedImages = [];
        $this->showingProductModal = true;
    }

    /**
     * Save the product (create or update).
     */
    public function saveProduct(): void
    {
        $isUpdate = $this->form->product !== null;

        if ($isUpdate) {
            $this->form->update();
            Flux::toast(variant: 'success', text: __('Product updated successfully.'));
        } else {
            $this->form->store();
            Flux::toast(variant: 'success', text: __('Product created successfully.'));
        }

        $this->showingProductModal = false;
    }

    /**
     * Prompt for product deletion.
     */
    public function confirmDeleteProduct(string $id): void
    {
        $this->deletingProductId = $id;
        $this->showingDeleteModal = true;
    }

    /**
     * Delete the product via the service layer.
     */
    public function deleteProduct(): void
    {
        if ($this->deletingProductId) {
            $this->productService()->delete($this->deletingProductId);
            Flux::toast(variant: 'success', text: __('Product deleted successfully.'));
            $this->deletingProductId = null;
            $this->showingDeleteModal = false;
        }
    }

    /**
     * Upload and process selected images.
     */
    public function uploadImages(ImageUploadAction $action): void
    {
        $this->validateOnly('uploadedImages');

        foreach ($this->uploadedImages as $file) {
            $path = $action->execute($file, 'products');
            $this->form->images[] = $path;
        }

        $this->uploadedImages = [];
    }

    /**
     * Remove an image from the list.
     */
    public function removeImage(int $index): void
    {
        if (isset($this->form->images[$index])) {
            unset($this->form->images[$index]);
            $this->form->images = array_values($this->form->images);
        }
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        $products = $this->productService()->list([
            'search' => $this->search,
            'sortField' => $this->sortField,
            'sortDirection' => $this->sortDirection,
            'perPage' => 10,
        ]);

        return view('livewire.products.manage-products', [
            'products' => $products,
            'collections' => Collection::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
