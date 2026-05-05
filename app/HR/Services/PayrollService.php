<?php

namespace App\HR\Services;

use App\Models\Advance;
use App\Models\Attendance;
use App\Models\EmployeeTransaction;
use App\Models\Payslip;
use App\Models\Salary;
use App\Models\User;
use App\Services\SalaryService;
use Carbon\Carbon;

class PayrollService
{
    protected SalaryService $salaryService;

    public function __construct(SalaryService $salaryService)
    {
        $this->salaryService = $salaryService;
    }

    public function calculateAttendanceDeduction(Payslip $payslip): array
    {
        $salary = $payslip->salary;

        if (!$salary) {
            return [
                'absent_days' => 0,
                'daily_salary' => 0,
                'attendance_deduction' => 0,
            ];
        }

        $monthDate = Carbon::create($payslip->year, $payslip->month, 1);
        $daysInMonth = $monthDate->daysInMonth;
        $dailySalary = $salary->base_salary / max(1, $daysInMonth);

        $absentDays = Attendance::where('employee_id', $payslip->employee_id)
            ->whereMonth('attendance_date', $payslip->month)
            ->whereYear('attendance_date', $payslip->year)
            ->where('is_absent', true)
            ->count();

        $attendanceDeduction = round($absentDays * $dailySalary, 2);

        return [
            'absent_days' => $absentDays,
            'daily_salary' => round($dailySalary, 2),
            'attendance_deduction' => $attendanceDeduction,
        ];
    }

    public function calculatePayroll(Payslip $payslip): void
    {
        $this->salaryService->calculatePayslipDetails($payslip);
        $this->salaryService->calculateCommission($payslip);
        $this->salaryService->deductAdvances($payslip);

        $attendance = $this->calculateAttendanceDeduction($payslip);

        $payslip->update([
            'absent_days' => $attendance['absent_days'],
            'daily_salary' => $attendance['daily_salary'],
            'attendance_deduction' => $attendance['attendance_deduction'],
            'net_salary' => max(
                0,
                $payslip->basic_salary +
                ($payslip->additions ?? 0) +
                ($payslip->commissions ?? 0) -
                ($payslip->deductions ?? 0) -
                ($attendance['attendance_deduction']) -
                ($payslip->advances_deducted ?? 0)
            ),
        ]);
    }

    public function generatePayslipForSalary(Salary $salary, int $month, int $year, int $createdBy): Payslip
    {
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
            'attendance_deduction' => 0,
            'daily_salary' => 0,
            'absent_days' => 0,
            'net_salary' => $salary->base_salary,
            'created_by' => $createdBy,
            'status' => 'draft',
        ]);

        $this->calculatePayroll($payslip);

        return $payslip;
    }

    public function generateMonthlyPayroll(int $month, int $year): int
    {
        $salaries = Salary::where('is_active', true)
            ->with('employee')
            ->get();

        $count = 0;

        foreach ($salaries as $salary) {
            $existing = Payslip::where('employee_id', $salary->employee_id)
                ->where('month', $month)
                ->where('year', $year)
                ->first();

            if ($existing) {
                continue;
            }

            $this->generatePayslipForSalary($salary, $month, $year, auth()->id());
            $count++;
        }

        return $count;
    }

    public function refreshPayslip(Payslip $payslip): void
    {
        $this->calculatePayroll($payslip);
    }

    public function getEmployeeBalance(User $employee): float
    {
        return (float) EmployeeTransaction::where('employee_id', $employee->id)
            ->selectRaw("SUM(CASE WHEN type = 'settlement' THEN amount WHEN type = 'payment' THEN -amount ELSE 0 END) as balance")
            ->value('balance') ?? 0;
    }

    public function calculateMonthlyAdvanceDeductions(User $employee, int $month, int $year): float
    {
        $monthDate = Carbon::create($year, $month, 1)->startOfDay();
        $advances = Advance::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->get();

        $total = 0;

        foreach ($advances as $advance) {
            $installments = max(1, $advance->installments);
            $start = $advance->started_deducting_from
                ? Carbon::parse($advance->started_deducting_from)->startOfMonth()
                : ($advance->approved_date ? Carbon::parse($advance->approved_date)->startOfMonth() : null);

            if ($start && $monthDate->lt($start)) {
                continue;
            }

            if ($start) {
                $end = $start->copy()->addMonths($installments - 1)->endOfMonth();
                if ($monthDate->gt($end)) {
                    continue;
                }
            }

            $total += $advance->amount / $installments;
        }

        return round($total, 2);
    }

    public function getApprovedAdvances(User $employee, int $month, int $year): array
    {
        $monthDate = Carbon::create($year, $month, 1)->startOfDay();
        $advances = Advance::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->get();

        $approvedAdvances = [];

        foreach ($advances as $advance) {
            $installments = max(1, $advance->installments);
            $start = $advance->started_deducting_from
                ? Carbon::parse($advance->started_deducting_from)->startOfMonth()
                : ($advance->approved_date ? Carbon::parse($advance->approved_date)->startOfMonth() : null);

            if ($start && $monthDate->lt($start)) {
                continue;
            }

            if ($start) {
                $end = $start->copy()->addMonths($installments - 1)->endOfMonth();
                if ($monthDate->gt($end)) {
                    continue;
                }
            }

            $monthlyAmount = round($advance->amount / $installments, 2);

            $approvedAdvances[] = [
                'id' => $advance->id,
                'amount' => $advance->amount,
                'monthly_deduction' => $monthlyAmount,
                'installments' => $installments,
                'reason' => $advance->reason,
                'approved_date' => $advance->approved_date?->format('Y-m-d'),
                'started_deducting_from' => $advance->started_deducting_from?->format('Y-m-d'),
            ];
        }

        return $approvedAdvances;
    }

    public function getAccountStatement(User $employee, int $month, int $year): array
    {
        $salary = $employee->salary;
        $baseSalary = $salary?->base_salary ?? 0;
        $monthDate = Carbon::create($year, $month, 1);
        $daysInMonth = $monthDate->daysInMonth;
        $dailySalary = $daysInMonth ? round($baseSalary / $daysInMonth, 2) : 0;

        $absentDays = Attendance::where('employee_id', $employee->id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->where('is_absent', true)
            ->count();

        $presentDays = Attendance::where('employee_id', $employee->id)
            ->whereMonth('attendance_date', $month)
            ->whereYear('attendance_date', $year)
            ->where('is_absent', false)
            ->count();

        $attendanceSalary = round($presentDays * $dailySalary, 2);
        $totalAdvances = $this->calculateMonthlyAdvanceDeductions($employee, $month, $year);
        $netSalary = max(0, round($attendanceSalary - $totalAdvances, 2));

        return [
            'employee_id' => $employee->id,
            'base_salary' => $baseSalary,
            'days_in_month' => $daysInMonth,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'daily_salary' => $dailySalary,
            'attendance_salary' => $attendanceSalary,
            'total_advances' => $totalAdvances,
            'net_salary' => $netSalary,
            'current_balance' => $this->getEmployeeBalance($employee),
        ];
    }
}
