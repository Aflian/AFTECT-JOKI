<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Orderfiles;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Orderfiles>
 */
class OrderfilesFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'file_name' => fake()->word().'.'.fake()->fileExtension(),
            'file_path' => 'uploads/'.fake()->uuid().'.'.fake()->fileExtension(),
            'file_type' => fake()->mimeType(),
            'file_size' => fake()->numberBetween(1000, 5000000),
            'type' => fake()->randomElement(['input', 'output']),
        ];
    }
}
