<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 20, 200);
        $tax = $subtotal * 0.1; // 10% tax
        $discount = fake()->optional(0.3)->randomFloat(2, 5, 20);
        $total = $subtotal + $tax - ($discount ?? 0);

        return [
            'user_id' => User::factory(),
            'customer_id' => fake()->boolean(70) ? Customer::factory() : null,
            'employee_id' => Employee::factory(),
            'transaction_number' => Transaction::generateTransactionNumber(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount ?? 0,
            'total' => $total,
            'payment_method' => fake()->randomElement(['cash', 'card', 'mobile_payment']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
