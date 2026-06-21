<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Breadcrumbs --}}
    <nav class="flex items-center gap-1.5 text-sm text-zinc-500 mb-8">
        <a href="{{ route('home') }}" wire:navigate class="hover:text-zinc-900 dark:hover:text-white">{{ __('Home') }}</a>
        @foreach ($ancestors as $ancestor)
            <span>/</span>
            <a href="{{ route('collections.show', $ancestor->slug) }}" wire:navigate class="hover:text-zinc-900 dark:hover:text-white">{{ $ancestor->name }}</a>
        @endforeach
        <span>/</span>
        <span class="text-zinc-900 dark:text-white">{{ $collection->name }}</span>
    </nav>

    <h1 class="text-3xl font-bold tracking-tight mb-2">{{ $collection->name }}</h1>
    @if ($collection->description)
        <p class="text-zinc-600 dark:text-zinc-400 mb-8">{{ $collection->description }}</p>
    @endif

    {{-- Sub-collections --}}
    @if ($subCollections->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-10">
            @foreach ($subCollections as $sub)
                @php
                    $subPath = collect($ancestors)->pluck('slug')->push($collection->slug)->push($sub->slug)->implode('/');
                @endphp
                <a href="{{ route('collections.show', $subPath) }}" wire:navigate class="group relative rounded-xl overflow-hidden bg-zinc-100 dark:bg-zinc-800 aspect-video flex items-end hover:ring-2 hover:ring-zinc-900 dark:hover:ring-white transition">
                    @if ($sub->image_url)
                        <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    @endif
                    <div class="relative p-3 w-full">
                        <p class="font-semibold text-sm {{ $sub->image_url ? 'text-white' : 'text-zinc-900 dark:text-white' }}">{{ $sub->name }}</p>
                        <p class="text-xs {{ $sub->image_url ? 'text-zinc-300' : 'text-zinc-500' }}">
                            {{ trans_choice(':count product|:count products', $sub->products_count) }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    {{-- Products --}}
    @if ($products->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <a href="{{ route('products.show', $product->slug) }}" wire:navigate class="group flex flex-col">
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

        <div class="mt-8">{{ $products->links() }}</div>
    @else
        <p class="text-zinc-500 py-12 text-center">{{ __('No products in this collection yet.') }}</p>
    @endif

</div>
