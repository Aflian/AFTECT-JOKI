<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::insert([
            ['name' => 'Logo Design', 'description' => 'Jasa pembuatan logo profesional dengan konsep unik', 'price' => 150000, 'revision_limit' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Website Development', 'description' => 'Jasa pembuatan website company profile / landing page', 'price' => 500000, 'revision_limit' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Content Writing', 'description' => 'Jasa penulisan artikel SEO-friendly', 'price' => 75000, 'revision_limit' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Social Media Management', 'description' => 'Jasa pengelolaan media sosial', 'price' => 300000, 'revision_limit' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Video Editing', 'description' => 'Jasa editing video untuk iklan / konten', 'price' => 250000, 'revision_limit' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
