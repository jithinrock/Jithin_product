<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Inventory;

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
        do {
            $product_code = rand(10000, 99999);
        } while (Product::where('product_code', $product_code)->exists());

        $country = fake()->randomElement(['India', 'USA', 'UK', 'Canada']);
        $states = config('location.' . $country, []);
        $state = fake()->randomElement($states);

        return [
            'product_code' => $product_code,
            'product_name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(),
            'price' => rand(100, 2000),
            'launch_date' => fake()->date(),
            'images' => [
                'products/sample1.jpg',
                'products/sample2.jpg'
            ],
            'fabric_colors' => fake()->randomElements([
                'Red', 'Green', 'Blue', 'White', 'Black', 'Grey', 'Yellow', 'Orange', 'Pink'
            ], rand(1, 9)),
            'production_country' => $country,
            'production_state' => $state,
            'available_stock' => fake()->numberBetween(1, 1000),
            'product_status' => fake()->randomElement(['Active', 'Inactive']),
            'discount' => fake()->numberBetween(1, 40),
            'tax' => 18
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function($product){
            Inventory::factory()
            ->count(rand(1,5))
            ->create([
                'product_id' => $product->id
            ]);
        });

    }
}
