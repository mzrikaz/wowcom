<div
    class="max-w-5xl mx-auto px-4 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8"
    x-data="{ payhereParams: null, payhereOpen: false }"
    x-on:payhere:start.window="
        payhereParams = $event.detail.params;
        payhere.onCompleted = function(orderId) { payhereOpen = false; window.location.href = '/orders/' + orderId; };
        payhere.onDismissed = function() { payhereOpen = false; };
        payhere.onError = function(error) { payhereOpen = false; console.error('PayHere error:', error); };
        payhereOpen = true;
        payhere.startPayment(payhereParams);
    "
>
    {{-- Glass backdrop behind PayHere popup --}}
    <div
        x-show="payhereOpen"
        x-transition:enter="transition duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[999] backdrop-blur-sm bg-white/30 dark:bg-zinc-900/40"
        style="display: none"
    ></div>

    {{-- Left: Steps --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Step indicator --}}
        <div class="flex items-center gap-2 text-sm font-medium">
            @foreach (['Address', 'Payment', 'Confirmation'] as $i => $label)
                <div class="flex items-center gap-2">
                    <span @class([
                        'size-7 rounded-full flex items-center justify-center text-xs font-bold',
                        'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' => $step === $i + 1,
                        'bg-green-500 text-white' => $step > $i + 1,
                        'bg-zinc-200 text-zinc-500 dark:bg-zinc-700 dark:text-zinc-400' => $step < $i + 1,
                    ])>{{ $i + 1 }}</span>
                    <span @class(['text-zinc-900 dark:text-white' => $step === $i + 1, 'text-zinc-400' => $step !== $i + 1])>{{ $label }}</span>
                </div>
                @if ($i < 2)
                    <div class="flex-1 h-px bg-zinc-200 dark:bg-zinc-700"></div>
                @endif
            @endforeach
        </div>

        {{-- Step 1: Address --}}
        @if ($step === 1)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-5">
                <h2 class="font-semibold text-lg">Shipping Address</h2>

                {{-- Saved addresses --}}
                @if ($savedAddresses->isNotEmpty())
                    <div class="space-y-2">
                        <p class="text-sm text-zinc-500">Your saved addresses:</p>
                        @foreach ($savedAddresses as $addr)
                            <label class="flex items-start gap-3 p-3 rounded-lg border cursor-pointer transition
                                {{ $selectedAddressId === $addr->id ? 'border-zinc-900 dark:border-white bg-zinc-50 dark:bg-zinc-800' : 'border-zinc-200 dark:border-zinc-700' }}">
                                <input type="radio" wire:click="selectAddress('{{ $addr->id }}')" name="savedAddress" value="{{ $addr->id }}" @checked($selectedAddressId === $addr->id) class="mt-1">
                                <span class="text-sm">
                                    <span class="font-medium">{{ $addr->name }}</span> — {{ $addr->phone }}<br>
                                    {{ $addr->address_line_1 }}@if($addr->address_line_2), {{ $addr->address_line_2 }}@endif<br>
                                    {{ $addr->city }}, {{ $addr->state }} {{ $addr->postal_code }}
                                </span>
                            </label>
                        @endforeach
                        <p class="text-xs text-zinc-400 pt-1">Or fill in a new address below:</p>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 sm:col-span-1">
                        <flux:input wire:model="name" label="Full Name" required />
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <flux:input wire:model="phone" label="Phone" required />
                    </div>
                    <div class="col-span-2">
                        <flux:input wire:model="addressLine1" label="Address Line 1" required />
                    </div>
                    <div class="col-span-2">
                        <flux:input wire:model="addressLine2" label="Address Line 2 (optional)" />
                    </div>
                    <div>
                        <flux:input wire:model="city" label="City" required />
                    </div>
                    <div>
                        <flux:input wire:model="state" label="State / Province" required />
                    </div>
                    <div>
                        <flux:input wire:model="postalCode" label="Postal Code" required />
                    </div>
                    <div>
                        <flux:input wire:model="country" label="Country" required />
                    </div>
                </div>

                @auth
                    <label class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-400 cursor-pointer">
                        <input type="checkbox" wire:model="saveAddress" class="rounded">
                        Save this address to my address book
                    </label>
                @endauth

                <div class="pt-2">
                    <flux:button wire:click="nextStep" variant="primary" class="w-full">
                        Continue to Payment
                    </flux:button>
                </div>
            </div>
        @endif

        {{-- Step 2: Payment --}}
        @if ($step === 2)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-5">
                <h2 class="font-semibold text-lg">Payment Method</h2>

                <div class="space-y-3">
                    @foreach ($paymentMethods as $value => $label)
                        <label class="flex items-center gap-3 p-4 rounded-lg border cursor-pointer transition
                            {{ $paymentMethod === $value ? 'border-zinc-900 dark:border-white bg-zinc-50 dark:bg-zinc-800' : 'border-zinc-200 dark:border-zinc-700' }}">
                            <input type="radio" wire:model.live="paymentMethod" value="{{ $value }}" name="paymentMethod">
                            <span class="text-sm font-medium">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                {{-- Bank transfer instructions --}}
                @if ($paymentMethod === 'bank_transfer')
                    <div class="text-sm text-zinc-600 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-800 rounded-lg p-4 whitespace-pre-line">{{ $bankInstructions }}</div>
                @endif

                @if ($paymentMethod === 'payhere')
                    <p class="text-sm text-zinc-500">You will be redirected to PayHere's secure payment page after placing your order.</p>
                @endif

                <div class="flex gap-3 pt-2">
                    <flux:button wire:click="prevStep" variant="ghost">Back</flux:button>
                    <flux:button wire:click="placeOrder" variant="primary" class="flex-1">
                        {{ $paymentMethod === 'payhere' ? 'Place Order & Pay with PayHere' : 'Place Order' }}
                    </flux:button>
                </div>
            </div>
        @endif

        {{-- Step 3: Confirmation --}}
        @if ($step === 3)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 space-y-5 text-center">
                <div class="size-16 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center mx-auto">
                    <svg class="size-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold">Order Placed!</h2>
                    <p class="text-zinc-500 mt-1">Your order <span class="font-mono font-semibold text-zinc-900 dark:text-white">{{ $orderNumber }}</span> has been received.</p>
                </div>

                @if ($paymentMethod === 'payhere')
                    <div>
                        <p class="text-sm text-zinc-500">Complete your payment to confirm the order:</p>
                        <button
                            @click="if (payhereParams) { payhereOpen = true; payhere.startPayment(payhereParams); }"
                            class="mt-2 inline-block bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 font-medium px-6 py-3 rounded-lg hover:opacity-90 transition"
                        >
                            Pay Now with PayHere
                        </button>
                    </div>
                @endif

                <div class="flex gap-3 justify-center pt-2">
                    @if ($orderNumber)
                        <a href="{{ route('orders.show', $orderNumber) }}" wire:navigate class="text-sm underline text-zinc-600 dark:text-zinc-400">View Order</a>
                    @endif
                    <a href="{{ route('home') }}" wire:navigate class="text-sm underline text-zinc-600 dark:text-zinc-400">Continue Shopping</a>
                </div>
            </div>
        @endif
    </div>

    {{-- Right: Order summary --}}
    @if ($step < 3)
        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5 space-y-4 h-fit">
            <h3 class="font-semibold">Order Summary</h3>

            @forelse ($items as $item)
                <div class="flex gap-3">
                    <div class="size-12 rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800 shrink-0">
                        @if ($item->product->images)
                            <img src="{{ $item->product->image_urls[0] }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ $item->product->name }}</p>
                        <p class="text-xs text-zinc-500">Qty: {{ $item->quantity }}</p>
                    </div>
                    <span class="text-sm font-medium">${{ number_format($item->quantity * $item->product->sale_price, 2) }}</span>
                </div>
            @empty
                <p class="text-sm text-zinc-400">Your cart is empty.</p>
            @endforelse

            <div class="border-t border-zinc-200 dark:border-zinc-800 pt-3 space-y-1 text-sm">
                <div class="flex justify-between text-zinc-500">
                    <span>Subtotal</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between text-zinc-500">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>
                <div class="flex justify-between font-semibold text-base pt-1">
                    <span>Total</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
            </div>
        </div>
    @endif
</div>
