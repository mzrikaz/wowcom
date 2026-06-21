<div>
    {{-- Hero --}}
    <section class="bg-zinc-50 dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">{{ config('app.name') }}</h1>
            <p class="mt-4 text-lg text-zinc-600 dark:text-zinc-400">{{ __('Discover our latest products and collections.') }}</p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">

        {{-- Collections --}}
        @if ($collections->isNotEmpty())
            <section>
                <h2 class="text-2xl font-semibold tracking-tight mb-6">{{ __('Collections') }}</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach ($collections as $collection)
                        <a href="{{ route('collections.show', $collection->slug) }}" wire:navigate class="group relative rounded-xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 aspect-square flex items-end hover:ring-2 hover:ring-zinc-900 dark:hover:ring-white transition">
                            @if ($collection->image_url)
                                <img src="{{ $collection->image_url }}" alt="{{ $collection->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            @endif
                            <div class="relative p-4 w-full">
                                <p class="font-semibold text-white {{ $collection->image_url ? '' : 'text-zinc-900 dark:text-white' }}">{{ $collection->name }}</p>
                                <p class="text-sm {{ $collection->image_url ? 'text-zinc-300' : 'text-zinc-500' }}">
                                    {{ trans_choice(':count product|:count products', $collection->products_count) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Featured Products --}}
        @if ($featuredProducts->isNotEmpty())
            <section>
                <h2 class="text-2xl font-semibold tracking-tight mb-6">{{ __('Featured Products') }}</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($featuredProducts as $product)
                        <a href="{{ route('products.show', $product->slug) }}" class="group flex flex-col" wire:navigate>
                            <div class="aspect-square rounded-xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 mb-3">
                                @if ($product->images)
                                    <img src="{{ $product->image_urls[0] }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                        <svg class="size-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-medium text-sm leading-snug">{{ $product->name }}</h3>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="font-semibold">${{ number_format($product->sale_price, 2) }}</span>
                                @if ($product->regular_price && $product->regular_price > $product->sale_price)
                                    <span class="text-xs text-zinc-400 line-through">${{ number_format($product->regular_price, 2) }}</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($collections->isEmpty() && $featuredProducts->isEmpty())
            <div class="text-center py-24 text-zinc-500">
                {{ __('No products yet. Check back soon!') }}
            </div>
        @endif

    </div>
</div>
