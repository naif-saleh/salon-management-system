<?php

namespace App\Livewire\Reports;

use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;

class Revenue extends Component
{
    public string $period = 'today';
    public ?string $startDate = null;
    public ?string $endDate = null;
    public bool $useCustomRange = false;

    public function mount(): void
    {
        $this->startDate = now()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    /**
     * Get date range based on period.
     */
    public function getDateRange(): array
    {
        if ($this->useCustomRange && $this->startDate && $this->endDate) {
            return [
                'start' => Carbon::parse($this->startDate)->startOfDay(),
                'end' => Carbon::parse($this->endDate)->endOfDay(),
            ];
        }

        return match ($this->period) {
            'today' => [
                'start' => now()->startOfDay(),
                'end' => now()->endOfDay(),
            ],
            'week' => [
                'start' => now()->startOfWeek(),
                'end' => now()->endOfWeek(),
            ],
            'month' => [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfMonth(),
            ],
            'year' => [
                'start' => now()->startOfYear(),
                'end' => now()->endOfYear(),
            ],
            default => [
                'start' => now()->startOfDay(),
                'end' => now()->endOfDay(),
            ],
        };
    }

    /**
     * Get total revenue.
     */
    public function getTotalRevenue(): float
    {
        $range = $this->getDateRange();

        return (float) Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->sum('total');
    }

    /**
     * Get total transactions count.
     */
    public function getTotalTransactions(): int
    {
        $range = $this->getDateRange();

        return Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->count();
    }

    /**
     * Get average transaction value.
     */
    public function getAverageTransactionValue(): float
    {
        $count = $this->getTotalTransactions();

        if ($count === 0) {
            return 0;
        }

        return $this->getTotalRevenue() / $count;
    }

    /**
     * Get total customers served.
     */
    public function getTotalCustomersServed(): int
    {
        $range = $this->getDateRange();

        return Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->whereNotNull('customer_id')
            ->distinct()
            ->count('customer_id');
    }

    /**
     * Get total discount given.
     */
    public function getTotalDiscount(): float
    {
        $range = $this->getDateRange();

        return (float) Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->sum('discount');
    }

    /**
     * Get total tax collected.
     */
    public function getTotalTax(): float
    {
        $range = $this->getDateRange();

        return (float) Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->sum('tax');
    }

    /**
     * Update period.
     */
    public function updatePeriod(string $period): void
    {
        $this->period = $period;
        $this->useCustomRange = false;
    }

    /**
     * Toggle custom date range.
     */
    public function toggleCustomRange(): void
    {
        $this->useCustomRange = ! $this->useCustomRange;
    }

    public function render()
    {
        return view('livewire.reports.revenue');
    }
}

