<?php

namespace App\Livewire\Reports;

use App\Models\TransactionItem;
use Carbon\Carbon;
use Livewire\Component;

class TopServices extends Component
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
     * Get top services by revenue.
     */
    public function getTopServices()
    {
        $range = $this->getDateRange();

        return TransactionItem::whereHas('transaction', function ($query) use ($range) {
            $query->whereBetween('created_at', [$range['start'], $range['end']]);
        })
            ->selectRaw('service_id, service_name, SUM(subtotal) as revenue, SUM(quantity) as count')
            ->groupBy('service_id', 'service_name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->service_id,
                    'name' => $item->service_name,
                    'revenue' => (float) $item->revenue,
                    'count' => (int) $item->count,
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
        return view('livewire.reports.top-services');
    }
}

