<?php

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Volt\Component;

new class extends Component {
    public array $cart = [];
    public ?int $selectedCustomerId = null;
    public string $customerSearch = '';
    public string $paymentMethod = 'cash';
    public float $discount = 0;
    public string $notes = '';
    public bool $showCustomerModal = false;

    public function mount(): void
    {
        //
    }

    /**
     * Get active services.
     */
    public function getServices()
    {
        return Service::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get filtered customers for search.
     */
    public function getFilteredCustomers()
    {
        if (empty($this->customerSearch)) {
            return collect();
        }

        return Customer::where('name', 'like', "%{$this->customerSearch}%")
            ->orWhere('phone', 'like', "%{$this->customerSearch}%")
            ->orWhere('email', 'like', "%{$this->customerSearch}%")
            ->limit(10)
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
    public function getSubtotal(): float
    {
        return collect($this->cart)->sum('subtotal');
    }

    /**
     * Calculate tax (10%).
     */
    public function getTax(): float
    {
        return $this->getSubtotal() * 0.1;
    }

    /**
     * Calculate total.
     */
    public function getTotal(): float
    {
        return $this->getSubtotal() + $this->getTax() - $this->discount;
    }

    /**
     * Select customer.
     */
    public function selectCustomer(?int $customerId): void
    {
        $this->selectedCustomerId = $customerId;
        $this->showCustomerModal = false;
        $this->customerSearch = '';
    }

    /**
     * Clear customer selection.
     */
    public function clearCustomer(): void
    {
        $this->selectedCustomerId = null;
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

        if ($this->getTotal() <= 0) {
            $this->addError('total', 'Total must be greater than zero.');

            return;
        }

        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'customer_id' => $this->selectedCustomerId,
                'transaction_number' => Transaction::generateTransactionNumber(),
                'subtotal' => $this->getSubtotal(),
                'tax' => $this->getTax(),
                'discount' => $this->discount,
                'total' => $this->getTotal(),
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

            $this->dispatch('transaction-completed', transactionId: $transaction->id);

            $this->reset(['cart', 'selectedCustomerId', 'paymentMethod', 'discount', 'notes', 'customerSearch']);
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
        $this->discount = 0;
        $this->notes = '';
    }
}; ?>

<x-layouts.app :title="__('Cashier')">
    <div class="flex h-full flex-col gap-6">
        <flux:heading size="xl">{{ __('Point of Sale') }}</flux:heading>

        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Services Section -->
            <div class="lg:col-span-2">
                <div class="space-y-4">
                    <flux:heading size="lg">{{ __('Services') }}</flux:heading>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($this->getServices() as $service)
                            <button
                                wire:click="addToCart({{ $service->id }})"
                                class="group relative flex h-auto flex-col items-start gap-2 rounded-lg border border-neutral-200 bg-white p-4 text-left transition-all hover:border-neutral-300 hover:shadow-md dark:border-neutral-700 dark:bg-neutral-800 dark:hover:border-neutral-600"
                            >
                                <div class="flex w-full items-center justify-between">
                                    <flux:heading size="sm" class="font-semibold">{{ $service->name }}</flux:heading>
                                    <flux:text class="font-bold text-neutral-900 dark:text-white">${{ number_format($service->price, 2) }}</flux:text>
                                </div>
                                @if ($service->description)
                                    <flux:text class="text-sm text-neutral-600 dark:text-neutral-400">{{ $service->description }}</flux:text>
                                @endif
                                <div class="flex items-center gap-2">
                                    <flux:text class="text-xs text-neutral-500 dark:text-neutral-500">{{ $service->duration_minutes }} min</flux:text>
                                    <span class="text-xs text-neutral-400">•</span>
                                    <span class="text-xs font-medium text-green-600 dark:text-green-400">Available</span>
                                </div>
                            </button>
                        @empty
                            <div class="col-span-full">
                                <flux:callout variant="info">
                                    {{ __('No active services available.') }}
                                </flux:callout>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="space-y-4">
                <flux:heading size="lg">{{ __('Cart') }}</flux:heading>

                @if (empty($cart))
                    <flux:callout variant="info">
                        {{ __('Cart is empty. Add services to get started.') }}
                    </flux:callout>
                @else
                    <div class="space-y-4 rounded-lg border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
                        <!-- Customer Selection -->
                        <div class="space-y-2">
                            <flux:text class="text-sm font-medium">{{ __('Customer') }}</flux:text>
                                @if ($selectedCustomerId)
                                @php
                                    $customer = Customer::find($selectedCustomerId);
                                @endphp
                                <div class="flex items-center justify-between rounded-md border border-neutral-200 bg-neutral-50 p-3 dark:border-neutral-700 dark:bg-neutral-900">
                                    <div class="flex-1">
                                        <flux:text class="text-sm font-semibold text-neutral-900 dark:text-white">{{ $customer->name }}</flux:text>
                                        @if ($customer->phone)
                                            <flux:text class="text-xs text-neutral-600 dark:text-neutral-400">{{ $customer->phone }}</flux:text>
                                        @endif
                                    </div>
                                    <flux:button wire:click="clearCustomer" variant="ghost" size="sm" class="ml-2">
                                        {{ __('Clear') }}
                                    </flux:button>
                                </div>
                            @else
                                <flux:button wire:click="$set('showCustomerModal', true)" variant="ghost" class="w-full">
                                    {{ __('Select Customer') }}
                                </flux:button>
                            @endif
                        </div>

                        <!-- Cart Items -->
                        <div class="space-y-2">
                            <flux:text class="text-sm font-medium">{{ __('Items') }}</flux:text>
                            <div class="space-y-2">
                                @foreach ($cart as $index => $item)
                                    <div class="flex items-center justify-between rounded-md border border-neutral-200 bg-white p-3 transition-colors hover:bg-neutral-50 dark:border-neutral-700 dark:bg-neutral-900 dark:hover:bg-neutral-800">
                                        <div class="flex-1">
                                            <flux:text class="text-sm font-semibold text-neutral-900 dark:text-white">{{ $item['service_name'] }}</flux:text>
                                            <div class="mt-1 flex items-center gap-2">
                                                <flux:input
                                                    wire:model.live.debounce.300ms="cart.{{ $index }}.quantity"
                                                    wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                                    type="number"
                                                    min="1"
                                                    class="h-8 w-16 rounded border-neutral-300 text-center"
                                                    size="sm"
                                                />
                                                <flux:text class="text-xs text-neutral-600 dark:text-neutral-400">× ${{ number_format($item['price'], 2) }}</flux:text>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <flux:text class="text-sm font-bold text-neutral-900 dark:text-white">${{ number_format($item['subtotal'], 2) }}</flux:text>
                                            <button
                                                wire:click="removeFromCart({{ $index }})"
                                                class="flex h-8 w-8 items-center justify-center rounded-md text-neutral-500 transition-colors hover:bg-neutral-100 hover:text-red-600 dark:text-neutral-400 dark:hover:bg-neutral-800 dark:hover:text-red-400"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Totals -->
                        <div class="space-y-3 border-t border-neutral-200 pt-4 dark:border-neutral-700">
                            <div class="flex justify-between text-sm">
                                <flux:text class="text-neutral-600 dark:text-neutral-400">{{ __('Subtotal') }}</flux:text>
                                <flux:text class="font-medium text-neutral-900 dark:text-white">${{ number_format($this->getSubtotal(), 2) }}</flux:text>
                            </div>
                            <div class="flex justify-between text-sm">
                                <flux:text class="text-neutral-600 dark:text-neutral-400">{{ __('Tax (10%)') }}</flux:text>
                                <flux:text class="font-medium text-neutral-900 dark:text-white">${{ number_format($this->getTax(), 2) }}</flux:text>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <flux:text class="text-sm text-neutral-600 dark:text-neutral-400">{{ __('Discount') }}</flux:text>
                                <flux:input
                                    wire:model.live.debounce.300ms="discount"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    class="h-8 w-24 rounded border-neutral-300 text-right"
                                    size="sm"
                                />
                            </div>
                            <div class="flex justify-between border-t-2 border-neutral-300 pt-3 dark:border-neutral-600">
                                <flux:text class="text-base font-bold text-neutral-900 dark:text-white">{{ __('Total') }}</flux:text>
                                <flux:text class="text-xl font-bold text-neutral-900 dark:text-white">${{ number_format($this->getTotal(), 2) }}</flux:text>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="space-y-2">
                            <flux:text class="text-sm font-medium">{{ __('Payment Method') }}</flux:text>
                            <flux:select wire:model="paymentMethod" class="w-full">
                                <option value="cash">{{ __('Cash') }}</option>
                                <option value="card">{{ __('Card') }}</option>
                                <option value="mobile_payment">{{ __('Mobile Payment') }}</option>
                            </flux:select>
                        </div>

                        <!-- Notes -->
                        <div class="space-y-2">
                            <flux:textarea
                                wire:model="notes"
                                :label="__('Notes')"
                                placeholder="{{ __('Optional notes...') }}"
                                rows="2"
                            />
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <flux:button wire:click="clearCart" variant="ghost" class="flex-1">
                                {{ __('Clear') }}
                            </flux:button>
                            <flux:button wire:click="processPayment" variant="primary" class="flex-1" wire:loading.attr="disabled">
                                <span wire:loading.remove>{{ __('Process Payment') }}</span>
                                <span wire:loading>{{ __('Processing...') }}</span>
                            </flux:button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Customer Search Modal -->
    @if ($showCustomerModal)
        <flux:modal wire:model="showCustomerModal" name="customer-search">
            <flux:heading size="lg">{{ __('Select Customer') }}</flux:heading>

            <div class="space-y-4">
                <flux:input
                    wire:model.live.debounce.300ms="customerSearch"
                    :label="__('Search by name, phone, or email')"
                    placeholder="{{ __('Type to search...') }}"
                    autofocus
                />

                <div class="max-h-64 space-y-2 overflow-y-auto">
                    @forelse ($this->getFilteredCustomers() as $customer)
                        <flux:button
                            wire:click="selectCustomer({{ $customer->id }})"
                            variant="ghost"
                            class="w-full justify-start text-left"
                        >
                            <div>
                                <flux:text class="font-medium">{{ $customer->name }}</flux:text>
                                @if ($customer->phone || $customer->email)
                                    <flux:text class="text-xs opacity-70">
                                        {{ $customer->phone }}@if ($customer->phone && $customer->email), @endif{{ $customer->email }}
                                    </flux:text>
                                @endif
                            </div>
                        </flux:button>
                    @empty
                        @if (! empty($customerSearch))
                            <flux:callout variant="info">
                                {{ __('No customers found.') }}
                            </flux:callout>
                        @else
                            <flux:text class="text-sm opacity-70">{{ __('Start typing to search...') }}</flux:text>
                        @endif
                    @endforelse
                </div>
            </div>
        </flux:modal>
    @endif
</x-layouts.app>
