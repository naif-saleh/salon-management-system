<div class="flex h-full flex-col gap-6" 
     x-data="{ 
         printReceipt(transactionId) { 
             setTimeout(() => window.printReceipt(transactionId), 300); 
         } 
     }" 
     x-on:print-receipt.window="printReceipt($event.detail.transactionId)">
    
    <!-- Success Message -->
    @if (session()->has('message'))
        <x-alert-success dismissible>
            {{ session('message') }}
        </x-alert-success>
    @endif

    <!-- Error Messages -->
    @if ($errors->has('cart') || $errors->has('payment') || $errors->has('total'))
        <x-alert-error dismissible>
            @if ($errors->has('cart'))
                {{ $errors->first('cart') }}
            @elseif ($errors->has('payment'))
                {{ $errors->first('payment') }}
            @elseif ($errors->has('total'))
                {{ $errors->first('total') }}
            @endif
        </x-alert-error>
    @endif
    
    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
        <div>
            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Point of Sale') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Select services and process payments') }}
            </flux:text>
        </div>
        @if (!empty($cart))
            <div class="rounded-lg border-2 border-red-300 bg-red-50 px-4 py-2 dark:border-red-800 dark:bg-red-950/30">
                <flux:text class="text-sm font-bold text-red-700 dark:text-red-400">
                    {{ count($cart) }} {{ __('item(s) in cart') }}
                </flux:text>
            </div>
        @endif
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Services Section -->
        <div class="lg:col-span-2">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <flux:heading size="lg" class="text-red-600 dark:text-red-500">{{ __('Services') }}</flux:heading>
                    <flux:text class="text-sm text-black-500 dark:text-black-400">
                        {{ $this->services->count() }} {{ __('available services') }}
                    </flux:text>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse ($this->services as $service)
                        <button
                            wire:click="addToCart({{ $service->id }})"
                            class="group relative flex h-auto flex-col items-start gap-3 rounded-xl border-2 border-black-200 bg-white p-5 text-left shadow-md transition-all hover:scale-105 hover:border-red-400 hover:shadow-red dark:border-black-800 dark:bg-black-900 dark:hover:border-red-700"
                        >
                            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-red-600/5 to-transparent opacity-0 transition-opacity group-hover:opacity-100"></div>
                            <div class="relative flex w-full items-center justify-between">
                                <flux:heading size="sm" class="font-bold text-black-900 dark:text-white">{{ $service->name }}</flux:heading>
                                <div class="rounded-lg bg-red-600 px-3 py-1 shadow-lg shadow-red-600/30 dark:shadow-red-700/40">
                                    <flux:text class="font-bold text-white">${{ number_format($service->price, 2) }}</flux:text>
                                </div>
                            </div>
                            @if ($service->description)
                                <flux:text class="text-sm text-black-600 dark:text-black-400 relative z-10">{{ $service->description }}</flux:text>
                            @endif
                            <div class="flex items-center gap-2 relative z-10">
                                <div class="flex items-center gap-1 rounded-full border border-black-200 bg-black-50 px-2 py-1 dark:border-black-700 dark:bg-black-800">
                                    <svg class="h-3 w-3 text-black-500 dark:text-black-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <flux:text class="text-xs font-medium text-black-600 dark:text-black-400">{{ $service->duration_minutes }} min</flux:text>
                                </div>
                                <span class="rounded-full border-2 border-red-300 bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700 dark:border-red-800 dark:bg-red-950/50 dark:text-red-400">
                                    Available
                                </span>
                            </div>
                        </button>
                    @empty
                        <div class="col-span-full">
                            <div class="rounded-xl border-2 border-red-200 bg-red-50 p-6 text-center dark:border-red-900 dark:bg-red-950/30">
                                <svg class="mx-auto h-12 w-12 text-red-600 dark:text-red-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <flux:text class="text-red-700 dark:text-red-400 font-medium">{{ __('No active services available.') }}</flux:text>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Cart Section -->
        <div class="space-y-4">
            <flux:heading size="lg" class="text-red-600 dark:text-red-500">{{ __('Cart') }}</flux:heading>

            @if (empty($cart))
                <div class="rounded-xl border-2 border-dashed border-black-200 bg-white p-8 text-center shadow-sm dark:border-black-800 dark:bg-black-900">
                    <svg class="mx-auto h-16 w-16 text-black-300 dark:text-black-700 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <flux:text class="text-black-500 dark:text-black-400 font-medium">{{ __('Cart is empty') }}</flux:text>
                    <flux:text class="text-sm text-black-400 dark:text-black-500 mt-2 block">{{ __('Add services to get started') }}</flux:text>
                </div>
            @else
                <div class="space-y-6 rounded-xl border-2 border-red-200 bg-white p-6 shadow-xl dark:border-red-900 dark:bg-black-900">
                    <!-- Customer Name Input -->
                    <div class="space-y-2">
                        <flux:input
                            wire:model="customerName"
                            :label="__('Customer Name')"
                            placeholder="{{ __('Enter customer name...') }}"
                            class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                            required
                            autofocus
                        />
                        @error('customerName')
                            <flux:text class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                        @enderror
                        <flux:text class="text-xs text-black-500 dark:text-black-400">
                            {{ __('Required for reporting and customer tracking. Customer will be created if not exists.') }}
                        </flux:text>
                    </div>

                    <!-- Employee Selection -->
                    <div class="space-y-2">
                        <flux:select 
                            wire:model="selectedEmployeeId" 
                            :label="__('Shaver / Employee')" 
                            class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600" 
                            required
                        >
                            <option value="">{{ __('Select Employee...') }}</option>
                            @foreach ($this->getEmployees() as $employee)
                                <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                            @endforeach
                        </flux:select>
                        @error('selectedEmployeeId')
                            <flux:text class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                        @enderror
                        <flux:text class="text-xs text-black-500 dark:text-black-400">
                            {{ __('Required for reporting and commission tracking') }}
                        </flux:text>
                    </div>

                    <!-- Cart Items -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between border-b-2 border-red-200 pb-2 dark:border-red-900">
                            <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ __('Items') }}</flux:text>
                            <flux:text class="text-xs text-black-500 dark:text-black-400">{{ count($cart) }} {{ __('item(s)') }}</flux:text>
                        </div>
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @foreach ($cart as $index => $item)
                                <div class="flex items-center justify-between rounded-lg border-2 border-red-200 bg-red-50 p-3 transition-all hover:border-red-400 hover:bg-red-100 dark:border-red-900 dark:bg-red-950/30 dark:hover:border-red-700 dark:hover:bg-red-900/30">
                                    <div class="flex-1">
                                        <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $item['service_name'] }}</flux:text>
                                        <div class="mt-2 flex items-center gap-2">
                                            <flux:input
                                                wire:model.live.debounce.300ms="cart.{{ $index }}.quantity"
                                                wire:change="updateQuantity({{ $index }}, $event.target.value)"
                                                type="number"
                                                min="1"
                                                class="h-8 w-16 rounded-lg border-2 border-black-200 text-center font-semibold focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                                                size="sm"
                                            />
                                            <flux:text class="text-xs text-black-600 dark:text-black-400">× ${{ number_format($item['price'], 2) }}</flux:text>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">${{ number_format($item['subtotal'], 2) }}</flux:text>
                                        <button
                                            wire:click="removeFromCart({{ $index }})"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-red-300 bg-white text-red-600 transition-all hover:border-red-500 hover:bg-red-50 dark:border-red-800 dark:bg-black-800 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-950/50"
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
                    <div class="space-y-3 rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                        <div class="flex justify-between text-sm">
                            <flux:text class="text-black-600 dark:text-black-400">{{ __('Subtotal') }}</flux:text>
                            <flux:text class="font-bold text-black-900 dark:text-white">${{ number_format($this->subtotal, 2) }}</flux:text>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-t-2 border-black-200 pt-2 dark:border-black-700">
                            <div class="flex-1">
                                <flux:text class="text-sm text-black-600 dark:text-black-400">{{ __('Tax Rate (%)') }}</flux:text>
                                @error('taxRate')
                                    <flux:text class="text-xs font-medium text-red-600 dark:text-red-400 block mt-1">{{ $message }}</flux:text>
                                @enderror
                            </div>
                            <flux:input
                                wire:model.live.debounce.300ms="taxRate"
                                type="number"
                                min="0"
                                max="100"
                                step="0.01"
                                class="h-8 w-24 rounded-lg border-2 border-black-200 text-right font-semibold focus:border-red-500 dark:border-black-700 dark:focus:border-red-600"
                                size="sm"
                            />
                        </div>
                        <div class="flex justify-between text-sm">
                            <flux:text class="text-black-600 dark:text-black-400">{{ __('Tax') }}</flux:text>
                            <flux:text class="font-bold text-black-900 dark:text-white">${{ number_format($this->tax, 2) }}</flux:text>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-t-2 border-black-200 pt-2 dark:border-black-700">
                            <flux:text class="text-sm text-black-600 dark:text-black-400">{{ __('Discount') }}</flux:text>
                            <flux:input
                                wire:model.live.debounce.300ms="discount"
                                type="number"
                                min="0"
                                step="0.01"
                                class="h-8 w-24 rounded-lg border-2 border-black-200 text-right font-semibold focus:border-red-500 dark:border-black-700 dark:focus:border-red-600"
                                size="sm"
                            />
                        </div>
                        <div class="flex justify-between border-t-4 border-red-500 pt-3 dark:border-red-600">
                            <flux:text class="text-lg font-bold text-black-900 dark:text-white">{{ __('Total') }}</flux:text>
                            <flux:text class="text-2xl font-bold text-red-600 dark:text-red-400">${{ number_format($this->total, 2) }}</flux:text>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="space-y-2">
                        <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ __('Payment Method') }}</flux:text>
                        <flux:select 
                            wire:model="paymentMethod" 
                            class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                        >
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
                            class="border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                        />
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-2">
                        <flux:button 
                            wire:click="clearCart" 
                            variant="ghost" 
                            class="flex-1 border-2 border-black-200 text-black-700 hover:border-red-400 hover:bg-red-50 hover:text-red-700 dark:border-black-800 dark:text-black-300 dark:hover:border-red-700 dark:hover:bg-red-950/30 dark:hover:text-red-400"
                        >
                            {{ __('Clear') }}
                        </flux:button>
                        <flux:button 
                            wire:click="processPayment" 
                            variant="primary" 
                            class="flex-1 bg-gradient-to-r from-red-600 to-red-700 font-bold text-white shadow-lg shadow-red-600/30 transition-all hover:scale-105 hover:shadow-red dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40" 
                            wire:loading.attr="disabled"
                        >
                            <span wire:loading.remove class="flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('Process Payment') }}
                            </span>
                            <span wire:loading class="flex items-center justify-center gap-2">
                                <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ __('Processing...') }}
                            </span>
                        </flux:button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Receipt (Hidden, for printing) -->
@if (isset($lastTransactionId) && $lastTransactionId)
    @php
        $transaction = \App\Models\Transaction::with(['customer', 'user', 'items'])->find($lastTransactionId);
    @endphp
    @if ($transaction)
        <x-receipt :transaction="$transaction" />
    @endif
@endif
