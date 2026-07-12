<div class="max-w-2xl mx-auto px-4 py-10 space-y-8">

    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-5">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-zinc-400 uppercase tracking-wider">Order</p>
                <h1 class="text-xl font-bold font-mono">{{ $order->order_number }}</h1>
            </div>
            <div class="text-right">
                <span @class([
                    'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold',
                    'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' => $order->status->value === 'pending',
                    'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' => $order->status->value === 'processing',
                    'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-400' => $order->status->value === 'shipped',
                    'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400' => $order->status->value === 'delivered',
                    'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400' => $order->status->value === 'cancelled',
                    'bg-zinc-100 text-zinc-800 dark:bg-zinc-800 dark:text-zinc-400' => $order->status->value === 'refunded',
                ])>{{ $order->status->label() }}</span>
                <p class="text-xs text-zinc-400 mt-1">{{ $order->created_at->format('M d, Y') }}</p>
            </div>
        </div>

        {{-- Items --}}
        <div class="divide-y divide-zinc-100 dark:divide-zinc-800">
            @foreach ($order->items as $item)
                <div class="flex gap-4 py-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium">{{ $item->product_name }}</p>
                        @if ($item->product_sku)
                            <p class="text-xs text-zinc-400 font-mono">{{ $item->product_sku }}</p>
                        @endif
                        <p class="text-xs text-zinc-500">Qty: {{ $item->quantity }} × ${{ number_format($item->unit_price, 2) }}</p>
                    </div>
                    <span class="text-sm font-semibold">${{ number_format($item->subtotal, 2) }}</span>
                </div>
            @endforeach
        </div>

        {{-- Totals --}}
        <div class="border-t border-zinc-200 dark:border-zinc-800 pt-3 space-y-1 text-sm">
            <div class="flex justify-between text-zinc-500">
                <span>Subtotal</span>
                <span>${{ number_format($order->subtotal, 2) }}</span>
            </div>
            @if ($order->shipping_fee > 0)
                <div class="flex justify-between text-zinc-500">
                    <span>Shipping</span>
                    <span>${{ number_format($order->shipping_fee, 2) }}</span>
                </div>
            @endif
            @if ($order->discount > 0)
                <div class="flex justify-between text-green-600">
                    <span>Discount</span>
                    <span>−${{ number_format($order->discount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between font-semibold text-base pt-1">
                <span>Total</span>
                <span>${{ number_format($order->total, 2) }}</span>
            </div>
        </div>

        {{-- Payment & Shipping info --}}
        <div class="grid sm:grid-cols-2 gap-4 border-t border-zinc-200 dark:border-zinc-800 pt-4">
            <div>
                <p class="text-xs text-zinc-400 uppercase tracking-wider mb-1">Payment</p>
                <p class="text-sm font-medium">{{ $order->payment_method->label() }}</p>
                <span @class([
                    'inline-flex items-center mt-1 px-2 py-0.5 rounded-full text-xs font-medium',
                    'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400' => $order->payment_status->value === 'unpaid',
                    'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' => $order->payment_status->value === 'paid',
                    'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' => $order->payment_status->value === 'failed',
                    'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-400' => $order->payment_status->value === 'refunded',
                ])>{{ $order->payment_status->label() }}</span>
            </div>
            <div>
                <p class="text-xs text-zinc-400 uppercase tracking-wider mb-1">Ship To</p>
                <div class="text-sm text-zinc-600 dark:text-zinc-400">
                    <p class="font-medium text-zinc-900 dark:text-white">{{ $order->shipping_address['name'] }}</p>
                    <p>{{ $order->shipping_address['address_line_1'] }}</p>
                    @if (!empty($order->shipping_address['address_line_2']))
                        <p>{{ $order->shipping_address['address_line_2'] }}</p>
                    @endif
                    <p>{{ $order->shipping_address['city'] }}, {{ $order->shipping_address['state'] }} {{ $order->shipping_address['postal_code'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('home') }}" wire:navigate class="text-sm underline text-zinc-500 hover:text-zinc-900 dark:hover:text-white">
            ← Continue Shopping
        </a>
    </div>
</div>
