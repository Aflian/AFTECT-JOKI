<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::insert([
            ['name' => 'Bank Transfer', 'code' => 'bank_transfer', 'description' => 'Pembayaran melalui transfer bank BCA/Mandiri/BNI', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'E-Wallet', 'code' => 'ewallet', 'description' => 'Pembayaran melalui GoPay/OVO/Dana', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Credit Card', 'code' => 'credit_card', 'description' => 'Pembayaran melalui kartu kredit Visa/Mastercard', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Virtual Account', 'code' => 'virtual_account', 'description' => 'Pembayaran melalui virtual account BCA/Mandiri/BNI', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
