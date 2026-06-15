@props([
    'heading' => '',
    'subheading' => '',
])

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <flux:heading size="xl" level="1">{{ $heading }}</flux:heading>
        @if ($subheading)
            <flux:subheading size="lg">{{ $subheading }}</flux:subheading>
        @endif
    </div>

    @if (isset($actions))
        <div>
            {{ $actions }}
        </div>
    @endif
</div>

<flux:separator variant="subtle" />
