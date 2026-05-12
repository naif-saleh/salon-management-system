<div class="flex h-full flex-col gap-6">
    <!-- Success Message -->
    @if (session()->has('message'))
        <x-alert-success dismissible>
            {{ session('message') }}
        </x-alert-success>
    @endif

    <!-- Error Messages -->
    @if ($errors->any())
        <x-alert-error dismissible title="{{ __('Please fix the following errors:') }}">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert-error>
    @endif

    <!-- Header -->
    <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
        <div>
            <flux:heading size="xl" class="text-gradient-red mb-1">{{ __('Services Management') }}</flux:heading>
            <flux:text class="text-sm text-black-600 dark:text-black-400">
                {{ __('Manage your salon services and pricing') }}
            </flux:text>
        </div>
        <flux:button 
            wire:click="create" 
            variant="primary" 
            class="gap-2 bg-gradient-to-r from-red-600 to-red-700 font-bold text-white shadow-lg shadow-red-600/30 transition-all hover:scale-105 hover:shadow-red dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('') }}
        </flux:button>
    </div>

    <!-- Table -->
    <div class="overflow-hidden rounded-xl border-2 border-black-200 bg-white shadow-lg dark:border-black-800 dark:bg-black-900">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-red-50 to-red-100 dark:from-red-950/50 dark:to-red-900/30">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Name') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Description') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Price') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Duration') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400 border-r-2 border-red-200 dark:border-red-900">{{ __('Status') }}</th>
                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-red-700 dark:text-red-400">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-black-200 bg-white dark:divide-black-800 dark:bg-black-900">
                    @forelse ($this->getServices() as $service)
                        <tr wire:key="service-{{ $service->id }}" class="transition-all hover:bg-red-50 dark:hover:bg-red-950/20">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <flux:text class="font-bold text-black-900 dark:text-white">{{ $service->name }}</flux:text>
                            </td>
                            <td class="px-6 py-4">
                                <flux:text class="text-sm text-black-600 dark:text-black-400 line-clamp-2 max-w-md">
                                    {{ $service->description ?? '-' }}
                                </flux:text>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1 rounded-lg bg-red-600 px-3 py-1 shadow-md shadow-red-600/30 dark:shadow-red-700/40">
                                    <flux:text class="font-bold text-white">${{ number_format($service->price, 2) }}</flux:text>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2 rounded-full border-2 border-black-200 bg-black-50 px-3 py-1 dark:border-black-700 dark:bg-black-800">
                                    <svg class="h-4 w-4 text-black-500 dark:text-black-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <flux:text class="text-sm font-medium text-black-600 dark:text-black-400">{{ $service->duration_minutes }} {{ __('min') }}</flux:text>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($service->is_active)
                                    <span class="inline-flex items-center gap-1 rounded-full border-2 border-red-300 bg-red-100 px-3 py-1 text-xs font-bold text-red-700 dark:border-red-800 dark:bg-red-950/50 dark:text-red-400">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        {{ __('Active') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full border-2 border-black-300 bg-black-100 px-3 py-1 text-xs font-bold text-black-600 dark:border-black-700 dark:bg-black-800 dark:text-black-400">
                                        {{ __('Inactive') }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button
                                        wire:click="toggleActive({{ $service->id }})"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-black-200 bg-white text-black-600 transition-all hover:border-red-400 hover:bg-red-50 hover:text-red-600 dark:border-black-800 dark:bg-black-800 dark:text-black-400 dark:hover:border-red-700 dark:hover:bg-red-950/30 dark:hover:text-red-400"
                                        title="{{ $service->is_active ? __('Deactivate') : __('Activate') }}"
                                    >
                                        @if ($service->is_active)
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @else
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @endif
                                    </button>
                                    <button
                                        wire:click="edit({{ $service->id }})"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-red-300 bg-red-50 text-red-600 transition-all hover:border-red-500 hover:bg-red-100 hover:text-red-700 dark:border-red-800 dark:bg-red-950/30 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-900/30"
                                        title="{{ __('Edit') }}"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button
                                        @click="$dispatch('open-delete-modal', { id: {{ $service->id }}, name: '{{ addslashes($service->name) }}' })"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-red-300 bg-red-50 text-red-600 transition-all hover:border-red-500 hover:bg-red-100 hover:text-red-700 dark:border-red-800 dark:bg-red-950/30 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-900/30"
                                        title="{{ __('Delete') }}"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="rounded-xl border-2 border-dashed border-red-200 bg-red-50 p-8 dark:border-red-900 dark:bg-red-950/30">
                                    <svg class="mx-auto h-12 w-12 text-red-600 dark:text-red-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    <flux:text class="text-red-700 dark:text-red-400 font-medium">{{ __('No services found. Create your first service to get started.') }}</flux:text>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    <flux:modal wire:model="showModal" name="service-form" class="max-w-2xl">
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex items-center justify-between border-b-2 border-red-200 pb-4 dark:border-red-900">
                <div>
                    <flux:heading size="xl" class="text-gradient-red mb-1">
                        {{ $editingId ? __('Edit Service') : __('Create New Service') }}
                    </flux:heading>
                    <flux:text class="text-sm text-black-600 dark:text-black-400">
                        {{ $editingId ? __('Update service information') : __('Add a new service to your salon') }}
                    </flux:text>
                </div>
                <button
                    wire:click="$set('showModal', false)"
                    class="flex h-8 w-8 items-center justify-center rounded-lg border-2 border-red-300 bg-red-50 text-red-600 transition-all hover:border-red-500 hover:bg-red-100 dark:border-red-800 dark:bg-red-950/30 dark:text-red-400 dark:hover:border-red-700 dark:hover:bg-red-900/30"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form wire:submit.prevent="save" class="space-y-6">

                <!-- Service Name -->
                <div class="space-y-2">
                    <flux:input 
                        wire:model.blur="name" 
                        :label="__('Service Name')" 
                        placeholder="{{ __('e.g., Classic Shave, Haircut') }}"
                        required 
                        autofocus 
                        class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                    />
                    @error('name')
                        <flux:text class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                    @enderror
                    <flux:text class="text-xs text-black-500 dark:text-black-400">
                        {{ __('Enter a clear, descriptive name for this service') }}
                    </flux:text>
                </div>

                <!-- Description -->
                <div class="space-y-2">
                    <flux:textarea 
                        wire:model.blur="description" 
                        :label="__('Description')" 
                        placeholder="{{ __('Brief description of the service...') }}"
                        rows="4"
                        class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                    />
                    @error('description')
                        <flux:text class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                    @enderror
                    <flux:text class="text-xs text-black-500 dark:text-black-400">
                        {{ __('Optional: Add details about what this service includes') }}
                    </flux:text>
                </div>

                <!-- Price and Duration Row -->
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-2">
                        <flux:input 
                            wire:model.blur="price" 
                            type="number" 
                            step="0.01" 
                            min="0" 
                            :label="__('Price')" 
                            placeholder="0.00"
                            required
                            class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                        />
                        @error('price')
                            <flux:text class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                        @enderror
                        <flux:text class="text-xs text-black-500 dark:text-black-400">
                            {{ __('Service price in dollars') }}
                        </flux:text>
                    </div>

                    <div class="space-y-2">
                        <flux:input 
                            wire:model.blur="durationMinutes" 
                            type="number" 
                            min="1" 
                            :label="__('Duration')" 
                            placeholder="30"
                            required
                            class="w-full border-2 border-black-200 focus:border-red-500 dark:border-black-800 dark:focus:border-red-600"
                        />
                        @error('durationMinutes')
                            <flux:text class="text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</flux:text>
                        @enderror
                        <flux:text class="text-xs text-black-500 dark:text-black-400">
                            {{ __('Estimated duration in minutes') }}
                        </flux:text>
                    </div>
                </div>

                <!-- Status Toggle -->
                <div class="flex items-center justify-between rounded-lg border-2 border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/30">
                    <div class="space-y-0.5">
                        <flux:text class="text-sm font-bold text-black-900 dark:text-white">
                            {{ __('Service Status') }}
                        </flux:text>
                        <flux:text class="text-xs text-black-600 dark:text-black-400">
                            {{ __('Active services appear in the cashier') }}
                        </flux:text>
                    </div>
                    <flux:switch wire:model="isActive" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 border-t-2 border-red-200 pt-4 dark:border-red-900">
                    <flux:button 
                        type="button" 
                        wire:click="$set('showModal', false)" 
                        variant="ghost"
                        class="px-6 border-2 border-black-200 text-black-700 hover:border-red-400 hover:bg-red-50 hover:text-red-700 dark:border-black-800 dark:text-black-300 dark:hover:border-red-700 dark:hover:bg-red-950/30 dark:hover:text-red-400"
                    >
                        {{ __('Cancel') }}
                    </flux:button>
                    <flux:button 
                        type="submit" 
                        variant="primary"
                        class="px-6 bg-gradient-to-r from-red-600 to-red-700 font-bold text-white shadow-lg shadow-red-600/30 transition-all hover:scale-105 hover:shadow-red dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="save">
                            {{ $editingId ? __('Update Service') : __('Create Service') }}
                        </span>
                        <span wire:loading wire:target="save">
                            {{ __('Saving...') }}
                        </span>
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <!-- Delete Confirmation Modal -->
    <x-confirm-delete 
        title="{{ __('Delete Service') }}"
        message="{{ __('Are you sure you want to delete this service? This action cannot be undone and will remove the service from all future transactions.') }}"
    />
</div>
