@props(['transaction'])

<div id="receipt-{{ $transaction->id }}" class="hidden print:block print:p-8 print:max-w-md print:mx-auto">
    <div class="bg-white p-6 print:p-0">
        <!-- Receipt Header -->
        <div class="text-center mb-6 print:mb-4">
            <h1 class="text-2xl font-bold mb-2 print:text-xl">{{ config('app.name') }}</h1>
            <p class="text-sm text-neutral-600 print:text-xs">Salon Management System</p>
            <p class="text-xs text-neutral-500 mt-1 print:text-xs">{{ now()->format('F d, Y') }}</p>
        </div>

        <!-- Transaction Info -->
        <div class="border-b border-neutral-200 pb-4 mb-4 print:pb-2 print:mb-2">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-neutral-600">Transaction #:</span>
                <span class="font-semibold">{{ $transaction->transaction_number }}</span>
            </div>
            <div class="flex justify-between text-sm mb-1">
                <span class="text-neutral-600">Date:</span>
                <span>{{ $transaction->created_at->format('M d, Y g:i A') }}</span>
            </div>
            @if ($transaction->customer)
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-neutral-600">Customer:</span>
                    <span>{{ $transaction->customer->name }}</span>
                </div>
            @endif
            @if ($transaction->employee)
                <div class="flex justify-between text-sm">
                    <span class="text-neutral-600">Shaver:</span>
                    <span>{{ $transaction->employee->name }}</span>
                </div>
            @endif
        </div>

        <!-- Items -->
        <div class="mb-4 print:mb-2">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-neutral-200">
                        <th class="text-left pb-2 text-neutral-600">Item</th>
                        <th class="text-center pb-2 text-neutral-600">Qty</th>
                        <th class="text-right pb-2 text-neutral-600">Price</th>
                        <th class="text-right pb-2 text-neutral-600">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaction->items as $item)
                        <tr class="border-b border-neutral-100">
                            <td class="py-2">{{ $item->service_name }}</td>
                            <td class="text-center py-2">{{ $item->quantity }}</td>
                            <td class="text-right py-2">${{ number_format($item->price, 2) }}</td>
                            <td class="text-right py-2 font-medium">${{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="border-t border-neutral-200 pt-4 print:pt-2">
            <div class="flex justify-between text-sm mb-1">
                <span>Subtotal:</span>
                <span>${{ number_format($transaction->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between text-sm mb-1">
                <span>Tax:</span>
                <span>${{ number_format($transaction->tax, 2) }}</span>
            </div>
            @if ($transaction->discount > 0)
                <div class="flex justify-between text-sm mb-1">
                    <span>Discount:</span>
                    <span>-${{ number_format($transaction->discount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between text-lg font-bold mt-3 pt-3 border-t border-neutral-300 print:mt-2 print:pt-2">
                <span>TOTAL:</span>
                <span>${{ number_format($transaction->total, 2) }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="mt-4 pt-4 border-t border-neutral-200 print:mt-2 print:pt-2">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-neutral-600">Payment Method:</span>
                <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</span>
            </div>
            @if ($transaction->notes)
                <div class="mt-2">
                    <p class="text-xs text-neutral-600 mb-1">Notes:</p>
                    <p class="text-sm">{{ $transaction->notes }}</p>
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 pt-4 border-t border-neutral-200 print:mt-4 print:pt-2">
            <p class="text-xs text-neutral-500">Thank you for your business!</p>
            <p class="text-xs text-neutral-400 mt-1">{{ $transaction->created_at->format('g:i A') }}</p>
        </div>
    </div>
</div>

<style>
    @media print {
        @page {
            size: 80mm auto;
            margin: 0;
        }
        
        body * {
            visibility: hidden;
        }
        
        #receipt-{{ $transaction->id }},
        #receipt-{{ $transaction->id }} * {
            visibility: visible;
        }
        
        #receipt-{{ $transaction->id }} {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        
        .no-print {
            display: none !important;
        }
    }
</style>

