<?php

namespace App\Livewire\Reports;

use App\Models\Employee;
use App\Models\Service;
use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;

class Index extends Component
{
    public string $period = 'today'; // today, week, month, year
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
     * Get employee earnings report.
     */
    public function getEmployeeEarnings()
    {
        $range = $this->getDateRange();

        return Employee::withCount([
            'transactions' => function ($query) use ($range) {
                $query->whereBetween('created_at', [$range['start'], $range['end']]);
            },
        ])
            ->withSum([
                'transactions' => function ($query) use ($range) {
                    $query->whereBetween('created_at', [$range['start'], $range['end']]);
                },
            ], 'total')
            ->get()
            ->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'transaction_count' => $employee->transactions_count ?? 0,
                    'total_earnings' => (float) ($employee->transactions_sum_total ?? 0),
                ];
            })
            ->filter(fn ($emp) => $emp['transaction_count'] > 0)
            ->sortByDesc('total_earnings')
            ->values();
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
     * Get top services by revenue.
     */
    public function getTopServices()
    {
        $range = $this->getDateRange();

        return \App\Models\TransactionItem::whereHas('transaction', function ($query) use ($range) {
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
     * Get daily revenue trend (for week/month/year).
     */
    public function getDailyRevenueTrend()
    {
        $range = $this->getDateRange();
        $days = $range['start']->diffInDays($range['end']) + 1;

        if ($days > 90) {
            // For longer periods, group by week
            return Transaction::whereBetween('created_at', [$range['start'], $range['end']])
                ->selectRaw('DATE_FORMAT(created_at, "%Y-%u") as period, SUM(total) as total')
                ->groupBy('period')
                ->orderBy('period')
                ->get()
                ->map(function ($item) {
                    return [
                        'period' => $item->period,
                        'total' => (float) $item->total,
                    ];
                });
        }

        // For shorter periods, group by day
        return Transaction::whereBetween('created_at', [$range['start'], $range['end']])
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => Carbon::parse($item->date)->format('M d'),
                    'total' => (float) $item->total,
                ];
            });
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
        return view('livewire.reports.index');
    }
}

