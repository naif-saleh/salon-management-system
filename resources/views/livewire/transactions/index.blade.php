<div class="flex h-full flex-col gap-6">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">{{ __('Transaction History') }}</flux:heading>
    </div>

    <!-- Today's Summary -->
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <flux:text class="text-sm opacity-70">{{ __('Today\'s Transactions') }}</flux:text>
            <flux:heading size="lg" class="mt-1">{{ $this->todaySales->count ?? 0 }}</flux:heading>
        </div>
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <flux:text class="text-sm opacity-70">{{ __('Today\'s Revenue') }}</flux:text>
            <flux:heading size="lg" class="mt-1">${{ number_format($this->todaySales->total ?? 0, 2) }}</flux:heading>
        </div>
        <div class="rounded-xl border border-neutral-200 p-4 dark:border-neutral-700">
            <flux:text class="text-sm opacity-70">{{ __('Average Transaction') }}</flux:text>
            <flux:heading size="lg" class="mt-1">
                ${{ $this->todaySales && $this->todaySales->count > 0 ? number_format($this->todaySales->total / $this->todaySales->count, 2) : '0.00' }}
            </flux:heading>
        </div>
    </div>

    <!-- Search -->
    <flux:input
        wire:model.live.debounce.300ms="search"
        :label="__('Search by transaction number or customer name')"
        placeholder="{{ __('Search...') }}"
    />

    <!-- Transactions Table -->
    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-neutral-50 dark:bg-neutral-800">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Transaction #') }}</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Customer') }}</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Employee') }}</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Items') }}</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Total') }}</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Payment') }}</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Date') }}</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                    @forelse ($this->transactions as $transaction)
                        <tr wire:key="transaction-{{ $transaction->id }}">
                            <td class="px-4 py-3">
                                <flux:text class="font-medium">{{ $transaction->transaction_number }}</flux:text>
                            </td>
                            <td class="px-4 py-3">
                                <flux:text class="text-sm">
                                    {{ $transaction->customer?->name ?? __('Walk-in') }}
                                </flux:text>
                            </td>
                            <td class="px-4 py-3">
                                <flux:text class="text-sm font-medium">
                                    {{ $transaction->employee?->name ?? '-' }}
                                </flux:text>
                            </td>
                            <td class="px-4 py-3">
                                <flux:text class="text-sm">{{ $transaction->items->count() }} {{ __('items') }}</flux:text>
                            </td>
                            <td class="px-4 py-3">
                                <flux:text class="font-semibold">${{ number_format($transaction->total, 2) }}</flux:text>
                            </td>
                            <td class="px-4 py-3">
                                <flux:badge variant="neutral">
                                    {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                                </flux:badge>
                            </td>
                            <td class="px-4 py-3">
                                <flux:text class="text-sm">{{ $transaction->created_at->format('M d, Y H:i') }}</flux:text>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <flux:button wire:click="viewTransaction({{ $transaction->id }})" variant="ghost" size="sm">
                                    {{ __('View') }}
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center">
                                <flux:callout variant="info">
                                    {{ __('No transactions found.') }}
                                </flux:callout>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->transactions->hasPages())
            <div class="border-t border-neutral-200 px-4 py-3 dark:border-neutral-700">
                {{ $this->transactions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Transaction Details Modal -->
@if ($selectedTransactionId)
    @php
        $transaction = \App\Models\Transaction::with(['customer', 'user', 'employee', 'items.service'])->find($selectedTransactionId);
    @endphp
    @if ($transaction)
        <flux:modal wire:model="selectedTransactionId" name="transaction-details">
            <flux:heading size="lg">{{ __('Transaction Details') }}</flux:heading>

            <div class="space-y-4">
                <div class="space-y-2">
                    <flux:text class="text-sm font-semibold">{{ __('Transaction Number') }}</flux:text>
                    <flux:text class="text-sm">{{ $transaction->transaction_number }}</flux:text>
                </div>

                <div class="space-y-2">
                    <flux:text class="text-sm font-semibold">{{ __('Customer') }}</flux:text>
                    <flux:text class="text-sm">{{ $transaction->customer?->name ?? __('Walk-in') }}</flux:text>
                    @if ($transaction->customer?->phone)
                        <flux:text class="text-xs opacity-70">{{ $transaction->customer->phone }}</flux:text>
                    @endif
                </div>

                <div class="space-y-2">
                    <flux:text class="text-sm font-semibold">{{ __('Cashier') }}</flux:text>
                    <flux:text class="text-sm">{{ $transaction->user->name }}</flux:text>
                </div>

                @if ($transaction->employee)
                    <div class="space-y-2">
                        <flux:text class="text-sm font-semibold">{{ __('Shaver / Employee') }}</flux:text>
                        <flux:text class="text-sm">{{ $transaction->employee->name }}</flux:text>
                    </div>
                @endif

                <div class="space-y-2">
                    <flux:text class="text-sm font-semibold">{{ __('Items') }}</flux:text>
                    <div class="space-y-2 rounded-lg border border-neutral-200 p-2 dark:border-neutral-700">
                        @foreach ($transaction->items as $item)
                            <div class="flex justify-between text-sm">
                                <div>
                                    <flux:text class="font-medium">{{ $item->service_name }}</flux:text>
                                    <flux:text class="text-xs opacity-70">× {{ $item->quantity }}</flux:text>
                                </div>
                                <flux:text class="font-semibold">${{ number_format($item->subtotal, 2) }}</flux:text>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2 border-t border-neutral-200 pt-4 dark:border-neutral-700">
                    <div class="flex justify-between text-sm">
                        <flux:text>{{ __('Subtotal') }}</flux:text>
                        <flux:text>${{ number_format($transaction->subtotal, 2) }}</flux:text>
                    </div>
                    <div class="flex justify-between text-sm">
                        <flux:text>{{ __('Tax') }}</flux:text>
                        <flux:text>${{ number_format($transaction->tax, 2) }}</flux:text>
                    </div>
                    @if ($transaction->discount > 0)
                        <div class="flex justify-between text-sm">
                            <flux:text>{{ __('Discount') }}</flux:text>
                            <flux:text>-${{ number_format($transaction->discount, 2) }}</flux:text>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-neutral-200 pt-2 dark:border-neutral-700">
                        <flux:text class="font-semibold">{{ __('Total') }}</flux:text>
                        <flux:text class="text-lg font-bold">${{ number_format($transaction->total, 2) }}</flux:text>
                    </div>
                </div>

                <div class="space-y-2">
                    <flux:text class="text-sm font-semibold">{{ __('Payment Method') }}</flux:text>
                    <flux:badge variant="neutral">
                        {{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}
                    </flux:badge>
                </div>

                @if ($transaction->notes)
                    <div class="space-y-2">
                        <flux:text class="text-sm font-semibold">{{ __('Notes') }}</flux:text>
                        <flux:text class="text-sm">{{ $transaction->notes }}</flux:text>
                    </div>
                @endif

                <div class="space-y-2">
                    <flux:text class="text-sm font-semibold">{{ __('Date & Time') }}</flux:text>
                    <flux:text class="text-sm">{{ $transaction->created_at->format('F d, Y \a\t g:i A') }}</flux:text>
                </div>
            </div>

            <div class="mt-6">
                <flux:button wire:click="closeTransactionDetails" variant="primary" class="w-full">
                    {{ __('Close') }}
                </flux:button>
            </div>
        </flux:modal>
    @endif
@endif

