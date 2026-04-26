<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Inventory>
 */
class InventoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'size' => fake()->randomElement(['S','M','L','XL','XXL']),
            'length' => fake()->numberBetween(1,50),
            'quantity' => fake()->numberBetween(1,500),
            'warehouse_location' => fake()->randomElement(['Chennai','Mumbai','New York','Los Angeles','London']),
            'last_restocked' => fake()->time()
        ];
    }
}
