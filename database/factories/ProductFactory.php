<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory {
    public function definition(): array {
        return [
            'user_id'         => User::factory(),
            'name'            => fake()->words(3, true),
            'sku'             => strtoupper(fake()->unique()->bothify('??-####')),
            'description'     => fake()->sentence(),
            'price'           => fake()->randomFloat(2, 10, 5000),
            'stock'           => fake()->numberBetween(0, 200),
            'low_stock_alert' => 5,
            'is_active'       => true,
        ];
    }
}
