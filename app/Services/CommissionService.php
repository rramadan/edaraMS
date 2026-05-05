<?php

namespace App\Services;

use App\Models\Commission;
use App\Models\SalesInvoice;
use App\Models\User;
use App\Models\Salary;
use App\Models\EmployeeBonus;

class CommissionService
{
    /**
     * Calculate commission for an employee in a specific month
     */
    public function calculateCommission(User $employee, int $month, int $year): Commission
    {
        $salary = $employee->salary ?? null;
        if (!$salary) {
            throw new \Exception('لم يتم تعيين راتب للموظف');
        }
        
        // Get sales data
        $sales = SalesInvoice::where('employee_id', $employee->id)
                            ->whereMonth('invoice_date', $month)
                            ->whereYear('invoice_date', $year)
                            ->sum('total_amount');
        
        $invoiceCount = SalesInvoice::where('employee_id', $employee->id)
                                   ->whereMonth('invoice_date', $month)
                                   ->whereYear('invoice_date', $year)
                                   ->count();
        
        // Calculate commission based on type
        $commissionAmount = $this->calculateCommissionAmount(
            $salary->commission_type,
            $sales,
            $invoiceCount,
            $salary->commission_rate
        );
        
        // Check and add bonus if sales exceed threshold
        $bonusAmount = 0;
        if ($sales >= 50000) {
            $bonusAmount = ($sales - 50000) * 0.05; // 5% bonus on sales above 50000
        }
        
        $commission = Commission::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'month' => $month,
                'year' => $year
            ],
            [
                'total_sales' => $sales,
                'number_of_invoices' => $invoiceCount,
                'commission_rate' => $salary->commission_rate,
                'commission_amount' => $commissionAmount,
                'calculation_type' => $salary->commission_type,
                'bonus_amount' => $bonusAmount
            ]
        );
        
        // Check if bonus should be created
        if ($bonusAmount > 0) {
            $this->createBonusRecord($employee, $bonusAmount, $month, $year);
        }
        
        return $commission;
    }
    
    /**
     * Calculate actual commission amount based on type
     */
    private function calculateCommissionAmount(
        string $type,
        float $sales,
        int $invoiceCount,
        float $rate
    ): float {
        return match ($type) {
            'fixed_rate' => ($sales * $rate) / 100,
            'sales_based' => ($sales * $rate) / 100,
            'invoices_based' => $invoiceCount * $rate,
            default => 0
        };
    }
    
    /**
     * Calculate commissions for all employees in a month
     */
    public function calculateMonthlyCommissions(int $month, int $year): int
    {
        $employees = User::whereHas('employee.salary', function ($q) {
            $q->where('is_active', true);
        })->get();
        
        $count = 0;
        foreach ($employees as $employee) {
            try {
                $this->calculateCommission($employee, $month, $year);
                $count++;
            } catch (\Exception $e) {
                // Skip employees without salary setup
                continue;
            }
        }
        
        return $count;
    }
    
    /**
     * Create bonus record for sales milestone
     */
    private function createBonusRecord(
        User $employee,
        float $amount,
        int $month,
        int $year
    ): EmployeeBonus {
        return EmployeeBonus::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'month' => $month,
                'year' => $year,
                'bonus_type' => 'sales_milestone'
            ],
            [
                'amount' => $amount,
                'reason' => 'بونص تجاوز حد المبيعات المحددة',
                'status' => 'pending'
            ]
        );
    }
    
    /**
     * Get employee commission history
     */
    public function getEmployeeCommissionHistory(User $employee, int $months = 12): \Illuminate\Database\Eloquent\Collection
    {
        $fromDate = now()->subMonths($months);
        
        return Commission::where('employee_id', $employee->id)
                        ->where('created_at', '>=', $fromDate)
                        ->orderByDesc('year')
                        ->orderByDesc('month')
                        ->get();
    }
    
    /**
     * Calculate average commission
     */
    public function calculateAverageCommission(User $employee, int $months = 12): float
    {
        $fromDate = now()->subMonths($months);
        
        return Commission::where('employee_id', $employee->id)
                        ->where('created_at', '>=', $fromDate)
                        ->avg('commission_amount') ?? 0;
    }
    
    /**
     * Get top performers by commission
     */
    public function getTopPerformers(int $month, int $year, int $limit = 10)
    {
        return Commission::where('month', $month)
                        ->where('year', $year)
                        ->with('employee')
                        ->orderByDesc('total_sales')
                        ->limit($limit)
                        ->get();
    }
}
