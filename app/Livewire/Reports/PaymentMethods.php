<?php

namespace App\Livewire\Reports;

use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;

class PaymentMethods extends Component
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
     * Get payment method breakdown.
     */
    public function getPaymentMethodBreakdown()
    {
        $range = $this->getDateRange();

        return Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->groupBy('payment_method')
            ->get()
            ->map(function ($item) {
                return [
                    'method' => ucfirst(str_replace('_', ' ', $item->payment_method)),
                    'count' => $item->count,
                    'total' => (float) $item->total,
                ];
            });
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
        return view('livewire.reports.payment-methods');
    }
}

