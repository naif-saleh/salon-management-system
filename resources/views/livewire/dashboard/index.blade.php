<div class="flex h-full flex-col gap-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b border-black-200 pb-4 dark:border-black-800">
        <div>
            <flux:heading size="xl" class="mb-1 text-gradient-red">{{ __('Dashboard') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Welcome back! Here\'s what\'s happening today.') }}
            </flux:text>
        </div>
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-medium text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-400">
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Today's Revenue -->
        <div class="group relative overflow-hidden rounded-xl border-2 border-red-200 bg-gradient-to-br from-red-50 via-white to-white p-6 shadow-lg transition-all hover:scale-105 hover:border-red-400 hover:shadow-red dark:border-red-900 dark:from-red-950/50 dark:via-black-900 dark:to-black-900 dark:hover:border-red-700">
            <div class="absolute inset-0 bg-gradient-to-br from-red-600/5 to-transparent opacity-0 transition-opacity group-hover:opacity-100"></div>
            <div class="relative flex items-center justify-between">
                <div class="flex-1">
                    <flux:text class="text-sm font-medium text-black-600 dark:text-black-400 mb-1">
                        {{ __('Today\'s Revenue') }}
                    </flux:text>
                    <flux:heading size="2xl" class="text-red-600 dark:text-red-500">
                        ${{ number_format($this->getTodayRevenue(), 2) }}
                    </flux:heading>
                    @php
                        $growth = $this->getWeekOverWeekGrowth();
                    @endphp
                    @if ($growth != 0)
                        <div class="mt-2 flex items-center gap-1 text-xs">
                            @if ($growth > 0)
                                <svg class="h-4 w-4 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="font-medium text-red-600 dark:text-red-400">+{{ number_format(abs($growth), 1) }}%</span>
                            @else
                                <svg class="h-4 w-4 text-red-600 dark:text-red-400 rotate-180" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="font-medium text-red-600 dark:text-red-400">{{ number_format($growth, 1) }}%</span>
                            @endif
                            <span class="text-black-500 dark:text-black-400">vs last week</span>
                        </div>
                    @endif
                </div>
                <div class="rounded-lg bg-red-600 p-3 shadow-lg shadow-red-600/30 dark:bg-red-700 dark:shadow-red-700/40">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Today's Transactions -->
        <div class="group relative overflow-hidden rounded-xl border-2 border-black-200 bg-gradient-to-br from-black-50 via-white to-white p-6 shadow-lg transition-all hover:scale-105 hover:border-black-400 hover:shadow-xl dark:border-black-800 dark:from-black-900 dark:via-black-900 dark:to-black-950 dark:hover:border-black-700">
            <div class="absolute inset-0 bg-gradient-to-br from-black-900/5 to-transparent opacity-0 transition-opacity group-hover:opacity-100 dark:from-white/5"></div>
            <div class="relative flex items-center justify-between">
                <div class="flex-1">
                    <flux:text class="text-sm font-medium text-black-600 dark:text-black-400 mb-1">
                        {{ __('Today\'s Transactions') }}
                    </flux:text>
                    <flux:heading size="2xl" class="text-black-900 dark:text-white">
                        {{ $this->getTodayTransactionsCount() }}
                    </flux:heading>
                    <flux:text class="mt-2 text-xs text-black-500 dark:text-black-400">
                        Avg: ${{ number_format($this->getTodayAverageTransaction(), 2) }}
                    </flux:text>
                </div>
                <div class="rounded-lg bg-black-900 p-3 shadow-lg dark:bg-white dark:shadow-white/20">
                    <svg class="h-6 w-6 text-white dark:text-black-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Customers Served -->
        <div class="group relative overflow-hidden rounded-xl border-2 border-red-300 bg-gradient-to-br from-red-100 via-red-50 to-white p-6 shadow-lg transition-all hover:scale-105 hover:border-red-500 hover:shadow-red dark:border-red-800 dark:from-red-950/70 dark:via-red-900/30 dark:to-black-900 dark:hover:border-red-700">
            <div class="absolute inset-0 bg-gradient-to-br from-red-600/10 to-transparent opacity-0 transition-opacity group-hover:opacity-100"></div>
            <div class="relative flex items-center justify-between">
                <div class="flex-1">
                    <flux:text class="text-sm font-medium text-black-600 dark:text-black-400 mb-1">
                        {{ __('Customers Served') }}
                    </flux:text>
                    <flux:heading size="2xl" class="text-red-700 dark:text-red-400">
                        {{ $this->getTodayCustomersServed() }}
                    </flux:heading>
                    <flux:text class="mt-2 text-xs text-black-500 dark:text-black-400">
                        Total: {{ $this->getTotalCustomers() }} customers
                    </flux:text>
                </div>
                <div class="rounded-lg bg-red-600 p-3 shadow-lg shadow-red-600/30 dark:bg-red-700 dark:shadow-red-700/40">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Services -->
        <div class="group relative overflow-hidden rounded-xl border-2 border-black-300 bg-gradient-to-br from-black-100 via-white to-white p-6 shadow-lg transition-all hover:scale-105 hover:border-black-500 hover:shadow-xl dark:border-black-700 dark:from-black-800 dark:via-black-900 dark:to-black-950 dark:hover:border-black-600">
            <div class="absolute inset-0 bg-gradient-to-br from-black-900/5 to-transparent opacity-0 transition-opacity group-hover:opacity-100 dark:from-white/5"></div>
            <div class="relative flex items-center justify-between">
                <div class="flex-1">
                    <flux:text class="text-sm font-medium text-black-600 dark:text-black-400 mb-1">
                        {{ __('Active Services') }}
                    </flux:text>
                    <flux:heading size="2xl" class="text-black-900 dark:text-white">
                        {{ $this->getTotalActiveServices() }}
                    </flux:heading>
                    <flux:text class="mt-2 text-xs text-black-500 dark:text-black-400">
                        {{ $this->getTotalActiveEmployees() }} active employees
                    </flux:text>
                </div>
                <div class="rounded-lg bg-black-900 p-3 shadow-lg dark:bg-white dark:shadow-white/20">
                    <svg class="h-6 w-6 text-white dark:text-black-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Data Grid -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Revenue Chart (Last 7 Days) -->
        <div class="lg:col-span-2 rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
            <div class="mb-4 flex items-center justify-between border-b border-black-200 pb-4 dark:border-black-800">
                <div>
                    <flux:heading size="lg" class="mb-1 text-red-600 dark:text-red-500">{{ __('Revenue Trend') }}</flux:heading>
                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                        {{ __('Last 7 days') }}
                    </flux:text>
                </div>
            </div>
            @php
                $revenueData = $this->getLast7DaysRevenue();
                $maxRevenue = max(array_column($revenueData, 'revenue')) ?: 1;
            @endphp
            <div class="space-y-4">
                @foreach ($revenueData as $day)
                    <div class="flex items-center gap-4">
                        <div class="w-16 text-xs font-medium text-black-600 dark:text-black-400">
                            {{ $day['day'] }}<br>{{ $day['date'] }}
                        </div>
                        <div class="flex-1">
                            <div class="relative h-10 w-full overflow-hidden rounded-lg border-2 border-red-200 bg-black-100 dark:border-red-900 dark:bg-black-800">
                                <div 
                                    class="h-full rounded-lg bg-gradient-to-r from-red-600 to-red-700 transition-all duration-500 shadow-lg shadow-red-600/30 dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40"
                                    style="width: {{ ($day['revenue'] / $maxRevenue) * 100 }}%"
                                ></div>
                            </div>
                        </div>
                        <div class="w-20 text-right text-sm font-bold text-black-900 dark:text-white">
                            ${{ number_format($day['revenue'], 0) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Top Employees Today -->
        <div class="rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
            <div class="mb-4 flex items-center justify-between border-b border-black-200 pb-4 dark:border-black-800">
                <div>
                    <flux:heading size="lg" class="mb-1 text-red-600 dark:text-red-500">{{ __('Top Employees') }}</flux:heading>
                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                        {{ __('Today') }}
                    </flux:text>
                </div>
            </div>
            <div class="space-y-3">
                @forelse ($this->getTopEmployeesToday() as $index => $employee)
                    <div class="flex items-center justify-between rounded-lg border-2 border-red-200 bg-red-50 p-3 transition-all hover:border-red-400 hover:bg-red-100 dark:border-red-900 dark:bg-red-950/30 dark:hover:border-red-700 dark:hover:bg-red-900/30">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-xs font-bold text-white shadow-lg shadow-red-600/30 dark:shadow-red-700/40">
                                {{ $index + 1 }}
                            </div>
                            <div>
                                <flux:text class="text-sm font-semibold text-black-900 dark:text-white">
                                    {{ $employee['name'] }}
                                </flux:text>
                                <flux:text class="text-xs text-black-500 dark:text-black-400">
                                    {{ $employee['transaction_count'] }} transactions
                                </flux:text>
                            </div>
                        </div>
                        <div class="text-right">
                            <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">
                                ${{ number_format($employee['total_earnings'], 2) }}
                            </flux:text>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <flux:text class="text-sm text-black-500 dark:text-black-400">
                            {{ __('No transactions today') }}
                        </flux:text>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bottom Grid -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Recent Transactions -->
        <div class="rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
            <div class="mb-4 flex items-center justify-between border-b border-black-200 pb-4 dark:border-black-800">
                <div>
                    <flux:heading size="lg" class="mb-1 text-red-600 dark:text-red-500">{{ __('Recent Transactions') }}</flux:heading>
                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                        {{ __('Latest 10 transactions') }}
                    </flux:text>
                </div>
                <flux:button variant="ghost" size="sm" :href="route('transactions')" wire:navigate class="text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30">
                    {{ __('View All') }}
                </flux:button>
            </div>
            <div class="space-y-2">
                @forelse ($this->getRecentTransactions() as $transaction)
                    <div class="flex items-center justify-between rounded-lg border-2 border-black-200 bg-white p-3 transition-all hover:border-red-300 hover:bg-red-50 dark:border-black-800 dark:bg-black-800 dark:hover:border-red-900 dark:hover:bg-red-950/20">
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <flux:text class="text-sm font-semibold text-black-900 dark:text-white">
                                    {{ $transaction->transaction_number }}
                                </flux:text>
                                <span class="rounded-full border border-red-300 bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700 dark:border-red-800 dark:bg-red-950/50 dark:text-red-400">
                                    {{ ucfirst($transaction->payment_method) }}
                                </span>
                            </div>
                            <flux:text class="text-xs text-black-500 dark:text-black-400">
                                {{ $transaction->customer->name ?? 'N/A' }} • {{ $transaction->employee->name ?? 'N/A' }}
                            </flux:text>
                        </div>
                        <div class="text-right">
                            <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">
                                ${{ number_format($transaction->total, 2) }}
                            </flux:text>
                            <flux:text class="text-xs text-black-500 dark:text-black-400">
                                {{ $transaction->created_at->format('H:i') }}
                            </flux:text>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <flux:text class="text-sm text-black-500 dark:text-black-400">
                            {{ __('No transactions yet') }}
                        </flux:text>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top Services & Payment Methods -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1">
            <!-- Top Services -->
            <div class="rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
                <div class="mb-4 border-b border-black-200 pb-4 dark:border-black-800">
                    <flux:heading size="lg" class="mb-1 text-red-600 dark:text-red-500">{{ __('Top Services') }}</flux:heading>
                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                        {{ __('Today') }}
                    </flux:text>
                </div>
                <div class="space-y-2">
                    @forelse ($this->getTopServicesToday() as $service)
                        <div class="flex items-center justify-between rounded-lg border-2 border-red-200 bg-red-50 p-2 transition-all hover:border-red-400 hover:bg-red-100 dark:border-red-900 dark:bg-red-950/30 dark:hover:border-red-700 dark:hover:bg-red-900/30">
                            <div>
                                <flux:text class="text-sm font-semibold text-black-900 dark:text-white">
                                    {{ $service['name'] }}
                                </flux:text>
                                <flux:text class="text-xs text-black-500 dark:text-black-400">
                                    {{ $service['quantity'] }}x sold
                                </flux:text>
                            </div>
                            <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">
                                ${{ number_format($service['revenue'], 2) }}
                            </flux:text>
                        </div>
                    @empty
                        <div class="py-4 text-center">
                            <flux:text class="text-xs text-black-500 dark:text-black-400">
                                {{ __('No services sold today') }}
                            </flux:text>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
                <div class="mb-4 border-b border-black-200 pb-4 dark:border-black-800">
                    <flux:heading size="lg" class="mb-1 text-red-600 dark:text-red-500">{{ __('Payment Methods') }}</flux:heading>
                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                        {{ __('Today') }}
                    </flux:text>
                </div>
                <div class="space-y-2">
                    @forelse ($this->getPaymentMethodsToday() as $method)
                        <div class="flex items-center justify-between rounded-lg border-2 border-black-200 bg-black-50 p-2 transition-all hover:border-black-400 hover:bg-black-100 dark:border-black-800 dark:bg-black-800 dark:hover:border-black-700 dark:hover:bg-black-700">
                            <div>
                                <flux:text class="text-sm font-semibold text-black-900 dark:text-white">
                                    {{ $method['method'] }}
                                </flux:text>
                                <flux:text class="text-xs text-black-500 dark:text-black-400">
                                    {{ $method['count'] }} transactions
                                </flux:text>
                            </div>
                            <flux:text class="text-sm font-bold text-black-900 dark:text-white">
                                ${{ number_format($method['total'], 2) }}
                            </flux:text>
                        </div>
                    @empty
                        <div class="py-4 text-center">
                            <flux:text class="text-xs text-black-500 dark:text-black-400">
                                {{ __('No payments today') }}
                            </flux:text>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
