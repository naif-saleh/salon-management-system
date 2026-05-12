<div class="flex h-full flex-col gap-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
        <div>
            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Payment Method Breakdown') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Revenue breakdown by payment method') }}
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

    <!-- Payment Method Breakdown -->
    <div class="grid gap-6 md:grid-cols-3">
        @forelse ($this->getPaymentMethodBreakdown() as $method)
            <div class="rounded-xl border-2 border-red-200 bg-gradient-to-br from-red-50 to-white p-6 shadow-lg transition-all hover:scale-105 hover:border-red-400 hover:shadow-red dark:border-red-900 dark:from-red-950/30 dark:to-black-900 dark:hover:border-red-700">
                <div class="mb-4 flex items-center justify-between">
                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $method['method'] }}</flux:text>
                    <div class="rounded-lg bg-red-600 p-2 shadow-md shadow-red-600/30 dark:shadow-red-700/40">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline justify-between">
                    <flux:heading size="2xl" class="text-red-600 dark:text-red-400">
                        ${{ number_format($method['total'], 2) }}
                    </flux:heading>
                    <flux:text class="text-xs font-medium text-black-500 dark:text-black-400">
                        {{ $method['count'] }} {{ __('transactions') }}
                    </flux:text>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="rounded-xl border-2 border-dashed border-red-200 bg-red-50 p-8 text-center dark:border-red-900 dark:bg-red-950/30">
                    <svg class="mx-auto h-12 w-12 text-red-600 dark:text-red-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <flux:text class="text-red-700 dark:text-red-400 font-medium">{{ __('No payment method data for this period.') }}</flux:text>
                </div>
            </div>
        @endforelse
    </div>
</div>
