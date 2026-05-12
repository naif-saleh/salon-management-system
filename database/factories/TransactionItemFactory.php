<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TransactionItem>
 */
class TransactionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $service = Service::factory()->create();
        $quantity = fake()->numberBetween(1, 3);
        $price = $service->price;
        $subtotal = $price * $quantity;

        return [
            'transaction_id' => Transaction::factory(),
            'service_id' => $service->id,
            'service_name' => $service->name,
            'price' => $price,
            'quantity' => $quantity,
            'subtotal' => $subtotal,
        ];
    }
}
