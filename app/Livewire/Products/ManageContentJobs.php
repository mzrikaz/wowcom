<?php

namespace App\Livewire\Products;

use App\Jobs\GenerateProductContentJob;
use App\Models\Product;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Content Generation Jobs')]
class ManageContentJobs extends Component
{
    use WithPagination;

    public const QUEUE = 'content-generation';

    public string $tab = 'pending';

    /**
     * Switch the active tab and reset pagination.
     */
    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->resetPage();
    }

    /**
     * Retry a failed job by its UUID.
     */
    public function retry(string $uuid): void
    {
        Artisan::call('queue:retry', ['id' => [$uuid]]);

        Flux::toast(variant: 'success', text: __('Job queued for retry.'));
    }

    /**
     * Get the paginated pending jobs for the content-generation queue.
     */
    protected function pendingJobs(): LengthAwarePaginator
    {
        $jobs = DB::table('jobs')
            ->where('queue', self::QUEUE)
            ->orderBy('id')
            ->paginate(10);

        return $this->attachProductNames($jobs);
    }

    /**
     * Get the paginated failed jobs for the content-generation queue.
     */
    protected function failedJobs(): LengthAwarePaginator
    {
        $jobs = DB::table('failed_jobs')
            ->where('queue', self::QUEUE)
            ->orderByDesc('failed_at')
            ->paginate(10);

        return $this->attachProductNames($jobs);
    }

    /**
     * Decode job payloads to attach the related product name to each row.
     */
    protected function attachProductNames(LengthAwarePaginator $jobs): LengthAwarePaginator
    {
        $productIds = $jobs->getCollection()
            ->map(fn ($job) => $this->extractProductId($job->payload))
            ->filter()
            ->unique();

        $productNames = Product::query()->whereIn('id', $productIds)->pluck('name', 'id');

        $jobs->getCollection()->transform(function ($job) use ($productNames) {
            $productId = $this->extractProductId($job->payload);
            $job->product_name = $productId ? ($productNames[$productId] ?? __('Deleted product')) : __('Unknown');

            return $job;
        });

        return $jobs;
    }

    /**
     * Extract the product ID from a job's serialized payload.
     */
    protected function extractProductId(string $payload): ?string
    {
        $command = json_decode($payload, true)['data']['command'] ?? null;

        if (! is_string($command)) {
            return null;
        }

        $job = @unserialize($command);

        return $job instanceof GenerateProductContentJob ? $job->productId : null;
    }

    /**
     * Get the first line of a failed job's exception message.
     */
    public function exceptionSummary(string $exception): string
    {
        return (string) Str::of($exception)->before("\n")->limit(150);
    }

    /**
     * Render the component.
     */
    public function render(): View
    {
        return view('livewire.products.manage-content-jobs', [
            'jobs' => $this->tab === 'failed' ? $this->failedJobs() : $this->pendingJobs(),
        ]);
    }
}
