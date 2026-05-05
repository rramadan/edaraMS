<?php

namespace App\Services;

use App\Models\Payslip;
use App\Models\Advance;
use App\Models\Commission;
use App\Models\Salary;
use App\Models\SalaryComponent;

class SalaryService
{
    /**
     * Calculate salary components for a payslip
     */
    public function calculatePayslipDetails(Payslip $payslip): void
    {
        $salary = $payslip->salary;
        if (!$salary) return;
        
        // Calculate additions
        $additions = $salary->components()
                           ->where('type', 'addition')
                           ->get();
        
        $additionsTotal = 0;
        foreach ($additions as $component) {
            if ($component->is_percentage) {
                $additionsTotal += ($salary->base_salary * $component->amount) / 100;
            } else {
                $additionsTotal += $component->amount;
            }
        }
        
        // Calculate deductions
        $deductions = $salary->components()
                            ->where('type', 'deduction')
                            ->get();
        
        $deductionsTotal = 0;
        foreach ($deductions as $component) {
            if ($component->is_percentage) {
                $deductionsTotal += ($salary->base_salary * $component->amount) / 100;
            } else {
                $deductionsTotal += $component->amount;
            }
        }
        
        $payslip->update([
            'basic_salary' => $salary->base_salary,
            'additions' => $additionsTotal,
            'deductions' => $deductionsTotal,
        ]);
        
        $this->calculateNetSalary($payslip);
    }
    
    /**
     * Calculate and deduct advances from payslip
     */
    public function deductAdvances(Payslip $payslip): void
    {
        $advances = Advance::where('employee_id', $payslip->employee_id)
                          ->where('status', 'approved')
                          ->where('started_deducting_from', '<=', now()->date)
                          ->get();
        
        $totalDeduction = 0;
        foreach ($advances as $advance) {
            $monthlyDeduction = $advance->amount / $advance->installments;
            $totalDeduction += $monthlyDeduction;
        }
        
        $payslip->update(['advances_deducted' => $totalDeduction]);
        $this->calculateNetSalary($payslip);
    }
    
    /**
     * Calculate commission for payslip
     */
    public function calculateCommission(Payslip $payslip): void
    {
        $commission = Commission::where('employee_id', $payslip->employee_id)
                               ->where('month', $payslip->month)
                               ->where('year', $payslip->year)
                               ->first();
        
        if ($commission) {
            $payslip->update([
                'commissions' => $commission->commission_amount + ($commission->bonus_amount ?? 0)
            ]);
            $this->calculateNetSalary($payslip);
        }
    }
    
    /**
     * Calculate final net salary
     */
    public function calculateNetSalary(Payslip $payslip): void
    {
        $netSalary = $payslip->basic_salary +
                    ($payslip->additions ?? 0) +
                    ($payslip->commissions ?? 0) -
                    ($payslip->deductions ?? 0) -
                    ($payslip->advances_deducted ?? 0);
        
        $payslip->update(['net_salary' => max(0, $netSalary)]);
    }
    
    /**
     * Generate payslips for all employees in a month
     */
    public function generateMonthlyPayslips(int $month, int $year): int
    {
        $salaries = Salary::where('is_active', true)
                         ->with('employee')
                         ->get();
        
        $count = 0;
        foreach ($salaries as $salary) {
            // Check if payslip already exists
            $existing = Payslip::where('employee_id', $salary->employee_id)
                              ->where('month', $month)
                              ->where('year', $year)
                              ->first();
            
            if ($existing) continue;
            
            $payslip = Payslip::create([
                'salary_id' => $salary->id,
                'employee_id' => $salary->employee_id,
                'month' => $month,
                'year' => $year,
                'basic_salary' => $salary->base_salary,
                'additions' => 0,
                'deductions' => 0,
                'commissions' => 0,
                'advances_deducted' => 0,
                'daily_salary' => 0,
                'absent_days' => 0,
                'attendance_deduction' => 0,
                'net_salary' => $salary->base_salary,
                'created_by' => auth()->id(),
                'status' => 'draft'
            ]);
            
            // Calculate all components and payroll adjustments
            app(\App\HR\Services\PayrollService::class)->calculatePayroll($payslip);
            
            $count++;
        }
        
        return $count;
    }
    
    /**
     * Update payslip with all calculations
     */
    public function updatePayslipCalculations(Payslip $payslip): void
    {
        $this->calculatePayslipDetails($payslip);
        $this->calculateCommission($payslip);
        $this->deductAdvances($payslip);
    }
}
