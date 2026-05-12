<?php

namespace App\Livewire\Reports;

use App\Models\Employee;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Livewire\Component;

class EmployeePerformance extends Component
{
    public string $period = 'today';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public bool $useCustomRange = false;

    public string $search = '';

    public ?int $selectedEmployeeId = null;

    public bool $showTrackingModal = false;

    public ?string $selectedPeriod = null;

    public ?array $periodTransactions = null;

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
     * Get comprehensive employee earnings report.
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
            ->withSum([
                'transactions' => function ($query) use ($range) {
                    $query->whereBetween('created_at', [$range['start'], $range['end']]);
                },
            ], 'subtotal')
            ->withSum([
                'transactions' => function ($query) use ($range) {
                    $query->whereBetween('created_at', [$range['start'], $range['end']]);
                },
            ], 'tax')
            ->withSum([
                'transactions' => function ($query) use ($range) {
                    $query->whereBetween('created_at', [$range['start'], $range['end']]);
                },
            ], 'discount')
            ->get()
            ->map(function ($employee) use ($range) {
                $transactionCount = $employee->transactions_count ?? 0;
                $totalEarnings = (float) ($employee->transactions_sum_total ?? 0);
                $subtotal = (float) ($employee->transactions_sum_subtotal ?? 0);
                $tax = (float) ($employee->transactions_sum_tax ?? 0);
                $discount = (float) ($employee->transactions_sum_discount ?? 0);

                // Get unique customers served
                $customersServed = Transaction::where('employee_id', $employee->id)
                    ->whereBetween('created_at', [$range['start'], $range['end']])
                    ->distinct('customer_id')
                    ->count('customer_id');

                // Get total services performed
                $servicesPerformed = TransactionItem::whereHas('transaction', function ($query) use ($employee, $range) {
                    $query->where('employee_id', $employee->id)
                        ->whereBetween('created_at', [$range['start'], $range['end']]);
                })->sum('quantity');

                // Calculate average transaction value
                $avgTransaction = $transactionCount > 0 ? $totalEarnings / $transactionCount : 0;

                // Get best day (most transactions)
                $bestDay = Transaction::where('employee_id', $employee->id)
                    ->whereBetween('created_at', [$range['start'], $range['end']])
                    ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                    ->groupBy('date')
                    ->orderByDesc('count')
                    ->first();

                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'phone' => $employee->phone,
                    'email' => $employee->email,
                    'is_active' => $employee->is_active,
                    'transaction_count' => $transactionCount,
                    'total_earnings' => $totalEarnings,
                    'subtotal' => $subtotal,
                    'tax_collected' => $tax,
                    'discount_given' => $discount,
                    'customers_served' => $customersServed,
                    'services_performed' => (int) $servicesPerformed,
                    'avg_transaction' => $avgTransaction,
                    'best_day' => $bestDay ? [
                        'date' => Carbon::parse($bestDay->date)->format('M d, Y'),
                        'count' => $bestDay->count,
                    ] : null,
                ];
            })
            ->filter(function ($emp) {
                // Filter by search term if provided
                if (! empty($this->search)) {
                    $searchTerm = strtolower($this->search);

                    return $emp['transaction_count'] > 0 && (
                        str_contains(strtolower($emp['name']), $searchTerm) ||
                        ($emp['phone'] && str_contains(strtolower($emp['phone']), $searchTerm)) ||
                        ($emp['email'] && str_contains(strtolower($emp['email']), $searchTerm))
                    );
                }

                return $emp['transaction_count'] > 0;
            })
            ->sortByDesc('total_earnings')
            ->values();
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

    /**
     * Show tracking modal for employee.
     */
    public function showTracking(int $employeeId): void
    {
        $this->selectedEmployeeId = $employeeId;
        $this->showTrackingModal = true;
        $this->search = ''; // Clear search when showing tracking
    }

    /**
     * Close tracking modal.
     */
    public function closeTracking(): void
    {
        $this->showTrackingModal = false;
        $this->selectedEmployeeId = null;
        $this->selectedPeriod = null;
        $this->periodTransactions = null;
    }

    /**
     * Show transactions for a specific period.
     */
    public function showPeriodTransactions(string $period): void
    {
        if (! $this->selectedEmployeeId) {
            return;
        }

        $this->selectedPeriod = $period;

        $range = match ($period) {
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

        $this->periodTransactions = Transaction::where('employee_id', $this->selectedEmployeeId)
            ->whereBetween('created_at', [$range['start'], $range['end']])
            ->with(['customer', 'items'])
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'transaction_number' => $transaction->transaction_number,
                    'date' => $transaction->created_at->format('M d, Y'),
                    'time' => $transaction->created_at->format('h:i A'),
                    'datetime' => $transaction->created_at->format('Y-m-d H:i:s'),
                    'customer_name' => $transaction->customer->name,
                    'services' => $transaction->items->map(function ($item) {
                        return [
                            'name' => $item->service_name ?? 'N/A',
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                        ];
                    })->toArray(),
                    'subtotal' => $transaction->subtotal,
                    'tax' => $transaction->tax,
                    'discount' => $transaction->discount,
                    'total' => $transaction->total,
                    'payment_method' => $transaction->payment_method,
                ];
            })
            ->toArray();
    }

    /**
     * Clear period transactions view.
     */
    public function clearPeriodTransactions(): void
    {
        $this->selectedPeriod = null;
        $this->periodTransactions = null;
    }

    /**
     * Get selected employee tracking details.
     */
    public function getSelectedEmployeeTracking()
    {
        if (! $this->selectedEmployeeId) {
            return null;
        }

        $range = $this->getDateRange();
        $employee = Employee::find($this->selectedEmployeeId);

        if (! $employee) {
            return null;
        }

        $transactions = Transaction::where('employee_id', $employee->id)
            ->whereBetween('created_at', [$range['start'], $range['end']])
            ->with(['customer', 'items'])
            ->orderByDesc('created_at')
            ->get();

        $employeeData = $this->getEmployeeEarnings()->firstWhere('id', $employee->id);

        // Get period breakdowns
        $periodBreakdowns = $this->getPeriodBreakdowns($employee->id);

        return [
            'employee' => $employee,
            'data' => $employeeData,
            'transactions' => $transactions,
            'periodBreakdowns' => $periodBreakdowns,
        ];
    }

    /**
     * Get period breakdowns for an employee.
     */
    private function getPeriodBreakdowns(int $employeeId): array
    {
        // Today
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();
        $todayData = $this->getEmployeePeriodData($employeeId, $todayStart, $todayEnd);

        // This Week
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $weekData = $this->getEmployeePeriodData($employeeId, $weekStart, $weekEnd);

        // This Month
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $monthData = $this->getEmployeePeriodData($employeeId, $monthStart, $monthEnd);

        // This Year
        $yearStart = now()->startOfYear();
        $yearEnd = now()->endOfYear();
        $yearData = $this->getEmployeePeriodData($employeeId, $yearStart, $yearEnd);

        return [
            'today' => $todayData,
            'week' => $weekData,
            'month' => $monthData,
            'year' => $yearData,
        ];
    }

    /**
     * Get employee data for a specific period.
     */
    private function getEmployeePeriodData(int $employeeId, Carbon|CarbonImmutable $start, Carbon|CarbonImmutable $end): array
    {
        $transactions = Transaction::where('employee_id', $employeeId)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $transactionCount = $transactions->count();
        $totalEarnings = $transactions->sum('total');
        $subtotal = $transactions->sum('subtotal');
        $tax = $transactions->sum('tax');
        $discount = $transactions->sum('discount');

        $customersServed = $transactions->pluck('customer_id')->unique()->count();

        $servicesPerformed = TransactionItem::whereHas('transaction', function ($query) use ($employeeId, $start, $end) {
            $query->where('employee_id', $employeeId)
                ->whereBetween('created_at', [$start, $end]);
        })->sum('quantity');

        $avgTransaction = $transactionCount > 0 ? $totalEarnings / $transactionCount : 0;

        return [
            'transaction_count' => $transactionCount,
            'total_earnings' => (float) $totalEarnings,
            'subtotal' => (float) $subtotal,
            'tax_collected' => (float) $tax,
            'discount_given' => (float) $discount,
            'customers_served' => $customersServed,
            'services_performed' => (int) $servicesPerformed,
            'avg_transaction' => $avgTransaction,
        ];
    }

    public function render()
    {
        return view('livewire.reports.employee-performance');
    }
}
