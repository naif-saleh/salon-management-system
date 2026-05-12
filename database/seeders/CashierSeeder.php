<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class CashierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Classic Shave',
                'description' => 'Traditional straight razor shave with hot towel',
                'price' => 25.00,
                'duration_minutes' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Beard Trim',
                'description' => 'Professional beard trimming and shaping',
                'price' => 15.00,
                'duration_minutes' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Haircut',
                'description' => 'Professional haircut and styling',
                'price' => 30.00,
                'duration_minutes' => 45,
                'is_active' => true,
            ],
            [
                'name' => 'Hot Towel Shave',
                'description' => 'Premium hot towel shave experience',
                'price' => 35.00,
                'duration_minutes' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Haircut + Beard Trim',
                'description' => 'Complete grooming package',
                'price' => 40.00,
                'duration_minutes' => 60,
                'is_active' => true,
            ],
            [
                'name' => 'Mustache Trim',
                'description' => 'Precise mustache trimming',
                'price' => 10.00,
                'duration_minutes' => 15,
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
