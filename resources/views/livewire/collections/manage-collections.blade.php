<div class="space-y-6">
    <x-dashboard.page-header
        heading="{{ __('Collections') }}"
        subheading="{{ __('Organize your content into categories and subcategories.') }}"
    >
        <x-slot:actions>
            <flux:button variant="primary" icon="plus" wire:click="createCollection">
                {{ __('Add Collection') }}
            </flux:button>
        </x-slot:actions>
    </x-dashboard.page-header>

    <x-dashboard.data-table
        :paginator="$collections"
        :search="$search"
        search-placeholder="{{ __('Search by name or slug...') }}"
    >
        <flux:table.columns>
            <flux:table.column sortable :sorted="$sortField === 'name'" :direction="$sortDirection" wire:click="sortBy('name')">{{ __('Collection') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'parent_id'" :direction="$sortDirection" wire:click="sortBy('parent_id')">{{ __('Parent') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'sort_order'" :direction="$sortDirection" wire:click="sortBy('sort_order')">{{ __('Order') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sortField === 'created_at'" :direction="$sortDirection" wire:click="sortBy('created_at')">{{ __('Created') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($collections as $collection)
                <flux:table.row :key="$collection->id">
                    <flux:table.cell class="flex items-center gap-3">
                        <div class="size-10 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 shrink-0">
                            @if ($collection->image_url)
                                <img src="{{ $collection->image_url }}" class="w-full h-full object-cover" alt="{{ $collection->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-zinc-100 dark:bg-zinc-900 text-zinc-400 dark:text-zinc-500">
                                    <flux:icon.folder class="size-5" />
                                </div>
                            @endif
                        </div>
                        <div class="grid">
                            <span class="font-medium text-zinc-900 dark:text-white">{{ $collection->name }}</span>
                            @if ($collection->description)
                                <span class="text-xs text-zinc-500 dark:text-zinc-400 truncate max-w-[250px]">{{ $collection->description }}</span>
                            @endif
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-600 dark:text-zinc-300">
                        {{ $collection->parent?->name ?? '-' }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" inset="top bottom" color="zinc">
                            {{ $collection->sort_order }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ $collection->created_at->format('M d, Y') }}
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center justify-end gap-2">
                            <flux:button variant="ghost" size="sm" icon="squares-plus" :href="route('collections.products', $collection)" />
                            <flux:button variant="ghost" size="sm" icon="pencil-square" wire:click="editCollection('{{ $collection->id }}')" />
                            <flux:button variant="ghost" size="sm" icon="trash" wire:click="confirmDeleteCollection('{{ $collection->id }}')" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center py-12 text-zinc-500 dark:text-zinc-400">
                        {{ __('No collections found matching your search.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </x-dashboard.data-table>

    <!-- Collection Form Modal (Create / Edit) -->
    <flux:modal
        name="collection-form-modal"
        class="max-w-2xl md:min-w-[600px]"
        wire:model="showingCollectionModal"
    >
        <form wire:submit.prevent="saveCollection" class="space-y-6">
            <div class="space-y-2">
                <flux:heading size="lg">{{ $form->collection ? __('Edit Collection') : __('Add Collection') }}</flux:heading>
                <flux:text>{{ __('Fill in the collection details below.') }}</flux:text>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input wire:model="form.name" :label="__('Name')" required autofocus />
                <flux:input wire:model="form.slug" :label="__('Slug')" required />
            </div>

            <flux:select wire:model="form.parent_id" :label="__('Parent Collection')" placeholder="{{ __('None (top-level)') }}">
                @foreach ($parentCollections as $parent)
                    <flux:select.option value="{{ $parent->id }}">{{ $parent->name }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <flux:input type="file" wire:model="uploadedImage" accept="image/*" :label="__('Image')" />
                @error('uploadedImage') <flux:error>{{ $message }}</flux:error> @enderror
                @if ($form->image)
                    <div class="mt-2 flex items-center gap-3">
                        <img src="{{ $form->image }}" class="size-12 rounded object-cover" alt="">
                        <button type="button" wire:click="$set('form.image', null)" class="text-xs text-red-500 hover:underline">{{ __('Remove') }}</button>
                    </div>
                @endif
                <flux:input type="number" wire:model="form.sort_order" :label="__('Sort Order')" required min="0" />
            </div>

            <flux:textarea wire:model="form.description" :label="__('Description')" rows="3" />

            <div class="flex gap-3 justify-end">
                <flux:button variant="outline" wire:click="$set('showingCollectionModal', false)">{{ __('Cancel') }}</flux:button>
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </flux:modal>

    <!-- Delete Confirmation Modal -->
    <x-dashboard.delete-modal
        show="showingDeleteModal"
        title="{{ __('Delete Collection') }}"
        description="{{ __('Are you sure you want to permanently delete this collection? All subcategories will also be deleted. This action cannot be undone.') }}"
        action="deleteCollection"
    />
</div>
