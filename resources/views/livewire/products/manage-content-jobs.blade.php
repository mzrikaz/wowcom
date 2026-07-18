<div class="space-y-6">
    <x-dashboard.page-header
        heading="{{ __('Content Generation Jobs') }}"
        subheading="{{ __('Monitor and retry AI product description generation.') }}"
    />

    <div class="flex gap-2">
        <flux:button variant="{{ $tab === 'pending' ? 'primary' : 'ghost' }}" size="sm" wire:click="setTab('pending')">
            {{ __('Pending') }}
        </flux:button>
        <flux:button variant="{{ $tab === 'failed' ? 'primary' : 'ghost' }}" size="sm" wire:click="setTab('failed')">
            {{ __('Failed') }}
        </flux:button>
    </div>

    <div class="border rounded-xl border-zinc-200 dark:border-zinc-700 overflow-hidden bg-white dark:bg-zinc-900">
        <flux:table>
            <flux:table.columns>
                <flux:table.column class="px-6">{{ __('Product') }}</flux:table.column>
                @if ($tab === 'failed')
                    <flux:table.column class="px-6">{{ __('Error') }}</flux:table.column>
                    <flux:table.column class="px-6">{{ __('Failed At') }}</flux:table.column>
                @else
                    <flux:table.column class="px-6">{{ __('Attempts') }}</flux:table.column>
                    <flux:table.column class="px-6">{{ __('Queued At') }}</flux:table.column>
                @endif
                <flux:table.column class="px-6"></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($jobs as $job)
                    <flux:table.row :key="$tab.'-'.$job->id">
                        <flux:table.cell class="px-6 font-medium">{{ $job->product_name }}</flux:table.cell>
                        @if ($tab === 'failed')
                            <flux:table.cell class="px-6 text-xs text-red-600 dark:text-red-400 max-w-md truncate" title="{{ $job->exception }}">
                                {{ $this->exceptionSummary($job->exception) }}
                            </flux:table.cell>
                            <flux:table.cell class="px-6 text-xs text-zinc-500 dark:text-zinc-400">
                                {{ \Illuminate\Support\Carbon::parse($job->failed_at)->format('M d, Y H:i') }}
                            </flux:table.cell>
                        @else
                            <flux:table.cell class="px-6">{{ $job->attempts }}</flux:table.cell>
                            <flux:table.cell class="px-6 text-xs text-zinc-500 dark:text-zinc-400">
                                {{ \Illuminate\Support\Carbon::createFromTimestamp($job->created_at)->format('M d, Y H:i') }}
                            </flux:table.cell>
                        @endif
                        <flux:table.cell class="px-6">
                            <div class="flex items-center justify-end">
                                @if ($tab === 'failed')
                                    <flux:button variant="ghost" size="sm" icon="arrow-path" wire:click="retry('{{ $job->uuid }}')">
                                        {{ __('Retry') }}
                                    </flux:button>
                                @else
                                    <flux:badge color="amber" size="sm" inset="top bottom">{{ __('Pending') }}</flux:badge>
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4" class="px-6 text-center py-12 text-zinc-500 dark:text-zinc-400">
                            {{ $tab === 'failed' ? __('No failed jobs.') : __('No pending jobs.') }}
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>

    @if ($jobs instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <flux:pagination :paginator="$jobs" />
    @endif
</div>
