<div class="flex h-full flex-col gap-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
        <div>
            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Revenue Report') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Total income and financial overview') }}
            </flux:text>
        </div>
        <flux:button 
            :href="route('reports')" 
            variant="ghost" 
            wire:navigate
            class="border-2 border-red-200 text-red-600 hover:border-red-400 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-950/30"
        >
            {{ __('Back to Reports') }}
        </flux:button>
    </div>

    <!-- Period Selector -->
    <div class="rounded-xl border-2 border-red-200 bg-white p-4 shadow-lg dark:border-red-900 dark:bg-black-900">
        <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2">
                <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ __('Period:') }}</flux:text>
                <div class="flex gap-2">
                    <flux:button 
                        wire:click="updatePeriod('today')" 
                        :variant="$period === 'today' ? 'primary' : 'ghost'"
                        size="sm"
                        :class="$period === 'today' ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg shadow-red-600/30 dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40' : 'border-2 border-black-200 text-black-700 hover:border-red-400 hover:bg-red-50 dark:border-black-800 dark:text-black-300 dark:hover:border-red-700 dark:hover:bg-red-950/30'"
                    >
                        {{ __('Today') }}
                    </flux:button>
                    <flux:button 
                        wire:click="updatePeriod('week')" 
                        :variant="$period === 'week' ? 'primary' : 'ghost'"
                        size="sm"
                        :class="$period === 'week' ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg shadow-red-600/30 dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40' : 'border-2 border-black-200 text-black-700 hover:border-red-400 hover:bg-red-50 dark:border-black-800 dark:text-black-300 dark:hover:border-red-700 dark:hover:bg-red-950/30'"
                    >
                        {{ __('This Week') }}
                    </flux:button>
                    <flux:button 
                        wire:click="updatePeriod('month')" 
                        :variant="$period === 'month' ? 'primary' : 'ghost'"
                        size="sm"
                        :class="$period === 'month' ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg shadow-red-600/30 dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40' : 'border-2 border-black-200 text-black-700 hover:border-red-400 hover:bg-red-50 dark:border-black-800 dark:text-black-300 dark:hover:border-red-700 dark:hover:bg-red-950/30'"
                    >
                        {{ __('This Month') }}
                    </flux:button>
                    <flux:button 
                        wire:click="updatePeriod('year')" 
                        :variant="$period === 'year' ? 'primary' : 'ghost'"
                        size="sm"
                        :class="$period === 'year' ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg shadow-red-600/30 dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40' : 'border-2 border-black-200 text-black-700 hover:border-red-400 hover:bg-red-50 dark:border-black-800 dark:text-black-300 dark:hover:border-red-700 dark:hover:bg-red-950/30'"
                    >
                        {{ __('This Year') }}
                    </flux:button>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <flux:switch wire:model.live="useCustomRange" />
                <flux:text class="text-sm font-medium text-black-900 dark:text-white">{{ __('Custom Range') }}</flux:text>
            </div>
        </div>

        @if ($useCustomRange)
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <flux:input 
                    wire:model.live="startDate" 
                    type="date" 
                    :label="__('Start Date')"
                    class="border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                />
                <flux:input 
                    wire:model.live="endDate" 
                    type="date" 
                    :label="__('End Date')"
                    class="border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                />
            </div>
        @endif
    </div>

    <!-- Revenue Metrics -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border-2 border-red-200 bg-gradient-to-br from-red-50 to-white p-6 shadow-lg dark:border-red-900 dark:from-red-950/30 dark:to-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Total Revenue') }}</flux:text>
            <flux:heading size="2xl" class="mt-2 text-red-600 dark:text-red-400">
                ${{ number_format($this->getTotalRevenue(), 2) }}
            </flux:heading>
        </div>
        <div class="rounded-xl border-2 border-black-200 bg-gradient-to-br from-black-50 to-white p-6 shadow-lg dark:border-black-800 dark:from-black-800 dark:to-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Total Transactions') }}</flux:text>
            <flux:heading size="2xl" class="mt-2 text-black-900 dark:text-white">
                {{ $this->getTotalTransactions() }}
            </flux:heading>
        </div>
        <div class="rounded-xl border-2 border-black-200 bg-gradient-to-br from-black-50 to-white p-6 shadow-lg dark:border-black-800 dark:from-black-800 dark:to-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Average Transaction') }}</flux:text>
            <flux:heading size="2xl" class="mt-2 text-black-900 dark:text-white">
                ${{ number_format($this->getAverageTransactionValue(), 2) }}
            </flux:heading>
        </div>
        <div class="rounded-xl border-2 border-red-200 bg-gradient-to-br from-red-50 to-white p-6 shadow-lg dark:border-red-900 dark:from-red-950/30 dark:to-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Customers Served') }}</flux:text>
            <flux:heading size="2xl" class="mt-2 text-red-600 dark:text-red-400">
                {{ $this->getTotalCustomersServed() }}
            </flux:heading>
        </div>
    </div>

    <!-- Additional Financial Details -->
    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Total Tax Collected') }}</flux:text>
            <flux:heading size="xl" class="mt-2 text-black-900 dark:text-white">
                ${{ number_format($this->getTotalTax(), 2) }}
            </flux:heading>
        </div>
        <div class="rounded-xl border-2 border-red-200 bg-white p-6 shadow-lg dark:border-red-900 dark:bg-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Total Discount Given') }}</flux:text>
            <flux:heading size="xl" class="mt-2 text-red-600 dark:text-red-400">
                ${{ number_format($this->getTotalDiscount(), 2) }}
            </flux:heading>
        </div>
        <div class="rounded-xl border-2 border-black-200 bg-white p-6 shadow-lg dark:border-black-800 dark:bg-black-900">
            <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ __('Subtotal (Before Tax)') }}</flux:text>
            <flux:heading size="xl" class="mt-2 text-black-900 dark:text-white">
                ${{ number_format($this->getTotalRevenue() - $this->getTotalTax(), 2) }}
            </flux:heading>
        </div>
    </div>
</div>
