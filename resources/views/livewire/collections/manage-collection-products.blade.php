<div class="space-y-6">
    <x-dashboard.page-header
        heading="{{ $collection->name }}"
        subheading="{{ __('Manage products in this collection.') }}"
    >
        <x-slot:actions>
            <flux:button variant="outline" icon="arrow-left" :href="route('collections.index')">
                {{ __('Back to Collections') }}
            </flux:button>
        </x-slot:actions>
    </x-dashboard.page-header>

    {{-- Add Products --}}
    <flux:card class="space-y-4">
        <flux:heading size="lg">{{ __('Add Products') }}</flux:heading>

        <flux:input wire:model.live.debounce.150ms="search" placeholder="{{ __('Search by name or SKU...') }}" icon="magnifying-glass" />

        @if ($availableProducts->isNotEmpty())
            <div class="space-y-2 max-h-64 overflow-y-auto">
                @foreach ($availableProducts as $product)
                    <label class="flex items-center gap-3 p-2 rounded-lg hover:bg-zinc-50 dark:hover:bg-zinc-800 cursor-pointer">
                        <flux:checkbox wire:model.live="selectedProductIds" value="{{ $product->id }}" />
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="size-8 rounded shrink-0 overflow-hidden bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700">
                                @if ($product->images)
                                    <img src="{{ $product->image_urls[0] }}" class="w-full h-full object-cover" alt="">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <span class="font-medium text-sm text-zinc-900 dark:text-white block truncate">{{ $product->name }}</span>
                                <span class="text-xs text-zinc-500 font-mono">{{ $product->sku }}</span>
                            </div>
                        </div>
                        <span class="text-sm font-medium shrink-0">${{ number_format($product->sale_price, 2) }}</span>
                    </label>
                @endforeach
            </div>

            <flux:button variant="primary" wire:click="addProducts" :disabled="empty($selectedProductIds)">
                {{ __('Add Selected') }}
                @if (!empty($selectedProductIds))
                    ({{ count($selectedProductIds) }})
                @endif
            </flux:button>
        @else
            <flux:text class="text-zinc-500">{{ $search ? __('No products found matching your search.') : __('All products are already in this collection.') }}</flux:text>
        @endif
    </flux:card>

    {{-- Current Products --}}
    <x-dashboard.data-table :paginator="$collectionProducts">
        <flux:table.columns>
            <flux:table.column>{{ __('Product') }}</flux:table.column>
            <flux:table.column>{{ __('SKU') }}</flux:table.column>
            <flux:table.column>{{ __('Price') }}</flux:table.column>
            <flux:table.column>{{ __('Stock') }}</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($collectionProducts as $product)
                <flux:table.row :key="$product->id">
                    <flux:table.cell class="flex items-center gap-3">
                        <div class="size-10 rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 shrink-0">
                            @if ($product->images)
                                <img src="{{ $product->image_urls[0] }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                    <flux:icon.photo class="size-5" />
                                </div>
                            @endif
                        </div>
                        <span class="font-medium text-zinc-900 dark:text-white">{{ $product->name }}</span>
                    </flux:table.cell>
                    <flux:table.cell class="font-mono text-xs">{{ $product->sku ?? '-' }}</flux:table.cell>
                    <flux:table.cell>${{ number_format($product->sale_price, 2) }}</flux:table.cell>
                    <flux:table.cell>
                        @if ($product->stock_quantity === 0)
                            <flux:badge color="red" size="sm" inset="top bottom">{{ __('Out of Stock') }}</flux:badge>
                        @else
                            <flux:badge color="green" size="sm" inset="top bottom">{{ $product->stock_quantity }}</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex justify-end">
                            <flux:button variant="ghost" size="sm" icon="trash" wire:click="removeProduct('{{ $product->id }}')" wire:confirm="{{ __('Remove this product from the collection?') }}" />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center py-12 text-zinc-500 dark:text-zinc-400">
                        {{ __('No products in this collection yet.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </x-dashboard.data-table>
</div>
