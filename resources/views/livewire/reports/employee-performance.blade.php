<div class="flex h-full flex-col gap-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
        <div>
            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Employee Performance Report') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Individual employee earnings and transaction counts') }}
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

    <!-- Search Employee -->
    <div class="relative rounded-xl border-2 border-red-200 bg-white p-4 shadow-lg dark:border-red-900 dark:bg-black-900">
        <flux:input
            wire:model.live.debounce.300ms="search"
            :label="__('Search Employee by Name, Phone, or Email')"
            placeholder="{{ __('Type employee name to filter...') }}"
            class="border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
        >
            <flux:icon icon="magnifying-glass" slot="trailing" />
        </flux:input>
        
        @if (!empty($search) && $this->getEmployeeEarnings()->isNotEmpty())
            <!-- Search Results Popup -->
            <div class="absolute left-4 right-4 top-24 z-50 mt-2 max-h-96 overflow-y-auto rounded-xl border-2 border-red-200 bg-white shadow-2xl dark:border-red-900 dark:bg-black-900">
                <div class="p-2 space-y-1">
                    @foreach ($this->getEmployeeEarnings() as $employee)
                        <button
                            wire:click="showTracking({{ $employee['id'] }})"
                            class="w-full text-left rounded-lg border-2 border-transparent p-3 hover:border-red-300 hover:bg-red-50 dark:hover:border-red-800 dark:hover:bg-red-950/30 transition-all"
                        >
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-xs font-bold text-white">
                                        {{ $loop->iteration }}
                                    </div>
                                    <div>
                                        <flux:text class="font-bold text-black-900 dark:text-white block">{{ $employee['name'] }}</flux:text>
                                        <flux:text class="text-xs text-black-500 dark:text-black-400">
                                            {{ $employee['transaction_count'] }} {{ __('transactions') }} • ${{ number_format($employee['total_earnings'], 2) }}
                                        </flux:text>
                                    </div>
                                </div>
                                <svg class="h-5 w-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
        
        @if (!empty($search))
            <div class="mt-2 flex items-center gap-2">
                <flux:text class="text-sm text-black-600 dark:text-black-400">
                    {{ __('Found') }} <span class="font-bold text-red-600 dark:text-red-400">{{ $this->getEmployeeEarnings()->count() }}</span> {{ __('result(s)') }}
                </flux:text>
                <flux:button 
                    wire:click="$set('search', '')" 
                    size="sm" 
                    variant="ghost"
                    class="text-xs border-2 border-red-200 text-red-600 hover:border-red-400 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-950/30"
                >
                    {{ __('Clear') }}
                </flux:button>
            </div>
        @endif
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

    <!-- Employee Performance Table -->
    <div class="overflow-hidden rounded-xl border-2 border-red-200 bg-white shadow-lg dark:border-red-900 dark:bg-black-900">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-950/50 dark:to-red-900/30">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Employee') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Transactions') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Customers') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Services') }}</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Avg/Transaction') }}</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400">{{ __('Total Earnings') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-red-200 bg-white dark:divide-red-900 dark:bg-black-900">
                    @forelse ($this->getEmployeeEarnings() as $index => $employee)
                        <tr class="transition-all hover:bg-red-50 dark:hover:bg-red-950/20">
                            <td class="px-6 py-4">
                                <button 
                                    wire:click="showTracking({{ $employee['id'] }})"
                                    class="flex items-center gap-3 w-full text-left hover:opacity-80 transition-opacity"
                                >
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-sm font-bold text-white shadow-lg shadow-red-600/30 dark:shadow-red-700/40">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1">
                                        <flux:text class="font-bold text-black-900 dark:text-white block">{{ $employee['name'] }}</flux:text>
                                        @if ($employee['phone'] || $employee['email'])
                                            <div class="flex items-center gap-2 mt-1">
                                                @if ($employee['phone'])
                                                    <flux:text class="text-xs text-black-500 dark:text-black-400">
                                                        <svg class="inline h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                        </svg>
                                                        {{ $employee['phone'] }}
                                                    </flux:text>
                                                @endif
                                                @if ($employee['email'])
                                                    <flux:text class="text-xs text-black-500 dark:text-black-400">
                                                        <svg class="inline h-3 w-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                        </svg>
                                                        {{ Str::limit($employee['email'], 20) }}
                                                    </flux:text>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    <svg class="h-5 w-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full border-2 border-red-300 bg-red-50 px-3 py-1 text-sm font-bold text-red-700 dark:border-red-800 dark:bg-red-950/30 dark:text-red-400">
                                    {{ $employee['transaction_count'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full border-2 border-black-200 bg-black-50 px-3 py-1 text-sm font-medium text-black-600 dark:border-black-700 dark:bg-black-800 dark:text-black-400">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    {{ $employee['customers_served'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full border-2 border-black-200 bg-black-50 px-3 py-1 text-sm font-medium text-black-600 dark:border-black-700 dark:bg-black-800 dark:text-black-400">
                                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z" />
                                    </svg>
                                    {{ $employee['services_performed'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <flux:text class="font-semibold text-black-700 dark:text-black-300">
                                    ${{ number_format($employee['avg_transaction'], 2) }}
                                </flux:text>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <flux:text class="text-lg font-bold text-red-600 dark:text-red-400">
                                    ${{ number_format($employee['total_earnings'], 2) }}
                                </flux:text>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="rounded-xl border-2 border-dashed border-red-200 bg-red-50 p-8 dark:border-red-900 dark:bg-red-950/30">
                                    <svg class="mx-auto h-12 w-12 text-red-600 dark:text-red-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <flux:text class="text-red-700 dark:text-red-400 font-medium">{{ __('No employee data for this period.') }}</flux:text>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Employee Tracking Modal -->
    @if ($showTrackingModal && $this->getSelectedEmployeeTracking())
        @php
            $tracking = $this->getSelectedEmployeeTracking();
            $employee = $tracking['employee'];
            $data = $tracking['data'];
            $transactions = $tracking['transactions'];
        @endphp
        
        <flux:modal name="employee-tracking" :show="$showTrackingModal" wire:model="showTrackingModal" class="max-w-4xl">
            <div class="space-y-6">
                <!-- Header -->
                <div class="border-b-2 border-red-200 pb-4 dark:border-red-900">
                    <div class="flex items-center justify-between">
                        <div>
                            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Employee Tracking') }}</flux:heading>
                            <flux:text class="text-sm text-black-600 dark:text-black-400">
                                {{ __('Comprehensive performance details for') }} <span class="font-bold text-red-600 dark:text-red-400">{{ $employee->name }}</span>
                            </flux:text>
                        </div>
                        <flux:button 
                            wire:click="closeTracking"
                            variant="ghost"
                            class="border-2 border-red-200 text-red-600 hover:border-red-400 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-950/30"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </flux:button>
                    </div>
                </div>

                <!-- Employee Info -->
                <div class="rounded-xl border-2 border-red-200 bg-gradient-to-r from-red-50 to-white p-6 dark:border-red-900 dark:from-red-950/30 dark:to-black-900">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <flux:text class="text-xs font-bold uppercase text-red-600 dark:text-red-400 mb-2">{{ __('Contact Information') }}</flux:text>
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <svg class="h-4 w-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <flux:text class="font-semibold text-black-900 dark:text-white">{{ $employee->name }}</flux:text>
                                </div>
                                @if ($employee->phone)
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <flux:text class="text-black-700 dark:text-black-300">{{ $employee->phone }}</flux:text>
                                    </div>
                                @endif
                                @if ($employee->email)
                                    <div class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <flux:text class="text-black-700 dark:text-black-300">{{ $employee->email }}</flux:text>
                                    </div>
                                @endif
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full border-2 {{ $employee->is_active ? 'border-red-500 bg-red-100 text-red-700 dark:border-red-600 dark:bg-red-950/30 dark:text-red-400' : 'border-black-300 bg-black-100 text-black-600 dark:border-black-700 dark:bg-black-800 dark:text-black-400' }} px-2 py-0.5 text-xs font-semibold">
                                        {{ $employee->is_active ? __('Active') : __('Inactive') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <flux:text class="text-xs font-bold uppercase text-red-600 dark:text-red-400 mb-2">{{ __('Performance Summary') }}</flux:text>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-lg border-2 border-red-200 bg-white p-3 dark:border-red-900 dark:bg-black-900">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Transactions') }}</flux:text>
                                    <flux:text class="text-lg font-bold text-red-600 dark:text-red-400 block">{{ $data['transaction_count'] }}</flux:text>
                                </div>
                                <div class="rounded-lg border-2 border-red-200 bg-white p-3 dark:border-red-900 dark:bg-black-900">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Customers') }}</flux:text>
                                    <flux:text class="text-lg font-bold text-red-600 dark:text-red-400 block">{{ $data['customers_served'] }}</flux:text>
                                </div>
                                <div class="rounded-lg border-2 border-red-200 bg-white p-3 dark:border-red-900 dark:bg-black-900">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Services') }}</flux:text>
                                    <flux:text class="text-lg font-bold text-red-600 dark:text-red-400 block">{{ $data['services_performed'] }}</flux:text>
                                </div>
                                <div class="rounded-lg border-2 border-red-200 bg-white p-3 dark:border-red-900 dark:bg-black-900">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Avg/Trans') }}</flux:text>
                                    <flux:text class="text-lg font-bold text-red-600 dark:text-red-400 block">${{ number_format($data['avg_transaction'], 2) }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Period Breakdown -->
                @php
                    $breakdowns = $tracking['periodBreakdowns'] ?? [];
                @endphp
                <div class="rounded-xl border-2 border-red-200 bg-white p-6 dark:border-red-900 dark:bg-black-900">
                    <flux:heading size="lg" class="text-red-600 dark:text-red-400 mb-4">{{ __('Performance by Period') }}</flux:heading>
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <!-- Today -->
                        <button
                            wire:click="showPeriodTransactions('today')"
                            class="rounded-lg border-2 border-red-200 bg-gradient-to-br from-red-50 to-red-100 p-4 text-left transition-all hover:border-red-400 hover:shadow-lg hover:shadow-red-600/20 dark:border-red-900 dark:from-red-950/30 dark:to-red-900/20 dark:hover:border-red-700 {{ $selectedPeriod === 'today' ? 'border-red-500 shadow-lg shadow-red-500/30' : '' }}"
                        >
                            <flux:text class="text-xs font-bold uppercase text-red-700 dark:text-red-400 mb-2">{{ __('Today') }}</flux:text>
                            <div class="space-y-1">
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Transactions') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">{{ $breakdowns['today']['transaction_count'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Earnings') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">${{ number_format($breakdowns['today']['total_earnings'] ?? 0, 2) }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Customers') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['today']['customers_served'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Services') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['today']['services_performed'] ?? 0 }}</flux:text>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-red-600 dark:text-red-400">
                                {{ __('Click to view details') }} →
                            </div>
                        </button>

                        <!-- This Week -->
                        <button
                            wire:click="showPeriodTransactions('week')"
                            class="rounded-lg border-2 border-red-200 bg-gradient-to-br from-red-50 to-red-100 p-4 text-left transition-all hover:border-red-400 hover:shadow-lg hover:shadow-red-600/20 dark:border-red-900 dark:from-red-950/30 dark:to-red-900/20 dark:hover:border-red-700 {{ $selectedPeriod === 'week' ? 'border-red-500 shadow-lg shadow-red-500/30' : '' }}"
                        >
                            <flux:text class="text-xs font-bold uppercase text-red-700 dark:text-red-400 mb-2">{{ __('This Week') }}</flux:text>
                            <div class="space-y-1">
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Transactions') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">{{ $breakdowns['week']['transaction_count'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Earnings') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">${{ number_format($breakdowns['week']['total_earnings'] ?? 0, 2) }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Customers') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['week']['customers_served'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Services') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['week']['services_performed'] ?? 0 }}</flux:text>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-red-600 dark:text-red-400">
                                {{ __('Click to view details') }} →
                            </div>
                        </button>

                        <!-- This Month -->
                        <button
                            wire:click="showPeriodTransactions('month')"
                            class="rounded-lg border-2 border-red-200 bg-gradient-to-br from-red-50 to-red-100 p-4 text-left transition-all hover:border-red-400 hover:shadow-lg hover:shadow-red-600/20 dark:border-red-900 dark:from-red-950/30 dark:to-red-900/20 dark:hover:border-red-700 {{ $selectedPeriod === 'month' ? 'border-red-500 shadow-lg shadow-red-500/30' : '' }}"
                        >
                            <flux:text class="text-xs font-bold uppercase text-red-700 dark:text-red-400 mb-2">{{ __('This Month') }}</flux:text>
                            <div class="space-y-1">
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Transactions') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">{{ $breakdowns['month']['transaction_count'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Earnings') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">${{ number_format($breakdowns['month']['total_earnings'] ?? 0, 2) }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Customers') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['month']['customers_served'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Services') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['month']['services_performed'] ?? 0 }}</flux:text>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-red-600 dark:text-red-400">
                                {{ __('Click to view details') }} →
                            </div>
                        </button>

                        <!-- This Year -->
                        <button
                            wire:click="showPeriodTransactions('year')"
                            class="rounded-lg border-2 border-red-200 bg-gradient-to-br from-red-50 to-red-100 p-4 text-left transition-all hover:border-red-400 hover:shadow-lg hover:shadow-red-600/20 dark:border-red-900 dark:from-red-950/30 dark:to-red-900/20 dark:hover:border-red-700 {{ $selectedPeriod === 'year' ? 'border-red-500 shadow-lg shadow-red-500/30' : '' }}"
                        >
                            <flux:text class="text-xs font-bold uppercase text-red-700 dark:text-red-400 mb-2">{{ __('This Year') }}</flux:text>
                            <div class="space-y-1">
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Transactions') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">{{ $breakdowns['year']['transaction_count'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Earnings') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-red-600 dark:text-red-400">${{ number_format($breakdowns['year']['total_earnings'] ?? 0, 2) }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Customers') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['year']['customers_served'] ?? 0 }}</flux:text>
                                </div>
                                <div class="flex justify-between">
                                    <flux:text class="text-xs text-black-600 dark:text-black-400">{{ __('Services') }}</flux:text>
                                    <flux:text class="text-sm font-bold text-black-900 dark:text-white">{{ $breakdowns['year']['services_performed'] ?? 0 }}</flux:text>
                                </div>
                            </div>
                            <div class="mt-2 text-xs text-red-600 dark:text-red-400">
                                {{ __('Click to view details') }} →
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="rounded-xl border-2 border-red-200 bg-white p-6 dark:border-red-900 dark:bg-black-900">
                    <flux:heading size="lg" class="text-red-600 dark:text-red-400 mb-4">{{ __('Financial Summary') }} ({{ __('Selected Period') }})</flux:heading>
                    <div class="grid gap-4 md:grid-cols-4">
                        <div class="rounded-lg border-2 border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/30">
                            <flux:text class="text-xs font-bold text-red-700 dark:text-red-400 mb-1">{{ __('Total Earnings') }}</flux:text>
                            <flux:text class="text-2xl font-bold text-red-600 dark:text-red-400">${{ number_format($data['total_earnings'], 2) }}</flux:text>
                        </div>
                        <div class="rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                            <flux:text class="text-xs font-bold text-black-700 dark:text-black-400 mb-1">{{ __('Subtotal') }}</flux:text>
                            <flux:text class="text-xl font-bold text-black-900 dark:text-white">${{ number_format($data['subtotal'], 2) }}</flux:text>
                        </div>
                        <div class="rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                            <flux:text class="text-xs font-bold text-black-700 dark:text-black-400 mb-1">{{ __('Tax Collected') }}</flux:text>
                            <flux:text class="text-xl font-bold text-black-900 dark:text-white">${{ number_format($data['tax_collected'], 2) }}</flux:text>
                        </div>
                        <div class="rounded-lg border-2 border-black-200 bg-black-50 p-4 dark:border-black-800 dark:bg-black-800">
                            <flux:text class="text-xs font-bold text-black-700 dark:text-black-400 mb-1">{{ __('Discount Given') }}</flux:text>
                            <flux:text class="text-xl font-bold text-black-900 dark:text-white">${{ number_format($data['discount_given'], 2) }}</flux:text>
                        </div>
                    </div>
                    @if ($data['best_day'])
                        <div class="mt-4 rounded-lg border-2 border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/30">
                            <flux:text class="text-sm font-bold text-red-700 dark:text-red-400">{{ __('Best Performing Day') }}</flux:text>
                            <flux:text class="text-lg font-bold text-red-600 dark:text-red-400 block">{{ $data['best_day']['date'] }} - {{ $data['best_day']['count'] }} {{ __('transactions') }}</flux:text>
                        </div>
                    @endif
                </div>

                <!-- Period Transactions Detail -->
                @if ($selectedPeriod && $periodTransactions)
                    <div class="rounded-xl border-2 border-red-200 bg-white dark:border-red-900 dark:bg-black-900">
                        <div class="border-b-2 border-red-200 p-4 dark:border-red-900">
                            <div class="flex items-center justify-between">
                                <flux:heading size="lg" class="text-red-600 dark:text-red-400">
                                    {{ __('Transactions for') }} 
                                    <span class="capitalize">
                                        @if ($selectedPeriod === 'today')
                                            {{ __('Today') }}
                                        @elseif ($selectedPeriod === 'week')
                                            {{ __('This Week') }}
                                        @elseif ($selectedPeriod === 'month')
                                            {{ __('This Month') }}
                                        @elseif ($selectedPeriod === 'year')
                                            {{ __('This Year') }}
                                        @endif
                                    </span>
                                </flux:heading>
                                <flux:button 
                                    wire:click="clearPeriodTransactions"
                                    variant="ghost"
                                    size="sm"
                                    class="border-2 border-red-200 text-red-600 hover:border-red-400 hover:bg-red-50 dark:border-red-900 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-950/30"
                                >
                                    {{ __('Close') }}
                                </flux:button>
                            </div>
                        </div>
                        <div class="overflow-x-auto max-h-96 overflow-y-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-950/50 dark:to-red-900/30 sticky top-0">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Date & Time') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Transaction #') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Customer') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Services') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Payment') }}</th>
                                        <th class="px-4 py-3 text-right text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y-2 divide-red-200 dark:divide-red-900">
                                    @forelse ($periodTransactions as $transaction)
                                        <tr class="hover:bg-red-50 dark:hover:bg-red-950/20">
                                            <td class="px-4 py-3">
                                                <flux:text class="text-sm font-semibold text-black-900 dark:text-white">{{ $transaction['date'] }}</flux:text>
                                                <flux:text class="text-xs text-red-600 dark:text-red-400 block font-mono">{{ $transaction['time'] }}</flux:text>
                                            </td>
                                            <td class="px-4 py-3">
                                                <flux:text class="text-xs font-mono text-black-600 dark:text-black-400">#{{ $transaction['transaction_number'] }}</flux:text>
                                            </td>
                                            <td class="px-4 py-3">
                                                <flux:text class="text-sm font-semibold text-black-900 dark:text-white">{{ $transaction['customer_name'] }}</flux:text>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="space-y-1">
                                                    @foreach ($transaction['services'] as $service)
                                                        <flux:text class="text-xs text-black-600 dark:text-black-400 block">
                                                            {{ $service['name'] }} 
                                                            <span class="text-black-500 dark:text-black-500">(x{{ $service['quantity'] }})</span>
                                                            <span class="text-red-600 dark:text-red-400">${{ number_format($service['price'], 2) }}</span>
                                                        </flux:text>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center rounded-full border-2 border-black-200 bg-black-50 px-2 py-1 text-xs font-medium text-black-700 dark:border-black-700 dark:bg-black-800 dark:text-black-300">
                                                    {{ ucfirst($transaction['payment_method']) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <flux:text class="font-bold text-red-600 dark:text-red-400">${{ number_format($transaction['total'], 2) }}</flux:text>
                                                @if ($transaction['discount'] > 0)
                                                    <flux:text class="text-xs text-black-500 dark:text-black-400 block line-through">${{ number_format($transaction['subtotal'] + $transaction['tax'], 2) }}</flux:text>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-8 text-center">
                                                <flux:text class="text-black-500 dark:text-black-400">{{ __('No transactions found for this period') }}</flux:text>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Recent Transactions -->
                @if (!$selectedPeriod)
                    <div class="rounded-xl border-2 border-red-200 bg-white dark:border-red-900 dark:bg-black-900">
                    <div class="border-b-2 border-red-200 p-4 dark:border-red-900">
                        <flux:heading size="lg" class="text-red-600 dark:text-red-400">{{ __('Recent Transactions') }}</flux:heading>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-950/50 dark:to-red-900/30">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Date') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Customer') }}</th>
                                    <th class="px-4 py-3 text-left text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Services') }}</th>
                                    <th class="px-4 py-3 text-right text-xs font-bold uppercase text-red-700 dark:text-red-400">{{ __('Total') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-2 divide-red-200 dark:divide-red-900">
                                @forelse ($transactions as $transaction)
                                    <tr class="hover:bg-red-50 dark:hover:bg-red-950/20">
                                        <td class="px-4 py-3">
                                            <flux:text class="text-sm text-black-900 dark:text-white">{{ $transaction->created_at->format('M d, Y') }}</flux:text>
                                            <flux:text class="text-xs text-black-500 dark:text-black-400 block">{{ $transaction->created_at->format('h:i A') }}</flux:text>
                                        </td>
                                        <td class="px-4 py-3">
                                            <flux:text class="text-sm font-semibold text-black-900 dark:text-white">{{ $transaction->customer->name }}</flux:text>
                                        </td>
                                        <td class="px-4 py-3">
                                            <flux:text class="text-xs text-black-600 dark:text-black-400">
                                                {{ $transaction->items->count() }} {{ __('service(s)') }}
                                            </flux:text>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <flux:text class="font-bold text-red-600 dark:text-red-400">${{ number_format($transaction->total, 2) }}</flux:text>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center">
                                            <flux:text class="text-black-500 dark:text-black-400">{{ __('No transactions found') }}</flux:text>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </flux:modal>
    @endif
</div>
