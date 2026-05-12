<div class="flex h-full flex-col gap-6">
    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
        <div>
            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Top Services Report') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Most popular and profitable services') }}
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

    <!-- Top Services Table -->
    <div class="overflow-hidden rounded-xl border-2 border-black-200 bg-white shadow-lg dark:border-black-800 dark:bg-black-900">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-950/50 dark:to-red-900/30">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Service') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Count') }}</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400">{{ __('Revenue') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-black-200 bg-white dark:divide-black-800 dark:bg-black-900">
                    @forelse ($this->getTopServices() as $index => $service)
                        <tr class="transition-all hover:bg-red-50 dark:hover:bg-red-950/20">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-red-600 to-red-800 text-xs font-bold text-white shadow-lg shadow-red-600/30 dark:shadow-red-700/40">
                                        {{ $index + 1 }}
                                    </div>
                                    <flux:text class="font-bold text-black-900 dark:text-white">{{ $service['name'] }}</flux:text>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 rounded-full border-2 border-black-200 bg-black-50 px-3 py-1 text-sm font-medium text-black-600 dark:border-black-700 dark:bg-black-800 dark:text-black-400">
                                    {{ $service['count'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-3 py-1 shadow-md shadow-red-600/30 dark:shadow-red-700/40">
                                    <flux:text class="font-bold text-white">
                                        ${{ number_format($service['revenue'], 2) }}
                                    </flux:text>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-12 text-center">
                                <div class="rounded-xl border-2 border-dashed border-red-200 bg-red-50 p-8 dark:border-red-900 dark:bg-red-950/30">
                                    <svg class="mx-auto h-12 w-12 text-red-600 dark:text-red-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <flux:text class="text-red-700 dark:text-red-400 font-medium">{{ __('No service data for this period.') }}</flux:text>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
