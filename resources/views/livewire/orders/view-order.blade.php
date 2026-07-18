<div class="space-y-6">
    <x-dashboard.page-header
        heading="{{ __('Order :number', ['number' => $order->order_number]) }}"
        subheading="{{ __('Placed on :date', ['date' => $order->created_at->format('M d, Y')]) }}"
    >
        <x-slot:actions>
            <flux:button variant="outline" icon="arrow-left" :href="route('orders.index')" wire:navigate>
                {{ __('Back to Orders') }}
            </flux:button>
        </x-slot:actions>
    </x-dashboard.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-4">
                <flux:heading size="lg">{{ __('Items') }}</flux:heading>
                <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($order->items as $item)
                        <div class="flex gap-4 py-3">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $item->product_name }}</p>
                                @if ($item->product_sku)
                                    <p class="text-xs text-zinc-400 font-mono">{{ $item->product_sku }}</p>
                                @endif
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('Qty: :qty × $:price', ['qty' => $item->quantity, 'price' => number_format($item->unit_price, 2)]) }}</p>
                            </div>
                            <span class="text-sm font-semibold text-zinc-900 dark:text-white">${{ number_format($item->subtotal, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-zinc-200 dark:border-zinc-800 pt-3 space-y-1 text-sm">
                    <div class="flex justify-between text-zinc-500 dark:text-zinc-400">
                        <span>{{ __('Subtotal') }}</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if ($order->shipping_fee > 0)
                        <div class="flex justify-between text-zinc-500 dark:text-zinc-400">
                            <span>{{ __('Shipping') }}</span>
                            <span>${{ number_format($order->shipping_fee, 2) }}</span>
                        </div>
                    @endif
                    @if ($order->discount > 0)
                        <div class="flex justify-between text-green-600">
                            <span>{{ __('Discount') }}</span>
                            <span>&minus;${{ number_format($order->discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between font-semibold text-base pt-1 text-zinc-900 dark:text-white">
                        <span>{{ __('Total') }}</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-2">
                <flux:heading size="lg">{{ __('Shipping Address') }}</flux:heading>
                <div class="text-sm text-zinc-600 dark:text-zinc-400">
                    <p class="font-medium text-zinc-900 dark:text-white">{{ $order->shipping_address['name'] }}</p>
                    @if (!empty($order->shipping_address['phone']))
                        <p>{{ $order->shipping_address['phone'] }}</p>
                    @endif
                    <p>{{ $order->shipping_address['address_line_1'] }}</p>
                    @if (!empty($order->shipping_address['address_line_2']))
                        <p>{{ $order->shipping_address['address_line_2'] }}</p>
                    @endif
                    <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['postal_code'] }}</p>
                    <p>{{ $order->shipping_address['country'] }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-4">
                <flux:heading size="lg">{{ __('Manage') }}</flux:heading>

                <flux:select wire:model.live="selectedStatus" :label="__('Order Status')">
                    @foreach ($statuses as $orderStatus)
                        <flux:select.option value="{{ $orderStatus->value }}">{{ $orderStatus->label() }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model.live="selectedPaymentStatus" :label="__('Payment Status')">
                    @foreach ($paymentStatuses as $paymentStatus)
                        <flux:select.option value="{{ $paymentStatus->value }}">{{ $paymentStatus->label() }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-1">
                <flux:heading size="lg" class="mb-2">{{ __('Payment') }}</flux:heading>
                <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $order->payment_method->label() }}</p>
                @if ($order->payhere_order_id)
                    <p class="text-xs text-zinc-400 font-mono">{{ $order->payhere_order_id }}</p>
                @endif
            </div>

            @if ($order->user)
                <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 p-6 space-y-1">
                    <flux:heading size="lg" class="mb-2">{{ __('Customer') }}</flux:heading>
                    <p class="text-sm font-medium text-zinc-900 dark:text-white">{{ $order->user->name }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $order->user->email }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
