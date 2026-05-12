<?php

namespace App\Livewire\Services;

use App\Models\Service;
use Livewire\Component;

class Index extends Component
{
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
    public function getServices()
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
            session()->flash('message', __('Service updated successfully!'));
        } else {
            Service::create([
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'duration_minutes' => $validated['durationMinutes'],
                'is_active' => $validated['isActive'],
            ]);
            session()->flash('message', __('Service created successfully!'));
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'description', 'price', 'durationMinutes', 'isActive']);
    }

    /**
     * Delete service.
     */
    public function delete(int $id): void
    {
        $service = Service::findOrFail($id);
        $serviceName = $service->name;
        $service->delete();
        session()->flash('message', __('Service ":name" deleted successfully!', ['name' => $serviceName]));
    }

    /**
     * Toggle service active status.
     */
    public function toggleActive(int $id): void
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => ! $service->is_active]);
        $status = $service->is_active ? __('activated') : __('deactivated');
        session()->flash('message', __('Service ":name" :status successfully!', ['name' => $service->name, 'status' => $status]));
    }

    public function render()
    {
        return view('livewire.services.index');
    }
}

