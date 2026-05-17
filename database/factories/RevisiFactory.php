<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Revisi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Revisi>
 */
class RevisiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => User::factory(),
            'notes' => fake()->paragraph(),
            'revision_number' => fake()->numberBetween(1, 5),
            'status' => fake()->randomElement(['pending', 'accepted', 'rejected']),
        ];
    }
}
