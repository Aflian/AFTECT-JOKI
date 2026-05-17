<?php

namespace Database\Factories;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Bank Transfer', 'E-Wallet', 'Credit Card', 'Virtual Account']),
            'code' => fake()->unique()->randomElement(['bank_transfer', 'ewallet', 'credit_card', 'virtual_account']),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
