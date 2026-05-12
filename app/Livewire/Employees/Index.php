<?php

namespace App\Livewire\Employees;

use App\Models\Employee;
use Livewire\Component;

class Index extends Component
{
    public ?int $editingId = null;
    public string $name = '';
    public ?string $phone = null;
    public ?string $email = null;
    public bool $isActive = true;
    public ?string $notes = null;
    public bool $showModal = false;

    /**
     * Get all employees.
     */
    public function getEmployees()
    {
        return Employee::orderBy('name')->get();
    }

    /**
     * Open create modal.
     */
    public function create(): void
    {
        $this->reset(['editingId', 'name', 'phone', 'email', 'isActive', 'notes']);
        $this->showModal = true;
    }

    /**
     * Open edit modal.
     */
    public function edit(int $id): void
    {
        $employee = Employee::findOrFail($id);
        $this->editingId = $employee->id;
        $this->name = $employee->name;
        $this->phone = $employee->phone;
        $this->email = $employee->email;
        $this->isActive = $employee->is_active;
        $this->notes = $employee->notes;
        $this->showModal = true;
    }

    /**
     * Save employee.
     */
    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'isActive' => ['boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($this->editingId) {
            $employee = Employee::findOrFail($this->editingId);
            $employee->update([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'is_active' => $validated['isActive'],
                'notes' => $validated['notes'],
            ]);
            session()->flash('message', __('Employee updated successfully!'));
        } else {
            Employee::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'is_active' => $validated['isActive'],
                'notes' => $validated['notes'],
            ]);
            session()->flash('message', __('Employee created successfully!'));
        }

        $this->showModal = false;
        $this->reset(['editingId', 'name', 'phone', 'email', 'isActive', 'notes']);
    }

    /**
     * Delete employee.
     */
    public function delete(int $id): void
    {
        $employee = Employee::findOrFail($id);
        $employeeName = $employee->name;
        $employee->delete();
        session()->flash('message', __('Employee ":name" deleted successfully!', ['name' => $employeeName]));
    }

    /**
     * Toggle employee active status.
     */
    public function toggleActive(int $id): void
    {
        $employee = Employee::findOrFail($id);
        $employee->update(['is_active' => ! $employee->is_active]);
        $status = $employee->is_active ? __('activated') : __('deactivated');
        session()->flash('message', __('Employee ":name" :status successfully!', ['name' => $employee->name, 'status' => $status]));
    }

    public function render()
    {
        return view('livewire.employees.index');
    }
}

