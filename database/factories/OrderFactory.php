<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'service_id' => Service::factory(),
            'paymentmethod_id' => PaymentMethod::factory(),
            'order_number' => 'ORD-'.strtoupper(fake()->unique()->bothify('####???#')),
            'status' => fake()->randomElement(['pending', 'processing', 'completed', 'cancelled']),
            'total_amount' => fake()->randomFloat(2, 10000, 100000),
            'notes' => fake()->optional()->paragraph(),
            'completed_at' => fake()->optional()->dateTimeThisMonth(),
        ];
    }
}
