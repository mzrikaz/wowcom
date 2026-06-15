@props([
    'show' => false,
    'title' => __('Confirm Deletion'),
    'description' => __('Are you sure you want to permanently delete this item? This action cannot be undone.'),
    'action' => '',
    'loading' => false,
])

<flux:modal
    name="delete-modal"
    class="max-w-md md:min-w-md"
    wire:model="{{ $show }}"
>
    <div class="space-y-6">
        <div class="space-y-2">
            <flux:heading size="lg">{{ $title }}</flux:heading>
            <flux:text>
                {{ $description }}
            </flux:text>
        </div>

        <div class="flex gap-3 justify-end">
            <flux:button variant="outline" wire:click="$set('{{ $show }}', false)">
                {{ __('Cancel') }}
            </flux:button>

            <flux:button
                variant="danger"
                wire:click="{{ $action }}"
                :loading="$loading"
            >
                {{ __('Delete') }}
            </flux:button>
        </div>
    </div>
</flux:modal>
