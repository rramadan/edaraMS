<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class AttendanceService
{
    /**
     * Record employee check-in
     */
    public function recordCheckIn(User $employee): Attendance
    {
        $today = Carbon::today();
        
        $attendance = Attendance::firstOrNew([
            'employee_id' => $employee->id,
            'attendance_date' => $today
        ]);
        
        if ($attendance->check_in) {
            throw new \Exception('تم تسجيل دخول اليوم بالفعل');
        }
        
        $attendance->check_in = now();
        $attendance->is_late = now()->hour >= 9 || now()->hour === 8 && now()->minute >= 30;
        $attendance->save();
        
        return $attendance;
    }
    
    /**
     * Record employee check-out
     */
    public function recordCheckOut(User $employee): Attendance
    {
        $today = Carbon::today();
        
        $attendance = Attendance::where('employee_id', $employee->id)
                               ->where('attendance_date', $today)
                               ->first();
        
        if (!$attendance) {
            throw new \Exception('لم يتم تسجيل دخول اليوم');
        }
        
        if ($attendance->check_out) {
            throw new \Exception('تم تسجيل خروج اليوم بالفعل');
        }
        
        $attendance->check_out = now();
        $this->calculateWorkedHours($attendance);
        $attendance->save();
        
        return $attendance;
    }
    
    /**
     * Calculate worked hours
     */
    public function calculateWorkedHours(Attendance $attendance): void
    {
        if ($attendance->check_in && $attendance->check_out) {
            $attendance->worked_hours = $attendance->check_out->diffInHours($attendance->check_in);
        }
    }
    
    /**
     * Mark employee as absent
     */
    public function markAbsent(User $employee, Carbon $date, string $reason = ''): Attendance
    {
        $attendance = Attendance::firstOrCreate([
            'employee_id' => $employee->id,
            'attendance_date' => $date
        ], [
            'is_absent' => true,
            'notes' => $reason
        ]);
        
        return $attendance;
    }
    
    /**
     * Calculate attendance percentage for employee
     */
    public function calculateAttendancePercentage(User $employee, int $month, int $year): float
    {
        $totalDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        
        $presentDays = Attendance::where('employee_id', $employee->id)
                                ->whereMonth('attendance_date', $month)
                                ->whereYear('attendance_date', $year)
                                ->where('is_absent', false)
                                ->count();
        
        return ($presentDays / $totalDays) * 100;
    }
    
    /**
     * Get monthly attendance report
     */
    public function getMonthlyReport(int $month, int $year, ?int $employeeId = null)
    {
        $query = Attendance::whereMonth('attendance_date', $month)
                          ->whereYear('attendance_date', $year);
        
        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }
        
        $attendances = $query->with('employee')->get();
        
        $summary = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->where('is_absent', false)->count(),
            'absent_days' => $attendances->where('is_absent', true)->count(),
            'late_days' => $attendances->where('is_late', true)->count(),
            'average_worked_hours' => round($attendances->avg('worked_hours'), 2),
            'total_worked_hours' => round($attendances->sum('worked_hours'), 2),
        ];
        
        return [
            'attendances' => $attendances,
            'summary' => $summary
        ];
    }
    
    /**
     * Check for repeated absences
     */
    public function checkRepeatedAbsences(User $employee, int $days = 30): bool
    {
        $absenceDays = Attendance::where('employee_id', $employee->id)
                                ->where('is_absent', true)
                                ->where('attendance_date', '>=', now()->subDays($days))
                                ->count();
        
        // More than 5 absences in 30 days
        return $absenceDays > 5;
    }
    
    /**
     * Calculate total late minutes
     */
    public function calculateLateDays(User $employee, int $month, int $year): int
    {
        return Attendance::where('employee_id', $employee->id)
                       ->where('is_late', true)
                       ->whereMonth('attendance_date', $month)
                       ->whereYear('attendance_date', $year)
                       ->count();
    }
}
