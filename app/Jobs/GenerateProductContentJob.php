<?php

namespace App\Jobs;

use App\Ai\Agents\ProductContentWriter;
use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateProductContentJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    /**
     * Create a new job instance.
     */
    public function __construct(public string $productId)
    {
        $this->onQueue('content-generation');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $product = Product::findOrFail($this->productId);

        $response = (new ProductContentWriter)->prompt(<<<TEXT
        Product name: {$product->name}

        Raw description:
        {$product->description}
        TEXT);

        $product->update(['description' => trim($response->text)]);
    }
}
