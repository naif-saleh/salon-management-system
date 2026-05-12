<?php

use App\Models\Service;
use Livewire\Volt\Component;

new class extends Component {
    public ?int $editingId = null;
    public string $name = '';
    public ?string $description = null;
    public float $price = 0;
    public int $durationMinutes = 30;
    public bool $isActive = true;
    public bool $showModal = false;

    /**
     * Get all services.
     */
    public function getServicesProperty()
    {
        return Service::orderBy('name')->get();
    }

    /**
     * Open create modal.
     */
    public function create(): void
    {
        $this->reset(['editingId', 'name', 'description', 'price', 'durationMinutes', 'isActive']);
        $this->showModal = true;
    }

    /**
     * Open edit modal.
     */
    public function edit(int $id): void
    {
        $service = Service::findOrFail($id);
        $this->editingId = $service->id;
        $this->name = $service->name;
        $this->description = $service->description;
        $this->price = $service->price;
        $this->durationMinutes = $service->duration_minutes;
        $this->isActive = $service->is_active;
        $this->showModal = true;
    }

    /**
     * Save service.
     */
    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'durationMinutes' => ['required', 'integer', 'min:1'],
            'isActive' => ['boolean'],
        ]);

        if ($this->editingId) {
            $service = Service::findOrFail($this->editingId);
            $service->update([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'duration_minutes' => $validated['durationMinutes'],
                'is_active' => $validated['isActive'],
            ]);
            $this->dispatch('service-updated');
        } else {
            Service::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'duration_minutes' => $validated['durationMinutes'],
                'is_active' => $validated['isActive'],
            ]);
            $this->dispatch('service-created');
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'description', 'price', 'durationMinutes', 'isActive']);
    }

    /**
     * Delete service.
     */
    public function delete(int $id): void
    {
        Service::findOrFail($id)->delete();
        $this->dispatch('service-deleted');
    }

    /**
     * Toggle service active status.
     */
    public function toggleActive(int $id): void
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => ! $service->is_active]);
        $this->dispatch('service-updated');
    }
}; ?>

<x-layouts.app :title="__('Services')">
    <div class="flex h-full flex-col gap-6">
        <div class="flex items-center justify-between">
            <flux:heading size="xl">{{ __('Services Management') }}</flux:heading>
            <flux:button wire:click="create" variant="primary">
                {{ __('Add Service') }}
            </flux:button>
        </div>

        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-neutral-50 dark:bg-neutral-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Name') }}</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Description') }}</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Price') }}</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Duration') }}</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold">{{ __('Status') }}</th>
                            <th class="px-4 py-3 text-right text-sm font-semibold">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                        @forelse ($this->services as $service)
                            <tr wire:key="service-{{ $service->id }}">
                                <td class="px-4 py-3">
                                    <flux:text class="font-medium">{{ $service->name }}</flux:text>
                                </td>
                                <td class="px-4 py-3">
                                    <flux:text class="text-sm opacity-70">{{ $service->description ?? '-' }}</flux:text>
                                </td>
                                <td class="px-4 py-3">
                                    <flux:text class="font-semibold">${{ number_format($service->price, 2) }}</flux:text>
                                </td>
                                <td class="px-4 py-3">
                                    <flux:text class="text-sm">{{ $service->duration_minutes }} {{ __('min') }}</flux:text>
                                </td>
                                <td class="px-4 py-3">
                                    <flux:badge :variant="$service->is_active ? 'success' : 'neutral'">
                                        {{ $service->is_active ? __('Active') : __('Inactive') }}
                                    </flux:badge>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button wire:click="toggleActive({{ $service->id }})" variant="ghost" size="sm">
                                            {{ $service->is_active ? __('Deactivate') : __('Activate') }}
                                        </flux:button>
                                        <flux:button wire:click="edit({{ $service->id }})" variant="ghost" size="sm">
                                            {{ __('Edit') }}
                                        </flux:button>
                                        <flux:button wire:click="delete({{ $service->id }})" variant="ghost" size="sm" wire:confirm="{{ __('Are you sure you want to delete this service?') }}">
                                            {{ __('Delete') }}
                                        </flux:button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center">
                                    <flux:callout variant="info">
                                        {{ __('No services found. Create your first service to get started.') }}
                                    </flux:callout>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    @if ($showModal)
        <flux:modal wire:model="showModal" name="service-form">
            <flux:heading size="lg">{{ $editingId ? __('Edit Service') : __('Create Service') }}</flux:heading>

            <form wire:submit="save" class="space-y-4">
                <flux:input wire:model="name" :label="__('Name')" required autofocus />
                <flux:textarea wire:model="description" :label="__('Description')" rows="3" />
                <flux:input wire:model="price" type="number" step="0.01" min="0" :label="__('Price')" required />
                <flux:input wire:model="durationMinutes" type="number" min="1" :label="__('Duration (minutes)')" required />
                <flux:switch wire:model="isActive" :label="__('Active')" />

                <div class="flex gap-2">
                    <flux:button type="button" wire:click="$set('showModal', false)" variant="ghost" class="flex-1">
                        {{ __('Cancel') }}
                    </flux:button>
                    <flux:button type="submit" variant="primary" class="flex-1">
                        {{ __('Save') }}
                    </flux:button>
                </div>
            </form>
        </flux:modal>
    @endif
</x-layouts.app>
