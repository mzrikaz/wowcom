<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Breadcrumbs --}}
    @php
        $primary = $product->primaryCollection->first();
        $crumbs = [];
        if ($primary) {
            $chain = [];
            $c = $primary;
            while ($c) { array_unshift($chain, $c); $c = $c->parent; }
            $crumbs = $chain;
        }
    @endphp
    @if ($crumbs)
        <nav class="flex items-center gap-1.5 text-sm text-zinc-500 mb-8">
            <a href="{{ route('home') }}" wire:navigate class="hover:text-zinc-900 dark:hover:text-white">{{ __('Home') }}</a>
            @foreach ($crumbs as $i => $crumb)
                <span>/</span>
                <a href="{{ route('collections.show', collect($crumbs)->slice(0, $i + 1)->pluck('slug')->implode('/')) }}" wire:navigate class="hover:text-zinc-900 dark:hover:text-white">{{ $crumb->name }}</a>
            @endforeach
            <span>/</span>
            <span class="text-zinc-900 dark:text-white">{{ $product->name }}</span>
        </nav>
    @endif
    <div class="lg:grid lg:grid-cols-2 lg:gap-12">

        {{-- Images --}}
        <div class="space-y-3"
            x-data="{ active: 0, images: {{ Js::from($product->image_urls) }} }"
        >
            <div class="aspect-square rounded-2xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 relative">
                @if ($product->images)
                    <template x-for="(img, i) in images" :key="i">
                        <img
                            :src="img"
                            alt="{{ $product->name }}"
                            class="absolute inset-0 w-full h-full object-cover transition-opacity duration-300"
                            :class="active === i ? 'opacity-100' : 'opacity-0 pointer-events-none'"
                        >
                    </template>
                    @if (count($product->images) > 1)
                        <button @click="active = (active - 1 + images.length) % images.length" class="absolute left-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/80 dark:bg-zinc-800/80 flex items-center justify-center shadow hover:bg-white dark:hover:bg-zinc-700 transition">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="active = (active + 1) % images.length" class="absolute right-3 top-1/2 -translate-y-1/2 size-8 rounded-full bg-white/80 dark:bg-zinc-800/80 flex items-center justify-center shadow hover:bg-white dark:hover:bg-zinc-700 transition">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    @endif
                @else
                    <div class="w-full h-full flex items-center justify-center text-zinc-400">
                        <svg class="size-24" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                    </div>
                @endif
            </div>

            @if ($product->images && count($product->images) > 1)
                <div class="grid grid-cols-4 gap-2">
                    <template x-for="(img, i) in images" :key="i">
                        <button
                            @click="active = i"
                            class="aspect-square rounded-lg overflow-hidden border-2 transition"
                            :class="active === i ? 'border-zinc-900 dark:border-white' : 'border-transparent opacity-60 hover:opacity-100'"
                        >
                            <img :src="img" alt="" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            @endif
        </div>

        {{-- Details --}}
        <div class="mt-10 lg:mt-0 space-y-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">{{ $product->name }}</h1>
                @if ($product->sku)
                    <p class="mt-1 text-sm text-zinc-500 font-mono">{{ __('SKU: :sku', ['sku' => $product->sku]) }}</p>
                @endif
            </div>

            <div class="flex items-baseline gap-3">
                <span class="text-3xl font-bold">${{ number_format($product->sale_price, 2) }}</span>
                @if ($product->regular_price && $product->regular_price > $product->sale_price)
                    <span class="text-lg text-zinc-400 line-through">${{ number_format($product->regular_price, 2) }}</span>
                    <span class="text-sm font-medium text-green-600 dark:text-green-400">
                        {{ round((1 - $product->sale_price / $product->regular_price) * 100) }}% {{ __('off') }}
                    </span>
                @endif
            </div>

            @if ($product->short_description)
                <p class="text-zinc-600 dark:text-zinc-400">{{ $product->short_description }}</p>
            @endif

            <div>
                @if ($product->stock_quantity > 0)
                    <span class="inline-flex items-center gap-1.5 text-sm font-medium text-green-700 dark:text-green-400">
                        <span class="size-2 rounded-full bg-green-500"></span>
                        {{ __('In stock') }} ({{ $product->stock_quantity }})
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-sm font-medium text-red-600 dark:text-red-400">
                        <span class="size-2 rounded-full bg-red-500"></span>
                        {{ __('Out of stock') }}
                    </span>
                @endif
            </div>

            @if ($product->stock_quantity > 0)
                <button
                    wire:click="$dispatch('add-to-cart', { productId: '{{ $product->id }}', quantity: 1 })"
                    class="w-full bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 font-medium py-3 rounded-lg hover:opacity-90 transition"
                >
                    {{ __('Add to Cart') }}
                </button>
            @endif

            @if ($product->description)
                <div class="border-t border-zinc-200 dark:border-zinc-800 pt-6 prose prose-zinc dark:prose-invert max-w-none text-sm">
                    {!! nl2br($product->description) !!}
                </div>
            @endif

            <div class="border-t border-zinc-200 dark:border-zinc-800 pt-4">
                <a href="{{ route('home') }}" class="text-sm text-zinc-500 hover:text-zinc-900 dark:hover:text-white" wire:navigate>
                    ← {{ __('Back to shop') }}
                </a>
            </div>
        </div>
    </div>
</div>
