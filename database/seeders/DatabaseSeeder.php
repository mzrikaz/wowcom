<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Users
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Jane Shopper',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
        ]);

        User::factory(8)->create();

        // Collections — top level
        $clothing = Collection::factory()->create([
            'name' => 'Clothing',
            'slug' => 'clothing',
            'description' => 'All clothing items for every season.',
            'sort_order' => 1,
        ]);

        $electronics = Collection::factory()->create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Gadgets, devices and accessories.',
            'sort_order' => 2,
        ]);

        $homeAndLiving = Collection::factory()->create([
            'name' => 'Home & Living',
            'slug' => 'home-and-living',
            'description' => 'Everything for your home.',
            'sort_order' => 3,
        ]);

        // Sub-collections
        $mens = Collection::factory()->create([
            'name' => "Men's",
            'slug' => 'mens',
            'parent_id' => $clothing->id,
            'sort_order' => 1,
        ]);

        $womens = Collection::factory()->create([
            'name' => "Women's",
            'slug' => 'womens',
            'parent_id' => $clothing->id,
            'sort_order' => 2,
        ]);

        $phones = Collection::factory()->create([
            'name' => 'Phones',
            'slug' => 'phones',
            'parent_id' => $electronics->id,
            'sort_order' => 1,
        ]);

        $laptops = Collection::factory()->create([
            'name' => 'Laptops',
            'slug' => 'laptops',
            'parent_id' => $electronics->id,
            'sort_order' => 2,
        ]);

        // Products — Men's clothing
        $mensProducts = Product::factory(6)->create(['stock_quantity' => fake()->numberBetween(5, 30)]);
        foreach ($mensProducts as $product) {
            $product->collections()->attach($mens->id, ['is_primary' => true]);
            $product->collections()->attach($clothing->id, ['is_primary' => false]);
        }

        // Products — Women's clothing
        $womensProducts = Product::factory(6)->create(['stock_quantity' => fake()->numberBetween(5, 30)]);
        foreach ($womensProducts as $product) {
            $product->collections()->attach($womens->id, ['is_primary' => true]);
            $product->collections()->attach($clothing->id, ['is_primary' => false]);
        }

        // Products — Phones
        $phoneProducts = Product::factory(4)->create(['stock_quantity' => fake()->numberBetween(2, 20)]);
        foreach ($phoneProducts as $product) {
            $product->collections()->attach($phones->id, ['is_primary' => true]);
            $product->collections()->attach($electronics->id, ['is_primary' => false]);
        }

        // Products — Laptops
        $laptopProducts = Product::factory(4)->create(['stock_quantity' => fake()->numberBetween(1, 10)]);
        foreach ($laptopProducts as $product) {
            $product->collections()->attach($laptops->id, ['is_primary' => true]);
            $product->collections()->attach($electronics->id, ['is_primary' => false]);
        }

        // Products — Home & Living (no sub-collection)
        $homeProducts = Product::factory(5)->create(['stock_quantity' => fake()->numberBetween(3, 25)]);
        foreach ($homeProducts as $product) {
            $product->collections()->attach($homeAndLiving->id, ['is_primary' => true]);
        }

        // A few out-of-stock products
        Product::factory(3)->create(['stock_quantity' => 0]);
    }
}
