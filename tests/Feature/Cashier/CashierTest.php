<?php

namespace Tests\Feature\Cashier;

use App\Livewire\Cashier\Index;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CashierTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/cashier');

        $response->assertStatus(200);
        $response->assertSeeLivewire('cashier.index');
    }

    public function test_cashier_page_requires_authentication(): void
    {
        $response = $this->get('/cashier');

        $response->assertRedirect('/login');
    }

    public function test_can_add_service_to_cart(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['price' => 25.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->assertSet('cart.0.service_id', $service->id)
            ->assertSet('cart.0.service_name', $service->name)
            ->assertSet('cart.0.price', 25.00)
            ->assertSet('cart.0.quantity', 1);
    }

    public function test_adding_same_service_increments_quantity(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->call('addToCart', $service->id)
            ->assertSet('cart.0.quantity', 2);
    }

    public function test_can_remove_item_from_cart(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->assertCount('cart', 1)
            ->call('removeFromCart', 0)
            ->assertCount('cart', 0);
    }

    public function test_can_update_cart_item_quantity(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['price' => 20.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->call('updateQuantity', 0, 3)
            ->assertSet('cart.0.quantity', 3)
            ->assertSet('cart.0.subtotal', 60.00);
    }

    public function test_updating_quantity_to_zero_removes_item(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->assertCount('cart', 1)
            ->call('updateQuantity', 0, 0)
            ->assertCount('cart', 0);
    }

    public function test_calculates_subtotal_correctly(): void
    {
        $user = User::factory()->create();
        $service1 = Service::factory()->create(['price' => 25.00]);
        $service2 = Service::factory()->create(['price' => 15.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service1->id)
            ->call('addToCart', $service2->id)
            ->assertSet('subtotal', 40.00);
    }

    public function test_calculates_tax_correctly(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['price' => 100.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->assertSet('tax', 10.00); // 10% tax
    }

    public function test_calculates_total_with_discount(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['price' => 100.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->set('discount', 10.00)
            ->assertSet('total', 100.00); // 100 + 10 (tax) - 10 (discount)
    }


    public function test_cannot_process_payment_with_empty_cart(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('processPayment')
            ->assertHasErrors(['cart']);
    }

    public function test_can_process_payment_and_create_transaction(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $service = Service::factory()->create(['price' => 25.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->set('customerName', 'John Doe')
            ->set('selectedEmployeeId', $employee->id)
            ->set('paymentMethod', 'cash')
            ->call('processPayment')
            ->assertHasNoErrors();

        $customer = Customer::where('name', 'John Doe')->first();
        $this->assertNotNull($customer);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'customer_id' => $customer->id,
            'employee_id' => $employee->id,
            'subtotal' => 25.00,
            'total' => 27.50, // 25 + 2.5 (tax)
            'payment_method' => 'cash',
        ]);

        $transaction = Transaction::latest()->first();
        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'service_id' => $service->id,
            'quantity' => 1,
        ]);
    }

    public function test_can_process_payment_with_existing_customer(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create(['name' => 'Jane Smith']);
        $employee = Employee::factory()->create();
        $service = Service::factory()->create(['price' => 30.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->set('customerName', 'Jane Smith')
            ->set('selectedEmployeeId', $employee->id)
            ->set('paymentMethod', 'card')
            ->call('processPayment')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'customer_id' => $customer->id,
            'employee_id' => $employee->id,
            'payment_method' => 'card',
        ]);
    }

    public function test_cannot_process_payment_without_employee(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['price' => 25.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->set('customerName', 'Test Customer')
            ->set('paymentMethod', 'cash')
            ->call('processPayment')
            ->assertHasErrors(['selectedEmployeeId']);
    }

    public function test_cannot_process_payment_without_customer(): void
    {
        $user = User::factory()->create();
        $employee = Employee::factory()->create();
        $service = Service::factory()->create(['price' => 25.00]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->set('selectedEmployeeId', $employee->id)
            ->set('paymentMethod', 'cash')
            ->call('processPayment')
            ->assertHasErrors(['customerName']);
    }

    public function test_can_clear_cart(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('addToCart', $service->id)
            ->set('customerName', 'Test Customer')
            ->set('discount', 10.00)
            ->set('notes', 'Test notes')
            ->call('clearCart')
            ->assertCount('cart', 0)
            ->assertSet('customerName', '')
            ->assertSet('discount', 0)
            ->assertSet('notes', '');
    }
}
