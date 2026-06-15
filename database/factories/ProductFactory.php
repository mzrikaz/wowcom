<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->words(3, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'sku' => strtoupper($this->faker->unique()->bothify('??-#####')),
            'short_description' => $this->faker->sentence(10),
            'description' => $this->faker->paragraphs(3, true),
            'images' => [
                'https://picsum.photos/id/'.$this->faker->numberBetween(1, 100).'/600/600',
                'https://picsum.photos/id/'.$this->faker->numberBetween(101, 200).'/600/600',
            ],
            'sale_price' => $this->faker->randomFloat(2, 10, 100),
            'regular_price' => $this->faker->optional(0.7)->randomFloat(2, 110, 200),
            'stock_quantity' => $this->faker->numberBetween(0, 50),
        ];
    }
}
