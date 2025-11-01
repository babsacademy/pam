<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        $name = fake()->unique()->words(2, true);
        $basePrice = fake()->randomFloat(2, 2500, 12000);
        $promo = fake()->boolean(30) ? max(1000, $basePrice - fake()->randomFloat(2, 200, 1500)) : null;

        return [
            'category_id' => Category::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name . '-' . fake()->unique()->numerify('###')),
            'sku' => strtoupper(Str::random(8)),
            'image_path' => null,
            'short_description' => fake()->sentence(15),
            'description' => fake()->paragraphs(3, true),
            'price_per_kg' => $basePrice,
            'promo_price_per_kg' => $promo,
            'stock_kg' => fake()->randomFloat(2, 2, 60),
            'is_fresh_today' => fake()->boolean(40),
            'is_active' => true,
            'display_order' => fake()->numberBetween(0, 100),
        ];
    }
}
