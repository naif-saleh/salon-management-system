<?php

use App\Models\Transaction;
use Livewire\Volt\Component;

new class extends Component {
    public string $search = '';
    public ?int $selectedTransactionId = null;

    /**
     * Get filtered transactions.
     */
    public function getTransactionsProperty()
    {
        return Transaction::with(['customer', 'user', 'items'])
            ->when($this->search, function ($query) {
                $query->where('transaction_number', 'like', "%{$this->search}%")
                    ->orWhereHas('customer', function ($q) {
                        $q->where('name', 'like', "%{$this->search}%");
                    });
            })
            ->latest()
            ->paginate(20);
    }

    /**
     * Get today's sales summary.
     */
    public function getTodaySalesProperty()
    {
        return Transaction::whereDate('created_at', today())
            ->selectRaw('COUNT(*) as count, SUM(total) as total')
            ->first();
    }

    /**
     * View transaction details.
     */
    public function viewTransaction(int $id): void
    {
        $this->selectedTransactionId = $id;
    }

    /**
     * Close transaction details.
     */
    public function closeTransactionDetails(): void
    {
        $this->selectedTransactionId = null;
    }
}; ?>

<x-layouts.app :title="__('Transactions')">
    <div class="flex h-full flex-col gap-6">
        <!-- Header -->
        <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
            <div>
                <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Transaction History') }}</flux:heading>
                <flux:text class="text-sm text-black-600 dark:text-black-400">
                    {{ __('View and manage all transactions') }}
                </flux:text>
            </div>
        </div>

        <!-- Today's Summary -->
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border-2 border-red-200 bg-gradient-to-br from-red-50 to-white p-6 shadow-lg dark:border-red-900 dark:from-red-950/30 dark:to-black-900">
                <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Today\'s Transactions') }}</flux:text>
                <flux:heading size="lg" class="mt-2 text-red-600 dark:text-red-400">{{ $this->todaySales->count ?? 0 }}</flux:heading>
            </div>
            <div class="rounded-xl border-2 border-red-200 bg-gradient-to-br from-red-50 to-white p-6 shadow-lg dark:border-red-900 dark:from-red-950/30 dark:to-black-900">
                <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Today\'s Revenue') }}</flux:text>
                <flux:heading size="lg" class="mt-2 text-red-600 dark:text-red-400">${{ number_format($this->todaySales->total ?? 0, 2) }}</flux:heading>
            </div>
            <div class="rounded-xl border-2 border-black-200 bg-gradient-to-br from-black-50 to-white p-6 shadow-lg dark:border-black-800 dark:from-black-800 dark:to-black-900">
                <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Average Transaction') }}</flux:text>
                <flux:heading size="lg" class="mt-2 text-black-900 dark:text-white">
                    ${{ $this->todaySales && $this->todaySales->count > 0 ? number_format($this->todaySales->total / $this->todaySales->count, 2) : '0.00' }}
                </flux:heading>
            </div>
        </div>

        <!-- Search -->
        <div class="rounded-xl border-2 border-red-200 bg-white p-4 shadow-lg dark:border-red-900 dark:bg-black-900">
            <flux:input
                wire:model.live.debounce.300ms="search"
                :label="__('Search by transaction number or customer name')"
                placeholder="{{ __('Search...') }}"
                class="border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
            />
        </div>

        <!-- Transactions Table -->
        <div class="overflow-hidden rounded-xl border-2 border-black-200 bg-white shadow-lg dark:border-black-800 dark:bg-black-900">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-950/50 dark:to-red-900/30">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Transaction #') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Customer') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Items') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Total') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Payment') }}</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Date') }}</th>
                            <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-black-200 bg-white dark:divide-black-800 dark:bg-black-900">
                        @forelse ($this->transactions as $transaction)
                            <tr wire:key="transaction-{{ $transaction->id }}" class="transition-all hover:bg-red-50 dark:hover:bg-red-950/20">
                                <td class="px-4 py-3">
                                    <flux:text class="font-bold text-black-900 dark:text-white">{{ $transaction->transaction_number }}</flux:text>
                                </td>
                                <td class="px-4 py-3">
                                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                                        {{ $transaction->customer?->name ?? __('Walk-in') }}
                                    </flux:text>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1 rounded-full border-2 border-black-200 bg-black-50 px-2 py-1 text-xs font-medium text-black-600 dark:border-black-700 dark:bg-black-800 dark:text-black-400">
                                        {{ $transaction->items->count() }} {{ __('items') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-3 py-1 shadow-md shadow-red-600/30 dark:shadow-red-700/40">
                                        <flux:text class="font-bold text-white">${{ number_format($transaction->total, 2) }}</flux:text>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full border-2 border-red-300 bg-red-100 px-2 py-1 text-xs font-bold text-red-700 dark:border-red-800 dark:bg-red-950/50 dark:text-red-400">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <flux:text class="text-sm text-black-600 dark:text-black-400">{{ $transaction->created_at->format('M d, Y H:i') }}</flux:text>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <flux:button 
                                        wire:click="viewTransaction({{ $transaction->id }})" 
                                        variant="ghost" 
                                        size="sm"
                                        class="border-2 border-red-300 bg-red-50 text-red-600 hover:border-red-500 hover:bg-red-100 dark:border-red-800 dark:bg-red-950/30 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-900/30"
                                    >
                                        {{ __('View') }}
                                    </flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center">
                                    <div class="rounded-xl border-2 border-dashed border-red-200 bg-red-50 p-8 dark:border-red-900 dark:bg-red-950/30">
                                        <svg class="mx-auto h-12 w-12 text-red-600 dark:text-red-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <flux:text class="text-red-700 dark:text-red-400 font-medium">{{ __('No transactions found.') }}</flux:text>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($this->transactions->hasPages())
                <div class="border-t-2 border-red-200 px-4 py-3 dark:border-red-900">
                    {{ $this->transactions->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Transaction Details Modal -->
    @if ($selectedTransactionId)
        @php
            $transaction = Transaction::with(['customer', 'user', 'items.service'])->find($selectedTransactionId);
        @endphp
        @if ($transaction)
            <flux:modal wire:model="selectedTransactionId" name="transaction-details" class="max-w-2xl">
                <div class="space-y-6">
                    <!-- Header -->
                    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
                        <div>
                            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Transaction Details') }}</flux:heading>
                            <flux:text class="text-sm text-black-600 dark:text-black-400">
                                {{ $transaction->transaction_number }}
                            </flux:text>
                        </div>
                        <button
                            wire:click="closeTransactionDetails"
                            class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-red-300 bg-red-50 text-red-600 transition-all hover:border-red-500 hover:bg-red-100 dark:border-red-800 dark:bg-red-950/30 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-900/30"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div class="rounded-lg border-2 border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/30">
                            <flux:text class="text-xs font-medium text-black-600 dark:text-black-400 mb-1">{{ __('Customer') }}</flux:text>
                            <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $transaction->customer?->name ?? __('Walk-in') }}</flux:text>
                            @if ($transaction->customer?->phone)
                                <flux:text class="text-xs text-black-500 dark:text-black-400 mt-1 block">{{ $transaction->customer->phone }}</flux:text>
                            @endif
                        </div>

                        <div class="rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                            <flux:text class="text-xs font-medium text-black-600 dark:text-black-400 mb-1">{{ __('Cashier') }}</flux:text>
                            <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $transaction->user->name }}</flux:text>
                        </div>

                        <div class="space-y-2">
                            <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ __('Items') }}</flux:text>
                            <div class="space-y-2 rounded-lg border-2 border-red-200 bg-red-50 p-3 dark:border-red-900 dark:bg-red-950/30">
                                @foreach ($transaction->items as $item)
                                    <div class="flex items-center justify-between rounded-lg border-2 border-red-200 bg-white p-2 dark:border-red-900 dark:bg-black-900">
                                        <div>
                                            <flux:text class="text-sm font-semibold text-black-900 dark:text-white">{{ $item->service_name }}</flux:text>
                                            <flux:text class="text-xs text-black-500 dark:text-black-400">× {{ $item->quantity }}</flux:text>
                                        </div>
                                        <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">${{ number_format($item->subtotal, 2) }}</flux:text>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-y-2 rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                            <div class="flex justify-between text-sm">
                                <flux:text class="text-black-600 dark:text-black-400">{{ __('Subtotal') }}</flux:text>
                                <flux:text class="font-medium text-black-900 dark:text-white">${{ number_format($transaction->subtotal, 2) }}</flux:text>
                            </div>
                            <div class="flex justify-between text-sm">
                                <flux:text class="text-black-600 dark:text-black-400">{{ __('Tax') }}</flux:text>
                                <flux:text class="font-medium text-black-900 dark:text-white">${{ number_format($transaction->tax, 2) }}</flux:text>
                            </div>
                            @if ($transaction->discount > 0)
                                <div class="flex justify-between text-sm">
                                    <flux:text class="text-black-600 dark:text-black-400">{{ __('Discount') }}</flux:text>
                                    <flux:text class="font-medium text-red-600 dark:text-red-400">-${{ number_format($transaction->discount, 2) }}</flux:text>
                                </div>
                            @endif
                            <div class="flex justify-between border-t-4 border-red-500 pt-3 dark:border-red-600">
                                <flux:text class="text-lg font-bold text-black-900 dark:text-white">{{ __('Total') }}</flux:text>
                                <flux:text class="text-2xl font-bold text-red-600 dark:text-red-400">${{ number_format($transaction->total, 2) }}</flux:text>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="rounded-lg border-2 border-red-200 bg-red-50 p-3 dark:border-red-900 dark:bg-red-950/30">
                                <flux:text class="text-xs font-medium text-black-600 dark:text-black-400 mb-1">{{ __('Payment Method') }}</flux:text>
                                <span class="inline-flex items-center rounded-full border-2 border-red-300 bg-red-100 px-2 py-1 text-xs font-bold text-red-700 dark:border-red-800 dark:bg-red-950/50 dark:text-red-400">
                                    {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                                </span>
                            </div>
                            <div class="rounded-lg border-2 border-black-200 bg-black-50 p-3 dark:border-black-800 dark:bg-black-800">
                                <flux:text class="text-xs font-medium text-black-600 dark:text-black-400 mb-1">{{ __('Date & Time') }}</flux:text>
                                <flux:text class="text-sm font-medium text-black-900 dark:text-white">{{ $transaction->created_at->format('F d, Y \a\t g:i A') }}</flux:text>
                            </div>
                        </div>

                        @if ($transaction->notes)
                            <div class="rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                                <flux:text class="text-xs font-medium text-black-600 dark:text-black-400 mb-1">{{ __('Notes') }}</flux:text>
                                <flux:text class="text-sm text-black-900 dark:text-white">{{ $transaction->notes }}</flux:text>
                            </div>
                        @endif
                    </div>

                    <div class="border-t-2 border-red-200 pt-4 dark:border-red-900">
                        <flux:button 
                            wire:click="closeTransactionDetails" 
                            variant="primary" 
                            class="w-full bg-gradient-to-r from-red-600 to-red-700 font-bold text-white shadow-lg shadow-red-600/30 transition-all hover:scale-105 hover:shadow-red dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40"
                        >
                            {{ __('Close') }}
                        </flux:button>
                    </div>
                </div>
            </flux:modal>
        @endif
    @endif
</x-layouts.app>
