@props([
    'paginator' => null,
    'search' => '',
    'searchPlaceholder' => __('Search...'),
    'searchWire' => null,
])

<div class="space-y-4">
    @if (isset($header))
        {{ $header }}
    @else
        <div class="w-full md:w-1/3">
            <flux:input
                wire:model.live.debounce.150ms="{{ $searchWire ?: 'search' }}"
                placeholder="{{ $searchPlaceholder }}"
                icon="magnifying-glass"
            />
        </div>
    @endif

    <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 overflow-hidden bg-white dark:bg-zinc-900">
        <flux:table>
            {{ $slot }}
        </flux:table>
    </div>

    @if ($paginator instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <flux:pagination :paginator="$paginator" />
    @endif
</div>
