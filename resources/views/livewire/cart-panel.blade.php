<div>
    {{-- Backdrop --}}
    @if ($open)
        <div
            class="fixed inset-0 bg-black/40 z-40"
            wire:click="$set('open', false)"
        ></div>
    @endif

    {{-- Slide-over panel --}}
    <div
        class="fixed top-0 right-0 h-full w-full max-w-sm bg-white dark:bg-zinc-900 shadow-xl z-50 flex flex-col transition-transform duration-300 {{ $open ? 'translate-x-0' : 'translate-x-full' }}"
    >
        <div class="flex items-center justify-between px-5 py-4 border-b border-zinc-200 dark:border-zinc-800">
            <h2 class="font-semibold text-lg">{{ __('Your Cart') }}</h2>
            <button wire:click="$set('open', false)" class="text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        @if ($items->isEmpty())
            <div class="flex-1 flex items-center justify-center text-zinc-400 text-sm">
                {{ __('Your cart is empty.') }}
            </div>
        @else
            <div class="flex-1 overflow-y-auto px-5 py-4 space-y-4">
                @foreach ($items as $item)
                    <div class="flex gap-4">
                        {{-- Image --}}
                        <div class="size-16 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800 shrink-0">
                            @if ($item->product->images)
                                <img src="{{ $item->product->image_urls[0] }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>

                        {{-- Details --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium truncate">{{ $item->product->name }}</p>
                            <p class="text-sm text-zinc-500">${{ number_format($item->product->sale_price, 2) }}</p>

                            {{-- Quantity controls --}}
                            <div class="flex items-center gap-2 mt-2">
                                <button
                                    wire:click="update('{{ $item->product_id }}', {{ $item->quantity - 1 }})"
                                    class="size-6 rounded border border-zinc-300 dark:border-zinc-700 flex items-center justify-center text-zinc-500 hover:border-zinc-500 transition"
                                >−</button>
                                <span class="text-sm w-5 text-center">{{ $item->quantity }}</span>
                                <button
                                    wire:click="update('{{ $item->product_id }}', {{ $item->quantity + 1 }})"
                                    class="size-6 rounded border border-zinc-300 dark:border-zinc-700 flex items-center justify-center text-zinc-500 hover:border-zinc-500 transition"
                                >+</button>
                            </div>
                        </div>

                        {{-- Line total + remove --}}
                        <div class="flex flex-col items-end justify-between shrink-0">
                            <span class="text-sm font-semibold">${{ number_format($item->quantity * $item->product->sale_price, 2) }}</span>
                            <button
                                wire:click="remove('{{ $item->product_id }}')"
                                class="text-xs text-red-400 hover:text-red-600"
                            >{{ __('Remove') }}</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-4 border-t border-zinc-200 dark:border-zinc-800 space-y-4">
                <div class="flex justify-between text-sm font-semibold">
                    <span>{{ __('Subtotal') }}</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
                <a href="{{ route('checkout') }}" wire:navigate class="block w-full text-center bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 font-medium py-3 rounded-lg hover:opacity-90 transition">
                    {{ __('Checkout') }}
                </a>
            </div>
        @endif
    </div>
</div>
