<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Prodect>
 */
class ProdectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'slug' => $this->faker->unique()->slug,
            'description' => $this->faker->sentence,
            'short_description' => $this->faker->sentence,
            'regular_price' => $this->faker->randomFloat(2, 1, 100),
            'sale_price' => $this->faker->randomFloat(2, 1, 100),
            'SKU' => $this->faker->word,
            'stock_status' => $this->faker->randomElement(["instock", "outofstock"]),
            'featured' => $this->faker->boolean,
            'quantity' => $this->faker->randomNumber(),
            'image' => $this->faker->numberBetween(1, 10) . '.jpg',
            'category_id' =>Category::factory(),
            'brand_id' => Brand::factory(),
        ];
    }
}
