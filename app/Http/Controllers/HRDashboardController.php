<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Payslip;
use App\Models\Advance;
use App\Models\Commission;
use App\Models\Performance;
use App\Models\EmployeeDocument;
use App\Models\User;
use Carbon\Carbon;

class HRDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Check authorization using HRPolicies trait helpers
        if (!(auth()->user()->canViewHR() || auth()->user()->canManageHR())) {
            abort(403, 'غير مصرح');
        }
        
        $month = now()->month;
        $year = now()->year;
        
        // Statistics
        $stats = [
            'total_employees' => User::has('employee')->count(),
            'active_employees' => User::whereHas('employee', function ($q) {
                $q->where('is_active', true);
            })->count(),
            'today_present' => Attendance::where('attendance_date', today())
                                        ->where('is_absent', false)
                                        ->count(),
            'today_absent' => Attendance::where('attendance_date', today())
                                       ->where('is_absent', true)
                                       ->count(),
            'pending_advances' => Advance::where('status', 'pending')->count(),
            'pending_payslips' => Payslip::where('status', 'draft')->count(),
        ];
        
        // Recent attendances
$recentAttendances = Attendance::with('employee')
                                      ->orderByDesc('attendance_date')
                                      ->limit(10)
                                      ->get();

        $recentAttendances->each(function ($attendance) {
            $attendance->safe_employee_name = $attendance->employee?->name ?? 'غير محدد';
        });
        
        // Expiring documents
        $expiringDocuments = EmployeeDocument::with('employee')
                                           ->whereBetween('expiry_date', [now(), now()->addDays(30)])
                                           ->limit(5)
                                           ->get();
        
        // Pending advances
$pendingAdvances = Advance::with('employee')
                                 ->where('status', 'pending')
                                 ->limit(5)
                                 ->get();

        $pendingAdvances->each(function ($advance) {
            $advance->safe_employee_name = $advance->employee?->name ?? 'غير محدد';
        });
        
        // Month statistics
        $monthAttendances = Attendance::whereMonth('attendance_date', $month)
                                     ->whereYear('attendance_date', $year)
                                     ->get();
        
        $monthStats = [
            'total_present' => $monthAttendances->where('is_absent', false)->count(),
            'total_absent' => $monthAttendances->where('is_absent', true)->count(),
            'total_late' => $monthAttendances->where('is_late', true)->count(),
        ];
        
        // Top performers
        $topPerformers = Performance::where('month', $month)
                                   ->where('year', $year)
                                   ->with('employee')
                                   ->orderByDesc('overall_score')
                                   ->limit(5)
                                   ->get();
        
        // Top sale persons
        $topSalesPeople = Commission::where('month', $month)
                                   ->where('year', $year)
                                   ->with('employee')
                                   ->orderByDesc('total_sales')
                                   ->limit(5)
                                   ->get();
        
        return view('hr.dashboard.index', compact(
            'stats',
            'recentAttendances',
            'expiringDocuments',
            'pendingAdvances',
            'monthStats',
            'topPerformers',
            'topSalesPeople'
        ));
    }

    public function employeeDashboard()
    {
        $employee = auth()->user();
        
        $month = now()->month;
        $year = now()->year;
        
        // Today's attendance
        $todayAttendance = Attendance::where('employee_id', $employee->id)
                                    ->where('attendance_date', today())
                                    ->first();
        
        // This month performance
        $monthPerformance = Performance::where('employee_id', $employee->id)
                                      ->where('month', $month)
                                      ->where('year', $year)
                                      ->first();
        
        // This month commission
        $monthCommission = Commission::where('employee_id', $employee->id)
                                    ->where('month', $month)
                                    ->where('year', $year)
                                    ->first();
        
        // This month payslip
        $monthPayslip = Payslip::where('employee_id', $employee->id)
                              ->where('month', $month)
                              ->where('year', $year)
                              ->first();
        
        // Documents expiring soon
        $expiringDocuments = EmployeeDocument::where('employee_id', $employee->id)
                                           ->whereBetween('expiry_date', [now(), now()->addDays(30)])
                                           ->get();
        
        // Recent advances
        $recentAdvances = Advance::where('employee_id', $employee->id)
                                ->orderByDesc('created_at')
                                ->limit(5)
                                ->get();
        
        // Monthly attendance summary
        $attendances = Attendance::where('employee_id', $employee->id)
                                ->whereMonth('attendance_date', $month)
                                ->whereYear('attendance_date', $year)
                                ->get();
        
        $attendanceSummary = [
            'present_days' => $attendances->where('is_absent', false)->count(),
            'absent_days' => $attendances->where('is_absent', true)->count(),
            'late_days' => $attendances->where('is_late', true)->count(),
            'total_hours' => $attendances->sum('worked_hours'),
        ];
        
        return view('hr.dashboard.employee', compact(
            'employee',
            'todayAttendance',
            'monthPerformance',
            'monthCommission',
            'monthPayslip',
            'expiringDocuments',
            'recentAdvances',
            'attendanceSummary'
        ));
    }
}
