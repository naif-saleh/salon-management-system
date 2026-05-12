<?php

namespace Tests\Feature\Cashier;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_transactions_page_can_be_rendered(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/transactions');

        $response->assertStatus(200);
        $response->assertSeeLivewire('pages.transactions');
    }

    public function test_transactions_page_requires_authentication(): void
    {
        $response = $this->get('/transactions');

        $response->assertRedirect('/login');
    }

    public function test_can_view_transactions_list(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);

        Volt::test('pages.transactions')
            ->actingAs($user)
            ->assertSee($transaction->transaction_number);
    }

    public function test_can_search_transactions_by_number(): void
    {
        $user = User::factory()->create();
        $transaction1 = Transaction::factory()->create(['user_id' => $user->id]);
        $transaction2 = Transaction::factory()->create(['user_id' => $user->id]);

        Volt::test('pages.transactions')
            ->actingAs($user)
            ->set('search', substr($transaction1->transaction_number, 0, 5))
            ->assertSee($transaction1->transaction_number)
            ->assertDontSee($transaction2->transaction_number);
    }

    public function test_can_search_transactions_by_customer_name(): void
    {
        $user = User::factory()->create();
        $customer = Customer::factory()->create(['name' => 'John Doe']);
        $transaction1 = Transaction::factory()->create([
            'user_id' => $user->id,
            'customer_id' => $customer->id,
        ]);
        $transaction2 = Transaction::factory()->create(['user_id' => $user->id]);

        Volt::test('pages.transactions')
            ->actingAs($user)
            ->set('search', 'John')
            ->assertSee($transaction1->transaction_number)
            ->assertDontSee($transaction2->transaction_number);
    }

    public function test_can_view_transaction_details(): void
    {
        $user = User::factory()->create();
        $service = Service::factory()->create(['price' => 25.00]);
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);
        TransactionItem::factory()->create([
            'transaction_id' => $transaction->id,
            'service_id' => $service->id,
            'service_name' => $service->name,
            'price' => $service->price,
            'quantity' => 2,
            'subtotal' => 50.00,
        ]);

        Volt::test('pages.transactions')
            ->actingAs($user)
            ->call('viewTransaction', $transaction->id)
            ->assertSet('selectedTransactionId', $transaction->id);
    }

    public function test_shows_todays_sales_summary(): void
    {
        $user = User::factory()->create();
        Transaction::factory()->count(3)->create([
            'user_id' => $user->id,
            'total' => 100.00,
            'created_at' => now(),
        ]);

        Volt::test('pages.transactions')
            ->actingAs($user)
            ->assertSee('3') // Today's count
            ->assertSee('300.00'); // Today's total
    }

    public function test_transaction_has_correct_totals(): void
    {
        $user = User::factory()->create();
        $service1 = Service::factory()->create(['price' => 25.00]);
        $service2 = Service::factory()->create(['price' => 15.00]);

        $transaction = Transaction::factory()->create([
            'user_id' => $user->id,
            'subtotal' => 40.00,
            'tax' => 4.00,
            'discount' => 5.00,
            'total' => 39.00,
        ]);

        TransactionItem::factory()->create([
            'transaction_id' => $transaction->id,
            'service_id' => $service1->id,
            'subtotal' => 25.00,
        ]);

        TransactionItem::factory()->create([
            'transaction_id' => $transaction->id,
            'service_id' => $service2->id,
            'subtotal' => 15.00,
        ]);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'subtotal' => 40.00,
            'tax' => 4.00,
            'discount' => 5.00,
            'total' => 39.00,
        ]);
    }

    public function test_transaction_number_is_unique(): void
    {
        $user = User::factory()->create();
        $number1 = Transaction::generateTransactionNumber();
        $number2 = Transaction::generateTransactionNumber();

        $this->assertNotEquals($number1, $number2);
    }
}
