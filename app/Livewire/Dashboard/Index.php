<?php

namespace App\Livewire\Dashboard;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    /**
     * Get today's revenue.
     */
    public function getTodayRevenue(): float
    {
        return (float) Transaction::whereDate('created_at', today())
            ->sum('total');
    }

    /**
     * Get today's transactions count.
     */
    public function getTodayTransactionsCount(): int
    {
        return Transaction::whereDate('created_at', today())
            ->count();
    }

    /**
     * Get today's customers served.
     */
    public function getTodayCustomersServed(): int
    {
        return Transaction::whereDate('created_at', today())
            ->distinct('customer_id')
            ->count('customer_id');
    }

    /**
     * Get today's average transaction value.
     */
    public function getTodayAverageTransaction(): float
    {
        $count = $this->getTodayTransactionsCount();

        if ($count === 0) {
            return 0;
        }

        return $this->getTodayRevenue() / $count;
    }

    /**
     * Get revenue for last 7 days.
     */
    public function getLast7DaysRevenue(): array
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = (float) Transaction::whereDate('created_at', $date)
                ->sum('total');
            $data[] = [
                'date' => $date->format('M d'),
                'day' => $date->format('D'),
                'revenue' => $revenue,
            ];
        }

        return $data;
    }

    /**
     * Get top employees for today.
     */
    public function getTopEmployeesToday(): array
    {
        return Employee::withCount([
            'transactions' => function ($query) {
                $query->whereDate('created_at', today());
            },
        ])
            ->withSum([
                'transactions' => function ($query) {
                    $query->whereDate('created_at', today());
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
            ->take(5)
            ->values()
            ->toArray();
    }

    /**
     * Get recent transactions.
     */
    public function getRecentTransactions()
    {
        return Transaction::with(['customer', 'employee'])
            ->latest()
            ->take(10)
            ->get();
    }

    /**
     * Get top services today.
     */
    public function getTopServicesToday(): array
    {
        $today = today();

        return DB::table('transaction_items')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereDate('transactions.created_at', $today)
            ->select(
                'transaction_items.service_name',
                DB::raw('SUM(transaction_items.quantity) as total_quantity'),
                DB::raw('SUM(transaction_items.subtotal) as total_revenue')
            )
            ->groupBy('transaction_items.service_name')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get()
            ->map(function ($service) {
                return [
                    'name' => $service->service_name,
                    'quantity' => (int) $service->total_quantity,
                    'revenue' => (float) $service->total_revenue,
                ];
            })
            ->toArray();
    }

    /**
     * Get payment methods breakdown for today.
     */
    public function getPaymentMethodsToday(): array
    {
        return Transaction::whereDate('created_at', today())
            ->select('payment_method', DB::raw('SUM(total) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('payment_method')
            ->get()
            ->map(function ($method) {
                return [
                    'method' => ucfirst($method->payment_method),
                    'total' => (float) $method->total,
                    'count' => (int) $method->count,
                ];
            })
            ->toArray();
    }

    /**
     * Get week over week growth.
     */
    public function getWeekOverWeekGrowth(): float
    {
        $thisWeek = Transaction::whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ])->sum('total');

        $lastWeek = Transaction::whereBetween('created_at', [
            now()->subWeek()->startOfWeek(),
            now()->subWeek()->endOfWeek(),
        ])->sum('total');

        if ($lastWeek == 0) {
            return $thisWeek > 0 ? 100 : 0;
        }

        return (($thisWeek - $lastWeek) / $lastWeek) * 100;
    }

    /**
     * Get month over month growth.
     */
    public function getMonthOverMonthGrowth(): float
    {
        $thisMonth = Transaction::whereBetween('created_at', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->sum('total');

        $lastMonth = Transaction::whereBetween('created_at', [
            now()->subMonth()->startOfMonth(),
            now()->subMonth()->endOfMonth(),
        ])->sum('total');

        if ($lastMonth == 0) {
            return $thisMonth > 0 ? 100 : 0;
        }

        return (($thisMonth - $lastMonth) / $lastMonth) * 100;
    }

    /**
     * Get total active services.
     */
    public function getTotalActiveServices(): int
    {
        return Service::where('is_active', true)->count();
    }

    /**
     * Get total active employees.
     */
    public function getTotalActiveEmployees(): int
    {
        return Employee::where('is_active', true)->count();
    }

    /**
     * Get total customers.
     */
    public function getTotalCustomers(): int
    {
        return Customer::count();
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}
