<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Orderfiles;
use App\Models\Revisi;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
        ]);

        $services = Service::all();

        $orders = Order::factory(10)
            ->sequence(fn ($sequence) => [
                'user_id' => $user->id,
                'service_id' => $services->random()->id,
                'paymentmethod_id' => 1,
            ])
            ->create();

        foreach ($orders as $order) {
            Revisi::factory(rand(1, 3))->create([
                'order_id' => $order->id,
                'user_id' => $user->id,
            ]);

            Orderfiles::factory(rand(1, 2))->create([
                'order_id' => $order->id,
                'type' => 'input',
            ]);

            if ($order->status === 'completed') {
                Orderfiles::factory(rand(1, 2))->create([
                    'order_id' => $order->id,
                    'type' => 'output',
                ]);
            }
        }
    }
}
