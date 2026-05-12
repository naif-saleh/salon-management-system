<?php

namespace App\Livewire\Cashier;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public array $cart = [];
    public string $customerName = '';
    public ?int $selectedEmployeeId = null;
    public string $paymentMethod = 'cash';
    public float $taxRate = 10; // Tax rate as percentage
    public float $discount = 0;
    public string $notes = '';
    public ?int $lastTransactionId = null;

    public function mount(): void
    {
        $this->taxRate = 10;
        $this->discount = 0;
    }

    /**
     * Get active services.
     */
    public function getServicesProperty()
    {
        return Service::where('is_active', true)
            ->orderBy('name')
            ->get();
    }


    /**
     * Get active employees.
     */
    public function getEmployees()
    {
        return Employee::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Add service to cart.
     */
    public function addToCart(int $serviceId): void
    {
        $service = Service::findOrFail($serviceId);

        $existingIndex = collect($this->cart)->search(function ($item) use ($serviceId) {
            return $item['service_id'] === $serviceId;
        });

        if ($existingIndex !== false) {
            $this->cart[$existingIndex]['quantity']++;
            $this->cart[$existingIndex]['subtotal'] = $this->cart[$existingIndex]['price'] * $this->cart[$existingIndex]['quantity'];
        } else {
            $this->cart[] = [
                'service_id' => $service->id,
                'service_name' => $service->name,
                'price' => $service->price,
                'quantity' => 1,
                'subtotal' => $service->price,
            ];
        }
    }

    /**
     * Remove item from cart.
     */
    public function removeFromCart(int $index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    /**
     * Update cart item quantity.
     */
    public function updateQuantity(int $index, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeFromCart($index);

            return;
        }

        $this->cart[$index]['quantity'] = $quantity;
        $this->cart[$index]['subtotal'] = $this->cart[$index]['price'] * $quantity;
    }

    /**
     * Calculate subtotal.
     */
    public function getSubtotalProperty(): float
    {
        return collect($this->cart)->sum('subtotal');
    }

    /**
     * Calculate tax.
     */
    public function getTaxProperty(): float
    {
        $taxRate = (float) ($this->taxRate ?? 10);
        return $this->subtotal * ($taxRate / 100);
    }

    /**
     * Calculate total.
     */
    public function getTotalProperty(): float
    {
        $subtotal = $this->subtotal;
        $tax = $this->tax;
        $discount = (float) ($this->discount ?? 0);
        
        return $subtotal + $tax - $discount;
    }


    /**
     * Process payment and create transaction.
     */
    public function processPayment(): void
    {
        if (empty($this->cart)) {
            $this->addError('cart', 'Cart is empty. Please add services.');

            return;
        }

        $this->validate([
            'customerName' => ['required', 'string', 'max:255'],
            'selectedEmployeeId' => ['required', 'exists:employees,id'],
        ], [
            'customerName.required' => 'Please enter the customer name.',
            'selectedEmployeeId.required' => 'Please select the shaver/employee.',
        ]);

        $taxRate = (float) ($this->taxRate ?? 10);
        $tax = $this->subtotal * ($taxRate / 100);
        $discount = (float) ($this->discount ?? 0);
        $total = $this->subtotal + $tax - $discount;

        if ($total <= 0) {
            $this->addError('total', 'Total must be greater than zero.');

            return;
        }

        try {
            DB::beginTransaction();

            // Find or create customer by name
            $customer = Customer::firstOrCreate(
                ['name' => trim($this->customerName)],
                ['name' => trim($this->customerName)]
            );

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'customer_id' => $customer->id,
                'employee_id' => $this->selectedEmployeeId,
                'transaction_number' => Transaction::generateTransactionNumber(),
                'subtotal' => $this->subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $this->paymentMethod,
                'notes' => $this->notes,
            ]);

            foreach ($this->cart as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'service_id' => $item['service_id'],
                    'service_name' => $item['service_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            $this->lastTransactionId = $transaction->id;
            $this->dispatch('transaction-completed', transactionId: $transaction->id);

            // Print receipt for cash payments
            if ($this->paymentMethod === 'cash') {
                $this->dispatch('print-receipt', transactionId: $transaction->id);
            }

            session()->flash('message', __('Payment processed successfully! Transaction #:number', ['number' => $transaction->transaction_number]));
            $this->reset(['cart', 'customerName', 'selectedEmployeeId', 'paymentMethod', 'taxRate', 'discount', 'notes']);
            $this->taxRate = 10;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('payment', 'Failed to process payment. Please try again.');
        }
    }

    /**
     * Clear cart.
     */
    public function clearCart(): void
    {
        $this->cart = [];
        $this->customerName = '';
        $this->taxRate = 10;
        $this->discount = 0;
        $this->notes = '';
    }

    public function render()
    {
        return view('livewire.cashier.index');
    }
}

