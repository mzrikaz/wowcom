<div class="space-y-6">
    <x-dashboard.page-header
        heading="{{ __('Orders') }}"
        subheading="{{ __('View and manage customer orders.') }}"
    />

    <div class="flex justify-end">
        <flux:select wire:model.live="status" placeholder="{{ __('All Statuses') }}" class="w-48">
            <flux:select.option value="">{{ __('All Statuses') }}</flux:select.option>
            @foreach ($statuses as $orderStatus)
                <flux:select.option value="{{ $orderStatus->value }}">{{ $orderStatus->label() }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <x-dashboard.data-table
        :paginator="$orders"
        :search="$search"
        search-placeholder="{{ __('Search by order number...') }}"
    >
        <flux:table.columns>
            <flux:table.column class="px-6" sortable :sorted="$sortField === 'order_number'" :direction="$sortDirection" wire:click="sortBy('order_number')">{{ __('Order #') }}</flux:table.column>
            <flux:table.column class="px-6">{{ __('Customer') }}</flux:table.column>
            <flux:table.column class="px-6" sortable :sorted="$sortField === 'status'" :direction="$sortDirection" wire:click="sortBy('status')">{{ __('Status') }}</flux:table.column>
            <flux:table.column class="px-6" sortable :sorted="$sortField === 'payment_status'" :direction="$sortDirection" wire:click="sortBy('payment_status')">{{ __('Payment') }}</flux:table.column>
            <flux:table.column class="px-6" sortable :sorted="$sortField === 'total'" :direction="$sortDirection" wire:click="sortBy('total')">{{ __('Total') }}</flux:table.column>
            <flux:table.column class="px-6" sortable :sorted="$sortField === 'created_at'" :direction="$sortDirection" wire:click="sortBy('created_at')">{{ __('Date') }}</flux:table.column>
            <flux:table.column class="px-6"></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($orders as $order)
                <flux:table.row :key="$order->id">
                    <flux:table.cell class="px-6 font-mono text-xs">{{ $order->order_number }}</flux:table.cell>
                    <flux:table.cell class="px-6">{{ $order->user->name ?? __('Guest') }}</flux:table.cell>
                    <flux:table.cell class="px-6">
                        <flux:badge :color="$order->status->color()" size="sm" inset="top bottom">{{ $order->status->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="px-6">
                        <flux:badge :color="$order->payment_status->color()" size="sm" inset="top bottom">{{ $order->payment_status->label() }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell class="px-6 font-medium">${{ number_format($order->total, 2) }}</flux:table.cell>
                    <flux:table.cell class="px-6 text-xs text-zinc-500 dark:text-zinc-400">
                        {{ $order->created_at->format('M d, Y') }}
                    </flux:table.cell>
                    <flux:table.cell class="px-6">
                        <div class="flex items-center justify-end">
                            <flux:button variant="ghost" size="sm" icon="eye" :href="route('orders.view', $order)" wire:navigate />
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="px-6 text-center py-12 text-zinc-500 dark:text-zinc-400">
                        {{ __('No orders found matching your search.') }}
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </x-dashboard.data-table>
</div>
