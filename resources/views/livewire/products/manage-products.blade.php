<div class="space-y-6">
    <x-dashboard.page-header
        heading="{{ __('Products') }}"
        subheading="{{ __('Manage your product catalog, prices, and stock inventory.') }}"
    >
        <x-slot:actions>
            <flux:button variant="primary" icon="plus" wire:click="createProduct">
                {{ __('Add Product') }}
            </flux:button>
        </x-slot:actions>
    </x-dashboard.page-header>

    <x-dashboard.data-table
        :paginator="$products"
        :search="$search"
        search-placeholder="{{ __('Search by name, SKU, or slug...') }}"
    >
        <flux:table.columns>
            <flux:table.column sortable :sorted="$sortField === 'name'" :direction="$sortDirection" wire:click="sortBy('name')">{{ __('Product') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'sku'" :direction="$sortDirection" wire:click="sortBy('sku')">{{ __('SKU') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'sale_price'" :direction="$sortDirection" wire:click="sortBy('sale_price')">{{ __('Price') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'stock_quantity'" :direction="$sortDirection" wire:click="sortBy('stock_quantity')">{{ __('Stock') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'created_at'" :direction="$sortDirection" wire:click="sortBy('created_at')">{{ __('Created') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($products as $product)
                <flux:table.row :key="$product->id">
                    <flux:table.cell class="flex items-center gap-3">
                        <div class="size-10 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 shrink-0">
                            @if ($product->images && count($product->images) > 0)
                                <img src="{{ $product->image_urls[0] }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-zinc-100 dark:bg-zinc-900 text-zinc-400 dark:text-zinc-500">
                                    <flux:icon.photo class="size-5" />
                                </div>
                            @endif
                        </div>
                        <div class="grid">
                            <span class="font-medium text-zinc-900 dark:text-white">{{ $product->name }}</span>
                            <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-[250px]">{{ $product->short_description }}</span>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="font-mono text-xs">{{ $product->sku ?? '-' }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="grid">
                            <span class="font-medium text-zinc-900 dark:text-white">${{ number_format($product->sale_price, 2) }}</span>
                            @if ($product->regular_price)
                                <span class="text-xs text-zinc-400 dark:text-zinc-500 line-through">${{ number_format($product->regular_price, 2) }}</span>
                            @endif
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        @if ($product->stock_quantity === 0)
                            <flux:badge color="red" size="sm" inset="top bottom">{{ __('Out of Stock') }}</flux:badge>
                        @elseif ($product->stock_quantity <= 5)
                            <flux:badge color="amber" size="sm" inset="top bottom">{{ __('Low Stock (:qty)', ['qty' => $product->stock_quantity]) }}</flux:badge>
                        @else
                            <flux:badge color="green" size="sm" inset="top bottom">{{ __('In Stock (:qty)', ['qty' => $product->stock_quantity]) }}</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ $product->created_at->format('M d, Y') }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center justify-end gap-2">
                            <flux:button variant="ghost" size="sm" icon="pencil-square" wire:click="editProduct('{{ $product->id }}')" />
                            <flux:button variant="ghost" size="sm" icon="trash" wire:click="confirmDeleteProduct('{{ $product->id }}')" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="6" class="text-center py-12 text-zinc-500 dark:text-zinc-400">
                        {{ __('No products found matching your search.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </x-dashboard.data-table>

    <!-- Product Form Modal (Create / Edit) -->
    <flux:modal
        name="product-form-modal"
        class="max-w-2xl md:min-w-[600px]"
        wire:model="showingProductModal"
    >
        <form wire:submit.prevent="saveProduct" class="space-y-6">
            <div class="space-y-2">
                <flux:heading size="lg">{{ $form->product ? __('Edit Product') : __('Add Product') }}</flux:heading>
                <flux:text>{{ __('Fill in the product details below.') }}</flux:text>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input wire:model.live.blur="form.name" :label="__('Name')" required autofocus />
                <flux:input wire:model="form.slug" :label="__('Slug')" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input wire:model="form.sku" :label="__('SKU')" />
                <flux:input type="number" wire:model="form.stock_quantity" :label="__('Stock Quantity')" required />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input type="number" step="0.01" wire:model="form.sale_price" :label="__('Sale Price')" required />
                <flux:input type="number" step="0.01" wire:model="form.regular_price" :label="__('Regular Price')" />
            </div>

            <flux:textarea wire:model="form.short_description" :label="__('Short Description')" rows="2" />

            <div
                x-data="{
                    value: @entangle('form.description'),
                    init() {
                        this.$refs.editor.addEventListener('trix-initialize', () => {
                            if (this.value) {
                                this.$refs.editor.editor.loadHTML(this.value)
                            }
                        })
                        this.$refs.editor.addEventListener('trix-change', () => {
                            this.value = this.$refs.editor.value
                        })
                        this.$watch('value', val => {
                            if (this.$refs.editor.value !== val) {
                                this.$refs.editor.editor.loadHTML(val ?? '')
                            }
                        })
                    }
                }"
            >
                <flux:label>{{ __('Description') }}</flux:label>
                <input id="trix-description" type="hidden">
                <trix-editor
                    x-ref="editor"
                    input="trix-description"
                    class="mt-1 block w-full rounded-lg border border-zinc-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none"
                ></trix-editor>
            </div>

            <!-- Product Images -->
            <div class="space-y-3">
                <flux:label>{{ __('Product Images') }}</flux:label>

                @if (count($form->images) > 0)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach ($form->images as $index => $imageUrl)
                            <div class="relative group aspect-square border border-zinc-200 dark:border-zinc-700 rounded-lg overflow-hidden bg-zinc-50 dark:bg-zinc-800">
                                <img src="{{ Storage::disk('public')->url($imageUrl) }}" class="w-full h-full object-cover" alt="{{ __('Product image') }}">
                                <button type="button" wire:click="removeImage({{ $index }})" class="absolute top-1 right-1 p-1 bg-red-600 hover:bg-red-700 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                                    <flux:icon.x-mark class="size-3" />
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <flux:text class="text-xs text-zinc-500">{{ __('No images added yet.') }}</flux:text>
                @endif

                <div class="flex gap-2 items-end">
                    <div class="flex-1">
                        <flux:input type="file" wire:model="uploadedImages" multiple accept="image/*" :label="__('Upload Images')" />
                    </div>
                    <flux:button type="button" wire:click="uploadImages" icon="arrow-up-tray" wire:loading.attr="disabled">{{ __('Upload') }}</flux:button>
                </div>
                <div wire:loading wire:target="uploadedImages,uploadImages" class="text-xs text-zinc-500">{{ __('Processing…') }}</div>
                @error('uploadedImages.*') <flux:error>{{ $message }}</flux:error> @enderror
            </div>

            @if ($collections->isNotEmpty())
                <div class="space-y-2">
                    <flux:label>{{ __('Collections') }}</flux:label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto rounded-lg border border-zinc-200 dark:border-zinc-700 p-3">
                        @foreach ($collections as $collection)
                            <div class="flex items-center gap-2 text-sm group">
                                <label class="flex items-center gap-2 flex-1 cursor-pointer">
                                    <flux:checkbox wire:model="form.collectionIds" value="{{ $collection->id }}" />
                                    <span>{{ $collection->name }}</span>
                                </label>
                                @if (in_array($collection->id, $form->collectionIds))
                                    @if ($form->primaryCollectionId === $collection->id)
                                        <span class="text-xs text-amber-500 font-medium shrink-0">★ {{ __('Primary') }}</span>
                                    @else
                                        <button type="button" wire:click="$set('form.primaryCollectionId', '{{ $collection->id }}')" class="text-xs text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 hidden group-hover:inline shrink-0">{{ __('Make primary') }}</button>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex gap-3 justify-end">
                <flux:button variant="outline" wire:click="$set('showingProductModal', false)">{{ __('Cancel') }}</flux:button>
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Delete Confirmation Modal -->
    <x-dashboard.delete-modal
        show="showingDeleteModal"
        title="{{ __('Delete Product') }}"
        description="{{ __('Are you sure you want to permanently delete this product? This action cannot be undone.') }}"
        action="deleteProduct"
    />
</div>
