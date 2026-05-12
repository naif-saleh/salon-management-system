<?php

namespace App\Livewire\Transactions;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $selectedTransactionId = null;

    /**
     * Get filtered transactions.
     */
    public function getTransactionsProperty()
    {
        return Transaction::with(['customer', 'user', 'items'])
            ->when($this->search, function ($query) {
                $query->where('transaction_number', 'like', "%{$this->search}%")
                    ->orWhereHas('customer', function ($q) {
                        $q->where('name', 'like', "%{$this->search}%");
                    });
            })
            ->latest()
            ->paginate(20);
    }

    /**
     * Get today's sales summary.
     */
    public function getTodaySalesProperty()
    {
        return Transaction::whereDate('created_at', today())
            ->selectRaw('COUNT(*) as count, SUM(total) as total')
            ->first();
    }

    /**
     * View transaction details.
     */
    public function viewTransaction(int $id): void
    {
        $this->selectedTransactionId = $id;
    }

    /**
     * Close transaction details.
     */
    public function closeTransactionDetails(): void
    {
        $this->selectedTransactionId = null;
    }

    public function render()
    {
        return view('livewire.transactions.index');
    }
}

