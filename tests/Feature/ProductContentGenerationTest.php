<?php

use App\Ai\Agents\ProductContentWriter;
use App\Jobs\GenerateProductContentJob;
use App\Livewire\Products\ManageContentJobs;
use App\Livewire\Products\ManageProducts;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

test('creating a product dispatches the content generation job', function () {
    Queue::fake();

    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(ManageProducts::class)
        ->call('createProduct')
        ->set('form.name', 'New Product')
        ->set('form.slug', 'new-product')
        ->set('form.sale_price', '49.99')
        ->set('form.stock_quantity', 15)
        ->call('saveProduct')
        ->assertHasNoErrors();

    $product = Product::where('slug', 'new-product')->firstOrFail();

    Queue::assertPushed(GenerateProductContentJob::class, fn ($job) => $job->productId === $product->id);
});

test('the job rewrites the product description using the ai sdk', function () {
    ProductContentWriter::fake(['Brand new SEO description.']);

    $product = Product::factory()->create([
        'name' => 'Wireless Mouse',
        'description' => 'raw description',
    ]);

    (new GenerateProductContentJob($product->id))->handle();

    ProductContentWriter::assertPrompted(fn ($prompt) => $prompt->contains('Wireless Mouse') && $prompt->contains('raw description'));

    expect($product->fresh()->description)->toEqual('Brand new SEO description.');
});

test('content jobs page is protected by auth', function () {
    $this->get(route('products.content-jobs'))->assertRedirect(route('login'));
});

test('pending content generation jobs are listed', function () {
    $user = User::factory()->create();
    $product = Product::factory()->create(['name' => 'Pending Product']);

    $this->actingAs($user);

    GenerateProductContentJob::dispatch($product->id)->onConnection('database');

    Livewire::test(ManageContentJobs::class)
        ->assertSee('Pending Product')
        ->assertSee('Pending');
});

test('failed content generation jobs can be retried', function () {
    ProductContentWriter::fake(fn () => throw new RuntimeException('AI provider unavailable'));

    $user = User::factory()->create();
    $product = Product::factory()->create(['name' => 'Failing Product']);

    $this->actingAs($user);

    $job = new GenerateProductContentJob($product->id);
    $job->tries = 1;

    Queue::connection('database')->pushOn('content-generation', $job);

    Artisan::call('queue:work', [
        'connection' => 'database',
        '--queue' => 'content-generation',
        '--once' => true,
        '--tries' => 1,
    ]);

    $this->assertDatabaseCount('failed_jobs', 1);
    $this->assertDatabaseCount('jobs', 0);

    $component = Livewire::test(ManageContentJobs::class)
        ->set('tab', 'failed')
        ->assertSee('Failing Product')
        ->assertSee('AI provider unavailable');

    $uuid = DB::table('failed_jobs')->value('uuid');

    $component->call('retry', $uuid);

    $this->assertDatabaseCount('failed_jobs', 0);
    $this->assertDatabaseCount('jobs', 1);
});
